<?php
/**
 * Most Viewed Articles Widget
 */

class MVA_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'mva_widget',
            'Most Viewed Articles',
            array('description' => 'Display the most viewed articles with tabbed interface')
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : 'Most Viewed Articles';
        $title = apply_filters('widget_title', $title);
        
        echo $args['before_widget'];
        echo $args['before_title'] . $title . $args['after_title'];
        
        // Enqueue widget assets
        wp_enqueue_script('mva-widget', MVA_PLUGIN_URL . 'assets/js/widget.js', array('jquery'), MVA_VERSION, true);
        wp_enqueue_style('mva-widget', MVA_PLUGIN_URL . 'assets/css/widget.css', array(), MVA_VERSION);
        wp_localize_script('mva-widget', 'mva_widget_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mva_nonce')
        ));
        ?>
        <div class="mva-widget">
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
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title:</label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" 
                   name="<?php echo $this->get_field_name('title'); ?>" 
                   type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}