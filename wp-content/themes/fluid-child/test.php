<?php

/* Template Name: Test Page */

function get_order_item_meta($order_id){
    $order = wc_get_order($order_id);
    // get all order meta data
    $order_meta = $order->get_meta_data();
/*echo "<pre>";
    print_r($order_meta); // Print all meta data for the order
    echo "</pre>";

    echo '-----------------------';
    echo get_field('_area_codes', $order_id); // Area Code
    */

    //echo get_field('_managers_email_address', $order_id); // Area Code

    //echo '-----------------------';
    //echo get_field('_accessory_selections', $order_id); // Area Code

    $items = $order->get_items();
    $device_cost_accessories = [];
    foreach ($order->get_items() as $item_id => $item) {
        // echo "<pre>";
        // print_r($item_id); // Print all meta data for the item
        // echo "</pre>";

        // echo '<pre>';
        // print_r($item->get_meta_data()); // Print all meta data for the item
        // echo '</pre>';
        //     foreach ( $item->get_meta_data() as $meta ) {
                
        //         // Only show your custom meta
        //         if (strpos($meta->key, '(QTY - 1)') !== false) {
        //             $device_cost_accessories[] = $meta->key .':'.$meta->value;
        //         }
        //     }
        $carrier = wc_get_order_item_meta($item_id, 'Mobile Device', true);

    }

    $unique_accessory_selections = array_slice($device_cost_accessories, 2);
    $unique_accessory_selections = implode(', ', $unique_accessory_selections);
    echo "<pre>";
    print_r($carrier); // Print all meta data for the item
    echo "</pre>";

    echo '-----------------------';

    echo "<pre>";
    //print_r($unique_accessory_selections); // Print all meta data for the item
    echo "</pre>";
}

get_order_item_meta(10281); // Replace with your order ID