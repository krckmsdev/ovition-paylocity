<?php 

function change() {
        
    
        global $product;
        $current_user = wp_get_current_user();
		$user_name = $current_user->display_name;
		$first_name = $current_user->first_name;
		$last_name = $current_user->last_name;
		$uemail = $current_user->user_email;

        // if(isset($_SESSION['order_for_other']) && !empty($_SESSION['order_for_other'])){
        //     $uemail = $_SESSION['order_for_other'];
        // }
        // //echo $uemail;
		// $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
        //$result = json_decode($result,true);

       /* $accessory_options = accessory_options([
            "Carrier" =>"Rogers Wireless",
            "DeviceModel" => "Apple iPhone SE (2022)"
        ]
        );*/

         if(isset($_SESSION['order_for_other']) && !empty($_SESSION['order_for_other'])){
            $empId = $_SESSION['order_for_other'];
           $result = lookup_api(['EmailAddress' => "", "PhoneNumber" => "", "UserId" =>  $empId]);
        }else{
            $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
        }
       
         

            $service_types = explode(',', $result['data']['ServiceType']);
            $SubscriptionNumber = explode(',', $result['data']['SubscriptionNumber']);
            $WirelessCarrier = explode(',', $result['data']['WirelessCarrier']);
            $DeviceModel = explode(',', $result['data']['DeviceModel']);
            $CarrierStatus = explode(',', $result['data']['CarrierStatus']);
            $BillableCostCentre = explode(',', $result['data']['BillableCostCentre']);
            $ContractExpirationDate = explode(',', $result['data']['ContractExpirationDate']);


            $Subscriptionmobile = '';
            $mobilekey = 0;
            $upgradeDeviceModel1 = $DeviceModel[$service_type_fst_index];
            if (isset($_SESSION['orderfor_mobile']) && !empty($_SESSION['orderfor_mobile'])) {
                $Subscriptionmobile = $_SESSION['orderfor_mobile'];
                $mobilekey = array_search($Subscriptionmobile, $SubscriptionNumber);
                $upgradeDeviceModel = $DeviceModel[$mobilekey];

            }



            $Subscriptioncarrier = '';
            // Get the current page URL safely
            $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

            // Check if the URL contains 'verizon' (case-insensitive)
            if (stripos($current_url, 'verizon') !== false) {
                $Subscriptioncarrier = "Verizon US";
            } else {
                $Subscriptioncarrier = "AT & T";
            }

            if (
                !empty($result['data']) &&
                !empty($result['data']['SubscriptionNumber']) &&
                !empty($result['data']['WirelessCarrier']) &&
                !empty($_SESSION['orderfor_mobile'])
            ) {

                $subscriptions = array_map('trim', explode(',', $result['data']['SubscriptionNumber']));
                $carriers      = array_map('trim', explode(',', $result['data']['WirelessCarrier']));

                $wirelessNumber = trim((string) $_SESSION['orderfor_mobile']);

                $wirelessNumberKey = array_search($wirelessNumber, $subscriptions, true);

                if ($wirelessNumberKey !== false && isset($carriers[$wirelessNumberKey])) {
                    $Subscriptioncarrier = $carriers[$wirelessNumberKey];
                }
            }

 
                        
            $masked = $Subscriptionmobile;
                // if ($Subscriptionmobile != '') {
                //     $masked = str_repeat('x', strlen($Subscriptionmobile) - 4) . substr($Subscriptionmobile, -4);
                // }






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


      <div>
            <span>Wireless Mobile Number: </span>
            <input type="text" name="mobileNo" id="mobileNo" class="mobileNo" value="<?php echo $masked; ?>" readonly>
            <input type="hidden" name="mobilenumber" value="<?php echo $Subscriptionmobile ?>" />
        </div>

        <div>
            <span>Current Wireless Carrier: </span>
            <input type="text" name="wirelesscarrier" id="wirelesscarrier" class="wirelesscarrier"
                value="<?php echo $Subscriptioncarrier; ?>" readonly>
            <input type="hidden" name="wirelesscarrier" value="<?php echo $Subscriptioncarrier; ?>" />
        </div>


        <span>Device Model: </span><input type="text" name="deviceModel" class="device_model" readonly
            value="<?php echo trim(get_field('device_name')); ?>" />

        <?php
        if ($ContractExpirationDate[$mobilekey] == '') {
            $givenDate = '';
        } else {
            $givenDate = convert_datetime_to_date($ContractExpirationDate[$mobilekey]);
        }


        //}
    
        ?>
     

        <span>Eligibility Date: </span><input type="text" name="subsStatus" class="subscription_status" readonly
            value="<?php echo $givenDate; ?>" />
 



                
                
                    

                    
                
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

?>
