<?php
if (!defined('ABSPATH')) exit;

// ===== MENU ===== //
add_action('admin_menu', 'cpr_admin_menu');
function cpr_admin_menu(){
    add_menu_page(
        'Reviews', 
        'Reviews', 
        'manage_options', 
        'cpr_reviews', 
        'cpr_admin_page', 
        'dashicons-testimonial', 
        56
    );
}

// ===== ADMIN PAGE ===== //
function cpr_admin_page(){

    // ==== Permission Check ===== //
    if( ! current_user_can('manage_options') ){
        wp_die(__('You do not have permission to access this page.'));
    }

    global $wpdb;
    $table = $wpdb->prefix . 'custom_reviews';

    // ====== Handle Actions ====== //
    if (
        isset($_POST['cpr_action'], $_POST['review_id']) &&
        in_array($_POST['cpr_action'], array('approve','reject','delete'), true)
    ) {
        if( ! wp_verify_nonce( $_POST['cpr_admin_nonce'], 'cpr_admin_action' ) ) {
            wp_die('Security check failed');
        }

        $id = intval($_POST['review_id']);
        $action = sanitize_text_field($_POST['cpr_action']);

        if($action === 'approve'){
            $wpdb->update($table, array('status'=>'approved'), array('id'=>$id));
        } elseif($action === 'reject'){
            $wpdb->update($table, array('status'=>'rejected'), array('id'=>$id));
        } elseif($action === 'delete'){
            $wpdb->delete($table, array('id'=>$id));
        }

        wp_redirect( admin_url('admin.php?page=cpr_reviews') );
        exit;
    }

    // ========= FILTERS ========= //
    $where = "WHERE 1=1";
    $search_rating = isset($_GET['rating']) ? intval($_GET['rating']) : "";
    $search_status = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : "";

    if($search_rating){
        $where .= " AND rating = '{$search_rating}'";
    }
    if(in_array($search_status, array('approved','rejected','pending'))){
        $where .= " AND status = '{$search_status}'";
    }

    $reviews = $wpdb->get_results( "SELECT * FROM {$table} {$where} ORDER BY date DESC" );

    // ======= CSS ======= //
    echo '<style>

    .cpr-filter-bar {
        margin-top:15px; padding:10px; background:#fff; border:1px solid #ccc;
        display:flex; gap:10px; align-items:center;
    }
        .cpr-filter-bar select, .cpr-filter-bar button, .cpr-filter-bar a {
            padding: 2px 26px;
            font-size: 13px;
        }

    .cpr-admin-table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff;
        font-size:14px; box-shadow:0 1px 4px rgba(0,0,0,0.06);
    }
    .cpr-admin-table th { background:#0073aa; color:#fff; padding:10px 8px; text-align:center; font-weight:600; }
    .cpr-admin-table td { padding:10px 8px; border-bottom:1px solid #eee; vertical-align:middle; text-align:center; word-break: break-word; }
    .cpr-admin-table td.left { text-align:left; }
    .cpr-admin-table tr:hover { background:#f7fbff; }

    .cpr-actions form { display:flex; gap:5px; justify-content:center; }

    .cpr-actions .button {
        padding:6px 12px !important;
        font-size:13px;
        border-radius:4px;
        font-weight:600;
        cursor:pointer;
    }

    .cpr-actions .button-primary {
        background:#1b9a52 !important;
        border-color:#1b9a52 !important;
    }

    .cpr-actions .button-danger {
        background:#d63031 !important;
        border-color:#d63031 !important;
        color:#fff !important;
    }

    .cpr-status {
        padding:4px 8px;
        border-radius:3px;
        font-weight:600;
        color:#fff;
    }
    .cpr-status.approved { background:#1b9a52; }
    .cpr-status.rejected { background:#d63031; }
    .cpr-status.pending { background:#f39c12; }

    </style>';

    echo '<div class="wrap"><h1>Reviews Manager</h1>';

    // ===== FILTER BAR ===== //
    echo '<form method="get" class="cpr-filter-bar">
            <input type="hidden" name="page" value="cpr_reviews">

            <strong>Filter:</strong>

            <select name="rating">
                <option value="">All Ratings</option>';
                for($i=5; $i>=1; $i--){
                    echo '<option value="'.$i.'" '.selected($search_rating,$i,false).'>'.$i.' Stars</option>';
                }
    echo '  </select>

            <select name="status">
                <option value="">All Status</option>
                <option value="approved" '.selected($search_status,'approved',false).'>Approved</option>
                <option value="rejected" '.selected($search_status,'rejected',false).'>Rejected</option>
                <option value="pending" '.selected($search_status,'pending',false).'>Pending</option>
            </select>

            <button class="button">Apply</button>
            <a href="'.admin_url('admin.php?page=cpr_reviews').'" class="button">Clear</a>
        </form>';

    // ===== TABLE OUTPUT ===== //
    echo '<table class="cpr-admin-table"><thead><tr>
        <th>ID</th><th>Product ID</th><th>Product Name</th><th>Name</th><th>Title</th><th>Text</th><th>Email</th><th>Rating</th><th>Status</th><th>Date</th><th>Actions</th>
    </tr></thead><tbody>';

    if(!empty($reviews)){
        foreach($reviews as $r){
            echo '<tr>';
            echo '<td>'.$r->id.'</td>';
            echo '<td>'.$r->product_id.'</td>';
            echo '<td>'.esc_html(get_the_title($r->product_id)).'</td>';
            echo '<td>'.$r->name.'</td>';
            echo '<td>'.$r->review_title.'</td>';

            $short = wp_trim_words(wp_strip_all_tags($r->review_text), 50, '...');
            echo '<td class="left">'.esc_html($short).'</td>';

            echo '<td>'.$r->email.'</td>';
            echo '<td>'.$r->rating.'</td>';

            echo '<td><span class="cpr-status '.esc_attr($r->status).'">'.ucfirst($r->status).'</span></td>';

            echo '<td>'.date_i18n("d M Y H:i", strtotime($r->date)).'</td>';

            // ----- ACTION BUTTONS ----- //
            echo '<td class="cpr-actions">';
                echo '<form method="post">';
                wp_nonce_field('cpr_admin_action','cpr_admin_nonce');
                echo '<input type="hidden" name="review_id" value="'.$r->id.'"/>';

                echo '<button type="submit" name="cpr_action" value="approve" class="button button-primary">Approve</button>';
                echo '<button type="submit" name="cpr_action" value="reject" class="button">Reject</button>';
                echo '<button type="submit" name="cpr_action" value="delete" class="button button-danger" onclick="return confirm(\'Delete this?\');">Delete</button>';

                echo '</form>';
            echo '</td></tr>';
        }
    } else {
        echo '<tr><td colspan="11">No reviews found.</td></tr>';
    }

    echo '</tbody></table></div>';
}
