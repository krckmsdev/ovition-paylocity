<?php 
function wc_add_order_item_meta_for_only_accessories_device($item_id, $values){
	
	
     if (!empty($values['fname'])) {
        wc_add_order_item_meta($item_id, 'First Name', $values['fname']);
    }
    if (!empty($values['lname'])) {
        wc_add_order_item_meta($item_id, 'Last Name', $values['lname']);
    }
    if (!empty($values['current_cost_centre'])) {
        wc_add_order_item_meta($item_id, 'LOS Cost Centre', $values['current_cost_centre']);
    }
    if (!empty($values['costCenter'])) {
        wc_add_order_item_meta($item_id, 'Cost Center', $values['costCenter']);
    }
    if (!empty($values['uemail'])) {
        wc_add_order_item_meta($item_id, 'User’s email address', $values['uemail']);
    }
}
?>