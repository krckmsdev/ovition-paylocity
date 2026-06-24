<?php
// Add a custom field to the Product Edit page
add_action('woocommerce_product_options_general_product_data', 'add_customer_roles_field');
function add_customer_roles_field() {
    global $product;

    // Get all WordPress roles
    $roles = wp_roles()->roles;

    // Get saved roles for the product
    $selected_roles = get_post_meta($product->get_id(), '_allowed_customer_roles', true);

    // Render the custom field
    echo '<div class="options_group">';
    woocommerce_wp_select_multiple(array(
        'id'          => '_allowed_customer_roles',
        'label'       => __('Allowed Customer Roles', 'woocommerce'),
        'description' => __('Select the customer roles allowed for this product.', 'woocommerce'),
        'options'     => array_map(function ($key, $role) {
            return [$key => $role['name']];
        }, array_keys($roles), $roles),
        'value'       => $selected_roles, // Pre-select saved values
    ));
    echo '</div>';
}

// Save the custom field values
add_action('woocommerce_process_product_meta', 'save_customer_roles_field');
function save_customer_roles_field($post_id) {
    $roles = isset($_POST['_allowed_customer_roles']) ? (array) $_POST['_allowed_customer_roles'] : [];
    update_post_meta($post_id, '_allowed_customer_roles', $roles);
}

// Helper function for multiple select field
if (!function_exists('woocommerce_wp_select_multiple')) {
    function woocommerce_wp_select_multiple($field) {
        $field['value'] = isset($field['value']) ? (array) $field['value'] : [];
        echo '<p class="form-field ' . esc_attr($field['id']) . '_field">';
        echo '<label for="' . esc_attr($field['id']) . '">' . esc_html($field['label']) . '</label>';
        echo '<select multiple="multiple" id="' . esc_attr($field['id']) . '" name="' . esc_attr($field['id']) . '[]" class="select">';
        foreach ($field['options'] as $key => $label) {
            echo '<option value="' . esc_attr($key) . '"' . selected(in_array($key, $field['value']), true, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
        if (!empty($field['description'])) {
            echo '<span class="description">' . wp_kses_post($field['description']) . '</span>';
        }
        echo '</p>';
    }
}
?>