<?php
if (!defined('ABSPATH')) exit;

function cpr_sanitize($data){
    return sanitize_text_field($data);
}

// small helper to show stars
function cpr_get_stars($n){
    $n = intval($n);
    $out = '';
    for($i=1;$i<=5;$i++){
        $out .= ($i <= $n) ? '<span class="cpr-star">&#9733;</span>' : '<span class="cpr-star">&#9734;</span>';
    }
    return $out;
}
