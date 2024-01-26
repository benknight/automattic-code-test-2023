<?php
require_once __DIR__ . '/../class-rusty-inc-org-chart-plugin.php';

class Rusty_Inc_Org_Chart_Plugin_Test extends WP_UnitTestCase {
	/**
	 * An instance of our plugin so that we can interact with it.
	 *
	 * @var Rusty_Inc_Org_Chart_Plugin
	 */
	protected $plugin;

	/**
	 * Unit test initialization. Makes sure database tables are created, etc.
	 */
	public function setUp() {
		global $wpdb;

		parent::setUp();

		$this->plugin = new Rusty_Inc_Org_Chart_Plugin( $wpdb );
		$this->plugin->rusty_db->create_tables();
	}

	public function test_ui_uses_tree_from_db() {
		// empty tree tables as we will test just one entry without default values
		$this->plugin->rusty_db->empty_tables();

		$name_row = array(
			'id'   => 1,
			'name' => 'Baba',
		);

		$tree_row = array(
			'name_id'   => 1,
			'emoji'     => '👪',
			'parent_id' => null,
		);

		$this->plugin->rusty_db->db->insert( $this->plugin->rusty_db->names_table, $name_row );
		$this->plugin->rusty_db->db->insert( $this->plugin->rusty_db->tree_table, $tree_row );

		$this->plugin->scripts_in_footer();
		$tree_json_prefix = '{"name_id":1,"emoji":"\ud83d\udc6a","parent_id":null,"referer":null,"id":1,"name":"Baba","outdated_at":null,"children"';
		$this->expectOutputContains( $tree_json_prefix );
	}

	private function expectOutputContains( $substring ) {
		$this->expectOutputRegex( '/' . preg_quote( $substring ) . '/' );
	}
}
