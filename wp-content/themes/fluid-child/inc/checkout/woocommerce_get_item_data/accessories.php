<?php 
function wc_get_item_data_for_only_accessories_device($item_data, $cart_item){

    if (!empty($cart_item['fname'])) {

        $item_data[] = array(
            'key'   => __('First Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['fname']),
        );
    }
    if (!empty($cart_item['lname'])) {
        $item_data[] = array(
            'key'   => __('Last Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['lname']),
        );
    }
   
    if (!empty($cart_item['current_cost_centre'])) {
        $item_data[] = array(
            'key'   => __('LOS Cost Centre', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['current_cost_centre']),
        );
    }
    if (!empty($cart_item['costCenter'])) {
        $item_data[] = array(
            'key'   => __('Cost Centre', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['costCenter']),
        );
    }

    if (!empty($cart_item['carrier'])) {
        $item_data[] = array(
            'key'   => __('Carrier', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['carrier']),
        );
    }

    if (!empty($cart_item['deviceModel'])) {
        $item_data[] = array(
            'key'   => __('Device Model', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['deviceModel']),
        );
    }

    if (!empty($cart_item['subsStatus'])) {    
        $item_data[] = array(
            'key'   => __('Subscription Status', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['subsStatus']),
        );
    }

    if (!empty($cart_item['ServiceType'])) {
        $item_data[] = array(
            'key'   => __('Service Type', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['ServiceType']),
        );
    }
   
   

    if (!empty($cart_item['uemail'])) {
                $item_data[] = array(
                    'key'   => __('User’s email address', 'woocommerce'),
                    'value' => sanitize_text_field($cart_item['uemail']),
                );
    }
       

    if (!empty($cart_item['mobileNo'])) {
        $item_data[] = array(
            'key'   => __('Wireless Mobile Number', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['mobileNo']),
        );
    }

	
	  if(isset($cart_item['mob_device']) && count($cart_item['mob_device']) > 0) {
        $item_data[] = array(
            'key'   => __('Accessory Selections', 'woocommerce'),
            'value' => '',
        );

        foreach ($cart_item['mob_device'] as $key => $value) {
            $qty_index = strtolower(str_replace(' ', '-', $key));
            $acc_qtys = $cart_item['acc_qty'];
            $qty = $acc_qtys[$qty_index];

            $item_data[] = array(
                'key'   => __($key . ' (QTY - '.$qty.')', 'woocommerce'),
                'value' => '$'.number_format($value, 2),
            );
        }
    }
    
    
    return $item_data;
}
?>