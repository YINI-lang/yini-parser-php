<?php

declare(strict_types=1);

namespace Yini\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use stdClass;
use Yini\Exception\FileReadException;
use Yini\Exception\ParseException;
use Yini\Parser;

final class SmokeTest extends TestCase
{
    private const FIXTURES = __DIR__ . '/fixtures/';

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

    public function testLenientEmptyAndDuplicateMembersProduceWarnings(): void
    {
        $parser = new Parser();

        $empty = $parser->load(self::FIXTURES . 'lenient/greenhouse-empty-value.yini');
        $duplicate = $parser->load(self::FIXTURES . 'lenient/ferry-duplicate-key.yini');

        self::assertNull($empty->data->Greenhouse->label);
        self::assertCount(1, $empty->warnings);
        self::assertStringContainsString('empty value', $empty->warnings[0]->message);
        self::assertSame(3, $empty->warnings[0]->line);
        self::assertSame('North Quay', $duplicate->data->Ferry->berth);
        self::assertCount(1, $duplicate->warnings);
        self::assertStringContainsString('Duplicate member', $duplicate->warnings[0]->message);
    }

    public static function invalidFixtures(): array
    {
        return [
            'strict empty value' => ['lenient/greenhouse-empty-value.yini', true, 'explicit value'],
            'strict duplicate key' => ['lenient/ferry-duplicate-key.yini', true, 'Duplicate member'],
            'malformed list' => ['lenient/cinema-malformed-list.yini', false, 'Invalid YINI syntax'],
            'strict missing terminator' => ['strict/observatory-missing-end.yini', true, '/END'],
            'strict declaration in lenient mode' => ['strict/tram-depot.strict.yini', false, 'declares strict mode'],
        ];
    }

    #[DataProvider('invalidFixtures')]
    public function testInvalidFixture(string $fixture, bool $strict, string $message): void
    {
        $this->expectException(ParseException::class);
        $this->expectExceptionMessage($message);

        (new Parser())->load(self::FIXTURES . $fixture, $strict);
    }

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
