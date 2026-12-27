<?php

declare(strict_types=1);

namespace Yini\Tests\Integration;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Yini\Exception\ParseException;
use Yini\Parser;

final class ParserModeTest extends TestCase
{
    /** @return array<string, array{string, string, string}> */
    public static function lenientDocuments(): array
    {
        return [
            'empty value' => ["^ App\nvalue =\n/END", '{"App":{"value":null}}', 'explicit value'],
            'trailing list comma' => ["^ App\nvalues = [2,]\n/END", '{"App":{"values":[2]}}', 'trailing comma'],
            'trailing object comma' => [
                "^ App\nvalues = { speed: 5, }\n/END",
                '{"App":{"values":{"speed":5}}}',
                'trailing comma',
            ],
            'equals in an inline object' => [
                "^ App\nvalues = { speed = 5 }\n/END",
                '{"App":{"values":{"speed":5}}}',
                'requires a colon',
            ],
            'first duplicate key wins' => [
                "^ App\nport = 80\nport = 81\n/END",
                '{"App":{"port":80}}',
                'Duplicate member',
            ],
            'numeric string concatenation' => [
                "^ App\nlabel = \"v\" + 1_000\n/END",
                '{"App":{"label":"v1000"}}',
                'requires string literals',
            ],
            'root member' => ["ready = true\n^ App\n/END", '{"ready":true,"App":{}}', 'members to belong to a section'],
            'multiple top-level sections' => [
                "^ Input\n^ Output\n/END",
                '{"Input":{},"Output":{}}',
                'exactly one top-level section',
            ],
            'missing document terminator' => ["^ App\nready = true", '{"App":{"ready":true}}', 'requires the /END'],
        ];
    }

    #[DataProvider('lenientDocuments')]
    public function testAcceptsDocumentOnlyInLenientMode(
        string $source,
        string $expectedJson,
        string $strictError,
    ): void {
        // 1. Arrange.
        $parser = new Parser();

        // 2. Act.
        $result = $parser->parse($source);

        // 3. Assert the exact JSON shape and scalar types.
        self::assertSame($expectedJson, json_encode($result->data, JSON_THROW_ON_ERROR));

        // The same input violates strict rules.
        $this->expectException(ParseException::class);
        $this->expectExceptionMessage($strictError);
        $parser->parse($source, strict: true);
    }

    /** @return iterable<string, array{string, bool, string}> */
    public static function invalidSectionTrees(): iterable
    {
        $documents = [
            'skipped nesting level' => ["^ App\n^^^ Child\n/END", 'cannot skip a nesting level'],
            'duplicate sibling section' => ["^ App\n^^ Child\n^^ Child\n/END", "Duplicate section or member name 'Child'"],
            'section and member collision' => ["^ App\nChild = null\n^^ Child\n/END", "Duplicate section or member name 'Child'"],
        ];

        foreach ($documents as $name => [$source, $message]) {
            yield "$name in lenient mode" => [$source, false, $message];
            yield "$name in strict mode" => [$source, true, $message];
        }
    }

    #[DataProvider('invalidSectionTrees')]
    public function testRejectsInvalidSectionTrees(string $source, bool $strict, string $message): void
    {
        // 1. Arrange the expected failure.
        $this->expectException(ParseException::class);
        $this->expectExceptionMessage($message);

        // 2. Act.
        (new Parser())->parse($source, strict: $strict);
    }

    public function testStrictDeclarationDoesNotSwitchDefaultMode(): void
    {
        // 1. Arrange.
        $source = "@yini strict\n^ App\nvalue = true\n/END";
        $this->expectException(ParseException::class);
        $this->expectExceptionMessage('The document declares strict mode');

        // 2. Act.
        (new Parser())->parse($source);
    }

    public function testLenientDeclarationWarnsInStrictMode(): void
    {
        // 1. Arrange.
        $source = "@yini lenient\n^ App\nvalue = true\n/END";

        // 2. Act.
        $result = (new Parser())->parse($source, strict: true);

        // 3. Assert.
        self::assertTrue($result->data->App->value);
        self::assertCount(1, $result->warnings);
        self::assertStringContainsString('declares lenient mode', $result->warnings[0]->message);
    }

    public function testPreservesSectionsAndEmptyCollectionTypes(): void
    {
        // 1. Arrange.
        $source = "^ App\n^2 Server\nlimits = { hex:16, flags: [] }\n^^ Worker\noptions = {}\n/END";

        // 2. Act.
        $result = (new Parser())->parse($source, strict: true);

        // 3. Assert.
        self::assertSame(
            '{"App":{"Server":{"limits":{"hex":16,"flags":[]}},"Worker":{"options":{}}}}',
            json_encode($result->data, JSON_THROW_ON_ERROR),
        );
        self::assertSame([], $result->warnings);
    }
}
