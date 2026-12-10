<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Tests\Unit\Functions;

use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\ArgumentValidator;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\Exception\InvalidArgumentsException;
use Alnv\ProSearchIndexerContaoAdapterBundle\Functions\HttpFunctionRepository;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ArgumentValidatorTest extends TestCase
{
    private const SCHEMA = ['type' => 'object', 'properties' => [
        'date_from' => ['type' => 'string', 'format' => 'date'],
        'genre' => ['type' => 'string', 'enum' => ['Oper', 'Schauspiel']],
        'keyword' => ['type' => 'string', 'maxLength' => 10],
        'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 20],
        'kids' => ['type' => 'boolean'],
    ], 'required' => ['date_from']];

    public function testValidArgumentsAreNormalized(): void
    {
        $this->assertSame(
            ['date_from' => '2026-12-20', 'genre' => 'Oper', 'keyword' => 'Faust II', 'limit' => 5, 'kids' => true],
            (new ArgumentValidator())->validate(self::SCHEMA, ['date_from' => '2026-12-20', 'genre' => 'oper', 'keyword' => " Faust\nII ", 'limit' => '5', 'kids' => 'true', 'url' => 'https://evil.example', 'injected' => 'x']),
        );
    }

    public function testOptionalEmptyValuesAreDropped(): void
    {
        $this->assertSame(['date_from' => '2026-12-20'], (new ArgumentValidator())->validate(self::SCHEMA, ['date_from' => '2026-12-20', 'keyword' => '  ', 'genre' => null]));
    }

    #[DataProvider('invalidArguments')]
    public function testInvalidArguments(array $arguments): void
    {
        $this->expectException(InvalidArgumentsException::class);
        (new ArgumentValidator())->validate(self::SCHEMA, $arguments);
    }

    public static function invalidArguments(): iterable
    {
        yield 'required missing' => [[]];
        yield 'no date' => [['date_from' => '20.12.2026']];
        yield 'impossible date' => [['date_from' => '2026-02-31']];
        yield 'not in enum' => [['date_from' => '2026-12-20', 'genre' => 'Kino']];
        yield 'too long' => [['date_from' => '2026-12-20', 'keyword' => 'Faust der Tragödie zweiter Teil']];
        yield 'out of range' => [['date_from' => '2026-12-20', 'limit' => 99]];
        yield 'no integer' => [['date_from' => '2026-12-20', 'limit' => 2.5]];
        yield 'array' => [['date_from' => ['2026-12-20']]];
    }

    public function testSchemaOfTheBackEndRows(): void
    {
        $schema = HttpFunctionRepository::schema([
            ['name' => 'date_from', 'type' => 'date', 'description' => 'Beginn', 'required' => '1'],
            ['name' => 'genre', 'type' => 'enum', 'options' => 'Oper, Schauspiel,', 'description' => ''],
            ['name' => 'bad name', 'type' => 'string'],
            ['name' => 'empty', 'type' => 'enum', 'options' => ''],
            ['name' => 'nested', 'type' => 'object'],
        ]);

        $this->assertSame(['date_from', 'genre'], array_keys($schema['properties']));
        $this->assertSame(['type' => 'string', 'format' => 'date', 'description' => 'Beginn (YYYY-MM-DD)'], $schema['properties']['date_from']);
        $this->assertSame(['Oper', 'Schauspiel'], $schema['properties']['genre']['enum']);
        $this->assertSame(['date_from'], $schema['required']);
        $this->assertFalse($schema['additionalProperties']);
    }
}
