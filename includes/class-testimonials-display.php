<?php
class Testimonials_Display {
    public function __construct() {
        add_shortcode('display_testimonials', array($this, 'render_testimonials'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }
    
    public function render_testimonials($atts) {
        $settings = shortcode_atts(array(
            'limit' => -1,
            'type' => '',
            'height' => '',
            'bg_color' => '',
            'text_color' => ''
        ), $atts);
        
        $default_settings = get_option('ft_display_settings');
        
        // Use shortcode attributes if provided, otherwise use settings
        $display_type = !empty($settings['type']) ? $settings['type'] : $default_settings['display_type'];
        $bg_color = !empty($settings['bg_color']) ? $settings['bg_color'] : $default_settings['bg_color'];
        $text_color = !empty($settings['text_color']) ? $settings['text_color'] : $default_settings['text_color'];
        $show_ratings = isset($default_settings['show_ratings']) && $default_settings['show_ratings'] ? true : false;
        
        // Fetch all approved testimonials
        $testimonials = ft_get_approved_testimonials(-1);
        
        // Determine photo shape from settings
        $photo_shape = isset($default_settings['photo_shape']) ? $default_settings['photo_shape'] : 'rounded';

        ob_start();
        include FT_PLUGIN_DIR . 'templates/testimonials-display.php';
        return ob_get_clean();
    }
    
    public function enqueue_styles() {
        // Ensure main front-end stylesheet is enqueued before adding inline styles
        wp_enqueue_style('ft-frontend-css');
        $settings = get_option('ft_display_settings');
        
        $testimonial_height = isset($settings['testimonial_height']) && $settings['testimonial_height'] !== '' ? $settings['testimonial_height'] : 'auto';
        $testimonial_width = isset($settings['testimonial_width']) && $settings['testimonial_width'] !== '' ? $settings['testimonial_width'] : 'auto';
        $custom_css = "
            .ft-testimonials {
                height: auto;
                margin-bottom: 5px;
            }
            .ft-testimonial-item {
                background-color: {$settings['bg_color']};
                color: {$settings['text_color']};
                height: {$testimonial_height};
                width: {$testimonial_width};
                box-sizing: border-box;
            }
            .ft-testimonial-author {
                font-size: {$settings['author_font_size']}px;
                color: {$settings['author_text_color']};
            }
            .ft-testimonial-content {
                font-size: {$settings['feedback_font_size']}px;
                color: {$settings['feedback_text_color']};
            }
        ";
        
        // Entrance effect animation
        $entrance = isset($settings['entrance_effect']) ? $settings['entrance_effect'] : 'fade-in';
        $custom_css .= "
            .ft-testimonial-item { animation: ft-{$entrance} 0.7s ease-out both; }
            @keyframes ft-fade-in { from { opacity:0; } to { opacity:1; } }
            @keyframes ft-slide-in { from { opacity:0; transform: translateY(20px); } to { opacity:1; transform: translateY(0); } }
            @keyframes ft-scale-up { from { opacity:0; transform: scale(0.8); } to { opacity:1; transform: scale(1); } }
            @keyframes ft-typewriter { from { width:0; } to { width:100%; } }
            @keyframes ft-card-flip { from { transform: rotateY(90deg); opacity:0; } to { transform: rotateY(0deg); opacity:1; } }
        ";
        
        // Rating star size
        $star_size = isset($settings['star_size']) ? intval($settings['star_size']) : 16;
        $custom_css .= "
            .ft-testimonial-rating .ft-star { font-size: {$star_size}px; }
        ";
        
        // Rating color
        $rating_color = isset($settings['rating_color']) ? $settings['rating_color'] : '#ffc107';
        $custom_css .= "
            .ft-testimonial-rating { color: {$rating_color}; }
            .ft-testimonial-rating .ft-star.filled { color: {$rating_color}; }
        ";
        
        // Hover effect for front-end testimonials
        $hover = isset($settings['hover_effect']) ? $settings['hover_effect'] : 'lift';
        switch ($hover) {
            case 'lift':
                $custom_css .= "
                    .ft-testimonial-item:hover { transform: translateY(-10px); box-shadow: 0 8px 16px rgba(0,0,0,0.2); }
                ";
                break;
            case 'tilt':
                $custom_css .= "
                    .ft-testimonial-item:hover { transform: perspective(500px) rotateX(5deg) rotateY(5deg); }
                ";
                break;
            case 'color-overlay':
                // Static color overlay effect
                $custom_css .= "
                    .ft-testimonial-item { position: relative; overflow: hidden; }
                    .ft-testimonial-item::before { content: ''; position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(45deg, rgba(255,0,150,0.3), rgba(0,150,255,0.3)); opacity: 0; transition: opacity 0.3s ease; }
                    .ft-testimonial-item:hover::before { opacity: 1; }
                ";
                break;
            case 'border-highlight':
                $custom_css .= "
                    .ft-testimonial-item { position: relative; }
                    .ft-testimonial-item::after { content: ''; position: absolute; top:0; left:0; width:0; height:0; border:2px solid #0073aa; transition: all 0.3s ease; }
                    .ft-testimonial-item:hover::after { width:100%; height:100%; }
                ";
                break;
        }
        
        // Layout-specific spacing
        $custom_css .= "
            .ft-testimonials.ft-list .ft-testimonial-item { margin-bottom: 20px; }
            .ft-testimonials.ft-slider .ft-testimonial-item { margin-right: 20px; }
            .ft-testimonials.ft-grid { gap: 40px; } /* Adjust grid gap */
        ";
        
        wp_add_inline_style('ft-frontend-css', $custom_css);
    }

    public function display_testimonials() {
        $testimonials = ft_get_approved_testimonials(); // Fetch testimonials
        $display_settings = get_option('ft_display_settings');
    // Get container alignment
    $container_alignment = isset($display_settings['testimonial_container_alignment']) 
    ? $display_settings['testimonial_container_alignment'] 
    : 'center';
       
        if (!empty($testimonials)) {
            echo '<div class="testimonials-container">';
            foreach ($testimonials as $testimonial) {
                $inline_style = sprintf(
                    'margin: %spx %spx %spx %spx; padding: %spx %spx %spx %spx;',
                    $margin_top, $margin_right, $margin_bottom, $margin_left,
                    $padding_top, $padding_right, $padding_bottom, $padding_left
                );
                echo '<div class="testimonial-item" style="' . esc_attr($inline_style) . '">'; // Wrap each testimonial
                echo '<p class="testimonial-content">' . esc_html($testimonial->content) . '</p>';
                echo '<p class="testimonial-author">- ' . esc_html($testimonial->author) . '</p>';
                echo '</div>';
            }
            echo '</div>';
        } else {
            echo '<p>No testimonials available.</p>';
        }
    }
}
