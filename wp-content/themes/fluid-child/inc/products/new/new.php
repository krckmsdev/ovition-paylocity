<?php 

function new_device() {
        
    
        global $product;
        $current_user = wp_get_current_user();
		$user_name = $current_user->display_name;
		$first_name = $current_user->first_name;
		$last_name = $current_user->last_name;

		$uemail = $current_user->user_email;

   

    //    print_r($current_user);

    //    echo"-----------";


        if(isset($_SESSION['order_for_other']) && !empty($_SESSION['order_for_other'])){
            $empId = $_SESSION['order_for_other'];
           $result = lookup_api(['EmailAddress' => "", "PhoneNumber" => "", "UserId" =>  $empId]);
        }else{
            $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
        }
       
        // echo $uemail;


		


         //print_r($result);


    



        //$result = json_decode($result,true);

       /* $accessory_options = accessory_options([
            "Carrier" =>"Rogers Wireless",
            "DeviceModel" => "Apple iPhone SE (2022)"
        ]
        );*/




        //$accessory_options = accessory_options([]);
		// echo '<pre>';
		// print_r($accessory_options);
		// echo '</pre>';


?>

<div>
    <h4>Device Owner Information Section:</h4>

    <?php 
    wp_nonce_field('emp_nonce', 'emp_nonce_field'); 

    // Split the string by '–'
    $product_name = explode(' ', trim($product->get_name()));
	$product_name = explode($product_name[1], trim($product->get_name()));
    // Trim the result to remove any leading or trailing spaces
    

    //echo "@@@@@@@@@@@@@@".$product_name[1]; 
     
    
    
    ?>
    <input type = "hidden"  id="proSku" name="proSku" value ="<?php echo $product->get_sku()?>">
    <!-- <input type = "hidden"  id="proName" name="proName" value ="<?php //echo trim($product_name[1]);?>"> -->

    <input type = "hidden"  id="proName" name="proName" value ="<?php echo trim(get_field('device_name'));?>">
    <input type = "hidden"  id="request_type" name="request_type" value ="Iron Mountain: New Device / New Service">
    
    
    <!--<span>Email Address</span>
    <span class="wcpa_required_ast">*</span>
    <input type="email" name="uemail" id="uemail" value="<?php // echo $uemail; ?>" readonly  />-->

    <span>Employee Id</span>
    <span class="wcpa_required_ast">*</span>
    <input type="email" name="uid" id="uid" value="<?php echo $result['data']['EmployeeId']; ?>" readonly  />


   

    <?php /* if(!current_user_can( 'employee' )){ ?>
   
   <p>*Ordering on behalf of someone?  Enter email address of new device owner and <a class="employee-details" href="javascript:void(0)" style="font-weight: bold; color: #005293;">click HERE </a> to update the user information.</p>
   
   <?php } */ ?>
    

    <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest" >

    Unable to find information for the email address entered, we can not proceed with this request.
    </p>


    <div class="accordion_container">
        <div class="accordion_head">Additional Owner Information<span class="plusminus">+</span></div>
        <div class="accordion_body_">
            <span>First Name </span><span class="wcpa_required_ast">*</span><input type="text" name="fname" readonly value="<?php echo $result['data']['FirstName'] ;?>"/>
            <span>Last Name</span><span class="wcpa_required_ast">*</span><input type="text" name="lname" readonly value= "<?php echo  $result['data']['LastName'] ;?>"/>
            <span>Email Address</span><span class="wcpa_required_ast">*</span><input type="email" name="uemail" id="uemail" value="<?php  echo $result['data']['EmailAddress']; ?>" readonly  />
            <!--<span>Country</span><input type="text" name="country" readonly value= "<?php // echo  $result['data']['WorkCountry'] ;?>"/>-->
           <!-- <span>GL Code</span><input type="text" name="current_cost_centre" readonly value= "<?php //echo  $result['data']['CostCentre'] ;?>"/>-->
        </div>
    </div>

    <!--<div class="accordion_container">
        <div class="accordion_head">Manager Information<span class="plusminus">+</span></div>
        <div class="accordion_body">
            <span>Manager Name: </span><input type="text" name="manager_fname" readonly value="<?php //echo $result['data']['ManagerFirstName'].' '.$result['data']['ManagerLastName']; ?> "/>
            <span>Manager Email Address</span><input type="text" name="manager_email" readonly value= "<?php //echo  $result['data']['ManagerEmailId'] ;?>"/>
        </div>
    </div>-->
<?php
/*
    <span>Wireless Carrier</span>
    <span class="wcpa_required_ast">*</span>
    

    <?php if(current_user_can( 'client_admin' )){ ?>

       

        <select name="wirelessCarrier" id="wirelessCarrier" class="customselect">

                            <option value=" ">
                                 </option>
        </select>

    <?php } else {?>

        <input type="text" name="wirelessCarrier" id="wirelessCarrier" value="" />

    <?php } ?>
   
*/?>


       



                
                
                    

                    
                
</div>

<?php 
}
// Validate the select field before adding to cart
/*add_filter('woocommerce_add_to_cart_validation', function($passed, $product_id, $quantity) {
    if (empty($_POST['costCenter'])) {
        wc_add_notice(__('Please select Cost Centre before adding to cart.', 'woocommerce'), 'error');
        return false;
    }
    return $passed;
}, 10, 3);*/
/*
*
*/
//add_filter('woocommerce_add_cart_item_data', 'custom_add_cart_item_data', 10, 2);
function custom_add_cart_item_data($cart_item_data, $product_id) {
    if (isset($_POST['TotalAccessoriesPrice']) && isset($_POST['TotalAccessoriesPrice'])) {
        $cart_item_data['TotalAccessoriesPrice'] = sanitize_text_field($_POST['TotalAccessoriesPrice']);


         $acc_qtys = $_POST['acc_qty'];
        $devices = $_POST['mob_device'];
        foreach($devices as $index =>$device){
            $qty_index = strtolower(str_replace(' ', '-', $device));
            $qty = $acc_qtys[$qty_index];
            $mobile_device_html .= $device.'(QTY:'.$qty.')';
            if ($index < count($devices) - 1) {
                $mobile_device_html .= ', ';
            }
        }

        $cart_item_data['mob_device'] = sanitize_text_field($mobile_device_html);
        $cart_item_data['unique_key'] = md5(microtime().rand()); // Ensure unique cart item
    }
    if (isset($_POST['EquipmentPrice']) && isset($_POST['product-quantity-new'])) {
        $totalEquipmentPrice = $_POST['EquipmentPrice'] * $_POST['product-quantity-new'];
        $cart_item_data['totalEquipmentPrice'] = $totalEquipmentPrice;
        $cart_item_data['totalEquipmentQty'] = $_POST['product-quantity-new'];
        $cart_item_data['deviceModel'] = $_POST['deviceModel'];
    }
    if (isset($_POST['tcoprice']) && isset($_POST['product-quantity-new-ownership'])) {
        $tcoprice = $_POST['tcoprice'] * $_POST['product-quantity-new-ownership'];
        $cart_item_data['tcoprice'] = $tcoprice;
    }
   /* if(isset($_POST['request_type'])){
        $cart_item_data['request_type'] = $_POST['request_type'];
    }*/
   
    return $cart_item_data;
}
//add_action('woocommerce_before_calculate_totals', 'custom_update_cart_price', 10, 1);
function custom_update_cart_price($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    if ( did_action( 'woocommerce_before_calculate_totals' ) >= 2 )
        return;

    foreach ($cart->get_cart() as $cart_item) {
        $TotalAccessoriesPrice = 0;
        if (isset($cart_item['TotalAccessoriesPrice'])) {
            $TotalAccessoriesPrice = (float) $cart_item['TotalAccessoriesPrice'];
           
        }
        $tcoprice = 0;
        if (isset($cart_item['tcoprice'])) {
            $tcoprice = (float) $cart_item['tcoprice'];
           
        }
        $totalEquipmentPrice = 0;
        if (isset($cart_item['totalEquipmentPrice'])) {
            $totalEquipmentPrice = (float) $cart_item['totalEquipmentPrice'];
           
        }
        $cart_item['data']->set_price($TotalAccessoriesPrice+$tcoprice+$totalEquipmentPrice+$cart_item['data']->get_price());
    }
}
/*
*Display Custom Meta in Cart & Checkout
*/
//add_filter('woocommerce_get_item_data', 'custom_display_cart_item_meta', 20, 2);
function custom_display_cart_item_meta($item_data, $cart_item) {
    if (isset($cart_item['TotalAccessoriesPrice'])) { 
       
        $item_data[] = array(
            'name'  => __($cart_item['deviceModel'], 'your-text-domain'),
            'value' => '(QTY:'.$cart_item['totalEquipmentQty'].')',
        );
        $item_data[] = array(
            'name'  => __('Total Cost of Ownership (Annual)', 'your-text-domain'),
            'value' => '($'.$cart_item['tcoprice'].')',
        );
        $item_data[] = array(
            'name'  => __('Accessories', 'your-text-domain'),
            'value' => $cart_item['mob_device'],
        );
        $item_data[] = array(
            'name'  => __('Total Cost of Accessories', 'your-text-domain'),
            'value' => esc_html('($'.$cart_item['TotalAccessoriesPrice'].')'),
        );
    }
    return $item_data;
}
/*
*Save Custom Meta to Order
*/
//add_action('woocommerce_checkout_create_order_line_item', 'custom_save_order_item_meta', 20, 4);
function custom_save_order_item_meta($item, $cart_item_key, $values, $order) {
     if (isset($values['mob_device'])) {
         $item->add_meta_data('Accessories', $values['mob_device'], true);
     }
    if (isset($values['TotalAccessoriesPrice'])) {
        $item->add_meta_data('Total Cost of Accessories', '($'.$values['TotalAccessoriesPrice'].')', true);
    }
}
?>
