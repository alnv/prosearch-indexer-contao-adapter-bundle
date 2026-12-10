<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\EventListener\DataContainer;

use Alnv\ProSearchIndexerContaoAdapterBundle\Bluebot\Exception\BluebotException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\ArgumentValidator;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\FunctionException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\InvalidArgumentsException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionContext;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionRegistry;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionResult;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionRouter;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\FunctionSettings;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunction;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunctionRepository;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\UrlGuard;
use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Contao\Backend;
use Contao\DataContainer;
use Contao\Input;
use Contao\StringUtil;
use Contao\System;
use Doctrine\DBAL\Connection;

class FunctionListener
{
    public const string MASK = '*****';

    public function __construct(
        private readonly SecretBox              $secretBox,
        private readonly Connection             $connection,
        private readonly HttpFunctionRepository $repository,
        private readonly FunctionRegistry       $registry,
        private readonly FunctionRouter         $router,
        private readonly FunctionSettings       $settings,
        private readonly UrlGuard               $guard,
        private readonly ArgumentValidator      $validator,
    )
    {
    }

    public function saveName(mixed $value, DataContainer $dc): string
    {
        $value = strtolower(trim((string)$value));

        if (!FunctionRegistry::isValidName($value)) {
            throw new \RuntimeException($this->label('nameInvalid', 'Only lower case letters, digits and "_", starting with a letter (not "no_api_needed").'));
        }

        $exists = $this->connection->fetchOne('SELECT id FROM ' . HttpFunctionRepository::TABLE . ' WHERE name=? AND id<>?', [$value, (int)$dc->id]);

        if (false !== $exists || isset(array_diff_key($this->registry->all(), $this->repository->findPublished())[$value])) {
            throw new \RuntimeException($this->label('nameExists', 'This name is already used by another data source.'));
        }

        return $value;
    }

    public function saveUrl(mixed $value): string
    {
        $value = trim((string)$value);

        if (!HttpFunction::isValidTemplate($value)) {
            throw new \RuntimeException($this->label('urlInvalid', 'Enter an absolute URL (https://…); placeholders like {date} are only allowed in the path and the query.'));
        }

        try {
            $this->guard->check((string)preg_replace('/\{[A-Za-z][A-Za-z0-9_]*\}/', 'x', $value));
        } catch (FunctionException $e) {
            throw new \RuntimeException($e->getMessage());
        }

        return $value;
    }

    public function saveParameters(mixed $value, DataContainer $dc): mixed
    {
        $rows = StringUtil::deserialize($value, true);
        $names = [];

        foreach ($rows as $row) {
            $name = trim((string)($row['name'] ?? ''));

            if ('' === $name) {
                continue;
            }

            if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{0,63}$/', $name)) {
                throw new \RuntimeException(\sprintf($this->label('parameterInvalid', 'Invalid parameter name "%s" (letters, digits and "_").'), $name));
            }

            if ('enum' === ($row['type'] ?? '') && '' === trim((string)($row['options'] ?? ''))) {
                throw new \RuntimeException(\sprintf($this->label('optionsMissing', 'The parameter "%s" of type "Auswahl" needs options (comma separated).'), $name));
            }

            $names[] = $name;
        }

        $url = (string)($dc->activeRecord->url ?? Input::post('url') ?? '');
        $missing = array_diff(HttpFunction::placeholders($url), $names);

        if ([] !== $missing) {
            throw new \RuntimeException(\sprintf($this->label('placeholderMissing', 'The URL uses placeholders without parameter: %s.'), implode(', ', $missing)));
        }

        return $value;
    }

    public function saveTestArguments(mixed $value): string
    {
        $value = trim((string)$value);

        if ('' !== $value && !\is_array(json_decode($value, true))) {
            throw new \RuntimeException($this->label('testArgumentsInvalid', 'Enter the test arguments as JSON object, e.g. {"date_from": "2026-12-20"}.'));
        }

        return $value;
    }

    public function loadSecret(mixed $value): string
    {
        return '' !== trim((string)$value) ? self::MASK : '';
    }

    public function saveSecret(mixed $value, DataContainer $dc): string
    {
        $value = trim((string)$value);

        if (self::MASK === $value) {
            return (string)($dc->activeRecord->authSecret ?? '');
        }

        return '' === $value ? '' : $this->secretBox->encrypt($value);
    }

    /**
     * Options of tl_module.psFunctions: all data sources by name.
     *
     * @return array<string, string>
     */
    public function moduleOptions(): array
    {
        $options = [];

        try {
            $rows = $this->connection->fetchAllKeyValue('SELECT name, title FROM ' . HttpFunctionRepository::TABLE . ' ORDER BY title');
        } catch (\Throwable) {
            $rows = [];
        }

        foreach ($this->registry->all() as $name => $function) {
            $options[$name] = ($rows[$name] ?? $function->getHeading()) . ' (' . $name . ')';
        }

        foreach ($rows as $name => $title) {
            $options[$name] ??= $title . ' (' . $name . ', ' . $this->label('unpublished', 'not published') . ')';
        }

        return $options;
    }

    /**
     * key=testFunction: decision of the model for the test query (or the test arguments) and the mapped result.
     */
    public function test(DataContainer $dc): string
    {
        System::loadLanguageFile('tl_ps_function');
        $row = $this->connection->fetchAssociative('SELECT * FROM ' . HttpFunctionRepository::TABLE . ' WHERE id=?', [(int)$dc->id]);
        $back = Backend::getReferer();
        $html = '<div id="tl_buttons"><a href="' . StringUtil::specialchars($back) . '" class="header_back">' . ($GLOBALS['TL_LANG']['MSC']['backBT'] ?? 'Back') . '</a></div>';

        if (false === $row) {
            return $html . '<p class="tl_error">' . $this->label('testNotFound', 'Data source not found.') . '</p>';
        }

        $function = $this->repository->create($row);
        $context = new FunctionContext((string)$row['testQuery'], (string)($GLOBALS['TL_LANGUAGE'] ?? ''));
        $lines = [];
        $arguments = null;

        if ('' !== trim((string)$row['testQuery'])) {
            if (!$this->settings->isAvailable()) {
                $lines[] = ['tl_error', $this->label('testNoChatKey', 'The AI decision needs the bluebot chat key (credentials).')];
            } else {
                try {
                    $decision = $this->router->route(trim((string)$row['testQuery']), [$function->getName() => $function], $context);

                    if (null === $decision['function']) {
                        $lines[] = ['tl_info', \sprintf($this->label('testNoCall', 'The AI does not call the data source for "%s" (%s).'), $row['testQuery'], $decision['reason'])];
                    } else {
                        $arguments = $decision['arguments'];
                        $lines[] = ['tl_confirm', \sprintf($this->label('testCall', 'The AI calls the data source with: %s'), json_encode($arguments, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))];
                    }
                } catch (BluebotException $e) {
                    $lines[] = ['tl_error', $e->getMessage()];
                }
            }
        }

        if (null === $arguments && '' !== trim((string)$row['testArguments'])) {
            try {
                $arguments = $this->validator->validate(ArgumentValidator::normalizeSchema($function->getParameters()), (array)json_decode((string)$row['testArguments'], true));
                $lines[] = ['tl_info', \sprintf($this->label('testArgumentsUsed', 'Test arguments: %s'), json_encode($arguments, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))];
            } catch (InvalidArgumentsException $e) {
                $lines[] = ['tl_error', $e->getMessage()];
            }
        }

        $result = null;

        if (null !== $arguments) {
            $started = microtime(true);

            try {
                $result = $function->execute($arguments, $context);
                $lines[] = [$result->hasItems() ? 'tl_confirm' : 'tl_info', \sprintf($this->label('testResult', '%d results in %d ms.'), \count($result->items), (int)round((microtime(true) - $started) * 1000))];
            } catch (FunctionException $e) {
                $lines[] = ['tl_error', $e->getMessage()];
            }
        } elseif ([] === $lines) {
            $lines[] = ['tl_info', $this->label('testEmpty', 'Enter a test query or test arguments and save the data source.')];
        }

        $html .= '<div class="tl_listing_container"><h2 class="sub_headline">' . StringUtil::specialchars($row['title']) . ' <span class="tl_gray">(' . StringUtil::specialchars($row['name']) . ')</span></h2>';

        foreach ($lines as [$class, $text]) {
            $html .= '<p class="' . $class . '">' . StringUtil::specialchars($text) . '</p>';
        }

        if ($result instanceof FunctionResult && $result->hasItems()) {
            $html .= '<table class="tl_listing showColumns"><thead><tr>';

            foreach (['title', 'url', 'text', 'date', 'image'] as $column) {
                $html .= '<th class="tl_folder_tlist">' . StringUtil::specialchars($this->label('column_' . $column, ucfirst($column))) . '</th>';
            }

            $html .= '</tr></thead><tbody>';

            foreach ($result->items as $item) {
                $html .= '<tr class="hover-row">';

                foreach ([$item->title, $item->url, $item->text, $item->date, $item->image] as $value) {
                    $html .= '<td class="tl_file_list">' . StringUtil::specialchars($value) . '</td>';
                }

                $html .= '</tr>';
            }

            $html .= '</tbody></table>';
        }

        return $html . '</div>';
    }

    private function label(string $key, string $fallback): string
    {
        System::loadLanguageFile('tl_ps_function');

        return (string)($GLOBALS['TL_LANG']['tl_ps_function'][$key] ?? $fallback);
    }
}