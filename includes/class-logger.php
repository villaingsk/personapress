<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.DirectDatabaseQuery
class PersonaPress_Logger {
	private $table_name;

	public function __construct() {
		$this->table_name = personapress_get_table_name( 'logs' );
	}

	public function log( $type, $message, $context = array(), $keyword_id = null, $author_id = null, $post_id = null ) {
		global $wpdb;

		$wpdb->insert(
			$this->table_name,
			array(
				'keyword_id' => $keyword_id,
				'author_id'  => $author_id,
				'post_id'    => $post_id,
				'log_type'   => $type,
				'message'    => $message,
				'context'    => ! empty( $context ) ? wp_json_encode( $context ) : null,
				'created_at' => current_time( 'mysql' ),
			),
			array( '%d', '%d', '%d', '%s', '%s', '%s', '%s' )
		);
	}

	public function get_recent( $limit = 20 ) {
		global $wpdb;

		$limit = (int) $limit;

		return $wpdb->get_results( "SELECT * FROM {$this->table_name} ORDER BY created_at DESC, id DESC LIMIT {$limit}" ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	}
}
// phpcs:enable
