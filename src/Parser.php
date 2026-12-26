<?php

declare(strict_types=1);

namespace Yini;

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\InputStream;
use Yini\Exception\FileReadException;
use Yini\Exception\ParseException;
use Yini\Internal\ContextualTokenSource;
use Yini\Internal\DocumentVisitor;
use Yini\Internal\ErrorListener;
use Yini\Internal\Generated\YiniLexer;
use Yini\Internal\Generated\YiniParser;

final class Parser
{
    public function load(string $path, bool $strict = false): ParseResult
    {
        if ($path === '' || str_contains($path, "\0") || !is_file($path)) {
            throw new FileReadException("Cannot read YINI file '$path'.");
        }

        $source = @file_get_contents($path);
        if ($source === false) {
            throw new FileReadException("Cannot read YINI file '$path'.");
        }

        return $this->parse($source, $strict);
    }

    public function parse(string $source, bool $strict = false): ParseResult
    {
        if (!mb_check_encoding($source, 'UTF-8')) {
            throw new ParseException([new Diagnostic('Expected UTF-8 input.')]);
        }

        $warnings = [];
        preg_match_all('/\r\n|\r|\n/', $source, $endings);
        $firstEnding = $endings[0][0] ?? null;
        foreach ($endings[0] as $index => $ending) {
            if ($ending !== $firstEnding) {
                $diagnostic = new Diagnostic('Mixed line endings.', $index + 1, 1, 'mixed-line-endings');
                if ($strict) {
                    throw new ParseException([$diagnostic]);
                }
                $warnings[] = $diagnostic;
                break;
            }
        }

        if (str_starts_with($source, "\xEF\xBB\xBF")) {
            $source = substr($source, 3);
        }
        $source = str_replace(["\r\n", "\r"], "\n", $source);
        $input = InputStream::fromString($source);
        $listener = new ErrorListener();
        $lexer = new YiniLexer($input);
        $lexer->removeErrorListeners();
        $lexer->addErrorListener($listener);

        $tokenSource = new ContextualTokenSource($lexer);
        $tokens = new CommonTokenStream($tokenSource);
        $parser = new YiniParser($tokens);
        $parser->removeErrorListeners();
        $parser->addErrorListener($listener);
        $tree = $parser->yini();

        if ($strict && $tokenSource->misplacedShebangs !== []) {
            throw new ParseException([...$tokenSource->misplacedShebangs, ...$listener->errors], $warnings);
        }
        $warnings = [...$warnings, ...$tokenSource->misplacedShebangs];
        if ($listener->errors !== []) {
            throw new ParseException($listener->errors, $warnings);
        }

        return (new DocumentVisitor($strict, $input, $tokens, $source, $warnings))->visitYini($tree);
    }
}
