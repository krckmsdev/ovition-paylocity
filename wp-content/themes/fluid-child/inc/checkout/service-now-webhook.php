<?php
/**
 * Plugin Name: Custom API Endpoint
 * Description: Creates a custom REST API endpoint to process and return array data.
 * Version: 1.0.0
 * Author: Your Name
 */

// Ensure WordPress is loaded correctly
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

function service_now_webhook($request) {
    // Get the array data from the request body
    $data = $request->get_json_params();

    // Validate the input data
    if (!is_array($data) || empty($data)) {
        return new WP_REST_Response(['error' => 'Invalid or empty data array.'], 400);
    }

    // Validate required keys in each item

    $required_keys = array('order_id', 'order_status', 'customer_note', 'shipping_carrier', 'shipping_tracking_number');

    foreach ($data as $order_data) {
        if (!is_array($order_data)) {
            return new WP_REST_Response(['error' => 'Each item in the data array must be an array.'], 400);
        }

        if (count(array_intersect(array_keys($order_data), $required_keys)) !== count($required_keys)) {
            return new WP_REST_Response(['error' => 'Missing required keys in the data.', 'required_keys' => $required_keys], 400);
        }

        $order_id = intval($order_data['order_id']); // Ensure order ID is an integer
        $order_status = sanitize_text_field($order_data['order_status']);
        $customer_note = sanitize_textarea_field($order_data['customer_note']);
        $shipping_carrier = sanitize_text_field($order_data['shipping_carrier']);
        $shipping_tracking_number = sanitize_text_field($order_data['shipping_tracking_number']);
        
        $order = wc_get_order($order_id);

        if (!$order) {
            return new WP_REST_Response(['error' => 'Order not found.', 'order_id' => $order_id], 400);
        }

        // Update order status
        $order->update_status($order_status, 'Order status updated via API.', true);

        // Update customer note
        // $order->add_customer_note($customer_note);

        // Add shipping carrier and tracking number as order meta
        update_post_meta($order_id, '_shipping_carrier', $shipping_carrier);
        update_post_meta($order_id, '_shipping_tracking_number', $shipping_tracking_number);

    }

    // Return the processed data as a JSON response
    return new WP_REST_Response(['order' => $order_id, 'success' => 'Order updated succesfully.'], 200);
}

function register_service_now_api_route() {
    register_rest_route(
        'karmick/v1', // Namespace and version
        '/order-update', // Route
        array(
            'methods' => 'POST',
            'callback' => 'service_now_webhook',
            'permission_callback' => '__return_true', // Adjust permissions as needed
            'args' => array(
                'data' => array(
                    'validate_callback' => function($param, $request, $key) {
                        return is_array($param);
                    },
                    'sanitize_callback' => function($param, $request, $key) {
                        return $param; // Data is processed in the callback
                    },
                    'required' => true,
                )
            )
        )
    );
}

add_action('rest_api_init', 'register_service_now_api_route');

// Example usage(testing via curl or postman):
// curl -X POST -H "Content-Type: application/json" -d '[["test1","test2"],["test3","test4"]]' http://yourwebsite.com/wp-json/custom/v1/process-data
// or
// curl -X POST -H "Content-Type: application/json" -d '["test1","test2","test3"]' http://yourwebsite.com/wp-json/custom/v1/process-data

?>