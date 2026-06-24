<?php 
add_filter('woocommerce_get_endpoint_url', 'custom_my_account_endpoint_url', 10, 4);
function custom_my_account_endpoint_url($url, $endpoint, $value, $permalink) {
       
        $current_user = wp_get_current_user();
        $roles = $current_user->roles;

        global $wpdb; 
         $sql = "SELECT post_id FROM {$wpdb->prefix}postmeta WHERE meta_key Like '_user_role' AND meta_value LIKE '{$roles[0]}'";
       
        $result = $wpdb->get_results($sql,ARRAY_A)[0];
        //return json_encode($result);
       
        if (!empty($result)) {
            $page_id = $result['post_id'];
            $route = parse_url(get_permalink($page_id))['path'];
        }else{
            $route = "/my-account/";
        }
        /*
        if (current_user_can('service_user')) {
            $route = "/my-account-service";
        }elseif (current_user_can('product_user')) {
            $route = "/my-account-product";
        }elseif (current_user_can('credit_card_user')) {
            $route = "/my-account-ccard";
        }*/
        
        if ('orders' === $endpoint) {
            $url = site_url($route.'orders/');
        }
        if ('edit-address' === $endpoint) {
            $url = site_url($route.'edit-address/');
        }
        if ('edit-address' === $endpoint ){
            $url = site_url($route.'edit-address/');
            if('billing' === $value || 'shipping' === $value){
                $url = $url.$value;
            }
        }
        if ('edit-account' === $endpoint) {
            $url = site_url($route.'edit-account/');
        }
        if ('customer-logout' === $endpoint) {
            $url = site_url($route.'customer-logout/');
        }
        if ('view-order' === $endpoint) {
            $url = site_url($route.'view-order/'.$value);
        }
    return $url;
}
add_filter('woocommerce_login_redirect', 'custom_my_account_redirect', 10, 2);
function custom_my_account_redirect($redirect, $user) {
    //$current_user = wp_get_current_user();
    $roles = $user->roles;

    global $wpdb; 
     $sql = "SELECT post_id FROM {$wpdb->prefix}postmeta WHERE meta_key Like '_user_role' AND meta_value LIKE '{$roles[0]}'";
   
    $result = $wpdb->get_results($sql,ARRAY_A)[0];
    //return json_encode($result);
   
    if (!empty($result)) {
        $page_id = $result['post_id'];
        $route = parse_url(get_permalink($page_id))['path'];
        return site_url($route);
    }
   /* // Get the user's roles
    $user_roles = $user->roles;
   
    // Redirect based on role
    if (in_array('service_user', $user_roles)) {
        return site_url('/my-account-service/'); 
    } elseif (in_array('product_user', $user_roles)) {
        return site_url('/my-account-product/'); 
    }elseif (in_array('credit_card_user', $user_roles)) {
        return site_url('/my-account-ccard/'); 
    }*/

    return $redirect;
}
add_action('template_redirect', 'restrict_page_access');
function restrict_page_access() {
    global $wpdb; 
    $sql = "SELECT post_id,meta_value as role FROM {$wpdb->prefix}postmeta WHERE meta_key Like '_user_role'";
    $results = $wpdb->get_results($sql,ARRAY_A);
 
    foreach($results as $row){
        $page_id = $row['post_id'];
        $role = $row['role'];
        $page_slug = get_post($page_id)->post_name;
        if (is_page($page_id) && !current_user_can($role)) {
            wp_redirect(site_url('/my-account/')); // Redirect non-customers
            exit;
        }
    }
/*
    if (is_page('my-account-service') && !current_user_can('service_user')) {
        wp_redirect(site_url('/my-account/')); // Redirect non-customers
        exit;
    }

    if (is_page('my-account-product') && !current_user_can('product_user')) {
        wp_redirect(site_url('/my-account/')); // Redirect non-vendors
        exit;
    }
    if (is_page('my-account-ccard') && !current_user_can('credit_card_user')) {
        wp_redirect(site_url('/my-account/')); // Redirect non-vendors
        exit;
    }*/
    /*
    *
    */
     // Ensure we are on a product details page
     if (is_product()) {
      
        global $post;

        // Get the product ID
         $product_id = $post->ID;

        // Get the roles allowed for the product from the '_members_access_roles' meta field
        $allowed_roles = get_post_meta($product_id, '_members_access_role');
     
        // If no roles are set, let the user access the page (or handle as you wish)
        if (empty($allowed_roles)) {
            wp_redirect(site_url('/my-account/')); 
        }
       
        // Get the current user's role(s)
        $current_user = wp_get_current_user();
        $user_roles = $current_user->roles;

        $allow_role_exist = array_intersect($allowed_roles, $user_roles);
        $has_access = false;
        // Check if there are common values
        if (!empty($allow_role_exist)) {
            $has_access = true;
        } 
      

        // If the user doesn't have access, redirect them to a different page
        if (!$has_access) {
            wp_redirect(site_url('/my-account/')); // Redirect to the homepage, you can change this to any URL
            exit;
        }
    }
}
add_action('wp','myaccount_redirect');
function myaccount_redirect(){
    if(is_page(11)){

        global $wpdb; 
        $sql = "SELECT post_id,meta_value as role FROM {$wpdb->prefix}postmeta WHERE meta_key Like '_user_role'";
        $results = $wpdb->get_results($sql,ARRAY_A);

        foreach($results as $row){
            $page_id = $row['post_id'];
            $role = $row['role'];
            $page_slug = get_post($page_id)->post_name;
            if (current_user_can($role)) {
                wp_redirect(site_url('/'.$page_slug.'/')); // Redirect non-customers
                exit;
            }
        }
        /*
        if (current_user_can('service_user')) {
            wp_redirect(site_url('/my-account-service/')); // Redirect non-customers
            exit;
        }
    
        if (current_user_can('product_user')) {
            wp_redirect(site_url('/my-account-product/')); // Redirect non-vendors
            exit;
        }
        if (current_user_can('credit_card_user')) {
            wp_redirect(site_url('/my-account-ccard/')); // Redirect non-vendors
            exit;
        }*/
    }
}
/*
*@@@@@@@@@@@@@@@@@@@@@@@@@
*/
// Register the meta field programmatically
function secure_register_user_role_meta_field() {
    register_meta('post', '_user_role', [
        'type'         => 'string',
        'description'  => 'User role associated with this page',
        'single'       => true,
        'show_in_rest' => false, // Disable REST API exposure
        'auth_callback' => function() {
            return current_user_can('edit_pages');
        },
        'sanitize_callback' => 'sanitize_text_field', // Sanitization callback
    ]);
}
add_action('init', 'secure_register_user_role_meta_field');

// Add the meta box to the page post type
function secure_add_user_role_meta_box() {
    add_meta_box(
        'secure_user_role_meta_box',
        'User Role Selector',
        'secure_render_user_role_meta_box',
        'page',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'secure_add_user_role_meta_box');

// Render the meta box
function secure_render_user_role_meta_box($post) {
    // Retrieve the current value securely
    $selected_role = get_post_meta($post->ID, '_user_role', true);

    // Get all user roles
    global $wp_roles;
    $roles = $wp_roles->roles;

    // Add nonce for security
    wp_nonce_field('secure_save_user_role_meta_box', 'secure_user_role_meta_box_nonce');

    echo '<label for="user_role_field">Select User Role:</label>';
    echo '<select id="user_role_field" name="user_role_field">';
    echo '<option value="">-- Select Role --</option>';
    foreach ($roles as $role_key => $role_data) {
        echo '<option value="' . esc_attr($role_key) . '" ' . selected($selected_role, $role_key, false) . '>' . esc_html($role_data['name']) . '</option>';
    }
    echo '</select>';
}

// Save the meta field securely
function secure_save_user_role_meta_box($post_id) {
    // Verify the nonce
    if (!isset($_POST['secure_user_role_meta_box_nonce']) || 
        !wp_verify_nonce($_POST['secure_user_role_meta_box_nonce'], 'secure_save_user_role_meta_box')) {
        return;
    }

    // Prevent autosave overwrites
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user permissions
    if (!current_user_can('edit_page', $post_id)) {
        return;
    }

    // Save or delete the meta field value
    if (isset($_POST['user_role_field'])) {
        $user_role = sanitize_text_field($_POST['user_role_field']);
        if (!empty($user_role)) {
            update_post_meta($post_id, '_user_role', $user_role);
        } else {
            delete_post_meta($post_id, '_user_role');
        }
    }
}
add_action('save_post', 'secure_save_user_role_meta_box');


?>