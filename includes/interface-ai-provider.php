<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contract that all AI provider classes must implement.
 * This allows PersonaPress to support multiple AI backends (OpenAI, Gemini, etc.)
 * without changing the generator or admin logic.
 */
interface PersonaPress_AI_Provider {

	/**
	 * Returns true if an API key has been configured for this provider.
	 *
	 * @return bool
	 */
	public function has_api_key();

	/**
	 * Generates a full article package (title, content, excerpt, meta, image_prompt, etc.)
	 *
	 * @param string $system_prompt
	 * @param string $user_prompt
	 * @return array|WP_Error
	 */
	public function generate_article_package( $system_prompt, $user_prompt );

	/**
	 * Generates a content brief (outline, keywords, FAQ questions, etc.)
	 *
	 * @param string $system_prompt
	 * @param string $user_prompt
	 * @return array|WP_Error
	 */
	public function generate_brief( $system_prompt, $user_prompt );

	/**
	 * Generates a JSON-structured response from the AI using a given schema.
	 *
	 * @param string $system_prompt
	 * @param string $user_prompt
	 * @param string $schema_name  Logical name for the schema (used for logging/debugging).
	 * @param array  $schema       JSON Schema definition.
	 * @return array|WP_Error
	 */
	public function generate_json( $system_prompt, $user_prompt, $schema_name, $schema );

	/**
	 * Generates an image and returns the raw image bytes.
	 *
	 * @param string $prompt  Text prompt describing the image.
	 * @param string $size    Size hint (e.g. '1024x1024', '1536x1024').
	 * @return string|WP_Error Raw image bytes on success, WP_Error on failure.
	 */
	public function generate_image( $prompt, $size );
}
