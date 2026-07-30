<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PersonaPress_Activator {
	public static function activate() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();
		$authors_table   = personapress_get_table_name( 'authors' );
		$keywords_table  = personapress_get_table_name( 'keywords' );
		$logs_table      = personapress_get_table_name( 'logs' );

		$sql = array();

		$sql[] = "CREATE TABLE {$authors_table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			name varchar(191) NOT NULL,
			wp_user_id bigint(20) unsigned DEFAULT NULL,
			bio text DEFAULT NULL,
			tone varchar(191) DEFAULT '',
			writing_style text DEFAULT NULL,
			opening_style text DEFAULT NULL,
			closing_style text DEFAULT NULL,
			vocabulary_preferences text DEFAULT NULL,
			forbidden_phrases text DEFAULT NULL,
			rotation_order int(11) DEFAULT 0,
			is_active tinyint(1) DEFAULT 1,
			niche_topics text DEFAULT NULL,
			keyword_style varchar(191) DEFAULT '',
			auto_research tinyint(1) DEFAULT 0,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id)
		) {$charset_collate};";

		$sql[] = "CREATE TABLE {$keywords_table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			keyword_text varchar(255) NOT NULL,
			category_id bigint(20) unsigned DEFAULT NULL,
			author_mode varchar(50) DEFAULT 'rotate_round_robin',
			author_id bigint(20) unsigned DEFAULT NULL,
			status varchar(50) DEFAULT 'pending',
			brief_json longtext DEFAULT NULL,
			duplicate_status varchar(50) DEFAULT 'unchecked',
			duplicate_notes text DEFAULT NULL,
			notes text DEFAULT NULL,
			created_at datetime NOT NULL,
			updated_at datetime NOT NULL,
			PRIMARY KEY  (id)
		) {$charset_collate};";

		$sql[] = "CREATE TABLE {$logs_table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			keyword_id bigint(20) unsigned DEFAULT NULL,
			author_id bigint(20) unsigned DEFAULT NULL,
			post_id bigint(20) unsigned DEFAULT NULL,
			log_type varchar(50) NOT NULL,
			message text DEFAULT NULL,
			context longtext DEFAULT NULL,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id)
		) {$charset_collate};";

		foreach ( $sql as $statement ) {
			dbDelta( $statement );
		}

		add_option( 'personapress_settings', personapress_get_default_settings() );
		add_option( 'personapress_writing_rules', personapress_get_default_rules() );
		update_option( 'personapress_db_version', PERSONAPRESS_VERSION );
	}
}
