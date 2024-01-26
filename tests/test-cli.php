<?php
require_once __DIR__ . '/../class-rusty-inc-org-chart-cli.php';
require_once __DIR__ . '/factory-cli.php';

class Rusty_Inc_Org_Chart_CLI_Test extends WP_UnitTestCase {
	/**
	 * An instance of our plugin so that we can interact with it.
	 *
	 * @var Rusty_Inc_Org_Chart_CLI
	 */
	protected $cli;

	/**
	 * An instance of our Factory class so that we can interact with the database.
	 *
	 * @var Rusty_Inc_Org_Chart_Factory
	 */
	protected $rusty_factory;

	/**
	 * Unit test initialization. Makes sure database tables are created, etc.
	 */
	public function setUp() {
		parent::setUp();

		$this->rusty_factory = new Rusty_Inc_Org_Chart_Factory();
		$this->cli           = new Rusty_Inc_Org_Chart_CLI();
	}

	public function test_sync_method_works_when_local_list_equals_remote() {
		add_filter(
			'pre_http_request',
			function ( $false, $args, $url ) {
				return array(
					'headers'  => array(
						'Content-Type' => 'application/json',
					),
					'cookies'  => array(),
					'filename' => null,
					'response' => array( 'code' => 200 ),
					'success'  => 1,
					'body'     => json_encode( array_column( Rusty_Inc_Org_Chart_DB::DEFAULT_NAMES, 'name' ) ),
				);
			},
			10,
			3
		);

		$this->cli->sync( null, null );

		$names = $this->rusty_factory->get_objects();

		$this->assertEquals(
			array_column( $names, 'name' ),
			array_column( Rusty_Inc_Org_Chart_DB::DEFAULT_NAMES, 'name' ),
			'The entries in the database changed, but the remote was the same as the local list.'
		);
	}

	public function test_sync_method_works_when_remote_names_removed() {
		add_filter(
			'pre_http_request',
			function ( $false, $args, $url ) {
				return array(
					'headers'  => array(
						'Content-Type' => 'application/json',
					),
					'cookies'  => array(),
					'filename' => null,
					'response' => array( 'code' => 200 ),
					'success'  => 1,
					'body'     => '[]',
				);
			},
			10,
			3
		);

		$this->cli->sync( null, null );

		$names = $this->rusty_factory->get_objects();

		// Local names not in use should have been removed
		$this->assertEquals(
			array_column( $names, 'name' ),
			array( 'Rusty Corp.', 'Food', 'Canine Therapy', 'Massages', 'Games' ),
			'Local names did not sync correctly with remote names'
		);

		// The rest should have been marked as outdated
		foreach ( array_column( $names, 'outdated_at' ) as $item ) {
			$this->assertNotNull( $item, 'Local name did not get marked outdated' );
		}

		// Sync again
		$this->cli->sync( null, null );

		// Outdated should only ever get set once
		$this->assertEquals(
			array_column( $this->rusty_factory->get_objects(), 'outdated_at' ),
			array_column( $names, 'outdated_at' ),
			'Items marked as outdated more than once'
		);
	}

	public function test_sync_method_works_when_remote_names_added() {
		add_filter(
			'pre_http_request',
			function ( $false, $args, $url ) {
				return array(
					'headers'  => array(
						'Content-Type' => 'application/json',
					),
					'cookies'  => array(),
					'filename' => null,
					'response' => array( 'code' => 200 ),
					'success'  => 1,
					'body'     => '[ "Ben’s Besties" ]',
				);
			},
			10,
			3
		);

		$this->cli->sync( null, null );

		$names = $this->rusty_factory->get_objects();

		$this->assertContains(
			'Ben’s Besties',
			array_column( $names, 'name' ),
			'Remote name was not added'
		);
	}
}
