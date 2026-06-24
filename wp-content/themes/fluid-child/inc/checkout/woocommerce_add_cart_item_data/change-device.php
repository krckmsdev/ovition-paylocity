<?php
function wc_add_cart_item_data_for_change_device($data)
{
    if (isset($data['TotalAccessoriesPrice']) && isset($data['TotalAccessoriesPrice'])) {
        $cart_item_data['TotalAccessoriesPrice'] = sanitize_text_field($data['TotalAccessoriesPrice']);
        $cart_item_data['unique_key'] = md5(microtime() . rand()); // Ensure unique cart item
    }

    if (isset($data['EquipmentPrice']) && isset($data['upgradeDeviceModel'])) {
        $cart_item_data['totalEquipmentPrice'] = $data['EquipmentPrice'];
        $cart_item_data['totalEquipmentQty'] = 1;
        $cart_item_data['upgradeDeviceModel'] = $data['upgradeDeviceModel'];
    }

    if (isset($data['tcoprice']) && isset($data['product-quantity-new-ownership'])) {
        $cart_item_data['tcoprice'] = $data['tcoprice'];
    }

    if (isset($data['mob_device']) && count($data['mob_device']) > 0) {
        $cart_item_data['mob_device'] = $data['mob_device'];
    }

    /*
     * *
     */
    //if (isset($data['mobileNo'])) {
    $cart_item_data['mobileNo'] = $data['mobileNo'];
    $cart_item_data['wirelessCarrier'] = $data['wirelesscarrier'];

    $cart_item_data['current_cost_centre'] = $data['current_cost_centre'];
    $cart_item_data['fname'] = $data['fname'];
    $cart_item_data['lname'] = $data['lname'];
    $cart_item_data['uid'] = $data['uid'];

    $cart_item_data['carrier'] = $data['carrier'];
    $cart_item_data['deviceModel'] = $data['deviceModel'];
    $cart_item_data['subsStatus'] = $data['subsStatus'];
    $cart_item_data['ServiceType'] = $data['ServiceType'];
    $cart_item_data['request_type'] = $data['request_type'];

    $cart_item_data['employeeID'] = $data['employeeID'];

    $cart_item_data['managerFname'] = $data['manager_fname'];
    $cart_item_data['managerLname'] = $data['manager_lname'];
    $cart_item_data['managerEmail'] = $data['manager_email'];
    $cart_item_data['costCenter'] = $data['costCenter'];
    $cart_item_data['uemail'] = $data['uemail'];
    $cart_item_data['country'] = $data['country'];

    // if ($data['mobileNo'] != "") {
    //     $cart_item_data['eligible_to_upgrade'] = "Yes";
    // } else {
    //     $cart_item_data['eligible_to_upgrade'] = "No";
    // }

    if (isset($_SESSION['orderfor_mobile']) && !empty($_SESSION['orderfor_mobile'])) {
        create_log('Session orderfor_mobile: ' . $_SESSION['orderfor_mobile']);
        $orderfor_mobile = $_SESSION['orderfor_mobile'];

        $data = ['EmailAddress' => $data['uemail'], "PhoneNumber" => "", "IsPhonenumber" => 0];
		$result = lookup_api($data);

        $SubscriptionNumber = explode(',',$result['data']['SubscriptionNumber']);

        $mobilekey = (int)array_search($orderfor_mobile, $SubscriptionNumber);

        create_log('Mobile Key: ' . $mobilekey);

        unset($_SESSION['subscription_code']);

        if (isset($mobilekey)) {
            $_SESSION['subscription_code'] = $mobilekey;
        }

        // echo $_SESSION['subscription_code'];
    }

    $cart_item_data['unique_key'] = md5(microtime() . rand()); // To prevent merging similar items in the cart
    //}

    return $cart_item_data;
}
?>