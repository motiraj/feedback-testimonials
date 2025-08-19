jQuery(document).ready(function($) {
    // Initialize color picker
    $('.color-field').wpColorPicker();
    
    // Handle feedback approval/deletion via admin-post.php
    $(document).on('click', '.button-danger', function(e) {
        if (!confirm('Are you sure you want to delete this feedback?')) {
            e.preventDefault();
        }
    });
    
    // Copy shortcode to clipboard
    $(document).on('click', '.ft-copy-shortcode-btn', function() {
        var target = $(this).data('target'),
            $input = $(target);
        if (!$input.length) return;
        var text = $input.val();
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Shortcode copied to clipboard');
            }).catch(function() {
                alert('Failed to copy shortcode');
            });
        } else {
            $input.select();
            document.execCommand('copy');
            alert('Shortcode copied to clipboard');
        }
    });
    
    // Live preview update on settings change
    function refreshPreview() {
        var $preview = $('.ft-testimonials-preview-below');
        if (!$preview.length) return;
        // Colors
        var bg = $('input[name="ft_display_settings[bg_color]"]').val();
        var text = $('input[name="ft_display_settings[text_color]"]').val();
        $preview.find('.ft-testimonial-item').css({ 'background-color': bg, 'color': text });
        // Author
        var aSize = $('input[name="ft_display_settings[author_font_size]"]').val();
        var aColor = $('input[name="ft_display_settings[author_text_color]"]').val();
        $preview.find('.ft-testimonial-author').css({ 'font-size': aSize + 'px', 'color': aColor });
        // Feedback
        var fSize = $('input[name="ft_display_settings[feedback_font_size]"]').val();
        var fColor = $('input[name="ft_display_settings[feedback_text_color]"]').val();
        $preview.find('.ft-testimonial-content').css({ 'font-size': fSize + 'px', 'color': fColor });
        // Photo shape
        var shape = $('select[name="ft_display_settings[photo_shape]"]').val();
        $preview.find('.ft-testimonial-avatar').each(function() {
            var $img = $(this);
            $img.removeClass(function(i, cn) { return (cn.match(/(?:^|\s)ft-photo-shape-\S+/g) || []).join(' '); });
            $img.addClass('ft-photo-shape-' + shape);
        });
        // Entrance effect
        var entrance = $('select[name="ft_display_settings[entrance_effect]"]').val();
        $preview.find('.ft-testimonial-item').css('animation', 'ft-' + entrance + ' 0.7s ease-out both');
        // Hover effect class
        var hover = $('select[name="ft_display_settings[hover_effect]"]').val();
        $preview.removeClass('ft-hover-lift ft-hover-tilt ft-hover-color-overlay ft-hover-border-highlight')
               .addClass('ft-hover-' + hover);
    }
    // Bind to all settings fields
    $(document).on('input change', 'input[name^="ft_display_settings"], select[name^="ft_display_settings"]', refreshPreview);
    // Initial call
    refreshPreview();
    // Settings tabs switch
    $(document).on('click', '.nav-tab-wrapper a', function(e) {
        e.preventDefault();
        var $tab = $(this);
        var target = $tab.attr('href');
        // Activate tab
        $tab.closest('.nav-tab-wrapper').find('a').removeClass('nav-tab-active');
        $tab.addClass('nav-tab-active');
        // Show corresponding content
        $('.ft-tab-content').hide();
        $(target).show();
    });
});