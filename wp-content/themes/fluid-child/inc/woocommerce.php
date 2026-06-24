<?php
// Hide WooCommerce price on product page
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_price', 10);

add_filter('woocommerce_cart_needs_payment', 'enable_payment_for_zero_price', 10, 2);

function enable_payment_for_zero_price($needs_payment, $cart)
{
    if ($cart->get_total('edit') <= 0) {
        return true; // Show payment options even for zero total
    }

    return $needs_payment;
}

add_filter('woocommerce_thankyou_order_received_text', 'custom_order_received_text', 10, 2);

function custom_order_received_text($text, $order)
{
    echo '<style>.woocommerce-order-overview__payment-method { display: none !important; }</style>';
    $new_message = "Thank you for your order! If your order requires manager approval, a copy of this order request will go to the approving manager for review and approval.  A Wireless Care Team representative will provide updates throughout the order process, and you can check the status of this order from your account dashboard page.";

    return $new_message;
}

// Remove payment method from WooCommerce thank you page order details
add_filter('woocommerce_get_order_item_totals', 'remove_payment_method_thankyou_order_details', 10, 3);

function remove_payment_method_thankyou_order_details($total_rows, $order, $tax_display)
{
    if (!current_user_can('credit_card_user') && !is_wc_endpoint_url('order-received') && !is_wc_endpoint_url('view-order')) {
        unset($total_rows['payment_method']);
    }

    if (is_wc_endpoint_url('order-received') && isset($total_rows['payment_method'])) {
        if (!current_user_can('credit_card_user')) {
            unset($total_rows['payment_method']);
        }
    }

    if (is_wc_endpoint_url('view-order') && isset($total_rows['payment_method'])) {
        if (!current_user_can('credit_card_user')) {
            unset($total_rows['payment_method']); // Remove payment method row
        }
    }

    return $total_rows;
}

// Remove the billing address section from WooCommerce My Account page
add_filter('woocommerce_my_account_get_addresses', 'remove_billing_address_my_account_content', 10, 2);

function remove_billing_address_my_account_content($addresses, $customer_id)
{
    if (!current_user_can('credit_card_user')) {
        echo '<style>.woocommerce-column--billing-address { display: none !important; }</style>';
        unset($addresses['billing']); // Remove billing address
        return $addresses;
    }
}

add_filter('woocommerce_order_details_after_customer_details', 'custom_remove_billing_address_section');

function custom_remove_billing_address_section()
{
    if (!current_user_can('credit_card_user')) {
        echo '<style>.woocommerce-column--billing-address { display: none !important; }</style>';
    }
}

add_filter('woocommerce_checkout_fields', 'conditional_remove_billing_address_fields');
function conditional_remove_billing_address_fields($fields)
{
    if (!current_user_can('credit_card_user')) {
        unset($fields['billing']);
    }
    $fields['shipping']['shipping_state']['label'] = 'State / Province';
    $fields['shipping']['shipping_city']['label'] = 'City';
    $fields['shipping']['shipping_postcode']['label'] = 'Zip Code / Postal Code';
    return $fields;
}

add_filter('woocommerce_email_order_meta_fields', function ($fields) {
    if (!current_user_can('credit_card_user')) {
        unset($fields['billing']);
    }
    return $fields;
}, 10);


add_filter( 'woocommerce_product_subcategories_args', 'custom_sort_subcategories_desc' );

function custom_sort_subcategories_desc( $args ) {
    $args['orderby'] = 'name';   // Sort by name
    $args['order']   = 'DESC';   // Descending order
    return $args;
}

add_action( 'woocommerce_after_subcategory_title', 'custom_subcategory_description', 99 );

function custom_subcategory_description( $category ) {
    if ( $category && ! empty( $category->description ) ) {
        echo '<div class="subcategory-description">';
        echo wpautop( $category->description ); // safely outputs description with <p> tags
        echo '</div>';
    }
}

//carrier dropdown
function woocommerce_category_filter_dropdown()
{
    if (is_shop() || is_product_category()) {

        $category = get_queried_object();
        $current_cat = esc_html($category->name);
        // $categories = get_terms( array(
        //     'taxonomy'   => 'product_cat',
        //     'hierarchical' => 2,
        //     'show_option_none' => '',
        //      'hide_empty' => 0,
        //     'parent'      => get_queried_object_id()
        // ));

        $carriers_has_no_sub_cat = "";
        $has_grand_parent = "";

        $term_id = get_queried_object_id();

        // Get the term object for the current term
        $term = get_term($term_id, 'product_cat'); // 'product_cat' is the taxonomy for WooCommerce product categories

        // Check if the term has a parent
        if ($term->parent != 0) {
            // If it has a parent, get the parent term
            $parent_term = get_term($term->parent, 'product_cat');

            // Check if the parent term has a parent (grandparent)
            if ($parent_term->parent != 0) {
                // If the parent has a parent, get the grandparent term
                $grandparent_term = get_term($parent_term->parent, 'product_cat');

                // Display the grandparent category ID
                // echo 'Grandparent category ID: ' . $grandparent_term->term_id;
                $has_grand_parent = 1;

            } else {
                //echo 'This category has no grandparent (parent is a top-level category).';
                $carriers_has_no_sub_cat = 1;
            }
        } else {
            //echo 'This category has no parent (it is a top-level category).';
        }

        // Get the current category ID
        $current_category_id = get_queried_object_id();

        // Get the first-level subcategories of the current category
        $first_level_subcategories = get_terms(array(
            'taxonomy' => 'product_cat',
            'parent' => $current_category_id,
            'hide_empty' => false, // Include even categories with no products
        ));

        // Check if the current category has first-level subcategories
        if (!empty($first_level_subcategories)) {
            $has_second_level_subcategories = false;

            // Loop through each first-level subcategory
            foreach ($first_level_subcategories as $subcategory) {
                // Check if this subcategory has its own subcategories (second level)
                $second_level_subcategories = get_terms(array(
                    'taxonomy' => 'product_cat',
                    'parent' => $subcategory->term_id,
                    'hide_empty' => false, // Include even categories with no products
                ));

                // If any first-level subcategory has second-level subcategories, set the flag
                if (!empty($second_level_subcategories)) {
                    $has_second_level_subcategories = true;
                    break; // No need to check further once we find one second-level subcategory
                }
            }

            // Check if the category has exactly 2 levels of subcategories
            if ($has_second_level_subcategories) {
                //echo 'This category has 2 levels of subcategories.';
                $grandparent_term = get_term($parent_term->parent, 'product_cat');

                $categories = get_terms(array(
                    'taxonomy' => 'product_cat',
                    'hierarchical' => 1,
                    'show_option_none' => '',
                    'hide_empty' => 0,
                    'parent' => get_queried_object_id()
                ));
            } else {
                //echo 'This category has only 1 level of subcategories.';
                if ($carriers_has_no_sub_cat == 1) {
                    $parent = get_queried_object_id();
                } else {
                    $parent = $grandparent_term->term_id;
                }

                if ($has_grand_parent == 1) {
                    $parent = $parent_term->term_id;
                } else {
                    $parent = get_queried_object_id();
                }
                $categories = get_terms(array(
                    'taxonomy' => 'product_cat',
                    'hierarchical' => 1,
                    'show_option_none' => '',
                    'hide_empty' => 0,
                    'parent' => $parent
                ));
            }
        } else {
            //echo 'This category has no subcategories.';

            $categories = get_terms(array(
                'taxonomy' => 'product_cat',
                'hierarchical' => 1,
                'show_option_none' => '',
                'hide_empty' => 0,
                'parent' => $parent_term->term_id
            ));
        }

        $exclude_slugs = array('compugen_port', 'microserve_port', 'compugen_port-employee_port', 'microserve_port-employee_port', 'compugen_port-manager_port', 'microserve_port-manager_port');

        // Get the current URL
        $current_url = home_url(add_query_arg(null, null));

        // Parse the URL to get the path
        $path = parse_url($current_url, PHP_URL_PATH);

        // Split the path by slashes
        $path_parts = array_filter(explode('/', $path));

        // Get the last part of the path, which should be the category
        $last_category_slug = end($path_parts);
        $term = get_term_by('slug', $last_category_slug, 'product_cat');

        //echo "+++++++++++++".$term->slug;

        if (!empty($categories)) {

            if (strpos(strtolower($current_cat), 'new') !== false) {

            echo '<form class="carrier" method="GET" action="/">
                    <select name="product_cat" onchange="this.form.submit()">';
            foreach ($categories as $category) {
                if ($category->name == "AT&T" || $category->name == "AT&amp;T" || $category->name == "Verizon") {
                    if (in_array($category->slug, $exclude_slugs) && $current_cat == "Port to a New Carrier") {
                        continue; // Skip this category
                    }
                    $selected = ($term->slug == $category->slug) ? 'selected' : '';
                    echo '<option value="' . esc_attr($category->slug) . '" ' . $selected . '>' . esc_html($category->name) . '</option>';
                }
            }
            echo '</select></form>';
            }
        }
    }
}
add_action('woocommerce_before_shop_loop', 'woocommerce_category_filter_dropdown');

add_action('custom_before_product_loop', 'woocommerce_category_filter_dropdown', 10);

//remover filter for transfer to personal
add_action('wp', function () {
    if (is_product_category()) {
        $current_category = get_queried_object();

        if ($current_category && strpos($current_category->slug, '_personal') !== false) {
            remove_action('custom_before_product_loop', 'woocommerce_category_filter_dropdown', 10);
        }
    }
});

//remove sorting
remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);

function remove_price_from_category_grid($price)
{
    if (is_product_category() || is_shop()) {
        return ''; // Remove the price
    }
    return $price; // Otherwise, keep the price
}
add_filter('woocommerce_get_price_html', 'remove_price_from_category_grid');

function add_prefix_to_product_title_on_category_page($title)
{
    if (is_product_category()) {
        $prefix = 'Featured: '; // Replace with your desired prefix
        $title = $prefix . $title;
        //$parts = explode(' - ', $title);


    }
    return $title;
}
add_filter('woocommerce_product_title', 'add_prefix_to_product_title_on_category_page');

add_action('wp_head', 'wc_custom_style_callback');
function wc_custom_style_callback()
{
    if (is_user_logged_in() && !current_user_can('credit_card_user')) {
        ?>
        <style>
            fieldset#payment-method {
                display: none;
            }
        </style>
        <?php
    }
}

// Add custom link to My Account "My Requests"
function add_my_requests_link_my_account($items)
{
    $new_items = [];

    foreach ($items as $key => $value) {
        $new_items[$key] = $value;

        if ($key === 'orders') {
            // Add custom link
            $new_items['my-requests'] = __('My Requests', 'woocommerce');
        }

    }
    // remove orders
    unset($new_items['orders']);

    return $new_items;
}
add_filter('woocommerce_account_menu_items', 'add_my_requests_link_my_account');

add_filter('woocommerce_get_endpoint_url', 'my_request_hook_endpoint', 10, 4);
function my_request_hook_endpoint($url, $endpoint, $value, $permalink)
{

    if ($endpoint === 'my-requests-custom') {

        // ok, here is the place for your custom URL, it could be external
        $url = "/view-support-requests";

    }
    return $url;

}

// Save cart item custom meta as order item meta data and display it everywhere on orders and email notifications.
//add_action( 'woocommerce_checkout_create_order_line_item', 'save_cart_item_custom_meta_as_order_item_meta', 10, 4 );
function save_cart_item_custom_meta_as_order_item_meta($item, $cart_item_key, $values, $order)
{

    $quantity = $item->get_quantity();
    if (isset($values['fname']) && !empty($values['fname'])) {
        $item->update_meta_data('First Name', $values['fname']);
    }

    if (isset($values['lname']) && !empty($values['lname'])) {
        $item->update_meta_data('Last Name', $values['lname']);
    }

    if (isset($values['costCenter']) && !empty($values['costCenter'])) {
        $item->update_meta_data('Cost Center', $values['costCenter']);
    }


}

//add_action('woocommerce_order_item_meta_start', 'add_custom_meta_after_product_name', 10, 4);
function add_custom_meta_after_product_name($item_id, $item, $order, $plain_text)
{
    // Only for the thank you page and order details
    if (is_wc_endpoint_url('order-received') || is_account_page()) {
        // Example custom meta values
        $fname = wc_get_order_item_meta($item_id, 'First Name');
        $lname = wc_get_order_item_meta($item_id, 'Last Name');

        if ($fname || $lname) {
            echo '<ul class="wc-item-meta">';
            if ($fname) {
                echo '<li><strong>First Name: </strong> ' . esc_html($fname) . '</li>';
            }
            if ($lname) {
                echo '<li><strong>Last Name: </strong> ' . esc_html($lname) . '</li>';
            }
            echo '</ul>';

        }
    }
}

  

// Added by Apu on 03-26-2025
add_action('woocommerce_checkout_update_order_meta', 'add_request_type_meta');
function add_request_type_meta($order_id)
{
    if (!$order_id)
        return;

    $order = wc_get_order($order_id);
    $order_items = $order->get_items();
    $item_titles = [];

    foreach ($order_items as $item) {
        $item_titles[] = $item->get_name(); // Get product title
    }


    if (!empty($item_titles)) {
        $request_type_value = implode(', ', $item_titles); // Convert array to comma-separated string
        update_post_meta($order_id, '_request_type', $request_type_value); // Save meta key
    }
}

// Step 1: Add "Request Type" column before "Actions"
add_filter('woocommerce_my_account_my_orders_columns', function ($columns) {

    $new_columns = [];

    foreach ($columns as $key => $title) {
        if ($key === 'order-actions') {
            $new_columns['request_type'] = __('Request Type', 'woocommerce'); // Insert before "Actions"
        }
        $new_columns[$key] = $title;
    }

    return $new_columns;
}, 20);

// Step 2: Populate the new column with custom data
add_action('woocommerce_my_account_my_orders_column_request_type', function ($order) {
    $request_type = get_post_meta($order->get_id(), '_request_type', true);
    echo !empty($request_type) ? esc_html($request_type) : __('N/A', 'woocommerce');
});

/*add_action('woocommerce_checkout_update_order_meta', 'add_order_item_meta_to_order_level');
function add_order_item_meta_to_order_level($order_id)
{
    $order = wc_get_order($order_id);
    $subtotal = $order->get_subtotal();
    $formatted_subtotal = wc_price($subtotal); // This will display the formatted price with currency symbol
    $carriers = [];
    $wireless_mobile_numbers = [];
    $current_cost_centres = [];
    $device_models = [];
    $subscription_statuses = [];
    $service_types = [];
    $cost_centres = [];
    $user_emails = [];
    $first_names = [];
    $last_names = [];
    $employee_ids = [];
    $manager_first_names = [];
    $manager_last_names = [];
    $manager_emails = [];
    $eligible_for_upgrades = [];
    $mobile_device_selections = [];
    $accessory_selections = [];
    $upgrade_device_models = [];
    $total_cost_of_ownerships = [];
    $request_types = [];
    $device_use_cases = [];
    $device_use_case_selections = [];
    $device_cost_accessories = [];
    $fha_burnaby_mhsu_s = []; // FHA - Burnaby - MHSU
    $existing_shared_mailboxes = []; // Existing Shared Mailbox
    $corporate_approved_wireless_carriers = []; //Corporate Approved Wireless Carrier
    $not_listed_follow_up_required_additional_informations = []; // Not Listed - Follow Up Required (Additional Information)
    $cost_of_ownerships = [];

    $area_codes = []; // Area Code
    $service_postal_codes = []; // Service Postal Code

    $personal_number_to_transfer_to_corporate_accounts = []; // Personal Number to Transfer to Corporate Account
    $carrier_name_of_personal_accounts = []; //Carrier Name of Personal Account
    $account_number_of_personal_accounts = []; // Account Number of Personal Account
    $account_holder_name_of_personal_accounts = []; // Account Holder Name of Personal Account
    $billing_address_of_personal_carrier_accounts = []; //Billing Address of Personal Carrier Account
    $additional_comments = []; //Additional Comment

    $new_accessory_selections = []; // Accessory Selections
    $select_the_carrier_you_are_porting_s = []; // Select the Carrier You are Porting
    //Color Options Available
    $color_options_available_s = [];
    // Memory Options Available
    $memory_options_available_s = [];
    // Accessory Options Available
    $accessory_options_available_s = [];
    // Carrier Rate Plan
    $carrier_rate_plan_s = [];
    // Account Name
    $account_name_s = [];
    // Account Number
    $account_number_s = [];

    $mobile_device = ''; // Mobile Device

    foreach ($order->get_items() as $item_id => $item) {
        // Get the custom meta data
        // create_log('Order Meta Data - '. json_encode($item->get_meta_data()));
        // Carrier or Previous Wireless Carrier
        $carrier = wc_get_order_item_meta($item_id, 'Carrier', true);
        if (!empty($carrier)) {
            $carriers[] = $carrier;
        }

        $previous_wireless_carrier = wc_get_order_item_meta($item_id, 'Previous Wireless Carrier', true);
        if (!empty($previous_wireless_carrier)) {
            $carriers[] = $previous_wireless_carrier;
        }

        $corporate_approved_wireless_carrier = wc_get_order_item_meta($item_id, 'Corporate Approved Wireless Carrier', true);
        if (!empty($corporate_approved_wireless_carrier)) {
            $corporate_approved_wireless_carriers[] = $corporate_approved_wireless_carrier;
        }

        $wireless_mobile_number = wc_get_order_item_meta($item_id, 'Wireless Mobile Number', true);
        if (!empty($wireless_mobile_number)) {
            $wireless_mobile_numbers[] = $wireless_mobile_number;
        }

        $wireless_number = wc_get_order_item_meta($item_id, 'Wireless Number', true);
        if (!empty($wireless_number)) {
            $wireless_mobile_numbers[] = $wireless_number;
        }

        $current_cost_centre = wc_get_order_item_meta($item_id, 'LOS Cost Centre', true);
        if (!empty($current_cost_centre)) {
            $current_cost_centres[] = $current_cost_centre;
        }

        // device model or previous device model
        $device_model = wc_get_order_item_meta($item_id, 'Device Model', true);
        if (!empty($device_model)) {
            $device_models[] = $device_model;
        }

        $previous_device_model = wc_get_order_item_meta($item_id, 'Previous Device Model', true);
        if (!empty($previous_device_model)) {
            $device_models[] = $previous_device_model;
        }

        $subscription_status = wc_get_order_item_meta($item_id, 'Subscription Status', true);
        if (!empty($subscription_status)) {
            $subscription_statuses[] = $subscription_status;
        }

        $service_type = wc_get_order_item_meta($item_id, 'Service Type', true);
        if (!empty($service_type)) {
            $service_types[] = $service_type;
        }

        $cost_center = (wc_get_order_item_meta($item_id, 'Cost Center', true))? wc_get_order_item_meta($item_id, 'Cost Center', true) : wc_get_order_item_meta($item_id, 'Cost Centre', true);
        if (!empty($cost_center)) {
            $cost_centres[] = $cost_center;
        }

        $user_email = wc_get_order_item_meta($item_id, 'User’s email address', true);
        if (!empty($user_email)) {
            $user_emails[] = $user_email;
        }

        $first_name = wc_get_order_item_meta($item_id, 'First Name', true);
        if (!empty($first_name)) {
            $first_names[] = $first_name;
        }

        $last_name = wc_get_order_item_meta($item_id, 'Last Name', true);
        if (!empty($last_name)) {
            $last_names[] = $last_name;
        }

        $employee_id = wc_get_order_item_meta($item_id, 'Employee ID', true);
        if (!empty($employee_id)) {
            $employee_ids[] = $employee_id;
        }

        $manager_first_name = wc_get_order_item_meta($item_id, 'Manager First Name', true);
        if (!empty($manager_first_name)) {
            $manager_first_names[] = $manager_first_name;
        }

        $manager_last_name = wc_get_order_item_meta($item_id, 'Manager Last Name', true);
        if (!empty($manager_last_name)) {
            $manager_last_names[] = $manager_last_name;
        }

        $manager_email = wc_get_order_item_meta($item_id, 'Manager’s email address', true);
        if (!empty($manager_email)) {
            $manager_emails[] = $manager_email;
        }

        $eligible_for_upgrade = wc_get_order_item_meta($item_id, 'Eligible For Upgrade', true);
        if (!empty($eligible_for_upgrade)) {
            $eligible_for_upgrades[] = $eligible_for_upgrade;
        }

        foreach ($item->get_meta_data() as $meta) {

            // Only show your custom meta
            if (strpos($meta->key, '(QTY - ') !== false) {
                $device_cost_accessories[] = $meta->key . ':' . $meta->value;
            }

            if (strpos($meta->key, 'Total Cost of Ownership (Annual) (QTY -') !== false) {
                $cost_of_ownerships[] = $meta->key . ':' . $meta->value;
            }

        }

        // $cost_of_ownership = wc_get_order_item_meta($item_id, 'Total Cost of Ownership (Annual) (QTY -', true); //Cost of Ownership
        // if (!empty($cost_of_ownership)) {
        //     $cost_of_ownerships[] = $cost_of_ownership;
        // }

        $area_code = wc_get_order_item_meta($item_id, 'Area Code', true);
        if (!empty($area_code)) {
            $area_codes[] = $area_code;
        }

        $service_postal_code = wc_get_order_item_meta($item_id, 'Service Postal Code', true);
        if (!empty($service_postal_code)) {
            $service_postal_codes[] = $service_postal_code;
        }

        $zip_code = wc_get_order_item_meta($item_id, 'Zip Code', true);
        if (!empty($zip_code)) {
            $service_postal_codes[] = $zip_code;
        }

        $accessory_selection = wc_get_order_item_meta($item_id, 'Accessory Selections', true);
        if (!empty($accessory_selection)) {
            $accessory_selections[] = $accessory_selection;
        }

        $request_type = wc_get_order_item_meta($item_id, 'Request Type', true);
        if (!empty($request_type)) {
            $request_types[] = $request_type;
        }

        // $device_use_case = wc_get_order_item_meta($item_id, 'Device Use Case', true);
        // if (!empty($device_use_case)) {
        //     $device_use_cases[] = $device_use_case;
        // }
        // $device_use_case_selection = wc_get_order_item_meta($item_id, 'Device Use Case Selections', true);
        // if (!empty($device_use_case_selection)) {
        //     $device_use_case_selections[] = $device_use_case_selection;
        // }
        // $fha_burnaby_mhsu = wc_get_order_item_meta($item_id, 'Please enter a Shared Device Name: FHA - Location or Program - Team Name (eg. FHA - Burnaby - MHSU)', true);
        // if (!empty($fha_burnaby_mhsu)) {
        //     $fha_burnaby_mhsu_s[] = $fha_burnaby_mhsu;
        // }
        // $existing_shared_mailbox = wc_get_order_item_meta($item_id, 'Enter N/A or and Existing Shared Mailbox here', true);
        // if (!empty($existing_shared_mailbox)) {
        //     $existing_shared_mailboxes[] = $existing_shared_mailbox;
        // }

        // $not_listed_follow_up_required_additional_information = wc_get_order_item_meta($item_id, 'Not Listed - Follow Up Required (Additional Information)', true);
        // if (!empty($not_listed_follow_up_required_additional_information)) {
        //     $not_listed_follow_up_required_additional_informations[] = $not_listed_follow_up_required_additional_information;
        // }

        $personal_number_to_transfer_to_corporate_account = wc_get_order_item_meta($item_id, 'Personal Number to Transfer to Corporate Account', true);
        if (!empty($personal_number_to_transfer_to_corporate_account)) {
            $personal_number_to_transfer_to_corporate_accounts[] = $personal_number_to_transfer_to_corporate_account;
        }

        $carrier_name_of_personal_account = wc_get_order_item_meta($item_id, 'Personal Carrier Name (Carrier you are transferring from)', true);
        if (!empty($carrier_name_of_personal_account)) {
            $carrier_name_of_personal_accounts[] = $carrier_name_of_personal_account;
        }

        $account_number_of_personal_account = wc_get_order_item_meta($item_id, 'Account Number of Personal Account', true);
        if (!empty($account_number_of_personal_account)) {
            $account_number_of_personal_accounts[] = $account_number_of_personal_account;
        }

        $account_holder_name_of_personal_account = wc_get_order_item_meta($item_id, 'Account Holder Name of Personal Account', true);
        if (!empty($account_holder_name_of_personal_account)) {
            $account_holder_name_of_personal_accounts[] = $account_holder_name_of_personal_account;
        }

        $billing_address_of_personal_carrier_account = wc_get_order_item_meta($item_id, 'Billing Address of Personal Carrier Account', true);
        if (!empty($billing_address_of_personal_carrier_account)) {
            $billing_address_of_personal_carrier_accounts[] = $billing_address_of_personal_carrier_account;
        }

        $additional_comment = wc_get_order_item_meta($item_id, 'Additional Comment', true);
        if (!empty($additional_comment)) {
            $additional_comments[] = $additional_comment;
        }

        $new_accessory_selection = wc_get_order_item_meta($item_id, 'Accessory Selection', true);
        if (!empty($new_accessory_selection)) {
            $new_accessory_selections[] = $new_accessory_selection;
        }

        $select_the_carrier_you_are_porting = wc_get_order_item_meta($item_id, 'Select the Carrier You are Porting', true);
        if (!empty($select_the_carrier_you_are_porting)) {
            $select_the_carrier_you_are_porting_s[] = $select_the_carrier_you_are_porting;
        }

        $color_options_available = wc_get_order_item_meta($item_id, 'Color Options Available', true);
        if (!empty($color_options_available)) {
            $color_options_available_s[] = $color_options_available;
        }

        $memory_options_available = wc_get_order_item_meta($item_id, 'Memory Options Available', true);
        if (!empty($memory_options_available)) {
            $memory_options_available_s[] = $memory_options_available;
        }

        $accessory_options_available = wc_get_order_item_meta($item_id, 'Accessorie Options Available', true);
        if (!empty($accessory_options_available)) {
            $accessory_options_available_s[] = $accessory_options_available;
        }

        $accessory_options_available = wc_get_order_item_meta($item_id, 'Accessory Options Available', true);
        if (!empty($accessory_options_available)) {
            $accessory_options_available_s[] = $accessory_options_available;
        }

        $carrier_rate_plan = wc_get_order_item_meta($item_id, 'Carrier Rate Plan', true);
        if (!empty($carrier_rate_plan)) {
            $carrier_rate_plan_s[] = $carrier_rate_plan;
        }

        $account_name = wc_get_order_item_meta($item_id, 'Account Name', true);
        if (!empty($account_name)) {
            $account_name_s[] = $account_name;
        }

        $account_number = wc_get_order_item_meta($item_id, 'Account Number', true);
        if (!empty($account_number)) {
            $account_number_s[] = $account_number;
        }

        $mobile_device_str = wc_get_order_item_meta($item_id, 'Mobile Device', true);
        // AT&T – Apple iPhone 14 128GB | 10138 | /wp-content/uploads/2025/03/iphone-14-midnight-fall22-a-e1743566334975.webp to AT&T – Apple iPhone 14 128GB

        $mobile_device_arr = explode('|', $mobile_device_str);
        if (isset($mobile_device_arr[0])) {
            $mobile_device = trim($mobile_device_arr[0]);
        } else {
            $mobile_device = $mobile_device_arr;
        }
    }

    // Remove duplicates and convert to comma-separated string
    $unique_carriers = implode(', ', array_unique($carriers));
    $unique_corporate_approved_wireless_carriers = implode(', ', array_unique($corporate_approved_wireless_carriers));
    $unique_wireless_mobile_numbers = implode(', ', array_unique($wireless_mobile_numbers));
    $unique_current_cost_centres = implode(', ', array_unique($current_cost_centres));
    $unique_device_models = implode(', ', array_unique($device_models));
    $unique_subscription_statuses = implode(', ', array_unique($subscription_statuses));
    $unique_service_types = implode(', ', array_unique($service_types));
    $unique_cost_centres = implode(', ', array_unique($cost_centres));
    $unique_user_emails = implode(', ', array_unique($user_emails));
    $unique_first_names = implode(', ', array_unique($first_names));
    $unique_last_names = implode(', ', array_unique($last_names));
    $unique_employee_ids = implode(', ', array_unique($employee_ids));
    $unique_manager_first_names = implode(', ', array_unique($manager_first_names));
    $unique_manager_last_names = implode(', ', array_unique($manager_last_names));
    $unique_manager_emails = implode(', ', array_unique($manager_emails));
    $unique_eligible_for_upgrades = implode(', ', array_unique($eligible_for_upgrades));
    
    // if($device_cost_accessories && count($device_cost_accessories) > 0 && count($cost_of_ownerships) > 0){
    //     $unique_mobile_device_selections = $device_cost_accessories[0];

    //     if(count($device_cost_accessories) > 1){
    //         $unique_total_cost_of_ownerships = $device_cost_accessories[1];
    //     }
    //     // rest of the accessories
    //     if(count($device_cost_accessories) > 2 ){
    //         // get rest of device_cost_accessories items, with comma separated
    //         $device_cost_accessories = array_slice($device_cost_accessories, 2);
    //         $unique_accessory_selections = implode(', ', $device_cost_accessories);

    //     }
    // }elseif(count($device_cost_accessories) > 0 && count($cost_of_ownerships) == 0){
    //     $unique_accessory_selections = implode(', ', $device_cost_accessories);
    // }

    $unique_area_codes = implode(', ', array_unique($area_codes));
    $unique_service_postal_codes = implode(', ', array_unique($service_postal_codes));


    if ($request_types && count($request_types) > 0) {
        $unique_request_types = implode(', ', array_unique($request_types));
    } else {
        $unique_request_types = implode(', ', array_unique($service_types));
    }

    // $unique_device_use_cases = implode(', ', array_unique($device_use_cases));
    // $unique_device_use_case_selections = implode(', ', array_unique($device_use_case_selections));
    // $unique_fha_burnaby_mhsu_s = implode(', ', array_unique($fha_burnaby_mhsu_s));
    // $unique_existing_shared_mailboxes = implode(', ', array_unique($existing_shared_mailboxes));
    // $unique_not_listed_follow_up_required_additional_informations = implode(', ', array_unique($not_listed_follow_up_required_additional_informations));

    $unique_personal_number_to_transfer_to_corporate_account = implode(', ', array_unique($personal_number_to_transfer_to_corporate_accounts));
    $unique_carrier_name_of_personal_account = implode(', ', array_unique($carrier_name_of_personal_accounts));
    $unique_account_number_of_personal_account = implode(', ', array_unique($account_number_of_personal_accounts));
    $unique_account_holder_name_of_personal_account = implode(', ', array_unique($account_holder_name_of_personal_accounts));
    $unique_billing_address_of_personal_carrier_account = implode(', ', array_unique($billing_address_of_personal_carrier_accounts));
    $unique_additional_comments = implode(', ', array_unique($additional_comments));

    $unique_new_accessory_selections = implode(', ', array_unique($new_accessory_selections));
    $unique_select_the_carrier_you_are_porting = implode(', ', array_unique($select_the_carrier_you_are_porting_s));
    $unique_color_options_available = implode(', ', array_unique($color_options_available_s));
    $unique_memory_options_available = implode(', ', array_unique($memory_options_available_s));
    $unique_accessory_options_available = implode(', ', array_unique($accessory_options_available_s));
    $unique_carrier_rate_plan = implode(', ', array_unique($carrier_rate_plan_s));
    $unique_account_name = implode(', ', array_unique($account_name_s));
    $unique_account_number = implode(', ', array_unique($account_number_s));

    // Save to order meta

    if (!empty($mobile_device)) {
        update_post_meta($order_id, '_mobile_device', $mobile_device);
    } else {
        update_post_meta($order_id, '_mobile_device', '');
    }

    if (!empty($unique_select_the_carrier_you_are_porting)) {
        update_post_meta($order_id, '_select_the_carrier_you_are_porting', $unique_select_the_carrier_you_are_porting);
    } else {
        update_post_meta($order_id, '_select_the_carrier_you_are_porting', '');
    }

    if (!empty($unique_color_options_available)) {
        update_post_meta($order_id, '_color_options_available', $unique_color_options_available);
    } else {
        update_post_meta($order_id, '_color_options_available', '');
    }

    if (!empty($unique_memory_options_available)) {
        update_post_meta($order_id, '_memory_options_available', $unique_memory_options_available);
    } else {
        update_post_meta($order_id, '_memory_options_available', '');
    }

    // update_post_meta($order_id, '_accessory_options_available', 'Test 1');
    // if (!empty($unique_accessory_options_available)) {
    //     update_post_meta($order_id, '_accessory_options_available', 'Test2');
    // }else{
    //     update_post_meta($order_id, '_accessory_options_available', 'Test3');
    // }

    if (!empty($unique_carrier_rate_plan)) {
        update_post_meta($order_id, '_carrier_rate_plan', $unique_carrier_rate_plan);
    } else {
        update_post_meta($order_id, '_carrier_rate_plan', '');
    }

    if (!empty($unique_account_name)) {
        update_post_meta($order_id, '_account_name', $unique_account_name);
    } else {
        update_post_meta($order_id, '_account_name', '');
    }

    if (!empty($unique_account_number)) {
        update_post_meta($order_id, '_account_number', $unique_account_number);
    } else {
        update_post_meta($order_id, '_account_number', '');
    }

    if (!empty($unique_carriers)) {
        update_post_meta($order_id, '_carriers', $unique_carriers);
    } else {
        // add blank string if no carriers
        update_post_meta($order_id, '_carriers', '');
    }

    if (!empty($unique_corporate_approved_wireless_carriers)) {
        update_post_meta($order_id, '_approved_carriers', $unique_corporate_approved_wireless_carriers);
    } else {
        update_post_meta($order_id, '_approved_carriers', '');
    }

    if (!empty($unique_wireless_mobile_numbers)) {
        update_post_meta($order_id, '_wireless_mobile_numbers', $unique_wireless_mobile_numbers);
    } else {
        update_post_meta($order_id, '_wireless_mobile_numbers', '');
    }

    if (!empty($unique_current_cost_centres)) {
        update_post_meta($order_id, '_current_cost_centres', $unique_current_cost_centres);
    } else {
        update_post_meta($order_id, '_current_cost_centres', '');
    }

    if (!empty($unique_device_models)) {
        update_post_meta($order_id, '_device_models', $unique_device_models);
    } else {
        update_post_meta($order_id, '_device_models', '');
    }

    if (!empty($unique_subscription_statuses)) {
        update_post_meta($order_id, '_subscription_statuses', $unique_subscription_statuses);
    } else {
        update_post_meta($order_id, '_subscription_statuses', '');
    }

    if (!empty($unique_service_types)) {
        update_post_meta($order_id, '_service_types', $unique_service_types);
    } else {
        update_post_meta($order_id, '_service_types', '');
    }

    if (!empty($unique_cost_centres)) {
        update_post_meta($order_id, '_cost_centres', $unique_cost_centres);
    } else {
        update_post_meta($order_id, '_cost_centres', '');
    }

    if (!empty($unique_user_emails)) {
        update_post_meta($order_id, '_user_emails', $unique_user_emails);
    } else {
        update_post_meta($order_id, '_user_emails', '');
    }

    if (!empty($unique_first_names)) {
        update_post_meta($order_id, '_first_names', $unique_first_names);
    } else {
        update_post_meta($order_id, '_first_names', '');
    }

    if (!empty($unique_last_names)) {
        update_post_meta($order_id, '_last_names', $unique_last_names);
    } else {
        update_post_meta($order_id, '_last_names', '');
    }

    if (!empty($unique_employee_ids)) {
        update_post_meta($order_id, '_employee_ids', $unique_employee_ids);
    } else {
        update_post_meta($order_id, '_employee_ids', '');
    }

    if (!empty($unique_manager_first_names)) {
        update_post_meta($order_id, '_manager_first_names', $unique_manager_first_names);
    } else {
        update_post_meta($order_id, '_manager_first_names', '');
    }

    if (!empty($unique_manager_last_names)) {
        update_post_meta($order_id, '_manager_last_names', $unique_manager_last_names);
    } else {
        update_post_meta($order_id, '_manager_last_names', '');
    }

    if (!empty($unique_manager_emails)) {
        update_post_meta($order_id, '_managers_email_address', $unique_manager_emails);
    } else {
        update_post_meta($order_id, '_managers_email_address', '');
    }

    if (!empty($unique_eligible_for_upgrades)) {
        update_post_meta($order_id, '_eligible_for_upgrades', $unique_eligible_for_upgrades);
    } else {
        update_post_meta($order_id, '_eligible_for_upgrades', '');
    }
    
    if (!empty($unique_mobile_device_selections)) {
        update_post_meta($order_id, '_mobile_device_selections', $unique_mobile_device_selections);
    } else {
        update_post_meta($order_id, '_mobile_device_selections', '');
    }

    if (!empty($unique_new_accessory_selections)) {
        update_post_meta($order_id, '_accessory_selections', $unique_new_accessory_selections);
    } elseif (!empty($unique_accessory_options_available)) {
        update_post_meta($order_id, '_accessory_selections', $unique_accessory_options_available);
    } else {
        update_post_meta($order_id, '_accessory_selections', '');
    }

    if (!empty($unique_upgrade_device_models)) {
        update_post_meta($order_id, '_upgrade_device_models', $unique_upgrade_device_models);
    } else {
        update_post_meta($order_id, '_upgrade_device_models', '');
    }

    if (!empty($unique_total_cost_of_ownerships)) {
        update_post_meta($order_id, '_total_cost_of_ownerships', $unique_total_cost_of_ownerships);
    } else {
        update_post_meta($order_id, '_total_cost_of_ownerships', '');
    }

    if (!empty($unique_area_codes)) {
        update_post_meta($order_id, '_area_codes', $unique_area_codes);
    } else {
        update_post_meta($order_id, '_area_codes', '');
    }

    if (!empty($unique_service_postal_codes)) {
        update_post_meta($order_id, '_zip_code', $unique_service_postal_codes);
    } else {
        update_post_meta($order_id, '_zip_code', '');
    }

    if (!empty($unique_request_types)) {
        update_post_meta($order_id, '_request_type', $unique_request_types);
    } else {
        update_post_meta($order_id, '_request_type', '');
    }

    if (!empty($unique_device_use_cases)) {
        update_post_meta($order_id, '_device_use_cases', $unique_device_use_cases);
    } else {
        update_post_meta($order_id, '_device_use_cases', '');
    }

    if (!empty($unique_device_use_case_selections)) {
        update_post_meta($order_id, '_device_use_case_selections', $unique_device_use_case_selections);
    } else {
        update_post_meta($order_id, '_device_use_case_selections', '');
    }

    if (!empty($unique_fha_burnaby_mhsu_s)) {
        update_post_meta($order_id, '_fha_burnaby_mhsu_s', $unique_fha_burnaby_mhsu_s);
    } else {
        update_post_meta($order_id, '_fha_burnaby_mhsu_s', '');
    }

    if (!empty($unique_existing_shared_mailboxes)) {
        update_post_meta($order_id, '_existing_shared_mailboxes', $unique_existing_shared_mailboxes);
    } else {
        update_post_meta($order_id, '_existing_shared_mailboxes', '');
    }

    if (!empty($unique_not_listed_follow_up_required_additional_informations)) {
        update_post_meta($order_id, '_not_listed_follow_up_required_additional_informations', $unique_not_listed_follow_up_required_additional_informations);
    } else {
        update_post_meta($order_id, '_not_listed_follow_up_required_additional_informations', '');
    }

    if (!empty($unique_personal_number_to_transfer_to_corporate_account)) {
        update_post_meta($order_id, '_personal_number_to_transfer_to_corporate_account', $unique_personal_number_to_transfer_to_corporate_account);
    } else {
        update_post_meta($order_id, '_personal_number_to_transfer_to_corporate_account', '');
    }

    if (!empty($unique_carrier_name_of_personal_account)) {
        update_post_meta($order_id, '_carrier_name_of_personal_account', $unique_carrier_name_of_personal_account);
    } else {
        update_post_meta($order_id, '_carrier_name_of_personal_account', '');
    }

    if (!empty($unique_account_number_of_personal_account)) {
        update_post_meta($order_id, '_account_number_of_personal_account', $unique_account_number_of_personal_account);
    } else {
        update_post_meta($order_id, '_account_number_of_personal_account', '');
    }

    if (!empty($unique_account_holder_name_of_personal_account)) {
        update_post_meta($order_id, '_account_holder_name_of_personal_account', $unique_account_holder_name_of_personal_account);
    } else {
        update_post_meta($order_id, '_account_holder_name_of_personal_account', '');
    }

    if (!empty($unique_billing_address_of_personal_carrier_account)) {
        update_post_meta($order_id, '_billing_address_of_personal_carrier_account', $unique_billing_address_of_personal_carrier_account);
    } else {
        update_post_meta($order_id, '_billing_address_of_personal_carrier_account', '');
    }

    if (!empty($unique_additional_comments)) {
        update_post_meta($order_id, '_additional_comments', $unique_additional_comments);
    } else {
        update_post_meta($order_id, '_additional_comments', '');
    }

    if (!empty($subtotal)) {
        update_post_meta($order_id, '_subtotal', $formatted_subtotal);
    } else {
        update_post_meta($order_id, '_subtotal', '');
    }
}
*/
add_action( 'woocommerce_before_main_content', 'custom_subcategory_product_display' );

function custom_subcategory_product_display() {
    echo '<div class="custom-banner">';
    echo '<h2>Welcome!</h2>';
    echo '<p>Use code: FIRST10</p>';
    echo '</div>';


    if ( is_product_category( 'cadmin_att_upgrade' ) ) {
        $term = get_queried_object();

        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'parent'     => $term->term_id,
            'hide_empty' => false,
        ) );

        if ( $subcategories ) {
            foreach ( $subcategories as $subcategory ) {
                echo '<h4>' . esc_html( $subcategory->name ) . '</h4>';

                $products = new WP_Query( array(
                    'post_type'      => 'product',
                    'posts_per_page' => -1,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'term_id',
                            'terms'    => $subcategory->term_id,
                        ),
                    ),
                ) );

                if ( $products->have_posts() ) {
                    echo '<ul>';
                    while ( $products->have_posts() ) {
                        $products->the_post();
                        echo '<li><a href="' . get_the_permalink() . '">' . get_the_title() . '</a></li>';
                    }
                    echo '</ul>';
                }

                wp_reset_postdata();
            }
        }

        // Prevent default WooCommerce loop
        remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
        remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
    }
}



add_action('woocommerce_checkout_update_order_meta', 'add_order_item_meta_to_order_level');
function add_order_item_meta_to_order_level($order_id){
    $order = wc_get_order($order_id);
    $subtotal = $order->get_subtotal();
    $formatted_subtotal = wc_price($subtotal); // This will display the formatted price with currency symbol
    $included_features = '';

    // Initialize indexes
    $accessoryStart = null;
    $accessoryEnd = null;

    foreach ($order->get_items() as $item_id => $item) {
        //  create_log('Order Meta Data - ' . json_encode($item->get_meta_data()));
        // Get the custom meta data
        $itemMetaData = $item->get_meta_data();

        $product_id = $item->get_product_id();
        $product = wc_get_product($product_id);
        $sku = $product->get_sku();

        foreach ($itemMetaData as $index => $meta) {
            if (strpos($meta->key, '_WCPA_order_meta_data') !== false || strpos($meta->key, '_wcpa_order_meta_key_label_map') !== false || strpos($meta->key, 'wcpa_empty_label') !== false || strpos($meta->key, 'Agreements') !== false) {
                continue; // Skip this meta
            }

            $meta_label = $meta->key;
            $meta_label = preg_replace('/[^A-Za-z0-9\s]/', '', $meta_label);
            $meta_key = preg_replace("/['`‘’]/u", "", $meta_label);
            $meta_key = str_replace(' ', '_', strtolower(trim($meta_key)));

            $meta_key = 'cf_'.$meta_key;

            // create_log('Meta Key - ' . $meta_key);

            // Add ACF field if it doesn't exist
            add_acf_field_if_not_exist($meta_key, $meta_label);
            
            // Add Fluent Support custom field if it doesn't exist
            fs_add_ticket_custom_field($meta_key, $meta_label);

            $meta_value = $meta->value;
            $meta_value = generate_meta_value($meta_value);

           // create_log('Meta Key ' . $meta_key . ' Meta Value - ' . $meta_value);

            update_post_meta($order_id, $meta_key, $meta_value);
        }
       // die;
    }
}
function generate_meta_value($meta_value){
    if (strpos($meta_value, "\n") !== false && strpos($meta_value, '|') !== false) {
        $parts = preg_split("/\r\n|\n|\r/", $meta_value);
        
        $cleaned = [];
        foreach ($parts as $part) {
            $value = explode('|', $part)[1];
            $price = explode('|', $part)[2];
            $cleaned[] = $value . ' ' . $price;
        }
        $meta_value = implode(', ', $cleaned);
    }
    if (strpos($meta_value, "\n") !== true && strpos($meta_value, '|') !== false) {
        $meta_value = explode('|', $meta_value)[1];
    }
    return $meta_value;
}
function add_acf_field_if_not_exist($meta_key, $meta_value){
    global $wpdb;

    $field_group_id = 10519; // your existing ACF group ID
    $field_key = "field_ord_$meta_key";
    $field_name = $meta_key;
    $field_label = $meta_value;

    // 1. Check if field already exists
    $exists = $wpdb->get_var( $wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='key' AND meta_value=%s LIMIT 1",
        $field_key
    ) );
   // create_log('acf field before return Meta Key ' . $meta_key . ' Meta Value - ' . $meta_value);
    if ( $exists ) {
        // Field already exists, do nothing
        return;
    }
 create_log('acf field Meta Key ' . $meta_key . ' Meta Value - ' . $meta_value);
    // 2. Insert into wp_posts
    $wpdb->insert(
        $wpdb->posts,
        array(
            'post_author'   => get_current_user_id(),
            'post_date'     => current_time('mysql'),
            'post_date_gmt' => current_time('mysql', 1),
            'post_content'  => '',
            'post_title'    => $field_label,
            'post_name'     => $field_key,
            'post_excerpt'  => $field_name,
            'post_status'   => 'publish',
            'post_type'     => 'acf-field',
            'post_parent'   => $field_group_id
        )
    );

    $field_id = $wpdb->insert_id;

    // 3. Insert field meta
    $field_meta = array(
        'key'               => $field_key,
        'name'              => $field_name,
        'type'              => 'text',
        'instructions'      => 'Enter your text here',
        'required'          => 0,
        'conditional_logic' => 0,
        'wrapper'           => maybe_serialize(array('width'=>'', 'class'=>'', 'id'=>'')),
        'default_value'     => '',
        'placeholder'       => '',
        'maxlength'         => '',
        'order'             => 0,
        'parent'            => $field_group_id
    );

    foreach ( $field_meta as $meta_key => $meta_value ) {
        $wpdb->insert(
            $wpdb->postmeta,
            array(
                'post_id'    => $field_id,
                'meta_key'   => $meta_key,
                'meta_value' => maybe_serialize($meta_value)
            )
        );
    }
}
function fs_add_ticket_custom_field($field_key, $field_value) {
    global $wpdb;
    $ticket_id = 4;

    // Get existing custom fields
    $meta = $wpdb->get_var($wpdb->prepare(
        "SELECT value FROM `{$wpdb->prefix}fs_meta` 
         WHERE `object_type` LIKE 'option' 
           AND `id` LIKE %d 
           AND `key` LIKE '_ticket_custom_fields'",
        $ticket_id
    ));

    $fields = maybe_unserialize($meta);

    if (!is_array($fields)) {
        $fields = [];
    }
 //create_log('fluent support fields - ' . json_encode($fields));
   // Only add if the field does not already exist
    $slugs = array_column($fields, 'slug'); 
    $exists = array_search($field_key, $slugs);

    if ($exists === false) {
        $new_field = [
            "field_key"   => "text",
            "type"        => "text",
            "label"       => $field_value,
            "admin_label" => $field_value,
            "slug"        => $field_key
        ];
        $fields[] = $new_field;

        $wpdb->update(
            "{$wpdb->prefix}fs_meta",
            [
                'value' => maybe_serialize($fields),
                'updated_at' => current_time('mysql')
            ],
            [
                'object_type' => 'option',
                'id'   => $ticket_id,
                'key'    => '_ticket_custom_fields'
            ]
        );
    }
}

add_filter( 'woocommerce_account_menu_items', 'unset_my_account_menu_items', 999);

function unset_my_account_menu_items($items) {

    $current_user = wp_get_current_user();

     if ( in_array( 'employee', (array) $current_user->roles, true ) || 
          in_array( 'client_admin', (array) $current_user->roles, true ) ) {


        unset( $items['edit-account'] );
        unset( $items['edit-address'] );

    }

    return $items;

}


add_filter( 'woocommerce_checkout_fields', 'unset_shipping_country_checkout_field' );

function unset_shipping_country_checkout_field($fields) {

    $fields['shipping']['shipping_country']['type']     = 'hidden';
    $fields['shipping']['shipping_country']['default']  = 'US';
    $fields['shipping']['shipping_country']['required'] = false;

    return $fields;
}

add_action( 'woocommerce_checkout_process', 'set_shipping_country' );

function set_shipping_country() {

    $_POST['shipping_country'] = 'US';

}




?>