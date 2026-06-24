<?php 
function wc_get_item_data_for_upgrade_device($item_data, $cart_item){


    if (!empty($cart_item['uid'])) {
        $item_data[] = array(
            'key'   => __('Employee ID', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['uid']),
        );
    }


    if (!empty($cart_item['uemail'])) {
        $item_data[] = array(
            'key'   => __('User’s email address', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['uemail']),
        );
    }
    
    if ( ! empty( $cart_item['wirelesscarrier'] ) ) {

            $item_data[] = array(
                'key'   => __( 'Wireless Carrier', 'woocommerce' ),
                'value' => sanitize_text_field(
                    is_array( $cart_item['wirelesscarrier'] )
                        ? reset( $cart_item['wirelesscarrier'] )
                        : $cart_item['wirelesscarrier']
                ),
            );
        }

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
            'key'   => __('GL Code', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['current_cost_centre']),
        );
    }

    if (!empty($cart_item['mobileNo'])) {
        $item_data[] = array(
            'key'   => __('Wireless Mobile Number', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['mobileNo']),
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
            'key'   => __('Eligibility Date', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['subsStatus']),
        );
    }

    // if (!empty($cart_item['request_type'])) {
    //     $item_data[] = array(
    //         'key' => __('Request Type', 'woocommerce'),
    //         'value' => sanitize_text_field($cart_item['request_type']),
    //     );
    // }

    if (!empty($cart_item['country'])) {
        $item_data[] = array(
            'key' => __('Country', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['country']),
        );
    }

    if (!empty($cart_item['ServiceType'])) {
        $item_data[] = array(
            'key'   => __('Service Type', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['ServiceType']),
        );
    }

    if (!empty($cart_item['employeeID'])) {
        $item_data[] = array(
            'key'   => __('Employee ID', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['employeeID']),
        );
    }



    if (!empty($cart_item['managerFname'])) {
        $item_data[] = array(
            'key'   => __('Manager Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerFname']),
        );
    }

    if (!empty($cart_item['managerLname'])) {
        $item_data[] = array(
            'key'   => __('Manager Last Name', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerLname']),
        );
    }
    if (!empty($cart_item['managerEmail'])) {
        $item_data[] = array(
            'key'   => __('Manager Email', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['managerEmail']),
        );
    }
    if (!empty($cart_item['costCenter'])) {
        $item_data[] = array(
            'key'   => __('GL Code', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['costCenter']),
        );
    }

    if (!empty($cart_item['eligible_to_upgrade'])) {
                $item_data[] = array(
                    'key'   => __('Eligible For Upgrade', 'woocommerce'),
                    'value' => sanitize_text_field($cart_item['eligible_to_upgrade']),
                );
            }

  /*  $item_data[] = array(
        'key'   => __('Mobile Device Selections', 'woocommerce'),
        'value' => '',
    ); */
    if(!empty($cart_item['upgradeDeviceModel'])) {
        $item_data[] = array(
            'key'   => __($cart_item['upgradeDeviceModel'] .' (QTY - 1)', 'woocommerce'),
            'value' => '$'.$cart_item['totalEquipmentPrice'],
        );

        $item_data[] = array(
            'key'   => __('Total Cost of Ownership (Annual) (QTY - 1)', 'woocommerce'),
            'value' => '$'.$cart_item['tcoprice'],
        );
    }

    if(isset($cart_item['mob_device']) && count($cart_item['mob_device']) > 0) {
        $item_data[] = array(
            'key'   => __('Accessory Selections', 'woocommerce'),
            'value' => '',
        );

        // echo '<pre>';
        // print_r($cart_item['mob_device']);
        // echo '</pre>';

        foreach ($cart_item['mob_device'] as $key => $value) {
            // Split the string by underscore "_"
            $parts = explode("_", $key);
            // Get the last part which contains the price
            $price = end($parts);
            
            $item_data[] = array(
                'key'   => __($value . ' (QTY - 1)', 'woocommerce'),
                'value' => '$'.number_format($price, 2),
            );
        }
    }
    
    return $item_data;
}
?>