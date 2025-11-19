<?php
/**
 * Unit Tests for BooleanEvaluator
 *
 * These tests verify that the BooleanEvaluator correctly handles
 * all possible combinations of boolean expressions.
 *
 * To run these tests, you need PHPUnit installed.
 * Run: phpunit tests/BooleanEvaluatorTest.php
 *
 * @package Layered\IfMenu
 * @since 0.20.0
 */

require_once dirname(__DIR__) . '/src/BooleanEvaluator.php';

use Layered\IfMenu\BooleanEvaluator;

class BooleanEvaluatorTest {

	public static function runAllTests() {
		echo "Running BooleanEvaluator Tests...\n\n";

		$passed = 0;
		$failed = 0;

		// Test 1: Single values
		echo "Test 1: Single Values\n";
		if (self::testSingleValues()) {
			$passed++;
			echo "✓ PASSED\n\n";
		} else {
			$failed++;
			echo "✗ FAILED\n\n";
		}

		// Test 2: AND operations
		echo "Test 2: AND Operations\n";
		if (self::testAndOperations()) {
			$passed++;
			echo "✓ PASSED\n\n";
		} else {
			$failed++;
			echo "✗ FAILED\n\n";
		}

		// Test 3: OR operations
		echo "Test 3: OR Operations\n";
		if (self::testOrOperations()) {
			$passed++;
			echo "✓ PASSED\n\n";
		} else {
			$failed++;
			echo "✗ FAILED\n\n";
		}

		// Test 4: Mixed operations
		echo "Test 4: Mixed AND/OR Operations\n";
		if (self::testMixedOperations()) {
			$passed++;
			echo "✓ PASSED\n\n";
		} else {
			$failed++;
			echo "✗ FAILED\n\n";
		}

		// Test 5: Edge cases
		echo "Test 5: Edge Cases\n";
		if (self::testEdgeCases()) {
			$passed++;
			echo "✓ PASSED\n\n";
		} else {
			$failed++;
			echo "✗ FAILED\n\n";
		}

		// Summary
		echo "=====================================\n";
		echo "Test Results: $passed passed, $failed failed\n";
		echo "=====================================\n";

		return $failed === 0;
	}

	private static function testSingleValues() {
		$tests = [
			['1', true],
			['0', false],
		];

		foreach ($tests as [$expression, $expected]) {
			$result = BooleanEvaluator::evaluate($expression);
			if ($result !== $expected) {
				echo "  ✗ Expression '$expression' expected " . ($expected ? 'true' : 'false') . " but got " . ($result ? 'true' : 'false') . "\n";
				return false;
			}
		}

		return true;
	}

	private static function testAndOperations() {
		$tests = [
			['1 and 1', true],
			['1 and 0', false],
			['0 and 1', false],
			['0 and 0', false],
			['1 and 1 and 1', true],
			['1 and 1 and 0', false],
			['1 and 0 and 1', false],
		];

		foreach ($tests as [$expression, $expected]) {
			$result = BooleanEvaluator::evaluate($expression);
			if ($result !== $expected) {
				echo "  ✗ Expression '$expression' expected " . ($expected ? 'true' : 'false') . " but got " . ($result ? 'true' : 'false') . "\n";
				return false;
			}
		}

		return true;
	}

	private static function testOrOperations() {
		$tests = [
			['1 or 1', true],
			['1 or 0', true],
			['0 or 1', true],
			['0 or 0', false],
			['1 or 1 or 1', true],
			['0 or 0 or 1', true],
			['0 or 0 or 0', false],
		];

		foreach ($tests as [$expression, $expected]) {
			$result = BooleanEvaluator::evaluate($expression);
			if ($result !== $expected) {
				echo "  ✗ Expression '$expression' expected " . ($expected ? 'true' : 'false') . " but got " . ($result ? 'true' : 'false') . "\n";
				return false;
			}
		}

		return true;
	}

	private static function testMixedOperations() {
		$tests = [
			// AND has higher precedence than OR
			['1 and 1 or 0', true],       // (1 AND 1) OR 0 = 1 OR 0 = 1
			['0 and 1 or 1', true],       // (0 AND 1) OR 1 = 0 OR 1 = 1
			['0 or 1 and 1', true],       // 0 OR (1 AND 1) = 0 OR 1 = 1
			['1 or 0 and 0', true],       // 1 OR (0 AND 0) = 1 OR 0 = 1
			['0 or 0 and 1', false],      // 0 OR (0 AND 1) = 0 OR 0 = 0
			['1 and 0 or 1 and 1', true], // (1 AND 0) OR (1 AND 1) = 0 OR 1 = 1
		];

		foreach ($tests as [$expression, $expected]) {
			$result = BooleanEvaluator::evaluate($expression);
			if ($result !== $expected) {
				echo "  ✗ Expression '$expression' expected " . ($expected ? 'true' : 'false') . " but got " . ($result ? 'true' : 'false') . "\n";
				return false;
			}
		}

		return true;
	}

	private static function testEdgeCases() {
		$tests = [
			['', false],              // Empty string
			['  1  ', true],          // Extra spaces
			['1   and   1', true],    // Multiple spaces
			['  0  or  1  ', true],   // Spaces everywhere
		];

		foreach ($tests as [$expression, $expected]) {
			$result = BooleanEvaluator::evaluate($expression);
			if ($result !== $expected) {
				echo "  ✗ Expression '$expression' expected " . ($expected ? 'true' : 'false') . " but got " . ($result ? 'true' : 'false') . "\n";
				return false;
			}
		}

		return true;
	}
}

// Run tests if this file is executed directly
if (php_sapi_name() === 'cli' && isset($argv[0]) && basename($argv[0]) === 'BooleanEvaluatorTest.php') {
	$success = BooleanEvaluatorTest::runAllTests();
	exit($success ? 0 : 1);
}
