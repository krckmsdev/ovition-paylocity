<?php



function upgrade_device()
{


    global $product;
    $current_user = wp_get_current_user();
    $user_name = $current_user->display_name;
    $first_name = $current_user->first_name;
    $last_name = $current_user->last_name;
    $uemail = $current_user->user_email;
    // if (isset($_SESSION['order_for_other']) && !empty($_SESSION['order_for_other'])) {
    //     $uemail = $_SESSION['order_for_other'];
    // }
    // $data = ['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""];
    // $result = lookup_api($data);
    //$result = json_decode($result,true);

     if(isset($_SESSION['order_for_other']) && !empty($_SESSION['order_for_other'])){
            $empId = $_SESSION['order_for_other'];
           $result = lookup_api(['EmailAddress' => "", "PhoneNumber" => "", "UserId" =>  $empId]);
        }else{
            $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
        }
       

    /*  echo '<pre>';
       print_r($_SESSION);
      echo '</pre>'; */

    $accessory_options = accessory_options([
        "Carrier" => "Rogers Wireless",
        "DeviceModel" => "Apple iPhone SE (2022)"
    ]);


    $service_types = explode(',', $result['data']['ServiceType']);
    $SubscriptionNumber = explode(',', $result['data']['SubscriptionNumber']);
    $WirelessCarrier = explode(',', $result['data']['WirelessCarrier']);
    $DeviceModel = explode(',', $result['data']['DeviceModel']);
    $CarrierStatus = explode(',', $result['data']['CarrierStatus']);
    $BillableCostCentre = explode(',', $result['data']['BillableCostCentre']);
    $ContractExpirationDate = explode(',', $result['data']['ContractExpirationDate']);

    $clean_service_types = array_filter(array_map('trim', $service_types), function ($value, $key) {
        return $value !== "" && trim($key) !== "";
    }, ARRAY_FILTER_USE_BOTH);

    $service_type_fst_index = array_keys($clean_service_types)[0];

    $api_res = $result['data'];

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

    if (!empty($result['data']) &&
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

    $filteredData = array_intersect_key($api_res, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ServiceType']));
    ?>

    <div>
        <h4>Device Owner Information Section:</h4>

        <?php
        wp_nonce_field('emp_nonce', 'emp_nonce_field');

        // Split the string by '–'
        $product_name = explode(' – ', $product->get_name());

        // Trim the result to remove any leading or trailing spaces
        $product_name = trim($product_name[1]);

        //echo $product_name; 
    


        ?>
        <input type="hidden" id="proSku" value="<?php echo $product->get_sku() ?>">
        <input type="hidden" id="proName" value="<?php echo $product_name; ?>">
        <input type="hidden" class="tcoprice" name="tcoprice" value="">
        <input type="hidden" id="request_type" name="request_type" value="Iron Mountain: Upgrade / Replace Device">
        <input type="hidden" name="EquipmentPrice" value="" />
        <input type="hidden" name="upgradeDeviceModel" value="" />

        <!--<span>Email Address:</span>
    

 


    <input type="email" name="uemail" id="uemail" value="<?php // echo $uemail; ?>" readonly  />-->
        <span>Employee Id</span>
        <span class="wcpa_required_ast">*</span>
        <input type="email" name="uid" id="uid" value="<?php echo $result['data']['EmployeeId']; ?>" readonly />


        <?php /* if(!current_user_can( 'employee' )){ ?>
   <p>*Ordering on behalf of someone?  Enter email address of new device owner and <a class="update-employee-details" href="javascript:void(0)" style="font-weight: bold; color: #005293;">click HERE </a> to update the user information.</p>
   <?php }  */ ?>
        <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest">

            Unable to find information for the email address entered, we can not proceed with this request.
        </p>


        <?php
        //if (stripos($product->get_sku(), "new") !== false ||  $result['data']['PhoneNumber'] != "")
        //
        if (stripos($product->get_sku(), "new") === false) {
            if ($result['data']['PhoneNumber'] != "") {


                ?>
                <div>
                    <span>Mobile Number: </span>
                    <select name="mobileNo" id="mopbileNo" class="customselect">
                        <option value="<?php echo $result['data']['PhoneNumber']; ?>">
                            <?php echo $result['data']['PhoneNumber']; ?>
                        </option>
                    </select>
                </div>

            <?php
            }
        }
        ?>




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
            } elseif ($result['data']['ContractExpirationDate'] == "") {
                $eligibleToUpgrade = "Yes";
            }


            //}
        
            ?>

        <?php if ($eligibleToUpgrade == "Yes" && $product->get_sku() == 'caadmin-product-oobo-new') { ?>

            <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest">

                Please note that the user already has an active mobile number. Please proceed if ordering an additional device
                for this user.
                If you are upgrading an existing mobile number, please <a itemprop="url"
                    href="product/caadmin-order-on-behalf-of-existing-number" target="_self">click HERE </a> and submit an
                Upgrade Request.
            </p>
        <?php } ?>



        <?php /*
   <div>
       <span>Wireless Carrier: </span>
       <select name="wirelessCarrier" id="wirelessCarrier" class="customselect">
           <option value="">
           <?php echo $result['data']['Operator'] ;?>
           </option>
       </select>


   </div>
   */
        ?>
        <?php
        if (stripos($product->get_sku(), "new") === false) {
            if ($result['data']['PhoneNumber'] != "") {


                ?>
                <span>Wireless Carrier: </span><input type="text" name="wirelessCarrier"
                    value="<?php echo $result['data']['Operator']; ?>" />

            <?php


            }
        }
        ?>




        <?php if ($result['data']['PhoneNumber'] == "" && $product->get_sku() == 'caadmin-product-oobo-existing') { ?>

            <p style="color:red; font-weight: bold; display: none;" class="show-caadmin-product-oobo-existing">

                Please note that the user already has an active mobile number. Please proceed if ordering an additional device
                for this user.
                If you are upgrading an existing mobile number, please <a itemprop="url"
                    href="product/cadmin-order-on-behalf-of-new-service/" target="_self">click HERE </a> and submit an Upgrade
                Request.
            </p>
        <?php } ?>



        <p style="color:red; font-weight: bold; display: none;" class="show-manger-product-oobo-new">

            Please note that the user already has an active mobile number. Please proceed if ordering an additional device
            for this user.
            If you are upgrading an existing mobile number, please <a itemprop="url"
                href="product/manager-order-on-behalf-of-existing-number" target="_self">click HERE </a> and submit an
            Upgrade Request.
        </p>

        <?php if ($result['data']['PhoneNumber'] == "" && $product->get_sku() == 'manager-product-oobo-existing') { ?>

            <p style="color:red; font-weight: bold; " class="show-manager-product-oobo-existing">

                Please note that the user does not have an active mobile number..
                If this request is for a new device for an employee that currently doesn’t have a device, please <a
                    itemprop="url" href="product/manager-order-on-behalf-of-new-service" target="_self">click HERE </a> and
                submit a New Device Request.

            </p>
        <?php } ?>

        <p style="color:red; font-weight: bold; display: none;" class="show-manager-product-oobo-existing">

            Please note that the user does not have an active mobile number..
            If this request is for a new device for an employee that currently doesn’t have a device, please <a
                itemprop="url" href="product/manager-order-on-behalf-of-new-service" target="_self">click HERE </a> and
            submit a New Device Request.

        </p>


        <?php if ($product->get_sku() == 'lost-device-request') {
            //$eligibleToUpgrade = "No";
            ?>
            <span>Eligible to Upgrade: </span>

            <input type="text" name="eligibleToUpgrade" id="eligibleToUpgrade"
                value="<?php echo trim($eligibleToUpgrade); ?>" />




        <?php } ?>

        <?php if ($eligibleToUpgrade == "Yes" && $product->get_sku() == 'lost-device-request') { ?>


            <p class="showLostDeviceYesonload">

                Our records show that you are eligible for an upgrade, please select an upgrade device below:

            </p>

        <?php } ?>

        <?php if ($eligibleToUpgrade == "No" && $product->get_sku() == 'lost-device-request') { ?>
            <p class="showLostDeviceNoonload">
                Our records show that you are not eligible for an upgrade and the device selections below are listed at full
                retail price.
            </p>


        <?php } ?>

        <p class="showLostDeviceYes" style="color:black; font-weight: bold; display: none;">

            Our records show that you are eligible for an upgrade, please select an upgrade device below:

        </p>

        <p class="showLostDeviceNo" style="color:black; font-weight: bold; display: none;">
            Our records show that you are not eligible for an upgrade and the device selections below are listed at full
            retail price.
        </p>




        <div class="accordion_container">
            <div class="accordion_head">Additional Owner Information<span class="plusminus">-</span></div>
            <div class="accordion_body_">
                <span>First Name: </span><span class="wcpa_required_ast">*</span><input type="text" name="fname" readonly
                    value="<?php echo $result['data']['FirstName']; ?>" />
                <span>Last Name:</span><span class="wcpa_required_ast">*</span><input type="text" name="lname" readonly
                    value="<?php echo $result['data']['LastName']; ?>" />
                <span>Email Address</span><span class="wcpa_required_ast">*</span><input type="email" name="uemail"
                    id="uemail" value="<?php echo $result['data']['EmailAddress'];; ?>" readonly />
                <!-- <span>Country:</span><input type="text" name="country" readonly value= "<?php // echo  $result['data']['WorkCountry'] ; ?>"/>
            
            <span>GL Code:</span><input type="text" name="current_cost_centre" readonly value= "<?php // echo  $result['data']['CostCentre'] ; ?>"/>-->

                <input type="hidden" name="api_data" id="api_data"
                    value="<?php echo htmlspecialchars(json_encode($filteredData), ENT_QUOTES, 'UTF-8'); ?>">
            </div>
        </div>

        <!--<div class="accordion_container">
        <div class="accordion_head">Manager Information<span class="plusminus">-</span></div>
        <div class="accordion_body_">
            <span>Manager Name: </span><input type="text" name="manager_fname" readonly value="<?php // echo $result['data']['ManagerFirstName'].' '.$result['data']['ManagerLastName'] ; ?>"/>
            <span>Manager Email Address:</span><input type="text" name="manager_email" readonly value= "<?php // echo  $result['data']['ManagerEmailId'] ; ?>"/>
            
        </div>
    </div>-->

        <div>
            <span>Wireless Mobile Number: </span>
            <input type="text" name="mobileNo" id="mobileNo" class="mobileNo" value="<?php echo $masked; ?>" readonly>
            <input type="hidden" name="mobilenumber" value="<?php echo $Subscriptionmobile ?>" />
        </div>

        <div>
            <span>Wireless Carrier: </span>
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

        $exDate = date('d/m/Y', strtotime($ContractExpirationDate[$mobilekey]));
        $elgbToUpgrade = 0;
        $today = new DateTime();
        $compareDate = DateTime::createFromFormat('d/m/Y', $exDate);
        // Check if the given date is before or after today's date
        if ($compareDate < $today) {
            $elgbToUpgrade = 1;
        } elseif ($compareDate > $today) {
            $elgbToUpgrade = 0;
        } elseif ($exDate == "") {
            $elgbToUpgrade = 1;
        }


        //}
    
        ?>
        <input type="hidden" name="isexpired" id="isexpired" value="<?php echo $elgbToUpgrade; ?>" />
        <input type="hidden" name="ptype" id="ptype" value="upgrade" />

        <span>Eligibility Date: </span><input type="text" name="subsStatus" class="subscription_status" readonly
            value="<?php echo $givenDate; ?>" />



    <?php } ?>