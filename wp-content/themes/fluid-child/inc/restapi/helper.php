<?php
include('restapi-auth.php');
/*
*
*/
//add_action('template_redirect', 'direct_login_callback');
function direct_login_callback()
{
    // Check if we are on the page with ID 9936
    if (is_page(10180)) {
        // Sanitize the email parameter
        $email = sanitize_email(base64_decode($_GET['email']));
        $sso_verify = sanitize_text_field(rawurldecode($_GET['sso_verify']));
        // Verify the nonce
        //if (!wp_check_password($email, $sso_verify)) {
        create_log('SSO Link API called with data SSO Login: ' . json_encode($_GET));
        //exit;
        if (!empty($email)) {
            // Get the user by email
            $user = get_user_by('email', $email);

            if ($user) {

                if (get_user_meta($user->ID, 'password_hash', true) == $sso_verify) {
                    // Log the user in
                    wp_set_current_user($user->ID);
                    wp_set_auth_cookie($user->ID);
                    do_action('wp_login', $user->user_login, $user);
                    update_user_meta($user->ID, 'password_hash', '');
                   
                    //sleep(2); // Delay for 2 seconds
                    //wp_redirect('/my-account');
                    exit('end execute');
                  
                }
            }
        }

        echo 'You are not authorized to access this page.';
        exit;
    }
}

/*
 *
 */
add_action('rest_api_init', 'register_service_now_api_route');
function register_service_now_api_route()
{
    register_rest_route(
        'ovation/v1', // Namespace and version
        '/sso-link', // Route
        array(
            'methods' => 'POST',
            'callback' => 'sso_link_restapi_callback',
            // 'permission_callback' => 'validate_authorization',
            'args' => array(
                'name' => array(
                    'required' => true, // Make the username argument required
                    'description' => __('Username to retrieve information for SSO.'),
                ),
                'email' => array(
                    'required' => true, // Make the email argument required
                    'format' => 'email', // Validate if it's a valid email format
                    'description' => __('Email address to retrieve information for SSO.'),
                ),
                'first_name' => array(
                    'required' => true, // Make the username argument required
                    'description' => __('First name to retrieve information for SSO.'),
                ),
                'last_name' => array(
                    'required' => false, // Make the username argument required
                    'description' => __('Last name to retrieve information for SSO.'),
                ),
            )
        )
    );

    register_rest_route(
        'ovation/v1', // Namespace and version
        '/order-update', // Route
        array(
            'methods' => 'POST',
           // 'callback' => 'service_now_restapi_callback',
            'callback' => 'zoho_restapi_callback',

            // 'permission_callback' => 'validate_authorization',
            'args' => array(
                // 'data' => array(
                //     'validate_callback' => function ($param, $request, $key) {
                //         return is_array($param);
                //     },
                //     'sanitize_callback' => function ($param, $request, $key) {
                //         return $param; // Data is processed in the callback
                //     },
                //     'required' => true,
                // )
            )
        )
    );
}

/*
 *
 */
/*function generate_token_restapi_callback($request){
    global $wpdb;
    $table = $wpdb->prefix . 'ovation_authUser';
    // Get the array data from the request body
    $data = $request->get_json_params();
    return $data;
    // Validate the input data
    if (!is_array($data) || empty($data)) {
        return new WP_REST_Response(['error' => 'Invalid or empty data array.'], 400);
    }

    $token = bin2hex(random_bytes(16)); // Generate token
   // $hashed_password = wp_hash_password($password);
    $wpdb->update(
        $table,
        [
            'username'   => $username,
            'password'   => $hashed_password,
            'ip_address' => $ip,
            'token'      => $token,
        ],
        [
            'ip_address' => $ip
        ],
        [
            '%s', '%s', '%s', '%s' // format for data (all strings)
        ],
        [
            '%s' // format for where (id is integer)
        ]
    );
    
    return new WP_REST_Response(['token' => $token, 'success' => 'Order updated succesfully.'], 200);
   // return $token;
}*/

/*
 * Validate the authorization header
 * This function checks if the request has a valid Basic Authorization header.
 * @param WP_REST_Request $request The REST request object.
 * @return bool|WP_Error Returns true if the authorization is valid, or a WP_Error object if not.
 */
function validate_authorization(WP_REST_Request $request)
{

    global $wpdb;
    $table = $wpdb->prefix . 'ovation_authUser';
    $headers = $request->get_headers();

    $authorization_header = isset($headers['authorization'][0]) ? trim($headers['authorization'][0]) : '';

    if (!$authorization_header || stripos($authorization_header, 'Basic ') !== 0) {
        return new WP_Error('unauthorized', 'No Basic Authorization header provided', ['status' => 401]);
    }

    // Extract and decode the Base64 encoded credentials
    $encoded_credentials = trim(substr($authorization_header, 6)); // Remove "Basic "
    $decoded_credentials = base64_decode($encoded_credentials);

    if ($decoded_credentials === false || strpos($decoded_credentials, ':') === false) {
        return new WP_Error('unauthorized', 'Invalid Basic Authorization format', ['status' => 401]);
    }

    list($username, $password) = explode(':', $decoded_credentials, 2);
    $username = sanitize_text_field($username);
    $password = sanitize_text_field($password);

    // Query your database to find a matching username and password
    // $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE uasername = %s AND password = %s", $username, $password));

    $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE password = %s", md5($password)));

    if (!$result) {
        return new WP_Error('unauthorized', json_encode($headers), 'Invalid Basic Authorization credentials', ['status' => 401]);
    }

    // Authentication successful
    return true;
}

/*
 * SSO link callback function
 */
function sso_link_restapi_callback($request)
{
    $data = $request->get_json_params();

    // Validate the input data
    if (!is_array($data) || empty($data)) {
        return new WP_REST_Response(['error' => 'Invalid or empty data array.'], 400);
    }

    create_log('SSO Link API called with data: ' . json_encode($data));
    
    $email = sanitize_email($data['email']);
    $username = sanitize_text_field($data['name']);
    $first_name = sanitize_text_field($data['first_name']);
    $last_name = sanitize_text_field($data['last_name']);
    $role = sanitize_text_field($data['role']);

    $user = get_user_by('email', $email);

    if (!$user) {
        $password = wp_generate_password(12, true);

        // Create the user
        $user_id = wp_create_user($username, $password, $email);
        $user = get_user_by('id', $user_id);
        $user->set_role($role);
        update_user_meta($user_id, 'first_name', sanitize_text_field($first_name));
        update_user_meta($user_id, 'last_name', sanitize_text_field($last_name));
        update_user_meta($user_id, 'display_name', sanitize_text_field($username));

        if (is_wp_error($user_id)) {
            $error = $user_id->get_error_message();
            return new WP_REST_Response(['error' => $error], 400);
        }
    }

    $email_encoded = base64_encode($email);
    $site_url = get_site_url();
    $sso_key = wp_hash_password($email);
    $sso_verify = rawurlencode($sso_key);
    update_user_meta($user->ID, 'password_hash', $sso_key);


    $ssoredirecturl = $site_url . "/sso-login?email=$email_encoded&sso_verify=$sso_verify";
    //return new WP_REST_Response(['error' => $site_url.'@@'], 400);
    return new WP_REST_Response(['success' => $ssoredirecturl], 200);
}

/*
 * Service now callback function
 */
// function service_now_restapi_callback($request)
// {
//     // Get the array data from the request body
//     $data = $request->get_json_params();

//     // Validate the input data
//     if (!is_array($data) || empty($data)) {
//         return new WP_REST_Response(['error' => 'Invalid or empty data array.'], 400);
//     }

//     create_log('Service Now Webhook API called with data: ' . json_encode($data));
//     // Validate required keys in each item
//     $required_keys = array('order_id', 'order_status', 'close_code', 'customer_note', 'shipping_carrier', 'shipping_tracking_number');

//     foreach ($data as $order_data) {
//         if (!is_array($order_data)) {
//             return new WP_REST_Response(['error' => 'Each item in the data array must be an array.'], 400);
//         }

//         if (count(array_intersect(array_keys($order_data), $required_keys)) !== count($required_keys)) {
//             return new WP_REST_Response(['error' => 'Missing required keys in the data.', 'required_keys' => $required_keys], 400);
//         }

//         $order_id_with_prefix = sanitize_text_field($order_data['order_id']);
//         $order_status = sanitize_text_field($order_data['order_status']);
//         $conversation_type = sanitize_text_field($order_data['conversation_type']);
//         $customer_note = sanitize_textarea_field($order_data['customer_note']);
//         $close_code = sanitize_text_field($order_data['close_code']);
//         $shipping_carrier = sanitize_text_field($order_data['shipping_carrier']);
//         $shipping_tracking_number = sanitize_text_field($order_data['shipping_tracking_number']);

//         $order_id_array = explode('-', $order_id_with_prefix);

//         if (is_array($order_id_array) && $order_id_array[0] == 'wc') {
//             $order_id = (int) $order_id_array[1];

//             $order = wc_get_order($order_id);

//             if (!$order) {
//                 return new WP_REST_Response(['error' => 'Order not found.', 'order_id' => $order_id_with_prefix], 400);
//             }

//             $order_status_sequence_array = [1 => 'open', 10 => 'pendingorder', 11 => 'pendingorder', 12 => 'pendingorder', 14 => 'pendingorder', 16 => 'pendingorder', 2 => 'pendingorder', 21 => 'waitingforcustomer', 22 => 'pendingorder', 26 => 'pendingorder', 28 => 'pendingorder', 29 => 'pendingorder', 3 => 'waitingforcustomer', 30 => 'pendingorder', 35 => 'waitingforapproval', 36 => 'pendingorder', 39 => 'pendingorder', 4 => 'waitingforcarrier', 5 => 'waitingforcarrier', 6 => 'closed', 7 => 'closed'];

//             // Update order status
//             $order->update_status($order_status_sequence_array[$order_status], 'Order status updated via API.', true);

//             // Update customer note
//             // $order->add_customer_note($customer_note);

//             // Add shipping carrier and tracking number as order meta
//             update_post_meta($order_id, '_shipping_carrier', $shipping_carrier);
//             update_post_meta($order_id, '_shipping_tracking_number', $shipping_tracking_number);
//         } elseif (is_array($order_id_array) && $order_id_array[0] == 'fs') {
//             global $wpdb;
//             $table_name = $wpdb->prefix . 'fs_tickets';
//             $ticket_id = $order_id_array[1];

//             if (!empty($ticket_id)) {
//                 // Check if the ticket ID exists in the database
//                 $ticket = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $ticket_id));

//                 if (!$ticket) {
//                     return new WP_REST_Response(['error' => 'Order not found.', 'order_id' => $order_id_with_prefix], 400);
//                 }

//                 // Update the ticket status
//                 if (!empty($order_status)) {
//                     $order_status_sequence_array = [1 => 'open', 10 => 'pending', 11 => 'pending', 12 => 'pending', 14 => 'pending', 16 => 'pending', 2 => 'pending', 21 => 'waitingforcustomer', 22 => 'pending', 26 => 'pending', 28 => 'pending', 29 => 'pending', 3 => 'waitingforcustomer', 30 => 'pending', 35 => 'waitingforapproval', 36 => 'pending', 39 => 'pending', 4 => 'waitingforcarrier', 5 => 'waitingforcarrier', 6 => 'closed', 7 => 'closed'];

//                     $sql = $wpdb->prepare(
//                         "UPDATE $table_name SET status = %s WHERE id = %d",
//                         $order_status_sequence_array[$order_status],
//                         $ticket_id
//                     );

//                     $orderStatusChangeResult = $wpdb->query($sql);

//                     if (!empty($customer_note) || !empty($shipping_carrier) || !empty($shipping_tracking_number) || !empty($close_code)) {
//                         $content = '';

//                         if (!empty($customer_note)) {
//                             $content .= '<p>Customer Note: ' . $customer_note . "</p>";
//                         }

//                         if (!empty($shipping_carrier)) {
//                             $content .= '<p>Shipping Carrier: ' . $shipping_carrier . "</p>";
//                         }

//                         if (!empty($shipping_tracking_number)) {
//                             $content .= '<p>Shipping Tracking Number: ' . $shipping_tracking_number . "</p>";
//                         }

//                         if (!empty($close_code)) {
//                             $content .= '<p>Close Code: ' . $close_code . "</p>";
//                         }

//                         // Add the content to the ticket
//                         $conversationTableName = $wpdb->prefix . 'fs_conversations';

//                         // 4. Prepare and execute the SELECT query to check for existing content hash
//                         $customer_id = $wpdb->get_var(
//                             $wpdb->prepare(
//                                 "SELECT customer_id FROM {$table_name} WHERE id = %d",
//                                 $ticket_id
//                             )
//                         );

//                         $insertContentResult = $wpdb->insert(
//                             $conversationTableName,
//                             array(
//                                 'ticket_id' => $ticket_id,
//                                 'person_id' => $customer_id,
//                                 'conversation_type' => !empty($conversation_type) ? $conversation_type : 'response',
//                                 'content' => $content,
//                                 'source' => 'api',
//                                 'content_hash' => md5($content),
//                                 'message_id' => null,
//                                 'created_at' => date('Y-m-d H:i:s'),
//                                 'updated_at' => date('Y-m-d H:i:s'),
//                             ),
//                             array(
//                                 '%d', // ticket_id (bigint unsigned)
//                                 '%d', // customer_id (bigint unsigned)
//                                 '%s', // conversation_type (longtext)
//                                 '%s', // content (longtext)
//                                 '%s', // source (varchar)
//                                 '%s', // content_hash (varchar)
//                                 '%s', // message_id (varchar)
//                                 '%s', // created_at (timestamp)
//                                 '%s', // updated_at (timestamp)
//                             )
//                         );

//                         // if ($insertContentResult === false) {
//                         //     // Log the specific database error for debugging
//                         //     create_log('Database Error: ' . $wpdb->last_error);
//                         // }

//                     }

//                     if ($orderStatusChangeResult === 0) {
//                         return new WP_REST_Response(['order' => $order_id_with_prefix, 'success' => 'Order updated successfully.'], 200);
//                         // return new WP_REST_Response(['order' => $order_id_with_prefix, 'success' => 'Order updated successfully (No changes made).'], 200);
//                     } elseif ($orderStatusChangeResult !== false) {
//                         return new WP_REST_Response(['order' => $order_id_with_prefix, 'success' => 'Order updated successfully.'], 200);
//                     } else {
//                         return new WP_REST_Response(['error' => 'Order not found or update failed.', 'order_id' => $order_id_with_prefix], 400);
//                     }
//                 }

//             } else {
//                 return new WP_REST_Response(['error' => 'Order id is not valid.', 'order_id' => $order_id_with_prefix], 400);
//             }
//         } else {
//             return new WP_REST_Response(['error' => 'Order id is not valid.', 'order_id' => $order_id_with_prefix], 400);
//         }
//     }

//     // Return the processed data as a JSON response
//     return new WP_REST_Response(['order' => $order_id_with_prefix, 'success' => 'Order updated succesfully.'], 200);
// }

function zoho_restapi_callback($request)
{
    // Get the array data from the request body
    $data = $request->get_params();

    // Validate the input data
    if (!is_array($data) || empty($data)) {
        return new WP_REST_Response(['error' => 'Invalid or empty data array.'], 400);
    }

    create_log('Zoho Webhook API called with data: ' . json_encode($data));

    $type = sanitize_text_field($data['type']);

    if ($type == 'details') {

        $order_id = sanitize_text_field($data['cf_order_number']);
        $order_status = sanitize_text_field($data['status']);
        // $conversation_type = sanitize_text_field($data['conversation_type']);
        $conversation_type = '';
        $customer_note = sanitize_textarea_field($data['cf_magento_comments']);
        // $close_code = sanitize_text_field($data['close_code']);
        $shipping_carrier = sanitize_text_field($data['cf_carrier']);
        $mobile_number = sanitize_text_field($data['cf_mobile_number']);
        $shipping_tracking_number = sanitize_text_field($data['cf_tracking_number_for_shipping']);
        $is_approved = sanitize_text_field($data['cf_is_approved']);
        $approve_or_reject_note = sanitize_textarea_field($data['cf_approve_or_reject_note']);

        if (!empty($order_id)) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'fs_tickets';
            $ticket_id = (int) $order_id;

            if (!empty($ticket_id)) {
                // Check if the ticket ID exists in the database
                $ticket = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $ticket_id));

                if (!$ticket) {
                    return new WP_REST_Response(['error' => 'Order not found.', 'order_id' => $order_id], 400);
                }

                // Update the ticket status
                if (!empty($order_status)) {
                    $order_status_sequence_array = [
                        'Open' => 'open',
                        // 'On Hold' => 'on_hold',
                        // 'Escalated' => 'escalated',
                        'Closed' => 'closed',
                        'Waiting for Carrier' => 'waiting_for_carrier',
                        'In Transit' => 'in_transit',
                        'Waiting for Customer' => 'waiting_for_customer',
                        'Closed (Manager Denied)' => 'closed',
                        'Closed (Miss Configuration)' => 'closed',
                        'Closed (Other)' => 'closed',
                        'On Hold - Manager Never Responded' => 'closed_manager_denied',
                        'PENDING' => 'pending',
                        'Back-ordered' => 'pending',
                        'Waiting for Approval' => 'waiting_for_approval',
                        'Waiting for Approval Final Reminder' => 'waiting_for_approval',
                        'Waiting for Approval Second Attempt' => 'waiting_for_approval',
                        'Waiting for Approval Third Attempt' => 'waiting_for_approval'
                    ];

                    $sql = $wpdb->prepare(
                        "UPDATE $table_name SET status = %s WHERE id = %d",
                        $order_status_sequence_array[$order_status],
                        $ticket_id
                    );

                    $orderStatusChangeResult = $wpdb->query($sql);

                    create_log('Adding comment for details - ');

                    $commentData = array(
                        'ticket_id' => $ticket_id,
                        'table_name' => $table_name,
                        'is_approved' => $is_approved,
                        'approve_or_reject_note' => $approve_or_reject_note,
                        'shipping_carrier' => $shipping_carrier,
                        'shipping_tracking_number' => $shipping_tracking_number,
                        'mobile_number' => $mobile_number,
                        // 'close_code' => $close_code,
                        'conversation_type' => $conversation_type,
                        'customer_note' => $customer_note
                    );

                    create_log('Comment data for details - ' . json_encode($commentData));

                    $addCommentResponse = add_comment($commentData);

                    create_log('Add comment response - ' . json_encode($addCommentResponse));

                    if ($orderStatusChangeResult === 0) {
                        return new WP_REST_Response(['order' => $order_id, 'success' => 'Order updated successfully.'], 200);
                        // return new WP_REST_Response(['order' => $order_id_with_prefix, 'success' => 'Order updated successfully (No changes made).'], 200);
                    } elseif ($orderStatusChangeResult !== false) {
                        return new WP_REST_Response(['order' => $order_id, 'success' => 'Order updated successfully.'], 200);
                    } else {
                        return new WP_REST_Response(['error' => 'Order not found or update failed.', 'order_id' => $order_id], 400);
                    }
                }

            } else {
                return new WP_REST_Response(['error' => 'Order id is not valid.', 'order_id' => $order_id], 400);
            }
        } else {
            return new WP_REST_Response(['error' => 'Order id is not valid.', 'order_id' => $order_id], 400);
        }
    } elseif ($type == 'comment') {
        create_log('Adding comment for comment type - ');

        global $wpdb;

        $zoho_ticket_id = sanitize_text_field($data['ticket_id']);
        $customer_note = sanitize_textarea_field($data['plainText']);

        // Prepare the query safely
        $query = $wpdb->prepare(
            "SELECT object_id 
            FROM {$wpdb->prefix}fs_meta 
            WHERE `key` = %s 
            AND `value` = %s",
            'cf_zoho_ticket_id',
            "$zoho_ticket_id"
        );

        // Execute to get a single object_id
        $ticket_id = $wpdb->get_var($query);

        $commentData = array(
            'ticket_id' => $ticket_id,
            'customer_note' => $customer_note
        );
        
        create_log('Comment data for comment type - ' . json_encode($commentData));

        $addCommentResponse = add_comment($commentData);

        create_log('Add comment response for comment type - ' . json_encode($addCommentResponse));

        if ($addCommentResponse) {
            return new WP_REST_Response(['order' => $ticket_id, 'success' => 'Comment added successfully.'], 200);
        } else {
            return new WP_REST_Response(['error' => 'Failed to add comment.', 'order_id' => $ticket_id], 400);
        }
    } elseif ($type == 'thread') {
        create_log('Adding comment for thread type - ');

        global $wpdb;

        $zoho_ticket_id = sanitize_text_field($data['ticket_id']);
        $customer_note = sanitize_textarea_field($data['formattedText']);

        // Prepare the query safely
        $query = $wpdb->prepare(
            "SELECT object_id 
            FROM {$wpdb->prefix}fs_meta 
            WHERE `key` = %s 
            AND `value` = %s",
            'cf_zoho_ticket_id',
            "$zoho_ticket_id"
        );

        // Execute to get a single object_id
        $ticket_id = $wpdb->get_var($query);

        $commentData = array(
            'ticket_id' => $ticket_id,
            'customer_note' => $customer_note
        );

        create_log('Comment data for thread type - ' . json_encode($commentData));

        $addCommentResponse = add_comment($commentData);

        create_log('Add comment response for thread type - ' . json_encode($addCommentResponse));

        if ($addCommentResponse) {
            return new WP_REST_Response(['order' => $ticket_id, 'success' => 'Thread comment added successfully.'], 200);
        } else {
            return new WP_REST_Response(['error' => 'Failed to add thread comment.', 'order_id' => $ticket_id], 400);
        }
    } else {
        return new WP_REST_Response(['error' => 'Invalid type provided.'], 400);
    }

    // Return the processed data as a JSON response
    return new WP_REST_Response(['order' => $order_id, 'success' => 'Order updated succesfully.'], 200);
}


function add_comment(array $data)
{
    global $wpdb;

    // Extract data with defaults to prevent "Undefined Index" notices
    $ticket_id = isset($data['ticket_id']) ? (int) $data['ticket_id'] : 0;
    $table_name = isset($data['table_name']) ? $data['table_name'] : $wpdb->prefix . 'fs_tickets';
    $is_approved = isset($data['is_approved']) ? $data['is_approved'] : null;
    $approve_or_reject_note = isset($data['approve_or_reject_note']) ? $data['approve_or_reject_note'] : '';
    $shipping_carrier = isset($data['shipping_carrier']) ? sanitize_text_field($data['shipping_carrier']) : '';
    $shipping_tracking_number = isset($data['shipping_tracking_number']) ? sanitize_text_field($data['shipping_tracking_number']) : '';
    $mobile_number = isset($data['mobile_number']) ? sanitize_text_field($data['mobile_number']) : '';
    $close_code = isset($data['close_code']) ? sanitize_text_field($data['close_code']) : '';
    $conversation_type = isset($data['conversation_type']) ? $data['conversation_type'] : 'response';
    $customer_note = isset($data['customer_note']) ? $data['customer_note'] : '';

    // 1. Process Approval Note Regex
    if (isset($is_approved)) {
        if (!empty($approve_or_reject_note)) {
            // The '^' symbol anchors the match to the very beginning of the string
            $pattern = '/^(approved|denied)\s*/i';
            $customer_note = preg_replace($pattern, '', $approve_or_reject_note);
        }
    }

    // 2. Build HTML Content
    if (!empty($customer_note) || !empty($shipping_carrier) || !empty($shipping_tracking_number) || !empty($close_code)) {
        $content = '';

        if (!empty($customer_note)) {
            $content .= '<p>Customer Note: ' . esc_html($customer_note) . "</p>";
        }

        if (!empty($mobile_number)) {
            $content .= '<p>Mobile Number: ' . esc_html($mobile_number) . "</p>";
        }

        if (!empty($shipping_carrier)) {
            $content .= '<p>Shipping Carrier: ' . esc_html($shipping_carrier) . "</p>";
        }

        if (!empty($shipping_tracking_number)) {
            $content .= '<p>Shipping Tracking Number: ' . esc_html($shipping_tracking_number) . "</p>";
        }

        // if (!empty($close_code)) {
        //     $content .= '<p>Close Code: ' . $close_code . "</p>";
        // }

        // 3. Database Operations
        $conversationTableName = $wpdb->prefix . 'fs_conversations';

        // Fetch the customer_id associated with the ticket
        $customer_id = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT customer_id FROM {$table_name} WHERE id = %d",
                $ticket_id
            )
        );

        // Fetch the most recent entry to prevent duplicates
        $lastEntry = $wpdb->get_row($wpdb->prepare(
            "SELECT content_hash FROM $conversationTableName 
            WHERE ticket_id = %d 
            ORDER BY created_at DESC 
            LIMIT 1",
            $ticket_id
        ));

        $newContentHash = md5($content);

        // 4. Check for duplicates
        if ($lastEntry && $lastEntry->content_hash === $newContentHash) {
            // Log if needed: create_log('Duplicate detected...');
            return false;
        } else {
            // Proceed with Insert
            $insertContentResult = $wpdb->insert(
                $conversationTableName,
                array(
                    'ticket_id' => $ticket_id,
                    'person_id' => $customer_id,
                    'conversation_type' => !empty($conversation_type) ? $conversation_type : 'response',
                    'content' => $content,
                    'source' => 'api',
                    'content_hash' => $newContentHash,
                    'message_id' => null,
                    'created_at' => current_time('mysql'),
                    'updated_at' => current_time('mysql'),
                ),
                array('%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
            );

            if ($insertContentResult === false) {
                if (function_exists('create_log')) {
                    create_log('Database Error: ' . $wpdb->last_error);
                }
                return false;
            }

            return $wpdb->insert_id;
        }
    }

    return false;
}