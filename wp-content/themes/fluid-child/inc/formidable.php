<?php
add_filter('frm_setup_new_fields_vars', 'populate_formidable_field_from_db', 10, 2);
function populate_formidable_field_from_db($field_options, $field)
{
    $current_user = wp_get_current_user();
    $uemail = $current_user->user_email;
    //$result = lookup_api(['EmailAddress' => $uemail]);
    $data = ['EmailAddress' => $uemail, "PhoneNumber" => "", "IsPhonenumber" => 0];

    static $api_response = null;
    if ($api_response === null) {
        $api_response = formGetData($data);

        if (is_wp_error($api_response)) {
            return $api_response;
        }
        // echo '<pre>';
        //       print_r($api_response);
        //      echo '</pre>';

    }

    $service_types = explode(',', $api_response['data']['ServiceType']);
    $SubscriptionNumber = explode(',', $api_response['data']['SubscriptionNumber']);
    $WirelessCarrier = explode(',', $api_response['data']['WirelessCarrier']);
    $DeviceModel = explode(',', $api_response['data']['DeviceModel']);
    $CarrierStatus = explode(',', $api_response['data']['CarrierStatus']);
    $BillableCostCentre = explode(',', $api_response['data']['BillableCostCentre']);
    $LOSCostCentre = explode(',', $api_response['data']['LOSCostCentre']);
    $ContractExpirationDate = explode(',', $api_response['data']['ContractExpirationDate']);

    /*
     *
     */
    $clean_service_types = array_filter(array_map('trim', $service_types), function ($value, $key) {
        return $value !== "" && trim($key) !== "";
    }, ARRAY_FILTER_USE_BOTH);

    $service_type_fst_index = array_keys($clean_service_types)[0];

    $result = $api_response['data'];

    //echo "==============".$service_type_fst_index;

    if ($field->form_id == 3) {


        //Project Options
        if ($field->id == 589 && current_user_can('client_admin')) {
            $field_options['type'] = "select";
            $field_options['options'] = [];

             $field_options['options'][] = [
                'value' => '',
                'label' => '--Plese Select --',                
                'selected' => true   // Set it as the default option
            ];
                

            // Add the search placeholder option
            $field_options['options'][] = [
                'value' => 'Anira',
                'label' => 'Anira'
            ];
            $field_options['options'][] = [
                'value' => 'Meraki',
                'label' => 'Meraki'               
                
            ];
            $field_options['options'][] = [
                'value' => 'Scanner',
                'label' => 'Scanner'                
                
            ];
        }

        if ($field->id == 589 && current_user_can('manager')) {
            $field_options['type'] = "select";
            $field_options['options'] = [];

            $field_options['options'] []= [
                'value' => '',
                'label' => '--Please Select--',                
                'selected' => true   // Set it as the default option
            ];

            $field_options['options'][] = [
                'value' => 'Scanner',
                'label' => 'Scanner'                
                
            ];
        }

        if ($field->id == 591 && current_user_can('client_admin')) {
            $field_options['type'] = "select";
            $field_options['options'] = [];

             $field_options['options'][] = [
                'value' => '',
                'label' => '--Plese Select --',                
                'selected' => true   // Set it as the default option
            ];
                

            // Add the search placeholder option
            $field_options['options'][] = [
                'value' => 'ATT (NEW) US',
                'label' => 'ATT (NEW) US'
            ];
            $field_options['options'][] = [
                'value' => 'T-Mobile',
                'label' => 'T-Mobile'               
                
            ];
            $field_options['options'][] = [
                'value' => 'Verizon US',
                'label' => 'Verizon US'                
                
            ];
            $field_options['options'][] = [
                'value' => 'Telus',
                'label' => 'Telus'                
                
            ];
        }

        if ($field->id == 591 && current_user_can('manager')) {
            $field_options['type'] = "select";
             $field_options['options'] = [];
            $field_options['options'] []= [
                'value' => '',
                'label' => '--Please Select--',                
                'selected' => true   // Set it as the default option
            ];

            $field_options['options'][] = [
                'value' => 'Telus',
                'label' => 'Telus'                
                
            ];
        }

        if($field->id == 592){
           if(current_user_can('client_admin') ){   
                $field_options['type'] = "select";
                $field_options['options'] = [];
                $field_options['options'] []= [
                'value' => '',
                'label' => '--Please Select--',                
                'selected' => true   // Set it as the default option
            ];
                $field_options['options'] []= [
                    'value' => 'Canada',
                    'label' => 'Canada',                
                    'selected' => true   // Set it as the default option
                ];
                $field_options['options'] []= [
                    'value' => 'United States',
                    'label' => 'United States'
                ];
            }else{
                $field_options['type'] = "select";
                $field_options['options'] = [];
                 $field_options['options'] []= [
                'value' => '',
                'label' => '--Please Select--',                
                'selected' => true   // Set it as the default option
            ];
                $field_options['options'] []= [
                    'value' => 'Canada',
                    'label' => 'Canada',                
                    'selected' => true   // Set it as the default option
                ];
            }
        }   
        
        if ($field->id == 593 ) {
            $field_options['type'] = "select";
            $field_options['options'] = [];
            $field_options['options'] []= [
                'value' => '',
                'label' => '--Please Select--',                
                'selected' => true   // Set it as the default option
            ];
        }

        if ($field->id == 647 ) {
            $field_options['type'] = "select";
            $field_options['options'] = [];
            $field_options['options'] []= [
                'value' => '',
                'label' => '--Please Select--',                
                'selected' => true   // Set it as the default option
            ];
        }

        if ($field->id == 594 ) {
            $field_options['type'] = "select";
            $field_options['options'] = [];
            $field_options['options'] []= [
                'value' => '',
                'label' => '--Please Select--',                
                'selected' => true   // Set it as the default option
            ];
        }

        //Fname
        if ($field->id == 22) {
            $field_options['value'] = $result['FirstName'];
            //$field_options['value'] = $result['data']['FirstName'];
        }

        //Lname
        if ($field->id == 23) {

            $field_options['value'] = $result['LastName'];
        }

        // Manager Details
    /*    if ($field->id == 495) {

            $field_options['value'] = $result['ManagerFirstName'];

        }

        if ($field->id == 496) {

            $field_options['value'] = $result['ManagerLastName'];
        }

        if ($field->id == 497) {

            $field_options['value'] = $result['ManagerEmailId'];
        }
*/
        //CostCenter
        if ($field->id == 292) {

            $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
            //$field_options['value'] = $result['CostCentre'];
        }

        //Billable CostCenter
        if ($field->id == 293) {
            $field_options['type'] = "select";
            $field_options['options'] = []; // Initialize options array

            // Add the search placeholder option
            $field_options['options'][] = [
                'value' => '',
                'label' => '',
                'disabled' => true,  // Make it unselectable after choosing
                'selected' => true   // Set it as the default option
            ];
        }

        //Cost Center
        if ($field->id == 45) {
            //$field_options['options'] = array('option1','option2');
            $field_options['options'] = !empty($result['BillableCostCentre']) ? array_unique(explode(',', $result['BillableCostCentre'])) : [];

            //$field_options['options'] = $result['CostCentre'];
        }

        //Carrier
      /*  if ($field->id == 38) {
            $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
        } */

        //Wireless Mobile No
        if ($field->id == 37) {
            $field_options['type'] = 'select';
            // $field_options['options'] = array('option1','option2');
            $field_options['options'] = $SubscriptionNumber;
            $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
        }

        //Device Model
        if ($field->id == 247) {
            $field_options['value'] = $DeviceModel[$service_type_fst_index];
        }

        //Subscription Status
        if ($field->id == 248) {

            $field_options['value'] = $CarrierStatus[$service_type_fst_index];
        }

        if ($field->id == 285) { // added by apu
            // Keep only the required keys
            $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
            $field_options['value'] = json_encode($filteredData); // complete result in json
        }
    }

    if ($field->form_id == 17) {

        //Fname
        if ($field->id == 335) {
            $field_options['value'] = $result['FirstName'];
            //$field_options['value'] = $result['data']['FirstName'];
        }

        //Lname
        if ($field->id == 336) {
            $field_options['value'] = $result['LastName'];
        }

        //CostCenter
        if ($field->id == 341) {
            $field_options['value'] = $result['CostCentre'];
        }
    }

    include('formidable/forms.php');
    return $field_options;
}

add_action('frm_success_action', 'handle_form_success', 30, 5);

function handle_form_success($conf_method, $form, $form_options, $entry_id, $extra_args)
{
    global $wpdb;

    $sql = "Select * from wp_fs_tickets as wft
    order by wft.id desc 
    limit 0,1";

    $results = $wpdb->get_results($sql, ARRAY_A);

    if (!empty($results)) {
        // Access the 'id' from the first row
        $id = $results[0]['id'];
        $ticket_ID = (int) $id;
    }

    $sqlEntry = "Select wft.id as ticket_id,wfm.key, wfm.value from wp_fs_tickets as wft 
    inner join wp_fs_meta as wfm on (wfm.object_id = wft.id) 
    where wft.id = $ticket_ID";

    $ticketResult = $wpdb->get_results($sqlEntry, ARRAY_A);

    $data["insert"]["import_set_run"] = '';
    $data["insert"]["template_import_log"] = '';
    $data["insert"]["u_company"] = 'ironmountain';
    $data["insert"]["u_order_number"] = 'fs-' . $ticket_ID;

    // create_log('------Ticket Result: ' . json_encode($ticketResult));

    $recepientName = $recepientEmail = $managerName = $secondaryName = $secondaryManagerName = $suspendedDate = $suspendedOption = $unsuspendDate = $unsuspendOption = '';

    $mappingFields = array(
        'cf_form_title' => 'u_service_request_type',
        'cf_employee_email' => 'u_employee_email',
        'cf_first_name' => 'u_employee_first_name',
        'cf_last_name' => 'u_employee_last_name',
        'cf_group' => 'u_group',
        'cf_los_cost_centre' => 'u_cost_center',
        'cf_billable_cost_cen' => 'u_billable_cost_center',
        'cf_area_code_request' => 'u_area_code_requested',
        'cf_postal_code' => 'u_postal_code',
        'cf_wireless_carrier' => 'u_wireless_carrier',
        'cf_device_type' => 'u_device_model',
        'cf_do_you_need_a_sim' => 'u_sim_needed',
        'cf_esim_sim' => 'u_sim_type',
        'cf_imei' => 'u_imei',
        'cf_eid' => 'u_eid',
        'cf_imei1' => 'u_imei1',
        'cf_imei2' => 'u_imei2',
        'cf_sim_card_number' => 'u_physical_sim',
        'cf_shipping_address' => 'u_shipping_address',
        'cf_shared_mail_info' => 'u_shared_mailbox_additional_information',
        'cf_shared_device_nam' => 'u_shared_device_name',
        'cf_mgr_first_name' => 'u_manager_name',
        'cf_mgr_last_name' => 'u_manager_name',
        'cf_mgr_email' => 'u_manager_email',
        'cf_bypass_action' => 'u_bypass_action',
        'cf_additional_inform' => 'u_additional_information',
        // '' => 'u_requester_name',
        // '' => 'u_requester_email',
        'cf_approver_name' => 'u_approver_name',
        'cf_approver_email' => 'u_approver_email',
        // '' => 'u_company',
        'cf_corp_mobile_numbe' => 'u_corporate_wireless_mobile_number',
        'cf_device_model' => 'u_device_model',
        'cf_primary_user_emp_' => 'u_employee_email',
        'cf_p_ur_emp_fir_name' => 'u_employee_first_name',
        'cf_p_ur_emp_last_nam' => 'u_employee_last_name',
        'cf_p_ur_cost_center' => 'u_cost_center',
        'cf_p_ur_carrier' => 'u_wireless_carrier',
        'cf_p_ur_mob_number' => 'u_corporate_wireless_mobile_number',
        'cf_p_ur_imei' => 'u_imei',
        'cf_p_ur_sim' => 'u_physical_sim',
        'cf_p_ur_mgr_first' => 'u_manager_name',
        'cf_p_ur_mgr_last' => 'u_manager_name',
        'cf_p_ur_mgr_email' => 'u_manager_email',
        'cf_s_ur_emp_email' => 'u_secondary_email',
        'cf_s_ur_emp_fir_name' => 'u_secondary_name',
        'cf_s_ur_emp_last_nam' => 'u_secondary_name',
        'cf_s_ur_cost_center' => 'u_secondary_cost_center',
        'cf_s_ur_group' => 'u_secondary_group',
        'cf_s_ur_carrier' => 'u_secondary_carrier',
        'cf_s_ur_mob_number' => 'u_secondary_mobile_number',
        'cf_s_ur_imei' => 'u_secondary_imei',
        'cf_s_ur_sim' => 'u_secondary_sim',
        'cf_s_ur_mgr_first' => 'u_secondary_manager_name',
        'cf_s_ur_mgr_last' => 'u_secondary_manager_name',
        'cf_s_ur_mgr_email' => 'u_secondary_manager_email',
        'cf_shared_device_name' => 'u_shared_device_name',
        'cf_subscription_stat' => 'u_subscription_status',
        'cf_reassign_email' => 'u_reassign_employee_email_address',
        'cf_reassign_firstnam' => 'u_reassign_employee_first_name',
        'cf_reassign_last_nam' => 'u_reassign_employee_last_name',
        'cf_reassign_cc' => 'u_secondary_cost_center',
        'cf_unsuspend_date' => 'u_unsuspend_date',
        // 'cf_mgr_first_name, 'cf_mgr_last_name' => 'u_manager_name',
        'cf_suspension_date' => 'u_suspension_date',
        'cf_upgrd_eligible_da' => 'u_upgrade_eligible',
        'cf_cancellation_date' => 'u_cancellation_date',
        'cf_product_sku' => 'u_product_sku',
        'cf_request_type' => 'u_service_request_type',
        // '' => 'u_personal_mobile_number',
        'cf_p_carrier_name' => 'u_p_carrier_name',
        'cf_p_account_number' => 'u_p_account_number',
        'cf_p_holder_name' => 'u_p_account_holder',
        'cf_p_bill_address' => 'u_billing_address',
        'cf_color' => 'u_color_option',
        'cf_memory' => 'u_memory_option',
        'cf_rate_plan' => 'u_carrier_rate_plan',
        'cf_default_features' => 'u_default_features',
        'cf_feature_addons' => 'u_feature_addons',
        'cf_option_price' => 'u_options_price',
        'cf_product_price' => 'u_product_price',
        'cf_total' => 'u_order_total',
        'cf_work_notes' => 'u_work_notes',
        'cf_effective_transfe' => 'u_effective_transfer_date',
        'cf_alternate_email_a' => 'u_alternate_email_address',
        'cf_change_carrier' => 'u_carrier_change',
        'cf_cc_new_date' => 'u_new_cost_center_effective_date',
        'cf_program' => 'u_program',
        'cf_feat_action' => 'u_feature_action',
        'cf_service_type' => 'u_service_type',
        'cf_reason_request' => 'u_reason',
        'cf_shipping_options' => 'u_shipping_option',
        'cf_location' => 'u_shipping_address',
        'cf_attention_to' => 'u_attention',
        'cf_country_traveling' => 'u_country_travel',
        'cf_departure_date' => 'u_departure_date',
        'cf_return_date' => 'u_return_date',
        'cf_phone_number' => 'u_contact_number',
        'cf_order_notes' => 'u_additional_information',
        'cf_notes' => 'u_additional_information',
        'cf_personal_carrier_' => 'u_p_carrier_name',
        'cf_project' => 'u_project',
        'cf_country' => 'u_country',
        'cf_state' => 'u_state_province',
        'cf_city' => 'u_city',
        'cf_site_id' => 'u_site_id',
        'cf_mgr_full_name' => 'u_manager_name',
        'cf_action_req' => 'u_action_required',
        'cf_business_justific' => 'u_business_justification',
        'cf_s_ur_country' => 'u_secondary_country',
        'cf_s_ur_mgr_full_nam' => 'u_secondary_manager_name',
        'cf_esim' => 'u_esim',
        'cf_cruise_info' => 'u_cruiseline',
        'cf_do_you_have_numbe' => 'u_existing_number'
    );

    foreach ($ticketResult as $ticketData) {
        $key = $ticketData['key'];
        $value = $ticketData['value'];

        if (array_key_exists($key, $mappingFields)) {
            if ($key == 'cf_first_name' || $key == 'cf_p_ur_emp_fir_name') {
                // $recepientName = $value;
            } elseif ($key == 'cf_last_name' || $key == 'cf_p_ur_emp_last_nam') {
                // $recepientName .= !empty($recepientName) ? ' ' . $value : $value;
            } elseif ($key == 'cf_employee_email') {
                // $recepientEmail = $value;
            } elseif ($key == 'cf_p_ur_mgr_first' || $key == 'cf_mgr_first_name') {
                $managerName = $value;
            } elseif ($key == 'cf_p_ur_mgr_last' || $key == 'cf_mgr_last_name') {
                $managerName .= !empty($managerName) ? ' ' . $value : $value;
            } elseif ($key == 'cf_s_ur_mgr_first') {
                $secondaryManagerName = $value;
            } elseif ($key == 'cf_s_ur_mgr_last') {
                $secondaryManagerName .= !empty($secondaryManagerName) ? ' ' . $value : $value;
            } elseif ($key == 'cf_s_ur_emp_fir_name' || $key == 'cf_s_ur_emp_last_nam') {
                $secondaryName .= !empty($secondaryName) ? ' ' . $value : $value;
            } elseif ($key == 'cf_wireless_carrier' || $key == 'cf_p_ur_carrier') {
                $value = str_replace('&', '', $value);
            }

            $data["insert"][$mappingFields[$key]] = $value;
        } 
        
        if ($key == 'cf_suspended_option') {
            if ($value != 'Suspend on') {
                $suspendedDate = $value;
            } else {
                $suspendedOption = $value;
            }
        } elseif ($key == 'cf_unsuspend_option') {
            if ($value != 'Unsuspend on') {
                $unsuspendDate = $value;
            } else {
                $unsuspendOption = $value;
            }
        } elseif ($key == 'cf_suspended_on') {
            $suspendedDate = $value;
        } elseif ($key == 'cf_unsuspended_on') {
            $unsuspendDate = $value;
        }
    }

    if (!empty($suspendedOption)) {
        $data["insert"]["u_suspend_option"] = $suspendedOption;
    }

    if (!empty($suspendedDate)) {
        $data["insert"]["u_suspension_date"] = $suspendedDate;
    }

    if (!empty($unsuspendOption)) {
        $data["insert"]["u_unsuspend_option"] = $unsuspendOption;
    }

    if (!empty($unsuspendDate)) {
        $data["insert"]["u_unsuspend_date"] = $unsuspendDate;
    }

    if (!empty($managerName)) {
        $data["insert"]["u_manager_name"] = $managerName;
    }

    if (!empty($secondaryManagerName)) {
        $data["insert"]["u_secondary_manager_name"] = $secondaryManagerName;
    }

    if (!empty($secondaryName)) {
        $data["insert"]["u_secondary_name"] = $secondaryName;
    }

    // Check if a user is logged in
    if (is_user_logged_in()) {

        // Get the user object
        $current_user = wp_get_current_user();

        // Get the user's username
        $recepientName = $current_user->user_login;

        // Get the user's email address
        $recepientEmail = $current_user->user_email;
    }

    if (!empty($recepientName)) {
        $data["insert"]["u_requester_name"] = $recepientName;
    }

    if (!empty($recepientEmail)) {
        $data["insert"]["u_requester_email"] = $recepientEmail;
    }

    $lookupApiData = lookup_api(['EmailAddress' => $data["insert"]["u_employee_email"], 'PhoneNumber' => '', 'IsPhonenumber' => '0']);

    $data["insert"]["u_employee_id"] = $lookupApiData['data']['EmployeeId'];

    // if (empty($data["insert"]["u_approver_name"])) {
    //     $data["insert"]["u_approver_name"] = $lookupApiData['data']['ManagerFirstName'] . ' ' . $lookupApiData['data']['ManagerLastName'];
    // }

    // if (empty($data["insert"]["u_approver_email"])) {
    //     $data["insert"]["u_approver_email"] = $lookupApiData['data']['ManagerEmailId'];
    // }

    // create_log('Formidibale Form to SNOW Data - ' . json_encode($data));
    create_ticket($data);

}


add_action('wp_ajax_form_get_data', 'formGetData');

function formGetData($data = []) {
    
    if (!empty($_POST['email'])) {

        $email = $_POST['email'];
        $data = ['EmailAddress' => $email, "PhoneNumber" => "", "UserId" => ""];

        //$userRole = getUserRole($email);
        if(isset($_POST['orderfor']) && $_POST['orderfor'] == 'other'){
            $_SESSION['order_for_other'] = $email; 
           //echo 'other';
           $data = ['EmailAddress' => "", "PhoneNumber" => "", "UserId" => $email];
        }else{            
            unset($_SESSION['order_for_other']);
        }
       // echo 'test';
        //var_dump($data);

    }
    if (!empty($_POST['emailPort'])) {

        $email = $_POST['emailPort'];
        $data = ['EmailAddress' => $email, "PhoneNumber" => "", "UserId" => ""];

        //$userRole = getUserRole($email);
        if(isset($_POST['orderfor']) && $_POST['orderfor'] == 'other'){
            $data = ['EmailAddress' => "", "PhoneNumber" => "", "UserId" => $email];
            $_SESSION['order_for_other'] = $email; 
        }else{            
            unset($_SESSION['order_for_other']);
        }
       // var_dump($data);

    }

    $result = lookup_api($data);



    //print_r($data);
    //echo '-------';
    //print_r($result);
   
   /* if (!empty($_POST['email'])) {
        $result['data']['userRole'] = $userRole;
    } */


    /*
    $result = '{
        "CarrierStatus": "Active",
        "ContractExpirationDate": "09/16/2025",
        "CostCentre": "601.71.5050300",
        "DeviceModel": "Apple iPhone 12 128GB",
        "EmailAddress": "adele.lane@fraserhealth.ca",
        "EmployeeId": 88833304,
        "EmployeeStatus": "ACTIVE",
        "EmployeeSubType": "Cost Center Directors",
        "FirstName": "CAROL",
        "LastName": "LANE",
        "ManagerEmailId": "amrit.rai@fraserhealth.ca",
        "ManagerEmployeeId": "81342828",
        "ManagerFirstName": "AMRIT",
        "ManagerLastName": "RAI",
        "ServiceType": " ",
        "SubscriptionNumber": "4049804344",
        "WirelessCarrier": "Rogers Wireless"
    }';
    */

    //$result = json_decode($result,TRUE);
    if(isset($_POST['check']) && $_POST['check'] == 'all' ){
        if ($result['data']['FirstName'] == '') {       
            $result = lookup_api_terminateduser($data);
        }    
    }    


    
    //    if (empty($result['data']['SubscriptionNumber'])) {

    //         echo "<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%;margin: auto;' class='apiuser-not-found'> User not found, please enter another ID.</h2>";
    //         wp_die();
    //     }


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

}

add_action('wp_ajax_form_get_lookup_data', 'formGetLookupData');

function formGetLookupData($data = [])
{
   

    $current_user = wp_get_current_user();

    if (!empty($_POST['searchBy'])) {

        $searchBy = $_POST['searchBy'];

        if ($searchBy == 'email') {
            $email = $_POST['searchItem'];
            $data = ['EmailAddress' => "",'PhoneNumber'=>'','UserId'=>$email];
        } else {
            $MobileNo = $_POST['searchItem'];
            $data = ['EmailAddress' => '','PhoneNumber'=>$MobileNo,'IsPhonenumber'=>'1'];
        }
    }


    if (in_array('client_admin', (array) $current_user->roles, true)) {
       
        $result = lookup_api_terminateduser($data); 

    }else{

        $result = lookup_api($data);
    
        if ($result['data']['EmployeeId'] == '' && $result['data']['EmailAddress'] == '' ) {
            
            // check in terminated users
            $result = lookup_api_terminateduser($data);
        }
    }

   
   //var_dump($result);
    if (!empty($result)) {
        if (!empty($_POST['searchItem'])) {
            wp_send_json($result);
            die;
        } else {
            return $result;
        }
    } else {
        return [];
    }

}

add_action('wp_ajax_form_get_data_with_mobile', 'formGetDataFromMobile');
function formGetDataFromMobile($data = [])
{
    if (!empty($_POST['mobile'])) {

        $mobile = $_POST['mobile'];
        $data = ['MobileNo' => $mobile];
    }
    $result = lookup_api_via_mobile($data);



    //$result = json_decode($result,TRUE);


    if (!empty($result)) {
        if (!empty($_POST['mobile'])) {
            wp_send_json($result);
            die;
        } else {
            return $result;
        }
    } else {
        return [];
    }

}




add_filter('frm_setup_edit_fields', function ($fields, $values) {
    if (!is_user_logged_in()) {
        return $fields; // If user is not logged in, do nothing
    }

    $current_user = wp_get_current_user();
    $allowed_roles = ['client_admin', 'manager'];

    // Check if user role is not in allowed roles
    if (!array_intersect($allowed_roles, $current_user->roles)) {
        foreach ($fields as $key => $field) {
            if ($field['id'] == 423) {
                unset($fields[$key]); // Hide field 423
            }
        }
    }

    return $fields;
}, 10, 2);


?>