<?php 
function register_custom_product_types($types) {
    $types['new_device'] = __('New Device', 'woocommerce');
    $types['upgrade_device'] = __('Upgrade Device', 'woocommerce');
    $types['port_device'] = __('Port Device', 'woocommerce');
    $types['accessory_device'] = __('Accessory Device', 'woocommerce');
    $types['transfer_device'] = __('Transfer Device', 'woocommerce');
    return $types;
}
add_filter('product_type_selector', 'register_custom_product_types');
/*
*
*/
// Define New Device Product Class
class WC_Product_New_Device extends WC_Product_Simple {
    public function __construct($product) {
        parent::__construct($product);
        $this->product_type = 'new_device';
    }
}

// Define Upgrade Device Product Class
class WC_Product_Upgrade_Device extends WC_Product_Simple {
    public function __construct($product) {
        parent::__construct($product);
        $this->product_type = 'upgrade_device';
    }
}

// Define Port Device Product Class
class WC_Product_Port_Device extends WC_Product_Simple {
    public function __construct($product) {
        parent::__construct($product);
        $this->product_type = 'port_device';
    }
}

// Define Accessory Device Product Class
class WC_Product_Accessory_Device extends WC_Product_Simple {
    public function __construct($product) {
        parent::__construct($product);
        $this->product_type = 'accessory_device';
    }
}

// Define Transfer Device Product Class
class WC_Product_Transfer_Device extends WC_Product_Simple {
    public function __construct($product) {
        parent::__construct($product);
        $this->product_type = 'transfer_device';
    }
}

// Load custom product types
function load_custom_product_classes($class_name, $product_type) {
	
    if ($product_type === 'new_device') return 'WC_Product_New_Device';
    if ($product_type === 'upgrade_device') return 'WC_Product_Upgrade_Device';
    if ($product_type === 'port_device') return 'WC_Product_Port_Device';
    if ($product_type === 'accessory_device') return 'WC_Product_Accessory_Device';
    if ($product_type === 'transfer_device') return 'WC_Product_Transfer_Device';
	
    return $class_name;
}
add_filter('woocommerce_product_class', 'load_custom_product_classes', 10, 2);
/*
*
*/
function custom_product_data_options($options) {
    global $product_object;
    if ($product_object && $product_object->get_type() === 'new_device') {
        unset($options['virtual']);
        unset($options['downloadable']);
    }
    return $options;
}
add_filter('woocommerce_product_data_tabs', 'custom_product_data_options');
/*
*
*/
// Save custom product type when a product is saved
function save_custom_product_type($product_id) {
    if (isset($_POST['product-type'])) {
        $product_type = sanitize_text_field($_POST['product-type']);
       
        // Ensure it is one of our custom types
        $custom_types = ['new_device', 'upgrade_device', 'port_device', 'accessory_device', 'transfer_device'];
        if (in_array($product_type, $custom_types)) {
            update_post_meta($product_id, '_product_type', $product_type);
			 wp_set_object_terms($product_id, $product_type, 'product_type', false);
        }
    }
}
add_action('woocommerce_process_product_meta', 'save_custom_product_type');
function preselect_custom_product_type($product_type) {
    global $post;

    if (!$post) return $product_type;

    // Get the saved product type from post meta
    $saved_type = get_post_meta($post->ID, '_product_type', true);

    // List of valid custom product types
    $custom_types = ['new_device', 'upgrade_device', 'port_device', 'accessory_device', 'transfer_device'];

    if (in_array($saved_type, $custom_types)) {
        return $saved_type;
    }

    return $product_type;
}
add_filter('woocommerce_product_type_query', 'preselect_custom_product_type');

// Ensure price fields appear for custom product types
function enable_price_fields_for_custom_types() {
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            var customTypes = [
                'new_device',
                'upgrade_device',
                'port_device',
                'accessory_device',
                'transfer_device'
            ];
            
            $(document).on('change', 'select#product-type', function () {
                var selectedType = $(this).val();
                if (customTypes.includes(selectedType)) {
                    $('#general_product_data').show(); // Show the price section
					 $('.pricing').show();
					 $('.general_options').show();
                }
            });

            // Ensure the price field is shown when editing a saved product
            if (customTypes.includes($('select#product-type').val())) {
                $('#general_product_data').show();
				 $('.pricing').show();
				$('.general_options').show();
            }
        });
    </script>
    <?php
	/*
	 * *
	 */
	global $post;
	 if (trim($post->post_type) !== 'product') return;
    
    $saved_type = get_post_meta($post->ID, '_product_type', true);
    if ($saved_type) {
        echo '<script>
            jQuery(document).ready(function($) {
                $("select#product-type").val("' . esc_js($saved_type) . '").change();
            });
        </script>';
    }
}
add_action('admin_footer', 'enable_price_fields_for_custom_types');
?>