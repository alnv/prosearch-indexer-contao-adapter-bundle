<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Embedding;

use Alnv\ProSearchIndexerContaoAdapterBundle\Backend\WalletPage;
use Alnv\ProSearchIndexerContaoAdapterBundle\Controller\Backend\EmbeddingsController;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotAccount;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\BluebotSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingRecovery;
use Alnv\ProSearchIndexerContaoAdapterBundle\Embedding\EmbeddingSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Proxy\LicenseProvider;
use Contao\BackendTemplate;
use Contao\BackendUser;
use Contao\CoreBundle\Csrf\ContaoCsrfTokenManager;
use Contao\CoreBundle\Security\ContaoCorePermissions;
use Contao\Environment;
use Contao\System;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Routing\AttributeRouteControllerLoader;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Generator\UrlGenerator;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

final class WalletControllerAccessTest extends TestCase
{
    #[DataProvider('buyScenarios')]
    public function testBuyRequiresTheOriginalGrantAndCsrfToken(array $modules, array $grants, string $csrf, string $licenceType, string $credentialId, int $status): void
    {
        $controller = $this->controller($modules, $grants, $licenceType, 'createTopup', $status);
        $request = self::request('/wallet/' . $credentialId . '/topups', 'POST', $csrf, ['package_id' => 'example', 'idempotency_key' => 'test-idempotency-key']);

        $response = $controller->buy($request);
        self::assertSame($status, $response->getStatusCode());
        self::assertTrue($response->headers->hasCacheControlDirective('no-store'));
    }

    public static function buyScenarios(): iterable
    {
        $both = ['embeddings', 'searchcredentials'];
        yield 'wallet preserves purchase access with both module grants' => [$both, ['buy'], 'valid', 'licence', '8', 200];
        yield 'credentials users do not inherit wallet access' => [['searchcredentials'], ['buy'], 'valid', 'licence', '8', 403];
        yield 'new wallet route also requires credentials module' => [['embeddings'], ['buy'], 'valid', 'licence', '8', 403];
        yield 'wallet requires an explicit buy grant' => [$both, ['manage'], 'valid', 'licence', '8', 403];
        yield 'wallet rejects missing CSRF' => [$both, ['buy'], '', 'licence', '8', 403];
        yield 'wallet rejects invalid CSRF' => [$both, ['buy'], 'wrong', 'licence', '8', 403];
        yield 'wallet rejects a former credentials row' => [$both, ['buy'], 'valid', 'licence', '4', 404];
        yield 'wallet rejects a non-licence row' => [$both, ['buy'], 'valid', '', '8', 404];
    }

    #[DataProvider('manageScenarios')]
    public function testNotificationSettingsKeepAnIndependentManageGrant(string $grant, string $csrf, int $status): void
    {
        $controller = $this->controller(['embeddings', 'searchcredentials'], [$grant], 'licence', 'updateNotifications', $status);
        $request = self::request('/wallet/8/notifications', 'POST', $csrf, ['threshold_percent' => 80]);

        self::assertSame($status, $controller->notifications($request)->getStatusCode());
    }

    public static function manageScenarios(): iterable
    {
        yield 'manage grant' => ['manage', 'valid', 200];
        yield 'buy grant is not enough' => ['buy', 'valid', 403];
        yield 'missing CSRF' => ['manage', '', 403];
    }

    #[DataProvider('deniedScenarios')]
    public function testWalletPageRequiresTheCredentialsAndTheEmbeddingsModule(array $modules): void
    {
        $page = $this->walletPage($modules, ['type' => 'licence', 'id' => 8]);

        $this->expectException(AccessDeniedException::class);
        $this->compile($page);
    }

    public static function deniedScenarios(): iterable
    {
        yield 'credentials-only editor' => [['searchcredentials']];
        yield 'embeddings-only editor' => [['embeddings']];
        yield 'neither module' => [[]];
    }

    #[DataProvider('noLicenceScenarios')]
    public function testWalletPageShowsAHintWithoutActiveLicence(array|false $credentials): void
    {
        $data = $this->compile($this->walletPage(['searchcredentials', 'embeddings'], $credentials));

        self::assertNotEmpty($data['error'] ?? null);
        self::assertSame('/contao?do=searchcredentials', $data['credentialsUrl']);
        self::assertArrayNotHasKey('config', $data);
    }

    public static function noLicenceScenarios(): iterable
    {
        yield 'no credentials' => [false];
        yield 'non-licence row' => [['type' => '', 'id' => 8]];
        yield 'licence without id' => [['type' => 'licence', 'id' => 0]];
    }

    public function testWalletPageRendersTheWalletOfTheActiveLicence(): void
    {
        $data = $this->compile($this->walletPage(['searchcredentials', 'embeddings'], ['type' => 'licence', 'id' => 8]));

        self::assertArrayNotHasKey('error', $data);
        self::assertSame('wallet', $data['config']['view']);
        self::assertSame('/contao?do=searchcredentials', $data['config']['credentialsUrl']);
        self::assertSame('/contao/prosearch/wallet/8/overview', $data['config']['endpoints']['overview']);
        self::assertSame('/contao/prosearch/wallet/8/topups/__ID__/invoice', $data['config']['endpoints']['invoice']);
        self::assertSame('csrf-value', $data['config']['token']);
        self::assertSame('https://example.org/terms', $data['config']['termsUrl']);
        self::assertNull($data['chartJs']);
    }

    protected function tearDown(): void
    {
        Environment::reset();
        unset($GLOBALS['TL_LANGUAGE']);
    }

    /**
     * Creates the back end module without its constructor (which needs the Contao framework) and a container
     * holding the services WalletPage and EmbeddingDashboardView fetch.
     */
    private function walletPage(array $modules, array|false $credentials): WalletPage
    {
        $authorization = $this->createStub(AuthorizationCheckerInterface::class);
        $authorization->method('isGranted')->willReturnCallback(static fn(mixed $attribute, mixed $module): bool => ContaoCorePermissions::USER_CAN_ACCESS_MODULE === $attribute && \in_array($module, $modules, true));
        $licence = $this->createStub(LicenseProvider::class);
        $licence->method('getCredentials')->willReturn($credentials);
        $settings = $this->createStub(BluebotSettings::class);
        $settings->method('getTermsUrl')->willReturn('https://example.org/terms');
        $settings->method('getPrivacyUrl')->willReturn('https://example.org/privacy');
        $tokenManager = $this->createStub(ContaoCsrfTokenManager::class);
        $tokenManager->method('getDefaultTokenValue')->willReturn('csrf-value');

        $routes = new RouteCollection();
        $routes->add('contao_backend', new Route('/contao'));
        foreach ((new AttributeRouteControllerLoader())->load(EmbeddingsController::class) as $name => $route) {
            $route->setPath(str_replace('/%contao.backend.route_prefix%/prosearch', '/contao/prosearch', $route->getPath()));
            $routes->add($name, $route);
        }

        $container = new Container();
        $container->set('router', new UrlGenerator($routes, new RequestContext()));
        $container->set('security.helper', $authorization);
        $container->set('contao.csrf.token_manager', $tokenManager);
        $container->set(LicenseProvider::class, $licence);
        $container->set(BluebotSettings::class, $settings);
        System::setContainer($container);

        Environment::set('path', '');
        $GLOBALS['TL_LANGUAGE'] = 'en';

        return (new \ReflectionClass(WalletPage::class))->newInstanceWithoutConstructor();
    }

    /**
     * Runs compile() and returns the data passed to the template.
     */
    private function compile(WalletPage $page): array
    {
        $data = null;
        $template = $this->createMock(BackendTemplate::class);
        $template->method('setData')->willReturnCallback(static function (array $value) use (&$data): void {
            $data = $value;
        });
        $page->Template = $template;

        (new \ReflectionMethod($page, 'compile'))->invoke($page);

        self::assertIsArray($data, 'compile() must pass data to the template.');

        return $data;
    }

    private function controller(array $modules, array $grants, string $licenceType, string $accountMethod, int $status): EmbeddingsController
    {
        $user = $this->createMock(BackendUser::class);
        $user->method('__get')->with('isAdmin')->willReturn(false);
        $user->method('hasAccess')->willReturnCallback(static fn(string $grant, string $key): bool => 'prosearch_embeddings' === $key && \in_array($grant, $grants, true));

        $account = $this->createMock(BluebotAccount::class);
        $account->expects(200 === $status ? $this->once() : $this->never())->method($accountMethod)->willReturn([]);
        $licence = $this->createStub(LicenseProvider::class);
        $licence->method('getCredentials')->willReturn(['type' => $licenceType, 'id' => 8]);
        $tokenManager = $this->createStub(CsrfTokenManagerInterface::class);
        $tokenManager->method('isTokenValid')->willReturnCallback(static fn(CsrfToken $token): bool => 'backend-token' === $token->getId() && 'valid' === $token->getValue());

        $controller = new class($account, $this->createStub(EmbeddingRecovery::class), $tokenManager, 'backend-token', $licence, $this->createStub(EmbeddingSettings::class), $this->createStub(BluebotSettings::class)) extends EmbeddingsController {
            public array $modules;
            public BackendUser $user;

            protected function initializeContaoFramework(): void
            {
            }

            protected function isGranted(mixed $attribute, mixed $subject = null): bool
            {
                return ContaoCorePermissions::USER_CAN_ACCESS_MODULE === $attribute && \in_array($subject, $this->modules, true);
            }

            protected function getUser(): ?UserInterface
            {
                return $this->user;
            }
        };
        $controller->modules = $modules;
        $controller->user = $user;
        $controller->setContainer(new Container());

        return $controller;
    }

    private static function request(string $path, string $method, string $csrf, array $body): Request
    {
        $prefix = '/%contao.backend.route_prefix%/prosearch';
        $routes = (new AttributeRouteControllerLoader())->load(EmbeddingsController::class);
        $context = new RequestContext(method: $method);
        $request = Request::create('/contao/prosearch' . $path, $method, server: ['HTTP_X_CSRF_TOKEN' => $csrf], content: json_encode($body, JSON_THROW_ON_ERROR));

        foreach ($routes as $route) {
            $route->setPath(str_replace($prefix, '/contao/prosearch', $route->getPath()));
        }

        $request->attributes->add((new UrlMatcher($routes, $context))->matchRequest($request));

        return $request;
    }
}