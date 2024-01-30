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

		// Fetch data from API
		$result = $this->fetch_remote_names();

		if ( is_wp_error( $result ) ) {
			WP_CLI::debug( $result );
			WP_CLI::error( 'Failed to fetch remote names' );
		}

		WP_CLI::log( sprintf( '%s names fetched from server', count( $result ) ) );

		// Get local data
		$rusty_db    = new Rusty_Inc_Org_Chart_DB( $wpdb );
		$tree        = $rusty_db->get_tree();
		$local_names = $rusty_db->get_names();

		// Initialize counts
		$outdated_count = 0;

		// Create a hash list of remote names for more performant existence checking
		$remote_names  = array_flip( $result );
		$ids_to_delete = array();

		foreach ( $local_names as $local_name ) {
			if ( isset( $remote_names[ $local_name['name'] ] ) ) {
				// Remove any pre-existing names so that we end up with an object only containing new names
				unset( $remote_names[ $local_name['name'] ] );
			} else {
				// Handle local names that are no longer present in the remote list:
				$local_name_in_use = false;

				foreach ( $tree as $row ) {
					if ( $row['name_id'] === $local_name['id'] ) {
						$local_name_in_use = true;
						break;
					}
				}

				// If the local name is in use, mark it outdated if it isn't already
				// No need to batch queries here because we don't expect many items to become outdated
				if ( $local_name_in_use && is_null( $row['outdated_at'] ) ) {
					$rusty_db->update_name(
						$local_name['id'],
						array( 'outdated_at' => current_time( 'mysql' ) )
					);
					++$outdated_count;
				}

				// Delete if not in use
				if ( ! $local_name_in_use ) {
					$ids_to_delete[] = $local_name['id'];
				}
			}
		}

		if ( count( $ids_to_delete ) > 0 ) {
			$wpdb->query(
				$wpdb->prepare(
					'DELETE FROM %i WHERE id IN (',
					$rusty_db->names_table
				) . implode( ', ', $ids_to_delete ) . ')'
			);
		}

		$new_remote_names = array_keys( $remote_names );
		$new_count        = count( $new_remote_names );

		if ( $new_count > 0 ) {
			$max_id = $wpdb->get_var(
				$wpdb->prepare(
					'SELECT MAX(id) FROM %i',
					$rusty_db->names_table
				)
			);

			$starting_id = $max_id + 1;
			$rows        = array();

			foreach ( $new_remote_names as $index => $name ) {
				$rows[] = $wpdb->prepare( '(%d, %s)', $starting_id + $index, $name );
			}

			$wpdb->query(
				$wpdb->prepare(
					'INSERT INTO %i (id, name) VALUES',
					$rusty_db->names_table,
				) . implode( ', ', $rows )
			);
		}

		WP_CLI::success(
			sprintf(
				'Done! Added: %s, Outdated: %s, Deleted: %s',
				$new_count,
				$outdated_count,
				count( $ids_to_delete ),
			)
		);
	}

	/**
	 * Fetches remote names from the API
	 */
	private function fetch_remote_names() {
		$url       = self::NAMES_ENDPOINT;
		$all_names = array();

		do {
			// If we're rate-limited, sleep until the rate limit is reset
			while ( get_transient( 'rusty_api_rate_limit_wait' ) ) {
				sleep( 5 );
			}

			$response = wp_remote_get( $url );

			if ( is_wp_error( $response ) ) {
				return $response;
			}

			$response_code = wp_remote_retrieve_response_code( $response );
			$body          = wp_remote_retrieve_body( $response );
			$names         = json_decode( $body, true );

			// Handle rate limit response
			if ( 429 === $response_code ) {
				$headers    = wp_remote_retrieve_headers( $response );
				$reset_time = isset( $headers['x-ratelimit-reset'] ) ? intval( $headers['x-ratelimit-reset'] ) : 5;

				// Set a transient to block further requests
				set_transient( 'rusty_api_rate_limit_wait', 1, $reset_time );

				// Sleep for the reset duration then continue
				sleep( $reset_time );
				continue;
			} elseif ( 200 !== $response_code || ! is_array( $names ) ) {
				return new WP_Error( 'invalid_response', 'Invalid API response', $response );
			}

			// Filter out any non-string names
			$filtered_names = array_filter(
				$names,
				function ( $name ) {
					return is_string( $name );
				}
			);

			// Use array_unique to make sure there are no duplicates
			$all_names = array_unique( array_merge( $all_names, $filtered_names ) );

			// Check for 'next' page in the Link header
			$headers     = wp_remote_retrieve_headers( $response );
			$link_header = isset( $headers['link'] ) ? $headers['link'] : '';

			$url = '';
			if ( preg_match( '/<(https?:\/\/[^>]+)>; rel="next"/', $link_header, $matches ) ) {
				$url = $matches[1];
			}
		} while ( ! empty( $url ) );

		return $all_names;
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
