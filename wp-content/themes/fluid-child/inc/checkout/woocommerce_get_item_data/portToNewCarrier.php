<?php
function wc_get_item_data_for_port_to_new_carrier_device($item_data, $cart_item)
{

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

    if (!empty($cart_item['losCostCenter'])) {
        $item_data[] = array(
            'key' => __('LOS Cost Center', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['losCostCenter']),
        );
    }

    // if (!empty($cart_item['employeeID'])) {
    //     $item_data[] = array(
    //         'key' => __('Employee ID', 'woocommerce'),
    //         'value' => sanitize_text_field($cart_item['employeeID']),
    //     );
    // }

    if (!empty($cart_item['uemail'])) {
        $item_data[] = array(
            'key' => __('User’s email address', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['uemail']),
        );
    }

    if (!empty($cart_item['mobileNo'])) {
        $item_data[] = array(
            'key' => __('Wireless Number', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['mobileNo']),
        );
    }

    if (!empty($cart_item['prevWirelessCarrier'])) {
        $item_data[] = array(
            'key' => __('Previous Wireless Carrier', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['prevWirelessCarrier']),
        );
    }

    if (!empty($cart_item['prevDeviceModel'])) {
        $item_data[] = array(
            'key' => __('Previous Device Model', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['prevDeviceModel']),
        );
    }

    if (!empty($cart_item['subsStatus'])) {
        $item_data[] = array(
            'key' => __('Subscription Status', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['subsStatus']),
        );
    }

    if (!empty($cart_item['serviceType'])) {
        $item_data[] = array(
            'key' => __('Service Type', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['serviceType']),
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

    if (!empty($cart_item['eligible_to_upgrade'])) {
        $item_data[] = array(
            'key' => __('Eligible For Upgrade', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['eligible_to_upgrade']),
        );
    }

    if (!empty($cart_item['costCenter'])) {
        $item_data[] = array(
            'key' => __('Cost Centre', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['costCenter']),
        );
    }

    if (!empty($cart_item['wirelessCarrier'])) {
        
        // echo '<pre>';
        // print_r($cart_item['wirelessCarrier']);
        // echo '</pre>';

        $item_data[] = array(
            'key' => __('Corporate Approved Wireless Carrier', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['wirelessCarrier'][0]),
        );
    }

    $item_data[] = array(
        'key' => __('Mobile Device Selections', 'woocommerce'),
        'value' => '',
    );

    if (!empty($cart_item['mob_device'])) {

        // echo '<pre>';
        // print_r($cart_item['mob_device']);
        // echo '</pre>';

        $item_data[] = array(
            'key' => __($cart_item['mob_device'][0] . ' (QTY - 1)', 'woocommerce'),
            'value' => '$' . $cart_item['totalEquipmentPrice'],
        );

        $item_data[] = array(
            'key' => __('Total Cost of Ownership (Annual) (QTY - 1)', 'woocommerce'),
            'value' => '$' . $cart_item['tcoprice'],
        );
    }

    // echo '<pre>';
    // print_r($cart_item);
    // echo '</pre>';

    if (isset($cart_item['accessoryItem']) && count($cart_item['accessoryItem']) > 0) {
        $item_data[] = array(
            'key' => __('Accessory Selections', 'woocommerce'),
            'value' => '',
        );

        // echo '<pre>';
        // print_r($cart_item['accessoryItem']);
        // echo '</pre>';

        foreach ($cart_item['accessoryItem'] as $key => $value) {
            $item_data[] = array(
                'key' => __($key . ' (QTY - 1)', 'woocommerce'),
                'value' => '$' . number_format($value, 2),
            );
        }
    }


    // echo '<pre>';
    // print_r($item_data);
    // echo '</pre>';

    return $item_data;
}
?>