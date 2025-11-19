<?php
namespace Layered\IfMenu;

use Layered\IfMenu\Contracts\ConditionProviderInterface;

/**
 * Condition Registry
 *
 * Central registry for all condition providers.
 * Manages registration and collection of visibility conditions.
 *
 * @package Layered\IfMenu
 * @since 0.20.0
 */
class ConditionRegistry {

	/**
	 * Registered condition providers
	 *
	 * @var ConditionProviderInterface[]
	 */
	private static $providers = [];

	/**
	 * Register a condition provider
	 *
	 * @param ConditionProviderInterface $provider The provider to register
	 * @return void
	 */
	public static function register(ConditionProviderInterface $provider) {
		self::$providers[] = $provider;
	}

	/**
	 * Get all conditions from all registered providers
	 *
	 * @param bool $for_testing If true, return conditions indexed by ID for easier lookup
	 * @return array Array of all conditions
	 */
	public static function getConditions($for_testing = false) {
		$conditions = [];

		// Collect conditions from all registered providers
		foreach (self::$providers as $provider) {
			$providerConditions = $provider->getConditions();
			$conditions = array_merge($conditions, $providerConditions);
		}

		// Apply WordPress filter for extensibility
		$conditions = apply_filters('if_menu_conditions', $conditions);

		// Index by ID for testing/lookup if requested
		if ($for_testing) {
			$indexed = [];
			foreach ($conditions as $condition) {
				if (isset($condition['id'])) {
					$indexed[$condition['id']] = $condition;
				}
				if (isset($condition['name'])) {
					$indexed[$condition['name']] = $condition;
				}
				if (isset($condition['alias'])) {
					$indexed[$condition['alias']] = $condition;
				}
			}
			return $indexed;
		}

		return $conditions;
	}

	/**
	 * Clear all registered providers (useful for testing)
	 *
	 * @return void
	 */
	public static function clear() {
		self::$providers = [];
	}

	/**
	 * Get count of registered providers
	 *
	 * @return int Number of registered providers
	 */
	public static function count() {
		return count(self::$providers);
	}
}
