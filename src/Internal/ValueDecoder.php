<?php

declare(strict_types=1);

namespace Yini\Internal;

use InvalidArgumentException;

/** @internal */
final class ValueDecoder
{
    private const ESCAPES = [
        '\\' => '\\', '"' => '"', "'" => "'", '/' => '/', '?' => '?', '0' => "\0",
        'a' => "\x07", 'b' => "\x08", 'f' => "\x0c", 'n' => "\n", 'r' => "\r",
        't' => "\t", 'v' => "\x0b", '`' => '`',
    ];

    public static function identifier(string $text): string
    {
        if (str_starts_with($text, '`')) {
            $name = substr($text, 1, -1);
            if (!preg_match('/\p{Cc}/u', $name)) {
                return strtr($name, ['\\\\' => '\\', '\\`' => '`']);
            }
        } elseif (preg_match('/\A[a-zA-Z_][a-zA-Z_0-9]*\z/', $text)) {
            return $text;
        }

        throw new InvalidArgumentException("Invalid identifier '$text'.");
    }

    public static function number(string $text): int|float
    {
        $text = strtolower(str_replace('_', '', $text));
        $negative = str_starts_with($text, '-');
        $unsigned = ltrim($text, '+-');
        $base = match (substr($unsigned, 0, 2)) {
            '0b' => 2,
            '0o' => 8,
            '0z' => 12,
            '0x' => 16,
            default => 10,
        };
        if ($base !== 10) {
            $digits = substr($unsigned, 2);
        } elseif (str_starts_with($unsigned, '%')) {
            $base = 2;
            $digits = substr($unsigned, 1);
        } elseif (str_starts_with($unsigned, 'hex:')) {
            $base = 16;
            $digits = substr($unsigned, 4);
        } else {
            $digits = $unsigned;
        }

        if ($base === 10 && strpbrk($digits, '.e') !== false) {
            $value = (float) $text;
            $mantissa = explode('e', $digits, 2)[0];
            if (!is_finite($value) || ($value === 0.0 && preg_match('/[1-9]/', $mantissa))) {
                throw new InvalidArgumentException('Floating-point literal is out of range.');
            }
            return $value;
        }

        if ($base === 12) {
            $digits = strtr($digits, ['x' => 'a', 'e' => 'b']);
        }
        // Accumulate negatively so the minimum signed integer is representable.
        $limit = $negative ? PHP_INT_MIN : -PHP_INT_MAX;
        $value = 0;
        foreach (str_split($digits) as $character) {
            $digit = hexdec($character);
            if ($value < intdiv($limit + $digit, $base)) {
                throw new InvalidArgumentException('Integer literal is outside the signed 64-bit range.');
            }
            $value = $value * $base - $digit;
        }

        return $negative ? $value : -$value;
    }

    public static function string(string $text): string
    {
        if (str_starts_with($text, 'command"""')) {
            return self::commandString($text);
        }

        $prefix = strtolower($text[0]);
        if (in_array($prefix, ['c', 'e', 'r'], true)) {
            $text = substr($text, 1);
        }
        $width = str_starts_with($text, '"""') ? 3 : 1;
        $content = substr($text, $width, -$width);
        self::validateStringContent($content);
        return $prefix === 'c' || $prefix === 'e' ? self::escaped($content) : $content;
    }

    private static function escaped(string $content): string
    {
        return preg_replace_callback(
            '/\\\\(?:o[0-9]*|x[0-9a-fA-F]{0,2}|u[0-9a-fA-F]{0,4}|U[0-9a-fA-F]{0,8}|0[0-9]*|.?)/s',
            static function (array $match): string {
                $escape = substr($match[0], 1);
                if (isset(self::ESCAPES[$escape])) {
                    return self::ESCAPES[$escape];
                }
                if (preg_match('/\A(?:x[0-9a-fA-F]{2}|u[0-9a-fA-F]{4}|U[0-9a-fA-F]{8}|o[0-7]{1,3})\z/', $escape)) {
                    $value = intval(substr($escape, 1), $escape[0] === 'o' ? 8 : 16);
                    if ($value <= 0x10ffff && ($value < 0xd800 || $value > 0xdfff)
                        && ($escape[0] !== 'o' || $value <= 0xff)) {
                        return mb_chr($value, 'UTF-8');
                    }
                }
                throw new InvalidArgumentException("Invalid string escape '\\$escape'.");
            },
            $content,
        );
    }

    private static function commandString(string $text): string
    {
        $lines = explode("\n", $text);
        array_shift($lines);
        array_pop($lines);
        $indentation = null;
        foreach ($lines as $line) {
            $trimmed = ltrim($line, ' ');
            if ($trimmed !== '') {
                $indentation = strlen($line) - strlen($trimmed);
                break;
            }
        }
        if ($indentation === null) {
            return implode("\n", array_fill(0, count($lines), ''));
        }

        $seenContent = false;
        foreach ($lines as &$line) {
            self::validateStringContent($line);
            $trimmed = ltrim($line, ' ');
            $leading = strlen($line) - strlen($trimmed);
            if ($trimmed !== '') {
                if ($leading < $indentation || str_starts_with($trimmed, '"""')) {
                    throw new InvalidArgumentException('Invalid command string indentation or closing delimiter.');
                }
                $seenContent = true;
            } elseif (!$seenContent && $leading > $indentation) {
                throw new InvalidArgumentException('Invalid indentation before the first command string content line.');
            }
            $line = substr($line, min($indentation, $leading));
        }
        unset($line);

        return implode("\n", $lines);
    }

    private static function validateStringContent(string $text): void
    {
        if (preg_match('/[\x00-\x08\x0B-\x1F]/', $text)) {
            throw new InvalidArgumentException('String contains a disallowed control character.');
        }
    }
}
