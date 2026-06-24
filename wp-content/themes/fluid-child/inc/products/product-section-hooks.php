<?php 
function port_device_owner_information_section() {
        global $product;
        $current_user = wp_get_current_user();
        $user_name = $current_user->display_name;
        $first_name = $current_user->first_name;
        $last_name = $current_user->last_name;
        $uemail = $current_user->user_email;
        $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "IsPhonenumber" => 0]);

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
    ?>

<div>
    <h4>Device Owner Information Section:</h4>

    <?php 
    wp_nonce_field('emp_nonce', 'emp_nonce_field'); 
    $product_name = explode(' ', trim($product->get_name()));
    $product_name = explode($product_name[1], trim($product->get_name()));

    ?>
    <input type="hidden" id="proSku" value="<?php echo $product->get_sku()?>">
    <input type="hidden" id="proName" value="<?php echo trim($product_name[1]);?>">

    <span>Email Address:</span>
    <input type="email" name="uemail" id="uemail" value="<?php echo $uemail; ?>" />
    <p>*Ordering on behalf of someone? Enter email address of new device owner and <a class="employee-details-port"
            href="javascript:void(0)" style="font-weight: bold; color: #005293;">click HERE </a> to update the user
        information.</p>

    <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest">

        Unable to find information for the email address entered, we can not proceed with this request.
    </p>

    <div class="accordion_container">
        <div class="accordion_head">Additional Owner Information<span class="plusminus">+</span></div>
        <div class="accordion_body_">
            <span>First Name: </span><input type="text" name="fname" readonly
                value="<?php echo $result['data']['FirstName'] ;?>" />
            <span>Last Name:</span><input type="text" name="lname" readonly
                value="<?php echo  $result['data']['LastName'] ;?>" />
            <span>Cost Center:</span><input type="text" name="costCenter" readonly
                value="<?php echo  $result['data']['CostCentre'] ;?>" />
            <input type="hidden" name="employeeID" id="employeeID" value="<?= $result['data']['EmployeeId'] ?>" />
            <input type="hidden" name="api_data" id="api_data"
                value="<?php echo htmlspecialchars(json_encode($filteredData), ENT_QUOTES, 'UTF-8'); ?>">


        </div>

    </div>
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

    <span>Carrier: </span><input type="text" name="carrier" class="carrier_name" readonly
        value="<?php echo $WirelessCarrier[$service_type_fst_index] ;?>" />




    <span>Device Model: </span><input type="text" name="deviceModel" class="device_model" readonly
        value="<?php echo $DeviceModel[$service_type_fst_index] ;?>" />

    <!-- hide Subscription Status on 2025-04-16 -->
    <span style="display: none;">Subscription Status: </span><input type="text" name="subsStatus"
        class="subscription_status" readonly value="<?php echo $CarrierStatus[$service_type_fst_index] ;?>"
        style="display: none;" />


    <span>Service Type: </span><input type="text" name="ServiceType" class="service_types" readonly
        value="<?php echo $service_types[$service_type_fst_index] ;?>" />

    <!-- hide Cost Center 2025-04-16 -->
    <!-- <div class="current_cost_center" style="display: none;">
        <span>Please begin typing in the Cost Centre aligned to this order: </span>
        <select name="costCenter" required>
            <option value="<?php echo  $result['data']['CostCenter'] ;?>">
                <?php echo  $result['data']['CostCenter'] ;?>
            </option>
        </select>
    </div> -->

    <!-- </br>
    <div class="accordion_container">
        <div class="accordion_head">Select the Carrier You are Porting
            <span class="plusminus">+</span>
        </div>
        <div class="accordion_body">
            <div class="device-check">
                <input type="checkbox" class="wirelessCarrier" name="wirelessCarrier[]" value="Rogers Wireless">
                <label for="wirelessCarrier" class="dev-name">Rogers Wireless
                </label>
            </div>
            <div class="device-check">
                <input type="checkbox" class="wirelessCarrier" name="wirelessCarrier[]" value="TELUS Mobility">
                <label for="wirelessCarrier" class="dev-name">TELUS Mobility
                </label>
            </div>
        </div>
    </div>

    </br>

    <div class="product-pricing-details-custom-new">
        <table>
            <thead>
                <tr>
                    <th>Mobile Device</th>
                    <th>Price</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <tr style="background: #f3f1f1;">
                    <td colspan="3">
                        <div class="alert alert-warning">Please select Wireless Career and Mobile Device</div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="accordion_container accessorySelection">
        <div class="accordion_head">Accessory Selection<span class="fluid-loader-container" style="display:none;"><img
                    class="fluid-loader" src="<?php echo ASSETS; ?>/images/loading.gif" /></span>
            <span class="plusminus">+</span>
        </div>
        <div class="accordion_body">
            <div class="alert alert-warning">Please select Wireless Career and Mobile Device</div>
        </div>
    </div> -->

</div>

<?php 
}
//add_filter('woocommerce_add_cart_item_data', 'port_add_cart_item_data', 10, 2);
function port_add_cart_item_data($cart_item_data, $product_id) {
   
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
   
    return $cart_item_data;
}
?>