<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'personapress_settings' );
delete_option( 'personapress_writing_rules' );
delete_option( 'personapress_last_used_author_id' );
