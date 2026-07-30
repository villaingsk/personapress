<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PersonaPress_Plugin {
	private $admin;

	public function __construct() {
		$authors         = new PersonaPress_Author_Manager();
		$keywords        = new PersonaPress_Keyword_Manager();
		$rules           = new PersonaPress_Rules_Manager();
		$logs            = new PersonaPress_Logger();
		$generator       = new PersonaPress_Generator();
		$image_generator = new PersonaPress_Image_Generator();
		$post_manager    = new PersonaPress_Post_Manager();
		$api             = PersonaPress_Provider_Factory::make();
		$autopilot       = new PersonaPress_Autopilot_Manager( $api, $keywords, $logs, $authors );

		$this->admin = new PersonaPress_Admin(
			$authors,
			$keywords,
			$rules,
			$logs,
			$generator,
			$image_generator,
			$post_manager,
			$api,
			$autopilot
		);
	}

	public function run() {
		$this->maybe_upgrade_schema();
		$this->admin->hooks();
	}

	private function maybe_upgrade_schema() {
		$current = get_option( 'personapress_db_version', '' );

		if ( PERSONAPRESS_VERSION !== $current ) {
			PersonaPress_Activator::activate();
		}

		// Ensure the new columns exist in case dbDelta had issues.
		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, PluginCheck.Security.DirectDB
		global $wpdb;
		$table_name = $wpdb->prefix . 'personapress_authors';
		$row = $wpdb->get_row( "SELECT * FROM {$table_name} LIMIT 1", ARRAY_A );
		if ( $row ) {
			if ( ! array_key_exists( 'auto_research', $row ) ) {
				$wpdb->query( "ALTER TABLE {$table_name} ADD COLUMN auto_research tinyint(1) DEFAULT 0" );
			}
			if ( ! array_key_exists( 'niche_topics', $row ) ) {
				$wpdb->query( "ALTER TABLE {$table_name} ADD COLUMN niche_topics text DEFAULT NULL" );
			}
			if ( ! array_key_exists( 'keyword_style', $row ) ) {
				$wpdb->query( "ALTER TABLE {$table_name} ADD COLUMN keyword_style varchar(191) DEFAULT ''" );
			}
		} else {
			// If table is completely empty, check if columns exist by querying columns info
			$columns = $wpdb->get_col( "DESCRIBE {$table_name}" );
			if ( ! empty( $columns ) ) {
				if ( ! in_array( 'auto_research', $columns, true ) ) {
					$wpdb->query( "ALTER TABLE {$table_name} ADD COLUMN auto_research tinyint(1) DEFAULT 0" );
				}
				if ( ! in_array( 'niche_topics', $columns, true ) ) {
					$wpdb->query( "ALTER TABLE {$table_name} ADD COLUMN niche_topics text DEFAULT NULL" );
				}
				if ( ! in_array( 'keyword_style', $columns, true ) ) {
					$wpdb->query( "ALTER TABLE {$table_name} ADD COLUMN keyword_style varchar(191) DEFAULT ''" );
				}
			}
		}
		// phpcs:enable
	}
}
