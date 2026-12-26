<?php

declare(strict_types=1);

namespace Yini\Exception;

use RuntimeException;
use Yini\Diagnostic;

final class ParseException extends RuntimeException
{
    /**
     * @param non-empty-list<Diagnostic> $diagnostics
     * @param list<Diagnostic> $warnings
     */
    public function __construct(public readonly array $diagnostics, public readonly array $warnings = [])
    {
        parent::__construct((string) $diagnostics[0]);
    }
}
