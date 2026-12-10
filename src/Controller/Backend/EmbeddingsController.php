<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotAccount;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\AuthenticationException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingRecovery;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Contao\BackendUser;
use Contao\CoreBundle\Controller\AbstractController;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

#[Route(path: '%contao.backend.route_prefix%/prosearch', name: 'prosearch_', defaults: ['_scope' => 'backend'])]
class EmbeddingsController extends AbstractController
{
    public const string MODULE = 'embeddings';
    public const string CREDENTIALS_MODULE = 'searchcredentials';
    // Keep the persisted tl_user / tl_user_group permission key and its existing grants.
    public const string PERMISSION = 'prosearch_embeddings';
    private const array WALLET_ROUTE = ['_prosearch_wallet' => true];
    private const array CREDENTIAL_ID = ['credentialId' => '[1-9][0-9]*'];

    public function __construct(
        private readonly BluebotAccount            $account,
        private readonly EmbeddingRecovery         $recovery,
        private readonly CsrfTokenManagerInterface $tokenManager,
        private readonly string                    $csrfTokenName,
        private readonly LicenseProvider           $licenseProvider,
        private readonly EmbeddingSettings         $settings,
        private readonly BluebotSettings           $bluebot,
    )
    {
    }

    #[Route(path: '/wallet/{credentialId}/overview', name: 'wallet_overview', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['GET'])]
    public function overview(Request $request): Response
    {
        return $this->handle($request, false, null, fn(): array => $this->account->overview($request->query->getBoolean('refresh')) + ['permissions' => $this->permissions()]);
    }

    #[Route(path: '/embeddings/status', name: 'embeddings_status', methods: ['GET'])]
    public function status(Request $request): Response
    {
        return $this->handle($request, false, null, fn(): array => [
            'account' => $this->account->hasAccount(),
            'enabled' => $this->settings->isEnabled(),
            'separate_keys' => $this->bluebot->hasSeparateSearchKey(),
            'unreadable_key' => $this->bluebot->hasUnreadableKey(),
            'blocked' => $this->settings->getBlockedReason(),
            'blocked_message' => $this->settings->getBlockedMessage(),
            'model' => $this->settings->getModel(),
            'dimensions' => $this->settings->getDimensions(),
            'local' => $this->account->localStatistics(),
        ]);
    }

    #[Route(path: '/embeddings/usage', name: 'embeddings_usage', methods: ['GET'])]
    public function usage(Request $request): Response
    {
        return $this->handle($request, false, null, function () use ($request): array|Response {
            try {
                return $this->account->usage($this->string($request->query->all(), 'period') ?: '30d', $request->query->getBoolean('refresh'));
            } catch (\InvalidArgumentException $e) {
                return $this->error($e->getMessage(), 400);
            }
        });
    }

    #[Route(path: '/wallet/{credentialId}/topups', name: 'wallet_topups', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['GET'])]
    public function topups(Request $request): Response
    {
        return $this->handle($request, false, null, fn(): array => $this->account->topups($this->string($request->query->all(), 'cursor') ?: null, $request->query->getBoolean('refresh')));
    }

    #[Route(path: '/wallet/{credentialId}/ledger', name: 'wallet_ledger', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['GET'])]
    public function ledger(Request $request): Response
    {
        return $this->handle($request, false, null, fn(): array => $this->account->ledger($this->string($request->query->all(), 'cursor') ?: null, $request->query->getBoolean('refresh')));
    }

    #[Route(path: '/wallet/{credentialId}/topups/{id}', name: 'wallet_topup', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID + ['id' => '[A-Za-z0-9_\-]{1,64}'], methods: ['GET'])]
    public function topup(Request $request, string $id): Response
    {
        return $this->handle($request, false, null, fn(): array => $this->account->topupStatus($id));
    }

    #[Route(path: '/wallet/{credentialId}/topups/{id}/invoice', name: 'wallet_invoice', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID + ['id' => '[A-Za-z0-9_\-]{1,64}'], methods: ['GET'])]
    public function invoice(Request $request, string $id): Response
    {
        return $this->handle($request, false, null, fn(): array => $this->account->invoice($id));
    }

    #[Route(path: '/wallet/{credentialId}/topups', name: 'wallet_buy', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function buy(Request $request): Response
    {
        return $this->handle($request, true, 'buy', function (array $body): array|Response {
            $package = $this->string($body, 'package_id');
            $idempotencyKey = $this->string($body, 'idempotency_key');

            if (!preg_match('/^[a-z0-9_]{1,64}$/', $package) || !preg_match('/^[A-Za-z0-9\-]{16,64}$/', $idempotencyKey)) {
                return $this->error('Invalid package or idempotency key.', 400);
            }

            return $this->account->createTopup($package, $idempotencyKey);
        });
    }

    #[Route(path: '/wallet/{credentialId}/notifications', name: 'wallet_notifications', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function notifications(Request $request): Response
    {
        return $this->handle($request, true, 'manage', fn(array $body): array => $this->account->updateNotifications(array_intersect_key($body, array_flip(['threshold_percent', 'notify_on_zero', 'email']))));
    }

    #[Route(path: '/wallet/{credentialId}/register', name: 'wallet_register', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function register(Request $request): Response
    {
        return $this->handle($request, true, 'manage', function (array $body): array|Response {
            if ($this->account->hasAccount()) {
                return $this->error('A bluebot API key is already stored.', 409);
            }

            $address = \is_array($body['billing_address'] ?? null) ? $body['billing_address'] : [];
            $profile = [
                'email' => $this->string($body, 'email'),
                'customer_type' => 'business' === $this->string($body, 'customer_type') ? 'business' : 'consumer',
                'name' => $this->string($body, 'name'),
                'accept_terms' => true === ($body['accept_terms'] ?? false),
                'accept_privacy' => true === ($body['accept_privacy'] ?? false),
            ];

            foreach (['company_name', 'vat_id'] as $field) {
                if ('' !== $this->string($body, $field)) {
                    $profile[$field] = $this->string($body, $field);
                }
            }

            $address = array_filter(array_map(fn(string $f): string => $this->string($address, $f), ['line1' => 'line1', 'line2' => 'line2', 'postal_code' => 'postal_code', 'city' => 'city', 'country_code' => 'country_code']), static fn(string $v): bool => '' !== $v);

            if ([] !== $address) {
                $profile['billing_address'] = $address;
            }

            return $this->account->register($profile);
        });
    }

    #[Route(path: '/wallet/{credentialId}/register/verify', name: 'wallet_verify', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function verify(Request $request): Response
    {
        return $this->handle($request, true, 'manage', function (array $body) use ($request): array|Response {
            if ($this->account->hasAccount()) {
                return $this->error('A bluebot API key is already stored.', 409);
            }

            $token = $this->string($body, 'token');

            if ('' === $token || \strlen($token) > 200) {
                return $this->error('Enter the code from the e-mail.', 400);
            }

            return $this->account->verify($token, $request->getHost());
        });
    }

    #[Route(path: '/wallet/{credentialId}/register/resend', name: 'wallet_resend', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function resend(Request $request): Response
    {
        return $this->handle($request, true, 'manage', fn(array $body): array => $this->account->resendVerification($this->string($body, 'email')));
    }

    #[Route(path: '/wallet/{credentialId}/recover', name: 'wallet_recover', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function recover(Request $request): Response
    {
        return $this->handle($request, true, 'manage', function (array $body): array|Response {
            if ($this->account->hasAccount()) {
                return $this->error('A bluebot API key is already stored.', 409);
            }

            $email = $this->string($body, 'email');

            if (false === filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->noStore($this->json(['error' => 'Enter a valid e-mail address.', 'fields' => ['email' => ['Enter a valid e-mail address.']]], 400));
            }

            return $this->account->recover($email);
        });
    }

    #[Route(path: '/wallet/{credentialId}/recover/confirm', name: 'wallet_recover_confirm', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function confirmRecover(Request $request): Response
    {
        return $this->handle($request, true, 'manage', function (array $body) use ($request): array|Response {
            if ($this->account->hasAccount()) {
                return $this->error('A bluebot API key is already stored.', 409);
            }

            $token = $this->string($body, 'token');

            if ('' === $token || \strlen($token) > 200) {
                return $this->error('Enter the code from the e-mail.', 400);
            }

            return $this->account->confirmRecover($token, $request->getHost());
        });
    }

    #[Route(path: '/wallet/{credentialId}/search-key', name: 'wallet_search_key', defaults: self::WALLET_ROUTE, requirements: self::CREDENTIAL_ID, methods: ['POST'])]
    public function searchKey(Request $request): Response
    {
        return $this->handle($request, true, 'manage', function () use ($request): array {
            $this->account->createSearchKey($request->getHost());

            return ['created' => true];
        });
    }

    #[Route(path: '/embeddings/catch-up', name: 'embeddings_catch_up', methods: ['POST'])]
    public function catchUp(Request $request): Response
    {
        return $this->handle($request, true, null, fn(): array => $this->recovery->run(true));
    }

    /**
     * @param callable(array<string, mixed>): (array|Response) $action
     */
    private function handle(Request $request, bool $write, ?string $permission, callable $action): Response
    {
        $this->initializeContaoFramework();

        if (!$this->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, self::MODULE)) {
            return $this->error('Access denied.', 403);
        }

        // The new page requires both module grants. Legacy routes retain just their original gate.
        if (true === $request->attributes->get('_prosearch_wallet')) {
            if (!$this->isGranted(ContaoCorePermissions::USER_CAN_ACCESS_MODULE, self::CREDENTIALS_MODULE)) {
                return $this->error('Access denied.', 403);
            }

            $credentials = $this->licenseProvider->getCredentials();
            if ('licence' !== ($credentials['type'] ?? null) || (string)$credentials['id'] !== $request->attributes->get('credentialId')) {
                return $this->error('The active licence has changed. Reopen the Wallet from search credentials.', 404);
            }
        }

        if (null !== $permission && !$this->permissions()[$permission]) {
            return $this->error('You are not allowed to do this.', 403);
        }

        $body = [];

        if ($write) {
            $token = (string)$request->headers->get('X-CSRF-Token', '');

            // an empty token is rejected explicitly: same-origin requests without session would pass isTokenValid()
            if ('' === $token || !$this->tokenManager->isTokenValid(new CsrfToken($this->csrfTokenName, $token))) {
                return $this->error('Invalid request token, please reload the page.', 403);
            }

            $body = json_decode((string)$request->getContent(), true);

            if (!\is_array($body)) {
                $body = [];
            }
        }

        // parallel read requests must not wait for the session lock
        if (!$write && $request->hasSession() && $request->getSession()->isStarted()) {
            $request->getSession()->save();
        }

        try {
            $result = $action($body);
        } catch (BluebotException $e) {
            return $this->upstreamError($e);
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage(), 409);
        }

        if ($result instanceof Response) {
            return $result;
        }

        return $this->noStore($this->json($result));
    }

    /**
     * @return array{buy: bool, manage: bool}
     */
    private function permissions(): array
    {
        $user = $this->getUser();

        if (!$user instanceof BackendUser) {
            return ['buy' => false, 'manage' => false];
        }

        return [
            'buy' => $user->isAdmin || $user->hasAccess('buy', self::PERMISSION),
            'manage' => $user->isAdmin || $user->hasAccess('manage', self::PERMISSION),
        ];
    }

    private function upstreamError(BluebotException $e): JsonResponse
    {
        $status = match (true) {
            \in_array($e->getStatusCode(), [400, 409, 422], true) => 422,
            \in_array($e->getStatusCode(), [402, 429], true) => $e->getStatusCode(),
            default => 502,
        };

        return $this->noStore($this->json([
            'error' => $e->getMessage(),
            'code' => $e->getErrorCode(),
            'upstream_status' => $e->getStatusCode(),
            'fields' => $e->getFieldErrors(),
            'scope' => $e instanceof AuthenticationException ? $e->getMissingScope() : null,
        ], $status));
    }

    private function error(string $message, int $status): JsonResponse
    {
        return $this->noStore($this->json(['error' => $message], $status));
    }

    private function noStore(JsonResponse $response): JsonResponse
    {
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }

    private function string(array $values, string $key): string
    {
        $value = $values[$key] ?? '';

        return \is_scalar($value) ? trim((string)$value) : '';
    }
}
