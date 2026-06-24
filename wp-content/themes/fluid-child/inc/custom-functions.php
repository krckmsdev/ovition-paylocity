<?php 



add_filter('use_block_editor_for_post', '__return_false');
add_filter('use_widgets_block_editor', '__return_false');
/*
*@ Login Logout Button
*/
add_filter('wp_nav_menu_items', 'add_login_logout_link', 10, 2);
function add_login_logout_link($items, $args) {
    if ($args->theme_location == 'main-navigation'  || $args->theme_location == 'mobile-navigation') { 
        if (is_user_logged_in()) {
            //$logout_url = wp_logout_url(home_url());

            $my_account_url = wc_get_page_permalink('myaccount');
            $logout_url = wp_logout_url($my_account_url);
           
            $items .= '<li class="menu-item"><a href="/my-requests"><span class="item_outer"><span class="item_text">My Requests</span></span></a></li><li class="menu-item"><a href="' . esc_url($logout_url) . '"><span class="item_outer"><span class="item_text">Logout</span></span></a></li>';
            
        } else {
            //$login_url = wp_login_url(home_url()); 
           /* 
		   $login_url = '/my-account'; 
            $items .= '<li class="menu-item"><a href="' . esc_url($login_url) . '"><span class="item_outer"><span class="item_text">Login</span></span></a></li>';
			*/
        }
    }
    return $items;
}
/*
*@Product Details page Protected
*/
add_action('template_redirect', 'restrict_product_page_to_logged_in_users');
function restrict_product_page_to_logged_in_users() {
    // Check if the user is not logged in and if the current page is a product page
    if (!is_user_logged_in() && is_singular('product')) {
        // Redirect to login page
        wp_redirect("/my-account"); // Redirect to login page after successful login
        exit;
    }
}
/*
*
*/
function custom_fluid_edge_woocommerce_columns_class($classes) {
    if(function_exists('is_product_category') && is_product_category()) {
        $classes[] = 'edgtf-woocommerce-columns-4';
    }
    $classes[] = is_user_logged_in() ? 'role_'.wp_get_current_user()->roles[0] : "userLogout";
    return $classes;
}
add_filter('body_class', 'custom_fluid_edge_woocommerce_columns_class');
/*
*
*/
add_filter( 'wc_add_to_cart_message_html', function( $message, $products, $show_qty ) {
    $message = __( 'Product added, yay!', 'my-text-domain' );
    return $message;
}, 10, 3 );





/*
*
*/
add_action('body_class','body_class_for_woocommerce');
function body_class_for_woocommerce($classes){
    $classes[] = 'woocommerce-page';
    return $classes;
}

// add_filter('woocommerce_checkout_fields', 'remove_billing_fields');

// function remove_billing_fields($fields) {
//     // Remove all billing fields
//     unset($fields['billing']);
//     return $fields;
// }




?>