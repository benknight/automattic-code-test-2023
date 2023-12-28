<?php

require_once __DIR__ . '/class-rusty-inc-org-chart-tree.php';
require_once __DIR__ . '/class-rusty-inc-org-chart-db.php';

/**
 * Responsible for the WordPress plumbing -- getting the page running, output of JS
 */
class Rusty_Inc_Org_Chart_Plugin {

	public $rusty_db;

	public function __construct( $db ) {
		register_activation_hook( __DIR__ . '/rusty-inc-org-chart.php', array( $this, 'on_activate' ) );
		$this->rusty_db = new Rusty_Inc_Org_Chart_DB( $db );
	}

	/**
	 * Executed when the plugin is activated – mostly installs DB tables
	 */
	public function on_activate() {
		$this->rusty_db->create_tables();
	}

	/**
	 * Registers the initial hooks to get the plugin going, if you're
	 * curious, see https://developer.wordpress.org/plugins/hooks/
	 *
	 * In short, both actions and filters are like events or callbacks. The difference
	 * between them is that the return value from filters is passed to the next callback,
	 * while the return value of actions is ignored. In this plugin we're using mostly actions.
	 */
	public function add_init_action() {
		/* a plugin shouldn't do anything before the "init" hook,
		 * that's why the main initialization code is in the init() method
		 */
		add_action( 'init', array( $this, 'init' ) );
	}

	/**
	 * Executed on the "init" WordPress action -- initializes the bulk
	 * of our hooks
	 */
	public function init() {
		$page_hook_suffix = null;

		/* Registers the UI for "Rusty Inc. Org Chart" page linked from the main
		 * wp-admin menu
		 * @see https://developer.wordpress.org/reference/functions/add_menu_page/
		 */
		add_action(
			'admin_menu',
			function () use ( &$page_hook_suffix ) {
				$position         = 2; // this means the second one from the top
				$page_hook_suffix = add_menu_page( 'Rusty Inc. Org Chart', 'Rusty Inc. Org Chart', 'publish_posts', 'rusty-inc-org-chart', array( $this, 'org_chart_controller' ), 'dashicons-heart', $position );
				add_action( "admin_footer-{$page_hook_suffix}", array( $this, 'scripts_in_footer' ) );
			}
		);
		/**
		 * Handles org chart submission and saving
		 */
		if ( isset( $_POST['tree'] ) ) {
			$this->handle_tree_update();
		}
	}

	/**
	 * Outputs script tags right before closing </body> tag
	 *
	 * We want it in the footer to avoid having to hook on document.onload -- all the DOM we need is
	 * already loaded by now.
	 *
	 * While WordPress has a system to load JavaScript assets, unfortunately it still doesn't support
	 * the ES6 `type=module` convention, so we chose to print the script tags manually in the footer.
	 */
	public function scripts_in_footer() {
		$tree             = new Rusty_Inc_Org_Chart_Tree( $this->rusty_db->get_tree() );
		$tree_js          = $tree->get_nested_tree_js();
		$ui_js_url        = plugins_url( 'ui.js', __FILE__ );
		$framework_js_url = plugins_url( 'framework.js', __FILE__ );
		require __DIR__ . '/admin-page-inline-script.php';
	}

	/**
	 * Callback for add_menu_page() -- outputs the HTML for our org chart UI
	 */
	public function org_chart_controller() {
		require __DIR__ . '/admin-page-template.php';
	}

	private function transform_rows_into_names( $rows ) {
		$allowed_names = $this->rusty_db->get_names();
		$names         = array();
		foreach ( $allowed_names as $allowed_name ) {
			$names[ $allowed_name['name'] ] = $allowed_name['id'];
		}

		$filtered_rows = array_filter(
			$rows,
			function ( $row ) use ( $names ) {
				return in_array( $row['name'], array_keys( $names ), true );
			}
		);

		return array_map(
			function ( $row ) use ( $names ) {
				return array(
					'name_id'   => $names[ $row['name'] ],
					'emoji'     => $row['emoji'],
					'parent_id' => $row['parent_id'],
				);
			},
			$filtered_rows
		);
	}

	/**
	 * Saves the submitted tree into the DB
	 */
	private function handle_tree_update() {
		$tree = json_decode( wp_unslash( $_POST['tree'] ), true );
		if ( $tree ) {
			$teams = $this->get_teams_from_nested_tree( $tree );

			// Extract fields specific to the tree table.
			$existing_db_rows = array_filter(
				$teams,
				function ( $row ) {
					return ! empty( $row['id'] );
				}
			);

			$new_rows = array_filter(
				$teams,
				function ( $row ) {
					return empty( $row['id'] );
				}
			);

			$new_rows = $this->transform_rows_into_names( $new_rows );

			$tree_rows = array_map(
				function ( $row ) {
					return array(
						'name_id'   => $row['name_id'],
						'emoji'     => $row['emoji'],
						'parent_id' => $row['parent_id'],
					);
				},
				$existing_db_rows + $new_rows
			);

			$this->rusty_db->empty_tree_table();

			foreach ( $tree_rows as $tree_row ) {
				$this->rusty_db->db->insert( $this->rusty_db->tree_table, $tree_row );
			}
		}
	}

	/**
	 * Converts the nested tree to a flat array representation, for which:
	 * - each nested array must have the following key:
	 *   - `children`
	 *
	 * @param array $tree Optional. Nested tree array. Default `null`.
	 * @return array|null the tree array or `null` if the tree is empty
	 */
	private static function get_teams_from_nested_tree( $tree = null ) {
		if ( empty( $tree ) || ! is_array( $tree ) ) {
			return null;
		}

		$flat                = array();
		$flat[ $tree['id'] ] = &$tree;

		if ( ! empty( $tree['children'] ) ) {
			// Do recursion on each children array, and merge into $flat.
			foreach ( $tree['children'] as $key => $node ) {
				$flat = $flat + self::get_teams_from_nested_tree( $node );
			}
		}

		unset( $tree['children'] );
		return $flat;
	}
}
