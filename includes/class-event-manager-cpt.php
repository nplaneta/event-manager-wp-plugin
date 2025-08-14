<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Event_Manager_CPT {
    public function __construct() {
        add_action( 'init', array( $this, 'register_event_cpt' ) );
    }

    public function register_event_cpt() {
        $labels = array(
            'name' => 'Events',
            'singular_name' => 'Event',
            'add_new_item' => 'Add New Event',
            'edit_item' => 'Edit Event',
            'menu_name' => 'Events'
        );

        $args = array(
            'labels' => $labels,
            'public' => true,
            'supports' => array( 'title', 'editor', 'thumbnail' ),
            'has_archive' => true,
            'menu_icon' => 'dashicons-calendar-alt'
        );

        register_post_type( 'event', $args );
    }
}

new Event_Manager_CPT();
