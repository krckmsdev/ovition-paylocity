<?php 
function wc_add_order_item_meta_for_port_to_new_carrier_device($item_id, $values){
    if (!empty($values['mobileNo'])) {
        wc_add_order_item_meta($item_id, 'Mobile Number', $values['mobileNo']);
    }
    if (!empty($values['wirelessCarrier'])) {
        wc_add_order_item_meta($item_id, 'Wireless Carrier', $values['wirelessCarrier']);
    }
    if (!empty($values['fname'])) {
        wc_add_order_item_meta($item_id, 'First Name', $values['fname']);
    }
    if (!empty($values['lname'])) {
        wc_add_order_item_meta($item_id, 'Last Name', $values['lname']);
    }
    if (!empty($values['employeeID'])) {
        wc_add_order_item_meta($item_id, 'Employee ID', $values['employeeID']);
    }
    if (!empty($values['managerFname'])) {
        wc_add_order_item_meta($item_id, 'Manager First Name', $values['managerFname']);
    }
    if (!empty($values['managerLname'])) {
        wc_add_order_item_meta($item_id, 'Manager Last Name', $values['managerLname']);
    }
    if (!empty($values['costCenter'])) {
        wc_add_order_item_meta($item_id, 'Cost Center', $values['costCenter']);
    }
    if (!empty($values['eligible_to_upgrade'])) {
        wc_add_order_item_meta($item_id, 'Eligible For Upgrade', $values['eligible_to_upgrade']);
    }
    if (!empty($values['uemail'])) {
        wc_add_order_item_meta($item_id, 'User’s email address', $values['uemail']);
    }
}
?>