<?php
/**
 * Plugin Name: Developer Portfolio Widget
 * Plugin URI: https://github.com/kumarharsh21112003/developer-portfolio-widget
 * Description: A customizable developer portfolio widget with GitHub integration for WordPress sites.
 * Version: 1.0.0
 * Author: Kumar Harsh
 * Author URI: https://kumar-harsh-portfolio.vercel.app/
 * License: GPL-3.0
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: dev-portfolio-widget
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('DPW_VERSION', '1.0.0');
define('DPW_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('DPW_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Main Plugin Class
 */
class Developer_Portfolio_Widget {
    
    /**
     * Instance of the class
     */
    private static $instance = null;
    
    /**
     * Get single instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('widgets_init', array($this, 'register_widget'));
        add_shortcode('dev_portfolio', array($this, 'shortcode_handler'));
    }
    
    /**
     * Enqueue CSS and JavaScript assets
     */
    public function enqueue_assets() {
        wp_enqueue_style(
            'dpw-style',
            DPW_PLUGIN_URL . 'assets/css/style.css',
            array(),
            DPW_VERSION
        );
        
        wp_enqueue_script(
            'dpw-script',
            DPW_PLUGIN_URL . 'assets/js/widget.js',
            array('jquery'),
            DPW_VERSION,
            true
        );
        
        wp_localize_script('dpw-script', 'dpwAjax', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('dpw_nonce')
        ));
    }
    
    /**
     * Register the widget
     */
    public function register_widget() {
        require_once DPW_PLUGIN_DIR . 'includes/class-widget.php';
        register_widget('DPW_Widget');
    }
    
    /**
     * Shortcode handler
     */
    public function shortcode_handler($atts) {
        $atts = shortcode_atts(array(
            'name' => '',
            'title' => '',
            'github' => '',
            'linkedin' => '',
            'skills' => '',
            'theme' => 'light',
            'show_stats' => 'true'
        ), $atts, 'dev_portfolio');
        
        return $this->render_portfolio($atts);
    }
    
    /**
     * Render portfolio HTML
     */
    public function render_portfolio($options) {
        $name = esc_html($options['name']);
        $title = esc_html($options['title']);
        $github = esc_attr($options['github']);
        $linkedin = esc_attr($options['linkedin']);
        $skills = esc_html($options['skills']);
        $theme = esc_attr($options['theme']);
        $show_stats = $options['show_stats'] === 'true';
        
        $theme_class = $theme === 'dark' ? 'dpw-dark' : 'dpw-light';
        
        ob_start();
        ?>
        <div class="dpw-container <?php echo $theme_class; ?>" data-github="<?php echo $github; ?>">
            <div class="dpw-header">
                <div class="dpw-avatar">
                    <img src="https://github.com/<?php echo $github; ?>.png" alt="<?php echo $name; ?>" />
                </div>
                <div class="dpw-info">
                    <h3 class="dpw-name"><?php echo $name; ?></h3>
                    <p class="dpw-title"><?php echo $title; ?></p>
                </div>
            </div>
            
            <?php if ($skills): ?>
            <div class="dpw-skills">
                <?php 
                $skill_array = array_map('trim', explode(',', $skills));
                foreach ($skill_array as $skill): 
                ?>
                    <span class="dpw-skill-tag"><?php echo esc_html($skill); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($show_stats): ?>
            <div class="dpw-stats" id="dpw-stats-<?php echo $github; ?>">
                <div class="dpw-stat">
                    <span class="dpw-stat-value" data-stat="repos">--</span>
                    <span class="dpw-stat-label">Repos</span>
                </div>
                <div class="dpw-stat">
                    <span class="dpw-stat-value" data-stat="followers">--</span>
                    <span class="dpw-stat-label">Followers</span>
                </div>
                <div class="dpw-stat">
                    <span class="dpw-stat-value" data-stat="following">--</span>
                    <span class="dpw-stat-label">Following</span>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="dpw-links">
                <?php if ($github): ?>
                <a href="https://github.com/<?php echo $github; ?>" target="_blank" class="dpw-link dpw-github">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                        <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
                    </svg>
                    GitHub
                </a>
                <?php endif; ?>
                
                <?php if ($linkedin): ?>
                <a href="https://linkedin.com/in/<?php echo $linkedin; ?>" target="_blank" class="dpw-link dpw-linkedin">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                    LinkedIn
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}

/**
 * Helper function to render portfolio
 */
function dev_portfolio_render($options) {
    $widget = Developer_Portfolio_Widget::get_instance();
    echo $widget->render_portfolio($options);
}

// Initialize plugin
Developer_Portfolio_Widget::get_instance();
