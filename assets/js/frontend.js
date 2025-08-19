jQuery(document).ready(function($) {
    // Set hover color overlay
    var hoverColorOverlay = ft_ajax.hover_color_overlay_color || 'rgba(0,123,255,0.5)';
    document.documentElement.style.setProperty('--ft-hover-color-overlay', hoverColorOverlay);
    // Apply dynamic colors to testimonials
    function applyDynamicColors() {
        if (ft_ajax.bg_color && ft_ajax.text_color) {
            document.documentElement.style.setProperty('--ft-bg-color', ft_ajax.bg_color);
            document.documentElement.style.setProperty('--ft-text-color', ft_ajax.text_color);
        }
    }
    applyDynamicColors();
    // Get submit button
    const submitButton = $('#ft-feedback-form button[type="submit"]');

    // Validate word count for feedback textarea
    function validateCharCount(textarea) {
        // Use character limit from localized script, fallback to 150
        const maxChars = ft_ajax.char_limit || 150;
        const text = textarea.value;
        const charCount = text.length;
        
        const charCountDisplay = textarea.parentElement.querySelector('.char-count');
        const charLimitWarning = textarea.parentElement.querySelector('#ft-char-limit-warning');
        
        var $charCount = $('.char-count');
        var $charLimitWarning = $('#ft-char-limit-warning');

        if (charCount > maxChars) {
            // Character count validation
            var currentChars = textarea.value.length;
            var remainingChars = maxChars - currentChars;
            
            $charCount.text(currentChars + '/' + maxChars + ' characters');
            
            if (currentChars > maxChars) {
                $charLimitWarning.text('Feedback exceeds ' + maxChars + ' characters').show();
                $(textarea).addClass('error');
            } else {
                $charLimitWarning.hide();
                $(textarea).removeClass('error');
            }
            
            // Truncate text to max characters
            const truncatedText = text.substring(0, maxChars);
            textarea.value = truncatedText;
            
            // Disable submit button
            submitButton.prop('disabled', true);
            submitButton.addClass('ft-button-disabled');
            
            // Auto-hide warning after 3 seconds
            setTimeout(() => {
                charLimitWarning.style.display = 'none';
            }, 3000);
        } else {
            // Update character count display
            charCountDisplay.textContent = `${charCount}/${maxChars} characters`;
            charCountDisplay.style.color = 'black';
            
            // Hide warning
            charLimitWarning.style.display = 'none';
            
            // Enable submit button
            submitButton.prop('disabled', false);
            submitButton.removeClass('ft-button-disabled');
        }
    }

    // Character limit validation for feedback textarea
    $('#ft-feedback').on('input', function() {
        validateCharCount(this);
    });

    // Character count for name input
    $('#ft-name').on('input', function() {
        var maxLength = 18;
        var currentLength = $(this).val().length;
        $('#ft-name-count').text(currentLength + ' / ' + maxLength);
        
        // Optional: Add visual feedback for approaching limit
        if (currentLength > maxLength * 0.8) {
            $('#ft-name-count').addClass('warning');
        } else {
            $('#ft-name-count').removeClass('warning');
        }
    });

    // Handle feedback form submission
    $('#ft-feedback-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var formData = form.serialize();
        var responseMessage = $('#ft-response-message');
        
        function validateForm() {
            var name = $('#ft-name').val().trim();
            var email = $('#ft-email').val().trim();
            var feedback = $('#ft-feedback').val().trim();
            var rating = $('input[name="rating"]:checked').val();

            // Name length validation
            if (name.length > 18) {
                alert('Name must be 18 characters or less');
                return false;
            }

            // Basic validation
            if (name === '' || email === '' || feedback === '' || !rating) {
                alert('Please fill in all fields');
                return false;
            }

            return true;
        }

        if (validateForm()) {
            $.ajax({
                type: 'POST',
                url: ft_ajax.ajax_url,
                data: {
                    action: 'submit_feedback',
                    nonce: ft_ajax.nonce,
                    name: $('#ft-name').val(),
                    email: $('#ft-email').val(),
                    rating: $('input[name="rating"]:checked').val(),
                    feedback: $('#ft-feedback').val()
                },
                beforeSend: function() {
                    form.find('button').prop('disabled', true).text('Submitting...');
                },
                success: function(response) {
                    if (response.success) {
                        responseMessage.removeClass('error').addClass('success').html(response.data.message).show();
                        form[0].reset();
                    } else {
                        responseMessage.removeClass('success').addClass('error').html(response.data.message).show();
                    }
                },
                error: function() {
                    responseMessage.removeClass('success').addClass('error').html('An error occurred. Please try again.').show();
                },
                complete: function() {
                    form.find('button').prop('disabled', false).text('Submit Feedback');
                }
            });
        }
    });
    
    // Continuous slider for testimonials
    $('.ft-testimonials.ft-slider').each(function() {
        var $slider = $(this);
        var $track = $('<div class="ft-slider-track"></div>');
        
        // Wrap slider items in track
        $slider.children('.ft-testimonial-item').wrapAll($track);
        
        // Duplicate track content for seamless sliding
        var $sliderTrack = $slider.find('.ft-slider-track');
        $sliderTrack.append($sliderTrack.children().clone());
        
        // Pause animation on hover
        $slider.on('mouseenter', function() {
            $sliderTrack.css('animation-play-state', 'paused');
        }).on('mouseleave', function() {
            $sliderTrack.css('animation-play-state', 'running');
        });
    });

});

