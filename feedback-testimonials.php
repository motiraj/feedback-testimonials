<?php
/*
Plugin Name: Feedback & Testimonials
Description: Collect feedback with ratings and display as testimonials
Version: 1.0
Author: Moti Raj Gautam
*/

if (!defined('ABSPATH')) exit;

define('FT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('FT_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once FT_PLUGIN_DIR . 'includes/db-functions.php';
require_once FT_PLUGIN_DIR . 'includes/class-feedback-handler.php';
require_once FT_PLUGIN_DIR . 'includes/class-testimonials-display.php';
require_once FT_PLUGIN_DIR . 'includes/class-admin-settings.php';

// Initialize components
register_activation_hook(__FILE__, 'ft_create_feedback_table');

function ft_init_plugin() {
    new Feedback_Handler();
    new Testimonials_Display();
    
    if (is_admin()) {
        new FT_Admin_Settings();
    }
}
add_action('plugins_loaded', 'ft_init_plugin');

// Enqueue scripts and styles
function ft_add_meta_tags() {
    echo '<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">';
}
add_action('wp_head', 'ft_add_meta_tags');

function ft_enqueue_assets() {
    // Frontend assets
    wp_enqueue_style('ft-frontend-css', FT_PLUGIN_URL . 'assets/css/frontend.css');
    wp_enqueue_script('ft-frontend-js', FT_PLUGIN_URL . 'assets/js/frontend.js', array('jquery'), '1.0', true);
    
    // Localize frontend script
    $display_settings = get_option('ft_display_settings');
    $testimonials_max_width = isset($display_settings['testimonials_max_width']) ? intval($display_settings['testimonials_max_width']) : 1200;
    $testimonials_min_width = isset($display_settings['testimonials_min_width']) ? intval($display_settings['testimonials_min_width']) : 250;
    $max_height = isset($display_settings['max_height']) ? $display_settings['max_height'] : '300px';
    $star_size = isset($display_settings['star_size']) ? intval($display_settings['star_size']) : 16;
    $rating_color = isset($display_settings['rating_color']) ? $display_settings['rating_color'] : '#ffc107';
    $photo_shape = isset($display_settings['photo_shape']) ? $display_settings['photo_shape'] : 'rounded';
    $hover_effect = isset($display_settings['hover_effect']) ? $display_settings['hover_effect'] : 'lift';
    $hover_border_color = isset($display_settings['hover_border_color']) ? $display_settings['hover_border_color'] : '#007bff';
    $bg_color = isset($display_settings['bg_color']) ? $display_settings['bg_color'] : '#f9f9f9';
    $text_color = isset($display_settings['text_color']) ? $display_settings['text_color'] : '#000000';
    wp_localize_script('ft-frontend-js', 'ft_ajax', array(
        'hover_color_overlay_color' => isset($display_settings['hover_color_overlay_color']) ? $display_settings['hover_color_overlay_color'] : 'rgba(0,123,255,0.5)',
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('ft_feedback_nonce'),
        'bg_color' => $bg_color,
        'text_color' => $text_color,
        'char_limit' => isset($display_settings['feedback_char_limit']) ? intval($display_settings['feedback_char_limit']) : 150,
        'testimonials_max_width' => $testimonials_max_width,
        'testimonials_min_width' => $testimonials_min_width,
        'max_height' => $max_height,
        'star_size' => $star_size,
        'rating_color' => $rating_color,
        'photo_shape' => $photo_shape
    ));
    
    if (is_admin()) {
        wp_enqueue_style('ft-admin-css', FT_PLUGIN_URL . 'assets/css/admin.css');
        wp_enqueue_script('ft-admin-js', FT_PLUGIN_URL . 'assets/js/admin.js', array('jquery', 'wp-color-picker'), '1.0', true);
    }
}
add_action('wp_enqueue_scripts', 'ft_enqueue_assets');
add_action('admin_enqueue_scripts', 'ft_enqueue_assets');

// Approve feedback via admin-post
add_action('admin_post_ft_approve_feedback', 'ft_approve_feedback_handler');
function ft_approve_feedback_handler() {
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized user', 'feedback-testimonials'));
    }
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    check_admin_referer('ft_approve_' . $id);
    ft_update_feedback_status($id, 'approved');
    wp_redirect(admin_url('admin.php?page=feedback-testimonials'));
    exit;
}

// Delete feedback via admin-post
add_action('admin_post_ft_delete_feedback', 'ft_delete_feedback_handler');
function ft_delete_feedback_handler() {
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized user', 'feedback-testimonials'));
    }
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    check_admin_referer('ft_delete_' . $id);
    ft_delete_feedback($id);
    wp_redirect(admin_url('admin.php?page=feedback-testimonials'));
    exit;
}

// Add Settings link to plugin actions
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'ft_plugin_settings_link');
function ft_plugin_settings_link($links) {
    $settings_link = '<a href="' . admin_url('admin.php?page=ft-display-settings') . '">' . __('Settings', 'feedback-testimonials') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}