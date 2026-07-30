<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function personapress_get_table_name( $suffix ) {
	global $wpdb;

	return $wpdb->prefix . 'personapress_' . $suffix;
}

function personapress_get_default_settings() {
	return array(
		// Provider selection: 'openai' or 'gemini'.
		'ai_provider'          => 'openai',

		// OpenAI credentials & models.
		'api_key'              => '',
		'text_model'           => 'gpt-5.4-nano',
		'image_model'          => 'gpt-image-1-mini',

		// Google Gemini (AI Studio) credentials & models.
		'gemini_api_key'       => '',
		'gemini_text_model'    => 'gemini-3.1-flash-lite',
		'gemini_image_model'   => 'gemini-3.1-flash-image',

		// Shared image dimensions.
		'default_image_width'  => 800,
		'default_image_height' => 600,

		// Post & queue defaults.
		'default_post_status'  => 'draft',
		'max_retries'          => 1,
		'batch_size'           => 3,
		'cron_enabled'         => 1,
	);
}

function personapress_get_default_rules() {
	return array(
		'language'              => 'Bahasa Indonesia',
		'min_words'             => 800,
		'max_words'             => 1200,
		'heading_structure'     => 'Gunakan H2 dan H3 seperlunya dengan struktur yang rapi.',
		'paragraph_style'       => 'Paragraf singkat 2-4 kalimat.',
		'cta_style'             => 'CTA halus dan relevan.',
		'faq_enabled'           => 1,
		'default_image_style'   => 'clean editorial illustration',
		'global_brand_rules'    => '',
		'forbidden_phrases'     => '',
	);
}

function personapress_get_settings() {
	return wp_parse_args( get_option( 'personapress_settings', array() ), personapress_get_default_settings() );
}

function personapress_get_writing_rules() {
	return wp_parse_args( get_option( 'personapress_writing_rules', array() ), personapress_get_default_rules() );
}

function personapress_redirect_admin( $page, $args = array() ) {
	$url = add_query_arg(
		array_merge(
			array(
				'page' => $page,
			),
			$args
		),
		admin_url( 'admin.php' )
	);

	wp_safe_redirect( $url );
	exit;
}

function personapress_normalize_keyword( $keyword ) {
	$keyword = strtolower( wp_strip_all_tags( (string) $keyword ) );
	$keyword = preg_replace( '/[^\p{L}\p{N}\s-]/u', ' ', $keyword );
	$keyword = preg_replace( '/\s+/', ' ', (string) $keyword );

	return trim( (string) $keyword );
}
