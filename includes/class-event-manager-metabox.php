<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Event_Manager_Metabox {
    public function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_event_metabox' ) );
        add_action( 'save_post', array( $this, 'save_event_data' ) );
    }

    public function add_event_metabox() {
        add_meta_box(
            'event_details',
            'Event Details',
            array( $this, 'render_metabox' ),
            'event',
            'normal',
            'high'
        );
    }

    public function render_metabox( $post ) {
        $date = get_post_meta( $post->ID, '_event_date', true );
        $location = get_post_meta( $post->ID, '_event_location', true );
        $price = get_post_meta( $post->ID, '_event_price', true );
        ?>
        <p>
            <label>Date: </label><br>
            <input type="date" name="event_date" value="<?php echo esc_attr($date); ?>">
        </p>
        <p>
            <label>Location: </label><br>
            <input type="text" name="event_location" value="<?php echo esc_attr($location); ?>">
        </p>
        <p>
            <label>Price: </label><br>
            <input type="number" name="event_price" value="<?php echo esc_attr($price); ?>" step="0.01">
        </p>
        <?php
    }

    public function save_event_data( $post_id ) {
        if ( isset($_POST['event_date']) ) {
            update_post_meta( $post_id, '_event_date', sanitize_text_field($_POST['event_date']) );
        }
        if ( isset($_POST['event_location']) ) {
            update_post_meta( $post_id, '_event_location', sanitize_text_field($_POST['event_location']) );
        }
        if ( isset($_POST['event_price']) ) {
            update_post_meta( $post_id, '_event_price', sanitize_text_field($_POST['event_price']) );
        }
    }
}

new Event_Manager_Metabox();
