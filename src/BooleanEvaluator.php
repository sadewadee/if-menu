<?php
namespace Layered\IfMenu;

/**
 * Simple Boolean Expression Evaluator
 *
 * Replaces the SafeEval library with a lightweight, secure boolean expression parser.
 * Only supports AND and OR operations with 0 and 1 values.
 *
 * @package Layered\IfMenu
 * @since 0.20.0
 */
class BooleanEvaluator {

	/**
	 * Evaluate a simple boolean expression
	 *
	 * @param string $expression Expression like "1 and 0" or "1 or 1 and 0"
	 * @return bool Result of the expression
	 */
	public static function evaluate($expression) {
		if (empty($expression)) {
			return false;
		}

		// Normalize the expression
		$expression = trim(strtolower($expression));

		// Handle single value (no operators)
		if ($expression === '1' || $expression === '0') {
			return (bool) (int) $expression;
		}

		// Split by 'or' first (lowest precedence)
		$orParts = preg_split('/\s+or\s+/', $expression);

		foreach ($orParts as $orPart) {
			// For each OR part, check if all AND conditions are true
			if (self::evaluateAndExpression(trim($orPart))) {
				return true; // If any OR part is true, return true
			}
		}

		return false; // All OR parts were false
	}

	/**
	 * Evaluate an AND expression
	 *
	 * @param string $expression Expression with only AND operators like "1 and 1 and 0"
	 * @return bool Result of the AND expression
	 */
	private static function evaluateAndExpression($expression) {
		// Split by 'and'
		$andParts = preg_split('/\s+and\s+/', $expression);

		foreach ($andParts as $part) {
			$value = trim($part);

			// Each part should be either 0 or 1
			if (!in_array($value, ['0', '1'], true)) {
				// Invalid expression, return false for safety
				error_log('If Menu: Invalid boolean expression part: ' . $value);
				return false;
			}

			// If any part is 0 (false), the whole AND expression is false
			if ($value === '0') {
				return false;
			}
		}

		// All parts were 1 (true)
		return true;
	}

	/**
	 * Validate an expression before evaluation
	 *
	 * @param string $expression Expression to validate
	 * @return bool True if valid, false otherwise
	 */
	public static function isValidExpression($expression) {
		if (empty($expression)) {
			return false;
		}

		// Allowed characters: 0, 1, spaces, 'and', 'or'
		$pattern = '/^[01\s]+(and|or\s+[01\s]+)*$/i';
		return (bool) preg_match($pattern, trim($expression));
	}
}
