<?php

declare(strict_types=1);

namespace Yini\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use stdClass;
use Yini\Exception\FileReadException;
use Yini\Exception\ParseException;
use Yini\Parser;

final class SmokeTest extends TestCase
{
    private const FIXTURES = __DIR__ . '/fixtures/';

    #[TestDox('Parse tests/fixtures/lenient/weather-station.yini in default lenient mode')]
    public function testLoadDefaultsToLenientMode(): void
    {
        $result = (new Parser())->load(self::FIXTURES . 'lenient/weather-station.yini');

        self::assertSame('fjord-07', $result->data->stationId);
        self::assertSame(45, $result->data->Recorder->interval);
        self::assertTrue($result->data->Recorder->enabled);
        self::assertSame(['wind', 'rain'], $result->data->Recorder->channels);
        self::assertSame(-1.25, $result->data->Recorder->offsets->wind);
        self::assertNull($result->data->Recorder->offsets->rain);
        self::assertSame('csv', $result->data->Export->format);
        self::assertSame([], $result->warnings);
    }

    #[TestDox('Parse tests/fixtures/strict/tram-depot.strict.yini in strict mode')]
    public function testLoadInStrictMode(): void
    {
        $result = (new Parser())->load(self::FIXTURES . 'strict/tram-depot.strict.yini', strict: true);

        self::assertSame('Birch Yard', $result->data->Depot->name);
        self::assertEquals(new stdClass(), $result->data->Depot->inventory);
        self::assertSame([], $result->data->Depot->serviceNotes);
        self::assertSame(25, $result->data->Depot->Track->limits->speed);
        self::assertSame("Wash\nBay", $result->data->Depot->Track->sign);
        self::assertSame([], $result->warnings);
    }

    #[TestDox('Parse tests/fixtures/lenient/greenhouse-empty-value.yini with an empty value warning')]
    public function testLenientEmptyMemberProducesWarning(): void
    {
        $result = (new Parser())->load(self::FIXTURES . 'lenient/greenhouse-empty-value.yini');

        self::assertNull($result->data->Greenhouse->label);
        self::assertCount(1, $result->warnings);
        self::assertStringContainsString('empty value', $result->warnings[0]->message);
        self::assertSame(3, $result->warnings[0]->line);
    }

    #[TestDox('Parse tests/fixtures/lenient/ferry-duplicate-key.yini with a duplicate key warning')]
    public function testLenientDuplicateMemberProducesWarning(): void
    {
        $result = (new Parser())->load(self::FIXTURES . 'lenient/ferry-duplicate-key.yini');

        self::assertSame('North Quay', $result->data->Ferry->berth);
        self::assertCount(1, $result->warnings);
        self::assertStringContainsString('Duplicate member', $result->warnings[0]->message);
    }

    public static function invalidFixtures(): array
    {
        return [
            'strict empty value' => ['lenient/greenhouse-empty-value.yini', 'strict', 'explicit value'],
            'strict duplicate key' => ['lenient/ferry-duplicate-key.yini', 'strict', 'Duplicate member'],
            'malformed list' => ['lenient/cinema-malformed-list.yini', 'lenient', 'Invalid YINI syntax'],
            'strict missing terminator' => ['strict/observatory-missing-end.yini', 'strict', '/END'],
            'strict declaration in lenient mode' => ['strict/tram-depot.strict.yini', 'lenient', 'declares strict mode'],
        ];
    }

    #[DataProvider('invalidFixtures')]
    #[TestDox('Reject tests/fixtures/$fixture in $mode mode')]
    public function testInvalidFixture(string $fixture, string $mode, string $message): void
    {
        $this->expectException(ParseException::class);
        $this->expectExceptionMessage($message);

        (new Parser())->load(self::FIXTURES . $fixture, strict: $mode === 'strict');
    }

    #[TestDox('Parse an in-memory string and preserve map keys and integer range')]
    public function testParseStringPreservesMapKeysAndIntegerRange(): void
    {
        $source = "^ Limits\nvalues = { `0`: -0x8000000000000000, max: 9223372036854775807, hex:16 }\n/END";

        $result = (new Parser())->parse($source, strict: true);

        self::assertInstanceOf(stdClass::class, $result->data->Limits->values);
        self::assertSame(PHP_INT_MIN, $result->data->Limits->values->{'0'});
        self::assertSame(PHP_INT_MAX, $result->data->Limits->values->max);
        self::assertSame(16, $result->data->Limits->values->hex);
    }

    public function testMissingFileHasItsOwnException(): void
    {
        $this->expectException(FileReadException::class);

        (new Parser())->load(self::FIXTURES . 'missing.yini');
    }
}
