<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Factory that instantiates the correct AI provider based on the active plugin settings.
 * Add new providers here as the plugin grows.
 */
class PersonaPress_Provider_Factory {

	/**
	 * Returns an instance of the active AI provider.
	 *
	 * @return PersonaPress_AI_Provider
	 */
	public static function make() {
		$settings = personapress_get_settings();
		$provider = isset( $settings['ai_provider'] ) ? $settings['ai_provider'] : 'openai';

		if ( 'gemini' === $provider ) {
			return new PersonaPress_Gemini_API();
		}

		// Default: OpenAI.
		return new PersonaPress_OpenAI_API();
	}
}
