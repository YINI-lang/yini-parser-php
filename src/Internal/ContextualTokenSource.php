<?php

declare(strict_types=1);

namespace Yini\Internal;

use Antlr\Antlr4\Runtime\CommonToken;
use Antlr\Antlr4\Runtime\IntStream;
use Antlr\Antlr4\Runtime\Token;
use Antlr\Antlr4\Runtime\TokenFactory;
use Antlr\Antlr4\Runtime\TokenSource;
use Yini\Diagnostic;
use Yini\Internal\Generated\YiniLexer;

/** @internal */
final class ContextualTokenSource implements TokenSource
{
    /** @var list<Diagnostic> */
    public array $misplacedShebangs = [];

    /** @var list<int> */
    private array $delimiters = [];

    private ?int $previousType = null;

    public function __construct(private readonly YiniLexer $lexer)
    {
    }

    public function nextToken(): ?Token
    {
        /** @var CommonToken $token */
        $token = $this->lexer->nextToken();
        $type = $token->getType();
        if ($type === YiniLexer::SHEBANG && $token->getStartIndex() !== 0) {
            $this->misplacedShebangs[] = new Diagnostic(
                'The shebang must begin at the start of the document.',
                $token->getLine(),
                $token->getCharPositionInLine() + 1,
                'misplaced-shebang',
            );
            if (!str_ends_with($token->getText(), "\n")) {
                return $this->lexer->nextToken();
            }
            // The misplaced shebang is a comment, so only its newline is significant.
            $token->setType(YiniLexer::NL);
            return $token;
        }

        if ($type === YiniLexer::NUMBER
            && strncasecmp($token->getText(), 'hex:', 4) === 0
            && end($this->delimiters) === YiniLexer::OC
            && in_array($this->previousType, [YiniLexer::OC, YiniLexer::COMMA], true)) {
            // Emit the object key and let ANTLR read the colon and value in context.
            $this->getInputStream()->seek($token->getStartIndex() + 3);
            $this->lexer->setCharPositionInLine($token->getCharPositionInLine() + 3);
            $this->lexer->hitEOF = false;
            $token->setStopIndex($token->getStartIndex() + 2);
            $type = YiniLexer::KEY;
            $token->setType($type);
        }

        if (in_array($type, [YiniLexer::OC, YiniLexer::OB], true)) {
            $this->delimiters[] = $type;
        } elseif (in_array($type, [YiniLexer::CC, YiniLexer::CB], true)) {
            array_pop($this->delimiters);
        }
        if (!in_array($type, [YiniLexer::NL, YiniLexer::DISABLED_LINE, YiniLexer::FULL_LINE_COMMENT], true)) {
            $this->previousType = $type;
        }

        return $token;
    }

    public function getLine(): int
    {
        return $this->lexer->getLine();
    }

    public function getCharPositionInLine(): int
    {
        return $this->lexer->getCharPositionInLine();
    }

    public function getInputStream(): ?IntStream
    {
        return $this->lexer->getInputStream();
    }

    public function getSourceName(): string
    {
        return $this->lexer->getSourceName();
    }

    public function setTokenFactory(TokenFactory $factory): void
    {
        $this->lexer->setTokenFactory($factory);
    }

    public function getTokenFactory(): TokenFactory
    {
        return $this->lexer->getTokenFactory();
    }
}
