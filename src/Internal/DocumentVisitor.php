<?php

declare(strict_types=1);

namespace Yini\Internal;

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\InputStream;
use Antlr\Antlr4\Runtime\Token;
use InvalidArgumentException;
use stdClass;
use Yini\Diagnostic;
use Yini\Exception\ParseException;
use Yini\Internal\Generated\Context;
use Yini\Internal\Generated\YiniLexer;
use Yini\Internal\Generated\YiniParserBaseVisitor;
use Yini\ParseResult;

/** @internal */
final class DocumentVisitor extends YiniParserBaseVisitor
{
    /** @var list<string> */
    private array $lines;

    /** @var array<int, array<string, true>> */
    private array $sections = [];

    /** @param list<Diagnostic> $warnings */
    public function __construct(
        private readonly bool $strict,
        private readonly InputStream $input,
        private readonly CommonTokenStream $tokens,
        string $source,
        private array $warnings,
    ) {
        $this->lines = explode("\n", $source);
    }

    public function visitYini(Context\YiniContext $context): ParseResult
    {
        $root = new stdClass();
        $stack = [$root];
        $declared = false;
        $hasContent = false;
        $topLevelSections = 0;
        $eof = $context->EOF()->getSymbol();

        foreach ($this->tokens->getTokens(0, $eof->getTokenIndex()) ?? [] as $token) {
            if (in_array($token->getType(), [YiniLexer::DISABLED_LINE, YiniLexer::FULL_LINE_COMMENT], true)
                && !$this->startsLine($token)) {
                $this->fail('A full-line comment or disabled line must start its line.', $token);
            }
        }

        foreach ($context->stmt() as $statement) {
            $token = $statement->getStart();
            if ($statement->eol() || $statement->full_line_comment_stmt() || $statement->disabled_line_stmt()) {
                continue;
            }
            if ($statement->meta_stmt()) {
                $directive = $statement->meta_stmt()->directive()?->yini_directive();
                if ($directive === null || $declared || $hasContent || !$this->startsLine($token)) {
                    $this->fail('Invalid or misplaced @yini directive.', $token);
                }
                $declared = true;
                $mode = strtolower($directive->yini_mode_declaration()?->getText() ?? '');
                $this->validateMode($mode, $token);
                continue;
            }

            $hasContent = true;
            if ($statement->SECTION_HEAD()) {
                if (!$this->startsLine($token)) {
                    $this->fail('A section header must start its line.', $token);
                }
                [$depth, $name] = $this->sectionHeader($token);
                if ($depth > count($stack)) {
                    $this->fail('A section cannot skip a nesting level.', $token);
                }
                if ($depth === 1 && ++$topLevelSections > 1 && $this->strict) {
                    $this->fail('Strict mode requires exactly one top-level section.', $token);
                }
                $parent = $stack[$depth - 1];
                if (property_exists($parent, $name)) {
                    $this->fail("Duplicate section or member name '$name'.", $token);
                }
                $this->sections[spl_object_id($parent)][$name] = true;
                $section = new stdClass();
                $parent->{$name} = $section;
                $stack = array_slice($stack, 0, $depth);
                $stack[] = $section;
                continue;
            }

            $member = $statement->assignment()?->member();
            if ($member === null) {
                $this->fail('Invalid section header or assignment.', $token);
            }
            if (count($stack) === 1 && $this->strict) {
                $this->fail('Strict mode requires members to belong to a section.', $token);
            }
            $container = $stack[array_key_last($stack)];
            $name = $this->identifier($member->identifier()->getStart());
            $equals = $member->EQ()->getSymbol();
            $this->requireSameLine($member->identifier()->getStop(), $equals);
            $value = $member->value();
            if ($value !== null) {
                $this->requireSameLine($equals, $value->getStart());
                $decoded = $this->visitValue($value);
            } else {
                if ($this->strict) {
                    $this->fail('Strict mode requires an explicit value.', $equals);
                }
                $this->warn('An empty value is treated as null.', $equals);
                $decoded = null;
            }
            $this->addMember($container, $name, $decoded, $token);
        }

        $terminator = $context->terminal_stmt()?->getStart();
        if ($terminator !== null && !$this->startsLine($terminator)) {
            $this->fail('The /END terminator must start its line.', $terminator);
        }
        if ($this->strict && $topLevelSections !== 1) {
            $this->fail('Strict mode requires exactly one top-level section.', $eof);
        }
        if ($this->strict && $terminator === null) {
            $this->fail('Strict mode requires the /END terminator.', $eof);
        }
        if (!$hasContent) {
            $this->warn('The document has no meaningful content.', $eof, 'empty-document');
        }

        return new ParseResult($root, $this->warnings);
    }

    public function visitValue(Context\ValueContext $context): mixed
    {
        if ($context->list_literal()) {
            return $this->visitList_literal($context->list_literal());
        }
        if ($context->object_literal()) {
            return $this->visitObject_literal($context->object_literal());
        }
        if ($context->concat_expression()) {
            return $this->visitConcat_expression($context->concat_expression());
        }
        return $this->scalar($context->scalar_value());
    }

    public function visitList_literal(Context\List_literalContext $context): array
    {
        $elements = $context->elements();
        if ($elements === null) {
            return [];
        }
        foreach ($elements->COMMA() as $node) {
            $comma = $node->getSymbol();
            if ($this->startsLine($comma)) {
                $this->fail('A list line cannot start with a comma.', $comma);
            }
        }
        $this->checkTrailingComma($elements->getStop());

        $values = [];
        foreach ($elements->value() as $value) {
            $values[] = $this->visitValue($value);
        }

        return $values;
    }

    public function visitObject_literal(Context\Object_literalContext $context): stdClass
    {
        $object = new stdClass();
        $members = $context->object_members();
        if ($members === null) {
            return $object;
        }
        $this->checkTrailingComma($members->getStop());
        foreach ($members->object_member() as $member) {
            $identifier = $member->identifier()->getStart();
            $separator = $member->object_member_separator()->getStart();
            $value = $member->value();
            if ($this->strict && $separator->getType() === YiniLexer::EQ) {
                $this->fail('Strict mode requires a colon between an inline object key and its value.', $separator);
            }
            $this->requireSameLine($identifier, $separator);
            $this->requireSameLine($separator, $value->getStart());
            $name = $this->identifier($identifier);
            $this->addMember($object, $name, $this->visitValue($value), $identifier);
        }

        return $object;
    }

    public function visitConcat_expression(Context\Concat_expressionContext $context): string
    {
        $previous = $context->STRING()->getSymbol();
        $result = $this->decodeString($previous);
        foreach ($context->concat_tail() as $tail) {
            $this->requireSameLine($previous, $tail->getStart());
            $operand = $tail->concat_operand();
            if ($this->strict && $operand->STRING() === null) {
                $this->fail('Strict mode requires string literals in concatenation.', $operand->getStart());
            }
            $value = $this->scalar($operand);
            $result .= match (true) {
                $operand->number_literal() !== null => $this->numberText($operand->getText(), $value),
                $value === true => 'true',
                $value === false => 'false',
                $value === null => 'null',
                default => $value,
            };
            $previous = $operand->getStop();
        }

        return $result;
    }

    private function scalar(Context\Scalar_valueContext|Context\Concat_operandContext $context): int|float|string|bool|null
    {
        $start = $context->getStart();
        if ($context->number_literal()) {
            $stop = $context->getStop();
            if ($start !== $stop && $start->getStopIndex() + 1 !== $stop->getStartIndex()) {
                $this->fail('A numeric sign must immediately precede the number.', $start);
            }
            if (str_starts_with($stop->getText(), '%')) {
                $this->warn('The % binary prefix is deprecated. Use 0b instead.', $stop);
            }
            try {
                return ValueDecoder::number($context->getText());
            } catch (InvalidArgumentException $exception) {
                $this->fail($exception->getMessage(), $start);
            }
        }

        return match ($start->getType()) {
            YiniLexer::STRING => $this->decodeString($start),
            YiniLexer::BOOLEAN_TRUE => true,
            YiniLexer::BOOLEAN_FALSE => false,
            YiniLexer::NULL => null,
        };
    }

    private function numberText(string $text, int|float $value): string
    {
        $spelling = strtolower(str_replace('_', '', ltrim($text, '+')));
        if (preg_match('/\A-?(?:0[xboz]|hex:|%)/', $spelling)) {
            return $value === 0 && str_starts_with($spelling, '-') ? '-0' : (string) $value;
        }
        return str_replace('e+', 'e', $spelling);
    }

    /** @return array{int, string} */
    private function sectionHeader(Token $token): array
    {
        $pattern = <<<'REGEX'
        ~\A(?<marker>[\^<>§])(?:(?<depth>[1-9][0-9]*)[ \t]+|(?<repeat>(?:_?\k<marker>)*))(?:[ \t]|/\*[^\n]*?\*/)*(?<name>`(?:\\[`\\]|[^`\\])*`|[A-Za-z_][A-Za-z_0-9.]*)~u
        REGEX;
        if (!preg_match($pattern, $token->getText(), $parts)) {
            $this->fail('Invalid section header.', $token);
        }
        $depth = $parts['depth'] === '' ? 1 + substr_count($parts['repeat'], $parts['marker']) : (int) $parts['depth'];
        if ($depth > 255 || ($parts['depth'] === '' && $depth > 9)) {
            $this->fail('Invalid section depth.', $token);
        }
        try {
            return [$depth, ValueDecoder::identifier($parts['name'])];
        } catch (InvalidArgumentException $exception) {
            $this->fail($exception->getMessage(), $token);
        }
    }

    private function validateMode(string $mode, Token $token): void
    {
        if (!in_array($mode, ['', 'lenient', 'strict'], true)) {
            $this->fail("Unknown YINI mode '$mode'.", $token);
        }
        if ($mode === 'strict' && !$this->strict) {
            $this->fail('The document declares strict mode. Enable strict mode to read it.', $token);
        }
        if ($mode === 'lenient' && $this->strict) {
            $this->warn('The document declares lenient mode and is being read in strict mode.', $token);
        }
    }

    private function identifier(Token $token): string
    {
        try {
            return ValueDecoder::identifier($token->getText());
        } catch (InvalidArgumentException $exception) {
            $this->fail($exception->getMessage(), $token);
        }
    }

    private function decodeString(Token $token): string
    {
        $text = $token->getText();
        if (str_starts_with($text, 'command"""')) {
            $closingLine = $this->lines[$token->getLine() - 1 + substr_count($text, "\n")];
            if (!preg_match('/\A *"""\z/', $closingLine)) {
                $this->fail('A command string must close on its own line.', $token);
            }
        }
        try {
            return ValueDecoder::string($text);
        } catch (InvalidArgumentException $exception) {
            $this->fail($exception->getMessage(), $token);
        }
    }

    private function addMember(stdClass $object, string $key, mixed $value, Token $token): void
    {
        if (property_exists($object, $key)) {
            if ($this->strict || isset($this->sections[spl_object_id($object)][$key])) {
                $this->fail("Duplicate member or section name '$key'.", $token);
            }
            $this->warn("Duplicate member '$key'. The first value is kept.", $token, 'duplicate-key');
            return;
        }
        $object->{$key} = $value;
    }

    private function startsLine(Token $token): bool
    {
        $prefix = mb_substr($this->lines[$token->getLine() - 1] ?? '', 0, $token->getCharPositionInLine(), 'UTF-8');
        return strspn($prefix, " \t") === strlen($prefix);
    }

    private function requireSameLine(Token $first, Token $next): void
    {
        $gap = $this->input->getText($first->getStopIndex() + 1, $next->getStartIndex() - 1);
        if (str_contains($gap, "\n")) {
            $this->fail('These tokens must appear on the same logical line.', $next);
        }
    }

    private function checkTrailingComma(Token $token): void
    {
        if ($this->strict && $token->getType() === YiniLexer::COMMA) {
            $this->fail('Strict mode forbids a trailing comma.', $token);
        }
    }

    private function warn(string $message, Token $token, ?string $code = null): void
    {
        $this->warnings[] = new Diagnostic($message, $token->getLine(), $token->getCharPositionInLine() + 1, $code);
    }

    private function fail(string $message, Token $token): never
    {
        $diagnostic = new Diagnostic($message, $token->getLine(), $token->getCharPositionInLine() + 1);
        throw new ParseException([$diagnostic], $this->warnings);
    }
}
