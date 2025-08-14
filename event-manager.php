<?php
/*
Plugin Name: Event Manager
Plugin URI: https://github.com/nplaneta/event-manager-wp-plugin
Description: A custom plugin to manage and display events.
Version: 1.0
Author: Nenad Veljkovic
Author URI: https://www.nplaneta.com/
License: GPL2
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// Define plugin path
define( 'EM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

// Include required files
require_once EM_PLUGIN_DIR . 'includes/class-event-manager-cpt.php';
require_once EM_PLUGIN_DIR . 'includes/class-event-manager-metabox.php';
require_once EM_PLUGIN_DIR . 'includes/class-event-manager-shortcode.php';

// Enqueue frontend styles
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'em-style', plugins_url( 'assets/style.css', __FILE__ ) );
});
