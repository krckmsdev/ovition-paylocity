<?php 
// Add custom select field to the add category form
add_action('product_cat_add_form_fields', 'add_user_role_select_field', 10, 1);
function add_user_role_select_field() {
    $roles = wp_roles()->roles;
    ?>
    <div class="form-field">
        <label for="user_role">User Role</label>
        <select name="user_role" id="user_role">
            <option value="">Select a role</option>
            <?php foreach ($roles as $key => $role) : ?>
                <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($role['name']); ?></option>
            <?php endforeach; ?>
        </select>
        <p class="description">Select a user role for this category.</p>
    </div>
    <?php
}

// Add custom select field to the edit category form
add_action('product_cat_edit_form_fields', 'edit_user_role_select_field', 10, 1);
function edit_user_role_select_field($term) {
    $roles = wp_roles()->roles;
    $selected_role = get_term_meta($term->term_id, 'user_role', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="user_role">User Role</label>
        </th>
        <td>
            <select name="user_role" id="user_role">
                <option value="">Select a role</option>
                <?php foreach ($roles as $key => $role) : ?>
                    <option value="<?php echo esc_attr($key); ?>" <?php selected($selected_role, $key); ?>>
                        <?php echo esc_html($role['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="description">Select a user role for this category.</p>
        </td>
    </tr>
    <?php
}
// Save user role field when a category is created
add_action('created_product_cat', 'save_user_role_select_field', 10, 2);
add_action('edited_product_cat', 'save_user_role_select_field', 10, 2);
function save_user_role_select_field($term_id) {
    if (isset($_POST['user_role']) && !empty($_POST['user_role'])) {
        update_term_meta($term_id, 'user_role', sanitize_text_field($_POST['user_role']));
    } else {
        delete_term_meta($term_id, 'user_role');
    }
}
?>