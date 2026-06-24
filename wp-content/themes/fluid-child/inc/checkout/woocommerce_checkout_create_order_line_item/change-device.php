<?php 
function wc_add_order_item_meta_for_change_device($item, $values, $order){

    if (isset($values['uid']) && !empty($values['uid'])) {
        $item->update_meta_data('Employee ID', $values['uid']);
    }

    if (isset($values['fname']) && !empty($values['fname'])) {
        $item->update_meta_data('First Name', $values['fname']);
    }

    if (isset($values['lname']) && !empty($values['lname'])) {
        $item->update_meta_data('Last Name', $values['lname']);
    }

    if (isset($values['current_cost_centre']) && !empty($values['current_cost_centre'])) {
        $item->update_meta_data('GL Code', $values['current_cost_centre']);
    }

    if (isset($values['mobileNo']) && !empty($values['mobileNo'])) {
        $item->update_meta_data('Wireless Mobile Number', $values['mobileNo']);
    }

    // save Wireless Mobile Number meta at order level
    $order->update_meta_data('Wireless Mobile Number', $values['mobileNo']);
    $order->save();

    if (isset($values['carrier']) && !empty($values['carrier'])) {
        $item->update_meta_data('Carrier', $values['carrier']);
    }

    if (isset($values['deviceModel']) && !empty($values['deviceModel'])) {
        $item->update_meta_data('Device Model', $values['deviceModel']);
    }
    // if(isset($values['request_type']) && !empty($values['request_type'])){   
    //     $item->update_meta_data('Request Type', $values['request_type']);
    // }

    if(isset($values['country']) && !empty($values['country'])){   
        $item->update_meta_data('Country', $values['country']);
    }

    if (isset($values['subsStatus']) && !empty($values['subsStatus'])) {
        $item->update_meta_data('Eligibility Date', $values['subsStatus']);
    }

    if (isset($values['ServiceType']) && !empty($values['ServiceType'])) {
        $item->update_meta_data('Service Type', $values['ServiceType']);
    }

    if (isset($values['costCenter']) && !empty($values['costCenter'])) {
    $item->update_meta_data('GL Code', $values['costCenter']);
    }

    // if (isset($values['wirelessCarrier']) && !empty($values['wirelessCarrier'])) {
    // $item->update_meta_data('Current Wireless Carrier', $values['wirelessCarrier']);
    // }

     $wireless_carrier = is_array($values['wirelessCarrier'])
            ? reset($values['wirelessCarrier'])
            : $values['wirelessCarrier'];

        $item->update_meta_data(
            'Current Wireless Carrier',
            sanitize_text_field($wireless_carrier)
        );
    

    if (isset($values['uemail']) && !empty($values['uemail'])) {
    $item->update_meta_data('User’s email address', $values['uemail']);
    }

    
    if (isset($values['managerFname']) && !empty($values['managerFname'])) {
    $item->update_meta_data('Manager Name', $values['managerFname']);
    }

    if (isset($values['manager_lname']) && !empty($values['manager_lname'])) {
    $item->update_meta_data('Manager Last Name', $values['manager_lname']);
    }

    if (isset($values['managerEmail']) && !empty($values['managerEmail'])) {
    $item->update_meta_data('Manager’s email address', $values['managerEmail']);
    }

//     if (isset($values['upgradeDeviceModel']) && !empty($values['upgradeDeviceModel'])) {
//    // $item->update_meta_data('Mobile Device Selections', $values['upgradeDeviceModel'] . ' (QTY - 1)', '$' . number_format($values['totalEquipmentPrice'], 2));

//     //$item->update_meta_data($values['upgradeDeviceModel'] . ' (QTY - 1)', '$' . number_format($values['totalEquipmentPrice'], 2));

//     $item->update_meta_data('Total Cost of Ownership (Annual) (QTY - 1)', '$' . number_format($values['tcoprice'], 2));
//     }

    if (isset($values['mob_device']) && count($values['mob_device']) > 0) {
    $item->update_meta_data('Accessory Selections', ' ');

        foreach ($values['mob_device'] as $key => $value) {
            // Split the string by underscore "_"
            $parts = explode("_", $key);
            // Get the last part which contains the price
            $price = end($parts);

            $item->update_meta_data($value . ' (QTY - 1)', '$' . number_format($price, 2));
        }
    }
}
?>