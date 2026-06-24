<?php
/*
* LOOKUP API : http://20.48.178.28:8090/ApprRequest.svc/FetchFraserEquipmentDetails
http://20.48.178.28:8090/ApprRequest.svc/FetchFraserAccessoriesDetails
http://20.48.178.28:8090/ApprRequest.svc/FetchFraserEquipmentDetails
*/
define('API_HOST', 'http://52.191.66.247:8081/ApprRequest.svc/');
function callApi($method, $url, $headers = [], $body = null, $timeout = 30)
{
    $curl = curl_init();
    // var_dump(is_array($body) ? json_encode($body) : $body);

    // Set cURL options
    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        //CURLOPT_TIMEOUT => $timeout,
        CURLOPT_HTTPHEADER => $headers,
        //CURLOPT_SSL_VERIFYPEER => false, // Set to true for production
        //CURLOPT_SSL_VERIFYHOST => false,
    ]);

    // Set method and body data
    switch (strtoupper($method)) {
        case 'POST':
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, is_array($body) ? json_encode($body) : $body);
            break;
        case 'PUT':
        case 'PATCH':
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, strtoupper($method));
            curl_setopt($curl, CURLOPT_POSTFIELDS, is_array($body) ? json_encode($body) : $body);
            break;
        case 'DELETE':
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'DELETE');
            break;
    }

    // Execute request
    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);

    // Close cURL session
    curl_close($curl);

    // Handle errors
    if ($error) {
        return ['success' => false, 'error' => $error];
    }

    return ['success' => true, 'status' => $httpCode, 'data' => json_decode($response, true)];
}

/*add_action('wp_head','lookup_api');
add_action('wp_head','accessory_options');
add_action('wp_head','mobile_devices');*/
function lookup_api($data = [])
{
    //print_r($data);
    $response = [];
    if (empty($data)) {
        $data = ['EmailAddress' => 'Kenneth.Brockington@ironmountain.com', "PhoneNumber" => "", "IsPhonenumber" => 0];
    }
    else{
        $response = callApi('POST', API_HOST . '/FetchPaylocityEmployeeMasterLookup', [
        'Content-Type: application/json',
    ], $data);

    }
    
    //print_r($data);
    //print_r($response);
    
    return $response;
}

function lookup_api_terminateduser($data = [])
{
    if (empty($data)) {
        $data = ['EmailAddress' => 'Kenneth.Brockington@ironmountain.com', "PhoneNumber" => "", "IsPhonenumber" => 0];
    }
    $response = callApi('POST', API_HOST . '/FetchPaylocityTerminatedEmployeeLookup', [
        'Content-Type: application/json',
    ], $data);
    return $response;
}

function lookup_api_via_mobile($data = [])
{
    if (empty($data)) {
        $data = ['MobileNo' => '2366327906'];
    }
    $response = callApi('POST', API_HOST . '/FetchFraserHrDetailsLookup', [
        'Content-Type: application/json',
    ], $data);
    return $response;
}

function cost_centers($data = [])
{

}
function accessory_options($data = [])
{
    if (empty($data)) {
        $data = [
            "Carrier" => "Rogers Wireless",
            "DeviceModel" => "Nubia Cymbal 2"
        ];
    }
    $response = callApi('POST', API_HOST . '/FetchFraserAccessoriesDetails', [
        'Content-Type: application/json',
    ], $data);
    return $response;
}

function accessory_onlyorder_options($data = [])
{
    if (empty($data)) {
        $data = [
            "Carrier" => "Rogers Wireless",
            "DeviceModel" => "Nubia Cymbal 2"
        ];
    }
    $response = callApi('POST', API_HOST . '/FetchFraserAccessoriesDetailsOrderOnly', [
        'Content-Type: application/json',
    ], $data);
    return $response;
}

function mobileDeviceByCarrierAndDeviceType($data = [])
{
    if (empty($data)) {
        $data = [
            "Carrier" => "Rogers Wireless",
            "DeviceType" => "Smartphone"
        ];
    }

    $response = callApi('POST', API_HOST . '/FetchFraserEquiByCarrierDeviceTypeDetails', [
        'Content-Type: application/json',
    ], $data);
    return $response;
}

function mobile_devices($data = [])
{
    if (empty($data)) {
        $data = ["Carrier" => "Rogers Wireless"];
    }
    $response = callApi('POST', API_HOST . '/FetchFraserEquipmentDetails', [
        'Content-Type: application/json',
    ], $data);
    return $response;
}

add_action( 'wp_ajax_get_emp_details', 'get_emp_details_callback' );
function get_emp_details_callback() {

    if (isset($_POST['emp_nonce_field']) && wp_verify_nonce($_POST['emp_nonce_field'], 'emp_nonce')) {
        $email = $_POST['email'];
        //$response = api_callback($email);     
       
        $result = lookup_api(['EmailAddress' => "", "PhoneNumber" => "", "UserId" => $email]);
       


        if (!empty($result)) {
            if (!empty($_POST['email'])) {
                wp_send_json($result);
                die;
            } else {
                return $result;
            }
        } else {
            return [];
        }
    } else{

        echo "failed";
    }

}

add_action('wp_ajax_get_accessories_func', 'get_accessories_func');
function get_accessories_func()
{

    // Initialize the response variable as an empty string.
    $response = '';

    // Check if the category ID is provided.
    if (isset($_POST['carrier'])) {
        //$parent_category_id = $_POST['carrier']; 

        $accessory_options = accessory_options(
            [
                "Carrier" => $_POST['carrier'],
                "DeviceModel" => $_POST['deviceModel']
            ]
        );





        // Check if any subcategories are returned.
        if (!empty($accessory_options['data'])) {
            $response .= "<table>";
            $response .= '<thead><tr class="device-check"><th style="text-align:center;width: 58%;">Accessories Type</th> <th>Price</th><th class="dev-price">QTY</th></tr></thead>';
            foreach ($accessory_options['data'] as $accessory_option) {



                $response .= '<tr class="device-check">';
              
                $response .= '<td for="accessoryItem" class="dev-name">';

                    $response .= '<input type="checkbox" class="accessoryItem" name="accessoryItem['. $accessory_option['AccessoryName'] .']" value="' . number_format($accessory_option['AccessoryPrice'], 2) . '" data-price="' . number_format($accessory_option['AccessoryPrice'], 2) . '">';

                    $response .= $accessory_option['AccessoryName'];
                
                $response .= '</td>';


                $response .= '<td class="dev-price">$' . number_format($accessory_option['AccessoryPrice'], 2) . '</td>';
                $response .= '<td class="dev-qty"><input type="text" class="acc_qty" value="1" name="acc_qty[' . strtolower(str_replace(' ', '-', $accessory_option['AccessoryName'])) . ']" readonly /></td>';
                $response .= '</tr>';


            }
            $response .= "</table>";

            /*$response .= "<div>";
            $response .= '<div class="device-check"><label style="text-align:center;width: 58%;">Accessories Type</label> <label>Price</label><label class="dev-price">QTY</label></div>';
            foreach ($accessory_options['data'] as $accessory_option) {



                $response .= '<div class="device-check">';
                $response .= '<input type="checkbox" class="accessoryItem" name="accessoryItem[]" value="' . $accessory_option['AccessoryName'] . '" data-price="' . number_format($accessory_option['AccessoryPrice'], 2) . '">';
                $response .= '<label for="accessoryItem" class="dev-name">' . $accessory_option['AccessoryName'] . '</label>';
                $response .= '<span class="dev-price">' . number_format($accessory_option['AccessoryPrice'], 2) . '</span>';
                $response .= '<span class="dev-qty"><input type="text" class="acc_qty" value="1" name="acc_qty[' . strtolower(str_replace(' ', '-', $accessory_option['AccessoryName'])) . ']" readonly /></span>';
                $response .= '</div>';


            }
            $response .= "</div>";*/
        } else {

            $response = 'No accessories found.';
        }
    } else {

        $response = 'No accessories found.';
    }

    echo $response;
    wp_die();
}
add_action('wp_ajax_get_upgrade_accessories','get_upgrade_accessories');
function get_upgrade_accessories()
{

    // Initialize the response variable as an empty string.
    $response = '';

    // Check if the category ID is provided.
    if (isset($_POST['carrier'])) {
        //$parent_category_id = $_POST['carrier']; 

        $accessory_options = accessory_options(
            [
                "Carrier" => $_POST['carrier'],
                "DeviceModel" => $_POST['deviceModel']
            ]
        );

        //$accessory_options = accessory_options();

        //         echo "<pre>";
        // print_r($accessory_options);
        // die;



        // Check if any subcategories are returned.
        if (!empty($accessory_options['data'])) {


            $response .= "<div>";
            $response .= '<div class="device-check"><label style="text-align:center;width: 58%;">Accessories Type</label> <label>Price</label><label class="dev-price">QTY</label></div>';
            foreach ($accessory_options['data'] as $accessory_option) {

                $response .= '<div class="device-check">';
                $response .= '<input type="checkbox" class="mob_device" name="mob_device['.strtolower(str_replace(' ', '-', $accessory_option['AccessoryName'])).'_'.$accessory_option['AccessoryPrice'].']" value="' . $accessory_option['AccessoryName'] . '" data-price="' . number_format($accessory_option['AccessoryPrice'], 2) . '">';
                //$response .= '<input type="hidden" name="mob_device[][price]" value="' . $accessory_option['AccessoryPrice'] . '" >';
                $response .= '<label for="mob_device" class="dev-name">' . $accessory_option['AccessoryName'] . '</label>';
                $response .= '<span class="dev-price">' . number_format($accessory_option['AccessoryPrice'], 2) . '</span>';
                $response .= '<span class="dev-qty"><input type="number" class="acc_qty" value="1" name="acc_qty[' . strtolower(str_replace(' ', '-', $accessory_option['AccessoryName'])) . ']" readonly/></span>';
                $response .= '</div>';

            }
            $response .= "</div>";
        } else {

            $response = 'No accessories found.';
        }
    } else {

        $response = 'No accessories found.';
    }

    echo $response;
    wp_die();
}
add_action('wp_ajax_get_accessories', 'get_accessories_callback');
function get_accessories_callback()
{

    // Initialize the response variable as an empty string.
    $response = '';

    // Check if the category ID is provided.
    if (isset($_POST['carrier'])) {
        //$parent_category_id = $_POST['carrier']; 

        $accessory_options = accessory_options(
            [
                "Carrier" => $_POST['carrier'],
                "DeviceModel" => $_POST['deviceModel']
            ]
        );

        //$accessory_options = accessory_options();

        //         echo "<pre>";
        // print_r($accessory_options);
        // die;



        // Check if any subcategories are returned.
        if (!empty($accessory_options['data'])) {


            $response .= "<div>";
            $response .= '<div class="device-check"><label style="text-align:center;width: 58%;">Accessories Type</label> <label>Price</label><label class="dev-price">QTY</label></div>';
            foreach ($accessory_options['data'] as $accessory_option) {

                $accessories = [
                    'name'=>$accessory_option['AccessoryName'],
                    'price'=>number_format($accessory_option['AccessoryPrice'], 2)
                ];
                $accessories = htmlspecialchars(json_encode($accessories), ENT_QUOTES, 'UTF-8');;

                $acc_name = $accessory_option['AccessoryName'];

                $response .= '<div class="device-check">';
                $response .= '<input type="checkbox" class="mob_device" name="mob_device['.$acc_name.']" value="' . $accessory_option['AccessoryPrice'] . '" data-price="' . number_format($accessory_option['AccessoryPrice'], 2) . '">';
               // $response .= '<input type="checkbox" class="mob_device" name="mob_device[]" value="'.$accessories.'" data-name="' . $accessory_option['AccessoryName'] . '" data-price="' . number_format($accessory_option['AccessoryPrice'], 2) . '">';
                $response .= '<label for="mob_device" class="dev-name">' . $accessory_option['AccessoryName'] . '</label>';
                $response .= '<span class="dev-price">' . number_format($accessory_option['AccessoryPrice'], 2) . '</span>';
                $response .= '<span class="dev-qty"><input type="number" class="acc_qty" value="1" name="acc_qty[' . strtolower(str_replace(' ', '-', $accessory_option['AccessoryName'])) . ']" /></span>';
                $response .= '</div>';


            }
            $response .= "</div>";
        } else {

            $response = 'No accessories found.';
        }
    } else {

        $response = 'No accessories found.';
    }

    echo $response;
    wp_die();
}

add_action('wp_ajax_get_accessories_only', 'get_accessories_only');
function get_accessories_only()
{

    // Initialize the response variable as an empty string.
    $response = '';

    // Check if the category ID is provided.
    if (isset($_POST['carrier'])) {
        //$parent_category_id = $_POST['carrier']; 

        $accessory_options = accessory_onlyorder_options(
            [
                "Carrier" => $_POST['carrier'],
                "DeviceModel" => $_POST['deviceModel']
            ]
        );

        //$accessory_options = accessory_options();

        //         echo "<pre>";
        // print_r($accessory_options);
        // die;



        // Check if any subcategories are returned.
        if (!empty($accessory_options['data'])) {


            $response .= "<div>";
            $response .= '<div class="device-check"><label style="text-align:center;width: 58%;">Accessories Type</label> <label>Price</label><label class="dev-price">QTY</label></div>';
            foreach ($accessory_options['data'] as $accessory_option) {

                $accessories = [
                    'name'=>$accessory_option['AccessoryName'],
                    'price'=>number_format($accessory_option['AccessoryPrice'], 2)
                ];
                $accessories = htmlspecialchars(json_encode($accessories), ENT_QUOTES, 'UTF-8');;

                $acc_name = $accessory_option['AccessoryName'];

                $response .= '<div class="device-check">';
                $response .= '<input type="checkbox" class="mob_device" name="mob_device['.$acc_name.']" value="' . $accessory_option['AccessoryPrice'] . '" data-price="' . number_format($accessory_option['AccessoryPrice'], 2) . '">';
               // $response .= '<input type="checkbox" class="mob_device" name="mob_device[]" value="'.$accessories.'" data-name="' . $accessory_option['AccessoryName'] . '" data-price="' . number_format($accessory_option['AccessoryPrice'], 2) . '">';
                $response .= '<label for="mob_device" class="dev-name">' . $accessory_option['AccessoryName'] . '</label>';
                $response .= '<span class="dev-price">' . number_format($accessory_option['AccessoryPrice'], 2) . '</span>';
                $response .= '<span class="dev-qty"><input type="number" class="acc_qty" value="1" name="acc_qty[' . strtolower(str_replace(' ', '-', $accessory_option['AccessoryName'])) . ']" /></span>';
                $response .= '</div>';


            }
            $response .= "</div>";
        } else {

            $response = 'No accessories found.';
        }
    } else {

        $response = 'No accessories found.';
    }

    echo $response;
    wp_die();
}


add_action('wp_ajax_mobile_devices_by_carrieranddevicetype', 'mobile_devices_by_carrieranddevicetype');
function mobile_devices_by_carrieranddevicetype(){
   
    if (isset($_POST['wirelessCarrier']) && isset($_POST['DeviceType'])) {
       
        $mobileDevices = mobileDeviceByCarrierAndDeviceType(
            [
                "Carrier" => $_POST['wirelessCarrier'],
                "DeviceType" => $_POST['DeviceType']
            ]
        );
       
        wp_send_json($mobileDevices);
    }
    die;
}
add_action('wp_ajax_get_mobile_device_by_carrier_and_device_type', 'get_mobile_device_by_carrier_and_device_type');
function get_mobile_device_by_carrier_and_device_type()
{
    // Initialize the response variable as an empty string.
    $response = '';

    // Check if the category ID is provided.
    if (isset($_POST['wirelessCarrier']) && isset($_POST['deviceType'])) {

        $mobileDevices = mobileDeviceByCarrierAndDeviceType(
            [
                "Carrier" => $_POST['wirelessCarrier'],
                "DeviceType" => $_POST['deviceType']
            ]
        );

        // echo "<pre>";
        // print_r($mobileDevices);
        // die;

        if (!empty($mobileDevices['data'])) {
            $response .= "<div>";
            $response .= '<div class="device-check">
                            <label style="text-align:center;width: 58%;">Corporate Approved Device</label>
                            <label>Price</label>
                            <label class="dev-price">QTY</label>
                        </div>';
        
            foreach ($mobileDevices['data'] as $mobileDevice) {
                $response .= '<div class="device-check">';
                $response .= '<input type="checkbox" class="mobile" name="mobile[]" value="' . $mobileDevice['DeviceModel'] . '" data-price="' . number_format($mobileDevice['EquipmentPrice'], 2) . '" data-tcoPrice="' . number_format($mobileDevice['TcoPrice'], 2) . '">';
                $response .= '<label for="mobile" class="dev-name">' . $mobileDevice['DeviceModel'] . '</label>';
                $response .= '<span class="dev-price">' . number_format($mobileDevice['EquipmentPrice'], 2) . '</span>';
                $response .= '<span class="dev-qty"><input type="number" class="device_qty" value="1" name="device_qty[' . strtolower(str_replace(' ', '-', $mobileDevice['DeviceModel'])) . ']" readonly /></span>';
                $response .= '</div>';
            }

            $response .= "</div>";
        } else {
            $response = 'No device found.';
        }

    } else {
        $response = 'No device found.';
    }

    echo $response;
    wp_die();
}

add_action('wp_ajax_get_cost_centres', 'get_cost_centres');
function get_cost_centres()
{
    $text = $_POST['text'];
    $data = ["CostCentre" => $text];
    $response = callApi('POST', API_HOST . '/FetchFraserCostCentreAuto', [
        'Content-Type: application/json',
    ], $data);
    echo json_encode($response['data']);
    die;
}



add_action('wp_ajax_form_get_data_with_carrier', 'formGetDataFromCarrier');
function formGetDataFromCarrier($data = [])
{
    if (!empty($_POST['carrier'])) {

        $carrier = $_POST['carrier'];
        $data = ['Carrier' => $carrier];
    }
    $result = mobile_devices($data);



    //$result = json_decode($result,TRUE);


    if (!empty($result)) {
        if (!empty($_POST['carrier'])) {
            wp_send_json($result);
            die;
        } else {
            return $result;
        }
    } else {
        return [];
    }

}




// Added by Apu on 03-26-2025
// Get user role by email
add_action('wp_ajax_get_user_role_by_email', 'get_user_role_by_email');
function get_user_role_by_email()
{
    $email = $_POST['email'];
    $user = get_user_by('email', $email);
    $roles = [];
    if ($user) {
        $roles = $user->roles;
    }

    echo json_encode($roles);
    die;
}
?>