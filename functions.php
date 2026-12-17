<?php
/**
 * File: functions.php
 * Purpose: Core loader for BizFlex theme. Loads all required files and CPTs.
 * Theme: BizFlex
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// --------------------------------------------------
// Theme Constants
// --------------------------------------------------
define( 'BIZFLEX_VERSION', '1.0.0' );
define( 'BIZFLEX_PATH', get_template_directory() );
define( 'BIZFLEX_URL', get_template_directory_uri() );
define( 'BIZFLEX_IMAGE', get_template_directory_uri() . '/assets/images/' );

// --------------------------------------------------
// Core function files
// --------------------------------------------------
$core_files = [
    'theme-setup.php',
    'enqueue.php',
    'menu.php',
    'wp-navwalker.php',
    'custom-functions.php',
    'template-functions.php',
    'security.php',
    'rest-endpoints.php',
    'wp-navwalker.php',
    'icons.php',
    'form-resources.php',
];

foreach ( $core_files as $file ) {
    $path = BIZFLEX_PATH . '/functions/' . $file;
    if ( file_exists( $path ) ) {
        require_once $path;
    } else {
        wp_die( sprintf( 'Required theme file missing: %s', esc_html( $file ) ) );
    }
}