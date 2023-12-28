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
		/**
		 * Example code using https://developer.wordpress.org/reference/hooks/pre_http_request
		 * to get a fake response from an HTTP request.
		 */
		add_filter(
			'pre_http_request',
			function ( $false, $args, $url ) {
				return array(
					'headers'  => array(
						'Content-Type' => 'application/json',
					),
					'cookies'  => array(),
					'filename' => null,
					// HTTP status code
					'response' => array( 'code' => 200 ),
					'success'  => 1,
					// returning our default names here, rather than whatever the remote API would respond with
					'body'     => json_encode( array_column( Rusty_Inc_Org_Chart_DB::DEFAULT_NAMES, 'name' ) ),
				);
			},
			10,
			3
		);
		/*
		 * It's OK to use DB calls within `WP_UnitTestCase`, no need to mock these
		 * as they're executed in a test dummy environment, using bin/install-wp-tests.sh.
		 *
		 * @see https://make.wordpress.org/cli/handbook/misc/plugin-unit-tests/
		 */
		$this->cli->sync( null, null );

		$names = $this->rusty_factory->get_objects();

		$this->assertNotEmpty( $names, 'Sync method did not insert anything in the database.' );
		/**
		 * This test is just here to give you a few pointers on WordPress testing.
		 */
		$this->assertEquals( array_column( $names, 'name' ), array_column( Rusty_Inc_Org_Chart_DB::DEFAULT_NAMES, 'name' ), 'The entries in the database changed, but the remote was the same as the local list.' );
	}
}
