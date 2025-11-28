<?php
if (!defined('ABSPATH')) exit;

$product_id = get_the_ID();
$age_options = array('18-25','26-35','36-45','46-60','60+');
?>

<div class="cpr-form" id="cpr-form">
    <!-- Product Title and Image -->
    <div class="cpr-product-info">
        <?php if(has_post_thumbnail($product_id)): ?>
            <div class="cpr-product-image">
                <img src="<?php echo get_the_post_thumbnail_url($product_id, 'medium'); ?>" alt="<?php echo esc_attr(get_the_title($product_id)); ?>">
            </div>
        <?php endif; ?>
        <h2 class="cpr-product-title"><?php echo esc_html(get_the_title($product_id)); ?></h2>
    </div>

    <h3>Write a Review</h3>

    <?php if(isset($_POST['cpr_name']) && !empty($_POST['cpr_name'])): ?>
        <div class="cpr-success-msg">🎉 Thank you! Your review has been submitted for approval.</div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
        <?php wp_nonce_field('cpr_submit', '_cpr_nonce'); ?>
        <input type="hidden" name="action" value="cpr_submit_review" />
        <input type="hidden" name="cpr_product_id" value="<?php echo esc_attr($product_id); ?>" />

        <label>Name*</label>
        <input type="text" name="cpr_name" required />

        <label>Email*</label>
        <input type="email" name="cpr_email" required />

        <label>Age Range</label>
        <select name="cpr_age">
            <?php foreach($age_options as $opt): ?>
                <option value="<?php echo esc_attr($opt); ?>"><?php echo esc_html($opt); ?></option>
            <?php endforeach; ?>
        </select>

        <label>Review Title</label>
        <input type="text" name="cpr_title" />

        <label>Review Text*</label>
        <textarea name="cpr_text" rows="5" required></textarea>

        <div class="cpr-rating-field">
            <label>Rating:</label>
            <div class="cpr-stars">
                <?php for($i=5; $i>=1; $i--): ?>
                    <input type="radio" id="star<?php echo $i; ?>" name="cpr_rating" value="<?php echo $i; ?>" <?php echo (isset($_POST['cpr_rating']) && $_POST['cpr_rating']==$i) ? 'checked' : ''; ?> required />
                    <label for="star<?php echo $i; ?>" title="<?php echo $i; ?> stars">
                        <?php echo str_repeat('★', $i); ?>
                    </label>
                <?php endfor; ?>
            </div>
        </div>

        <label>Upload File (JPG/PNG/PDF)</label>
        <input type="file" name="cpr_file" accept=".jpg,.jpeg,.png,.pdf" />

        <label class="cpr-checkbox">
            <input type="checkbox" name="cpr_agree" required>
            <span class="cpr-checkmark"></span>
            By continuing you agree to JOURIE'S Terms and Conditions
        </label>        

        <button class="cpr-btn" type="submit">Agree & Submit</button>
    </form>
</div>
