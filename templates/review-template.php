<?php if (!defined('ABSPATH')) exit; ?>
<div class="cpr-reviews-wrap">
    <h3>Reviews</h3>
    
    <?php 
    $total_reviews = !empty($results) ? count($results) : 0;
    $sum = 0;
    if(!empty($results)){
        foreach($results as $r){ $sum += intval($r->rating); }
        $avg_rating = round($sum / $total_reviews, 1);
    } else {
        $avg_rating = 0;
    }
    ?>

    <div class="cpr-summary-box">
        <span class="cpr-summary-stars">
            <?php echo cpr_get_stars($avg_rating); ?>
        </span>
        <span class="cpr-summary-text">
            (<?php echo $total_reviews; ?> Reviews)
        </span>
    </div>

    <?php if(!empty($results)): ?>

        <?php 
        $available_ratings = [];
        $available_ages = [];
        foreach($results as $r){
            $rate = intval($r->rating);
            $available_ratings[$rate] = true;
            if(!empty($r->age_range)){
                $available_ages[$r->age_range] = true;
            }
        }
        ?>

        <form method="get" class="cpr-filter-form">
            <div>
                <input type="text" name="cpr_search" placeholder="Search reviews..." 
                value="<?php echo isset($_GET['cpr_search']) ? esc_attr($_GET['cpr_search']) : ''; ?>">
            </div>

            <div>
                <select name="cpr_rating">
                    <option value="" <?php echo empty($_GET['cpr_rating']) ? 'selected' : ''; ?>>All Ratings</option>
                    <?php for($i = 5; $i >= 1; $i--): ?>
                        <?php if(isset($available_ratings[$i])): ?>
                            <option value="<?php echo $i; ?>" <?php echo (isset($_GET['cpr_rating']) && $_GET['cpr_rating']==(string)$i) ? 'selected' : ''; ?>>
                                ⭐ <?php echo $i; ?> Stars
                            </option>
                        <?php endif; ?>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <select name="cpr_age">
                    <option value="" <?php echo empty($_GET['cpr_age']) ? 'selected' : ''; ?>>All Ages</option>
                    <?php foreach($available_ages as $age => $v): ?>
                        <option value="<?php echo esc_attr($age); ?>" 
                            <?php echo (isset($_GET['cpr_age']) && $_GET['cpr_age']==$age) ? 'selected' : ''; ?>>
                            <?php echo esc_html($age); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit">Filter</button>
        </form>

    <?php endif; ?>

    <?php if(empty($results)): ?>
        <p>No reviews yet.</p>

    <?php else: ?>
        <?php foreach($results as $r): ?>
            <div class="cpr-review">

                <div class="main-review-div">
                    <div class="image-and-name">
                        <div>
                        <?php if(!empty($r->file)): ?>
                            <div class="cpr-review-attachment">
                                <?php 
                                    $ext = strtolower(pathinfo($r->file, PATHINFO_EXTENSION));
                                    if(in_array($ext, ['jpg','jpeg','png','gif'])): ?>
                                        <a href="<?php echo esc_url($r->file); ?>" target="_blank">
                                            <img src="<?php echo esc_url($r->file); ?>" alt="Review Image" class="cpr-review-image" />
                                        </a>
                                    <?php elseif($ext == 'pdf'): ?>
                                        <a href="<?php echo esc_url($r->file); ?>" target="_blank" class="cpr-pdf-link">📄 View PDF</a>
                                    <?php else: ?>
                                        <a href="<?php echo esc_url($r->file); ?>" target="_blank">View File</a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        </div>

                        <div>
                            <strong><?php echo esc_html($r->name); ?></strong>
                        </div>
                    </div>

                    <?php if($r->verified): ?><span class="cpr-badge">Verified Buyer</span><?php endif;  ?>
                    <div class="verified-buyer">
                        <p>Verified Buyer</p> <iconview class="verified-icon">&#10003</iconview>
                    </div>
                    <div class="age-reange-and-title">
                        <div><p>Age Range</p></div>
                        <div><em><?php echo esc_html($r->age_range); ?></em> </div>
                    </div>
                </div>

                <div class="review-title-name">
                    <div class="main-div-review-date">
                        <div><?php echo cpr_get_stars($r->rating); ?></div>
                        <div class="class-end-time">
                            <span class="cpr-date"><?php echo esc_html( date_i18n( 'd M Y', strtotime($r->date) ) ); ?></span>
                        </div>
                    </div>
                    <div class="show-review-name">
                        <h6><?php echo esc_html($r->review_title); ?></h6>
                        <p><?php echo esc_html($r->review_text); ?></p>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
