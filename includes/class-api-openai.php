<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PersonaPress_OpenAI_API implements PersonaPress_AI_Provider {
	private $endpoint = 'https://api.openai.com/v1';

	public function has_api_key() {
		$settings = personapress_get_settings();

		return ! empty( $settings['api_key'] );
	}

	public function get_text_model() {
		$settings = personapress_get_settings();

		return $settings['text_model'];
	}

	public function get_image_model() {
		$settings = personapress_get_settings();

		return $settings['image_model'];
	}

	public function generate_article_package( $system_prompt, $user_prompt ) {
		$schema = array(
			'type'                 => 'object',
			'additionalProperties' => false,
			'properties'           => array(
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
			'required'             => array(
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

	public function generate_brief( $system_prompt, $user_prompt ) {
		$schema = array(
			'type'                 => 'object',
			'additionalProperties' => false,
			'properties'           => array(
				'primary_keyword'   => array( 'type' => 'string' ),
				'search_intent'     => array( 'type' => 'string' ),
				'target_audience'   => array( 'type' => 'string' ),
				'angle'             => array( 'type' => 'string' ),
				'outline'           => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
				'secondary_keywords'=> array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
				'faq_questions'     => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
				'title_variations'  => array(
					'type'  => 'array',
					'items' => array( 'type' => 'string' ),
				),
			),
			'required'             => array(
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

	public function generate_json( $system_prompt, $user_prompt, $schema_name, $schema ) {
		$body = array(
			'model'    => $this->get_text_model(),
			'messages' => array(
				array(
					'role'    => 'system',
					'content' => $system_prompt,
				),
				array(
					'role'    => 'user',
					'content' => $user_prompt,
				),
			),
			'response_format' => array(
				'type'        => 'json_schema',
				'json_schema' => array(
					'name'   => $schema_name,
					'schema' => $schema,
					'strict' => true,
				),
			),
		);

		$response = $this->request( '/chat/completions', $body );

		if ( is_wp_error( $response ) ) {
			$fallback_prompt = $system_prompt . "\n\nReturn valid JSON only. Do not use markdown fences.\n\n" . $user_prompt;
			$fallback_body   = array(
				'model'    => $this->get_text_model(),
				'messages' => array(
					array(
						'role'    => 'user',
						'content' => $fallback_prompt,
					),
				),
			);
			$response        = $this->request( '/chat/completions', $fallback_body );

			if ( is_wp_error( $response ) ) {
				return $response;
			}
		}

		$text = $this->extract_output_text( $response );

		if ( empty( $text ) ) {
			return new WP_Error( 'personapress_openai_empty', 'OpenAI returned an empty response.' );
		}

		$data = $this->decode_json_payload( $text );

		if ( is_wp_error( $data ) ) {
			return $data;
		}

		if ( ! empty( $response['usage'] ) && is_array( $response['usage'] ) ) {
			$data['_personapress_usage'] = $response['usage'];
		}

		return $data;
	}

	public function generate_image( $prompt, $size ) {
		$body = array(
			'model'  => $this->get_image_model(),
			'prompt' => $prompt,
			'size'   => $size,
		);

		$response = $this->request( '/images/generations', $body );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		if ( empty( $response['data'][0]['b64_json'] ) ) {
			return new WP_Error( 'personapress_image_empty', 'OpenAI image generation returned no image data.' );
		}

		return base64_decode( $response['data'][0]['b64_json'] );
	}

	private function request( $path, $body ) {
		$settings = personapress_get_settings();
		$api_key  = isset( $settings['api_key'] ) ? trim( $settings['api_key'] ) : '';

		if ( '' === $api_key ) {
			return new WP_Error( 'personapress_api_key_missing', 'OpenAI API key is not configured.' );
		}

		$response = wp_remote_post(
			$this->endpoint . $path,
			array(
				'timeout' => 120,
				'headers' => array(
					'Authorization' => 'Bearer ' . $api_key,
					'Content-Type'  => 'application/json',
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
			$message = 'OpenAI request failed.';

			if ( is_array( $data ) && ! empty( $data['error']['message'] ) ) {
				$message = $data['error']['message'];
			}

			return new WP_Error( 'personapress_openai_request_failed', $message, array( 'status' => $status, 'body' => $raw ) );
		}

		if ( ! is_array( $data ) ) {
			return new WP_Error( 'personapress_openai_invalid_json', 'OpenAI response could not be decoded.' );
		}

		return $data;
	}

	private function extract_output_text( $response ) {
		if ( ! empty( $response['choices'][0]['message']['content'] ) && is_string( $response['choices'][0]['message']['content'] ) ) {
			return $response['choices'][0]['message']['content'];
		}

		return '';
	}

	private function decode_json_payload( $text ) {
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

		return new WP_Error( 'personapress_invalid_model_json', 'OpenAI did not return valid JSON.' );
	}
}
