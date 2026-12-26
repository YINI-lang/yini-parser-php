<?php

/*
 * Generated from grammar/v1.0.0-rc.7/YiniParser.g4 by ANTLR 4.13.2
 */

namespace Yini\Internal\Generated;

use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;

/**
 * This interface defines a complete generic visitor for a parse tree produced by {@see YiniParser}.
 */
interface YiniParserVisitor extends ParseTreeVisitor
{
	/**
	 * Visit a parse tree produced by {@see YiniParser::yini()}.
	 *
	 * @param Context\YiniContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitYini(Context\YiniContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::prolog()}.
	 *
	 * @param Context\PrologContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitProlog(Context\PrologContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::terminal_stmt()}.
	 *
	 * @param Context\Terminal_stmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTerminal_stmt(Context\Terminal_stmtContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::terminal_trivia()}.
	 *
	 * @param Context\Terminal_triviaContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTerminal_trivia(Context\Terminal_triviaContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::stmt()}.
	 *
	 * @param Context\StmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmt(Context\StmtContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::full_line_comment_stmt()}.
	 *
	 * @param Context\Full_line_comment_stmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFull_line_comment_stmt(Context\Full_line_comment_stmtContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::disabled_line_stmt()}.
	 *
	 * @param Context\Disabled_line_stmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDisabled_line_stmt(Context\Disabled_line_stmtContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::invalid_section_stmt()}.
	 *
	 * @param Context\Invalid_section_stmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitInvalid_section_stmt(Context\Invalid_section_stmtContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::meta_stmt()}.
	 *
	 * @param Context\Meta_stmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMeta_stmt(Context\Meta_stmtContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::directive()}.
	 *
	 * @param Context\DirectiveContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDirective(Context\DirectiveContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::yini_directive()}.
	 *
	 * @param Context\Yini_directiveContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitYini_directive(Context\Yini_directiveContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::yini_mode_declaration()}.
	 *
	 * @param Context\Yini_mode_declarationContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitYini_mode_declaration(Context\Yini_mode_declarationContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::annotation()}.
	 *
	 * @param Context\AnnotationContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAnnotation(Context\AnnotationContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::eol()}.
	 *
	 * @param Context\EolContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitEol(Context\EolContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::line_end()}.
	 *
	 * @param Context\Line_endContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitLine_end(Context\Line_endContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::assignment()}.
	 *
	 * @param Context\AssignmentContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignment(Context\AssignmentContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::identifier()}.
	 *
	 * @param Context\IdentifierContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIdentifier(Context\IdentifierContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::member()}.
	 *
	 * @param Context\MemberContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMember(Context\MemberContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::value()}.
	 *
	 * @param Context\ValueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitValue(Context\ValueContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::scalar_value()}.
	 *
	 * @param Context\Scalar_valueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitScalar_value(Context\Scalar_valueContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::concat_expression()}.
	 *
	 * @param Context\Concat_expressionContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitConcat_expression(Context\Concat_expressionContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::concat_tail()}.
	 *
	 * @param Context\Concat_tailContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitConcat_tail(Context\Concat_tailContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::concat_operand()}.
	 *
	 * @param Context\Concat_operandContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitConcat_operand(Context\Concat_operandContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::string_literal()}.
	 *
	 * @param Context\String_literalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitString_literal(Context\String_literalContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::object_literal()}.
	 *
	 * @param Context\Object_literalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitObject_literal(Context\Object_literalContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::object_members()}.
	 *
	 * @param Context\Object_membersContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitObject_members(Context\Object_membersContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::object_member()}.
	 *
	 * @param Context\Object_memberContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitObject_member(Context\Object_memberContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::object_member_separator()}.
	 *
	 * @param Context\Object_member_separatorContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitObject_member_separator(Context\Object_member_separatorContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::list_literal()}.
	 *
	 * @param Context\List_literalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitList_literal(Context\List_literalContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::elements()}.
	 *
	 * @param Context\ElementsContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitElements(Context\ElementsContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::multiline_trivia()}.
	 *
	 * @param Context\Multiline_triviaContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMultiline_trivia(Context\Multiline_triviaContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::number_literal()}.
	 *
	 * @param Context\Number_literalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNumber_literal(Context\Number_literalContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::null_literal()}.
	 *
	 * @param Context\Null_literalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNull_literal(Context\Null_literalContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::boolean_literal()}.
	 *
	 * @param Context\Boolean_literalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBoolean_literal(Context\Boolean_literalContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::bad_meta_text()}.
	 *
	 * @param Context\Bad_meta_textContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBad_meta_text(Context\Bad_meta_textContext $context);

	/**
	 * Visit a parse tree produced by {@see YiniParser::bad_member()}.
	 *
	 * @param Context\Bad_memberContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBad_member(Context\Bad_memberContext $context);
}