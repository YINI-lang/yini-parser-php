<?php

declare(strict_types=1);

namespace Yini;

final readonly class Diagnostic
{
    public function __construct(
        public string $message,
        public ?int $line = null,
        public ?int $column = null,
        public ?string $code = null,
    ) {
    }

    public function __toString(): string
    {
        $message = $this->code === null ? $this->message : "[$this->code] $this->message";
        return $this->line === null ? $message : "{$this->line}:{$this->column}: $message";
    }
}
