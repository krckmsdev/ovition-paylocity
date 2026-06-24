<?php
include('woocommerce_add_cart_item_data/new-device.php');
include('woocommerce_add_cart_item_data/upgrade-device.php');
include('woocommerce_add_cart_item_data/portToNewCarrier.php');
include('woocommerce_add_cart_item_data/transferLineToCorp.php');
include('woocommerce_add_cart_item_data/accessories.php');
include('woocommerce_add_cart_item_data/change-device.php');

include('woocommerce_get_item_data/new-device.php');
include('woocommerce_get_item_data/transferLineToCorp.php');
include('woocommerce_get_item_data/upgrade-device.php');
include('woocommerce_get_item_data/portToNewCarrier.php');
include('woocommerce_get_item_data/accessories.php');
include('woocommerce_get_item_data/change-device.php');

include('woocommerce_checkout_create_order_line_item/new-device.php');
include('woocommerce_checkout_create_order_line_item/transferLineToCorp.php');
include('woocommerce_checkout_create_order_line_item/upgrade-device.php');
include('woocommerce_checkout_create_order_line_item/portToNewCarrier.php');
include('woocommerce_checkout_create_order_line_item/accessories.php');
include('woocommerce_checkout_create_order_line_item/change-device.php');

include('thankyou.php');
//include('service-now-webhook.php');
//include('woocommerce-fluent-support-service-now.php');
include('create-custom-order-status.php');
include('create-fluent-support-custom-status.php');
include('woocommerce-fluent-support-zoho.php');

add_action('woocommerce_before_calculate_totals', 'custom_update_cart_price_for_new_device', 10, 1);
function custom_update_cart_price_for_new_device($cart)
{
    if (is_admin() && !defined('DOING_AJAX'))
        return;

    if (did_action('woocommerce_before_calculate_totals') >= 2)
        return;

    foreach ($cart->get_cart() as $cart_item) {
        $TotalAccessoriesPrice = 0;
        if (!empty($cart_item['TotalAccessoriesPrice'])) {
            $TotalAccessoriesPrice = (float) $cart_item['TotalAccessoriesPrice'];

        }
        $tcoprice = 0;
        if (!empty($cart_item['tcoprice'])) {
            $tcoprice = (float) $cart_item['tcoprice'];

        }
        $totalEquipmentPrice = 0;
        if (!empty($cart_item['totalEquipmentPrice'])) {
            $totalEquipmentPrice = (float) $cart_item['totalEquipmentPrice'];

        }
        $FinalPrice = $TotalAccessoriesPrice + $tcoprice + $totalEquipmentPrice + $cart_item['data']->get_price();
        //echo $TotalAccessoriesPrice.'-', $tcoprice.'-',$totalEquipmentPrice.'-',$FinalPrice;  
        //die;  
        $cart_item['data']->set_price($FinalPrice);
    }
}

// Save custom field value to the cart item meta
add_filter('woocommerce_add_cart_item_data', 'save_custom_addon_field_to_cart', 10, 2);
function save_custom_addon_field_to_cart($cart_item_data, $product_id)
{
    $product = wc_get_product($product_id);
    $sku = $product->get_sku();
    $title = $product->get_title();
//create_log('Post Date ' . var_export($_POST));
    if (strpos(strtolower($sku), 'new') !== false) {
        $cart_item_data = wc_add_cart_item_data_for_new_device($_POST);
    } elseif (strpos(strtolower($sku), 'upgrade') !== false) {
        $cart_item_data = wc_add_cart_item_data_for_upgrade_device($_POST);
    } elseif (strpos(strtolower($title), 'port') !== false) {
        $cart_item_data = wc_add_cart_item_data_for_port_to_new_carrier_device($_POST);
    } elseif ($sku == 'accessories') {
        $cart_item_data = wc_add_cart_item_data_for_only_accessories_device($_POST);
    } elseif (strpos(strtolower($sku), 'personal') !== false) {
        $cart_item_data = wc_add_cart_item_data_for_transfer_to_corp_device($_POST);
    } elseif (strpos(strtolower($sku), 'change') !== false) {
        $cart_item_data = wc_add_cart_item_data_for_change_device($_POST);
    } else {
        $device_owner_information_section = get_field('device_owner_information_section', $product_id)[0];
        
        if ($device_owner_information_section == 'yes') {
            //    include('woocommerce_add_cart_item_data/portToNewCarrier.php');
        }
    }
    return $cart_item_data;
}

// Display custom field value in the cart and checkout
add_filter('woocommerce_get_item_data', 'display_custom_addon_field_in_cart', 10, 2);
function display_custom_addon_field_in_cart($item_data, $cart_item)
{
    $product_id = $cart_item['product_id'];
    $product = wc_get_product($product_id);
    $sku = $product->get_sku();
    $title = $product->get_title();

    if (strpos(strtolower($sku), 'new') !== false) {
        $item_data = wc_get_item_data_for_new_device($item_data, $cart_item);
    } elseif (strpos(strtolower($sku), 'personal') !== false) {
        $item_data = wc_get_item_data_for_transfer_to_corp_device($item_data, $cart_item);
    } elseif (strpos(strtolower($sku), 'upgrade') !== false) {
        $item_data = wc_get_item_data_for_upgrade_device($item_data, $cart_item);
    } elseif (strpos(strtolower($title), 'port') !== false) {
        $item_data = wc_get_item_data_for_port_to_new_carrier_device($item_data, $cart_item);
    } elseif (strpos(strtolower($sku), 'change') !== false) {
        $item_data = wc_get_item_data_for_change_device($item_data, $cart_item);
    } elseif ($product->get_sku() == 'accessories') {
        $item_data = wc_get_item_data_for_only_accessories_device($item_data, $cart_item);
    }
   
    return $item_data;
}

// Save custom field value to order meta
add_action('woocommerce_checkout_create_order_line_item', 'save_custom_addon_field_to_order', 10, 4);
function save_custom_addon_field_to_order($item, $cart_item_key, $values, $order)
{
    // Get the product ID
    $product_id = $values['product_id'];
    $product = wc_get_product($product_id);
    $sku = $product->get_sku();
    $title = $product->get_title();
  
    if (strpos(strtolower($sku), 'new') !== false) {
       wc_add_order_item_meta_for_new_device($item, $values, $order);
    } elseif (strpos(strtolower($sku), 'personal') !== false) {
        wc_add_order_item_meta_for_transfer_to_corp_device($item, $values, $order);
    } elseif (strpos(strtolower($sku), 'upgrade') !== false) {
        wc_add_order_item_meta_for_upgrade_device($item, $values, $order);
    }  elseif (strpos(strtolower($title), 'port') !== false) {
        // echo '<pre>';
        // print_r($values);
        // echo '</pre>';
        wc_add_order_item_meta_for_port_to_new_carrier_device($item, $values, $order);
    } elseif (strpos(strtolower($sku), 'change') !== false) {
        wc_add_order_item_meta_for_change_device($item, $values, $order);
    } elseif ($product->get_sku() == 'accessories') {
        wc_add_order_item_meta_for_only_accessories_device($item, $values, $order);
    } 
}

/**
 * Add custom content to the WooCommerce thank you page.
 */
// add_action( 'woocommerce_thankyou', 'custom_woocommerce_thankyou_page', 10, 1 );
function custom_woocommerce_thankyou_page( $order_id ) {
    $order = wc_get_order( $order_id );

    if ($order) {
        wc_create_service_now_ticket($order);
    }
}

/**
 * Prevent adding more than one item to the WooCommerce cart.
 */
function restrict_single_item_cart( $passed, $product_id, $quantity, $variation_id = null, $variations = null ) {
    // if (empty($_POST['costCenter'])) {
    //     wc_add_notice(__('Please select Cost Centre before adding to cart.', 'woocommerce'), 'error');
    //     return false;
    // }

	global $woocommerce;

	if ( $woocommerce->cart->get_cart_contents_count() >= 1 ) {
		wc_add_notice( __( 'You can only have one item in your cart.', 'woocommerce' ), 'error' );
		return false; // Prevent adding the new item
	}

	return $passed; // Allow adding if the cart is empty
}
add_filter( 'woocommerce_add_to_cart_validation', 'restrict_single_item_cart', 10, 5 );

// add_filter('woocommerce_add_to_cart_validation', function($passed, $product_id, $quantity) {
//     if (empty($_POST['costCenter'])) {
//         wc_add_notice(__('Please select Cost Centre before adding to cart.', 'woocommerce'), 'error');
//         return false;
//     }
//     return $passed;
// }, 10, 3);

function remove_orders_my_account_page($items) {
    unset($items['orders']);
    return $items;
}
add_filter('woocommerce_account_menu_items', 'remove_orders_my_account_page');
?>