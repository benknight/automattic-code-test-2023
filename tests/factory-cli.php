<?php
require_once __DIR__ . '/../class-rusty-inc-org-chart-db.php';

class Rusty_Inc_Org_Chart_Factory extends WP_UnitTest_Factory_For_Thing {
	/**
	 * An instance of our Db class so that we can interact with the database.
	 *
	 * @var Rusty_Inc_Org_Chart_Db
	 */
	protected $db;

	public function __construct() {
		global $wpdb;

		$this->db = new Rusty_Inc_Org_Chart_DB( $wpdb );
		$this->db->create_tables();
	}

	/**
	 * Creates an object.
	 *
	 * @param array $args The arguments.
	 *
	 * @return mixed The result. Can be anything.
	 */
	public function create_object( $args ) {
		return $this->db->insert_name( $args['name'] );
	}

	/**
	 * Updates an existing object.
	 *
	 * @param int   $object The object ID.
	 * @param array $fields The values to update.
	 *
	 * @return mixed The result. Can be anything.
	 */
	public function update_object( $object, $fields ) {
		return $this->db->update_name( $object, $fields['name'] );
	}

	/**
	 * Retrieves an object by ID.
	 *
	 * @param int $object_id The object ID.
	 *
	 * @return mixed The object. Can be anything.
	 */
	public function get_object_by_id( $object_id ) {
		return $this->db->get_name( $object_id );
	}

	/**
	 * Retrieves an object by ID.
	 *
	 * @return array The list of objects. Can be anything.
	 */
	public function get_objects() {
		return $this->db->get_names();
	}
}
