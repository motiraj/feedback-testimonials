<?php
class FT_Admin_Settings {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'settings_init'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Feedback & Testimonials',
            'Feedback',
            'manage_options',
            'feedback-testimonials',
            array($this, 'render_admin_page'),
            'dashicons-testimonial',
            30
        );
        
        add_submenu_page(
            'feedback-testimonials',
            'All Feedback',
            'All Feedback',
            'manage_options',
            'feedback-testimonials',
            array($this, 'render_admin_page')
        );
        
        add_submenu_page(
            'feedback-testimonials',
            'Display Settings',
            'Display Settings',
            'manage_options',
            'ft-display-settings',
            array($this, 'render_display_settings')
        );
    }
    
    public function settings_init() {
        register_setting('ft_display_settings', 'ft_display_settings');
        
        add_settings_section(
            'ft_display_section',
            'Testimonials Display Settings',
            array($this, 'display_section_callback'),
            'ft_display_settings'
        );
        
        add_settings_field(
            'display_type',
            'Testimonial Display Type',
            array($this, 'display_type_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        
        
        add_settings_field(
            'bg_color',
            'Background Color',
            array($this, 'bg_color_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        
        add_settings_field(
            'text_color',
            'Text Color',
            array($this, 'text_color_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        
        add_settings_field(
            'show_ratings',
            'Show Ratings',
            array($this, 'show_ratings_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        
        add_settings_field(
            'star_size',
            'Rating Star Size',
            array($this, 'star_size_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        
        add_settings_field(
            'rating_color',
            'Rating Color',
            array($this, 'rating_color_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        
        add_settings_field(
            'photo_shape',
            __('Photo Shape', 'feedback-testimonials'),
            array($this, 'photo_shape_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
            

        // Author & Feedback typography settings
        add_settings_field(
            'author_font_size',
            'Author Font Size',
            array($this, 'author_font_size_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        add_settings_field(
            'author_text_color',
            'Author Text Color',
            array($this, 'author_text_color_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        add_settings_field(
            'feedback_font_size',
            'Feedback Font Size',
            array($this, 'feedback_font_size_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        add_settings_field(
            'feedback_text_color',
            'Feedback Text Color',
            array($this, 'feedback_text_color_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        // Alignment Settings
        add_settings_field(
            'photo_alignment',
            'Photo Alignment',
            array($this, 'photo_alignment_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        add_settings_field(
            'name_alignment',
            'Name Alignment',
            array($this, 'name_alignment_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        add_settings_field(
            'feedback_alignment',
            'Feedback Alignment',
            array($this, 'feedback_alignment_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        add_settings_field(
            'rating_alignment',
            'Rating Scale Alignment',
            array($this, 'rating_alignment_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        // Testimonial Height and Width Fields
        add_settings_field(
            'testimonial_height',
            'Testimonial Height (px or %)',
            array($this, 'testimonial_height_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        add_settings_field(
            'testimonial_width',
            'Testimonial Width (px or %)',
            array($this, 'testimonial_width_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        
        add_settings_field(
            'ft_feedback_char_limit',
            __('Feedback Character Limit', 'feedback-testimonials'),
            array($this, 'feedback_char_limit_callback'),
            'ft_display_settings',
            'ft_display_section'
        );
        


        register_setting('ft_display_settings', 'ft_display_settings');
    }
    
    public function display_section_callback() {
        echo '<p>Configure how testimonials appear on your site</p>';
    }
    
    public function display_type_callback() {
        $options = get_option('ft_display_settings');
        ?>
        <select name="ft_display_settings[display_type]">
            <option value="grid" <?php selected($options['display_type'], 'grid'); ?>> Grid</option>
            <option value="slider" <?php selected($options['display_type'], 'slider'); ?>> Slider</option>
            <option value="list" <?php selected($options['display_type'], 'list'); ?>> List</option>
        </select>
        <?php
    }
       
    public function bg_color_callback() {
        $options = get_option('ft_display_settings');
        echo '<input type="text" name="ft_display_settings[bg_color]" value="' . esc_attr($options['bg_color']) . '" class="color-field" />';
    }
    
    public function text_color_callback() {
        $options = get_option('ft_display_settings');
        echo '<input type="text" name="ft_display_settings[text_color]" value="' . esc_attr($options['text_color']) . '" class="color-field" />';
    }
    
    public function show_ratings_callback() {
        $options = get_option('ft_display_settings');
        $show_ratings = isset($options['show_ratings']) ? $options['show_ratings'] : 0;
        echo '<input type="checkbox" name="ft_display_settings[show_ratings]" value="1" ' . checked(1, $show_ratings, false) . ' />';
    }
    
    /**
     * Rating star size callback
     */
    public function star_size_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $value = isset($options['star_size']) ? $options['star_size'] : '16';
        echo '<input type="number" name="ft_display_settings[star_size]" value="' . esc_attr($value) . '" min="8" max="72" /> px';
    }
    
    /**
     * Rating color callback
     */
    public function rating_color_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $value = isset($options['rating_color']) ? $options['rating_color'] : '#ffc107';
        echo '<input type="text" name="ft_display_settings[rating_color]" value="' . esc_attr($value) . '" class="color-field" />';
    }
    
    /**
     * Testimonial Margin Top callback
     */
    public function testimonial_margin_top_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_margin_top']) ? $options['testimonial_margin_top'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_margin_top]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Testimonial Margin Left callback
     */
    public function testimonial_margin_left_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_margin_left']) ? $options['testimonial_margin_left'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_margin_left]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Testimonial Margin Right callback
     */
    public function testimonial_margin_right_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_margin_right']) ? $options['testimonial_margin_right'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_margin_right]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Testimonial Margin Bottom callback
     */
    public function testimonial_margin_bottom_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_margin_bottom']) ? $options['testimonial_margin_bottom'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_margin_bottom]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Testimonial Padding Top callback
     */
    public function testimonial_padding_top_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_padding_top']) ? $options['testimonial_padding_top'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_padding_top]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Testimonial Padding Left callback
     */
    public function testimonial_padding_left_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_padding_left']) ? $options['testimonial_padding_left'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_padding_left]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Testimonial Padding Right callback
     */
    public function testimonial_padding_right_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_padding_right']) ? $options['testimonial_padding_right'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_padding_right]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Testimonial Padding Bottom callback
     */
    public function testimonial_padding_bottom_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_padding_bottom']) ? $options['testimonial_padding_bottom'] : '10';
        echo '<input type="number" name="ft_display_settings[testimonial_padding_bottom]" value="' . esc_attr($value) . '" min="0" max="100" /> px';
    }
    
    /**
     * Photo shape callback
     */
    public function photo_shape_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['photo_shape']) ? $options['photo_shape'] : 'rounded';
        ?>
        <select name="ft_display_settings[photo_shape]">
            <option value="rounded" <?php selected($value, 'rounded'); ?>><?php _e('Rounded Corner', 'feedback-testimonials'); ?></option>
            <option value="circle" <?php selected($value, 'circle'); ?>><?php _e('Circular Image', 'feedback-testimonials'); ?></option>
            <option value="ellipse" <?php selected($value, 'ellipse'); ?>><?php _e('Ellipse Shape', 'feedback-testimonials'); ?></option>
            <option value="diamond" <?php selected($value, 'diamond'); ?>><?php _e('Diamond Shape', 'feedback-testimonials'); ?></option>
        </select>
        <?php
    }
    
    public function author_font_size_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $value = isset($options['author_font_size']) ? $options['author_font_size'] : '16';
        echo '<input type="number" name="ft_display_settings[author_font_size]" value="' . esc_attr($value) . '" min="10" max="30" />';
    }
    
    public function author_text_color_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $value = isset($options['author_text_color']) ? $options['author_text_color'] : '#000000';
        echo '<input type="text" name="ft_display_settings[author_text_color]" value="' . esc_attr($value) . '" class="color-field" />';
    }
    
    public function feedback_font_size_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $value = isset($options['feedback_font_size']) ? $options['feedback_font_size'] : '14';
        echo '<input type="number" name="ft_display_settings[feedback_font_size]" value="' . esc_attr($value) . '" min="10" max="30" />';
    }
    
    public function feedback_text_color_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $value = isset($options['feedback_text_color']) ? $options['feedback_text_color'] : '#000000';
        echo '<input type="text" name="ft_display_settings[feedback_text_color]" value="' . esc_attr($value) . '" class="color-field" />';
    }

    // Photo Alignment Callback
    public function photo_alignment_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['photo_alignment']) ? $options['photo_alignment'] : 'center';
        ?>
        <select name="ft_display_settings[photo_alignment]">
            <option value="left" <?php selected($value, 'left'); ?>>Left</option>
            <option value="center" <?php selected($value, 'center'); ?>>Center</option>
            <option value="right" <?php selected($value, 'right'); ?>>Right</option>
        </select>
        <p class="description">Align the photo/avatar in the testimonial.</p>
        <?php
    }
    // Name Alignment Callback
    public function name_alignment_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['name_alignment']) ? $options['name_alignment'] : 'center';
        ?>
        <select name="ft_display_settings[name_alignment]">
            <option value="left" <?php selected($value, 'left'); ?>>Left</option>
            <option value="center" <?php selected($value, 'center'); ?>>Center</option>
            <option value="right" <?php selected($value, 'right'); ?>>Right</option>
        </select>
        <p class="description">Align the testimonial author's name.</p>
        <?php
    }
    // Rating Alignment Callback
    public function rating_alignment_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['rating_alignment']) ? $options['rating_alignment'] : 'center';
        ?>
        <select name="ft_display_settings[rating_alignment]">
            <option value="left" <?php selected($value, 'left'); ?>>Left</option>
            <option value="center" <?php selected($value, 'center'); ?>>Center</option>
            <option value="right" <?php selected($value, 'right'); ?>>Right</option>
        </select>
        <p class="description">Align the rating scale in the testimonial.</p>
        <?php
    }
    // Feedback Alignment Callback
    public function feedback_alignment_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['feedback_alignment']) ? $options['feedback_alignment'] : 'center';
        ?>
        <select name="ft_display_settings[feedback_alignment]">
            <option value="left" <?php selected($value, 'left'); ?>>Left</option>
            <option value="center" <?php selected($value, 'center'); ?>>Center</option>
            <option value="right" <?php selected($value, 'right'); ?>>Right</option>
            <option value="justify" <?php selected($value, 'justify'); ?>>Justify</option>
        </select>
        <p class="description">Align the testimonial feedback text.</p>
        <?php
    }
    
    public function feedback_char_limit_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $value = isset($options['feedback_char_limit']) ? $options['feedback_char_limit'] : '150';
        echo '<input type="number" name="ft_display_settings[feedback_char_limit]" value="' . esc_attr($value) . '" min="10" max="500" />';
        echo '<p class="description">Maximum number of characters allowed in the feedback textarea (10-500 characters).</p>';
    }

    // Testimonial Height Callback
    public function testimonial_height_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_height']) ? $options['testimonial_height'] : '';
        echo '<input type="text" name="ft_display_settings[testimonial_height]" value="' . esc_attr($value) . '" placeholder="e.g. 300px or 100%" />';
        echo '<p class="description">Set the height for each testimonial card (e.g. 300px or 100%). Leave blank for auto height.</p>';
    }
    // Testimonial Width Callback
    public function testimonial_width_callback() {
        $options = get_option('ft_display_settings');
        $value = isset($options['testimonial_width']) ? $options['testimonial_width'] : '';
        echo '<input type="text" name="ft_display_settings[testimonial_width]" value="' . esc_attr($value) . '" placeholder="e.g. 400px or 100%" />';
        echo '<p class="description">Set the width for each testimonial card (e.g. 400px or 100%). Leave blank for auto width.</p>';
    }
    
    public function hover_effect_callback() {
        $options = get_option('ft_display_settings');
        if (!is_array($options)) { $options = array(); }
        $hover_effect = isset($options['hover_effect']) ? $options['hover_effect'] : 'lift';
        $hover_border_color = isset($options['hover_border_color']) ? $options['hover_border_color'] : '#007bff';
        ?>
        <select name="ft_display_settings[hover_effect]">
            <option value="lift" <?php selected($hover_effect, 'lift'); ?>>Lift Effect</option>
            <option value="tilt" <?php selected($hover_effect, 'tilt'); ?>>Tilt Effect</option>
            <option value="color-overlay" <?php selected($hover_effect, 'color-overlay'); ?>>Color Overlay</option>
            <option value="border-highlight" <?php selected($hover_effect, 'border-highlight'); ?>>Border Highlight</option>
            <option value="none" <?php selected($hover_effect, 'none'); ?>>No Effect</option>
        </select>
        <input type="text" name="ft_display_settings[hover_border_color]" value="<?php echo esc_attr($hover_border_color); ?>" placeholder="#007bff" class="color-picker">
        <p class="description">Choose a hover effect and optional border color for testimonial items.</p>
        <?php
    }
    
    public function entrance_effect_callback() {
        $options = get_option('ft_display_settings');
        $entrance_effect = isset($options['entrance_effect']) ? $options['entrance_effect'] : 'fade-in';
        ?>
        <select name='ft_display_settings[entrance_effect]'>
            <option value='fade-in' <?php selected($entrance_effect, 'fade-in'); ?>>Fade In</option>
            <option value='slide-in' <?php selected($entrance_effect, 'slide-in'); ?>>Slide In</option>
            <option value='scale-up' <?php selected($entrance_effect, 'scale-up'); ?>>Scale Up</option>
            <option value='typewriter' <?php selected($entrance_effect, 'typewriter'); ?>>Typewriter</option>
            <option value='card-flip' <?php selected($entrance_effect, 'card-flip'); ?>>Card Flip</option>
        </select>
        <p class='description'>Choose an animation effect when testimonials enter the view</p>
        <?php
    }
    
    public function animation_section_callback() {
        echo '<p>Configure animation and interaction effects for your testimonials</p>';
    }
    
    public function render_admin_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        $feedback_items = ft_get_all_feedback();
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedback_items as $item): ?>
                    <tr>
                        <td><?php echo $item->id; ?></td>
                        <td><?php echo esc_html($item->name); ?></td>
                        <td><?php echo esc_html($item->email); ?></td>
                        <td><?php echo $this->render_stars($item->rating); ?></td>
                        <td><?php echo esc_html($item->feedback); ?></td>
                        <td><?php echo esc_html($item->status); ?></td>
                        <td><?php echo date('M j, Y', strtotime($item->created_at)); ?></td>
                        <td>
                            <?php if ($item->status !== 'approved'): ?>
                                <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=ft_approve_feedback&id=' . $item->id), 'ft_approve_' . $item->id); ?>" class="button">Approve</a>
                            <?php endif; ?>
                            <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=ft_delete_feedback&id=' . $item->id), 'ft_delete_' . $item->id); ?>" class="button button-danger">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
    
    public function render_display_settings() {
        ?>
        <div class="wrap">
            <h1><?php _e('Testimonials Display Settings', 'feedback-testimonials'); ?></h1>
            <form method="post" action="options.php">
                <?php settings_fields('ft_display_settings'); ?>
                <h2 class="nav-tab-wrapper">
                    <a href="#layout-settings" class="nav-tab nav-tab-active"><?php _e('Layout', 'feedback-testimonials'); ?></a>
                    <a href="#animation-settings" class="nav-tab"><?php _e('Animation', 'feedback-testimonials'); ?></a>
                </h2>
                <div id="poststuff">
                    <div id="post-body" class="metabox-holder columns-2">
                        <div id="post-body-content">
                            <div id="layout-settings" class="ft-tab-content">
                                <?php do_settings_sections('ft_display_settings'); ?>
                            </div>
                            <div id="animation-settings" class="ft-tab-content" style="display:none;">
                                <h2><?php _e('Animation Options', 'feedback-testimonials'); ?></h2>
                                <?php $options = get_option('ft_display_settings'); ?>
                                <p>
                                    <label for="ft_entrance_effect"><?php _e('Entrance Effect', 'feedback-testimonials'); ?></label>
                                    <select name="ft_display_settings[entrance_effect]" id="ft_entrance_effect">
                                        <option value="fade-in" <?php selected(isset($options['entrance_effect'])? $options['entrance_effect'] : 'fade-in', 'fade-in'); ?>><?php _e('Fade In', 'feedback-testimonials'); ?></option>
                                        <option value="slide-in" <?php selected(isset($options['entrance_effect'])? $options['entrance_effect'] : 'slide-in', 'slide-in'); ?>><?php _e('Slide In', 'feedback-testimonials'); ?></option>
                                        <option value="scale-up" <?php selected(isset($options['entrance_effect'])? $options['entrance_effect'] : 'scale-up', 'scale-up'); ?>><?php _e('Scale Up', 'feedback-testimonials'); ?></option>
                                        <option value="typewriter" <?php selected(isset($options['entrance_effect'])? $options['entrance_effect'] : 'typewriter', 'typewriter'); ?>><?php _e('Typewriter', 'feedback-testimonials'); ?></option>
                                        <option value="card-flip" <?php selected(isset($options['entrance_effect'])? $options['entrance_effect'] : 'card-flip', 'card-flip'); ?>><?php _e('Card Flip', 'feedback-testimonials'); ?></option>
                                    </select>
                                </p>
                                <p>
                                    <label for="ft_hover_effect"><?php _e('Hover Effect', 'feedback-testimonials'); ?></label>
                                    <select name="ft_display_settings[hover_effect]" id="ft_hover_effect">
                                        <option value="lift" <?php selected(isset($options['hover_effect']) ? $options['hover_effect'] : 'lift', 'lift'); ?>><?php _e('Lift', 'feedback-testimonials'); ?></option>
                                        <option value="tilt" <?php selected(isset($options['hover_effect']) ? $options['hover_effect'] : 'tilt', 'tilt'); ?>><?php _e('Tilt', 'feedback-testimonials'); ?></option>
                                        <option value="color-overlay" <?php selected(isset($options['hover_effect']) ? $options['hover_effect'] : 'color-overlay', 'color-overlay'); ?>><?php _e('Color Overlay', 'feedback-testimonials'); ?></option>
                                        <option value="border-highlight" <?php selected(isset($options['hover_effect']) ? $options['hover_effect'] : 'border-highlight', 'border-highlight'); ?>><?php _e('Border Highlight', 'feedback-testimonials'); ?></option>
                                    </select>
                                </p>
                                <p>
                                    <label for="ft_hover_border_color"><?php _e('Hover Border Color', 'feedback-testimonials'); ?></label>
                                    <input type="text" name="ft_display_settings[hover_border_color]" id="ft_hover_border_color" class="color-field" value="<?php echo esc_attr(isset($options['hover_border_color']) ? $options['hover_border_color'] : '#007bff'); ?>" />
                                </p>
                                <p>
                                    <label for="ft_hover_color_overlay_color"><?php _e('Color Overlay Color', 'feedback-testimonials'); ?></label>
                                    <input type="text" name="ft_display_settings[hover_color_overlay_color]" id="ft_hover_color_overlay_color" class="color-field" value="<?php echo esc_attr(isset($options['hover_color_overlay_color']) ? $options['hover_color_overlay_color'] : 'rgba(27, 75, 126, 0.5)'); ?>" />
                                    <small><?php _e('Choose a semi-transparent color for the hover overlay effect', 'feedback-testimonials'); ?></small>
                                </p>
                                <h2><?php _e('Testimonials Preview', 'feedback-testimonials'); ?></h2>
                                <div class="inside ft-testimonials-preview-below">
                                    <?php echo do_shortcode('[display_testimonials limit="3"]'); ?>
                                </div>
                            </div>
                        </div>
                        <div id="postbox-container-1" class="postbox-container">
                            <div class="postbox">
                                <h2><?php _e('Shortcodes', 'feedback-testimonials'); ?></h2>
                                <div class="inside ft-shortcode-section">
                                    <?php
                                    $opts = get_option('ft_display_settings');
                                    $sc = '[display_testimonials';
                                    if (!empty($opts['items_per_page'])) $sc .= ' limit="'.esc_attr($opts['items_per_page']).'"';
                                    if (!empty($opts['display_type'])) $sc .= ' type="'.esc_attr($opts['display_type']).'"';
                                    if (!empty($opts['max_height'])) $sc .= ' height="'.esc_attr($opts['max_height']).'"';
                                    if (!empty($opts['bg_color'])) $sc .= ' bg_color="'.esc_attr($opts['bg_color']).'"';
                                    if (!empty($opts['text_color'])) $sc .= ' text_color="'.esc_attr($opts['text_color']).'"';
                                    if (!empty($opts['entrance_effect'])) $sc .= ' entrance_effect="'.esc_attr($opts['entrance_effect']).'"';
                                    if (!empty($opts['hover_effect'])) $sc .= ' hover_effect="'.esc_attr($opts['hover_effect']).'"';
                                    if (!empty($opts['star_size'])) $sc .= ' star_size="'.esc_attr($opts['star_size']).'"';
                                    if (!empty($opts['rating_color'])) $sc .= ' rating_color="'.esc_attr($opts['rating_color']).'"';
                                    $sc .= ']';
                                    ?>
                                    <p>
                                        <input type="text" readonly class="large-text code ft-shortcode-input" value="[feedback_form]" id="ft_shortcode_feedback_form" />
                                        <button type="button" class="button ft-copy-shortcode-btn" data-target="#ft_shortcode_feedback_form"><?php _e('Copy', 'feedback-testimonials'); ?></button>
                                    </p>
                                    <p>
                                        <input type="text" readonly class="large-text code ft-shortcode-input" value="<?php echo esc_attr($sc); ?>" id="ft_shortcode_display_testimonials" />
                                        <button type="button" class="button ft-copy-shortcode-btn" data-target="#ft_shortcode_display_testimonials"><?php _e('Copy', 'feedback-testimonials'); ?></button>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
    
    private function render_stars($rating) {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $rating ? '★' : '☆';
        }
        return $stars;
    }
}