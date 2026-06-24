<?php 
function wc_add_cart_item_data_for_new_device($data){
	 if (isset($data['TotalAccessoriesPrice']) && isset($data['TotalAccessoriesPrice'])) {
        $cart_item_data['TotalAccessoriesPrice'] = sanitize_text_field($data['TotalAccessoriesPrice']);


         $acc_qtys = $data['acc_qty'];
       

        /*$cart_item_data['mob_device'] = sanitize_text_field($mobile_device_html);*/
        $cart_item_data['unique_key'] = md5(microtime().rand()); // Ensure unique cart item
    } 
       /* $devices = $data['mob_device'];
        
        foreach($devices as $index =>$device){
            $qty_index = strtolower(str_replace(' ', '-', $device));
            $qty = $acc_qtys[$qty_index];
            $mobile_device_html .= $device.'(QTY:'.$qty.')';
            if ($index < count($devices) - 1) {
                $mobile_device_html .= ', ';
            }
        }*/
        /* $devices = $data['mob_device'];
	

   if(!empty($devices)){ 
        $mobile_device_html = "";
        foreach($devices as $index =>$device){
            $device = json_decode(stripslashes($device), true);
		
            $price = $device['price'];
            $name = $device['name'];
            $qty_index = strtolower(str_replace(' ', '-', $name));
            $qty = $acc_qtys[$qty_index];
			
            $mobile_device_html .= $name.'(QTY:'.$qty.'):$'.number_format($price, 2);
            if ($index < count($devices) - 1) {
                $mobile_device_html .= ', ';
            }
        }
        $cart_item_data['mob_device'] =$mobile_device_html;
    }*/
    if(isset($data['mob_device']) && count($data['mob_device']) > 0 ){ 
        $cart_item_data['mob_device'] = $data['mob_device'];
        $cart_item_data['acc_qty'] = $acc_qtys;
    }
    if (isset($data['EquipmentPrice']) && isset($data['product-quantity-new'])) {
        $totalEquipmentPrice = $data['EquipmentPrice'] * $data['product-quantity-new'];
        $cart_item_data['totalEquipmentPrice'] = $totalEquipmentPrice;
        $cart_item_data['totalEquipmentQty'] = $data['product-quantity-new'];
         $cart_item_data['deviceModel'] = $data['deviceModel'];
		$cart_item_data['EquipmentPrice'] = $data['EquipmentPrice'];
    }
    if (isset($data['tcoprice']) && isset($data['product-quantity-new-ownership'])) {
		$cart_item_data['tcoItemprice'] = $data['tcoprice'];
        $tcoprice = $data['tcoprice'] * $data['product-quantity-new-ownership'];
        $cart_item_data['tcoprice'] = $tcoprice;
    }
	
        $cart_item_data['uid']   = $data['uid'];
        $cart_item_data['fname'] = $data['fname'];
        $cart_item_data['lname'] = $data['lname'];
        $cart_item_data['current_cost_centre'] = $data['current_cost_centre'];
        $cart_item_data['costCenter'] = $data['costCenter'];
        $cart_item_data['uemail'] = $data['uemail'];
        $cart_item_data['deviceModel'] = isset($data['proName']) ? $data['proName'] : '';
        $cart_item_data['managerFname'] = $data['manager_fname'];
        $cart_item_data['managerLname'] = $data['manager_lname'];        
        $cart_item_data['managerEmail'] = $data['manager_email'];
        $cart_item_data['request_type'] = $data['request_type'];
        $cart_item_data['country'] = $data['country'];

    //   echo '<pre>';
    //   print_r($cart_item_data);
    //   echo '</pre>';
//create_log('cart items '. var_export($cart_item_data, true));
   // $cart_item_data['unique_key'] = md5(microtime().rand()); // To prevent merging similar items in the cart
    return $cart_item_data;
}
?>