<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PersonaPress_Image_Generator {
	public function get_default_dimensions() {
		$settings = personapress_get_settings();

		return array(
			'width'  => (int) $settings['default_image_width'],
			'height' => (int) $settings['default_image_height'],
		);
	}

	public function get_api_size() {
		$dimensions = $this->get_default_dimensions();
		$width      = (int) $dimensions['width'];
		$height     = (int) $dimensions['height'];

		if ( $width > $height ) {
			return '1536x1024';
		}

		if ( $height > $width ) {
			return '1024x1536';
		}

		return '1024x1024';
	}
}
