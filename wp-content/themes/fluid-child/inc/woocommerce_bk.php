<?php
// Hide WooCommerce price on product page
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);

add_filter('woocommerce_cart_needs_payment', 'enable_payment_for_zero_price', 10, 2);

function enable_payment_for_zero_price($needs_payment, $cart)
{
    if ($cart->get_total('edit') <= 0) {
        return true; // Show payment options even for zero total
    }

    return $needs_payment;
}

add_filter('woocommerce_thankyou_order_received_text', 'custom_order_received_text', 10, 2);

function custom_order_received_text($text, $order)
{
    echo '<style>.woocommerce-order-overview__payment-method { display: none !important; }</style>';
    $new_message = "Thank you for your order! If your order requires manager approval, a copy of this order request will go to the approving manager for review and approval.  A Wireless Care Team representative will provide updates throughout the order process, and you can check the status of this order from your account dashboard page.";

    return $new_message;
}

// Remove payment method from WooCommerce thank you page order details
add_filter('woocommerce_get_order_item_totals', 'remove_payment_method_thankyou_order_details', 10, 3);

function remove_payment_method_thankyou_order_details($total_rows, $order, $tax_display)
{
    if (!current_user_can('credit_card_user') && !is_wc_endpoint_url('order-received') && !is_wc_endpoint_url('view-order')) {
        unset($total_rows['payment_method']);
    }

    if (is_wc_endpoint_url('order-received') && isset($total_rows['payment_method'])) {
        if (!current_user_can('credit_card_user')) {
            unset($total_rows['payment_method']);
        }
    }

    if (is_wc_endpoint_url('view-order') && isset($total_rows['payment_method'])) {
        if (!current_user_can('credit_card_user')) {
            unset($total_rows['payment_method']); // Remove payment method row
        }
    }

    return $total_rows;
}

// Remove the billing address section from WooCommerce My Account page
add_filter('woocommerce_my_account_get_addresses', 'remove_billing_address_my_account_content', 10, 2);

function remove_billing_address_my_account_content($addresses, $customer_id)
{
    if (!current_user_can('credit_card_user')) {
        echo '<style>.woocommerce-column--billing-address { display: none !important; }</style>';
        unset($addresses['billing']); // Remove billing address
        return $addresses;
    }
}

add_filter('woocommerce_order_details_after_customer_details', 'custom_remove_billing_address_section');

function custom_remove_billing_address_section()
{
    if (!current_user_can('credit_card_user')) {
        echo '<style>.woocommerce-column--billing-address { display: none !important; }</style>';
    }
}

add_filter('woocommerce_checkout_fields', 'conditional_remove_billing_address_fields');
function conditional_remove_billing_address_fields($fields)
{
    if (!current_user_can('credit_card_user')) {
        unset($fields['billing']);
    }
	$fields['shipping']['shipping_state']['label'] = 'State / Province';
	$fields['shipping']['shipping_city']['label'] = 'City';
	$fields['shipping']['shipping_postcode']['label'] = 'Zip Code / Postal Code';
    return $fields;
}

add_filter('woocommerce_email_order_meta_fields', function ($fields) {
    if (!current_user_can('credit_card_user')) {
        unset($fields['billing']);
    }
    return $fields;
}, 10);


//remover filter for transfer to personal
add_action('wp', function () {
    if (is_product_category()) {
        $current_category = get_queried_object(); 

        if ($current_category && strpos($current_category->slug, '_personal') !== false) {
            remove_action('custom_before_product_loop', 'woocommerce_category_filter_dropdown', 10);
        }
    }
});

//remove sorting
remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);

function remove_price_from_category_grid( $price ) {
    if ( is_product_category() || is_shop() ) {
        return ''; // Remove the price
    }
    return $price; // Otherwise, keep the price
}
add_filter( 'woocommerce_get_price_html', 'remove_price_from_category_grid' );












function add_prefix_to_product_title_on_category_page($title)
{
    if (is_product_category()) {
        $prefix = 'Featured: '; // Replace with your desired prefix
        $title = $prefix . $title;
        //$parts = explode(' - ', $title);


    }
    return $title;
}
add_filter('woocommerce_product_title', 'add_prefix_to_product_title_on_category_page');


add_action('wp_head', 'wc_custom_style_callback');
function wc_custom_style_callback()
{
    if (is_user_logged_in() && !current_user_can('credit_card_user')) {
        ?>
        <style>
            fieldset#payment-method {
                display: none;
            }
        </style>
        <?php
    }
}


// Add custom link to My Account "My Requests"
function add_my_requests_link_my_account( $items ) {
    $new_items = [];

    foreach ( $items as $key => $value ) {
        $new_items[ $key ] = $value;

        if ( $key === 'orders' ) {
            // Add custom link
            $new_items['my-requests-custom'] = __( 'My Requests', 'woocommerce' );
        }
    }

    return $new_items;
}
add_filter( 'woocommerce_account_menu_items', 'add_my_requests_link_my_account' );

add_filter( 'woocommerce_get_endpoint_url', 'my_request_hook_endpoint', 10, 4 );
function my_request_hook_endpoint( $url, $endpoint, $value, $permalink ){

    if( $endpoint === 'my-requests-custom' ) {

        // ok, here is the place for your custom URL, it could be external
        $url = "/view-support-requests";

    }
    return $url;

}











// Save cart item custom meta as order item meta data and display it everywhere on orders and email notifications.
//add_action( 'woocommerce_checkout_create_order_line_item', 'save_cart_item_custom_meta_as_order_item_meta', 10, 4 );
function save_cart_item_custom_meta_as_order_item_meta( $item, $cart_item_key, $values, $order ) {

	$quantity = $item->get_quantity();
    if ( isset($values['fname']) && !empty($values['fname'])) {
		$item->update_meta_data( 'First Name', $values['fname'] );
    }

    if ( isset($values['lname']) && !empty($values['lname']) ) {
		$item->update_meta_data( 'Last Name', $values['lname'] );
    }

    if ( isset($values['costCenter']) && !empty($values['costCenter']) ) {
        $item->update_meta_data( 'Cost Center', $values['costCenter'] );
    }
    

}

//add_action('woocommerce_order_item_meta_start', 'add_custom_meta_after_product_name', 10, 4);

function add_custom_meta_after_product_name($item_id, $item, $order, $plain_text) {
    // Only for the thank you page and order details
    if (is_wc_endpoint_url('order-received') || is_account_page()) {
        // Example custom meta values
        $fname = wc_get_order_item_meta($item_id, 'First Name');
        $lname = wc_get_order_item_meta($item_id, 'Last Name');

        if ($fname || $lname) {
            echo '<ul class="wc-item-meta">';
            if($fname){
                echo '<li><strong>First Name: </strong> ' . esc_html($fname) . '</li>';
            }
            if($lname){
                echo '<li><strong>Last Name: </strong> ' . esc_html($lname) . '</li>';
            }
            echo '</ul>';
        
        }
    }
}



// Added by Apu on 03-26-2025

add_action('woocommerce_checkout_update_order_meta', 'add_request_type_meta');

function add_request_type_meta($order_id) {
    if (!$order_id) return;

    $order = wc_get_order($order_id);
    $order_items = $order->get_items();
    $item_titles = [];

    foreach ($order_items as $item) {
        $item_titles[] = $item->get_name(); // Get product title
    }

    if (!empty($item_titles)) {
        $request_type_value = implode(', ', $item_titles); // Convert array to comma-separated string
        update_post_meta($order_id, '_request_type', $request_type_value); // Save meta key
    }
}


// Step 1: Add "Request Type" column before "Actions"
add_filter('woocommerce_my_account_my_orders_columns', function($columns) {

    $new_columns = [];

    foreach ($columns as $key => $title) {
        if ($key === 'order-actions') {
            $new_columns['request_type'] = __('Request Type', 'woocommerce'); // Insert before "Actions"
        }
        $new_columns[$key] = $title;
    }

    return $new_columns;
}, 20);

// Step 2: Populate the new column with custom data
add_action('woocommerce_my_account_my_orders_column_request_type', function($order) {
    $request_type = get_post_meta($order->get_id(), '_request_type', true);
    echo !empty($request_type) ? esc_html($request_type) : __('N/A', 'woocommerce');
});



?>