<?php
require_once __DIR__ . '/../class-rusty-inc-org-chart-tree.php';

class Rusty_Inc_Org_Chart_Tree_Test extends WP_UnitTestCase {

	public function test_empty_list_returns_null() {
		$this->assertEquals( null, ( new Rusty_Inc_Org_Chart_Tree( array() ) )->get_nested_tree() );
	}

	public function test_only_root_returns_single_node() {
		$only_root = array(
			array(
				'id'        => 1,
				'name'      => 'root',
				'parent_id' => null,
			),
		);
		$expected  = array_merge( $only_root[0], array( 'children' => array() ) );
		$this->assertEquals( $expected, ( new Rusty_Inc_Org_Chart_Tree( $only_root ) )->get_nested_tree() );
	}

	public function test_three_levels_deep_structure() {
		$list_of_teams = array(
			array(
				'id'        => 2,
				'name'      => 'Food',
				'emoji'     => '🥩',
				'parent_id' => 1,
			),
			array(
				'id'        => 4,
				'name'      => 'Massages',
				'emoji'     => '💆',
				'parent_id' => 3,
			),
			array(
				'id'        => 3,
				'name'      => 'Canine Therapy',
				'emoji'     => '😌',
				'parent_id' => 1,
			),
			array(
				'id'        => 5,
				'name'      => 'Games',
				'emoji'     => '🎾',
				'parent_id' => 3,
			),
			array(
				'id'        => 1,
				'name'      => 'Rusty Corp.',
				'emoji'     => '🐕',
				'parent_id' => null,
			),
		);
		$expected      = array(
			'id'        => 1,
			'name'      => 'Rusty Corp.',
			'emoji'     => '🐕',
			'parent_id' => null,
			'children'  => array(
				array(
					'id'        => 2,
					'name'      => 'Food',
					'emoji'     => '🥩',
					'parent_id' => 1,
					'children'  => array(),
				),
				array(
					'id'        => 3,
					'name'      => 'Canine Therapy',
					'emoji'     => '😌',
					'parent_id' => 1,
					'children'  => array(
						array(
							'id'        => 4,
							'name'      => 'Massages',
							'emoji'     => '💆',
							'parent_id' => 3,
							'children'  => array(),
						),
						array(
							'id'        => 5,
							'name'      => 'Games',
							'emoji'     => '🎾',
							'parent_id' => 3,
							'children'  => array(),
						),
					),
				),
			),
		);
		$this->assertEquals( $expected, ( new Rusty_Inc_Org_Chart_Tree( $list_of_teams ) )->get_nested_tree() );
	}
}
