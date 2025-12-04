<?php
/**
 * Plugin Name: Advanced Pods AJAX Filter V12
 * Description: A highly specific, production-ready Real Estate Search Plugin.
 * Version: 12.0
 * Author: Jules
 * Text Domain: advanced-pods-ajax-filter
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'APAF_PATH', plugin_dir_path( __FILE__ ) );
define( 'APAF_URL', plugin_dir_url( __FILE__ ) );

// Include required files
require_once APAF_PATH . 'includes/ajax-handler.php';
require_once APAF_PATH . 'includes/shortcode.php';

// Enqueue Scripts and Styles
function apaf_enqueue_scripts() {
    // jQuery (WordPress included)
    wp_enqueue_script( 'jquery' );

    // Select2 CSS & JS
    wp_enqueue_style( 'select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css' );
    wp_enqueue_script( 'select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', array( 'jquery' ), '4.1.0', true );

    // jQuery UI Slider (WordPress included)
    wp_enqueue_script( 'jquery-ui-slider' );
    wp_enqueue_style( 'jquery-ui-slider-css', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css' );

    // Dashicons (for frontend)
    wp_enqueue_style( 'dashicons' );

    // Plugin CSS
    wp_enqueue_style( 'apaf-style', APAF_URL . 'assets/css/style.css', array(), '12.0' );

    // Plugin JS
    wp_enqueue_script( 'apaf-script', APAF_URL . 'assets/js/script.js', array( 'jquery', 'select2', 'jquery-ui-slider' ), '12.0', true );

    // Localize Script for AJAX
    wp_localize_script( 'apaf-script', 'apaf_obj', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'apaf_search_nonce' )
    ) );
}
add_action( 'wp_enqueue_scripts', 'apaf_enqueue_scripts' );
