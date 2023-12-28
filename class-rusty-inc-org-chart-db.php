<?php

/**
 * A home for the plugin database functions
 */
class Rusty_Inc_Org_Chart_DB {

	public const DB_NAMES_TABLE = 'rusty_inc_names';
	public const DB_TREE_TABLE  = 'rusty_inc_tree';

	public const DEFAULT_NAMES = array(
		array(
			'id'   => 1,
			'name' => 'Rusty Corp.',
		),
		array(
			'id'   => 2,
			'name' => 'Food',
		),
		array(
			'id'   => 3,
			'name' => 'Canine Therapy',
		),
		array(
			'id'   => 4,
			'name' => 'Massages',
		),
		array(
			'id'   => 5,
			'name' => 'Games',
		),
		array(
			'id'   => 6,
			'name' => 'Treats',
		),
		array(
			'id'   => 7,
			'name' => 'Paw Cosmetics',
		),
	);
	public const DEFAULT_TREE  = array(
		array(
			'name_id' => 1,
			'emoji'   => '🐕',
		),
		array(
			'name_id'   => 2,
			'emoji'     => '🥩',
			'parent_id' => 1,
		),
		array(
			'name_id'   => 3,
			'emoji'     => '😌',
			'parent_id' => 1,
		),
		array(
			'name_id'   => 4,
			'emoji'     => '💆',
			'parent_id' => 3,
		),
		array(
			'name_id'   => 5,
			'emoji'     => '🎾',
			'parent_id' => 3,
		),
	);

	public $db;
	public $names_table;
	public $tree_table;

	/**
	 * @param wpdb $db WordPress database object to use for queries
	 */
	public function __construct( $db ) {
		$this->db          = $db;
		$this->names_table = $db->prefix . self::DB_NAMES_TABLE;
		$this->tree_table  = $db->prefix . self::DB_TREE_TABLE;
	}

	/**
	 * Create or update the Rusty Inc org chart tables then maybe load them with default values if none exist
	 */
	public function create_tables() {
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		// we need the utf8mb4 for the emoji
		$sql = "
		CREATE TABLE {$this->names_table} (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			name VARCHAR (255) NOT NULL UNIQUE,
			outdated_at TIMESTAMP NULL,
			PRIMARY KEY (id)
		) DEFAULT CHARSET = utf8mb4 DEFAULT COLLATE = utf8mb4_unicode_ci;
		CREATE TABLE {$this->tree_table} (
			name_id mediumint(9) NOT NULL,
			emoji tinytext NOT NULL,
			parent_id mediumint(9),
			referer VARCHAR (255) NULL,
			PRIMARY KEY (name_id)
		) DEFAULT CHARSET = utf8mb4 DEFAULT COLLATE = utf8mb4_unicode_ci;
		";

		$this->db->show_errors();
		dbDelta( $sql );
		$this->load_defaults();
	}

	/**
	 * Checks org chart tables and load them with default values if they're empty
	 * @return bool True if table row counts match default array sizes
	 */
	public function load_defaults() {
		if ( 0 === intval( $this->db->get_var( "SELECT COUNT(*) FROM `{$this->names_table}`" ) ) ) {
			foreach ( self::DEFAULT_NAMES as $name_row ) {
				$this->insert_name( $name_row );
			}
		}

		if ( 0 === intval( $this->db->get_var( "SELECT COUNT(*) FROM `{$this->tree_table}`" ) ) ) {
			foreach ( self::DEFAULT_TREE as $tree_row ) {
				$this->db->insert( $this->tree_table, $tree_row );
			}
		}

		return sizeof( self::DEFAULT_NAMES ) === intval( $this->db->get_var( "SELECT COUNT(*) FROM `{$this->names_table}`" ) )
			&& sizeof( self::DEFAULT_TREE ) === intval( $this->db->get_var( "SELECT COUNT(*) FROM `{$this->tree_table}`" ) );
	}

	/**
	 * Empty the name and tree tables
	 * @return bool True if tables were reset and default values were loaded
	 */
	public function empty_tables() {
		return $this->empty_tree_table() && $this->empty_names_table();
	}

	/**
	 * Empty the tree table
	 * @return bool True if tables were reset and default values were loaded
	 */
	public function empty_tree_table() {
		return $this->db->query( "TRUNCATE TABLE {$this->tree_table}" );
	}

	/**
	 * Empty the name table
	 * @return bool True if tables were reset and default values were loaded
	 */
	public function empty_names_table() {
		return $this->db->query( "TRUNCATE TABLE {$this->names_table}" );
	}

	/**
	 * Get the tree as defined in tree table with name data
	 * @return array Tree as array loaded with name data
	 */
	public function get_tree() {
		$sql = "
			SELECT *
			FROM {$this->tree_table}
			LEFT JOIN {$this->names_table}
			ON {$this->tree_table}.name_id = {$this->names_table}.id
		";

		return $this->db->get_results( $sql, 'ARRAY_A' );
	}

	/**
	 * Get the names as defined in the names table
	 * @return array List of names
	 */
	public function get_names() {
		$sql = "
			SELECT *
			FROM {$this->names_table}
		";

		return $this->db->get_results( $sql, 'ARRAY_A' );
	}

	/**
	 * Get a specific name by id.
	 *
	 * @param int    $id   ID of the record to update.
	 *
	 * @return array List of names
	 */
	public function get_name( $id ) {
		$sql = "
			SELECT *
			FROM {$this->names_table}
			WHERE ID = %d
		";

		return $this->db->get_results( $this->db->prepare( $sql, $id ), 'ARRAY_A' );
	}
	/**
	 * Insert a name in the database.
	 *
	 * @param string $name Name.
	 *
	 * @return (int|false) The number of rows inserted, or false on error.
	 */
	public function insert_name( $name ) {
		return $this->db->insert( $this->names_table, $name );
	}

	/**
	 * Insert a name in the database.
	 *
	 * @param int    $id   ID of the record to update.
	 * @param string $name New name.
	 *
	 * @return (int|false) The number of rows inserted, or false on error.
	 */
	public function update_name( $id, $name ) {
		$data  = array( 'name' => $name );
		$where = array( 'id' => $id );

		return $this->db->update( $this->names_table, $data, $where );
	}
}
