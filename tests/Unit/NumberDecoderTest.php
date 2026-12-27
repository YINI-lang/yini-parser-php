<?php

declare(strict_types=1);

namespace Yini\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Yini\Internal\ValueDecoder;

final class NumberDecoderTest extends TestCase
{
    /** @return array<string, array{string, string}> */
    public static function integerLimits(): array
    {
        return [
            'decimal' => ['9_223_372_036_854_775_807', '-9_223_372_036_854_775_808'],
            'binary' => [
                '0b111111111111111111111111111111111111111111111111111111111111111',
                '-0b1000000000000000000000000000000000000000000000000000000000000000',
            ],
            'octal' => ['0o777777777777777777777', '-0o1000000000000000000000'],
            'duodecimal' => ['0z41X792678515120367', '-0z41a792678515120368'],
            'hexadecimal' => ['0x7fff_ffff_ffff_ffff', '-0x8000_0000_0000_0000'],
        ];
    }

    #[DataProvider('integerLimits')]
    public function testDecodesSignedIntegerLimitsExactly(string $maximum, string $minimum): void
    {
        // 1. Arrange using the literals from the provider.
        // 2. Act.
        $max = ValueDecoder::number($maximum);
        $min = ValueDecoder::number($minimum);

        // 3. Assert.
        self::assertSame(PHP_INT_MAX, $max);
        self::assertSame(PHP_INT_MIN, $min);
    }

    /** @return iterable<string, array{string}> */
    public static function integerOverflows(): iterable
    {
        $overflows = [
            'decimal' => ['9223372036854775808', '-9223372036854775809'],
            'binary' => [
                '0b1000000000000000000000000000000000000000000000000000000000000000',
                '-0b1000000000000000000000000000000000000000000000000000000000000001',
            ],
            'octal' => ['0o1000000000000000000000', '-0o1000000000000000000001'],
            'duodecimal' => ['0z41a792678515120368', '-0z41a792678515120369'],
            'hexadecimal' => ['0x8000000000000000', '-0x8000000000000001'],
        ];

        foreach ($overflows as $base => [$aboveMaximum, $belowMinimum]) {
            yield "$base above maximum" => [$aboveMaximum];
            yield "$base below minimum" => [$belowMinimum];
        }
    }

    #[DataProvider('integerOverflows')]
    public function testRejectsIntegerOverflow(string $literal): void
    {
        // 1. Arrange the expected failure.
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('outside the signed 64-bit range');

        // 2. Act. PHPUnit checks the exception after this call.
        ValueDecoder::number($literal);
    }

    /** @return array<string, array{string, int|float}> */
    public static function scalarNumbers(): array
    {
        return [
            'binary alias' => ['%_10_10', 10],
            'hex alias with a sign' => ['+HEX:_aB', 171],
            'duodecimal aliases' => ['0zXE', 131],
            'fraction without integer part' => ['.25', 0.25],
            'exponent without fraction' => ['2e2', 200.0],
            'zero with a small exponent' => ['0e-400', 0.0],
            'nonzero subnormal' => ['5e-324', 5.0e-324],
        ];
    }

    #[DataProvider('scalarNumbers')]
    public function testDecodesNumericValuesAndTypes(string $literal, int|float $expected): void
    {
        // 1. Arrange using the literal and expected value from the provider.
        // 2. Act.
        $value = ValueDecoder::number($literal);

        // 3. Assert.
        self::assertSame($expected, $value);
    }

    /** @return array<string, array{string}> */
    public static function outOfRangeFloats(): array
    {
        return [
            'overflow to infinity' => ['1e309'],
            'underflow to zero' => ['-1e-400'],
        ];
    }

    #[DataProvider('outOfRangeFloats')]
    public function testRejectsOutOfRangeFloats(string $literal): void
    {
        // 1. Arrange the expected failure.
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Floating-point literal is out of range.');

        // 2. Act. PHPUnit checks the exception after this call.
        ValueDecoder::number($literal);
    }
}
