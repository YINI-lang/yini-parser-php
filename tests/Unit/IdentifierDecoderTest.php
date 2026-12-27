<?php

declare(strict_types=1);

namespace Yini\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Yini\Internal\ValueDecoder;

final class IdentifierDecoderTest extends TestCase
{
    /** @return array<string, array{string, string}> */
    public static function identifiers(): array
    {
        return [
            'simple identifier' => ['_name2', '_name2'],
            'significant spaces and Unicode' => ['` café `', ' café '],
            'empty backticked identifier' => ['``', ''],
            'backtick escape' => ['`a\`b`', 'a`b'],
            'backslash escape' => ['`a\\\\b`', 'a\\b'],
        ];
    }

    #[DataProvider('identifiers')]
    public function testDecodesIdentifiers(string $literal, string $expected): void
    {
        // 1. Arrange using the identifier and expected name from the provider.
        // 2. Act.
        $name = ValueDecoder::identifier($literal);

        // 3. Assert.
        self::assertSame($expected, $name);
    }

    /** @return array<string, array{string}> */
    public static function invalidIdentifiers(): array
    {
        return [
            'leading digit' => ['1name'],
            'unquoted dot' => ['a.b'],
            'backticked C1 control character' => ["`a\u{0085}b`"],
        ];
    }

    #[DataProvider('invalidIdentifiers')]
    public function testRejectsInvalidIdentifiers(string $literal): void
    {
        // 1. Arrange the expected failure.
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid identifier');

        // 2. Act. PHPUnit checks the exception after this call.
        ValueDecoder::identifier($literal);
    }
}
