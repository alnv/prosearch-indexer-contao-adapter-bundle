<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Security\SecretBox;
use Contao\StringUtil;
use Doctrine\DBAL\Connection;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * HTTP data sources of the back end (tl_ps_function).
 */
class HttpFunctionRepository
{
    public const string TABLE = 'tl_ps_function';
    public const array PARAMETER_TYPES = ['string', 'integer', 'number', 'boolean', 'date', 'enum'];

    /**
     * @var array<string, HttpFunction>|null
     */
    private ?array $functions = null;

    public function __construct(
        private readonly Connection          $connection,
        private readonly HttpClientInterface $client,
        private readonly UrlGuard            $guard,
        private readonly ResponseMapper      $mapper,
        private readonly FunctionSettings    $settings,
        private readonly SecretBox           $secretBox,
    )
    {
    }

    /**
     * Published functions by name.
     *
     * @return array<string, HttpFunction>
     */
    public function findPublished(): array
    {
        if (null !== $this->functions) {
            return $this->functions;
        }

        try {
            $rows = $this->connection->fetchAllAssociative('SELECT * FROM ' . self::TABLE . " WHERE published='1' ORDER BY title");
        } catch (\Throwable) {
            return $this->functions = []; // table not created yet
        }

        $functions = [];

        foreach ($rows as $row) {
            $function = $this->create($row);
            $functions[$function->getName()] = $function;
        }

        return $this->functions = $functions;
    }

    /**
     * Function of a record, published or not (back end test).
     */
    public function create(array $row): HttpFunction
    {
        $headers = [];

        foreach (StringUtil::deserialize($row['headers'] ?? null, true) as $header) {
            $name = trim((string)($header['name'] ?? ''));

            // no line breaks in header names and values (header injection)
            if ('' !== $name && preg_match('/^[A-Za-z0-9-]+$/', $name)) {
                $headers[$name] = trim((string)preg_replace('/[\r\n]+/', ' ', (string)($header['value'] ?? '')));
            }
        }

        $secret = (string)($row['authSecret'] ?? '');

        return new HttpFunction(
            $this->client,
            $this->guard,
            $this->mapper,
            $this->settings,
            (string)$row['name'],
            trim((string)$row['description']),
            trim((string)$row['heading']) ?: trim((string)$row['title']),
            strtoupper((string)($row['method'] ?? 'GET')),
            trim(StringUtil::decodeEntities((string)$row['url'])),
            self::schema(StringUtil::deserialize($row['parameters'] ?? null, true)),
            $headers,
            (string)($row['authType'] ?? 'none'),
            trim((string)($row['authName'] ?? '')),
            '' !== $secret ? (string)$this->secretBox->decrypt($secret) : '',
            [
                'items' => (string)($row['itemsPath'] ?? ''),
                'title' => (string)($row['titlePath'] ?? '') ?: 'title',
                'url' => (string)($row['urlPath'] ?? '') ?: 'url',
                'text' => (string)($row['textPath'] ?? ''),
                'image' => (string)($row['imagePath'] ?? ''),
                'date' => (string)($row['datePath'] ?? ''),
                'base' => trim((string)($row['urlBase'] ?? '')),
            ],
            (int)($row['maxItems'] ?? 0),
            (float)str_replace(',', '.', (string)($row['timeout'] ?? '0')),
            (int)($row['cacheTtl'] ?? 3600),
            (string)($row['id'] ?? '') . ':' . (string)($row['tstamp'] ?? ''),
        );
    }

    /**
     * JSON schema of the parameter rows of the back end (name, type, description, required, options).
     *
     * @param list<array<string, mixed>> $rows
     */
    public static function schema(array $rows): array
    {
        $properties = [];
        $required = [];

        foreach ($rows as $row) {
            $name = trim((string)($row['name'] ?? ''));
            $type = (string)($row['type'] ?? 'string');

            if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{0,63}$/', $name) || !\in_array($type, self::PARAMETER_TYPES, true)) {
                continue;
            }

            $property = match ($type) {
                'date' => ['type' => 'string', 'format' => 'date'],
                'enum' => ['type' => 'string', 'enum' => array_values(array_filter(array_map('trim', explode(',', StringUtil::decodeEntities((string)($row['options'] ?? '')))), 'strlen'))],
                'string' => ['type' => 'string', 'maxLength' => ArgumentValidator::DEFAULT_MAX_LENGTH],
                default => ['type' => $type],
            };

            $description = trim(StringUtil::decodeEntities((string)($row['description'] ?? '')));

            if ('date' === $type) {
                $description = trim($description . ' (YYYY-MM-DD)');
            }

            if ('' !== $description) {
                $property['description'] = $description;
            }

            if ('enum' === $type && [] === $property['enum']) {
                continue;
            }

            $properties[$name] = $property;

            if ('1' === (string)($row['required'] ?? '')) {
                $required[] = $name;
            }
        }

        return ArgumentValidator::normalizeSchema(['properties' => $properties, 'required' => $required]);
    }
}
