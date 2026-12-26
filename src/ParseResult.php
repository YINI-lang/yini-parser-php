<?php

declare(strict_types=1);

namespace Yini;

use stdClass;

final readonly class ParseResult
{
    /** @param list<Diagnostic> $warnings */
    public function __construct(public stdClass $data, public array $warnings)
    {
    }
}
