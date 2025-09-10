<?php
/**
 * Plugin Name: Most Viewed Articles
 * Description: A simple widget that displays the most viewed articles with tabbed interface.
 * Version: 1.0.0
 * Author: WPPoland
 * Author URI: https://www.wppoland.com/
 * Text Domain: most-viewed-articles
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin constants
define('MVA_VERSION', '1.0.0');
define('MVA_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include widget class
require_once plugin_dir_path(__FILE__) . 'includes/class-widget.php';

// Initialize plugin
add_action('widgets_init', 'mva_register_widget');
add_action('wp_enqueue_scripts', 'mva_enqueue_scripts');
add_action('wp_ajax_mva_record_view', 'mva_record_view');
add_action('wp_ajax_nopriv_mva_record_view', 'mva_record_view');
add_action('wp_ajax_mva_get_top_articles', 'mva_get_top_articles');
add_action('wp_ajax_nopriv_mva_get_top_articles', 'mva_get_top_articles');
add_shortcode('most_viewed_articles', 'mva_shortcode');
add_action('init', 'mva_register_block');

/**
 * Register the widget
 */
function mva_register_widget() {
    register_widget('MVA_Widget');
}

/**
 * Enqueue scripts and styles
 */
function mva_enqueue_scripts() {
    // Only on single post pages for view counting
    if (is_singular('post')) {
        wp_enqueue_script('mva-view-counter', MVA_PLUGIN_URL . 'assets/js/view-counter.js', array('jquery'), MVA_VERSION, true);
        wp_localize_script('mva-view-counter', 'mva_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mva_nonce'),
            'post_id' => get_the_ID()
        ));
    }
}

/**
 * Record a view for a post
 */
function mva_record_view() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'mva_nonce')) {
        wp_die('Security check failed');
    }
    
    $post_id = intval($_POST['post_id']);
    
    // Validate post
    if (!$post_id || get_post_type($post_id) !== 'post' || get_post_status($post_id) !== 'publish') {
        wp_die('Invalid post');
    }
    
    // Get client IP
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (empty($ip)) {
        wp_die('No IP address');
    }
    
    // Create hourly lock key
    $hour_bucket = date('YmdH');
    $lock_key = 'mva_lock_' . $post_id . '_' . md5($ip . $hour_bucket);
    
    // Check if already counted this hour
    if (get_transient($lock_key)) {
        wp_die('Already counted');
    }
    
    // Set 1-hour lock
    set_transient($lock_key, 1, HOUR_IN_SECONDS);
    
    // Increment total view count
    $current_views = get_post_meta($post_id, 'mva_view_count', true) ?: 0;
    update_post_meta($post_id, 'mva_view_count', $current_views + 1);
    
    // Record view with timestamp for date-based filtering
    $view_data = array(
        'timestamp' => current_time('timestamp'),
        'ip' => $ip
    );
    
    // Get existing view logs
    $view_logs = get_post_meta($post_id, 'mva_view_logs', true) ?: array();
    
    // Add new view log
    $view_logs[] = $view_data;
    
    // Keep only last 1000 view logs to prevent database bloat
    if (count($view_logs) > 1000) {
        $view_logs = array_slice($view_logs, -1000);
    }
    
    update_post_meta($post_id, 'mva_view_logs', $view_logs);
    
    wp_die('View recorded');
}

/**
 * Get top articles via AJAX
 */
function mva_get_top_articles() {
    $days = intval($_GET['days']) ?: 7;
    $days = in_array($days, array(7, 30)) ? $days : 7;
    
    // Get cutoff timestamp
    $cutoff_timestamp = current_time('timestamp') - ($days * DAY_IN_SECONDS);
    
    // Get all published posts
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => -1, // Get all posts
        'meta_query' => array(
            array(
                'key' => 'mva_view_logs',
                'compare' => 'EXISTS'
            )
        )
    );
    
    $posts = get_posts($args);
    $post_views = array();
    
    // Calculate views for each post within the timeframe
    foreach ($posts as $post) {
        $view_logs = get_post_meta($post->ID, 'mva_view_logs', true) ?: array();
        $recent_views = 0;
        
        // Count views within the timeframe
        foreach ($view_logs as $view_log) {
            if (isset($view_log['timestamp']) && $view_log['timestamp'] >= $cutoff_timestamp) {
                $recent_views++;
            }
        }
        
        if ($recent_views > 0) {
            $post_views[$post->ID] = array(
                'post' => $post,
                'views' => $recent_views
            );
        }
    }
    
    // Sort by view count (descending)
    uasort($post_views, function($a, $b) {
        return $b['views'] - $a['views'];
    });
    
    // Get top 10
    $top_posts = array_slice($post_views, 0, 10, true);
    $results = array();
    
    foreach ($top_posts as $index => $post_data) {
        $post = $post_data['post'];
        $results[] = array(
            'rank' => $index + 1,
            'title' => $post->post_title,
            'url' => get_permalink($post->ID),
            'views' => $post_data['views']
        );
    }
    
    wp_send_json_success($results);
}

/**
 * Shortcode function
 */
function mva_shortcode($atts) {
    $atts = shortcode_atts(array(
        'title' => 'Most Viewed Articles'
    ), $atts);
    
    // Enqueue assets
    wp_enqueue_script('mva-widget', MVA_PLUGIN_URL . 'assets/js/widget.js', array('jquery'), MVA_VERSION, true);
    wp_enqueue_style('mva-widget', MVA_PLUGIN_URL . 'assets/css/widget.css', array(), MVA_VERSION);
    wp_localize_script('mva-widget', 'mva_widget_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('mva_nonce')
    ));
    
    ob_start();
    ?>
    <div class="mva-widget">
        <h3><?php echo esc_html($atts['title']); ?></h3>
        <div class="mva-tabs">
            <button class="mva-tab active" data-days="7">This Week</button>
            <button class="mva-tab" data-days="30">This Month</button>
        </div>
        <div class="mva-content">
            <div class="mva-loading" style="display:none;">Loading...</div>
            <div class="mva-articles"></div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Register Gutenberg block
 */
function mva_register_block() {
    // Register block script
    wp_register_script(
        'mva-block',
        MVA_PLUGIN_URL . 'assets/js/block.js',
        array('wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor'),
        MVA_VERSION
    );
    
    // Register block
    register_block_type('most-viewed-articles/block', array(
        'editor_script' => 'mva-block',
        'render_callback' => 'mva_shortcode',
        'attributes' => array(
            'title' => array(
                'type' => 'string',
                'default' => 'Most Viewed Articles'
            )
        )
    ));
}