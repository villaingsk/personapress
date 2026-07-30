<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.DirectDatabaseQuery
class PersonaPress_Keyword_Manager {
	private $table_name;

	public function __construct() {
		$this->table_name = personapress_get_table_name( 'keywords' );
	}

	public function get_all() {
		global $wpdb;

		return $wpdb->get_results( "SELECT * FROM {$this->table_name} ORDER BY created_at DESC, id DESC" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}

	public function get_by_statuses( $statuses, $limit = 20 ) {
		global $wpdb;

		$statuses = array_values( array_filter( array_map( 'sanitize_key', (array) $statuses ) ) );
		$limit    = max( 1, (int) $limit );

		if ( empty( $statuses ) ) {
			return array();
		}

		$placeholders = implode( ', ', array_fill( 0, count( $statuses ), '%s' ) );
		$sql          = $wpdb->prepare(
			"SELECT * FROM {$this->table_name} WHERE status IN ({$placeholders}) ORDER BY created_at ASC, id ASC LIMIT {$limit}",
			$statuses
		);

		return $wpdb->get_results( $sql );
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
				'keyword_text' => $data['keyword_text'],
				'category_id'  => $data['category_id'],
				'author_mode'  => $data['author_mode'],
				'author_id'    => $data['author_id'],
				'status'       => $data['status'],
				'brief_json'   => isset( $data['brief_json'] ) ? $data['brief_json'] : null,
				'duplicate_status' => isset( $data['duplicate_status'] ) ? $data['duplicate_status'] : 'unchecked',
				'duplicate_notes'  => isset( $data['duplicate_notes'] ) ? $data['duplicate_notes'] : '',
				'notes'        => $data['notes'],
				'created_at'   => $now,
				'updated_at'   => $now,
			),
			array( '%s', '%d', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
		);

		return $wpdb->insert_id;
	}

	public function delete( $id ) {
		global $wpdb;

		return $wpdb->delete( $this->table_name, array( 'id' => $id ), array( '%d' ) );
	}

	public function update_status( $id, $status ) {
		global $wpdb;

		return $wpdb->update(
			$this->table_name,
			array(
				'status'     => $status,
				'updated_at' => current_time( 'mysql' ),
			),
			array(
				'id' => $id,
			),
			array( '%s', '%s' ),
			array( '%d' )
		);
	}

	public function bulk_update_status( $ids, $status ) {
		global $wpdb;

		$ids = array_values( array_filter( array_map( 'absint', (array) $ids ) ) );

		if ( empty( $ids ) ) {
			return 0;
		}

		$id_list = implode( ', ', $ids );

		return $wpdb->query( // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$wpdb->prepare(
				"UPDATE {$this->table_name} SET status = %s, updated_at = %s WHERE id IN ({$id_list})",
				$status,
				current_time( 'mysql' )
			)
		);
	}

	public function update_brief( $id, $brief, $duplicate_status = 'unchecked', $duplicate_notes = '' ) {
		global $wpdb;

		return $wpdb->update(
			$this->table_name,
			array(
				'brief_json'        => wp_json_encode( $brief ),
				'duplicate_status'  => $duplicate_status,
				'duplicate_notes'   => $duplicate_notes,
				'updated_at'        => current_time( 'mysql' ),
			),
			array(
				'id' => $id,
			),
			array( '%s', '%s', '%s', '%s' ),
			array( '%d' )
		);
	}

	public function get_brief( $id ) {
		$keyword = $this->get( $id );

		if ( empty( $keyword ) || empty( $keyword->brief_json ) ) {
			return null;
		}

		$data = json_decode( $keyword->brief_json, true );

		return is_array( $data ) ? $data : null;
	}

	public function find_duplicates( $keyword_text, $exclude_id = 0 ) {
		global $wpdb;

		$normalized = personapress_normalize_keyword( $keyword_text );
		$duplicates = array(
			'keywords' => array(),
			'posts'    => array(),
			'status'   => 'clean',
			'notes'    => '',
		);

		$rows = $wpdb->get_results( "SELECT id, keyword_text, status FROM {$this->table_name}" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared

		foreach ( (array) $rows as $row ) {
			if ( $exclude_id > 0 && (int) $row->id === (int) $exclude_id ) {
				continue;
			}

			if ( personapress_normalize_keyword( $row->keyword_text ) === $normalized ) {
				$duplicates['keywords'][] = array(
					'id'      => (int) $row->id,
					'keyword' => $row->keyword_text,
					'status'  => $row->status,
				);
			}
		}

		$post_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => array( 'draft', 'pending', 'publish', 'future', 'private' ),
				'posts_per_page'      => 10,
				's'                   => $keyword_text,
				'ignore_sticky_posts' => true,
				'fields'              => 'ids',
			)
		);

		if ( ! empty( $post_query->posts ) ) {
			foreach ( $post_query->posts as $post_id ) {
				$duplicates['posts'][] = array(
					'id'    => (int) $post_id,
					'title' => get_the_title( $post_id ),
					'url'   => get_edit_post_link( $post_id, 'raw' ),
					'status'=> get_post_status( $post_id ),
				);
			}
		}

		if ( ! empty( $duplicates['keywords'] ) || ! empty( $duplicates['posts'] ) ) {
			$duplicates['status'] = 'warning';
		}

		$notes = array();

		if ( ! empty( $duplicates['keywords'] ) ) {
			$notes[] = 'Duplicate keyword found in queue.';
		}

		if ( ! empty( $duplicates['posts'] ) ) {
			$notes[] = 'Similar WordPress posts already exist.';
		}

		$duplicates['notes'] = implode( ' ', $notes );

		return $duplicates;
	}

	public function count_by_status( $status ) {
		global $wpdb;

		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$this->table_name} WHERE status = %s", $status ) );
	}

	public function get_status_counts() {
		global $wpdb;

		$rows   = $wpdb->get_results( "SELECT status, COUNT(*) AS total FROM {$this->table_name} GROUP BY status" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$counts = array();

		foreach ( (array) $rows as $row ) {
			$counts[ $row->status ] = (int) $row->total;
		}

		return $counts;
	}
}
// phpcs:enable
