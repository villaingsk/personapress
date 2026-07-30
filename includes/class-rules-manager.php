<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PersonaPress_Rules_Manager {
	public function get_rules() {
		return personapress_get_writing_rules();
	}

	public function update_rules( $rules ) {
		update_option( 'personapress_writing_rules', $rules );
	}
}
