<?php

function register_my_custom_order_statuses() {
    register_post_status('wc-open', array(
        'label'                     => _x('Open', 'Order status', 'woocommerce'), // Use 'woocommerce' text domain
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Open <span class="count">(%s)</span>', 'Open <span class="count">(%s)</span>', 'woocommerce'), // Use 'woocommerce' text domain
    ));

    register_post_status('wc-pendingorder', array(
        'label'                     => _x('Pending', 'Order status', 'woocommerce'), // Use 'woocommerce' text domain
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Pending <span class="count">(%s)</span>', 'Pending <span class="count">(%s)</span>', 'woocommerce'), // Use 'woocommerce' text domain
    ));

    register_post_status('wc-waitingforcarrier', array(
        'label'                     => _x('Waiting for Carrier', 'Order status', 'woocommerce'), // Use 'woocommerce' text domain
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Waiting for Carrier <span class="count">(%s)</span>', 'Waiting for Carrier <span class="count">(%s)</span>', 'woocommerce'), // Use 'woocommerce' text domain
    ));

    register_post_status('wc-waitingforcustomer', array(
        'label'                     => _x('Waiting for Customer', 'Order status', 'woocommerce'), // Use 'woocommerce' text domain
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Waiting for Customer <span class="count">(%s)</span>', 'Waiting for Customer <span class="count">(%s)</span>', 'woocommerce'), // Use 'woocommerce' text domain
    ));

    register_post_status('wc-waitingforapproval', array(
        'label'                     => _x('Waiting for Approval', 'Order status', 'woocommerce'), // Use 'woocommerce' text domain
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Waiting for Approval <span class="count">(%s)</span>', 'Waiting for Approval <span class="count">(%s)</span>', 'woocommerce'), // Use 'woocommerce' text domain
    ));

    register_post_status('wc-closed', array(
        'label'                     => _x('Closed', 'Order status', 'woocommerce'), // Use 'woocommerce' text domain
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('Closed <span class="count">(%s)</span>', 'Closed <span class="count">(%s)</span>', 'woocommerce'), // Use 'woocommerce' text domain
    ));
    // Add more statuses as needed.
}

add_action('init', 'register_my_custom_order_statuses');

function add_my_custom_order_statuses($order_statuses) {
    $new_order_statuses = array();

    // Add custom statuses
    $new_order_statuses['wc-open'] = _x('Open', 'Order status', 'woocommerce');
    $new_order_statuses['wc-pendingorder'] = _x('Pending', 'Order status', 'woocommerce');
    $new_order_statuses['wc-waitingforcarrier'] = _x('Waiting for Carrier', 'Order status', 'woocommerce');
    $new_order_statuses['wc-waitingforcustomer'] = _x('Waiting for Customer', 'Order status', 'woocommerce');
    $new_order_statuses['wc-waitingforapproval'] = _x('Waiting for Approval', 'Order status', 'woocommerce');
    $new_order_statuses['wc-closed'] = _x('Closed', 'Order status', 'woocommerce');

    return array_merge($order_statuses, $new_order_statuses);
}
add_filter('wc_order_statuses', 'add_my_custom_order_statuses');

?>