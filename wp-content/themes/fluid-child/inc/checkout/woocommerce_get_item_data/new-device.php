<?php
function wc_get_item_data_for_new_device($item_data, $cart_item)
{

    /*if (!empty($cart_item['wirelessCarrier'])) {
        $item_data[] = array(
            'key'   => __('Wireless Carrier', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['wirelessCarrier']),
        );
    }*/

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

    /* if (!empty($cart_item['employeeID'])) {
         $item_data[] = array(
             'key'   => __('Employee ID', 'woocommerce'),
             'value' => sanitize_text_field($cart_item['employeeID']),
         );
     }
     */

     if (!empty($cart_item['managerFname'])) {
         $item_data[] = array(
             'key'   => __('Manager First Name', 'woocommerce'),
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

    if (!empty($cart_item['current_cost_centre'])) {
        $item_data[] = array(
            'key' => __('GL Code', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['current_cost_centre']),
        );
    }

    if (!empty($cart_item['costCenter'])) {
        $item_data[] = array(
            'key' => __('GL Code', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['costCenter']),
        );
    }

    /* if (!empty($cart_item['eligible_to_upgrade'])) {
                 $item_data[] = array(
                     'key'   => __('Eligible For Upgrade', 'woocommerce'),
                     'value' => sanitize_text_field($cart_item['eligible_to_upgrade']),
                 );
             }*/

    if (!empty($cart_item['uemail'])) {
        $item_data[] = array(
            'key' => __('User’s email address', 'woocommerce'),
            'value' => sanitize_text_field($cart_item['uemail']),
        );
    }
    
    $devicemodelval = $cart_item['deviceModel'] . '$' . number_format($cart_item['EquipmentPrice'], 2);
    $devicemodelval = $cart_item['deviceModel'];
    if (!empty($cart_item['deviceModel'])) {
        $item_data[] = array(
            'key' => __('Device Model', 'woocommerce'),
            'value' =>  sanitize_text_field($devicemodelval),
        );

        

        // $item_data[] = array(
        //     'key' => __($cart_item['deviceModel'] . ' (QTY - ' . $cart_item['totalEquipmentQty'] . ')', 'woocommerce'),
        //     'value' => '$' . number_format($cart_item['EquipmentPrice'], 2),
        // );

        // $item_data[] = array(
        //     'key' => __('Total Cost of Ownership (Annual) (QTY - ' . $cart_item['totalEquipmentQty'] . ')', 'woocommerce'),
        //     'value' => '$' . number_format($cart_item['tcoItemprice'], 2),
        // );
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