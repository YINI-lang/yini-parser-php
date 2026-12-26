<?php

declare(strict_types=1);

namespace Yini\Internal;

use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
use Antlr\Antlr4\Runtime\Error\Listeners\BaseErrorListener;
use Antlr\Antlr4\Runtime\Recognizer;
use Yini\Diagnostic;

/** @internal */
final class ErrorListener extends BaseErrorListener
{
    /** @var list<Diagnostic> */
    public array $errors = [];

    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $exception,
    ): void {
        $this->errors[] = new Diagnostic("Invalid YINI syntax ($msg).", $line, $charPositionInLine + 1);
    }
}
