<?php
/**
 * Widget Class for Developer Portfolio
 * 
 * @package Developer_Portfolio_Widget
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * DPW Widget Class
 */
class DPW_Widget extends WP_Widget {
    
    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'dpw_widget',
            __('Developer Portfolio', 'dev-portfolio-widget'),
            array(
                'description' => __('Display a developer portfolio card with GitHub stats.', 'dev-portfolio-widget'),
                'classname' => 'dpw-widget-wrapper'
            )
        );
    }
    
    /**
     * Frontend display
     */
    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        
        $options = array(
            'name' => isset($instance['name']) ? $instance['name'] : '',
            'title' => isset($instance['job_title']) ? $instance['job_title'] : '',
            'github' => isset($instance['github']) ? $instance['github'] : '',
            'linkedin' => isset($instance['linkedin']) ? $instance['linkedin'] : '',
            'skills' => isset($instance['skills']) ? $instance['skills'] : '',
            'theme' => isset($instance['theme']) ? $instance['theme'] : 'light',
            'show_stats' => isset($instance['show_stats']) ? 'true' : 'false'
        );
        
        dev_portfolio_render($options);
        
        echo $args['after_widget'];
    }
    
    /**
     * Backend form
     */
    public function form($instance) {
        $defaults = array(
            'title' => '',
            'name' => '',
            'job_title' => '',
            'github' => '',
            'linkedin' => '',
            'skills' => '',
            'theme' => 'light',
            'show_stats' => true
        );
        
        $instance = wp_parse_args((array) $instance, $defaults);
        ?>
        
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Widget Title:', 'dev-portfolio-widget'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($instance['title']); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('name'); ?>"><?php _e('Developer Name:', 'dev-portfolio-widget'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('name'); ?>" name="<?php echo $this->get_field_name('name'); ?>" type="text" value="<?php echo esc_attr($instance['name']); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('job_title'); ?>"><?php _e('Job Title:', 'dev-portfolio-widget'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('job_title'); ?>" name="<?php echo $this->get_field_name('job_title'); ?>" type="text" value="<?php echo esc_attr($instance['job_title']); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('github'); ?>"><?php _e('GitHub Username:', 'dev-portfolio-widget'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('github'); ?>" name="<?php echo $this->get_field_name('github'); ?>" type="text" value="<?php echo esc_attr($instance['github']); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('linkedin'); ?>"><?php _e('LinkedIn Username:', 'dev-portfolio-widget'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('linkedin'); ?>" name="<?php echo $this->get_field_name('linkedin'); ?>" type="text" value="<?php echo esc_attr($instance['linkedin']); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('skills'); ?>"><?php _e('Skills (comma separated):', 'dev-portfolio-widget'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('skills'); ?>" name="<?php echo $this->get_field_name('skills'); ?>" type="text" value="<?php echo esc_attr($instance['skills']); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('theme'); ?>"><?php _e('Theme:', 'dev-portfolio-widget'); ?></label>
            <select class="widefat" id="<?php echo $this->get_field_id('theme'); ?>" name="<?php echo $this->get_field_name('theme'); ?>">
                <option value="light" <?php selected($instance['theme'], 'light'); ?>><?php _e('Light', 'dev-portfolio-widget'); ?></option>
                <option value="dark" <?php selected($instance['theme'], 'dark'); ?>><?php _e('Dark', 'dev-portfolio-widget'); ?></option>
            </select>
        </p>
        
        <p>
            <input class="checkbox" type="checkbox" id="<?php echo $this->get_field_id('show_stats'); ?>" name="<?php echo $this->get_field_name('show_stats'); ?>" <?php checked($instance['show_stats']); ?>>
            <label for="<?php echo $this->get_field_id('show_stats'); ?>"><?php _e('Show GitHub Stats', 'dev-portfolio-widget'); ?></label>
        </p>
        
        <?php
    }
    
    /**
     * Save settings
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        
        $instance['title'] = sanitize_text_field($new_instance['title']);
        $instance['name'] = sanitize_text_field($new_instance['name']);
        $instance['job_title'] = sanitize_text_field($new_instance['job_title']);
        $instance['github'] = sanitize_text_field($new_instance['github']);
        $instance['linkedin'] = sanitize_text_field($new_instance['linkedin']);
        $instance['skills'] = sanitize_text_field($new_instance['skills']);
        $instance['theme'] = sanitize_text_field($new_instance['theme']);
        $instance['show_stats'] = isset($new_instance['show_stats']) ? true : false;
        
        return $instance;
    }
}
