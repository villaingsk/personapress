<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PersonaPress_Admin {
	private $authors;
	private $keywords;
	private $rules;
	private $logs;
	private $generator;
	private $image_generator;
	private $post_manager;
	private $api;
	private $autopilot;

	public function __construct(
		PersonaPress_Author_Manager $authors,
		PersonaPress_Keyword_Manager $keywords,
		PersonaPress_Rules_Manager $rules,
		PersonaPress_Logger $logs,
		PersonaPress_Generator $generator,
		PersonaPress_Image_Generator $image_generator,
		PersonaPress_Post_Manager $post_manager,
		PersonaPress_AI_Provider $api,
		PersonaPress_Autopilot_Manager $autopilot
	) {
		$this->authors         = $authors;
		$this->keywords        = $keywords;
		$this->rules           = $rules;
		$this->logs            = $logs;
		$this->generator       = $generator;
		$this->image_generator = $image_generator;
		$this->post_manager    = $post_manager;
		$this->api             = $api;
		$this->autopilot       = $autopilot;
	}

	public function hooks() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_filter( 'cron_schedules', array( $this, 'add_cron_schedule' ) );
		add_action( 'personapress_process_keyword_queue', array( $this, 'process_keyword_queue' ) );
		add_action( 'personapress_autopilot_hourly', array( $this->autopilot, 'run_routine' ) );
		add_action( 'init', array( $this, 'boot_cron' ) );
		add_action( 'admin_post_personapress_save_settings', array( $this, 'save_settings' ) );
		add_action( 'admin_post_personapress_autopilot_action', array( $this, 'autopilot_action' ) );
		add_action( 'admin_post_personapress_save_rules', array( $this, 'save_rules' ) );
		add_action( 'admin_post_personapress_save_author', array( $this, 'save_author' ) );
		add_action( 'admin_post_personapress_delete_author', array( $this, 'delete_author' ) );
		add_action( 'admin_post_personapress_save_keyword', array( $this, 'save_keyword' ) );
		add_action( 'admin_post_personapress_delete_keyword', array( $this, 'delete_keyword' ) );
		add_action( 'admin_post_personapress_import_keywords', array( $this, 'import_keywords' ) );
		add_action( 'admin_post_personapress_export_keywords', array( $this, 'export_keywords' ) );
		add_action( 'admin_post_personapress_queue_batch', array( $this, 'queue_batch' ) );
		add_action( 'admin_post_personapress_generate_brief', array( $this, 'generate_brief' ) );
		add_action( 'admin_post_personapress_generate_draft', array( $this, 'generate_draft' ) );
		add_action( 'admin_post_personapress_regenerate_section', array( $this, 'regenerate_section' ) );
	}

	public function boot_cron() {
		$this->sync_cron_schedule( personapress_get_settings() );
	}

	public function register_menu() {
		$capability = 'manage_options';
		$slug       = 'personapress-dashboard';

		add_menu_page( 'PersonaPress', 'PersonaPress', $capability, $slug, array( $this, 'render_dashboard' ), 'dashicons-edit-page', 58 );
		add_submenu_page( $slug, 'Dashboard', 'Dashboard', $capability, $slug, array( $this, 'render_dashboard' ) );
		add_submenu_page( $slug, 'Generate Draft', 'Generate Draft', $capability, 'personapress-generate', array( $this, 'render_generate' ) );
		add_submenu_page( $slug, 'Keywords', 'Keywords', $capability, 'personapress-keywords', array( $this, 'render_keywords' ) );
		add_submenu_page( $slug, 'Authors', 'Authors', $capability, 'personapress-authors', array( $this, 'render_authors' ) );
		add_submenu_page( $slug, 'Writing Rules', 'Writing Rules', $capability, 'personapress-rules', array( $this, 'render_rules' ) );
		add_submenu_page( $slug, 'Logs', 'Logs', $capability, 'personapress-logs', array( $this, 'render_logs' ) );
		add_submenu_page( $slug, 'Settings', 'Settings', $capability, 'personapress-settings', array( $this, 'render_settings' ) );
	}

	private function guard_request( $action ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Unauthorized request.', 'personapress' ) );
		}

		check_admin_referer( $action );
	}

	public function save_settings() {
		$this->guard_request( 'personapress_save_settings' );

		$allowed_providers    = array( 'openai', 'gemini' );
		$allowed_text_openai  = array( 'gpt-5.4-nano', 'gpt-4.1-mini', 'gpt-5.5' );
		$allowed_image_openai = array( 'gpt-image-1-mini', 'gpt-image-1', 'gpt-image-2' );
		$allowed_text_gemini  = array( 'gemini-3.1-flash-lite', 'gemini-3.5-flash', 'gemini-3.6-flash' );
		$allowed_image_gemini = array( 'gemini-3.1-flash-image', 'gemini-3-pro-image' );

		$raw_provider    = isset( $_POST['ai_provider'] ) ? sanitize_key( $_POST['ai_provider'] ) : 'openai';
		$raw_text_model  = isset( $_POST['text_model'] ) ? sanitize_text_field( wp_unslash( $_POST['text_model'] ) ) : 'gpt-5.4-nano';
		$raw_image_model = isset( $_POST['image_model'] ) ? sanitize_text_field( wp_unslash( $_POST['image_model'] ) ) : 'gpt-image-1-mini';
		$raw_g_text      = isset( $_POST['gemini_text_model'] ) ? sanitize_text_field( wp_unslash( $_POST['gemini_text_model'] ) ) : 'gemini-3.1-flash-lite';
		$raw_g_image     = isset( $_POST['gemini_image_model'] ) ? sanitize_text_field( wp_unslash( $_POST['gemini_image_model'] ) ) : 'gemini-3.1-flash-image';

		$settings = array(
			'ai_provider'          => in_array( $raw_provider, $allowed_providers, true ) ? $raw_provider : 'openai',

			// OpenAI.
			'api_key'              => isset( $_POST['api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['api_key'] ) ) : '',
			'text_model'           => in_array( $raw_text_model, $allowed_text_openai, true ) ? $raw_text_model : 'gpt-5.4-nano',
			'image_model'          => in_array( $raw_image_model, $allowed_image_openai, true ) ? $raw_image_model : 'gpt-image-1-mini',

			// Gemini.
			'gemini_api_key'       => isset( $_POST['gemini_api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['gemini_api_key'] ) ) : '',
			'gemini_text_model'    => in_array( $raw_g_text, $allowed_text_gemini, true ) ? $raw_g_text : 'gemini-3.1-flash-lite',
			'gemini_image_model'   => in_array( $raw_g_image, $allowed_image_gemini, true ) ? $raw_g_image : 'gemini-3.1-flash-image',

			// Shared.
			'default_image_width'  => isset( $_POST['default_image_width'] ) ? max( 1, absint( $_POST['default_image_width'] ) ) : 800,
			'default_image_height' => isset( $_POST['default_image_height'] ) ? max( 1, absint( $_POST['default_image_height'] ) ) : 600,
			'default_post_status'  => isset( $_POST['default_post_status'] ) ? sanitize_key( $_POST['default_post_status'] ) : 'draft',
			'max_retries'          => isset( $_POST['max_retries'] ) ? absint( $_POST['max_retries'] ) : 1,
			'batch_size'           => isset( $_POST['batch_size'] ) ? max( 1, absint( $_POST['batch_size'] ) ) : 3,
			'cron_enabled'         => ! empty( $_POST['cron_enabled'] ) ? 1 : 0,
			'autopilot_status'     => isset( $_POST['autopilot_status'] ) ? sanitize_key( $_POST['autopilot_status'] ) : 'stopped',
			'autopilot_daily_limit'=> isset( $_POST['autopilot_daily_limit'] ) ? max( 1, absint( $_POST['autopilot_daily_limit'] ) ) : 3,
			'autopilot_end_date'   => isset( $_POST['autopilot_end_date'] ) ? sanitize_text_field( $_POST['autopilot_end_date'] ) : '',
		);

		update_option( 'personapress_settings', $settings );
		$this->sync_cron_schedule( $settings );
		$this->logs->log( 'settings', 'Updated plugin settings.' );

		personapress_redirect_admin( 'personapress-settings', array( 'message' => 'saved' ) );
	}

	public function autopilot_action() {
		$this->guard_request( 'personapress_autopilot_action' );

		$action   = isset( $_POST['autopilot_cmd'] ) ? sanitize_key( $_POST['autopilot_cmd'] ) : '';
		$settings = personapress_get_settings();

		if ( in_array( $action, array( 'start', 'pause', 'stop' ), true ) ) {
			if ( 'start' === $action ) {
				$settings['autopilot_status'] = 'running';
			} elseif ( 'pause' === $action ) {
				$settings['autopilot_status'] = 'paused';
			} elseif ( 'stop' === $action ) {
				$settings['autopilot_status'] = 'stopped';
			}

			update_option( 'personapress_settings', $settings );
			$this->sync_cron_schedule( $settings );
			$this->logs->log( 'autopilot', 'Auto-Pilot status changed to: ' . $settings['autopilot_status'] );
		}

		personapress_redirect_admin( 'personapress-settings', array( 'message' => 'autopilot_' . $action ) );
	}

	public function save_rules() {
		$this->guard_request( 'personapress_save_rules' );

		$rules = array(
			'language'            => isset( $_POST['language'] ) ? sanitize_text_field( wp_unslash( $_POST['language'] ) ) : 'Bahasa Indonesia',
			'min_words'           => isset( $_POST['min_words'] ) ? absint( $_POST['min_words'] ) : 800,
			'max_words'           => isset( $_POST['max_words'] ) ? absint( $_POST['max_words'] ) : 1200,
			'heading_structure'   => isset( $_POST['heading_structure'] ) ? sanitize_textarea_field( wp_unslash( $_POST['heading_structure'] ) ) : '',
			'paragraph_style'     => isset( $_POST['paragraph_style'] ) ? sanitize_textarea_field( wp_unslash( $_POST['paragraph_style'] ) ) : '',
			'cta_style'           => isset( $_POST['cta_style'] ) ? sanitize_textarea_field( wp_unslash( $_POST['cta_style'] ) ) : '',
			'faq_enabled'         => ! empty( $_POST['faq_enabled'] ) ? 1 : 0,
			'default_image_style' => isset( $_POST['default_image_style'] ) ? sanitize_text_field( wp_unslash( $_POST['default_image_style'] ) ) : '',
			'global_brand_rules'  => isset( $_POST['global_brand_rules'] ) ? sanitize_textarea_field( wp_unslash( $_POST['global_brand_rules'] ) ) : '',
			'forbidden_phrases'   => isset( $_POST['forbidden_phrases'] ) ? sanitize_textarea_field( wp_unslash( $_POST['forbidden_phrases'] ) ) : '',
		);

		$this->rules->update_rules( $rules );
		$this->logs->log( 'rules', 'Updated writing rules.' );

		personapress_redirect_admin( 'personapress-rules', array( 'message' => 'saved' ) );
	}

	public function save_author() {
		$this->guard_request( 'personapress_save_author' );

		$id   = isset( $_POST['author_id'] ) ? absint( $_POST['author_id'] ) : 0;
		$data = array(
			'name'                   => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'wp_user_id'             => isset( $_POST['wp_user_id'] ) ? absint( $_POST['wp_user_id'] ) : 0,
			'bio'                    => isset( $_POST['bio'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bio'] ) ) : '',
			'tone'                   => isset( $_POST['tone'] ) ? sanitize_text_field( wp_unslash( $_POST['tone'] ) ) : '',
			'writing_style'          => isset( $_POST['writing_style'] ) ? sanitize_textarea_field( wp_unslash( $_POST['writing_style'] ) ) : '',
			'opening_style'          => isset( $_POST['opening_style'] ) ? sanitize_textarea_field( wp_unslash( $_POST['opening_style'] ) ) : '',
			'closing_style'          => isset( $_POST['closing_style'] ) ? sanitize_textarea_field( wp_unslash( $_POST['closing_style'] ) ) : '',
			'vocabulary_preferences' => isset( $_POST['vocabulary_preferences'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vocabulary_preferences'] ) ) : '',
			'forbidden_phrases'      => isset( $_POST['forbidden_phrases'] ) ? sanitize_textarea_field( wp_unslash( $_POST['forbidden_phrases'] ) ) : '',
			'rotation_order'         => isset( $_POST['rotation_order'] ) ? absint( $_POST['rotation_order'] ) : 0,
			'is_active'              => ! empty( $_POST['is_active'] ) ? 1 : 0,
			'niche_topics'           => isset( $_POST['niche_topics'] ) ? sanitize_textarea_field( wp_unslash( $_POST['niche_topics'] ) ) : '',
			'keyword_style'          => isset( $_POST['keyword_style'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword_style'] ) ) : '',
			'auto_research'          => ! empty( $_POST['auto_research'] ) ? 1 : 0,
		);

		if ( $id > 0 ) {
			$this->authors->update( $id, $data );
			$this->logs->log( 'author', 'Updated author persona.', array( 'author_id' => $id ), null, $id );
		} else {
			$id = $this->authors->create( $data );
			$this->logs->log( 'author', 'Created author persona.', array( 'author_id' => $id ), null, $id );
		}

		personapress_redirect_admin( 'personapress-authors', array( 'message' => 'saved' ) );
	}

	public function delete_author() {
		$this->guard_request( 'personapress_delete_author' );

		$id = isset( $_POST['author_id'] ) ? absint( $_POST['author_id'] ) : 0;

		if ( $id > 0 ) {
			$this->authors->delete( $id );
			$this->logs->log( 'author', 'Deleted author persona.', array( 'author_id' => $id ), null, $id );
		}

		personapress_redirect_admin( 'personapress-authors', array( 'message' => 'deleted' ) );
	}

	public function save_keyword() {
		$this->guard_request( 'personapress_save_keyword' );

		$data = array(
			'keyword_text' => isset( $_POST['keyword_text'] ) ? sanitize_text_field( wp_unslash( $_POST['keyword_text'] ) ) : '',
			'category_id'  => isset( $_POST['category_id'] ) ? absint( $_POST['category_id'] ) : 0,
			'author_mode'  => isset( $_POST['author_mode'] ) ? sanitize_key( $_POST['author_mode'] ) : 'rotate_round_robin',
			'author_id'    => isset( $_POST['author_id'] ) ? absint( $_POST['author_id'] ) : 0,
			'status'       => isset( $_POST['status'] ) ? sanitize_key( $_POST['status'] ) : 'pending',
			'notes'        => isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '',
		);

		$duplicates           = $this->keywords->find_duplicates( $data['keyword_text'] );
		$data['duplicate_status'] = $duplicates['status'];
		$data['duplicate_notes']  = $duplicates['notes'];
		$keyword_id           = $this->keywords->create( $data );
		$this->logs->log( 'keyword', 'Added keyword to queue.', array( 'keyword_id' => $keyword_id ), $keyword_id, $data['author_id'] );

		personapress_redirect_admin( 'personapress-keywords', array( 'message' => 'saved' ) );
	}

	public function delete_keyword() {
		$this->guard_request( 'personapress_delete_keyword' );

		$id = isset( $_POST['keyword_id'] ) ? absint( $_POST['keyword_id'] ) : 0;

		if ( $id > 0 ) {
			$this->keywords->delete( $id );
			$this->logs->log( 'keyword', 'Deleted keyword from queue.', array( 'keyword_id' => $id ), $id );
		}

		personapress_redirect_admin( 'personapress-keywords', array( 'message' => 'deleted' ) );
	}

	public function import_keywords() {
		$this->guard_request( 'personapress_import_keywords' );

		$bulk_text   = isset( $_POST['bulk_keywords'] ) ? wp_unslash( $_POST['bulk_keywords'] ) : '';
		$category_id = isset( $_POST['category_id'] ) ? absint( $_POST['category_id'] ) : 0;
		$author_mode = isset( $_POST['author_mode'] ) ? sanitize_key( $_POST['author_mode'] ) : 'rotate_round_robin';
		$author_id   = isset( $_POST['author_id'] ) ? absint( $_POST['author_id'] ) : 0;

		$lines     = preg_split( '/\r\n|\r|\n/', (string) $bulk_text );
		$imported  = 0;

		foreach ( (array) $lines as $line ) {
			$keyword_text = sanitize_text_field( trim( $line ) );

			if ( '' === $keyword_text ) {
				continue;
			}

			$duplicates = $this->keywords->find_duplicates( $keyword_text );

			$this->keywords->create(
				array(
					'keyword_text'      => $keyword_text,
					'category_id'       => $category_id,
					'author_mode'       => $author_mode,
					'author_id'         => $author_id,
					'status'            => 'pending',
					'duplicate_status'  => $duplicates['status'],
					'duplicate_notes'   => $duplicates['notes'],
					'notes'             => '',
				)
			);

			$imported++;
		}

		$this->logs->log( 'keyword_import', 'Imported keywords in bulk.', array( 'imported' => $imported ) );
		personapress_redirect_admin( 'personapress-keywords', array( 'message' => 'imported', 'count' => $imported ) );
	}

	public function export_keywords() {
		$this->guard_request( 'personapress_export_keywords' );

		$keywords = $this->keywords->get_all();

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=personapress-keywords-' . gmdate( 'Ymd-His' ) . '.csv' );

		$output = fopen( 'php://output', 'w' );
		fputcsv( $output, array( 'id', 'keyword_text', 'category_id', 'author_mode', 'author_id', 'status', 'duplicate_status', 'duplicate_notes', 'created_at' ) );

		foreach ( $keywords as $keyword ) {
			fputcsv(
				$output,
				array(
					$keyword->id,
					$keyword->keyword_text,
					$keyword->category_id,
					$keyword->author_mode,
					$keyword->author_id,
					$keyword->status,
					$keyword->duplicate_status,
					$keyword->duplicate_notes,
					$keyword->created_at,
				)
			);
		}

		fclose( $output );
		exit;
	}

	public function queue_batch() {
		$this->guard_request( 'personapress_queue_batch' );

		$raw_ids = isset( $_POST['keyword_ids'] ) ? (array) wp_unslash( $_POST['keyword_ids'] ) : array();
		$ids     = array_values( array_filter( array_map( 'absint', $raw_ids ) ) );
		$queued  = 0;

		if ( empty( $ids ) ) {
			$limit  = personapress_get_settings()['batch_size'];
			$queued_keywords = $this->keywords->get_by_statuses( array( 'pending', 'failed' ), $limit );
			$ids = array_map(
				static function ( $keyword ) {
					return (int) $keyword->id;
				},
				$queued_keywords
			);
		}

		if ( ! empty( $ids ) ) {
			$queued = $this->keywords->bulk_update_status( $ids, 'queued' );
			$this->schedule_queue_processing( time() + 30 );
			$this->logs->log( 'queue_batch', 'Queued keywords for batch generation.', array( 'keyword_ids' => $ids ) );
		}

		personapress_redirect_admin( 'personapress-generate', array( 'message' => 'queued', 'count' => $queued ) );
	}

	public function generate_brief() {
		$this->guard_request( 'personapress_generate_brief' );

		$keyword_id       = isset( $_POST['keyword_id'] ) ? absint( $_POST['keyword_id'] ) : 0;
		$category_id      = isset( $_POST['category_id'] ) ? absint( $_POST['category_id'] ) : 0;
		$author_mode      = isset( $_POST['author_mode'] ) ? sanitize_key( $_POST['author_mode'] ) : 'rotate_round_robin';
		$manual_author_id = isset( $_POST['author_id'] ) ? absint( $_POST['author_id'] ) : 0;

		$keyword = $this->keywords->get( $keyword_id );

		if ( ! $keyword ) {
			personapress_redirect_admin( 'personapress-generate', array( 'message' => 'error_keyword' ) );
		}

		$category   = $category_id ? get_category( $category_id ) : ( $keyword->category_id ? get_category( (int) $keyword->category_id ) : null );
		$rules      = $this->rules->get_rules();
		$author     = $this->resolve_author( $author_mode, $manual_author_id );
		$duplicates = $this->keywords->find_duplicates( $keyword->keyword_text, $keyword_id );
		$brief      = $this->generator->generate_brief( $keyword, $category, $author, $rules, $this->api );

		if ( is_wp_error( $brief ) ) {
			$this->logs->log( 'brief_failed', $brief->get_error_message(), array( 'keyword_id' => $keyword_id ), $keyword_id, $author ? $author->id : null );
			personapress_redirect_admin( 'personapress-generate', array( 'message' => 'error_generation', 'keyword_id' => $keyword_id ) );
		}

		$this->keywords->update_brief( $keyword_id, $brief, $duplicates['status'], $duplicates['notes'] );
		$this->logs->log( 'brief_success', 'Generated content brief successfully.', array( 'keyword_id' => $keyword_id ), $keyword_id, $author ? $author->id : null );

		personapress_redirect_admin(
			'personapress-generate',
			array(
				'message'    => 'brief_generated',
				'keyword_id' => $keyword_id,
			)
		);
	}

	public function generate_draft() {
		$this->guard_request( 'personapress_generate_draft' );

		$keyword_id      = isset( $_POST['keyword_id'] ) ? absint( $_POST['keyword_id'] ) : 0;
		$category_id     = isset( $_POST['category_id'] ) ? absint( $_POST['category_id'] ) : 0;
		$author_mode     = isset( $_POST['author_mode'] ) ? sanitize_key( $_POST['author_mode'] ) : 'rotate_round_robin';
		$manual_author_id = isset( $_POST['author_id'] ) ? absint( $_POST['author_id'] ) : 0;
		$generate_image  = ! empty( $_POST['generate_image'] );
		$result          = $this->run_generation_job( $keyword_id, $category_id, $author_mode, $manual_author_id, $generate_image );

		if ( is_wp_error( $result ) ) {
			personapress_redirect_admin( 'personapress-generate', array( 'message' => 'error_generation' ) );
		}

		personapress_redirect_admin(
			'personapress-generate',
			array(
				'message' => 'generated',
				'post_id' => (int) $result['post_id'],
			)
		);
	}

	public function regenerate_section() {
		$this->guard_request( 'personapress_regenerate_section' );

		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		$section = isset( $_POST['section'] ) ? sanitize_key( $_POST['section'] ) : '';
		$post    = get_post( $post_id );

		if ( ! $post ) {
			personapress_redirect_admin( 'personapress-generate', array( 'message' => 'error_post' ) );
		}

		$rules   = $this->rules->get_rules();
		$result  = $this->generator->regenerate_section( $post, $section, $rules, $this->api );

		if ( is_wp_error( $result ) || empty( $result['content'] ) ) {
			$error = is_wp_error( $result ) ? $result->get_error_message() : 'Section regeneration returned empty content.';
			$this->logs->log( 'regenerate_failed', $error, array( 'post_id' => $post_id, 'section' => $section ), null, null, $post_id );
			personapress_redirect_admin( 'personapress-generate', array( 'message' => 'error_generation' ) );
		}

		$updated = $this->post_manager->regenerate_post_section( $post_id, $section, $result['content'] );

		if ( is_wp_error( $updated ) ) {
			$this->logs->log( 'regenerate_failed', $updated->get_error_message(), array( 'post_id' => $post_id, 'section' => $section ), null, null, $post_id );
			personapress_redirect_admin( 'personapress-generate', array( 'message' => 'error_generation' ) );
		}

		$this->logs->log( 'regenerate_success', 'Regenerated post section successfully.', array( 'post_id' => $post_id, 'section' => $section ), null, null, $post_id );
		personapress_redirect_admin( 'personapress-generate', array( 'message' => 'regenerated', 'post_id' => $post_id ) );
	}

	private function resolve_author( $author_mode, $manual_author_id ) {
		if ( 'manual' === $author_mode && $manual_author_id > 0 ) {
			return $this->authors->get( $manual_author_id );
		}

		if ( 'rotate_random' === $author_mode ) {
			return $this->authors->get_random_active_author();
		}

		return $this->authors->get_next_rotation_author();
	}

	private function render_notice() {
		if ( empty( $_GET['message'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$message = sanitize_key( wp_unslash( $_GET['message'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$text    = 'Changes saved.';

		if ( 'deleted' === $message ) {
			$text = 'Item deleted.';
		} elseif ( 'brief_generated' === $message ) {
			$text = 'Content brief generated successfully.';
		} elseif ( 'queued' === $message ) {
			$count = isset( $_GET['count'] ) ? absint( $_GET['count'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$text  = $count > 0 ? 'Batch queued successfully. Items queued: ' . $count : 'Batch queued successfully.';
		} elseif ( 'imported' === $message ) {
			$count = isset( $_GET['count'] ) ? absint( $_GET['count'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$text  = $count > 0 ? 'Imported keywords: ' . $count : 'Keywords imported successfully.';
		} elseif ( 'generated' === $message ) {
			$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$text    = $post_id > 0 ? 'Draft generated successfully. Post ID: ' . $post_id : 'Draft generated successfully.';
		} elseif ( 'regenerated' === $message ) {
			$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$text    = $post_id > 0 ? 'Post section regenerated successfully. Post ID: ' . $post_id : 'Post section regenerated successfully.';
		} elseif ( 'error_generation' === $message ) {
			echo '<div class="notice notice-error is-dismissible"><p>Draft generation failed. Check Settings, API key, and Logs for details.</p></div>';
			return;
		} elseif ( 'error_keyword' === $message ) {
			echo '<div class="notice notice-error is-dismissible"><p>Selected keyword was not found.</p></div>';
			return;
		} elseif ( 'error_post' === $message ) {
			echo '<div class="notice notice-error is-dismissible"><p>Selected post was not found.</p></div>';
			return;
		} elseif ( strpos( $message, 'autopilot_' ) === 0 ) {
			$text = 'Auto-Pilot ' . str_replace( 'autopilot_', '', $message ) . ' successfully.';
		}

		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
	}

	public function render_dashboard() {
		$authors         = $this->authors->get_all();
		$active_authors  = $this->authors->get_active();
		$pending_keywords = $this->keywords->count_by_status( 'pending' );
		$queued_keywords = $this->keywords->count_by_status( 'queued' );
		$recent_logs     = $this->logs->get_recent( 5 );
		$status_counts   = $this->keywords->get_status_counts();

		$this->render_notice();
		include PERSONAPRESS_PATH . 'admin/partials/dashboard.php';
	}

	public function render_generate() {
		$keywords      = $this->keywords->get_all();
		$authors       = $this->authors->get_active();
		$rules         = $this->rules->get_rules();
		$dimensions    = $this->image_generator->get_default_dimensions();
		$image_api_size = $this->image_generator->get_api_size();
		$post_status   = $this->post_manager->get_default_post_status();
		$categories    = get_categories( array( 'hide_empty' => false ) );
		$preview       = null;
		$has_api_key   = $this->api->has_api_key();
		$selected_keyword_id = isset( $_GET['keyword_id'] ) ? absint( $_GET['keyword_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$selected_keyword = $selected_keyword_id ? $this->keywords->get( $selected_keyword_id ) : null;
		$selected_brief = $selected_keyword ? $this->keywords->get_brief( $selected_keyword_id ) : null;
		$duplicate_report = $selected_keyword ? $this->keywords->find_duplicates( $selected_keyword->keyword_text, $selected_keyword_id ) : null;
		$draft_posts = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => array( 'draft', 'pending', 'private' ),
				'posts_per_page' => 30,
			)
		);
		$settings = personapress_get_settings();

		if ( ! empty( $keywords ) ) {
			$keyword = $keywords[0];
			$author  = ! empty( $authors ) ? $authors[0] : null;
			$cat     = $keyword->category_id ? get_category( (int) $keyword->category_id ) : null;
			$preview = $this->generator->build_generation_preview( $keyword->keyword_text, $cat, $author, $rules );
		}

		$this->render_notice();
		include PERSONAPRESS_PATH . 'admin/partials/generate.php';
	}

	public function render_keywords() {
		$keywords   = $this->keywords->get_all();
		$authors    = $this->authors->get_active();
		$categories = get_categories( array( 'hide_empty' => false ) );

		$this->render_notice();
		include PERSONAPRESS_PATH . 'admin/partials/keywords.php';
	}

	public function render_authors() {
		$authors   = $this->authors->get_all();
		$wp_users  = get_users( array( 'fields' => array( 'ID', 'display_name' ) ) );
		$edit_id   = isset( $_GET['edit_id'] ) ? absint( $_GET['edit_id'] ) : 0;
		$editing_author = null;

		if ( $edit_id > 0 ) {
			$editing_author = $this->authors->get( $edit_id );
		}

		$this->render_notice();
		include PERSONAPRESS_PATH . 'admin/partials/authors.php';
	}

	public function render_rules() {
		$rules = $this->rules->get_rules();

		$this->render_notice();
		include PERSONAPRESS_PATH . 'admin/partials/rules.php';
	}

	public function render_logs() {
		$logs = $this->logs->get_recent( 50 );

		$this->render_notice();
		include PERSONAPRESS_PATH . 'admin/partials/logs.php';
	}

	public function render_settings() {
		$settings = personapress_get_settings();

		$this->render_notice();
		include PERSONAPRESS_PATH . 'admin/partials/settings.php';
	}

	public function add_cron_schedule( $schedules ) {
		$schedules['personapress_five_minutes'] = array(
			'interval' => 300,
			'display'  => 'Every Five Minutes',
		);
		$schedules['personapress_hourly'] = array(
			'interval' => 3600,
			'display'  => 'Hourly',
		);

		return $schedules;
	}

	public function process_keyword_queue() {
		$settings = personapress_get_settings();
		$batch_size = max( 1, (int) $settings['batch_size'] );
		$items = $this->keywords->get_by_statuses( array( 'queued' ), $batch_size );

		foreach ( $items as $item ) {
			$this->keywords->update_status( (int) $item->id, 'processing' );
			$result = $this->run_generation_job( (int) $item->id, 0, $item->author_mode, (int) $item->author_id, true );

			if ( is_wp_error( $result ) ) {
				continue;
			}
		}

		$remaining = $this->keywords->count_by_status( 'queued' );

		if ( $remaining > 0 ) {
			$this->schedule_queue_processing( time() + 60 );
		}
	}

	private function sync_cron_schedule( $settings ) {
		$is_scheduled = wp_next_scheduled( 'personapress_process_keyword_queue' );

		if ( ! empty( $settings['cron_enabled'] ) ) {
			if ( ! $is_scheduled ) {
				wp_schedule_event( time() + 300, 'personapress_five_minutes', 'personapress_process_keyword_queue' );
			}
		} elseif ( $is_scheduled ) {
			wp_clear_scheduled_hook( 'personapress_process_keyword_queue' );
		}

		$is_autopilot_scheduled = wp_next_scheduled( 'personapress_autopilot_hourly' );
		$is_autopilot_running   = ( ! empty( $settings['autopilot_status'] ) && 'running' === $settings['autopilot_status'] );

		if ( $is_autopilot_running ) {
			if ( ! $is_autopilot_scheduled ) {
				wp_schedule_event( time() + 10, 'personapress_hourly', 'personapress_autopilot_hourly' );
			}
		} elseif ( $is_autopilot_scheduled ) {
			wp_clear_scheduled_hook( 'personapress_autopilot_hourly' );
		}
	}

	private function schedule_queue_processing( $timestamp ) {
		if ( ! wp_next_scheduled( 'personapress_process_keyword_queue' ) ) {
			wp_schedule_single_event( $timestamp, 'personapress_process_keyword_queue' );
		}
	}

	private function run_generation_job( $keyword_id, $category_id = 0, $author_mode = 'rotate_round_robin', $manual_author_id = 0, $generate_image = false ) {
		$keyword = $this->keywords->get( $keyword_id );

		if ( ! $keyword ) {
			return new WP_Error( 'personapress_missing_keyword', 'Selected keyword was not found.' );
		}

		$category   = $category_id ? get_category( $category_id ) : ( $keyword->category_id ? get_category( (int) $keyword->category_id ) : null );
		$rules      = $this->rules->get_rules();
		$author     = $this->resolve_author( $author_mode, $manual_author_id );
		$duplicates = $this->keywords->find_duplicates( $keyword->keyword_text, $keyword_id );

		if ( 'warning' === $duplicates['status'] ) {
			$this->keywords->update_brief( $keyword_id, $this->keywords->get_brief( $keyword_id ), $duplicates['status'], $duplicates['notes'] );
		}

		$brief   = $this->keywords->get_brief( $keyword_id );
		$package = $this->generator->generate_article_package( $keyword, $category, $author, $rules, $this->api, $brief );

		if ( is_wp_error( $package ) ) {
			$this->keywords->update_status( $keyword_id, 'failed' );
			$this->logs->log( 'generation_failed', $package->get_error_message(), array( 'keyword_id' => $keyword_id ), $keyword_id, $author ? $author->id : null );
			return $package;
		}

		$post_id = $this->post_manager->create_draft( $package, $keyword, $category_id ? $category_id : $keyword->category_id, $author );

		if ( is_wp_error( $post_id ) ) {
			$this->keywords->update_status( $keyword_id, 'failed' );
			$this->logs->log( 'post_failed', $post_id->get_error_message(), array( 'keyword_id' => $keyword_id ), $keyword_id, $author ? $author->id : null );
			return $post_id;
		}

		if ( $generate_image && ! empty( $package['image_prompt'] ) ) {
			$image_bytes = $this->api->generate_image( $package['image_prompt'], $this->image_generator->get_api_size() );

			if ( ! is_wp_error( $image_bytes ) ) {
				$attachment = $this->post_manager->attach_generated_image( $post_id, $image_bytes, sanitize_title( $package['slug'] ) . '-featured' );

				if ( is_wp_error( $attachment ) ) {
					$this->logs->log( 'image_failed', $attachment->get_error_message(), array( 'post_id' => $post_id ), $keyword_id, $author ? $author->id : null, $post_id );
				}
			} else {
				$this->logs->log( 'image_failed', $image_bytes->get_error_message(), array( 'post_id' => $post_id ), $keyword_id, $author ? $author->id : null, $post_id );
			}
		}

		$this->keywords->update_status( $keyword_id, 'generated' );
		$this->logs->log(
			'generation_success',
			'Generated article draft successfully.',
			array(
				'title' => $package['title'],
				'usage' => isset( $package['_personapress_usage'] ) ? $package['_personapress_usage'] : array(),
			),
			$keyword_id,
			$author ? $author->id : null,
			$post_id
		);

		return array(
			'post_id' => (int) $post_id,
			'package' => $package,
		);
	}
}
