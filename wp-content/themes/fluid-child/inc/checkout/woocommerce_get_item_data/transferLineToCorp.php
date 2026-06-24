<?php
function wc_get_item_data_for_transfer_to_corp_device($item_data, $cart_item)
{
    //print_r( $cart_item);
    
    if (!empty($cart_item['uid'])) {
            $item_data[] = array(
                'key' => __('Employee ID', 'woocommerce'),
                'value' => sanitize_text_field($cart_item['uid']),
            );
        }



    if (!empty($cart_item['fname'])) {
        $item_data[] = array(
            'key' => __('First Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['fname']),
        );
    }

    if (!empty($cart_item['lname'])) {
        $item_data[] = array(
            'key' => __('Last Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['lname']),
        );
    }

    if (!empty($cart_item['employeeID'])) {
        $item_data[] = array(
            'key' => __('Employee ID', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['employeeID']),
        );
    }

    if (!empty($cart_item['managerFname'])) {
        $item_data[] = array(
            'key' => __('Manager First Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerFname']),
        );
    }

    if (!empty($cart_item['managerLname'])) {
        $item_data[] = array(
            'key' => __('Manager Last Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerLname']),
        );
    }

    if (!empty($cart_item['managerEmail'])) {
        $item_data[] = array(
            'key' => __('Manager Email', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerEmail']),
        );
    }

    if (!empty($cart_item['costCenter'])) {
        $item_data[] = array(
            'key' => __('Cost Center', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['costCenter']),
        );
    }

    if (!empty($cart_item['uemail'])) {
        $item_data[] = array(
            'key' => __('User’s email address', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['uemail']),
        );
    }

    if ( ! empty( $cart_item['product_id'] ) ) {
        $item_data[] = array(
            'key'   => 'Device Model',
            'value' => get_the_title( $cart_item['product_id'] ),
        );
    }

    if (!empty($cart_item['deviceModel'])) {
        $item_data[] = array(
            'key' => 'Mobile Device Selections',
            'value' => '',
        );

        

        $item_data[] = array(
            'key' => __($cart_item['deviceModel'] . ' (QTY - ' . $cart_item['totalEquipmentQty'] . ')', 'woocommerce'),
            'value' => '$' . number_format($cart_item['EquipmentPrice'], 2),
        );

        $item_data[] = array(
            'key' => __('Total Cost of Ownership (Annual) (QTY - ' . $cart_item['totalEquipmentQty'] . ')', 'woocommerce'),
            'value' => '$' . number_format($cart_item['tcoItemprice'], 2),
        );
    }

    if (isset($cart_item['mob_device']) && count($cart_item['mob_device']) > 0) {
        $item_data[] = array(
            'key' => __('Accessory Selections', 'woocommerce'),
            'value' => '',
        );

        foreach ($cart_item['mob_device'] as $key => $value) {
            $qty_index = strtolower(str_replace(' ', '-', $key));
            $acc_qtys = $cart_item['acc_qty'];
            $qty = $acc_qtys[$qty_index];

            $item_data[] = array(
                'key' => __($key . ' (QTY - ' . $qty . ')', 'woocommerce'),
                'value' => '$' . number_format($value, 2),
            );
        }
    }

    return $item_data;
}
?>