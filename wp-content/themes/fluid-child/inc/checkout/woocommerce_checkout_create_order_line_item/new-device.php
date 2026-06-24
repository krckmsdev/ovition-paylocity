<?php
function wc_add_order_item_meta_for_new_device($item, $values, $order)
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

  if (isset($values['current_cost_centre']) && !empty($values['current_cost_centre'])) {
    $item->update_meta_data('GL Code', $values['current_cost_centre']);
  }

  if (isset($values['costCenter']) && !empty($values['costCenter'])) {
    $item->update_meta_data('GL Code', $values['costCenter']);
  }



  if (isset($values['uemail']) && !empty($values['uemail'])) {
    $item->update_meta_data('User’s email address', $values['uemail']);
  }


  if (isset($values['managerFname']) && !empty($values['managerFname'])) {
    $item->update_meta_data('Manager First Name', $values['managerFname']);
  }

  if (isset($values['managerLname']) && !empty($values['managerLname'])) {
    $item->update_meta_data('Manager Last Name', $values['managerLname']);
  }

  if (isset($values['managerEmail']) && !empty($values['managerEmail'])) {
    $item->update_meta_data('Manager’s email address', $values['managerEmail']);
  }

  if (isset($values['deviceModel']) && !empty($values['deviceModel'])) {
    // $item->update_meta_data('Mobile Device Selections', ' ');
    // $item->update_meta_data('Device Model', $values['deviceModel']. ' - $' . number_format($values['EquipmentPrice'], 2));
      $item->update_meta_data('Device Model', $values['deviceModel']);

   // $item->update_meta_data($values['deviceModel'] . ' (QTY - ' . $values['totalEquipmentQty'] . ')', '$' . number_format($values['EquipmentPrice'], 2));

    // $item->update_meta_data('Total Cost of Ownership (Annual) (QTY - ' . $values['totalEquipmentQty'] . ')', '$' . number_format($values['tcoItemprice'], 2));
  }

  // if(isset($values['request_type']) && !empty($values['request_type'])){   
  //    $item->update_meta_data('Request Type', $values['request_type']);
  // }

  if(isset($values['country']) && !empty($values['country'])){   
     $item->update_meta_data('Country', $values['country']);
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