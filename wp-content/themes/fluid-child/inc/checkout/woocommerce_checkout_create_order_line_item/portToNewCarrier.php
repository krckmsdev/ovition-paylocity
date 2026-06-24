<?php
function wc_add_order_item_meta_for_port_to_new_carrier_device($item, $values, $order)
{

    if (isset($values['uid']) && !empty($values['uid'])) {
        $item->update_meta_data('Employee ID', $values['uid']);
    }

    if (isset($values['fname']) && !empty($values['fname'])) {
        $item->update_meta_data('First Name', $values['fname']);
    }

    if (isset($values['lname']) && !empty($values['lname'])) {
        $item->update_meta_data('Last Name', $values['lname']);
    }

    if (isset($values['losCostCenter']) && !empty($values['losCostCenter'])) {
        $item->update_meta_data('LOS Cost Centre', $values['losCostCenter']);
    }

    if (isset($values['uemail']) && !empty($values['uemail'])) {
        $item->update_meta_data('User’s email address', $values['uemail']);
    }

    if (isset($values['mobileNo']) && !empty($values['mobileNo'])) {
        $item->update_meta_data('Wireless Number', $values['mobileNo']);
    }

    if (isset($values['prevWirelessCarrier']) && !empty($values['prevWirelessCarrier'])) {
        $item->update_meta_data('Previous Wireless Carrier', $values['prevWirelessCarrier']);
    }

    if (isset($values['prevDeviceModel']) && !empty($values['prevDeviceModel'])) {
        $item->update_meta_data('Previous Device Model', $values['prevDeviceModel']);
    }

    if (isset($values['subsStatus']) && !empty($values['subsStatus'])) {
        $item->update_meta_data('Subscription Status', $values['subsStatus']);
    }

    if (isset($values['serviceType']) && !empty($values['serviceType'])) {
        $item->update_meta_data('Service Type', $values['serviceType']);
    }

    if (isset($values['managerFname']) && !empty($values['managerFname'])) {
        $item->update_meta_data('Manager First Name', $values['managerFname']);
    }

    if (isset($values['managerLname']) && !empty($values['managerLname'])) {
        $item->update_meta_data('Manager Last Name', $values['managerLname']);
    }

    if (isset($values['managerEmail']) && !empty($values['managerEmail'])) {
        $item->update_meta_data('Manager Email', $values['managerEmail']);
    }

    if (isset($values['eligible_to_upgrade']) && !empty($values['eligible_to_upgrade'])) {
        $item->update_meta_data('Eligible For Upgrade', $values['eligible_to_upgrade']);
    }

    if (isset($values['costCenter']) && !empty($values['costCenter'])) {
        $item->update_meta_data('Cost Center', $values['costCenter']);
    }

    if (isset($values['wirelessCarrier']) && !empty($values['wirelessCarrier'])) {
        $item->update_meta_data('Corporate Approved Wireless Carrier', $values['wirelessCarrier'][0]);
    }

    if (isset($values['mob_device']) && !empty($values['mob_device'])) {
        $item->update_meta_data('Mobile Device Selections', ' ');

        $item->update_meta_data($values['mob_device'][0] . ' (QTY - 1)', '$' . number_format($values['totalEquipmentPrice'], 2));

        $item->update_meta_data('Total Cost of Ownership (Annual) (QTY - 1)', '$' . number_format($values['tcoprice'], 2));
    }

    if (isset($values['accessoryItem']) && count($values['accessoryItem']) > 0) {
        $item->update_meta_data('Accessory Selections', ' ');

        foreach ($values['accessoryItem'] as $key => $value) {
            $qty_index = strtolower(str_replace(' ', '-', $key));
            $acc_qtys = $values['acc_qty'];
            $qty = $acc_qtys[$qty_index];

            $item->update_meta_data($key . ' (QTY - 1)', '$' . number_format($value, 2));
        }
    }
}
?>