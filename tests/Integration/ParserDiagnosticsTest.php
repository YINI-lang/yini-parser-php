<?php

declare(strict_types=1);

namespace Yini\Tests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Yini\Exception\FileReadException;
use Yini\Exception\ParseException;
use Yini\Parser;

final class ParserDiagnosticsTest extends TestCase
{
    public function testDuplicateKeyWarningUsesCharacterColumn(): void
    {
        // 1. Arrange. A multibyte character before the second key distinguishes characters from bytes.
        $source = "^ App\nmap = { `é`: 1, `é`: 2 }\n/END";

        // 2. Act.
        $result = (new Parser())->parse($source);

        // 3. Assert.
        self::assertSame(1, $result->data->App->map->{'é'});
        self::assertCount(1, $result->warnings);
        $warning = $result->warnings[0];
        self::assertSame('duplicate-key', $warning->code);
        self::assertSame(2, $warning->line);
        self::assertSame(17, $warning->column);
    }

    public function testLenientMixedLineEndingsWarnAtTheFirstChange(): void
    {
        // 1. Arrange.
        $source = "^ App\r\nready = on\n/END";

        // 2. Act.
        $result = (new Parser())->parse($source);

        // 3. Assert.
        self::assertTrue($result->data->App->ready);
        self::assertCount(1, $result->warnings);
        $warning = $result->warnings[0];
        self::assertSame('mixed-line-endings', $warning->code);
        self::assertSame(2, $warning->line);
        self::assertSame(1, $warning->column);
    }

    public function testStrictMixedLineEndingsProduceAnError(): void
    {
        // 1. Arrange.
        $source = "^ App\r\nready = on\n/END";

        // 2. Act.
        $failure = $this->parseFailure($source, strict: true);

        // 3. Assert.
        $diagnostic = $failure->diagnostics[0];
        self::assertSame('mixed-line-endings', $diagnostic->code);
        self::assertSame(2, $diagnostic->line);
        self::assertSame(1, $diagnostic->column);
    }

    public function testStrictFailureIncludesTheEarlierModeWarning(): void
    {
        // 1. Arrange.
        $source = "@yini lenient\n^ App\nvalues = [1,]\n/END";

        // 2. Act.
        $failure = $this->parseFailure($source, strict: true);

        // 3. Assert.
        self::assertCount(1, $failure->warnings);
        self::assertStringContainsString('declares lenient mode', $failure->warnings[0]->message);
        self::assertSame(1, $failure->warnings[0]->line);
        self::assertSame(1, $failure->warnings[0]->column);
        $diagnostic = $failure->diagnostics[0];
        self::assertStringContainsString('trailing comma', $diagnostic->message);
        self::assertSame(3, $diagnostic->line);
        self::assertSame(12, $diagnostic->column);
    }

    public function testReportsInvalidUtf8BeforeParsing(): void
    {
        // 1. Arrange.
        $source = "^ App\nvalue = \"\xFF\"\n/END";

        // 2. Act.
        $failure = $this->parseFailure($source);

        // 3. Assert.
        self::assertStringContainsString('UTF-8', $failure->diagnostics[0]->message);
        self::assertNull($failure->diagnostics[0]->line);
        self::assertNull($failure->diagnostics[0]->column);
    }

    /** @return array<string, array{string}> */
    public static function unreadablePaths(): array
    {
        return [
            'missing file' => [__DIR__ . '/does-not-exist.yini'],
            'directory' => [__DIR__],
            'empty path' => [''],
        ];
    }

    #[DataProvider('unreadablePaths')]
    public function testReportsUnreadableFilesSeparately(string $path): void
    {
        // 1. Arrange the expected failure.
        $this->expectException(FileReadException::class);
        $this->expectExceptionMessage('Cannot read YINI file');

        // 2. Act.
        (new Parser())->load($path);
    }

    private function parseFailure(string $source, bool $strict = false): ParseException
    {
        try {
            (new Parser())->parse($source, strict: $strict);
        } catch (ParseException $failure) {
            return $failure;
        }

        self::fail('Expected the parser to reject the document.');
    }
}
