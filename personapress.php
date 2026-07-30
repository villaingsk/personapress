<?php
/**
 * Plugin Name: PersonaPress
 * Plugin URI: https://krefstudio.com/personapress
 * Description: AI draft writing workflow for WordPress with author personas, writing rules, keyword queue, and image generation settings.
 * Version: 0.3.0
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * Author: Kref Studio
 * Text Domain: personapress
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PERSONAPRESS_VERSION', '0.3.0' );
define( 'PERSONAPRESS_FILE', __FILE__ );
define( 'PERSONAPRESS_PATH', plugin_dir_path( __FILE__ ) );
define( 'PERSONAPRESS_URL', plugin_dir_url( __FILE__ ) );

require_once PERSONAPRESS_PATH . 'includes/helpers.php';
require_once PERSONAPRESS_PATH . 'includes/class-activator.php';
require_once PERSONAPRESS_PATH . 'includes/class-deactivator.php';
require_once PERSONAPRESS_PATH . 'includes/interface-ai-provider.php';
require_once PERSONAPRESS_PATH . 'includes/class-api-openai.php';
require_once PERSONAPRESS_PATH . 'includes/class-api-gemini.php';
require_once PERSONAPRESS_PATH . 'includes/class-provider-factory.php';
require_once PERSONAPRESS_PATH . 'includes/class-author-manager.php';
require_once PERSONAPRESS_PATH . 'includes/class-keyword-manager.php';
require_once PERSONAPRESS_PATH . 'includes/class-rules-manager.php';
require_once PERSONAPRESS_PATH . 'includes/class-generator.php';
require_once PERSONAPRESS_PATH . 'includes/class-image-generator.php';
require_once PERSONAPRESS_PATH . 'includes/class-post-manager.php';
require_once PERSONAPRESS_PATH . 'includes/class-logger.php';
require_once PERSONAPRESS_PATH . 'includes/class-admin.php';
require_once PERSONAPRESS_PATH . 'includes/class-autopilot-manager.php';
require_once PERSONAPRESS_PATH . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( 'PersonaPress_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'PersonaPress_Deactivator', 'deactivate' ) );

function personapress() {
	static $plugin = null;

	if ( null === $plugin ) {
		$plugin = new PersonaPress_Plugin();
	}

	return $plugin;
}

personapress()->run();
