<?php
class Feedback_Handler {
    public function __construct() {
        add_shortcode('feedback_form', array($this, 'render_feedback_form'));
        add_action('wp_ajax_submit_feedback', array($this, 'handle_feedback_submission'));
        add_action('wp_ajax_nopriv_submit_feedback', array($this, 'handle_feedback_submission'));
    }
    
    public function render_feedback_form() {
        ob_start();
        include FT_PLUGIN_DIR . 'templates/feedback-form.php';
        return ob_get_clean();
    }
    
    public function handle_feedback_submission() {
        // Verify nonce for security
        check_ajax_referer('ft_feedback_nonce', 'nonce');
        
        // Get display settings
        $display_settings = get_option('ft_display_settings');
        
        // Sanitize and validate input
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $rating = intval($_POST['rating']);
        $feedback = sanitize_textarea_field($_POST['feedback']);
        
        // Validate feedback length
        $max_chars = isset($display_settings['feedback_char_limit']) ? intval($display_settings['feedback_char_limit']) : 150;
        $char_count = mb_strlen($feedback);
        
        if ($char_count > $max_chars) {
            wp_send_json_error(array(
                'message' => sprintf(__('Feedback must not exceed %d characters.', 'feedback-testimonials'), $max_chars)
            ));
            exit;
        }
        
        // Validate required fields
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Name is required.';
        }
        
        if (empty($email) || !is_email($email)) {
            $errors[] = 'Valid email is required.';
        }
        
        if (empty($rating) || $rating < 1 || $rating > 5) {
            $errors[] = 'Rating is required and must be between 1 and 5.';
        }
        
        if (empty($feedback)) {
            $errors[] = 'Feedback is required.';
        }
        
        // Server-side character limit validation
        $char_limit = isset($display_settings['feedback_char_limit']) ? intval($display_settings['feedback_char_limit']) : 150;
        if (strlen($feedback) > $char_limit) {
            // Truncate feedback to character limit
            $feedback = substr($feedback, 0, $char_limit);
        }
        
        // Check for errors
        if (!empty($errors)) {
            wp_send_json_error(array('message' => implode('<br>', $errors)));
            wp_die();
        }
        
        // Insert feedback into database
        $result = ft_save_feedback(array(
            'name' => $name,
            'email' => $email,
            'rating' => $rating,
            'feedback' => $feedback,
            'status' => 'pending'
        ));
        
        if ($result) {
            wp_send_json_success(array('message' => __('Thank you for your feedback!', 'feedback-testimonials')));
        } else {
            wp_send_json_error(array('message' => __('There was an error submitting your feedback.', 'feedback-testimonials')));
        }
        
        wp_die();
    }
}