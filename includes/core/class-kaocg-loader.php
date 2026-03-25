<?php
/**
 * Loader class for registering WordPress hooks.
 *
 * @package Kaddora_AI_Omnichannel_Campaign_Generator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class KAOCG_Loader
 */
class KAOCG_Loader {

	/**
	 * The array of actions registered with WordPress.
	 *
	 * @var array
	 */
	protected $actions = array();

	/**
	 * The array of filters registered with WordPress.
	 *
	 * @var array
	 */
	protected $filters = array();

	/**
	 * Add a new action to the collection.
	 *
	 * @param object $component The object on which the action is defined.
	 * @param string $hook      The name of the WordPress action.
	 * @param string $callback  The name of the function defined on the component.
	 * @param int    $priority  The priority at which the function should be fired.
	 * @param int    $accepted_args The number of arguments that should be passed.
	 *
	 * @return void
	 */
	public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->actions[] = $this->build_hook(
			$hook,
			$component,
			$callback,
			$priority,
			$accepted_args
		);
	}

	/**
	 * Add a new filter to the collection.
	 *
	 * @param string $hook      The name of the WordPress filter.
	 * @param object $component The object on which the filter is defined.
	 * @param string $callback  The name of the function defined on the component.
	 * @param int    $priority  The priority at which the function should be fired.
	 * @param int    $accepted_args The number of arguments that should be passed.
	 *
	 * @return void
	 */
	public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
		$this->filters[] = $this->build_hook(
			$hook,
			$component,
			$callback,
			$priority,
			$accepted_args
		);
	}

	/**
	 * Register all actions and filters with WordPress.
	 *
	 * @return void
	 */
	public function run() {
		foreach ( $this->filters as $hook ) {
			add_filter(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['accepted_args']
			);
		}

		foreach ( $this->actions as $hook ) {
			add_action(
				$hook['hook'],
				array( $hook['component'], $hook['callback'] ),
				$hook['priority'],
				$hook['accepted_args']
			);
		}
	}

	/**
	 * Get all registered actions.
	 *
	 * @return array
	 */
	public function get_actions() {
		return $this->actions;
	}

	/**
	 * Get all registered filters.
	 *
	 * @return array
	 */
	public function get_filters() {
		return $this->filters;
	}

	/**
	 * Build standardized hook data.
	 *
	 * @param string $hook      Hook name.
	 * @param object $component Class instance.
	 * @param string $callback  Callback method name.
	 * @param int    $priority  Hook priority.
	 * @param int    $accepted_args Accepted arguments count.
	 *
	 * @return array
	 */
	protected function build_hook( $hook, $component, $callback, $priority, $accepted_args ) {
		return array(
			'hook'          => $hook,
			'component'     => $component,
			'callback'      => $callback,
			'priority'      => absint( $priority ),
			'accepted_args' => absint( $accepted_args ),
		);
	}
}