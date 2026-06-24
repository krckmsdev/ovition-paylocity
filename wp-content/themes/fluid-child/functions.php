<?php 
/* Child theme generated with WPS Child Theme Generator */        
if ( ! function_exists( 'b7ectg_theme_enqueue_styles' ) ) {            
    add_action( 'wp_enqueue_scripts', 'b7ectg_theme_enqueue_styles' );
    
    function b7ectg_theme_enqueue_styles() {
        wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
        wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'parent-style' ) );
    }
}

/* Unregistered Widgets */
if ( ! function_exists( 'b7ectg_unregister_widget' ) ) {
    add_action( 'widgets_init', 'b7ectg_unregister_widget' );
    
    function b7ectg_unregister_widget() {
    
        unregister_widget( 'FluentForm\App\Modules\Widgets\SidebarWidgets' );
        unregister_widget( '\Members\Widget_Login' );
        unregister_widget( '\Members\Widget_Users' );
    }
}

/* Disable SiteMap */
add_filter('wp_sitemaps_enabled', '__return_false');

/*
*@Helper
*/
require('inc/helper.php');

add_filter( 'frm_create_cookies', '__return_false' );

function send_order_to_fluent_support($order_id) {
    // Get order details

    // Prepare order details
    $order_data = [
        'title' => 'New Order #' . $order_id,
        'email' => '4lNtM@example.com',
        'name' => 'John Doe',
        'content' => 'New order placed. Order ID: ' . $order_id,
        'priority' => 'normal',
    ];

    // Send data to Bit Integration webhook
    $webhook_url = 'https://dev-fraserhealth.wirelesshelp.com/wp-json/fluent-support/v2/public/incoming_webhook/0649bbfe-c324-4164-ba1b-04f72df9e2b4'; // Replace with your actual webhook URL

    wp_remote_post($webhook_url, [
        'body'    => json_encode($order_data),
        'headers' => ['Content-Type' => 'application/json'],
    ]);
}
add_filter( 'woocommerce_checkout_fields' , 'custom_rename_state_checkout_field' );

function custom_rename_state_checkout_field( $fields ) {
    // Rename for Billing section
    if ( isset( $fields['billing']['billing_state'] ) ) {
        $fields['billing']['billing_state']['label'] = __('State', 'woocommerce');
    }
    
    // Rename for Shipping section (if a customer ships to a different address)
    if ( isset( $fields['shipping']['shipping_state'] ) ) {
        $fields['shipping']['shipping_state']['label'] = __('State', 'woocommerce');
    }

    return $fields;
}

add_filter( 'woocommerce_checkout_fields' , 'custom_rename_zip_checkout_field' );

function custom_rename_zip_checkout_field( $fields ) {
    // Rename for Billing section
    if ( isset( $fields['billing']['billing_postcode'] ) ) {
        $fields['billing']['billing_postcode']['label'] = __('Zip Code', 'woocommerce');
    }
    
    // Rename for Shipping section
    if ( isset( $fields['shipping']['shipping_postcode'] ) ) {
        $fields['shipping']['shipping_postcode']['label'] = __('Zip Code', 'woocommerce');
    }

    return $fields;
}


///send_order_to_fluent_support(10086); // Replace with the actual order ID
