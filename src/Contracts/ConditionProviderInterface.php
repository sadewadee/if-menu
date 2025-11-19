<?php
namespace Layered\IfMenu\Contracts;

/**
 * Condition Provider Interface
 *
 * Defines the contract for all condition providers in the If Menu plugin.
 * Each provider must implement this interface to register visibility conditions.
 *
 * @package Layered\IfMenu
 * @since 0.20.0
 */
interface ConditionProviderInterface {

	/**
	 * Get all conditions provided by this provider
	 *
	 * Each condition should be an array with the following structure:
	 * [
	 *     'id'        => 'unique-condition-id',     // Required: Unique identifier
	 *     'name'      => 'Display Name',            // Required: User-facing name
	 *     'condition' => callable,                  // Required: Callback function
	 *     'group'     => 'Group Name',              // Optional: For UI grouping
	 *     'alias'     => 'Alternative Name',        // Optional: Alternative identifier
	 *     'type'      => 'multiple',                // Optional: If supports multiple options
	 *     'options'   => [],                        // Optional: Available options array
	 * ]
	 *
	 * @return array Array of condition definitions
	 */
	public function getConditions(): array;
}
