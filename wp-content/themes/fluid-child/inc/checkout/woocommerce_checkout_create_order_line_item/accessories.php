<?php
function wc_add_order_item_meta_for_only_accessories_device($item, $values, $order)
{
    if (isset($values['fname']) && !empty($values['fname'])) {
        $item->update_meta_data('First Name', $values['fname']);
    }

    if (isset($values['lname']) && !empty($values['lname'])) {
        $item->update_meta_data('Last Name', $values['lname']);
    }

    if (isset($values['current_cost_centre']) && !empty($values['current_cost_centre'])) {
        $item->update_meta_data('LOS Cost Centre', $values['current_cost_centre']);
    }

    if (isset($values['mobileNo']) && !empty($values['mobileNo'])) {
        $item->update_meta_data('Wireless Mobile Number', $values['mobileNo']);
    }

    if (isset($values['costCenter']) && !empty($values['costCenter'])) {
        $item->update_meta_data('Cost Center', $values['costCenter']);
    }

    if (isset($values['uemail']) && !empty($values['uemail'])) {
        $item->update_meta_data('User’s email address', $values['uemail']);
    }

    if (isset($values['carrier']) && !empty($values['carrier'])) {
        $item->update_meta_data('Carrier', $values['carrier']);
    }

    if (isset($values['deviceModel']) && !empty($values['deviceModel'])) {
        $item->update_meta_data('Device Model', $values['deviceModel']);
    }

    if (isset($values['subsStatus']) && !empty($values['subsStatus'])) {
        $item->update_meta_data('Subscription Status', $values['subsStatus']);
    }

    if (isset($values['ServiceType']) && !empty($values['ServiceType'])) {
        $item->update_meta_data('Service Type', $values['ServiceType']);
    }
    

    if (isset($values['mob_device']) && count($values['mob_device']) > 0) {
        $item->update_meta_data('Accessory Selections', ' ');

        foreach ($values['mob_device'] as $key => $value) {
            $qty_index = strtolower(str_replace(' ', '-', $key));
            $acc_qtys = $values['acc_qty'];
            $qty = $acc_qtys[$qty_index];

            $item->update_meta_data($key . ' (QTY - ' . $qty . ')', '$' . number_format($value, 2));
        }
    }
}

?>