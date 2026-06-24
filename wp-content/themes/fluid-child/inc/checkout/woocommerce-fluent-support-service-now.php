<?php

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

add_action('woocommerce_checkout_order_processed', 'create_service_now_ticket', 10);
function create_service_now_ticket($order_id)
{
    $order = wc_get_order($order_id);

    if (!$order) {
        return;
    }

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

    $recepientName = $managerName = $secondaryName = $secondaryManagerName = $optionsPrice = '';

    foreach ($order->get_items() as $item) {
        // Get meta data for each item
        // $item_meta = $item->get_meta_data(); // Get all item meta data

        $product_id = $item->get_product_id();
        $quantity = $item->get_quantity();
        $line_total = $item->get_total();
        $product = wc_get_product($product_id);
        $sku = $product->get_sku();
        $title = $product->get_title();
        $carrier = get_post_meta($product_id, 'carrier', true);
    }

    $mappingFields = array(
        'cf_form_title' => 'u_service_request_type',
        'cf_product_sku' => 'u_product_sku',
        'cf_users_email_address' => 'u_employee_email',
        'cf_first_name' => 'u_employee_first_name',
        'cf_last_name' => 'u_employee_last_name',
        'cf_gl_code' => 'u_cost_center',
        'cf_billable_cost_center' => 'u_billable_cost_center',
        'cf_group' => 'u_group',
        'cf_mgr_first_name' => 'u_manager_name',
        'manager_fname' => 'u_manager_name',
        'cf_manager_name' => 'u_manager_name',
        // 'cf_manager_last_name' => 'u_manager_name',
        'cf_managers_email_address' => 'u_manager_email',
        'cf_mgr_email' => 'u_manager_email',
        'manager_email' => 'u_manager_email',
        'cf_request_type' => 'u_request_type',
        'cf_area_code' => 'u_area_code_request',
        'cf_zip_codepostal_code' => 'u_postal_code',
        // 'cf_carrier' => 'u_wireless_carrier',
        'cf_color_options_available' => 'u_color_option',
        'cf_memory' => 'u_memory_option',
        'cf_carrier_rate_plan' => 'u_carrier_rate_plan',
        'cf_included_features' => 'u_feature_addons',
        'cf_optional_features' => 'u_feature_addons',
        'cf_shared_mail_box_info' => 'u_shared_mailbox_additional_information',
        'cf_shared_device_description' => 'u_shared_device_name',
        // 'cf_bypass_action' => 'u_bypass_action',
        'cf_option_price' => 'u_options_price',
        'cf_product_price' => 'u_price',
        'cf_total' => 'u_order_total',
        'cf_shipping_address' => 'u_shipping_address',
        'cf_shipping_address_' => 'u_shipping_address',
        'cf_additional_inform' => 'u_work_notes',
        'cf_quantity' => 'u_quantity',
        'cf_approver_name' => 'u_approver_name',
        'cf_approver_email' => 'u_approver_email',
        'cf_wireless_mobile_number' => 'u_corporate_wireless_mobile_number',
        'cf_wireless_number' => 'u_corporate_wireless_mobile_number',
        'cf_wire_mo_no' => 'u_corporate_wireless_mobile_number',
        'cf_device_model' => 'u_device_model',
        'cf_subscription_status' => 'u_contract_end_date',
        'cf_eligible_for_upgrade' => 'u_upgrade_eligible',
        'cf_service_type' => 'u_service_type',
        'cf_personal_number_to_transfer_to_corporate_account' => 'u_personal_mobile_number',
        'cf_carrier_name_of_personal_account' => 'u_p_carrier_name',
        'cf_account_number_of_personal_account' => 'u_p_account_number',
        'cf_account_holder_name_of_personal_account' => 'u_p_account_holder',
        'cf_billing_address_of_personal_carrier_account' => 'u_billing_address',
        'cf_additional_comment' => 'u_additional_information',
        'cf_shipping_options' => 'u_shipping_option',
        'cf_attention_to_team_fishel' => 'u_attention',
        'cf_reason_for_request' => 'u_reason',
        'cf_alternate_shipping_address' => 'u_shipping_address',
        'cf_add_accessory_options_' => 'u_accessories',
        'cf_business_justification_' => 'u_business_justification',
        'cf_country' => 'u_country',
        'cf_elig_upgrade_disc' => 'u_discount'
    );

    foreach ($ticketResult as $ticketData) {
        $key = $ticketData['key'];
        $value = $ticketData['value'];

        if (array_key_exists($key, $mappingFields)) {
            if ($key == 'cf_request_type') {
                $value = str_replace('&', 'And', $value);
            } elseif ($key == 'cf_first_name') {
                // $recepientName = $value;
            } elseif ($key == 'cf_last_name') {
                // $recepientName = !empty($recepientName) ? ' ' . $value : $value;
            } elseif ($key == 'cf_employee_email') {
                // $recepientEmail = $value;
            } elseif ($key == 'cf_p_ur_mgr_first' || $key == 'cf_manager_first_name') {
                // $managerName = $value;
            } elseif ($key == 'cf_p_ur_mgr_last' || $key == 'cf_manager_last_name') {
                // $managerName = $managerName . ' ' . $value;
            } elseif ($key == 'cf_s_ur_emp_fir_name') {
                $secondaryName = $value;
            } elseif ($key == 'cf_s_ur_emp_last_nam') {
                $secondaryName = $secondaryName . ' ' . $value;
            } elseif ($key == 'cf_s_ur_mgr_first') {
                $secondaryManagerName = $value;
            } elseif ($key == 'cf_s_ur_mgr_last') {
                $secondaryManagerName = $secondaryManagerName . ' ' . $value;
            }

            $data["insert"][$mappingFields[$key]] = $value;
        }

        if ($ticketData['key'] == 'cf_request_type') {
            $data["insert"]["u_service_request_type"] = str_replace('&', 'And', $ticketData['value']);
        } elseif ($ticketData['key'] == 'cf_bypass_approvals') {
            $bypassAction = (strtolower($ticketData['value']) == 'yes') ? '|Bypass Approvals' : '';
        } elseif ($ticketData['key'] == 'cf_bypass_emails') {
            $bypassAction .= (strtolower($ticketData['value']) == 'yes') ? '|Bypass Emails|' : '';
        } elseif ($ticketData['key'] == 'cf_wireless_carrier') {
            if (strpos($value, '&') !== false) {
                $data["insert"]["u_wireless_carrier"] = str_replace('&', '', $value);
            } elseif ($value == 'FirstNet (NEW) US') {
                $data["insert"]["u_wireless_carrier"] = 'ATT';
            } else {
                $data["insert"]["u_wireless_carrier"] = $ticketData['value'];
            }
        } elseif ($key == 'cf_p_ur_mgr_first' || $key == 'cf_manager_first_name') {
            $managerName .= ' ' . $value;
        } elseif ($key == 'cf_p_ur_mgr_last' || $key == 'cf_manager_last_name') {
            $managerName .= $value;
        }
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

    if (!empty($bypassAction)) {
        $data["insert"]["u_bypass_action"] = $bypassAction;
    }

    if (!isset($data["insert"]["u_device_model"])) {
        $data["insert"]["u_device_model"] = $title;
        $data["insert"]["u_product_sku"] = $sku;
        $data["insert"]["u_product_quantity"] = $quantity;
        $data["insert"]["u_price"] = '$' . number_format($line_total, 2);
        $data["insert"]["u_wireless_carrier"] = $carrier ? str_replace('&', '', $carrier) : '';
    } else {
        $data["insert"]["u_product_sku"] = $sku;
        $data["insert"]["u_product_quantity"] = $quantity;
        $data["insert"]["u_price"] = '$' . number_format($line_total, 2);
    }

    $data["insert"]["u_options_price"] = '$00.00';
    // if (!empty($recepientName)) {
    //     $data["insert"]["u_recipient_name"] = $recepientName;
    // }

    if (!empty($managerName)) {
        // Split the name string into an array of words
        $parts = explode(' ', $managerName);

        // Reverse the order of the elements in the array
        $reversed_parts = array_reverse($parts);

        // Join the array elements back into a string
        $reversed_name = implode(' ', $reversed_parts);

        $data["insert"]["u_manager_name"] = $reversed_name;
    }

    if (!empty($secondaryName)) {
        $data["insert"]["u_secondary_name"] = $secondaryName;
    }

    if (!empty($secondaryManagerName)) {
        $data["insert"]["u_secondary_manager_name"] = $secondaryManagerName;
    }

    $lookupApiData = lookup_api(['EmailAddress' => $data["insert"]["u_employee_email"], 'PhoneNumber' => '', 'IsPhonenumber' => '0']);

    if(isset($_SESSION['orderfor_mobile']) && !empty($_SESSION['orderfor_mobile'])) {
        // create_log('Session orderfor_mobile after checkout : ' . $_SESSION['orderfor_mobile']);
        // create_log('Subscription Code after checkout : ' . $_SESSION['subscription_code']);

        if(isset($_SESSION['subscription_code'])) {
            $SubscriptionNumberArray = explode(',',$lookupApiData['data']['SubscriptionNumber']);
            $data["insert"]["u_corporate_wireless_mobile_number"] = $SubscriptionNumberArray[$_SESSION['subscription_code']];
            unset($_SESSION['subscription_code']);
        }
    }

    $data["insert"]["u_employee_id"] = $lookupApiData['data']['EmployeeId'];
    // $data["insert"]["u_approver_name"] = $lookupApiData['data']['ManagerFirstName'] . ' ' . $lookupApiData['data']['ManagerLastName'];
    // $data["insert"]["u_approver_email"] = $lookupApiData['data']['ManagerEmailId'];

    // Insert the approver name
    // $name_insert_id = insert_fs_meta('ticket_meta', $ticket_ID, 'cf_approver_name', $data["insert"]["u_approver_name"]);

    // // create_log('------Name Insert ID: ' . json_encode($name_insert_id));

    // // Insert the approver email
    // $email_insert_id = insert_fs_meta('ticket_meta', $ticket_ID, 'cf_approver_email', $data["insert"]["u_approver_email"]);

    // create_log('------Email Insert ID: ' . json_encode($email_insert_id));
    $data["insert"]["u_ship_to_name"] = $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name();

    if (empty($data["insert"]["u_shipping_address"])) {
        $data["insert"]["u_shipping_address"] = $order->get_shipping_address_1();
    }
    
    if (empty($data["insert"]["u_postal_code"])) {
        $data["insert"]["u_postal_code"] = $order->get_shipping_postcode();
    }

    $data["insert"]["u_city"] = $order->get_shipping_city();
    $data["insert"]["u_state_province"] = $order->get_shipping_state();

    // $data["insert"]["u_country"] = $order->get_shipping_country();
    $data["insert"]["u_work_notes"] = $order->get_customer_note();
    $data["insert"]["u_order_total"] = '$' . $order->get_total();

    $data["insert"]["u_description"] = '';

    // create_log('Woocommerce to SNOW Data : ' . json_encode($data));
    create_ticket($data);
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