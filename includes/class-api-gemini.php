<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Google Gemini API provider for PersonaPress.
 * Uses the Google AI Studio REST API (generativelanguage.googleapis.com).
 * Requires only a single API key from https://aistudio.google.com/ — no Google Cloud setup needed.
 */
class PersonaPress_Gemini_API implements PersonaPress_AI_Provider {

	private $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models';

	// -------------------------------------------------------------------------
	// Interface: has_api_key
	// -------------------------------------------------------------------------

	public function has_api_key() {
		$settings = personapress_get_settings();

		return ! empty( $settings['gemini_api_key'] );
	}

	// -------------------------------------------------------------------------
	// Interface: generate_article_package
	// -------------------------------------------------------------------------

	public function generate_article_package( $system_prompt, $user_prompt ) {
		$schema = array(
			'type'       => 'object',
			'properties' => array(
				'title'            => array( 'type' => 'string' ),
				'slug'             => array( 'type' => 'string' ),
				'excerpt'          => array( 'type' => 'string' ),
				'meta_description' => array( 'type' => 'string' ),
				'image_prompt'     => array( 'type' => 'string' ),
				'content_html'     => array( 'type' => 'string' ),
				'title_variations' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
			),
			'required' => array(
				'title',
				'slug',
				'excerpt',
				'meta_description',
				'image_prompt',
				'content_html',
				'title_variations',
			),
		);

		return $this->generate_json( $system_prompt, $user_prompt, 'personapress_article_package', $schema );
	}

	// -------------------------------------------------------------------------
	// Interface: generate_brief
	// -------------------------------------------------------------------------

	public function generate_brief( $system_prompt, $user_prompt ) {
		$schema = array(
			'type'       => 'object',
			'properties' => array(
				'primary_keyword'    => array( 'type' => 'string' ),
				'search_intent'      => array( 'type' => 'string' ),
				'target_audience'    => array( 'type' => 'string' ),
				'angle'              => array( 'type' => 'string' ),
				'outline'            => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
				'secondary_keywords' => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
				'faq_questions'      => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
				'title_variations'   => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
			),
			'required' => array(
				'primary_keyword',
				'search_intent',
				'target_audience',
				'angle',
				'outline',
				'secondary_keywords',
				'faq_questions',
				'title_variations',
			),
		);

		return $this->generate_json( $system_prompt, $user_prompt, 'personapress_content_brief', $schema );
	}

	// -------------------------------------------------------------------------
	// Interface: generate_json
	// -------------------------------------------------------------------------

	public function generate_json( $system_prompt, $user_prompt, $schema_name, $schema ) {
		$settings = personapress_get_settings();
		$model    = isset( $settings['gemini_text_model'] ) ? $settings['gemini_text_model'] : 'gemini-3.1-flash-lite';

		$body = array(
			'systemInstruction' => array(
				'parts' => array(
					array( 'text' => $system_prompt ),
				),
			),
			'contents'          => array(
				array(
					'role'  => 'user',
					'parts' => array(
						array( 'text' => $user_prompt ),
					),
				),
			),
			'generationConfig'  => array(
				'responseMimeType' => 'application/json',
				'responseSchema'   => $schema,
			),
		);

		$response = $this->request( $model . ':generateContent', $body );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$text = $this->extract_output_text( $response );

		if ( empty( $text ) ) {
			return new WP_Error( 'personapress_gemini_empty', 'Gemini returned an empty response.' );
		}

		$data = $this->decode_json_payload( $text );

		if ( is_wp_error( $data ) ) {
			return $data;
		}

		// Attach usage metadata if available.
		if ( ! empty( $response['usageMetadata'] ) && is_array( $response['usageMetadata'] ) ) {
			$meta                         = $response['usageMetadata'];
			$data['_personapress_usage'] = array(
				'prompt_tokens'     => isset( $meta['promptTokenCount'] ) ? (int) $meta['promptTokenCount'] : 0,
				'completion_tokens' => isset( $meta['candidatesTokenCount'] ) ? (int) $meta['candidatesTokenCount'] : 0,
				'total_tokens'      => isset( $meta['totalTokenCount'] ) ? (int) $meta['totalTokenCount'] : 0,
			);
		}

		return $data;
	}

	// -------------------------------------------------------------------------
	// Interface: generate_image
	// -------------------------------------------------------------------------

	public function generate_image( $prompt, $size ) {
		$settings = personapress_get_settings();
		$model    = isset( $settings['gemini_image_model'] ) ? $settings['gemini_image_model'] : 'gemini-3.1-flash-image';

		// Gemini image generation uses generateContent with a special generation config.
		$body = array(
			'contents'         => array(
				array(
					'role'  => 'user',
					'parts' => array(
						array( 'text' => $prompt ),
					),
				),
			),
			'generationConfig' => array(
				'responseModalities' => array( 'IMAGE', 'TEXT' ),
			),
		);

		$response = $this->request( $model . ':generateContent', $body );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		// Extract base64 image data from the response.
		if (
			! empty( $response['candidates'][0]['content']['parts'] ) &&
			is_array( $response['candidates'][0]['content']['parts'] )
		) {
			foreach ( $response['candidates'][0]['content']['parts'] as $part ) {
				if ( ! empty( $part['inlineData']['data'] ) ) {
					return base64_decode( $part['inlineData']['data'] ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
				}
			}
		}

		return new WP_Error( 'personapress_gemini_image_empty', 'Gemini image generation returned no image data.' );
	}

	// -------------------------------------------------------------------------
	// Private helpers
	// -------------------------------------------------------------------------

	/**
	 * Sends a POST request to the Gemini REST API.
	 *
	 * @param string $path  Model path + method, e.g. "gemini-2.5-flash:generateContent".
	 * @param array  $body  Request body.
	 * @return array|WP_Error Decoded JSON response array, or WP_Error on failure.
	 */
	private function request( $path, $body ) {
		$settings = personapress_get_settings();
		$api_key  = isset( $settings['gemini_api_key'] ) ? trim( $settings['gemini_api_key'] ) : '';

		if ( '' === $api_key ) {
			return new WP_Error( 'personapress_gemini_key_missing', 'Google AI Studio API key is not configured.' );
		}

		$url = $this->endpoint . '/' . $path . '?key=' . rawurlencode( $api_key );

		$response = wp_remote_post(
			$url,
			array(
				'timeout' => 120,
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode( $body ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$status = (int) wp_remote_retrieve_response_code( $response );
		$raw    = wp_remote_retrieve_body( $response );
		$data   = json_decode( $raw, true );

		if ( $status < 200 || $status >= 300 ) {
			$message = 'Gemini request failed.';

			if ( is_array( $data ) && ! empty( $data['error']['message'] ) ) {
				$message = $data['error']['message'];
			}

			return new WP_Error( 'personapress_gemini_request_failed', $message, array( 'status' => $status, 'body' => $raw ) );
		}

		if ( ! is_array( $data ) ) {
			return new WP_Error( 'personapress_gemini_invalid_json', 'Gemini response could not be decoded.' );
		}

		return $data;
	}

	/**
	 * Extracts the text content from a Gemini generateContent response.
	 *
	 * @param array $response Decoded response body.
	 * @return string
	 */
	private function extract_output_text( $response ) {
		if (
			! empty( $response['candidates'][0]['content']['parts'][0]['text'] ) &&
			is_string( $response['candidates'][0]['content']['parts'][0]['text'] )
		) {
			return $response['candidates'][0]['content']['parts'][0]['text'];
		}

		return '';
	}

	/**
	 * Decodes a JSON payload string, stripping markdown fences if present.
	 *
	 * @param string $text Raw text from the model.
	 * @return array|WP_Error
	 */
	private function decode_json_payload( $text ) {
		// Strip markdown code fences if the model wraps output in them.
		$text = preg_replace( '/^```(?:json)?\s*/i', '', trim( $text ) );
		$text = preg_replace( '/\s*```$/', '', $text );

		$data = json_decode( $text, true );

		if ( JSON_ERROR_NONE === json_last_error() && is_array( $data ) ) {
			return $data;
		}

		if ( preg_match( '/\{.*\}/s', $text, $matches ) ) {
			$data = json_decode( $matches[0], true );

			if ( JSON_ERROR_NONE === json_last_error() && is_array( $data ) ) {
				return $data;
			}
		}

		return new WP_Error( 'personapress_gemini_invalid_json_payload', 'Gemini did not return valid JSON.' );
	}
}
