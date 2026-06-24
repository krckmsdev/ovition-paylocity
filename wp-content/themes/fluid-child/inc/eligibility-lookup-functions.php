<?php
add_shortcode('elg_lookup', 'eligibility_lookup');
function eligibility_lookup()
{
    ?>
    <style>
        a.upgrad-cop-dev-button {
            background: #005293;
            color: #fff;
            padding: 13px 40px;
            display: inline-block;
            border-radius: 29px;
            font-weight: 400;
            letter-spacing: 1px !important;
            font-size: 13px;
            line-height: 21px;
        }

        a:hover.upgrad-cop-dev-button {
            background: #333;
        }

        .topfield {
            display: flex;
            justify-content: space-between;
        }

        .innerdiv {
            width: 30%;
        }

        .innerdiv input {
            margin-top: 8px !important;
        }

        .toptext {
            text-align: center;
            font-size: 18px;
            font-weight: 500;
            color: #000;
            padding: 0 0 19px;
        }

        .innerdiv {
            color: #000;
        }

        .lookup {
            background: #005293 !important;
            color: #fff !important;
            margin-left: 10px !important;
        }

        .botbottom {
            text-align: center;
        }

        .customselectDrop {
            padding: 11px;
            background: #fff;
            border: 1px solid #ccc;
            font-weight: 300;
            color: #7e7e7e;
            margin: 10px 8px 15px 0;
            width: 100%;
        }

        .infodivs {
            width: 100%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .infoinnerdiv input {
            margin: 0 !important;
            border: none !important;
            font-weight: 500 !important;
            border: 1px solid #e5e5e5 !important;
        }

        .infoinnerdiv {
            width: 48%;
            display: block;
            align-items: center;
            margin-bottom: 17px;
        }

        .infoinnerdiv span {
            width: 230px;
            color: #000;
        }

        .inFo h4 {
            text-align: center;
        }

        .eligibility-header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0 0 25px;
        }

        .eligibility-header div {
            padding: 0 15px;
            margin: 0 !important;
        }

        .eligibility-header select,
        .eligibility-header input {
            margin: 10px 0 !important;
        }
    </style>
    <?php
    $current_user = wp_get_current_user();
    $user_name = $current_user->display_name;
    $first_name = $current_user->first_name;
    $last_name = $current_user->last_name;
    $uemail = $current_user->user_email;


    if (  in_array( 'employee', (array) $current_user->roles, true ) || 
        in_array( 'client_admin', (array) $current_user->roles, true ) ) {

            $result = lookup_api_terminateduser(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
    }else{
            $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
    }
    

    
    $hide_for_employee = 'no';
    $hide_for_employee_cls = 'block';
    if (  in_array( 'employee', (array) $current_user->roles, true ) ) 
    {
        $hide_for_employee = 'yes';
        $hide_for_employee_cls = 'none';
    }
    ?>
    <style>
        div.toptext{
            display: <?php echo $hide_for_employee_cls;?>;
        }
    </style>
    <?php

    // echo '<pre>';
    //     print_r($result);
    // echo '</pre>';
    //$result = json_decode($result,true);
    $AssetModel =  explode(',', $result['data']['AssetModel']);
    $service_types = explode(',', $result['data']['ServiceType']);
    $SubscriptionNumber = explode(',', $result['data']['SubscriptionNumber']);
    $WirelessCarrier = explode(',', $result['data']['WirelessCarrier']);
    $DeviceModel = explode(',', $result['data']['DeviceModel']);
    $CarrierStatus = explode(',', $result['data']['CarrierStatus']);
    $ContractExpirationDate = explode(',', $result['data']['ContractExpirationDate']);
    $BillableCostCentre = explode(',', $result['data']['BillableCostCentre']);
    $losCostCentre = explode(',', $result['data']['LOSCostCentre']);
    $EmailAddress = explode(',', $result['data']['EmailAddress']);
    $EmployeeId = explode(',', $result['data']['EmployeeId']);
    //print_r($EmployeeId);

    //print_r($SubscriptionNumber);

    $clean_service_types = array_filter(array_map('trim', $service_types), function ($value, $key) {
        return $value !== "" && trim($key) !== "";
    }, ARRAY_FILTER_USE_BOTH);

    $service_type_fst_index = array_keys($clean_service_types)[0];

    $api_res = $result['data'];

    $filteredData = array_intersect_key($api_res, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
    ?>

    <form>
        <div class="topfield eligibility-header">
            <div class="eligibility-title">Lookup By:</div>
            <div class="innerdiv">
                 <select name="searchBy" id="searchBy" class="customselect" style="width: 100%; margin-left: 0;"  <?php if(current_user_can( 'employee' )){ echo 'disabled="disabled"';} ?>>
                    <option value="email" selected> Employee ID </option>
                    <option value="mobileNumber"> Mobile Number </option>
                </select>               
            </div>
            <div class="innerdiv">
               
                <input type="text" name="searchItem" id="searchItem" value="<?php echo $result['data']['EmployeeId'];?>" placeholder="Enter Lookup Item."  <?php if(current_user_can( 'employee' )){ echo 'readonly="readonly"';} ?> />
                <!-- <input type="email" name="uemail" id="uemail" value="<?php // echo $uemail; ?>" /> -->
            </div>

            

            

        </div>
        <?php if(!current_user_can( 'employee' )){ ?>
        <div class="botbottom"><input type="submit" class="button lookup" value="Submit Lookup Request"></div>
        <?php } ?>
    </form>


    <?php if (empty($result['data']['EmployeeId']) && empty($result['data']['SubscriptionNumber'])) { ?>

         <p style="color:red; font-weight: bold;" class="employelookup_msg " >

           Unable to find information for the Employee ID entered, we can not proceed with this request.
        </p>

    <?php } else{ ?>

        <p style="color:red; font-weight: bold; display: none;" class=" employelookup_msg"></p>

    <?php } ?>


    <div class="inFo">

        <h4>Employee Mobile Subscription Information</h4>

        <div class="inFoContent">
            <div class="infodivs">

                <div class="infoinnerdiv">
                    <span>Email Address: </span><input type="text" name="email_address"
                        value="<?php echo $result['data']['EmailAddress']; ?>" readonly="readonly" />
                </div>
                <div class="infoinnerdiv" style="display:none;" id="userIdDiv">
                    <span>User ID: </span><input type="text" name="user_id"
                        value="<?php echo $result['data']['EmployeeId']; ?>" readonly="readonly" />
                </div>
                <div class="infoinnerdiv">
                    <span>First name: </span><input type="text" name="fname"
                        value="<?php echo $result['data']['FirstName']; ?>" readonly="readonly" />
                </div>
                <?php
                if($ContractExpirationDate[$service_type_fst_index] == ''){
                    $givenDate = '';
                }else{
                    $givenDate = convert_datetime_to_date($ContractExpirationDate[$service_type_fst_index]);
                } 
              
                ?>
                
                <div class="infoinnerdiv">
                    <span>Contract / Eligible Date:</span>                   
                    <input type="text" name="endDate" value="<?php echo $givenDate; ?>" readonly="readonly" />
                </div>

                <div class="infoinnerdiv">
                    <span>Last name:</span><input type="text" name="lname"
                        value="<?php echo $result['data']['LastName']; ?>" readonly="readonly" />
                </div>

                <div class="infoinnerdiv">
                    <span>Device Model:</span><input type="text" name="device_model"
                        value="<?php echo $DeviceModel[$service_type_fst_index]; ?>" readonly="readonly" />
                </div>

                <div class="infoinnerdiv">
                    <span>Mobile Number:</span>

                    <select name="mopbileNo" class="customselect lookupmobileno" style="width: 100%; margin-left: 0;">

                        <?php foreach ($SubscriptionNumber as $MobileNo) { ?>
                            <option <?php if ($SubscriptionNumber[$service_type_fst_index] == $MobileNo)
                                echo "selected"; ?>
                                value="<?php echo $MobileNo; ?>">
                                <?php echo $MobileNo; ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <!-- <div class="infoinnerdiv" >
                    <span>Subscription Status:</span><input type="text" name="carrier_status"
                        value="<?php //echo $CarrierStatus[$service_type_fst_index]; ?>" readonly="readonly" />
                </div> -->

                <div class="infoinnerdiv">
                    <span>Wireless Carrier:</span><input type="text" name="carrier_name"
                        value="<?php echo $WirelessCarrier[$service_type_fst_index]; ?>" readonly="readonly" />
                </div>

                <!-- <div class="infoinnerdiv">
                    <span>Upgrade Eligible Date:</span><input type="text" name="endDate"
                        value="<?php echo convert_datetime_to_date($ContractExpirationDate[$service_type_fst_index]); ?>" readonly="readonly" />
                </div> -->

                <!-- <div class="infoinnerdiv">
                    <span>Eligible to Upgrade:</span><input type="text" name="upgradeStat"
                        value="<?php echo checkEligibility($ContractExpirationDate[$service_type_fst_index]); ?>" readonly="readonly" />
                </div>

                 <div class="infoinnerdiv">
                    <span>GL Code:</span><input type="text" name="gl_code"
                        value="<?php echo $losCostCentre[$service_type_fst_index]; ?>" readonly="readonly" />
                </div> -->

                

                
            </div>

            <div class="clearfix"></div>
            <input type="hidden" name="api_data" id="api_data"
                value="<?php echo htmlspecialchars(json_encode($filteredData), ENT_QUOTES, 'UTF-8'); ?>">

            <?php /*
            if (current_user_can('client_admin')) {
                $upgradeLink = "/product-category/cadmin/cadmin_upgrade_device/telus_upgrade_device";
            } else if (current_user_can('manager')) {
                $upgradeLink = "/product-category/manager/manager_upgrade_device/telus_upgrade_device-manager_upgrade_device";
            } else {
                $upgradeLink = "/product-category/employee/employee_upgrade_device/telus_upgrade_device-employee_upgrade_device";
            }
            ?>

            

            <div class="botbottom">
                <a href="<?php echo $upgradeLink; ?>" target="_blank" class="upgrad-cop-dev-button">Click to Upgrade
                    Corporate Device</a>
            </div>
            <div class="showResponse"></div>
        </div>
    </div>

    <?php */
}
function formatDate($dateStr) {
	echo 'Get Param - '. $dateStr;
    // Convert to DateTime object
    $date = DateTime::createFromFormat('d/m/Y', $dateStr);

    // Get the day, month, and year
    $day = $date->format('j'); // Day without leading zeros
    $month = $date->format('F'); // Full month name
    $year = $date->format('Y'); // Year

    // Add the suffix (st, nd, rd, th) for the day
    // $suffix = ($day % 10 == 1 && $day != 11) ? 'st' :
    //           ($day % 10 == 2 && $day != 12) ? 'nd' :
    //           ($day % 10 == 3 && $day != 13) ? 'rd' : 'th';

    // Format the date as "9th April, 2027"
    $convertedDate = $day . " " . $month . ", " . $year;
    echo 'Return Date - '. $convertedDate;
	return $convertedDate;
}

function convert_datetime_to_date($datetime_string)
{
	
    if ($datetime_string == ' ') {
        return null;
    } else {
        $datetime_string = str_replace("\s", ',', $datetime_string);
        $datetime_string = str_replace(',,', ',', $datetime_string);
        $datetime_string = str_replace(',', ' ', $datetime_string);

        // Attempt to create a DateTime object from the input string.
        try {
            $datetime = new DateTime($datetime_string);
        } catch (Exception $e) {
            // Handle invalid date/time strings gracefully.
            return 'Invalid Date'; // Or throw an exception, log an error, etc.
        }
		
        
        // Format the DateTime object to a date-only string (YYYY-MM-DD).
        return $datetime->format('d F Y');
    }
}

function checkEligibility($ContractExDate)

{
    if ($ContractExDate == ' ' || $ContractExDate == null || $ContractExDate == '') {
        return 'Yes';
    } else {
        $ContractExDate = str_replace("\s", ',', $ContractExDate);
        $ContractExDate = str_replace(',,', ',', $ContractExDate);
        $ContractExDate = str_replace(',', ' ', $ContractExDate);

        $exdate = date('M d Y', strtotime($ContractExDate));
        $currentDate = date('M d Y');
		
        if ( $exdate <= $currentDate) {
            return 'Yes';
        } else {
            return 'No';
        }
    }
}
?>