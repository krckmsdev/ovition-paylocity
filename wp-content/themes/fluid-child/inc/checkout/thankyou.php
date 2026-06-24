<?php
use FluentSupport\App\Models\Ticket;
use FluentSupport\App\Services\Helper;



//define('CUSTOM_LOG_FILE', WP_CONTENT_DIR . '/logs/service-now-create-ticket.log');
define('CUSTOM_LOG_FILE', WP_CONTENT_DIR . '/themes/fluid-child/logs/zoho-create-ticket.log');

add_action('wp_ajax_ticket_approve_and_reject', 'ticket_approve_and_reject_callback');
function ticket_approve_and_reject_callback()
{
    create_log('--------- Ticket Approve and Reject Start -------------');

    $fluent_support_ticket_id = isset($_POST['ticket_id']) ? sanitize_text_field($_POST['ticket_id']) : '';
    $status = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : '';
    $note = isset($_POST['note']) ? sanitize_text_field($_POST['note']) : ''; // add by shubham on 2026-02-11

    create_log('Ticket Approve and Reject Post Data - ' . json_encode($_POST));

    if (empty($status)) {
        $response = array(
            'status' => 'error',
            'message' => 'Please select status.'
        );
        wp_die();
    }

    // added code for add comment in zoho when approve and reject from portal - by shubham on 2026-03-25
    $dataComment["isPublic"] = true;
    $dataComment["contentType"] = 'html';

    $current_user = wp_get_current_user();

    if ($status == 'approved') {
        $data["status"] = 'Open';
        $data["cf"]["cf_is_approved"] = (int) 1;
        $data["cf"]["cf_magento_comments"] = $current_user->display_name . ' approved the request from the portal. Note: ' . $note; // add by shubham on 2026-02-11
        $dataComment["content"] = $current_user->display_name . ' approved the request from the portal. Note: ' . $note; // add by shubham on 2026-02-25
    } elseif ($status == 'rejected') {
        $data["status"] = 'Closed (Manager Denied)';
        $data["cf"]["cf_is_approved"] = (int) 0;
        $data["cf"]["cf_magento_comments"] = $current_user->display_name . ' rejected the request from the portal. Note: ' . $note; // add by shubham on 2026-02-11
        $dataComment["content"] = $current_user->display_name . ' rejected the request from the portal. Note: ' . $note; // add by shubham on 2026-02-25
    } else {
        $response = array(
            'status' => 'error',
            'message' => 'Please select status.'
        );
        wp_die();
    }

    create_log('Ticket Approve and Reject Post Data - ' . json_encode($data));

    $zoho_ticket_id = Helper::getTicketMeta($fluent_support_ticket_id, 'cf_zoho_ticket_id');

    create_log('Zoho Ticket Id - ' . $zoho_ticket_id);

    $updateResponse = update_zoho_ticket($data, $zoho_ticket_id);
    
    create_log('Zoho Update Api Response - ' . json_encode($updateResponse));
    create_log('Zoho Comment Data - ' . json_encode($dataComment));

    $commentResponse = add_zoho_ticket_comment($dataComment, $zoho_ticket_id);

    create_log('Zoho Comment Api Response - ' . json_encode($commentResponse));

    // if ($updateResponse['success']) {
    if (isset($updateResponse['id'])) { // modified by shubham on 2026-02-11
        Helper::updateTicketMeta($fluent_support_ticket_id, 'approve_status', $status);

        $response = array(
            'status' => 'success',
            'message' => 'Ticket status updated successfully'
        );
    } else {
        $response = array(
            'status' => 'error',
            'message' => 'Failed to update ticket status'
        );
    }

    // Return the response as JSON
    wp_send_json($response);

    // It's crucial to call wp_die() at the end of your AJAX callback
    wp_die();
}
function get_phtml_template_as_string($order, $orderData)
{
    // Define the path to the template file.
    $template_path = WP_CONTENT_DIR . '/themes/fluid-child/inc/checkout/email-template.phtml';

    // Get the base URL for the front-end of your site.
    $base_url = home_url();

    // Returns an array of upload directory information
    $upload_dir = wp_upload_dir();

    // The base URL of the uploads directory
    $uploads_url = $upload_dir['baseurl'];
   // $logo_url = $base_url . $uploads_url . '/2025/06/iron-mountain-logo.svg';
     $logo_url = $base_url . $uploads_url . '/2026/02/Picture1-1.png';

    // Check if the file exists to avoid errors.
    if (!file_exists($template_path)) {
        return '';
    }
    // If the data is an object, convert it to an array of its public properties.
    if (is_object($order)) {

        foreach ($order->get_items() as $item) {
            // Get meta data for each item
            $itemMetaData = $item->get_meta_data();

            $product_id = $item->get_product_id();
            $quantity = $item->get_quantity();
            $line_total = $item->get_total();
            $product = wc_get_product($product_id);
            $sku = $product->get_sku();
            $title = $product->get_title();
        }

        $template_data = [
            'logo_url' => $logo_url,
            'order_id' => $orderData["cf"]["cf_order_number"],
            'created_at' => $order->get_date_created()->date('M d, Y, h:i:s A'),
            'shipping_address' => $order->get_formatted_shipping_address(),
            'order_comment' => $orderData["cf"]["cf_magento_comments"],
            'title' => $title,
            'sku' => $sku,
            'itemMetaData' => $itemMetaData,
            'subTotal' => number_format($order->get_subtotal(), 2),
            'shipping_cost' => number_format($order->get_shipping_total(), 2),
            'tax' => number_format($order->get_total_tax(), 2),
            'grand_total' => number_format($order->get_total(), 2),
            'name' => $orderData["cf"]["cf_first_name"] . ' ' . $orderData["cf"]["cf_last_name"],
        ];
    }
    // create_log('Template Data - ' . json_encode($template_data));

    // Extract the data array into individual variables.
    // This makes it easy to access variables like $name in the template.
    // Use `extract` with caution, as it can overwrite existing variables.
    if (!empty($template_data) && is_array($template_data)) {
        extract($template_data);
    }
       // Start output buffering.
       ob_start();
       // Include the template file. Its output is now buffered.
      include($template_path);
      // Get the contents of the buffer and clean it.
     $output = ob_get_clean();
    // Return the captured output.
    return $output;
}
function create_zoho_ticket($data, $order): void
{

    $order_status_sequence_array = [
        'Open' => 'open',
        'Waiting for Approval' => 'waiting_for_approval'
    ];
    $url_model = 'https://ovation-api-management.azure-api.net/api/v1/tickets';
    $ch_model = curl_init();
    curl_setopt($ch_model, CURLOPT_URL, $url_model);
    curl_setopt($ch_model, CURLOPT_POST, 1);
    curl_setopt($ch_model, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch_model, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch_model, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
        'Authorization : Bearer 1000.40d525f8529fe9c78f9e65524ae76dab.1a9c69a69cd47983f2839b2ab77efddd'
    ));
    curl_setopt($ch_model, CURLOPT_RETURNTRANSFER, true);
    $response_model = curl_exec($ch_model);
    $result_model = json_decode($response_model, true);

    create_log('First try to create ticket response - ' . $response_model);

    if (isset($result_model['errorCode']) && $result_model['errorCode'] == 'INVALID_OAUTH') {
        $url = 'https://ovation-api-management.azure-api.net/oauth/v2/token?refresh_token=1000.abc75dcf58ea2ce3f1cc6fef020a36d1.9f4928b4e8eef9186363f41633415ace&client_id=1000.LDP60Z0CTHXIW6ZEZG2RZYYQEK63KU&client_secret=223d961de83dc9973f3c9fadc4b5291df4e22e213c&scope=Desk.tickets.ALL,Desk.contacts.READ,Desk.contacts.CREATE,Desk.contacts.WRITE,Desk.contacts.UPDATE,Desk.search.READ,Desk.tasks.ALL,Desk.basic.READ&grant_type=refresh_token';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051'
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $result_token_model = json_decode($response, true);

     create_log('Create auth token response - ' . $response);

        if (isset($result_token_model['access_token']) && $result_token_model['access_token'] != '') {
            $access_token = $result_token_model['access_token'];
            $url_model_token = 'https://ovation-api-management.azure-api.net/api/v1/tickets';
            $ch_model_token = curl_init();
            curl_setopt($ch_model_token, CURLOPT_URL, $url_model_token);
            curl_setopt($ch_model_token, CURLOPT_POST, 1);
            curl_setopt($ch_model_token, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch_model_token, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch_model_token, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
                'Authorization : Bearer ' . $access_token
            ));
            curl_setopt($ch_model_token, CURLOPT_RETURNTRANSFER, true);
            $response_model_token = curl_exec($ch_model_token);
            $result_model_data = json_decode($response_model_token, true);

            create_log('Ticket create response======' . date('Y-m-d H:i:s') . ' - ' . $response_model_token);

            if (isset($result_model_data['ticketNumber'])) {
                try {
                    // You can also set a hard-coded value.
                    $order->update_meta_data('_order_sent_to_zoho', 1);
                    $order->update_meta_data('_zoho_ticket_number', $result_model_data['ticketNumber']);
                    $order->update_meta_data('_zoho_ticket_id', $result_model_data['id']);

                    // Insert the zoho ticket id in fluent support meta for future reference
                    $zoho_ticket_id_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_id', $result_model_data['id']);

                    // Insert the zoho ticket number in fluent support meta for future reference
                    $zoho_number_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_numbe', $result_model_data['ticketNumber']);

                    // Update the ticket status in Fluent Support based on the Zoho order status
                    global $wpdb;
                    $table_name = $wpdb->prefix . 'fs_tickets';
                    $order_status = $result_model_data['status']; // Assuming Zoho returns the order status in this field

                    $sql = $wpdb->prepare(
                        "UPDATE $table_name SET status = %s WHERE id = %d",
                        $order_status_sequence_array[$order_status],
                        $data["cf"]["cf_order_number"]
                    );

                    $orderStatusChangeResult = $wpdb->query($sql);

                    // IMPORTANT: Make sure to keep the order->save() call.
                    $order->save();

                } catch (\Exception $e) {
                    create_log('Error on save order ======' . date('Y-m-d H:i:s') . $e->getMessage());
                }
            }
        }

    }
}
function update_formidable_form_entry_by_id($entry_id, $field_id, $new_value) : void    {
    if(!empty($entry_id) && !empty($field_id)){
        return;
    }
    global $wpdb;
    $meta_exists = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM {$wpdb->prefix}frm_item_metas WHERE item_id = %d AND field_id = %d",
        $entry_id,
        $field_id
    ));
    if ($meta_exists) {
        // If it exists, update it
        $wpdb->update(
            $wpdb->prefix . 'frm_item_metas',
            array('meta_value' => $new_value),
            array('item_id' => $entry_id, 'field_id' => $field_id),
            array('%s'),
            array('%d', '%d')
        );
    } 
    else {
        // If it doesn't exist (e.g., the field was left blank originally), insert it
        $wpdb->insert(
            $wpdb->prefix . 'frm_item_metas',
            array(
                'meta_value' => $new_value,
                'item_id' => $entry_id,
                'field_id' => $field_id
            ),
            array('%s', '%d', '%d')
        );
    }
}
function create_formidable_zoho_ticket($data, $entry_id): void
{

    $order_status_sequence_array = [
        'Open' => 'open',
        'Waiting for Approval' => 'waiting_for_approval'
    ];
    $url_model = 'https://ovation-api-management.azure-api.net/api/v1/tickets';
    $ch_model = curl_init();
    curl_setopt($ch_model, CURLOPT_URL, $url_model);
    curl_setopt($ch_model, CURLOPT_POST, 1);
    curl_setopt($ch_model, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch_model, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch_model, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
        'Authorization : Bearer 1000.40d525f8529fe9c78f9e65524ae76dab.1a9c69a69cd47983f2839b2ab77efddd'
    ));
    curl_setopt($ch_model, CURLOPT_RETURNTRANSFER, true);
    $response_model = curl_exec($ch_model);
    $result_model = json_decode($response_model, true);

    create_log('First try to create ticket response - ' . $response_model);

    if (isset($result_model['errorCode']) && $result_model['errorCode'] == 'INVALID_OAUTH') {
        $url = 'https://ovation-api-management.azure-api.net/oauth/v2/token?refresh_token=1000.abc75dcf58ea2ce3f1cc6fef020a36d1.9f4928b4e8eef9186363f41633415ace&client_id=1000.LDP60Z0CTHXIW6ZEZG2RZYYQEK63KU&client_secret=223d961de83dc9973f3c9fadc4b5291df4e22e213c&scope=Desk.tickets.ALL,Desk.contacts.READ,Desk.contacts.CREATE,Desk.contacts.WRITE,Desk.contacts.UPDATE,Desk.search.READ,Desk.tasks.ALL,Desk.basic.READ&grant_type=refresh_token';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051'
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $result_token_model = json_decode($response, true);

     create_log('Create auth token response - ' . $response);

        if (isset($result_token_model['access_token']) && $result_token_model['access_token'] != '') {
            $access_token = $result_token_model['access_token'];
            $url_model_token = 'https://ovation-api-management.azure-api.net/api/v1/tickets';
            $ch_model_token = curl_init();
            curl_setopt($ch_model_token, CURLOPT_URL, $url_model_token);
            curl_setopt($ch_model_token, CURLOPT_POST, 1);
            curl_setopt($ch_model_token, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch_model_token, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch_model_token, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
                'Authorization : Bearer ' . $access_token
            ));
            curl_setopt($ch_model_token, CURLOPT_RETURNTRANSFER, true);
            $response_model_token = curl_exec($ch_model_token);
            $result_model_data = json_decode($response_model_token, true);

            create_log('Ticket create response======' . date('Y-m-d H:i:s') . ' - ' . $response_model_token);

            if (isset($result_model_data['ticketNumber'])) {
                try {
                    // You can also set a hard-coded value.
                          $is_sent_to_zoho_field_id = 664; 
                        $zoho_ticket_number_field_id = 665; 
                        $zoho_ticket_id_field_id = 666; 
                        $entry = FrmEntry::getOne( $entry_id, true );
                        if ( isset( $entry->metas[$is_sent_to_zoho_field_id] ) ) {
                            FrmEntryMeta::update_entry_meta( $entry_id, $is_sent_to_zoho_field_id, null, '1' );
                        } else {
                            FrmEntryMeta::add_entry_meta( $entry_id, $is_sent_to_zoho_field_id, null, '1' );
                        }
                        if ( isset( $entry->metas[$zoho_ticket_number_field_id] ) ) {
                            FrmEntryMeta::update_entry_meta( $entry_id, $zoho_ticket_number_field_id, null, $result_model_data['ticketNumber'] );
                        } else {
                            FrmEntryMeta::add_entry_meta( $entry_id, $zoho_ticket_number_field_id, null, $result_model_data['ticketNumber'] );
                        }
                        if ( isset( $entry->metas[$zoho_ticket_id_field_id] ) ) {
                            FrmEntryMeta::update_entry_meta( $entry_id, $zoho_ticket_id_field_id, null, $result_model_data['id'] );
                        } else {
                            FrmEntryMeta::add_entry_meta( $entry_id, $zoho_ticket_id_field_id, null, $result_model_data['id'] );
                        }

                        //If Faild Update Formidable Form Entry By DB Query
                        update_formidable_form_entry_by_id($entry_id, $is_sent_to_zoho_field_id, '1');
                        update_formidable_form_entry_by_id($entry_id, $zoho_ticket_number_field_id, $result_model_data['ticketNumber']);        
                        update_formidable_form_entry_by_id($entry_id, $zoho_ticket_id_field_id, $result_model_data['id']);

                       

                        create_log('Updating Ticket Details To Formidable Form Entry Via Entry ID ======' . date('Y-m-d H:i:s') . ' - ' . $entry_id . ' - ' . $result_model_data['ticketNumber'] . ' - ' . $result_model_data['id']  . ' - ' . json_encode($entry) ); 
                    //$order->update_meta_data('_order_sent_to_zoho', 1);
                    //$order->update_meta_data('_zoho_ticket_number', $result_model_data['ticketNumber']);
                   // $order->update_meta_data('_zoho_ticket_id', $result_model_data['id']);

                    // Insert the zoho ticket id in fluent support meta for future reference
                    $zoho_ticket_id_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_id', $result_model_data['id']);

                    // Insert the zoho ticket number in fluent support meta for future reference
                    $zoho_number_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_numbe', $result_model_data['ticketNumber']);

                    // Update the ticket status in Fluent Support based on the Zoho order status
                    global $wpdb;
                    $table_name = $wpdb->prefix . 'fs_tickets';
                    $order_status = $result_model_data['status']; // Assuming Zoho returns the order status in this field


                    // $row = $wpdb->get_row(
                    //     $wpdb->prepare(
                    //         "SELECT * FROM  $table_name WHERE id = %d",
                    //         $data["cf"]["cf_order_number"]
                    //     )
                    // );
                  //  create_log('Getting Valid  Ticket Data From  Ticket Table ======' . date('Y-m-d H:i:s') . ' - ' . $row); 
                    $sql = $wpdb->prepare(
                        "UPDATE $table_name SET status = %s WHERE id = %d",
                        $order_status_sequence_array[$order_status],
                        $data["cf"]["cf_order_number"]
                    );
                    create_log('Updating Ticket Status To Ticket Table ======' . date('Y-m-d H:i:s') . ' - ' . $sql); 
                    $orderStatusChangeResult = $wpdb->query($sql);
                     create_log('Rows affeted after Updating Ticket Status To Ticket Table ======' . date('Y-m-d H:i:s') . ' - ' . $orderStatusChangeResult); 
                    // IMPORTANT: Make sure to keep the order->save() call.
                    //$order->save();

                } catch (\Exception $e) {
                    create_log('Error on save order ======' . date('Y-m-d H:i:s') . $e->getMessage());
                }
            }
        }

    }
}
function update_zoho_ticket($data, $ticket_id)
{
    $url_model = 'https://ovation-api-management.azure-api.net/api/v1/tickets/' . $ticket_id;
    $ch_model = curl_init();
    curl_setopt($ch_model, CURLOPT_URL, $url_model);
    curl_setopt($ch_model, CURLOPT_CUSTOMREQUEST, 'PATCH');
    curl_setopt($ch_model, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch_model, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch_model, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
        'Authorization : Bearer 1000.40d525f8529fe9c78f9e65524ae76dab.1a9c69a69cd47983f2839b2ab77efddd'
    ));
    curl_setopt($ch_model, CURLOPT_RETURNTRANSFER, true);
    $response_model = curl_exec($ch_model);
    $result_model = json_decode($response_model, true);

    // create_log('First try to create ticket response - ' . $response_model);

    if (isset($result_model['errorCode']) && $result_model['errorCode'] == 'INVALID_OAUTH') {
        $url = 'https://ovation-api-management.azure-api.net/oauth/v2/token?refresh_token=1000.abc75dcf58ea2ce3f1cc6fef020a36d1.9f4928b4e8eef9186363f41633415ace&client_id=1000.LDP60Z0CTHXIW6ZEZG2RZYYQEK63KU&client_secret=223d961de83dc9973f3c9fadc4b5291df4e22e213c&scope=Desk.tickets.ALL,Desk.contacts.READ,Desk.contacts.CREATE,Desk.contacts.WRITE,Desk.contacts.UPDATE,Desk.search.READ,Desk.tasks.ALL,Desk.basic.READ&grant_type=refresh_token';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051'
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $result_token_model = json_decode($response, true);

        // create_log('Create auth token response - ' . $response);

        if (isset($result_token_model['access_token']) && $result_token_model['access_token'] != '') {
            $access_token = $result_token_model['access_token'];
            $url_model_token = 'https://ovation-api-management.azure-api.net/api/v1/tickets/' . $ticket_id;
            $ch_model_token = curl_init();
            curl_setopt($ch_model_token, CURLOPT_URL, $url_model_token);
            curl_setopt($ch_model_token, CURLOPT_CUSTOMREQUEST, 'PATCH');
            curl_setopt($ch_model_token, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch_model_token, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch_model_token, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
                'Authorization : Bearer ' . $access_token
            ));
            curl_setopt($ch_model_token, CURLOPT_RETURNTRANSFER, true);
            $response_model_token = curl_exec($ch_model_token);
            $result_model_data = json_decode($response_model_token, true);

            // create_log('Ticket create response======' . date('Y-m-d H:i:s') . ' - ' . $response_model_token);

            return $result_model_data;

            // if (isset($result_model_data['ticketNumber'])) {
            //     try {
            //         // You can also set a hard-coded value.
            //         $order->update_meta_data('_order_sent_to_zoho', 1);
            //         $order->update_meta_data('_zoho_ticket_number', $result_model_data['ticketNumber']);
            //         $order->update_meta_data('_zoho_ticket_id', $result_model_data['id']);

            //         // Insert the zoho ticket id in fluent support meta for future reference
            //         $zoho_ticket_id_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_id', $result_model_data['id']);

            //         // Insert the zoho ticket number in fluent support meta for future reference
            //         $zoho_number_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_numbe', $result_model_data['ticketNumber']);

            //         // IMPORTANT: Make sure to keep the order->save() call.
            //         $order->save();

            //     } catch (\Exception $e) {
            //         create_log('Error on save order ======' . date('Y-m-d H:i:s') . $e->getMessage());
            //     }
            // }
        }

    }
}
function add_zoho_ticket_comment($data, $ticket_id)
{
    $url_model = 'https://ovation-api-management.azure-api.net/api/v1/tickets/' . $ticket_id .'/comments';
    $ch_model = curl_init();
    curl_setopt($ch_model, CURLOPT_URL, $url_model);
    curl_setopt($ch_model, CURLOPT_POST, 1);
    curl_setopt($ch_model, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch_model, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch_model, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
        'Authorization : Bearer 1000.40d525f8529fe9c78f9e65524ae76dab.1a9c69a69cd47983f2839b2ab77efddd'
    ));
    curl_setopt($ch_model, CURLOPT_RETURNTRANSFER, true);
    $response_model = curl_exec($ch_model);
    $result_model = json_decode($response_model, true);

    // create_log('First try to create ticket response - ' . $response_model);

    if (isset($result_model['errorCode']) && $result_model['errorCode'] == 'INVALID_OAUTH') {
        $url = 'https://ovation-api-management.azure-api.net/oauth/v2/token?refresh_token=1000.abc75dcf58ea2ce3f1cc6fef020a36d1.9f4928b4e8eef9186363f41633415ace&client_id=1000.LDP60Z0CTHXIW6ZEZG2RZYYQEK63KU&client_secret=223d961de83dc9973f3c9fadc4b5291df4e22e213c&scope=Desk.tickets.ALL,Desk.contacts.READ,Desk.contacts.CREATE,Desk.contacts.WRITE,Desk.contacts.UPDATE,Desk.search.READ,Desk.tasks.ALL,Desk.basic.READ&grant_type=refresh_token';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051'
        ));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $result_token_model = json_decode($response, true);

        // create_log('Create auth token response - ' . $response);

        if (isset($result_token_model['access_token']) && $result_token_model['access_token'] != '') {
            $access_token = $result_token_model['access_token'];
            $url_model_token = 'https://ovation-api-management.azure-api.net/api/v1/tickets/' . $ticket_id .'/comments';
            $ch_model_token = curl_init();
             curl_setopt($ch_model_token, CURLOPT_URL, $url_model_token);
            curl_setopt($ch_model_token, CURLOPT_POST, 1);
            curl_setopt($ch_model_token, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch_model_token, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch_model_token, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051',
                'Authorization : Bearer ' . $access_token
            ));
            curl_setopt($ch_model_token, CURLOPT_RETURNTRANSFER, true);
            $response_model_token = curl_exec($ch_model_token);
            $result_model_data = json_decode($response_model_token, true);

            // create_log('Ticket comment response======' . date('Y-m-d H:i:s') . ' - ' . $response_model_token);

            return $result_model_data;

            // if (isset($result_model_data['ticketNumber'])) {
            //     try {
            //         // You can also set a hard-coded value.
            //         $order->update_meta_data('_order_sent_to_zoho', 1);
            //         $order->update_meta_data('_zoho_ticket_number', $result_model_data['ticketNumber']);
            //         $order->update_meta_data('_zoho_ticket_id', $result_model_data['id']);

            //         // Insert the zoho ticket id in fluent support meta for future reference
            //         $zoho_ticket_id_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_id', $result_model_data['id']);

            //         // Insert the zoho ticket number in fluent support meta for future reference
            //         $zoho_number_insert_id = insert_fs_meta('ticket_meta', $data["cf"]["cf_order_number"], 'cf_zoho_ticket_numbe', $result_model_data['ticketNumber']);

            //         // IMPORTANT: Make sure to keep the order->save() call.
            //         $order->save();

            //     } catch (\Exception $e) {
            //         create_log('Error on save order ======' . date('Y-m-d H:i:s') . $e->getMessage());
            //     }
            // }
        }

    }
}
function create_ticket($data): void
{
    $serviceNowApiUrl = 'https://ovation-api-management.azure-api.net/now/stratix/insert';
    $header = ['Content-Type: application/json', 'Ocp-Apim-Subscription-Key: 3df49be61cdf4b8f9d9b8da32fc31051'];

    // unset($data['insert']);

    create_log('Service Now Log Start For Order Id - ' . $data["insert"]["u_order_number"]);
    create_log('Post Data - ' . json_encode($data));

    $response = callApi('POST', $serviceNowApiUrl, $header, $data);

    create_log('Service Now Api Response - ' . json_encode($response));

}
function create_log($message)
{
    $log_file = CUSTOM_LOG_FILE;

    if (!is_dir(dirname($log_file))) {
        mkdir(dirname($log_file), 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] : $message\n";

    if (file_put_contents($log_file, $log_message, FILE_APPEND | LOCK_EX) === false) {
        error_log("Custom log error: Could not write to $log_file");
    }
}
function parseHtmlData($data)
{
    // 1. Remove HTML tags and decode HTML entities.
    $text = strip_tags($data);
    $text = html_entity_decode($text);

    // 2. Replace newline characters with spaces (or whatever you prefer).
    $text = str_replace("\n", " ", $text);

    $text = str_replace("&nbsp;", "", $text);

    $text = str_replace("/", "", $text);

    // 3. Clean up extra whitespace.
    $text = preg_replace('/\s+/', ' ', trim($text));

    return $text; // Output the parsed string.
}

?>