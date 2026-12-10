<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Contao\StringUtil;

/**
 * All data sources: PHP services with the tag "prosearch.search_function" and the published HTTP functions of
 * the back end. A front end module offers the ones selected in "psFunctions".
 */
class FunctionRegistry
{
    /**
     * @param iterable<SearchFunctionInterface> $services
     */
    public function __construct(
        private readonly iterable               $services,
        private readonly HttpFunctionRepository $httpFunctions,
        private readonly FunctionSettings       $settings,
    )
    {
    }

    /**
     * @return array<string, SearchFunctionInterface> by name
     */
    public function all(): array
    {
        $functions = [];

        foreach ($this->services as $function) {
            if (self::isValidName($function->getName())) {
                $functions[$function->getName()] = $function;
            }
        }

        foreach ($this->httpFunctions->findPublished() as $name => $function) {
            if (self::isValidName($name)) {
                $functions[$name] ??= $function;
            }
        }

        return $functions;
    }

    /**
     * Functions selected in a front end module (tl_module.psFunctions), at most functions.max_functions.
     *
     * @return array<string, SearchFunctionInterface>
     */
    public function forModule(?object $module): array
    {
        if (null === $module) {
            return [];
        }

        $selected = array_map('strval', StringUtil::deserialize($module->psFunctions ?? null, true));

        if ([] === $selected) {
            return [];
        }

        $all = $this->all();
        $functions = [];

        foreach ($selected as $name) {
            if (isset($all[$name])) {
                $functions[$name] = $all[$name];
            }
        }

        return \array_slice($functions, 0, $this->settings->getMaxFunctions(), true);
    }

    public static function isValidName(string $name): bool
    {
        return 1 === preg_match('/^[a-z][a-z0-9_]{0,63}$/', $name) && FunctionRouter::NO_FUNCTION !== $name;
    }
}
