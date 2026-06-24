<?php 
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
add_action('init','create_auth_user_table');
function create_auth_user_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'ovation_authUser';
    
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        username varchar(100) NOT NULL,
        password varchar(255) NOT NULL,
        ip_address varchar(45) DEFAULT NULL,
        token varchar(255) NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
function update_auth_user($username, $password, $ip) {
    global $wpdb;
    $table = $wpdb->prefix . 'ovation_authUser';

    $token = bin2hex(random_bytes(16)); // Generate token
    $hashed_password = wp_hash_password($password);

    $wpdb->insert($table, [
        'username'   => $username,
        'password'   => $hashed_password,
        'ip_address' => $ip,
        'token'      => $token,
    ]);

    return $token;
}
function restapi_permission_callback(WP_REST_Request $request) {
    global $wpdb;
    $table = $wpdb->prefix . 'ovation_authUser';

    $headers = $request->get_headers();
    $token = isset($headers['authorization'][0]) ? trim(str_replace('Bearer', '', $headers['authorization'][0])) : '';
    $ip = $_SERVER['REMOTE_ADDR'];

    if (!$token) {
        return new WP_Error('unauthorized', 'No token provided', ['status' => 403]);
    }

    $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE token = %s", $token));

    if (!$user || $user->ip_address !== $ip) {
        return new WP_Error('unauthorized', 'Invalid token or IP mismatch', ['status' => 403]);
    }

    return true;
}
function is_ip_blocked_by_wordfence($ip = '') {
    if (!function_exists('wfBlock')) {
        return false; // Wordfence not active
    }

    if (empty($ip)) {
        $ip = wfUtils::getIP();
    }

    // Load the wfBlock class
    if (class_exists('wfBlock')) {
        $blockStatus = wfBlock::isBlocked($ip);
        return $blockStatus;
    }

    return false;
}
