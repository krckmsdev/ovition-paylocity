<?php 
define('THEMECOLOR','#005293');

require("enqueue.php");
require("custom-functions.php");
require("eligibility-lookup-functions.php");
require("api.php");
require("role-based-myaccount.php");
require("category-userrole-map.php");
require("woocommerce.php");
require("checkout/helper.php");
require("service-api.php");
new service_urls();

/*
*Forms
*/
include("formidable.php");
/*
*Products
*/
include('products/helper.php');
/*
*APIs
*/
include('api/helper.php');

/*Rest API
*/
include('fluent-support/helper.php');
/*Rest API
*/
include('restapi/helper.php');

//require("assign-product.php");
// Register the custom endpoint.
add_action('init', function () {
    add_rewrite_endpoint('employee-view-order', EP_PAGES);
});

// Flush rewrite rules upon activation (only needed once).
add_action('wp_loaded', function () {
    flush_rewrite_rules();
});
// Render the custom order view for the new endpoint.
add_action('woocommerce_account_employee-view-order_endpoint', function ($order_id) {
    // Validate the order ID.
    if (!$order_id) {
        echo '<p>' . __('Order not found.', 'woocommerce') . '</p>';
        return;
    }

    // Retrieve the order.
    $order = wc_get_order($order_id);

    if (!$order) {
        echo '<p>' . __('Invalid order ID.', 'woocommerce') . '</p>';
        return;
    }
   
    $template_path = get_stylesheet_directory() . '/woocommerce/myaccount/employee-view-order.php';
   
    if (file_exists($template_path)) {
        include $template_path; 
    } else {
        echo '<p>' . __('Template not found.', 'woocommerce') . '</p>';
    }
});
/*
* @Remove billing details
*/
//add_filter('woocommerce_email_recipient_new_order', 'custom_new_order_email_recipient', 10, 2);

function custom_new_order_email_recipient($recipient, $order) {
    // Replace the recipient email with your custom email
    $recipient .= ', basudev@karmicksolutions.com';
    
    // Optionally, add multiple recipients (comma-separated)
    // $recipient .= ', anotheremail@example.com';
    
    return $recipient;
}
//add_filter('woocommerce_email_recipient_customer_processing_order', 'custom_customer_processing_order_email_recipient', 10, 2);

function custom_customer_processing_order_email_recipient($recipient, $order) {
    // Replace the recipient email with your custom email
    $recipient .= ', basudev@karmicksolutions.com';
    
    // Optionally, add multiple recipients (comma-separated)
    // $recipient .= ', anotheremail@example.com';
    
    return $recipient;
}
?>
