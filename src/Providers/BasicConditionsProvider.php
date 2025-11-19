<?php
namespace Layered\IfMenu\Providers;

use Layered\IfMenu\Contracts\ConditionProviderInterface;

/**
 * Basic Conditions Provider
 *
 * Provides basic visibility conditions for menu items including:
 * - User roles
 * - User state (logged in/out)
 * - Page types
 * - Device detection
 * - Language (RTL)
 *
 * @package Layered\IfMenu
 * @since 0.20.0
 */
class BasicConditionsProvider implements ConditionProviderInterface {

	/**
	 * Get all basic conditions
	 *
	 * @return array Array of condition definitions
	 */
	public function getConditions(): array {
		$conditions = [];

		// User roles
		$conditions = array_merge($conditions, $this->getUserRoleConditions());

		// User state
		$conditions = array_merge($conditions, $this->getUserStateConditions());

		// Page types
		$conditions = array_merge($conditions, $this->getPageTypeConditions());

		// Devices
		$conditions = array_merge($conditions, $this->getDeviceConditions());

		// Language
		$conditions = array_merge($conditions, $this->getLanguageConditions());

		return $conditions;
	}

	/**
	 * Get user role conditions
	 *
	 * @return array
	 */
	private function getUserRoleConditions(): array {
		global $wp_roles;
		$conditions = [];

		// User roles
		foreach ($wp_roles->role_names as $roleId => $role) {
			$conditions[] = [
				'id'		=>	'user-is-' . $roleId,
				'name'		=>	sprintf(__('Is %s', 'if-menu'), $role),
				'alias'		=>	sprintf(__('User is %s', 'if-menu'), $role),
				'condition'	=>	function() use($roleId) {
					global $current_user;
					return is_user_logged_in() && in_array($roleId, $current_user->roles);
				},
				'group'		=>	__('User', 'if-menu')
			];
		}

		// Super admin for multisite
		if (defined('WP_ALLOW_MULTISITE') && WP_ALLOW_MULTISITE === true) {
			$conditions[] = [
				'id'		=>	'user-is-super-admin',
				'name'		=>	sprintf(__('Is %s', 'if-menu'), 'Super Admin'),
				'condition'	=>	'is_super_admin',
				'group'		=>	__('User', 'if-menu')
			];
		}

		return $conditions;
	}

	/**
	 * Get user state conditions
	 *
	 * @return array
	 */
	private function getUserStateConditions(): array {
		$conditions = [];

		// User logged in
		$conditions[] = [
			'id'		=>	'user-logged-in',
			'name'		=>	__('Is logged in', 'if-menu'),
			'alias'		=>	__('User is logged in', 'if-menu'),
			'condition'	=>	'is_user_logged_in',
			'group'		=>	__('User', 'if-menu')
		];

		// Multisite: logged in for current site
		if (defined('WP_ALLOW_MULTISITE') && WP_ALLOW_MULTISITE === true) {
			$conditions[] = [
				'id'		=>	'user-logged-in-current-site',
				'name'		=>	__('Is logged in for current site', 'if-menu'),
				'condition'	=>	function() {
					return current_user_can('read');
				},
				'group'		=>	__('User', 'if-menu')
			];
		}

		// User registration allowed
		$conditions[] = [
			'id'		=>	'users-can-register',
			'name'		=>	__('User registration is allowed', 'if-menu'),
			'condition'	=>	function() {
				return (bool) get_option('users_can_register');
			},
			'group'		=>	__('User', 'if-menu')
		];

		return $conditions;
	}

	/**
	 * Get page type conditions
	 *
	 * @return array
	 */
	private function getPageTypeConditions(): array {
		return [
			[
				'id'		=>	'front-page',
				'name'		=>	__('Front Page', 'if-menu'),
				'condition'	=>	'is_front_page',
				'group'		=>	__('Page type', 'if-menu')
			],
			[
				'id'		=>	'single-post',
				'name'		=>	__('Single Post', 'if-menu'),
				'condition'	=>	'is_single',
				'group'		=>	__('Page type', 'if-menu')
			],
			[
				'id'		=>	'is-page',
				'name'		=>	__('Page', 'if-menu'),
				'condition'	=>	'is_page',
				'group'		=>	__('Page type', 'if-menu')
			],
			[
				'id'		=>	'page-archive',
				'name'		=>	__('Is Archive page', 'if-menu'),
				'condition'	=>	'is_archive',
				'group'		=>	__('Page type', 'if-menu')
			]
		];
	}

	/**
	 * Get device detection conditions
	 *
	 * @return array
	 */
	private function getDeviceConditions(): array {
		return [
			[
				'id'		=>	'is-mobile',
				'name'		=>	__('Mobile', 'if-menu'),
				'condition'	=>	'wp_is_mobile',
				'group'		=>	__('Device', 'if-menu')
			]
		];
	}

	/**
	 * Get language conditions
	 *
	 * @return array
	 */
	private function getLanguageConditions(): array {
		return [
			[
				'id'		=>	'language-is-rtl',
				'name'		=>	__('Is RTL', 'if-menu'),
				'condition'	=>	'is_rtl',
				'group'		=>	__('Language', 'if-menu')
			]
		];
	}
}
