<?php
function ft_create_feedback_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feedback_testimonials';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        rating tinyint(1) NOT NULL,
        feedback text NOT NULL,
        status varchar(20) DEFAULT 'pending',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    
    // Set default options
    if (!get_option('ft_display_settings')) {
        update_option('ft_display_settings', array(
            'display_type' => 'grid',
            'max_height' => '300px',
            'bg_color' => '#f8f9fa',
            'text_color' => '#333333',
            'items_per_page' => 6,
            'show_ratings' => true
        ));
    }
}

function ft_save_feedback($data) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feedback_testimonials';
    
    return $wpdb->insert($table_name, $data);
}

function ft_get_approved_testimonials($limit = -1) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feedback_testimonials';
    
    $query = "SELECT * FROM $table_name WHERE status = 'approved' ORDER BY created_at DESC";
    
    if ($limit > 0) {
        $query .= " LIMIT $limit";
    }
    
    return $wpdb->get_results($query);
}

function ft_get_all_feedback() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feedback_testimonials';
    return $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
}

function ft_update_feedback_status($id, $status) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feedback_testimonials';
    
    return $wpdb->update(
        $table_name,
        array('status' => $status),
        array('id' => $id)
    );
}

/**
 * Delete a feedback entry by ID.
 */
function ft_delete_feedback($id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'feedback_testimonials';
    return $wpdb->delete($table_name, array('id' => $id));
}