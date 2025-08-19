<div class="ft-feedback-form">
    <h3>Leave Your Feedback</h3>
    <form id="ft-feedback-form">
        <div class="form-group">
            <label for="ft-name">Your Name <small>(max 18 characters)</small></label>
            <input type="text" id="ft-name" name="name" maxlength="18" required>
            <small id="ft-name-count" class="character-count">0 / 18</small>
        </div>
        
        <div class="form-group">
            <label for="ft-email">Your Email</label>
            <input type="email" id="ft-email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Rating</label>
            <div class="ft-rating">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" id="ft-star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php echo $i === 5 ? 'checked' : ''; ?>>
                    <label for="ft-star<?php echo $i; ?>">★</label>
                <?php endfor; ?>
            </div>
        </div>
        
        <div class="form-group">
            <label for="ft-feedback">Your Feedback</label>
            <textarea id="ft-feedback" name="feedback" rows="4" required></textarea>
            <div class="char-count">0/150 characters</div>
            <div id="ft-char-limit-warning" class="ft-warning" style="color: red; display: none;"></div>
        </div>
        
        <button type="submit" class="ft-submit-btn">Submit Feedback</button>
    </form>
    
    <div id="ft-response-message"></div>
</div>