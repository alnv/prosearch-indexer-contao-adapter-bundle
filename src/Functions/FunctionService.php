<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\InsufficientCreditException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\RateLimitException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Chat\ChatSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\FunctionException;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Log\LoggerInterface;

/**
 * Data sources of a search: the model picks a function of the module (or none), the function is executed
 * with the validated arguments and its result is cached. Every failure only skips the section.
 */
class FunctionService
{
    public function __construct(
        private readonly FunctionRegistry        $registry,
        private readonly FunctionRouter          $router,
        private readonly FunctionSettings        $settings,
        private readonly ChatSettings            $chat,
        private readonly ?CacheItemPoolInterface $cache = null,
        private readonly ?LoggerInterface        $logger = null,
    )
    {
    }

    /**
     * The module offers functions and the chat key exists.
     */
    public function isAvailableFor(?object $module): bool
    {
        return $this->settings->isAvailable() && [] !== $this->registry->forModule($module);
    }

    public function run(string $query, ?object $module, FunctionContext $context): FunctionResult
    {
        $functions = $this->settings->isAvailable() ? $this->registry->forModule($module) : [];
        $query = trim((string)preg_replace('/\s+/u', ' ', $query));

        if ([] === $functions || '' === $query || mb_strlen($query) > $this->chat->getMaxQueryLength()) {
            return FunctionResult::none('disabled');
        }

        try {
            $decision = $this->router->route($query, $functions, $context);
        } catch (BluebotException $e) {
            $reason = match (true) {
                $e instanceof InsufficientCreditException => 'credit',
                $e instanceof RateLimitException => 'rate_limit',
                default => 'error',
            };
            $this->logger?->warning('ProSearch: the data source could not be chosen: {message}', ['message' => $e->getMessage()]);

            return FunctionResult::none($reason);
        }

        if (null === $decision['function']) {
            return FunctionResult::none($decision['reason']);
        }

        return $this->execute($functions[$decision['function']], $decision['arguments'], $context);
    }

    /**
     * Executes a function with validated arguments (cached).
     */
    public function execute(SearchFunctionInterface $function, array $arguments, FunctionContext $context): FunctionResult
    {
        $name = $function->getName();
        $version = $function instanceof HttpFunction ? $function->getVersion() : '';
        $item = $function->getCacheTtl() > 0 ? $this->cache?->getItem('prosearch_function_result_' . hash('sha256', $name . "\0" . $version . "\0" . json_encode($function->getParameters()) . "\0" . json_encode($arguments) . "\0" . $context->language)) : null;

        if (null !== $item && $item->isHit() && \is_array($cached = $item->get())) {
            return (new FunctionResult(array_map(FunctionResultItem::fromArray(...), (array)($cached['items'] ?? [])), (string)($cached['heading'] ?? '')))->withMeta($function->getHeading(), $name, $arguments, true);
        }

        try {
            $result = $function->execute($arguments, $context);
        } catch (FunctionException $e) {
            $this->logger?->warning('ProSearch: the data source "{name}" failed: {message}', ['name' => $name, 'message' => $e->getMessage()]);

            return FunctionResult::none('error', $name, $arguments);
        } catch (\Throwable $e) {
            $this->logger?->error('ProSearch: the data source "{name}" failed: {message}', ['name' => $name, 'message' => $e->getMessage(), 'exception' => $e]);

            return FunctionResult::none('error', $name, $arguments);
        }

        if (null !== $item) {
            $item->set(['items' => array_map(static fn(FunctionResultItem $i): array => $i->toArray(), $result->items), 'heading' => $result->heading]);
            $item->expiresAfter($function->getCacheTtl());
            $this->cache?->save($item);
        }

        return $result->withMeta($function->getHeading(), $name, $arguments, false);
    }
}
