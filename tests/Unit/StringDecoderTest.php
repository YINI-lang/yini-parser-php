<?php

declare(strict_types=1);

namespace Yini\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Yini\Internal\ValueDecoder;

final class StringDecoderTest extends TestCase
{
    /** @return array<string, array{string, string}> */
    public static function stringLiterals(): array
    {
        return [
            'unprefixed raw string' => ['"folder\note"', 'folder\note'],
            'explicit raw string' => ['R"folder\note"', 'folder\note'],
            'escaped string' => ['E"first\nsecond\trow"', "first\nsecond\trow"],
            'Classic string alias' => ['C"first\nsecond"', "first\nsecond"],
            'Unicode escapes' => ['E"\xA9\u03A9\U0001F642"', '©Ω🙂'],
            'octal and NUL escapes' => ['E"\o377\0end"', "ÿ\0end"],
            'raw multiline content' => ["\"\"\"one\ntwo\"\"\"", "one\ntwo"],
            'command indentation' => [
                "command\"\"\"\n  first\n    second\n  \"\"\"",
                "first\n  second",
            ],
        ];
    }

    #[DataProvider('stringLiterals')]
    public function testDecodesStringContent(string $literal, string $expected): void
    {
        // 1. Arrange using the literal and expected text from the provider.
        // 2. Act.
        $value = ValueDecoder::string($literal);

        // 3. Assert.
        self::assertSame($expected, $value);
    }

    /** @return array<string, array{string, string}> */
    public static function invalidStrings(): array
    {
        return [
            'unknown escape' => ['E"\q"', 'Invalid string escape'],
            'incomplete Unicode escape' => ['E"\u123"', 'Invalid string escape'],
            'surrogate code point' => ['E"\uD800"', 'Invalid string escape'],
            'above Unicode range' => ['E"\U00110000"', 'Invalid string escape'],
            'invalid octal digit' => ['E"\o78"', 'Invalid string escape'],
            'octal escape out of range' => ['E"\o400"', 'Invalid string escape'],
            'literal control character' => ["\"a\x01b\"", 'disallowed control character'],
            'command line below indentation' => [
                "command\"\"\"\n  first\n second\n\"\"\"",
                'Invalid command string indentation',
            ],
        ];
    }

    #[DataProvider('invalidStrings')]
    public function testRejectsInvalidStringContent(string $literal, string $message): void
    {
        // 1. Arrange the expected failure.
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        // 2. Act. PHPUnit checks the exception after this call.
        ValueDecoder::string($literal);
    }
}
