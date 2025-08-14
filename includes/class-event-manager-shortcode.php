<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Event_Manager_Shortcode {
    public function __construct() {
        add_shortcode( 'event_list', array( $this, 'render_event_list' ) );
    }

    public function render_event_list() {
        $today = date('Y-m-d');
        $args = array(
            'post_type' => 'event',
            'meta_key' => '_event_date',
            'orderby' => 'meta_value',
            'order' => 'ASC',
            'meta_query' => array(
                array(
                    'key' => '_event_date',
                    'value' => $today,
                    'compare' => '>=',
                    'type' => 'DATE'
                )
            )
        );

        $events = new WP_Query($args);
        ob_start();
        if ($events->have_posts()) {
            echo '<div class="em-event-list">';
            while ($events->have_posts()) {
                $events->the_post();
                $date = get_post_meta(get_the_ID(), '_event_date', true);
                $location = get_post_meta(get_the_ID(), '_event_location', true);
                $price = get_post_meta(get_the_ID(), '_event_price', true);
                ?>
                <div class="em-event">
                    <h3><?php the_title(); ?></h3>
                    <p><strong>Date:</strong> <?php echo esc_html($date); ?></p>
                    <p><strong>Location:</strong> <?php echo esc_html($location); ?></p>
                    <p><strong>Price:</strong> $<?php echo esc_html($price); ?></p>
                    <div><?php the_content(); ?></div>
                </div>
                <?php
            }
            echo '</div>';
        } else {
            echo '<p>No upcoming events.</p>';
        }
        wp_reset_postdata();
        return ob_get_clean();
    }
}

new Event_Manager_Shortcode();
