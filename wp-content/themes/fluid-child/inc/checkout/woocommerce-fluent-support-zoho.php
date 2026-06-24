<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

add_action('woocommerce_checkout_order_processed', 'create_zoho_ticket_data', 10);
function create_zoho_ticket_data($order_id)
{
    create_log('---------------- create_zoho_ticket_data log start. -----------------------');
    $order = wc_get_order($order_id);
    if (!$order) {
        return;
    }
    $is_sent_to_zoho = $order->get_meta('_order_sent_to_zoho');
    create_log('is_sent_to_zoho value - ' . $is_sent_to_zoho);
    if (!empty($is_sent_to_zoho)) {
        // The meta key exists and has a non-empty value (e.g., 1).
        create_log('The order has been sent to Zoho.');
    } else {
        // The meta key does not exist or its value is empty.
        global $wpdb;
        $table_name = $wpdb->prefix . 'fs_tickets';
        $sql = "SELECT * FROM $table_name 
                ORDER BY id DESC 
                LIMIT 0, 1";
        // $sql = "Select * from wp_fs_tickets as wft
        //         order by wft.id desc 
        //         limit 0,1";
        $results = $wpdb->get_results($sql, ARRAY_A);
        if (!empty($results)) {
            // Access the 'id' from the first row
            $id = $results[0]['id'];
            $ticket_ID = (int) $id;
        }

        // create_log('Found Fluent Support Ticket Id - ' . $ticket_ID);
        $sqlEntry = "SELECT wft.id AS ticket_id, wfm.key, wfm.value 
             FROM {$wpdb->prefix}fs_tickets AS wft 
             INNER JOIN {$wpdb->prefix}fs_meta AS wfm ON (wfm.object_id = wft.id) 
             WHERE wft.id = " . intval($ticket_ID);
        // $sqlEntry = "Select wft.id as ticket_id,wfm.key, wfm.value from wp_fs_tickets as wft 
        //             inner join wp_fs_meta as wfm on (wfm.object_id = wft.id) 
        //             where wft.id = $ticket_ID";
        $ticketResult = $wpdb->get_results($sqlEntry, ARRAY_A);
        $data["cf"]["cf_order_number"] = $ticket_ID;
        $data["departmentId"] = "417119000071786522";

        create_log('------Ticket Result: ' . json_encode($ticketResult));

        $approvalNeeded = 'Yes';
        $approvalType = '';
        //$recepientName = $managerName = $managerEmail = $secondaryName = $secondaryManagerName = $optionsPrice = $approverFirstName = $approverLastname = $approverEmailId = $carrier = '';

        $customerEmail = $employeeId = $employeeName = $managerName = $managerEmail = $mobileNumber = $colorOptions = $employeeFirstName = $employeeLastName = $locationCode = $costCentre = $employeeType = $currentWirelessCarrier = $vpName = $vpEmail = $upgradeEligibilityDate = $deviceModel = $requestType = $newCarrier = $businessJustification = $additionalComments = $requesterName = $requesterEmail = $approverName = $approverEmail = '';

        foreach ($order->get_items() as $item) {
            // Get meta data for each item
            $item_meta = $item->get_meta_data(); // Get all item meta data
            create_log('------Ticket item_meta: ' . json_encode($item_meta));

            $product_id = $item->get_product_id();
            $quantity = $item->get_quantity();
            $line_total = $item->get_total();
            $product = wc_get_product($product_id);
            $sku = $product->get_sku();
            $title = $product->get_title();
        }



        $mappingFields = array(
           'cf_employee_id' => 'cf_employee_id_1',
           'cf_first_name'  => 'cf_first_name',
           'cf_last_name'   => 'cf_last_name',
           'cf_employee_email' => 'cf_email_address',
           'cf_wire_mo_no' => 'cf_mobile_number',
           'cf_wireless_carrier' => 'cf_carrier',
           'cf_please_enter_your_current_wireless_carrier' => 'cf_current_carrier',
           'cf_device_model' => 'cf_device_model',
           'cf_eligibility_date' => 'cf_eligibility_date',
           'cf_request_type' => 'cf_picklist_1_1',
           'cf_additional_comments' => 'cf_additional_comments'
        );






        // $mappingFields = array(
        //    //'cf_employee_id_1' => 'cf_employee_id',
        //    //'cf_first_name' => 'cf_first_name' ,
        //    // 'cf_last_name' => 'cf_last_name',
        //    // 'cf_email_address' => 'cf_employee_email',
        //    // 'cf_mobile_number' => 'cf_wire_mo_no',
        //     //'cf_carrier'=>'cf_wireless_carrier',
        //     //'cf_current_carrier'=>'cf_please_enter_your_current_wireless_carrier',
        //    // 'cf_device_model' => 'cf_device_model',
        //     'cf_eligibility_date' => 'cf_eligibility_date',
        //     'cf_picklist_1_1'=>'cf_request_type',
        //    // 'cf_carrier'=>'cf_new_carrier' ,
        //     'cf_additional_comments'=>'cf_additional_commen'

        //     ///////////////////////////////////////////

        //     // 'cf_employee_id' => 'cf_employee_id_1',
        //     // 'cf_first_name' => 'cf_first_name',
        //     // 'cf_last_name' => 'cf_last_name',
        //     // 'cf_employee_email' => 'cf_email_address',
        //     // 'cf_location_code' => 'cf_location_code',
        //     // 'cf_los_cost_centre' => 'cf_cost_center',
        //     // 'cf_employee_type' => 'cf_employee_type',
        //     // 'cf_vp_name' => 'cf_vp_first_name',
        //     // 'cf_vp_email' => 'cf_vp_email_address',
        //     // 'cf_manager_name' => 'cf_manager_first_name',
        //     // 'cf_mgr_email' => 'cf_manager_email',
        //     // 'cf_device_model' => 'cf_current_device_model',
        //     // 'cf_form_title' => 'cf_picklist_1_1',
        //     // 'cf_request_type' => 'cf_picklist_1_1',
        //     // 'cf_fedex_wireless_carrier' => 'cf_carrier',
        //     // 'cf_additional_comments' => 'cf_magento_comments',
        //     // 'cf_quantity' => 'cf_quantity'

        // );
       // print_r($mappingFields);die();

       //create_log('--------mapfields : ' . json_encode($mappingFields));

        if (str_contains(strtolower($sku), 'att')) {
            $carrier = 'AT&T';
        } else {
            $carrier = 'verizon';
        }

        // create_log('------carrier name: ' . $carrier);
        // create_log('------sku name: ' . $sku);

        foreach ($ticketResult as $ticketData) {
            $key = $ticketData['key'];
            $value = $ticketData['value'];
            if (array_key_exists($key, $mappingFields)) {
                $data["cf"][$mappingFields[$key]] = strip_tags($value);
            }
            if ($key == 'cf_manager_name') {
                $managerName = $value;
            }
            if ($key == 'cf_mgr_email') {
                $managerEmail = $value;
            }
            if ($key == 'cf_vp_name') {
                $vpName = $value;
            }
            if ($key == 'cf_vp_email') {
                $vpEmail = $value;
            }
            if ($key == 'cf_employee_type' && $value == 'S') {
                $approvalType = 'S';

            } else if ($key == 'cf_employee_type' && $value == 'H') {
                $approvalType = 'H';
            } else {
                $approvalType = '';
            }
        }

        //create_log('--------Data--RAW : ' . json_encode($data));
        // Check if a user is logged in
        if (is_user_logged_in()) {
            // Get the user object
            $current_user = wp_get_current_user();
            // Get the user's display name
            $recepientName = $current_user->display_name;
            // Get the user's email address
            $recepientEmail = $current_user->user_email;
        }

        $managerName = 'Piya';
        $managerEmail = 'piya@ovationwireless.com';
        $vpName = 'Piya VP';
        $vpEmail = 'piya@ovationwireless.com';
        $recepientName = 'Piya Recipient';
        $recepientEmail = 'piya@ovationwireless.com';

        // $mqnqgerandvpandrecipentdata = array('managerName' => $managerName, 'managerEmail' => $managerEmail, 'vpName' => $vpName, 'vpEmail' => $vpEmail, 'recepientName' => $recepientName, 'recepientEmail' => $recepientEmail);

        // wp_mail('piya@karmicksolutions.com', 'MQNQGER and VP and Recipient Data', json_encode($mqnqgerandvpandrecipentdata));

        if ($approvalNeeded == 'Yes') {
     
            $data["contact"]["firstName"] = $managerName;
            $data["contact"]["lastName"] = '';
            $data["contact"]["email"] = 'piya@ovationwireless.com';  //'shubham@karmicksolutions.com';
            // $data["contact"]["email"] = $managerEmail;
            $data["cf"]["cf_manager_first_name"] = $managerName;
            // $data["cf"]["cf_manager_email"] = $managerEmail;
            $data["cf"]["cf_manager_email"] = 'piya@ovationwireless.com'; // 'shubham@karmicksolutions.com';

           // $data["subject"] = 'Your Paylocity Mobile Order Confirmation Approval Needed';
            $data["subject"] = 'Testing for Your Paylocity Mobile Order Confirmation';
            $data["cf"]["cf_shipping_state"] = $order->get_shipping_state();

        } else {

            $data['contact']['firstName'] = $recepientName;
            $data['contact']['email'] = $recepientEmail;
            $data['cf']['cf_first_name'] = $recepientName;
            $data['cf']['cf_email_address'] = $recepientEmail;
            $data["contact"]["lastName"] = '';
            //$data["subject"] = 'Your Paylocity Mobile Order Confirmation';
            $data["subject"] = 'Testing for Your Paylocity Mobile Order Confirmation';
        }

        //$data["cf"]["cf_email_address"] = $recepientEmail;
        $data["cf"]["cf_carrier"] = $carrier;
        $data["cf"]["cf_shipping_address"] = parseHtmlData($order->get_formatted_shipping_address());
        $data["description"] = get_phtml_template_as_string($order, $data);

        // $lookupApiData = lookup_api(['EmailAddress' => 'gissendannerd@vmcmail.com', 'PhoneNumber' => '', 'UserId' => '']);
        // Insert the approver name
        //$name_insert_id = insert_fs_meta('ticket_meta', $ticket_ID, 'cf_approver_name', $managerName);
        // create_log('------Name Insert ID: ' . json_encode($name_insert_id));
        // Insert the approver email
        // $email_insert_id = insert_fs_meta('ticket_meta', $ticket_ID, 'cf_approver_email', $managerEmail);
        // create_log('------Email Insert ID: ' . json_encode($email_insert_id));
        // $data["insert"]["u_order_total"] = '$' . $order->get_total();

        create_log('--------Data : ' . json_encode($data));

        create_zoho_ticket($data, $order);
    }

}

/**
 * Inserts a new meta record into the wp_fs_meta table.
 *
 * @param string $object_type The object type (e.g., 'ticket_meta').
 * @param int    $object_id   The ID of the object.
 * @param string $meta_key    The meta key to insert (e.g., 'cf_approver_name').
 * @param string $meta_value  The value for the meta key.
 * @return int|false The ID of the newly inserted row on success, false on failure.
 */
function insert_fs_meta($object_type, $object_id, $meta_key, $meta_value)
{
    global $wpdb;

    // Use the correct table name. In a real-world scenario, you should
    // use $wpdb->prefix . 'fs_meta' if that's the table name.
    $table_name = 'wp_fs_meta';

    // The data to be inserted.
    $data_to_insert = array(
        'object_type' => $object_type,
        'object_id' => $object_id,
        'key' => $meta_key,
        'value' => $meta_value,
        'created_at' => null, // Set to NULL or use current_time('mysql')
        'updated_at' => null, // Set to NULL or use current_time('mysql')
    );

    // The format of the data for security.
    $data_format = array(
        '%s', // object_type (string)
        '%d', // object_id (integer)
        '%s', // key (string)
        '%s', // value (string)
        '%s', // created_at (string)
        '%s', // updated_at (string)
    );

    $result = $wpdb->insert($table_name, $data_to_insert, $data_format);

    if ($result === false) {
        // Log an error if the insertion failed.
        error_log('Failed to insert into ' . $table_name . '. Error: ' . $wpdb->last_error);
        return false;
    }

    return $wpdb->insert_id;
}

function extractDeviceAndQuantity($inputString): array|null
{
    $mobileDeviceArray = explode(' (QTY -', $inputString);
    $mobileDevicePriceArray = explode(':', $inputString);

    if (is_array($mobileDeviceArray) && !empty($mobileDeviceArray)) {
        $mobileDevice = $mobileDeviceArray[0];
        $deviceQty = explode(':', str_replace(')', '', $mobileDeviceArray[1]));
        $data = [
            'device' => $mobileDevice,
            'qty' => $deviceQty[0],
            'price' => $mobileDevicePriceArray[1]
        ];
        return $data;
    } else {
        // Return null or a default value if no match is found.
        return null;
    }
}

?>