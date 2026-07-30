<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PersonaPress_Post_Manager {
	public function get_default_post_status() {
		$settings = personapress_get_settings();

		return $settings['default_post_status'];
	}

	public function create_draft( $package, $keyword, $category_id, $author ) {
		$postarr = array(
			'post_title'   => wp_strip_all_tags( $package['title'] ),
			'post_name'    => sanitize_title( $package['slug'] ),
			'post_excerpt' => wp_strip_all_tags( $package['excerpt'] ),
			'post_content' => wp_kses_post( $package['content_html'] ),
			'post_status'  => $this->get_default_post_status(),
			'post_type'    => 'post',
		);

		if ( ! empty( $category_id ) ) {
			$postarr['post_category'] = array( (int) $category_id );
		}

		if ( ! empty( $author ) && ! empty( $author->wp_user_id ) ) {
			$postarr['post_author'] = (int) $author->wp_user_id;
		}

		$post_id = wp_insert_post( $postarr, true );

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		update_post_meta( $post_id, '_personapress_keyword_id', (int) $keyword->id );
		update_post_meta( $post_id, '_personapress_primary_keyword', $keyword->keyword_text );
		update_post_meta( $post_id, '_personapress_meta_description', wp_strip_all_tags( $package['meta_description'] ) );
		update_post_meta( $post_id, '_personapress_image_prompt', $package['image_prompt'] );
		update_post_meta( $post_id, '_personapress_title_variations', array_values( (array) $package['title_variations'] ) );

		if ( ! empty( $author ) ) {
			update_post_meta( $post_id, '_personapress_author_persona_id', (int) $author->id );
			update_post_meta( $post_id, '_personapress_author_persona_name', $author->name );
		}

		return $post_id;
	}

	public function attach_generated_image( $post_id, $image_bytes, $filename_base ) {
		if ( empty( $image_bytes ) ) {
			return new WP_Error( 'personapress_empty_image', 'Generated image data is empty.' );
		}

		$filename = sanitize_file_name( $filename_base . '.png' );
		$upload   = wp_upload_bits( $filename, null, $image_bytes );

		if ( ! empty( $upload['error'] ) ) {
			return new WP_Error( 'personapress_upload_failed', $upload['error'] );
		}

		$filetype = wp_check_filetype( $upload['file'], null );

		$attachment_id = wp_insert_attachment(
			array(
				'post_mime_type' => $filetype['type'],
				'post_title'     => sanitize_text_field( $filename_base ),
				'post_status'    => 'inherit',
			),
			$upload['file'],
			$post_id
		);

		if ( is_wp_error( $attachment_id ) ) {
			return $attachment_id;
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';

		$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
		wp_update_attachment_metadata( $attachment_id, $metadata );
		set_post_thumbnail( $post_id, $attachment_id );

		return $attachment_id;
	}

	public function regenerate_post_section( $post_id, $section, $content ) {
		$post = get_post( $post_id );

		if ( ! $post || 'post' !== $post->post_type ) {
			return new WP_Error( 'personapress_invalid_post', 'Invalid target post.' );
		}

		switch ( $section ) {
			case 'title':
				return wp_update_post(
					array(
						'ID'         => $post_id,
						'post_title' => wp_strip_all_tags( $content ),
					),
					true
				);

			case 'excerpt':
				return wp_update_post(
					array(
						'ID'           => $post_id,
						'post_excerpt' => wp_strip_all_tags( $content ),
					),
					true
				);

			case 'meta_description':
				update_post_meta( $post_id, '_personapress_meta_description', wp_strip_all_tags( $content ) );
				return $post_id;

			case 'opening_section':
				$updated = preg_replace( '/<p>.*?<\/p>/s', wp_kses_post( $content ), $post->post_content, 1, $count );
				if ( 0 === $count ) {
					$updated = wp_kses_post( $content ) . "\n" . $post->post_content;
				}

				return wp_update_post(
					array(
						'ID'           => $post_id,
						'post_content' => $updated,
					),
					true
				);

			case 'closing_section':
				$updated = preg_replace( '/<p>.*?<\/p>(?![\s\S]*<p>.*?<\/p>)/s', wp_kses_post( $content ), $post->post_content, 1, $count );
				if ( 0 === $count ) {
					$updated = $post->post_content . "\n" . wp_kses_post( $content );
				}

				return wp_update_post(
					array(
						'ID'           => $post_id,
						'post_content' => $updated,
					),
					true
				);

			case 'faq_section':
				$pattern = '/<h2>\s*FAQ\s*<\/h2>[\s\S]*$/i';
				$updated = preg_replace( $pattern, wp_kses_post( $content ), $post->post_content, 1, $count );
				if ( 0 === $count ) {
					$updated = $post->post_content . "\n\n" . wp_kses_post( $content );
				}

				return wp_update_post(
					array(
						'ID'           => $post_id,
						'post_content' => $updated,
					),
					true
				);
		}

		return new WP_Error( 'personapress_invalid_section', 'Unsupported section type.' );
	}
}
