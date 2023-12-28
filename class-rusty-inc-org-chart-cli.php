<?php

require_once __DIR__ . '/class-rusty-inc-org-chart-db.php';

class Rusty_Inc_Org_Chart_CLI {

	public const NAMES_ENDPOINT = 'https://public-api.wordpress.com/wpcom/v2/work-with-us/names';

	/**
	 * Sets the org chart in the plugin to a pre-defined value.
	 *
	 * @subcommand sync-names
	 */
	public function sync( $args, $assoc_args ) {
		global $wpdb;
		// The variable `$wpdb` enables us to make database calls to the WordPress instance,
		// details are available at https://developer.wordpress.org/reference/classes/wpdb/

		$rusty_db = new Rusty_Inc_Org_Chart_DB( $wpdb );

		// The global function `wp_remote_get( $url, $args = [] )` enables us to perform HTTP GET requests
		// details are available at https://developer.wordpress.org/reference/functions/wp_remote_get/
		// E.g. $response = wp_remote_get( 'http://www.example.com/index.html' );

		// TODO: Implement the sync names functionality.

		WP_CLI::success( 'Done!' );
	}

	/**
	 * Resets the tree and name databases to default values
	 *
	 * WARNING! This will permanently overwrite the current org-chart!
	 *
	 * @subcommand reset-data
	 */
	public function reset( $args, $assoc_args ) {
		global $wpdb;

		WP_CLI::log( 'Deleting the current org chart and reloading tables...' );

		$rusty_db = new Rusty_Inc_Org_Chart_DB( $wpdb );
		if ( ! $rusty_db->empty_tables() ) {
			WP_CLI::error( 'Error resetting the org chart, emptying trees failed' );
		}

		if ( ! $rusty_db->load_defaults() ) {
			WP_CLI::error( 'Error resetting the org chart, loading defaults failed' );
		}

		WP_CLI::success( 'Done!' );
	}
}
