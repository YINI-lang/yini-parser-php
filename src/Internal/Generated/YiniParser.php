<?php

/*
 * Generated from grammar/v1.0.0-rc.7/YiniParser.g4 by ANTLR 4.13.2
 */

namespace Yini\Internal\Generated {
	use Antlr\Antlr4\Runtime\Atn\ATN;
	use Antlr\Antlr4\Runtime\Atn\ATNDeserializer;
	use Antlr\Antlr4\Runtime\Atn\ParserATNSimulator;
	use Antlr\Antlr4\Runtime\Dfa\DFA;
	use Antlr\Antlr4\Runtime\Error\Exceptions\FailedPredicateException;
	use Antlr\Antlr4\Runtime\Error\Exceptions\NoViableAltException;
	use Antlr\Antlr4\Runtime\PredictionContexts\PredictionContextCache;
	use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
	use Antlr\Antlr4\Runtime\RuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\TokenStream;
	use Antlr\Antlr4\Runtime\Vocabulary;
	use Antlr\Antlr4\Runtime\VocabularyImpl;
	use Antlr\Antlr4\Runtime\RuntimeMetaData;
	use Antlr\Antlr4\Runtime\Parser;

	final class YiniParser extends Parser
	{
		public const SHEBANG = 1, YINI_TOKEN = 2, INCLUDE_TOKEN = 3, DEPRECATED_TOKEN = 4, 
               TERMINAL_TOKEN = 5, SECTION_HEAD = 6, INVALID_SECTION_HEAD = 7, 
               BOOLEAN_FALSE = 8, BOOLEAN_TRUE = 9, NULL = 10, EMPTY_OBJECT = 11, 
               EMPTY_LIST = 12, STRING = 13, NUMBER = 14, CARET = 15, SS = 16, 
               GT = 17, LT = 18, EQ = 19, COMMA = 20, COLON = 21, OB = 22, 
               CB = 23, OC = 24, CC = 25, PLUS = 26, MINUS = 27, DOLLAR = 28, 
               PC = 29, AT = 30, SEMICOLON = 31, NL = 32, WS = 33, BLOCK_COMMENT = 34, 
               DISABLED_LINE = 35, FULL_LINE_COMMENT = 36, INLINE_COMMENT = 37, 
               KEY = 38, IDENT_INVALID = 39, REST = 40, META_INVALID = 41;

		public const RULE_yini = 0, RULE_prolog = 1, RULE_terminal_stmt = 2, RULE_terminal_trivia = 3, 
               RULE_stmt = 4, RULE_full_line_comment_stmt = 5, RULE_disabled_line_stmt = 6, 
               RULE_invalid_section_stmt = 7, RULE_meta_stmt = 8, RULE_directive = 9, 
               RULE_yini_directive = 10, RULE_yini_mode_declaration = 11, 
               RULE_annotation = 12, RULE_eol = 13, RULE_line_end = 14, 
               RULE_assignment = 15, RULE_identifier = 16, RULE_member = 17, 
               RULE_value = 18, RULE_scalar_value = 19, RULE_concat_expression = 20, 
               RULE_concat_tail = 21, RULE_concat_operand = 22, RULE_string_literal = 23, 
               RULE_object_literal = 24, RULE_object_members = 25, RULE_object_member = 26, 
               RULE_object_member_separator = 27, RULE_list_literal = 28, 
               RULE_elements = 29, RULE_multiline_trivia = 30, RULE_number_literal = 31, 
               RULE_null_literal = 32, RULE_boolean_literal = 33, RULE_bad_meta_text = 34, 
               RULE_bad_member = 35;

		/**
		 * @var array<string>
		 */
		public const RULE_NAMES = [
			'yini', 'prolog', 'terminal_stmt', 'terminal_trivia', 'stmt', 'full_line_comment_stmt', 
			'disabled_line_stmt', 'invalid_section_stmt', 'meta_stmt', 'directive', 
			'yini_directive', 'yini_mode_declaration', 'annotation', 'eol', 'line_end', 
			'assignment', 'identifier', 'member', 'value', 'scalar_value', 'concat_expression', 
			'concat_tail', 'concat_operand', 'string_literal', 'object_literal', 
			'object_members', 'object_member', 'object_member_separator', 'list_literal', 
			'elements', 'multiline_trivia', 'number_literal', 'null_literal', 'boolean_literal', 
			'bad_meta_text', 'bad_member'
		];

		/**
		 * @var array<string|null>
		 */
		private const LITERAL_NAMES = [
		    null, null, null, null, null, null, null, null, null, null, null, 
		    "'{}'", "'[]'", null, null, "'^'", "'\\u00A7'", "'>'", "'<'", "'='", 
		    "','", "':'", "'['", "']'", "'{'", "'}'", "'+'", "'-'", "'\$'", "'%'", 
		    "'@'", "';'"
		];

		/**
		 * @var array<string>
		 */
		private const SYMBOLIC_NAMES = [
		    null, "SHEBANG", "YINI_TOKEN", "INCLUDE_TOKEN", "DEPRECATED_TOKEN", 
		    "TERMINAL_TOKEN", "SECTION_HEAD", "INVALID_SECTION_HEAD", "BOOLEAN_FALSE", 
		    "BOOLEAN_TRUE", "NULL", "EMPTY_OBJECT", "EMPTY_LIST", "STRING", "NUMBER", 
		    "CARET", "SS", "GT", "LT", "EQ", "COMMA", "COLON", "OB", "CB", "OC", 
		    "CC", "PLUS", "MINUS", "DOLLAR", "PC", "AT", "SEMICOLON", "NL", "WS", 
		    "BLOCK_COMMENT", "DISABLED_LINE", "FULL_LINE_COMMENT", "INLINE_COMMENT", 
		    "KEY", "IDENT_INVALID", "REST", "META_INVALID"
		];

		private const SERIALIZED_ATN =
			[4, 1, 41, 340, 2, 0, 7, 0, 2, 1, 7, 1, 2, 2, 7, 2, 2, 3, 7, 3, 2, 4, 
		    7, 4, 2, 5, 7, 5, 2, 6, 7, 6, 2, 7, 7, 7, 2, 8, 7, 8, 2, 9, 7, 9, 
		    2, 10, 7, 10, 2, 11, 7, 11, 2, 12, 7, 12, 2, 13, 7, 13, 2, 14, 7, 
		    14, 2, 15, 7, 15, 2, 16, 7, 16, 2, 17, 7, 17, 2, 18, 7, 18, 2, 19, 
		    7, 19, 2, 20, 7, 20, 2, 21, 7, 21, 2, 22, 7, 22, 2, 23, 7, 23, 2, 
		    24, 7, 24, 2, 25, 7, 25, 2, 26, 7, 26, 2, 27, 7, 27, 2, 28, 7, 28, 
		    2, 29, 7, 29, 2, 30, 7, 30, 2, 31, 7, 31, 2, 32, 7, 32, 2, 33, 7, 
		    33, 2, 34, 7, 34, 2, 35, 7, 35, 1, 0, 3, 0, 74, 8, 0, 1, 0, 5, 0, 
		    77, 8, 0, 10, 0, 12, 0, 80, 9, 0, 1, 0, 3, 0, 83, 8, 0, 1, 0, 1, 0, 
		    1, 1, 1, 1, 5, 1, 89, 8, 1, 10, 1, 12, 1, 92, 9, 1, 1, 1, 4, 1, 95, 
		    8, 1, 11, 1, 12, 1, 96, 3, 1, 99, 8, 1, 1, 2, 1, 2, 5, 2, 103, 8, 
		    2, 10, 2, 12, 2, 106, 9, 2, 1, 3, 1, 3, 3, 3, 110, 8, 3, 1, 4, 1, 
		    4, 1, 4, 1, 4, 1, 4, 1, 4, 1, 4, 1, 4, 3, 4, 120, 8, 4, 1, 5, 1, 5, 
		    3, 5, 124, 8, 5, 1, 6, 1, 6, 1, 7, 1, 7, 1, 8, 1, 8, 1, 8, 1, 8, 1, 
		    8, 3, 8, 135, 8, 8, 1, 9, 1, 9, 1, 9, 3, 9, 140, 8, 9, 1, 9, 3, 9, 
		    143, 8, 9, 1, 10, 1, 10, 3, 10, 147, 8, 10, 1, 10, 1, 10, 1, 11, 1, 
		    11, 1, 12, 1, 12, 1, 12, 1, 13, 4, 13, 157, 8, 13, 11, 13, 12, 13, 
		    158, 1, 14, 1, 14, 3, 14, 163, 8, 14, 1, 15, 1, 15, 1, 15, 1, 16, 
		    1, 16, 1, 17, 1, 17, 1, 17, 3, 17, 173, 8, 17, 1, 18, 1, 18, 1, 18, 
		    1, 18, 3, 18, 179, 8, 18, 1, 19, 1, 19, 1, 19, 1, 19, 3, 19, 185, 
		    8, 19, 1, 20, 1, 20, 4, 20, 189, 8, 20, 11, 20, 12, 20, 190, 1, 21, 
		    1, 21, 5, 21, 195, 8, 21, 10, 21, 12, 21, 198, 9, 21, 1, 21, 1, 21, 
		    1, 22, 1, 22, 1, 22, 1, 22, 1, 22, 3, 22, 207, 8, 22, 1, 23, 1, 23, 
		    1, 24, 1, 24, 5, 24, 213, 8, 24, 10, 24, 12, 24, 216, 9, 24, 1, 24, 
		    3, 24, 219, 8, 24, 1, 24, 5, 24, 222, 8, 24, 10, 24, 12, 24, 225, 
		    9, 24, 1, 24, 1, 24, 3, 24, 229, 8, 24, 1, 25, 1, 25, 5, 25, 233, 
		    8, 25, 10, 25, 12, 25, 236, 9, 25, 1, 25, 1, 25, 5, 25, 240, 8, 25, 
		    10, 25, 12, 25, 243, 9, 25, 1, 25, 5, 25, 246, 8, 25, 10, 25, 12, 
		    25, 249, 9, 25, 1, 25, 5, 25, 252, 8, 25, 10, 25, 12, 25, 255, 9, 
		    25, 1, 25, 3, 25, 258, 8, 25, 1, 26, 1, 26, 1, 26, 1, 26, 1, 27, 1, 
		    27, 1, 28, 1, 28, 5, 28, 268, 8, 28, 10, 28, 12, 28, 271, 9, 28, 1, 
		    28, 3, 28, 274, 8, 28, 1, 28, 5, 28, 277, 8, 28, 10, 28, 12, 28, 280, 
		    9, 28, 1, 28, 1, 28, 3, 28, 284, 8, 28, 1, 29, 1, 29, 5, 29, 288, 
		    8, 29, 10, 29, 12, 29, 291, 9, 29, 1, 29, 1, 29, 5, 29, 295, 8, 29, 
		    10, 29, 12, 29, 298, 9, 29, 1, 29, 5, 29, 301, 8, 29, 10, 29, 12, 
		    29, 304, 9, 29, 1, 29, 5, 29, 307, 8, 29, 10, 29, 12, 29, 310, 9, 
		    29, 1, 29, 3, 29, 313, 8, 29, 1, 30, 1, 30, 1, 31, 3, 31, 318, 8, 
		    31, 1, 31, 1, 31, 1, 32, 1, 32, 1, 33, 1, 33, 1, 34, 1, 34, 1, 35, 
		    1, 35, 3, 35, 330, 8, 35, 1, 35, 1, 35, 1, 35, 3, 35, 335, 8, 35, 
		    1, 35, 3, 35, 338, 8, 35, 1, 35, 0, 0, 36, 0, 2, 4, 6, 8, 10, 12, 
		    14, 16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36, 38, 40, 42, 44, 46, 
		    48, 50, 52, 54, 56, 58, 60, 62, 64, 66, 68, 70, 0, 5, 2, 0, 8, 10, 
		    38, 38, 2, 0, 19, 19, 21, 21, 2, 0, 32, 32, 35, 36, 1, 0, 26, 27, 
		    1, 0, 8, 9, 362, 0, 73, 1, 0, 0, 0, 2, 98, 1, 0, 0, 0, 4, 100, 1, 
		    0, 0, 0, 6, 109, 1, 0, 0, 0, 8, 119, 1, 0, 0, 0, 10, 121, 1, 0, 0, 
		    0, 12, 125, 1, 0, 0, 0, 14, 127, 1, 0, 0, 0, 16, 134, 1, 0, 0, 0, 
		    18, 142, 1, 0, 0, 0, 20, 144, 1, 0, 0, 0, 22, 150, 1, 0, 0, 0, 24, 
		    152, 1, 0, 0, 0, 26, 156, 1, 0, 0, 0, 28, 162, 1, 0, 0, 0, 30, 164, 
		    1, 0, 0, 0, 32, 167, 1, 0, 0, 0, 34, 169, 1, 0, 0, 0, 36, 178, 1, 
		    0, 0, 0, 38, 184, 1, 0, 0, 0, 40, 186, 1, 0, 0, 0, 42, 192, 1, 0, 
		    0, 0, 44, 206, 1, 0, 0, 0, 46, 208, 1, 0, 0, 0, 48, 228, 1, 0, 0, 
		    0, 50, 230, 1, 0, 0, 0, 52, 259, 1, 0, 0, 0, 54, 263, 1, 0, 0, 0, 
		    56, 283, 1, 0, 0, 0, 58, 285, 1, 0, 0, 0, 60, 314, 1, 0, 0, 0, 62, 
		    317, 1, 0, 0, 0, 64, 321, 1, 0, 0, 0, 66, 323, 1, 0, 0, 0, 68, 325, 
		    1, 0, 0, 0, 70, 329, 1, 0, 0, 0, 72, 74, 3, 2, 1, 0, 73, 72, 1, 0, 
		    0, 0, 73, 74, 1, 0, 0, 0, 74, 78, 1, 0, 0, 0, 75, 77, 3, 8, 4, 0, 
		    76, 75, 1, 0, 0, 0, 77, 80, 1, 0, 0, 0, 78, 76, 1, 0, 0, 0, 78, 79, 
		    1, 0, 0, 0, 79, 82, 1, 0, 0, 0, 80, 78, 1, 0, 0, 0, 81, 83, 3, 4, 
		    2, 0, 82, 81, 1, 0, 0, 0, 82, 83, 1, 0, 0, 0, 83, 84, 1, 0, 0, 0, 
		    84, 85, 5, 0, 0, 1, 85, 1, 1, 0, 0, 0, 86, 90, 5, 1, 0, 0, 87, 89, 
		    3, 26, 13, 0, 88, 87, 1, 0, 0, 0, 89, 92, 1, 0, 0, 0, 90, 88, 1, 0, 
		    0, 0, 90, 91, 1, 0, 0, 0, 91, 99, 1, 0, 0, 0, 92, 90, 1, 0, 0, 0, 
		    93, 95, 3, 26, 13, 0, 94, 93, 1, 0, 0, 0, 95, 96, 1, 0, 0, 0, 96, 
		    94, 1, 0, 0, 0, 96, 97, 1, 0, 0, 0, 97, 99, 1, 0, 0, 0, 98, 86, 1, 
		    0, 0, 0, 98, 94, 1, 0, 0, 0, 99, 3, 1, 0, 0, 0, 100, 104, 5, 5, 0, 
		    0, 101, 103, 3, 6, 3, 0, 102, 101, 1, 0, 0, 0, 103, 106, 1, 0, 0, 
		    0, 104, 102, 1, 0, 0, 0, 104, 105, 1, 0, 0, 0, 105, 5, 1, 0, 0, 0, 
		    106, 104, 1, 0, 0, 0, 107, 110, 3, 26, 13, 0, 108, 110, 3, 10, 5, 
		    0, 109, 107, 1, 0, 0, 0, 109, 108, 1, 0, 0, 0, 110, 7, 1, 0, 0, 0, 
		    111, 120, 3, 26, 13, 0, 112, 120, 3, 10, 5, 0, 113, 120, 3, 12, 6, 
		    0, 114, 120, 5, 6, 0, 0, 115, 120, 3, 14, 7, 0, 116, 120, 3, 30, 15, 
		    0, 117, 120, 3, 16, 8, 0, 118, 120, 3, 70, 35, 0, 119, 111, 1, 0, 
		    0, 0, 119, 112, 1, 0, 0, 0, 119, 113, 1, 0, 0, 0, 119, 114, 1, 0, 
		    0, 0, 119, 115, 1, 0, 0, 0, 119, 116, 1, 0, 0, 0, 119, 117, 1, 0, 
		    0, 0, 119, 118, 1, 0, 0, 0, 120, 9, 1, 0, 0, 0, 121, 123, 5, 36, 0, 
		    0, 122, 124, 3, 26, 13, 0, 123, 122, 1, 0, 0, 0, 123, 124, 1, 0, 0, 
		    0, 124, 11, 1, 0, 0, 0, 125, 126, 5, 35, 0, 0, 126, 13, 1, 0, 0, 0, 
		    127, 128, 5, 7, 0, 0, 128, 15, 1, 0, 0, 0, 129, 135, 3, 18, 9, 0, 
		    130, 135, 3, 24, 12, 0, 131, 132, 3, 68, 34, 0, 132, 133, 3, 28, 14, 
		    0, 133, 135, 1, 0, 0, 0, 134, 129, 1, 0, 0, 0, 134, 130, 1, 0, 0, 
		    0, 134, 131, 1, 0, 0, 0, 135, 17, 1, 0, 0, 0, 136, 143, 3, 20, 10, 
		    0, 137, 139, 5, 3, 0, 0, 138, 140, 3, 46, 23, 0, 139, 138, 1, 0, 0, 
		    0, 139, 140, 1, 0, 0, 0, 140, 141, 1, 0, 0, 0, 141, 143, 3, 28, 14, 
		    0, 142, 136, 1, 0, 0, 0, 142, 137, 1, 0, 0, 0, 143, 19, 1, 0, 0, 0, 
		    144, 146, 5, 2, 0, 0, 145, 147, 3, 22, 11, 0, 146, 145, 1, 0, 0, 0, 
		    146, 147, 1, 0, 0, 0, 147, 148, 1, 0, 0, 0, 148, 149, 3, 28, 14, 0, 
		    149, 21, 1, 0, 0, 0, 150, 151, 5, 38, 0, 0, 151, 23, 1, 0, 0, 0, 152, 
		    153, 5, 4, 0, 0, 153, 154, 3, 28, 14, 0, 154, 25, 1, 0, 0, 0, 155, 
		    157, 5, 32, 0, 0, 156, 155, 1, 0, 0, 0, 157, 158, 1, 0, 0, 0, 158, 
		    156, 1, 0, 0, 0, 158, 159, 1, 0, 0, 0, 159, 27, 1, 0, 0, 0, 160, 163, 
		    3, 26, 13, 0, 161, 163, 5, 0, 0, 1, 162, 160, 1, 0, 0, 0, 162, 161, 
		    1, 0, 0, 0, 163, 29, 1, 0, 0, 0, 164, 165, 3, 34, 17, 0, 165, 166, 
		    3, 28, 14, 0, 166, 31, 1, 0, 0, 0, 167, 168, 7, 0, 0, 0, 168, 33, 
		    1, 0, 0, 0, 169, 170, 3, 32, 16, 0, 170, 172, 5, 19, 0, 0, 171, 173, 
		    3, 36, 18, 0, 172, 171, 1, 0, 0, 0, 172, 173, 1, 0, 0, 0, 173, 35, 
		    1, 0, 0, 0, 174, 179, 3, 40, 20, 0, 175, 179, 3, 38, 19, 0, 176, 179, 
		    3, 56, 28, 0, 177, 179, 3, 48, 24, 0, 178, 174, 1, 0, 0, 0, 178, 175, 
		    1, 0, 0, 0, 178, 176, 1, 0, 0, 0, 178, 177, 1, 0, 0, 0, 179, 37, 1, 
		    0, 0, 0, 180, 185, 3, 64, 32, 0, 181, 185, 3, 46, 23, 0, 182, 185, 
		    3, 62, 31, 0, 183, 185, 3, 66, 33, 0, 184, 180, 1, 0, 0, 0, 184, 181, 
		    1, 0, 0, 0, 184, 182, 1, 0, 0, 0, 184, 183, 1, 0, 0, 0, 185, 39, 1, 
		    0, 0, 0, 186, 188, 5, 13, 0, 0, 187, 189, 3, 42, 21, 0, 188, 187, 
		    1, 0, 0, 0, 189, 190, 1, 0, 0, 0, 190, 188, 1, 0, 0, 0, 190, 191, 
		    1, 0, 0, 0, 191, 41, 1, 0, 0, 0, 192, 196, 5, 26, 0, 0, 193, 195, 
		    3, 60, 30, 0, 194, 193, 1, 0, 0, 0, 195, 198, 1, 0, 0, 0, 196, 194, 
		    1, 0, 0, 0, 196, 197, 1, 0, 0, 0, 197, 199, 1, 0, 0, 0, 198, 196, 
		    1, 0, 0, 0, 199, 200, 3, 44, 22, 0, 200, 43, 1, 0, 0, 0, 201, 207, 
		    5, 13, 0, 0, 202, 207, 3, 62, 31, 0, 203, 207, 5, 9, 0, 0, 204, 207, 
		    5, 8, 0, 0, 205, 207, 5, 10, 0, 0, 206, 201, 1, 0, 0, 0, 206, 202, 
		    1, 0, 0, 0, 206, 203, 1, 0, 0, 0, 206, 204, 1, 0, 0, 0, 206, 205, 
		    1, 0, 0, 0, 207, 45, 1, 0, 0, 0, 208, 209, 5, 13, 0, 0, 209, 47, 1, 
		    0, 0, 0, 210, 214, 5, 24, 0, 0, 211, 213, 3, 60, 30, 0, 212, 211, 
		    1, 0, 0, 0, 213, 216, 1, 0, 0, 0, 214, 212, 1, 0, 0, 0, 214, 215, 
		    1, 0, 0, 0, 215, 218, 1, 0, 0, 0, 216, 214, 1, 0, 0, 0, 217, 219, 
		    3, 50, 25, 0, 218, 217, 1, 0, 0, 0, 218, 219, 1, 0, 0, 0, 219, 223, 
		    1, 0, 0, 0, 220, 222, 3, 60, 30, 0, 221, 220, 1, 0, 0, 0, 222, 225, 
		    1, 0, 0, 0, 223, 221, 1, 0, 0, 0, 223, 224, 1, 0, 0, 0, 224, 226, 
		    1, 0, 0, 0, 225, 223, 1, 0, 0, 0, 226, 229, 5, 25, 0, 0, 227, 229, 
		    5, 11, 0, 0, 228, 210, 1, 0, 0, 0, 228, 227, 1, 0, 0, 0, 229, 49, 
		    1, 0, 0, 0, 230, 247, 3, 52, 26, 0, 231, 233, 3, 60, 30, 0, 232, 231, 
		    1, 0, 0, 0, 233, 236, 1, 0, 0, 0, 234, 232, 1, 0, 0, 0, 234, 235, 
		    1, 0, 0, 0, 235, 237, 1, 0, 0, 0, 236, 234, 1, 0, 0, 0, 237, 241, 
		    5, 20, 0, 0, 238, 240, 3, 60, 30, 0, 239, 238, 1, 0, 0, 0, 240, 243, 
		    1, 0, 0, 0, 241, 239, 1, 0, 0, 0, 241, 242, 1, 0, 0, 0, 242, 244, 
		    1, 0, 0, 0, 243, 241, 1, 0, 0, 0, 244, 246, 3, 52, 26, 0, 245, 234, 
		    1, 0, 0, 0, 246, 249, 1, 0, 0, 0, 247, 245, 1, 0, 0, 0, 247, 248, 
		    1, 0, 0, 0, 248, 257, 1, 0, 0, 0, 249, 247, 1, 0, 0, 0, 250, 252, 
		    3, 60, 30, 0, 251, 250, 1, 0, 0, 0, 252, 255, 1, 0, 0, 0, 253, 251, 
		    1, 0, 0, 0, 253, 254, 1, 0, 0, 0, 254, 256, 1, 0, 0, 0, 255, 253, 
		    1, 0, 0, 0, 256, 258, 5, 20, 0, 0, 257, 253, 1, 0, 0, 0, 257, 258, 
		    1, 0, 0, 0, 258, 51, 1, 0, 0, 0, 259, 260, 3, 32, 16, 0, 260, 261, 
		    3, 54, 27, 0, 261, 262, 3, 36, 18, 0, 262, 53, 1, 0, 0, 0, 263, 264, 
		    7, 1, 0, 0, 264, 55, 1, 0, 0, 0, 265, 269, 5, 22, 0, 0, 266, 268, 
		    3, 60, 30, 0, 267, 266, 1, 0, 0, 0, 268, 271, 1, 0, 0, 0, 269, 267, 
		    1, 0, 0, 0, 269, 270, 1, 0, 0, 0, 270, 273, 1, 0, 0, 0, 271, 269, 
		    1, 0, 0, 0, 272, 274, 3, 58, 29, 0, 273, 272, 1, 0, 0, 0, 273, 274, 
		    1, 0, 0, 0, 274, 278, 1, 0, 0, 0, 275, 277, 3, 60, 30, 0, 276, 275, 
		    1, 0, 0, 0, 277, 280, 1, 0, 0, 0, 278, 276, 1, 0, 0, 0, 278, 279, 
		    1, 0, 0, 0, 279, 281, 1, 0, 0, 0, 280, 278, 1, 0, 0, 0, 281, 284, 
		    5, 23, 0, 0, 282, 284, 5, 12, 0, 0, 283, 265, 1, 0, 0, 0, 283, 282, 
		    1, 0, 0, 0, 284, 57, 1, 0, 0, 0, 285, 302, 3, 36, 18, 0, 286, 288, 
		    3, 60, 30, 0, 287, 286, 1, 0, 0, 0, 288, 291, 1, 0, 0, 0, 289, 287, 
		    1, 0, 0, 0, 289, 290, 1, 0, 0, 0, 290, 292, 1, 0, 0, 0, 291, 289, 
		    1, 0, 0, 0, 292, 296, 5, 20, 0, 0, 293, 295, 3, 60, 30, 0, 294, 293, 
		    1, 0, 0, 0, 295, 298, 1, 0, 0, 0, 296, 294, 1, 0, 0, 0, 296, 297, 
		    1, 0, 0, 0, 297, 299, 1, 0, 0, 0, 298, 296, 1, 0, 0, 0, 299, 301, 
		    3, 36, 18, 0, 300, 289, 1, 0, 0, 0, 301, 304, 1, 0, 0, 0, 302, 300, 
		    1, 0, 0, 0, 302, 303, 1, 0, 0, 0, 303, 312, 1, 0, 0, 0, 304, 302, 
		    1, 0, 0, 0, 305, 307, 3, 60, 30, 0, 306, 305, 1, 0, 0, 0, 307, 310, 
		    1, 0, 0, 0, 308, 306, 1, 0, 0, 0, 308, 309, 1, 0, 0, 0, 309, 311, 
		    1, 0, 0, 0, 310, 308, 1, 0, 0, 0, 311, 313, 5, 20, 0, 0, 312, 308, 
		    1, 0, 0, 0, 312, 313, 1, 0, 0, 0, 313, 59, 1, 0, 0, 0, 314, 315, 7, 
		    2, 0, 0, 315, 61, 1, 0, 0, 0, 316, 318, 7, 3, 0, 0, 317, 316, 1, 0, 
		    0, 0, 317, 318, 1, 0, 0, 0, 318, 319, 1, 0, 0, 0, 319, 320, 5, 14, 
		    0, 0, 320, 63, 1, 0, 0, 0, 321, 322, 5, 10, 0, 0, 322, 65, 1, 0, 0, 
		    0, 323, 324, 7, 4, 0, 0, 324, 67, 1, 0, 0, 0, 325, 326, 5, 41, 0, 
		    0, 326, 69, 1, 0, 0, 0, 327, 330, 5, 40, 0, 0, 328, 330, 3, 36, 18, 
		    0, 329, 327, 1, 0, 0, 0, 329, 328, 1, 0, 0, 0, 329, 330, 1, 0, 0, 
		    0, 330, 331, 1, 0, 0, 0, 331, 334, 5, 19, 0, 0, 332, 335, 3, 36, 18, 
		    0, 333, 335, 5, 40, 0, 0, 334, 332, 1, 0, 0, 0, 334, 333, 1, 0, 0, 
		    0, 335, 337, 1, 0, 0, 0, 336, 338, 3, 26, 13, 0, 337, 336, 1, 0, 0, 
		    0, 337, 338, 1, 0, 0, 0, 338, 71, 1, 0, 0, 0, 44, 73, 78, 82, 90, 
		    96, 98, 104, 109, 119, 123, 134, 139, 142, 146, 158, 162, 172, 178, 
		    184, 190, 196, 206, 214, 218, 223, 228, 234, 241, 247, 253, 257, 269, 
		    273, 278, 283, 289, 296, 302, 308, 312, 317, 329, 334, 337];
		protected static $atn;
		protected static $decisionToDFA;
		protected static $sharedContextCache;

		public function __construct(TokenStream $input)
		{
			parent::__construct($input);

			self::initialize();

			$this->interp = new ParserATNSimulator($this, self::$atn, self::$decisionToDFA, self::$sharedContextCache);
		}

		private static function initialize(): void
		{
			if (self::$atn !== null) {
				return;
			}

			RuntimeMetaData::checkVersion('4.13.2', RuntimeMetaData::VERSION);

			$atn = (new ATNDeserializer())->deserialize(self::SERIALIZED_ATN);

			$decisionToDFA = [];
			for ($i = 0, $count = $atn->getNumberOfDecisions(); $i < $count; $i++) {
				$decisionToDFA[] = new DFA($atn->getDecisionState($i), $i);
			}

			self::$atn = $atn;
			self::$decisionToDFA = $decisionToDFA;
			self::$sharedContextCache = new PredictionContextCache();
		}

		public function getGrammarFileName(): string
		{
			return "YiniParser.g4";
		}

		public function getRuleNames(): array
		{
			return self::RULE_NAMES;
		}

		public function getSerializedATN(): array
		{
			return self::SERIALIZED_ATN;
		}

		public function getATN(): ATN
		{
			return self::$atn;
		}

		public function getVocabulary(): Vocabulary
        {
            static $vocabulary;

			return $vocabulary = $vocabulary ?? new VocabularyImpl(self::LITERAL_NAMES, self::SYMBOLIC_NAMES);
        }

		/**
		 * @throws RecognitionException
		 */
		public function yini(): Context\YiniContext
		{
		    $localContext = new Context\YiniContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 0, self::RULE_yini);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(73);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 0, $this->ctx)) {
		            case 1:
		        	    $this->setState(72);
		        	    $this->prolog();
		        	break;
		        }
		        $this->setState(78);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 3681009827804) !== 0)) {
		        	$this->setState(75);
		        	$this->stmt();
		        	$this->setState(80);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(82);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::TERMINAL_TOKEN) {
		        	$this->setState(81);
		        	$this->terminal_stmt();
		        }
		        $this->setState(84);
		        $this->match(self::EOF);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function prolog(): Context\PrologContext
		{
		    $localContext = new Context\PrologContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 2, self::RULE_prolog);

		    try {
		        $this->setState(98);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::SHEBANG:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(86);
		            	$this->match(self::SHEBANG);
		            	$this->setState(90);
		            	$this->errorHandler->sync($this);

		            	$alt = $this->getInterpreter()->adaptivePredict($this->input, 3, $this->ctx);

		            	while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		            		if ($alt === 1) {
		            			$this->setState(87);
		            			$this->eol(); 
		            		}

		            		$this->setState(92);
		            		$this->errorHandler->sync($this);

		            		$alt = $this->getInterpreter()->adaptivePredict($this->input, 3, $this->ctx);
		            	}
		            	break;

		            case self::NL:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(94); 
		            	$this->errorHandler->sync($this);

		            	$alt = 1;

		            	do {
		            		switch ($alt) {
		            		case 1:
		            			$this->setState(93);
		            			$this->eol();
		            			break;
		            		default:
		            			throw new NoViableAltException($this);
		            		}

		            		$this->setState(96); 
		            		$this->errorHandler->sync($this);

		            		$alt = $this->getInterpreter()->adaptivePredict($this->input, 4, $this->ctx);
		            	} while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function terminal_stmt(): Context\Terminal_stmtContext
		{
		    $localContext = new Context\Terminal_stmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 4, self::RULE_terminal_stmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(100);
		        $this->match(self::TERMINAL_TOKEN);
		        $this->setState(104);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::NL || $_la === self::FULL_LINE_COMMENT) {
		        	$this->setState(101);
		        	$this->terminal_trivia();
		        	$this->setState(106);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function terminal_trivia(): Context\Terminal_triviaContext
		{
		    $localContext = new Context\Terminal_triviaContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 6, self::RULE_terminal_trivia);

		    try {
		        $this->setState(109);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::NL:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(107);
		            	$this->eol();
		            	break;

		            case self::FULL_LINE_COMMENT:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(108);
		            	$this->full_line_comment_stmt();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function stmt(): Context\StmtContext
		{
		    $localContext = new Context\StmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 8, self::RULE_stmt);

		    try {
		        $this->setState(119);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 8, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(111);
		        	    $this->eol();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(112);
		        	    $this->full_line_comment_stmt();
		        	break;

		        	case 3:
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(113);
		        	    $this->disabled_line_stmt();
		        	break;

		        	case 4:
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(114);
		        	    $this->match(self::SECTION_HEAD);
		        	break;

		        	case 5:
		        	    $this->enterOuterAlt($localContext, 5);
		        	    $this->setState(115);
		        	    $this->invalid_section_stmt();
		        	break;

		        	case 6:
		        	    $this->enterOuterAlt($localContext, 6);
		        	    $this->setState(116);
		        	    $this->assignment();
		        	break;

		        	case 7:
		        	    $this->enterOuterAlt($localContext, 7);
		        	    $this->setState(117);
		        	    $this->meta_stmt();
		        	break;

		        	case 8:
		        	    $this->enterOuterAlt($localContext, 8);
		        	    $this->setState(118);
		        	    $this->bad_member();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function full_line_comment_stmt(): Context\Full_line_comment_stmtContext
		{
		    $localContext = new Context\Full_line_comment_stmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 10, self::RULE_full_line_comment_stmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(121);
		        $this->match(self::FULL_LINE_COMMENT);
		        $this->setState(123);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 9, $this->ctx)) {
		            case 1:
		        	    $this->setState(122);
		        	    $this->eol();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function disabled_line_stmt(): Context\Disabled_line_stmtContext
		{
		    $localContext = new Context\Disabled_line_stmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 12, self::RULE_disabled_line_stmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(125);
		        $this->match(self::DISABLED_LINE);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function invalid_section_stmt(): Context\Invalid_section_stmtContext
		{
		    $localContext = new Context\Invalid_section_stmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 14, self::RULE_invalid_section_stmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(127);
		        $this->match(self::INVALID_SECTION_HEAD);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function meta_stmt(): Context\Meta_stmtContext
		{
		    $localContext = new Context\Meta_stmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 16, self::RULE_meta_stmt);

		    try {
		        $this->setState(134);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::YINI_TOKEN:
		            case self::INCLUDE_TOKEN:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(129);
		            	$this->directive();
		            	break;

		            case self::DEPRECATED_TOKEN:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(130);
		            	$this->annotation();
		            	break;

		            case self::META_INVALID:
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(131);
		            	$this->bad_meta_text();
		            	$this->setState(132);
		            	$this->line_end();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function directive(): Context\DirectiveContext
		{
		    $localContext = new Context\DirectiveContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 18, self::RULE_directive);

		    try {
		        $this->setState(142);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::YINI_TOKEN:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(136);
		            	$this->yini_directive();
		            	break;

		            case self::INCLUDE_TOKEN:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(137);
		            	$this->match(self::INCLUDE_TOKEN);
		            	$this->setState(139);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ($_la === self::STRING) {
		            		$this->setState(138);
		            		$this->string_literal();
		            	}
		            	$this->setState(141);
		            	$this->line_end();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function yini_directive(): Context\Yini_directiveContext
		{
		    $localContext = new Context\Yini_directiveContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 20, self::RULE_yini_directive);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(144);
		        $this->match(self::YINI_TOKEN);
		        $this->setState(146);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::KEY) {
		        	$this->setState(145);
		        	$this->yini_mode_declaration();
		        }
		        $this->setState(148);
		        $this->line_end();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function yini_mode_declaration(): Context\Yini_mode_declarationContext
		{
		    $localContext = new Context\Yini_mode_declarationContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 22, self::RULE_yini_mode_declaration);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(150);
		        $this->match(self::KEY);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function annotation(): Context\AnnotationContext
		{
		    $localContext = new Context\AnnotationContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 24, self::RULE_annotation);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(152);
		        $this->match(self::DEPRECATED_TOKEN);
		        $this->setState(153);
		        $this->line_end();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function eol(): Context\EolContext
		{
		    $localContext = new Context\EolContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 26, self::RULE_eol);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(156); 
		        $this->errorHandler->sync($this);

		        $alt = 1;

		        do {
		        	switch ($alt) {
		        	case 1:
		        		$this->setState(155);
		        		$this->match(self::NL);
		        		break;
		        	default:
		        		throw new NoViableAltException($this);
		        	}

		        	$this->setState(158); 
		        	$this->errorHandler->sync($this);

		        	$alt = $this->getInterpreter()->adaptivePredict($this->input, 14, $this->ctx);
		        } while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function line_end(): Context\Line_endContext
		{
		    $localContext = new Context\Line_endContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 28, self::RULE_line_end);

		    try {
		        $this->setState(162);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::NL:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(160);
		            	$this->eol();
		            	break;

		            case self::EOF:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(161);
		            	$this->match(self::EOF);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function assignment(): Context\AssignmentContext
		{
		    $localContext = new Context\AssignmentContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 30, self::RULE_assignment);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(164);
		        $this->member();
		        $this->setState(165);
		        $this->line_end();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function identifier(): Context\IdentifierContext
		{
		    $localContext = new Context\IdentifierContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 32, self::RULE_identifier);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(167);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 274877908736) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function member(): Context\MemberContext
		{
		    $localContext = new Context\MemberContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 34, self::RULE_member);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(169);
		        $this->identifier();
		        $this->setState(170);
		        $this->match(self::EQ);
		        $this->setState(172);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 222330624) !== 0)) {
		        	$this->setState(171);
		        	$this->value();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function value(): Context\ValueContext
		{
		    $localContext = new Context\ValueContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 36, self::RULE_value);

		    try {
		        $this->setState(178);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 17, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(174);
		        	    $this->concat_expression();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(175);
		        	    $this->scalar_value();
		        	break;

		        	case 3:
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(176);
		        	    $this->list_literal();
		        	break;

		        	case 4:
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(177);
		        	    $this->object_literal();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function scalar_value(): Context\Scalar_valueContext
		{
		    $localContext = new Context\Scalar_valueContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 38, self::RULE_scalar_value);

		    try {
		        $this->setState(184);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::NULL:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(180);
		            	$this->null_literal();
		            	break;

		            case self::STRING:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(181);
		            	$this->string_literal();
		            	break;

		            case self::NUMBER:
		            case self::PLUS:
		            case self::MINUS:
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(182);
		            	$this->number_literal();
		            	break;

		            case self::BOOLEAN_FALSE:
		            case self::BOOLEAN_TRUE:
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(183);
		            	$this->boolean_literal();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function concat_expression(): Context\Concat_expressionContext
		{
		    $localContext = new Context\Concat_expressionContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 40, self::RULE_concat_expression);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(186);
		        $this->match(self::STRING);
		        $this->setState(188); 
		        $this->errorHandler->sync($this);

		        $alt = 1;

		        do {
		        	switch ($alt) {
		        	case 1:
		        		$this->setState(187);
		        		$this->concat_tail();
		        		break;
		        	default:
		        		throw new NoViableAltException($this);
		        	}

		        	$this->setState(190); 
		        	$this->errorHandler->sync($this);

		        	$alt = $this->getInterpreter()->adaptivePredict($this->input, 19, $this->ctx);
		        } while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function concat_tail(): Context\Concat_tailContext
		{
		    $localContext = new Context\Concat_tailContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 42, self::RULE_concat_tail);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(192);
		        $this->match(self::PLUS);
		        $this->setState(196);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		        	$this->setState(193);
		        	$this->multiline_trivia();
		        	$this->setState(198);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(199);
		        $this->concat_operand();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function concat_operand(): Context\Concat_operandContext
		{
		    $localContext = new Context\Concat_operandContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 44, self::RULE_concat_operand);

		    try {
		        $this->setState(206);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::STRING:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(201);
		            	$this->match(self::STRING);
		            	break;

		            case self::NUMBER:
		            case self::PLUS:
		            case self::MINUS:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(202);
		            	$this->number_literal();
		            	break;

		            case self::BOOLEAN_TRUE:
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(203);
		            	$this->match(self::BOOLEAN_TRUE);
		            	break;

		            case self::BOOLEAN_FALSE:
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(204);
		            	$this->match(self::BOOLEAN_FALSE);
		            	break;

		            case self::NULL:
		            	$this->enterOuterAlt($localContext, 5);
		            	$this->setState(205);
		            	$this->match(self::NULL);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function string_literal(): Context\String_literalContext
		{
		    $localContext = new Context\String_literalContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 46, self::RULE_string_literal);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(208);
		        $this->match(self::STRING);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function object_literal(): Context\Object_literalContext
		{
		    $localContext = new Context\Object_literalContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 48, self::RULE_object_literal);

		    try {
		        $this->setState(228);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::OC:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(210);
		            	$this->match(self::OC);
		            	$this->setState(214);
		            	$this->errorHandler->sync($this);

		            	$alt = $this->getInterpreter()->adaptivePredict($this->input, 22, $this->ctx);

		            	while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		            		if ($alt === 1) {
		            			$this->setState(211);
		            			$this->multiline_trivia(); 
		            		}

		            		$this->setState(216);
		            		$this->errorHandler->sync($this);

		            		$alt = $this->getInterpreter()->adaptivePredict($this->input, 22, $this->ctx);
		            	}
		            	$this->setState(218);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 274877908736) !== 0)) {
		            		$this->setState(217);
		            		$this->object_members();
		            	}
		            	$this->setState(223);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		            		$this->setState(220);
		            		$this->multiline_trivia();
		            		$this->setState(225);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(226);
		            	$this->match(self::CC);
		            	break;

		            case self::EMPTY_OBJECT:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(227);
		            	$this->match(self::EMPTY_OBJECT);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function object_members(): Context\Object_membersContext
		{
		    $localContext = new Context\Object_membersContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 50, self::RULE_object_members);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(230);
		        $this->object_member();
		        $this->setState(247);
		        $this->errorHandler->sync($this);

		        $alt = $this->getInterpreter()->adaptivePredict($this->input, 28, $this->ctx);

		        while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		        	if ($alt === 1) {
		        		$this->setState(234);
		        		$this->errorHandler->sync($this);

		        		$_la = $this->input->LA(1);
		        		while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		        			$this->setState(231);
		        			$this->multiline_trivia();
		        			$this->setState(236);
		        			$this->errorHandler->sync($this);
		        			$_la = $this->input->LA(1);
		        		}
		        		$this->setState(237);
		        		$this->match(self::COMMA);
		        		$this->setState(241);
		        		$this->errorHandler->sync($this);

		        		$_la = $this->input->LA(1);
		        		while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		        			$this->setState(238);
		        			$this->multiline_trivia();
		        			$this->setState(243);
		        			$this->errorHandler->sync($this);
		        			$_la = $this->input->LA(1);
		        		}
		        		$this->setState(244);
		        		$this->object_member(); 
		        	}

		        	$this->setState(249);
		        	$this->errorHandler->sync($this);

		        	$alt = $this->getInterpreter()->adaptivePredict($this->input, 28, $this->ctx);
		        }
		        $this->setState(257);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 30, $this->ctx)) {
		            case 1:
		        	    $this->setState(253);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		        	    	$this->setState(250);
		        	    	$this->multiline_trivia();
		        	    	$this->setState(255);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(256);
		        	    $this->match(self::COMMA);
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function object_member(): Context\Object_memberContext
		{
		    $localContext = new Context\Object_memberContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 52, self::RULE_object_member);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(259);
		        $this->identifier();
		        $this->setState(260);
		        $this->object_member_separator();
		        $this->setState(261);
		        $this->value();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function object_member_separator(): Context\Object_member_separatorContext
		{
		    $localContext = new Context\Object_member_separatorContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 54, self::RULE_object_member_separator);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(263);

		        $_la = $this->input->LA(1);

		        if (!($_la === self::EQ || $_la === self::COLON)) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function list_literal(): Context\List_literalContext
		{
		    $localContext = new Context\List_literalContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 56, self::RULE_list_literal);

		    try {
		        $this->setState(283);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::OB:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(265);
		            	$this->match(self::OB);
		            	$this->setState(269);
		            	$this->errorHandler->sync($this);

		            	$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);

		            	while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		            		if ($alt === 1) {
		            			$this->setState(266);
		            			$this->multiline_trivia(); 
		            		}

		            		$this->setState(271);
		            		$this->errorHandler->sync($this);

		            		$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);
		            	}
		            	$this->setState(273);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 222330624) !== 0)) {
		            		$this->setState(272);
		            		$this->elements();
		            	}
		            	$this->setState(278);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		            		$this->setState(275);
		            		$this->multiline_trivia();
		            		$this->setState(280);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	$this->setState(281);
		            	$this->match(self::CB);
		            	break;

		            case self::EMPTY_LIST:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(282);
		            	$this->match(self::EMPTY_LIST);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function elements(): Context\ElementsContext
		{
		    $localContext = new Context\ElementsContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 58, self::RULE_elements);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(285);
		        $this->value();
		        $this->setState(302);
		        $this->errorHandler->sync($this);

		        $alt = $this->getInterpreter()->adaptivePredict($this->input, 37, $this->ctx);

		        while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		        	if ($alt === 1) {
		        		$this->setState(289);
		        		$this->errorHandler->sync($this);

		        		$_la = $this->input->LA(1);
		        		while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		        			$this->setState(286);
		        			$this->multiline_trivia();
		        			$this->setState(291);
		        			$this->errorHandler->sync($this);
		        			$_la = $this->input->LA(1);
		        		}
		        		$this->setState(292);
		        		$this->match(self::COMMA);
		        		$this->setState(296);
		        		$this->errorHandler->sync($this);

		        		$_la = $this->input->LA(1);
		        		while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		        			$this->setState(293);
		        			$this->multiline_trivia();
		        			$this->setState(298);
		        			$this->errorHandler->sync($this);
		        			$_la = $this->input->LA(1);
		        		}
		        		$this->setState(299);
		        		$this->value(); 
		        	}

		        	$this->setState(304);
		        	$this->errorHandler->sync($this);

		        	$alt = $this->getInterpreter()->adaptivePredict($this->input, 37, $this->ctx);
		        }
		        $this->setState(312);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 39, $this->ctx)) {
		            case 1:
		        	    $this->setState(308);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0)) {
		        	    	$this->setState(305);
		        	    	$this->multiline_trivia();
		        	    	$this->setState(310);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(311);
		        	    $this->match(self::COMMA);
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function multiline_trivia(): Context\Multiline_triviaContext
		{
		    $localContext = new Context\Multiline_triviaContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 60, self::RULE_multiline_trivia);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(314);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 107374182400) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function number_literal(): Context\Number_literalContext
		{
		    $localContext = new Context\Number_literalContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 62, self::RULE_number_literal);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(317);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::PLUS || $_la === self::MINUS) {
		        	$this->setState(316);

		        	$_la = $this->input->LA(1);

		        	if (!($_la === self::PLUS || $_la === self::MINUS)) {
		        	$this->errorHandler->recoverInline($this);
		        	} else {
		        		if ($this->input->LA(1) === Token::EOF) {
		        		    $this->matchedEOF = true;
		        	    }

		        		$this->errorHandler->reportMatch($this);
		        		$this->consume();
		        	}
		        }
		        $this->setState(319);
		        $this->match(self::NUMBER);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function null_literal(): Context\Null_literalContext
		{
		    $localContext = new Context\Null_literalContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 64, self::RULE_null_literal);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(321);
		        $this->match(self::NULL);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function boolean_literal(): Context\Boolean_literalContext
		{
		    $localContext = new Context\Boolean_literalContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 66, self::RULE_boolean_literal);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(323);

		        $_la = $this->input->LA(1);

		        if (!($_la === self::BOOLEAN_FALSE || $_la === self::BOOLEAN_TRUE)) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function bad_meta_text(): Context\Bad_meta_textContext
		{
		    $localContext = new Context\Bad_meta_textContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 68, self::RULE_bad_meta_text);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(325);
		        $this->match(self::META_INVALID);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function bad_member(): Context\Bad_memberContext
		{
		    $localContext = new Context\Bad_memberContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 70, self::RULE_bad_member);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(329);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::REST:
		            	$this->setState(327);
		            	$this->match(self::REST);
		            	break;

		            case self::BOOLEAN_FALSE:
		            case self::BOOLEAN_TRUE:
		            case self::NULL:
		            case self::EMPTY_OBJECT:
		            case self::EMPTY_LIST:
		            case self::STRING:
		            case self::NUMBER:
		            case self::OB:
		            case self::OC:
		            case self::PLUS:
		            case self::MINUS:
		            	$this->setState(328);
		            	$this->value();
		            	break;

		            case self::EQ:
		            	break;

		        default:
		        	break;
		        }
		        $this->setState(331);
		        $this->match(self::EQ);
		        $this->setState(334);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::BOOLEAN_FALSE:
		            case self::BOOLEAN_TRUE:
		            case self::NULL:
		            case self::EMPTY_OBJECT:
		            case self::EMPTY_LIST:
		            case self::STRING:
		            case self::NUMBER:
		            case self::OB:
		            case self::OC:
		            case self::PLUS:
		            case self::MINUS:
		            	$this->setState(332);
		            	$this->value();
		            	break;

		            case self::REST:
		            	$this->setState(333);
		            	$this->match(self::REST);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		        $this->setState(337);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 43, $this->ctx)) {
		            case 1:
		        	    $this->setState(336);
		        	    $this->eol();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}
	}
}

namespace Yini\Internal\Generated\Context {
	use Antlr\Antlr4\Runtime\ParserRuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;
	use Antlr\Antlr4\Runtime\Tree\TerminalNode;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeListener;
	use Yini\Internal\Generated\YiniParser;
	use Yini\Internal\Generated\YiniParserVisitor;

	class YiniContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_yini;
	    }

	    public function EOF(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::EOF, 0);
	    }

	    public function prolog(): ?PrologContext
	    {
	    	return $this->getTypedRuleContext(PrologContext::class, 0);
	    }

	    /**
	     * @return array<StmtContext>|StmtContext|null
	     */
	    public function stmt(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(StmtContext::class);
	    	}

	        return $this->getTypedRuleContext(StmtContext::class, $index);
	    }

	    public function terminal_stmt(): ?Terminal_stmtContext
	    {
	    	return $this->getTypedRuleContext(Terminal_stmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitYini($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class PrologContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_prolog;
	    }

	    public function SHEBANG(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::SHEBANG, 0);
	    }

	    /**
	     * @return array<EolContext>|EolContext|null
	     */
	    public function eol(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(EolContext::class);
	    	}

	        return $this->getTypedRuleContext(EolContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitProlog($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Terminal_stmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_terminal_stmt;
	    }

	    public function TERMINAL_TOKEN(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::TERMINAL_TOKEN, 0);
	    }

	    /**
	     * @return array<Terminal_triviaContext>|Terminal_triviaContext|null
	     */
	    public function terminal_trivia(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Terminal_triviaContext::class);
	    	}

	        return $this->getTypedRuleContext(Terminal_triviaContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitTerminal_stmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Terminal_triviaContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_terminal_trivia;
	    }

	    public function eol(): ?EolContext
	    {
	    	return $this->getTypedRuleContext(EolContext::class, 0);
	    }

	    public function full_line_comment_stmt(): ?Full_line_comment_stmtContext
	    {
	    	return $this->getTypedRuleContext(Full_line_comment_stmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitTerminal_trivia($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class StmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_stmt;
	    }

	    public function eol(): ?EolContext
	    {
	    	return $this->getTypedRuleContext(EolContext::class, 0);
	    }

	    public function full_line_comment_stmt(): ?Full_line_comment_stmtContext
	    {
	    	return $this->getTypedRuleContext(Full_line_comment_stmtContext::class, 0);
	    }

	    public function disabled_line_stmt(): ?Disabled_line_stmtContext
	    {
	    	return $this->getTypedRuleContext(Disabled_line_stmtContext::class, 0);
	    }

	    public function SECTION_HEAD(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::SECTION_HEAD, 0);
	    }

	    public function invalid_section_stmt(): ?Invalid_section_stmtContext
	    {
	    	return $this->getTypedRuleContext(Invalid_section_stmtContext::class, 0);
	    }

	    public function assignment(): ?AssignmentContext
	    {
	    	return $this->getTypedRuleContext(AssignmentContext::class, 0);
	    }

	    public function meta_stmt(): ?Meta_stmtContext
	    {
	    	return $this->getTypedRuleContext(Meta_stmtContext::class, 0);
	    }

	    public function bad_member(): ?Bad_memberContext
	    {
	    	return $this->getTypedRuleContext(Bad_memberContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Full_line_comment_stmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_full_line_comment_stmt;
	    }

	    public function FULL_LINE_COMMENT(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::FULL_LINE_COMMENT, 0);
	    }

	    public function eol(): ?EolContext
	    {
	    	return $this->getTypedRuleContext(EolContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitFull_line_comment_stmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Disabled_line_stmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_disabled_line_stmt;
	    }

	    public function DISABLED_LINE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::DISABLED_LINE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitDisabled_line_stmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Invalid_section_stmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_invalid_section_stmt;
	    }

	    public function INVALID_SECTION_HEAD(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::INVALID_SECTION_HEAD, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitInvalid_section_stmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Meta_stmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_meta_stmt;
	    }

	    public function directive(): ?DirectiveContext
	    {
	    	return $this->getTypedRuleContext(DirectiveContext::class, 0);
	    }

	    public function annotation(): ?AnnotationContext
	    {
	    	return $this->getTypedRuleContext(AnnotationContext::class, 0);
	    }

	    public function bad_meta_text(): ?Bad_meta_textContext
	    {
	    	return $this->getTypedRuleContext(Bad_meta_textContext::class, 0);
	    }

	    public function line_end(): ?Line_endContext
	    {
	    	return $this->getTypedRuleContext(Line_endContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitMeta_stmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class DirectiveContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_directive;
	    }

	    public function yini_directive(): ?Yini_directiveContext
	    {
	    	return $this->getTypedRuleContext(Yini_directiveContext::class, 0);
	    }

	    public function INCLUDE_TOKEN(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::INCLUDE_TOKEN, 0);
	    }

	    public function line_end(): ?Line_endContext
	    {
	    	return $this->getTypedRuleContext(Line_endContext::class, 0);
	    }

	    public function string_literal(): ?String_literalContext
	    {
	    	return $this->getTypedRuleContext(String_literalContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitDirective($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Yini_directiveContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_yini_directive;
	    }

	    public function YINI_TOKEN(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::YINI_TOKEN, 0);
	    }

	    public function line_end(): ?Line_endContext
	    {
	    	return $this->getTypedRuleContext(Line_endContext::class, 0);
	    }

	    public function yini_mode_declaration(): ?Yini_mode_declarationContext
	    {
	    	return $this->getTypedRuleContext(Yini_mode_declarationContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitYini_directive($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Yini_mode_declarationContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_yini_mode_declaration;
	    }

	    public function KEY(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::KEY, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitYini_mode_declaration($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AnnotationContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_annotation;
	    }

	    public function DEPRECATED_TOKEN(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::DEPRECATED_TOKEN, 0);
	    }

	    public function line_end(): ?Line_endContext
	    {
	    	return $this->getTypedRuleContext(Line_endContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitAnnotation($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class EolContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_eol;
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function NL(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(YiniParser::NL);
	    	}

	        return $this->getToken(YiniParser::NL, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitEol($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Line_endContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_line_end;
	    }

	    public function eol(): ?EolContext
	    {
	    	return $this->getTypedRuleContext(EolContext::class, 0);
	    }

	    public function EOF(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::EOF, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitLine_end($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AssignmentContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_assignment;
	    }

	    public function member(): ?MemberContext
	    {
	    	return $this->getTypedRuleContext(MemberContext::class, 0);
	    }

	    public function line_end(): ?Line_endContext
	    {
	    	return $this->getTypedRuleContext(Line_endContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitAssignment($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class IdentifierContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_identifier;
	    }

	    public function KEY(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::KEY, 0);
	    }

	    public function BOOLEAN_TRUE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::BOOLEAN_TRUE, 0);
	    }

	    public function BOOLEAN_FALSE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::BOOLEAN_FALSE, 0);
	    }

	    public function NULL(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::NULL, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitIdentifier($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class MemberContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_member;
	    }

	    public function identifier(): ?IdentifierContext
	    {
	    	return $this->getTypedRuleContext(IdentifierContext::class, 0);
	    }

	    public function EQ(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::EQ, 0);
	    }

	    public function value(): ?ValueContext
	    {
	    	return $this->getTypedRuleContext(ValueContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitMember($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ValueContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_value;
	    }

	    public function concat_expression(): ?Concat_expressionContext
	    {
	    	return $this->getTypedRuleContext(Concat_expressionContext::class, 0);
	    }

	    public function scalar_value(): ?Scalar_valueContext
	    {
	    	return $this->getTypedRuleContext(Scalar_valueContext::class, 0);
	    }

	    public function list_literal(): ?List_literalContext
	    {
	    	return $this->getTypedRuleContext(List_literalContext::class, 0);
	    }

	    public function object_literal(): ?Object_literalContext
	    {
	    	return $this->getTypedRuleContext(Object_literalContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitValue($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Scalar_valueContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_scalar_value;
	    }

	    public function null_literal(): ?Null_literalContext
	    {
	    	return $this->getTypedRuleContext(Null_literalContext::class, 0);
	    }

	    public function string_literal(): ?String_literalContext
	    {
	    	return $this->getTypedRuleContext(String_literalContext::class, 0);
	    }

	    public function number_literal(): ?Number_literalContext
	    {
	    	return $this->getTypedRuleContext(Number_literalContext::class, 0);
	    }

	    public function boolean_literal(): ?Boolean_literalContext
	    {
	    	return $this->getTypedRuleContext(Boolean_literalContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitScalar_value($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Concat_expressionContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_concat_expression;
	    }

	    public function STRING(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::STRING, 0);
	    }

	    /**
	     * @return array<Concat_tailContext>|Concat_tailContext|null
	     */
	    public function concat_tail(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Concat_tailContext::class);
	    	}

	        return $this->getTypedRuleContext(Concat_tailContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitConcat_expression($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Concat_tailContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_concat_tail;
	    }

	    public function PLUS(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::PLUS, 0);
	    }

	    public function concat_operand(): ?Concat_operandContext
	    {
	    	return $this->getTypedRuleContext(Concat_operandContext::class, 0);
	    }

	    /**
	     * @return array<Multiline_triviaContext>|Multiline_triviaContext|null
	     */
	    public function multiline_trivia(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Multiline_triviaContext::class);
	    	}

	        return $this->getTypedRuleContext(Multiline_triviaContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitConcat_tail($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Concat_operandContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_concat_operand;
	    }

	    public function STRING(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::STRING, 0);
	    }

	    public function number_literal(): ?Number_literalContext
	    {
	    	return $this->getTypedRuleContext(Number_literalContext::class, 0);
	    }

	    public function BOOLEAN_TRUE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::BOOLEAN_TRUE, 0);
	    }

	    public function BOOLEAN_FALSE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::BOOLEAN_FALSE, 0);
	    }

	    public function NULL(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::NULL, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitConcat_operand($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class String_literalContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_string_literal;
	    }

	    public function STRING(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::STRING, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitString_literal($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Object_literalContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_object_literal;
	    }

	    public function OC(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::OC, 0);
	    }

	    public function CC(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::CC, 0);
	    }

	    /**
	     * @return array<Multiline_triviaContext>|Multiline_triviaContext|null
	     */
	    public function multiline_trivia(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Multiline_triviaContext::class);
	    	}

	        return $this->getTypedRuleContext(Multiline_triviaContext::class, $index);
	    }

	    public function object_members(): ?Object_membersContext
	    {
	    	return $this->getTypedRuleContext(Object_membersContext::class, 0);
	    }

	    public function EMPTY_OBJECT(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::EMPTY_OBJECT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitObject_literal($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Object_membersContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_object_members;
	    }

	    /**
	     * @return array<Object_memberContext>|Object_memberContext|null
	     */
	    public function object_member(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Object_memberContext::class);
	    	}

	        return $this->getTypedRuleContext(Object_memberContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(YiniParser::COMMA);
	    	}

	        return $this->getToken(YiniParser::COMMA, $index);
	    }

	    /**
	     * @return array<Multiline_triviaContext>|Multiline_triviaContext|null
	     */
	    public function multiline_trivia(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Multiline_triviaContext::class);
	    	}

	        return $this->getTypedRuleContext(Multiline_triviaContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitObject_members($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Object_memberContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_object_member;
	    }

	    public function identifier(): ?IdentifierContext
	    {
	    	return $this->getTypedRuleContext(IdentifierContext::class, 0);
	    }

	    public function object_member_separator(): ?Object_member_separatorContext
	    {
	    	return $this->getTypedRuleContext(Object_member_separatorContext::class, 0);
	    }

	    public function value(): ?ValueContext
	    {
	    	return $this->getTypedRuleContext(ValueContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitObject_member($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Object_member_separatorContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_object_member_separator;
	    }

	    public function COLON(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::COLON, 0);
	    }

	    public function EQ(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::EQ, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitObject_member_separator($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class List_literalContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_list_literal;
	    }

	    public function OB(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::OB, 0);
	    }

	    public function CB(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::CB, 0);
	    }

	    /**
	     * @return array<Multiline_triviaContext>|Multiline_triviaContext|null
	     */
	    public function multiline_trivia(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Multiline_triviaContext::class);
	    	}

	        return $this->getTypedRuleContext(Multiline_triviaContext::class, $index);
	    }

	    public function elements(): ?ElementsContext
	    {
	    	return $this->getTypedRuleContext(ElementsContext::class, 0);
	    }

	    public function EMPTY_LIST(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::EMPTY_LIST, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitList_literal($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ElementsContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_elements;
	    }

	    /**
	     * @return array<ValueContext>|ValueContext|null
	     */
	    public function value(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ValueContext::class);
	    	}

	        return $this->getTypedRuleContext(ValueContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(YiniParser::COMMA);
	    	}

	        return $this->getToken(YiniParser::COMMA, $index);
	    }

	    /**
	     * @return array<Multiline_triviaContext>|Multiline_triviaContext|null
	     */
	    public function multiline_trivia(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Multiline_triviaContext::class);
	    	}

	        return $this->getTypedRuleContext(Multiline_triviaContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitElements($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Multiline_triviaContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_multiline_trivia;
	    }

	    public function NL(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::NL, 0);
	    }

	    public function DISABLED_LINE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::DISABLED_LINE, 0);
	    }

	    public function FULL_LINE_COMMENT(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::FULL_LINE_COMMENT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitMultiline_trivia($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Number_literalContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_number_literal;
	    }

	    public function NUMBER(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::NUMBER, 0);
	    }

	    public function PLUS(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::PLUS, 0);
	    }

	    public function MINUS(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::MINUS, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitNumber_literal($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Null_literalContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_null_literal;
	    }

	    public function NULL(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::NULL, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitNull_literal($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Boolean_literalContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_boolean_literal;
	    }

	    public function BOOLEAN_TRUE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::BOOLEAN_TRUE, 0);
	    }

	    public function BOOLEAN_FALSE(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::BOOLEAN_FALSE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitBoolean_literal($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Bad_meta_textContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_bad_meta_text;
	    }

	    public function META_INVALID(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::META_INVALID, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitBad_meta_text($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Bad_memberContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return YiniParser::RULE_bad_member;
	    }

	    public function EQ(): ?TerminalNode
	    {
	        return $this->getToken(YiniParser::EQ, 0);
	    }

	    /**
	     * @return array<ValueContext>|ValueContext|null
	     */
	    public function value(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ValueContext::class);
	    	}

	        return $this->getTypedRuleContext(ValueContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function REST(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(YiniParser::REST);
	    	}

	        return $this->getToken(YiniParser::REST, $index);
	    }

	    public function eol(): ?EolContext
	    {
	    	return $this->getTypedRuleContext(EolContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof YiniParserVisitor) {
			    return $visitor->visitBad_member($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 
}