<?php 

function accessories_device() {
        
    
        global $product;
        $current_user = wp_get_current_user();
		$user_name = $current_user->display_name;
		$first_name = $current_user->first_name;
		$last_name = $current_user->last_name;
		$uemail = $current_user->user_email;
		$result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "IsPhonenumber" => 0]);
        //$result = json_decode($result,true);

       
        $service_types = explode(',',$result['data']['ServiceType']);
        $SubscriptionNumber = explode(',',$result['data']['SubscriptionNumber']);
        $WirelessCarrier = explode(',',$result['data']['WirelessCarrier']);
		$DeviceModel = explode(',',$result['data']['DeviceModel']);  
		$CarrierStatus = explode(',',$result['data']['CarrierStatus']);  
		$BillableCostCentre = explode(',',$result['data']['BillableCostCentre']);

        $clean_service_types = array_filter(array_map('trim', $service_types), function($value, $key) {
            return $value !== "" && trim($key) !== "";
        }, ARRAY_FILTER_USE_BOTH);
		 
		$service_type_fst_index = array_keys($clean_service_types)[0];

        $api_res = $result['data'];

        $filteredData = array_intersect_key($api_res, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier']));


        //echo json_encode($filteredData);

        //echo htmlspecialchars(json_encode($filteredData), ENT_QUOTES, 'UTF-8');

        

        $accessory_options = accessory_onlyorder_options([
            "Carrier" =>"Rogers Wireless",
            "DeviceModel" => "Apple iPhone SE (2022)"
        ]);


?>

<div>
    <h4>Device Owner Information Section:</h4>

    <?php 
        wp_nonce_field('emp_nonce', 'emp_nonce_field'); 

        // Split the string by '–'
        $product_name = explode(' – ', $product->get_name());

        // Trim the result to remove any leading or trailing spaces
        $product_name = trim($product_name[1]);

        echo $product_name; 
        
        ?>
    <input type="hidden" id="proSku" value="<?php echo $product->get_sku()?>">
    <input type="hidden" id="proName" value="<?php echo $product_name;?>">

    <span>Email Address:</span>
    <input type="email" name="uemail" id="uemail" value="<?php echo $uemail; ?>" />


    <p>*Ordering on behalf of someone? Enter email address of new device owner and <a class="employee-details"
            href="javascript:void(0)" style="font-weight: bold; color: #005293;">click HERE </a> to update the user
        information.</p>

    <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest">

        Unable to find information for the email address entered, we can not proceed with this request.
    </p>

    <?php //if (trim($result['data']['PhoneNumber'])!="") { 
			
			
            // Set the date to compare
            $givenDate = date('d/m/Y', strtotime($result['data']['ContractExpirationDate']));
            $eligibleToUpgrade = "";
            // Create DateTime objects
            $today = new DateTime();
            $compareDate = DateTime::createFromFormat('d/m/Y', $givenDate);

            // Check if the given date is before or after today's date
            if ($compareDate < $today) {
                $eligibleToUpgrade = "Yes";
            } elseif ($compareDate > $today) {
                $eligibleToUpgrade = "No";
            } elseif($result['data']['ContractExpirationDate']=="") {
                $eligibleToUpgrade = "No";
            }
         
           
        //}

        ?>



    <div class="accordion_container">
        <div class="accordion_head">Additional Owner Information<span class="plusminus">+</span></div>
        <div class="accordion_body_">
            <span>First Name: </span><input type="text" name="fname" readonly
                value="<?php echo $result['data']['FirstName'] ;?>" />
            <span>Last Name:</span><input type="text" name="lname" readonly
                value="<?php echo  $result['data']['LastName'] ;?>" />
            <!-- <span>LOS Cost Centre:</span><input type="text" name="current_cost_centre" readonly
                value="<?php echo  $result['data']['CostCentre'] ;?>" /> -->
            <span>Cost Centre:</span><input type="text" name="costCenter" readonly
                value="<?php echo  $result['data']['CostCentre'] ;?>" />

        </div>
    </div>




    <input type="hidden" name="api_data" id="api_data"
        value="<?php echo htmlspecialchars(json_encode($filteredData), ENT_QUOTES, 'UTF-8'); ?>">

    <div>
        <span>Wireless Mobile Number: </span>
        <select name="mobileNo" id="mobileNo" class="customselect">

            <?php foreach($SubscriptionNumber as $MobileNo) {?>
            <option <?php if ($SubscriptionNumber[$service_type_fst_index]==$MobileNo) echo "selected" ;?> value="
                <?php  echo $MobileNo ;?>">
                <?php echo $MobileNo ;?>
            </option>
            <?php } ?>
        </select>
    </div>

    <span>Carrier: </span><input type="text" name="carrier_name" class="carrier_name" readonly
        value="<?php echo $WirelessCarrier[$service_type_fst_index] ;?>" />




    <span>Device Model: </span><input type="text" name="device_model" class="device_model" readonly
        value="<?php echo $DeviceModel[$service_type_fst_index] ;?>" />


    <span>Subscription Status: </span><input type="text" name="subscription_status" class="subscription_status" readonly
        value="<?php echo $CarrierStatus[$service_type_fst_index] ;?>" />


    <span>Service Type: </span><input type="text" class="service_types" name="service_types" readonly
        value="<?php echo $service_types[$service_type_fst_index] ;?>" />


    <!--
    <div class="current_cost_center">
        <span>Please begin typing in the Cost Centre aligned to this order: </span>
        <select name="costCenter" required>
            <option value="<?php echo  $result['data']['CostCenter'] ;?>">
                <?php echo  $result['data']['CostCenter'] ;?>
            </option>
        </select>
    </div>

    </br>


    <div class="accordion_container mobile-device">
        <div class="accordion_head accordion_head_accessories_page">Accessory Selection<span
                class="fluid-loader-container" style="display:none;"><img class="fluid-loader"
                    src="<?php echo ASSETS; ?>/images/loading.gif" /></span>
            <span class="plusminus">+</span>
        </div>
        <div class="accordion_body">


        </div>
    </div>

    <div class="wcpa_wrap ">

        <div class="wcpa_row wcpa_row_index_0">
            <div id="header_6555715310" class="wcpa_field_wrap price_heading wcpa_type_header wcpa_label_pos_disable  wcpa_desc_pos_above      wcpa-col-6
                wcpa_col_index_0  ">
                <h6 class="wcpa_field">Pricing Details *Hardware pricing is a one-time charge.</h6>
            </div>
        </div>

        <div class="TotalAccessoriesPrice">
            <label class="wcpa_field_label">Total Cost of Accessories</label>
            <span class="wcpa_field_price">$0.00</span>
            <input type="hidden" class="calculatePrice" name="TotalAccessoriesPrice" value="0.00">
        </div>
    </div>-->

</div>

<?php } ?>