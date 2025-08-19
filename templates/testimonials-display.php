<?php
$max_width = isset($default_settings['testimonials_max_width']) ? intval($default_settings['testimonials_max_width']) : 1200;
$max_width_class = $max_width ? 'ft-max-width' : '';
$max_width_style = $max_width ? 'style="--testimonials-max-width: ' . esc_attr($max_width) . 'px;"' : '';
?>
<?php if ($display_type === 'slider-two-rows'): ?>
    <div class="ft-testimonials ft-slider-two-rows <?php echo esc_attr($max_width_class); ?>" <?php echo $max_width_style; ?>>
        <?php 
        // Split testimonials into two groups
        $total_testimonials = count($testimonials);
        $mid_point = ceil($total_testimonials / 2);
        $first_row_testimonials = array_slice($testimonials, 0, $mid_point);
        $second_row_testimonials = array_slice($testimonials, $mid_point);
        ?>
        <div class="ft-slider-track">
            <?php foreach ($first_row_testimonials as $testimonial): ?>
                <?php 
                $hover_effect = isset($default_settings['hover_effect']) ? $default_settings['hover_effect'] : 'lift';
                $hover_border_color = isset($default_settings['hover_border_color']) ? $default_settings['hover_border_color'] : '#007bff';
                $hover_class = $hover_effect !== 'none' ? 'ft-hover-' . esc_attr($hover_effect) : '';
                ?>
                <div class="ft-testimonial-item <?php echo $hover_class; ?>" <?php echo $hover_effect === 'border-highlight' ? 'style="--hover-border-color: ' . esc_attr($hover_border_color) . ';"' : ''; ?>>
                    <?php echo get_avatar($testimonial->email, 80, '', '', array('class' => 'ft-testimonial-avatar')); ?>
                    <span class="ft-testimonial-author"><?php echo esc_html($testimonial->name); ?></span>
                    <div class="ft-testimonial-content">
                        <?php echo wpautop(esc_html($testimonial->feedback)); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="ft-slider-track">
            <?php foreach ($second_row_testimonials as $testimonial): ?>
                <?php 
                $hover_effect = isset($default_settings['hover_effect']) ? $default_settings['hover_effect'] : 'lift';
                $hover_border_color = isset($default_settings['hover_border_color']) ? $default_settings['hover_border_color'] : '#007bff';
                $hover_class = $hover_effect !== 'none' ? 'ft-hover-' . esc_attr($hover_effect) : '';
                ?>
                <div class="ft-testimonial-item <?php echo $hover_class; ?>" <?php echo $hover_effect === 'border-highlight' ? 'style="--hover-border-color: ' . esc_attr($hover_border_color) . ';"' : ''; ?>>
                    <?php echo get_avatar($testimonial->email, 80, '', '', array('class' => 'ft-testimonial-avatar')); ?>
                    <span class="ft-testimonial-author"><?php echo esc_html($testimonial->name); ?></span>
                    <div class="ft-testimonial-content">
                        <?php echo wpautop(esc_html($testimonial->feedback)); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="ft-testimonials ft-<?php echo esc_attr($display_type); ?> <?php echo esc_attr($max_width_class); ?>" <?php echo $max_width_style; ?>>
        <?php if (empty($testimonials)): ?>
            <p>No testimonials to display.</p>
        <?php else: ?>
            <?php foreach ($testimonials as $testimonial): ?>
                <?php 
                    $hover_effect = isset($default_settings['hover_effect']) ? $default_settings['hover_effect'] : 'lift';
                    $hover_border_color = isset($default_settings['hover_border_color']) ? $default_settings['hover_border_color'] : '#007bff';
                    $hover_class = $hover_effect !== 'none' ? 'ft-hover-' . esc_attr($hover_effect) : '';
                ?>
                <div class="ft-testimonial-item <?php echo $hover_class; ?>" <?php echo $hover_effect === 'border-highlight' ? 'style="--hover-border-color: ' . esc_attr($hover_border_color) . ';"' : ''; ?>>
                    <?php
                        $photo_align = isset($default_settings['photo_alignment']) ? $default_settings['photo_alignment'] : 'center';
                        $name_align = isset($default_settings['name_alignment']) ? $default_settings['name_alignment'] : 'center';
                        $feedback_align = isset($default_settings['feedback_alignment']) ? $default_settings['feedback_alignment'] : 'center';
                    ?>
                    <?php echo get_avatar($testimonial->email, 80, '', '', array('class' => 'ft-testimonial-avatar ft-photo-shape-' . esc_attr($photo_shape) . ' ft-photo-align-' . esc_attr($photo_align))); ?>
                    <span class="ft-testimonial-author ft-name-align-<?php echo esc_attr($name_align); ?>"><?php echo esc_html($testimonial->name); ?></span>
                    <div class="ft-testimonial-content ft-feedback-align-<?php echo esc_attr($feedback_align); ?>">
                        <?php echo wpautop(esc_html($testimonial->feedback)); ?>
                    </div>
                    <?php if ($show_ratings): ?>
                        <?php
                            $rating_val = intval($testimonial->rating);
                            switch ($rating_val) {
                                case 1: $rating_color = '#ff4d4d'; break;
                                case 2: $rating_color = '#ff944d'; break;
                                case 3: $rating_color = '#ffc107'; break;
                                case 4: $rating_color = '#8bc34a'; break;
                                case 5: $rating_color = '#4caf50'; break;
                                default: $rating_color = '#ffc107'; break;
                            }
                        ?>
                        <?php $rating_align = isset($default_settings['rating_alignment']) ? $default_settings['rating_alignment'] : 'center'; ?>
                        <div class="ft-testimonial-rating ft-rating-align-<?php echo esc_attr($rating_align); ?>" style="color: <?php echo esc_attr($rating_color); ?>;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="ft-star <?php echo $i <= $testimonial->rating ? 'filled' : ''; ?>">★</span>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
<?php endif; ?>