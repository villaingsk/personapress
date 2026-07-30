<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.DirectDatabaseQuery
class PersonaPress_Author_Manager {
	private $table_name;

	public function __construct() {
		$this->table_name = personapress_get_table_name( 'authors' );
	}

	public function get_all() {
		global $wpdb;

		return $wpdb->get_results( "SELECT * FROM {$this->table_name} ORDER BY rotation_order ASC, id ASC" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	public function get_active() {
		global $wpdb;

		return $wpdb->get_results( "SELECT * FROM {$this->table_name} WHERE is_active = 1 ORDER BY rotation_order ASC, id ASC" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	public function get( $id ) {
		global $wpdb;

		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$this->table_name} WHERE id = %d", $id ) );
	}

	public function create( $data ) {
		global $wpdb;

		$now = current_time( 'mysql' );

		$wpdb->insert(
			$this->table_name,
			array(
				'name'                   => $data['name'],
				'wp_user_id'             => $data['wp_user_id'],
				'bio'                    => $data['bio'],
				'tone'                   => $data['tone'],
				'writing_style'          => $data['writing_style'],
				'opening_style'          => $data['opening_style'],
				'closing_style'          => $data['closing_style'],
				'vocabulary_preferences' => $data['vocabulary_preferences'],
				'forbidden_phrases'      => $data['forbidden_phrases'],
				'rotation_order'         => $data['rotation_order'],
				'is_active'              => $data['is_active'],
				'niche_topics'           => $data['niche_topics'],
				'keyword_style'          => $data['keyword_style'],
				'auto_research'          => $data['auto_research'],
				'created_at'             => $now,
				'updated_at'             => $now,
			),
			array( '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%d', '%s', '%s' )
		);

		return $wpdb->insert_id;
	}

	public function update( $id, $data ) {
		global $wpdb;

		return $wpdb->update(
			$this->table_name,
			array(
				'name'                   => $data['name'],
				'wp_user_id'             => $data['wp_user_id'],
				'bio'                    => $data['bio'],
				'tone'                   => $data['tone'],
				'writing_style'          => $data['writing_style'],
				'opening_style'          => $data['opening_style'],
				'closing_style'          => $data['closing_style'],
				'vocabulary_preferences' => $data['vocabulary_preferences'],
				'forbidden_phrases'      => $data['forbidden_phrases'],
				'rotation_order'         => $data['rotation_order'],
				'is_active'              => $data['is_active'],
				'niche_topics'           => $data['niche_topics'],
				'keyword_style'          => $data['keyword_style'],
				'auto_research'          => $data['auto_research'],
				'updated_at'             => current_time( 'mysql' ),
			),
			array(
				'id' => $id,
			),
			array( '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%d', '%s' ),
			array( '%d' )
		);
	}

	public function delete( $id ) {
		global $wpdb;

		return $wpdb->delete( $this->table_name, array( 'id' => $id ), array( '%d' ) );
	}

	public function get_next_rotation_author() {
		$authors = $this->get_active();

		if ( empty( $authors ) ) {
			return null;
		}

		$last_used_id = (int) get_option( 'personapress_last_used_author_id', 0 );
		$next_author  = $authors[0];

		foreach ( $authors as $index => $author ) {
			if ( (int) $author->id === $last_used_id ) {
				$next_author = isset( $authors[ $index + 1 ] ) ? $authors[ $index + 1 ] : $authors[0];
				break;
			}
		}

		update_option( 'personapress_last_used_author_id', (int) $next_author->id );

		return $next_author;
	}

	public function get_random_active_author() {
		$authors = $this->get_active();

		if ( empty( $authors ) ) {
			return null;
		}

		return $authors[ array_rand( $authors ) ];
	}

	public function get_auto_research_authors() {
		global $wpdb;

		return $wpdb->get_results(
			"SELECT * FROM {$this->table_name} 
			WHERE is_active = 1 
			AND auto_research = 1 
			AND niche_topics IS NOT NULL 
			AND niche_topics != '' 
			ORDER BY rotation_order ASC, id ASC"
		);
	}
}
// phpcs:enable
