<?php
function wc_add_cart_item_data_for_port_to_new_carrier_device($data)
{
    $cart_item_data['fname'] = $data['fname'];
    $cart_item_data['lname'] = $data['lname'];
    $cart_item_data['uid'] = $data['uid'];
    $cart_item_data['losCostCenter'] = $data['losCostCenter'];
    $cart_item_data['employeeID'] = $data['employeeID'];
    $cart_item_data['uemail'] = $data['uemail'];

    $cart_item_data['mobileNo'] = $data['mobileNo'];
    $cart_item_data['prevWirelessCarrier'] = $data['carrier'];
    $cart_item_data['prevDeviceModel'] = $data['deviceModel'];
    $cart_item_data['subsStatus'] = $data['subsStatus'];
    $cart_item_data['serviceType'] = $data['ServiceType'];
    $cart_item_data['managerFname'] = $data['managerFname'];
    $cart_item_data['managerLname'] = $data['managerLname'];
    $cart_item_data['managerEmail'] = $data['managerEmail'];

    if ($data['mobileNo'] != "") {
        $cart_item_data['eligible_to_upgrade'] = "Yes";
    } else {
        $cart_item_data['eligible_to_upgrade'] = "No";
    }

    $cart_item_data['costCenter'] = $data['costCenter'];
    $cart_item_data['wirelessCarrier'] = $data['wirelessCarrier'];

    if (isset($data['TotalAccessoriesPrice']) && isset($data['TotalAccessoriesPrice'])) {
        $cart_item_data['TotalAccessoriesPrice'] = sanitize_text_field($data['TotalAccessoriesPrice']);
        $cart_item_data['unique_key'] = md5(microtime() . rand()); // Ensure unique cart item
    }

    if (isset($data['EquipmentPrice'])) {
        $cart_item_data['totalEquipmentPrice'] = $data['EquipmentPrice'];
        // $cart_item_data['totalEquipmentQty'] = 1;
        // $cart_item_data['upgradeDeviceModel'] = $data['mob_device'];
    }

    if (isset($data['tcoprice']) && isset($data['product-quantity-new-ownership'])) {
        $cart_item_data['tcoprice'] = $data['tcoprice'];
    }

    if (isset($data['mob_device']) && count($data['mob_device']) > 0) {
        $cart_item_data['mob_device'] = $data['mob_device'];
    }

    if (isset($data['accessoryItem']) && count($data['accessoryItem']) > 0) {
        $cart_item_data['accessoryItem'] = $data['accessoryItem'];
    }

    
    $cart_item_data['unique_key'] = md5(microtime() . rand()); // To prevent merging similar items in the cart
    // echo '<pre>';
    // print_r($cart_item_data);
    // echo '</pre>';
    return $cart_item_data;
}
?>