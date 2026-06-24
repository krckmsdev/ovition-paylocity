<?php

$current_user = wp_get_current_user();
$user_name = $current_user->display_name;
$current_user_first_name = $current_user->first_name;
$current_user_last_name = $current_user->last_name;

if ($field->form_id == 19) {  //Replace SIM 

   if ($field->id == 267 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 152 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 466) {
      $field_options['value'] = $result['FirstName'];
      //$field_options['value'] = $result['data']['FirstName'];
   }

   //Lname
   if ($field->id == 467) {
      $field_options['value'] = $result['LastName'];
   }

   // Manager Details
   if ($field->id == 533) {
      $field_options['value'] = $result['ManagerFirstName'];
   }

   if ($field->id == 534) {
      $field_options['value'] = $result['ManagerLastName'];
   }

   if ($field->id == 535) {
      $field_options['value'] = $result['ManagerEmailId'];
   }

   //Wireless Mobile No
   if ($field->id == 470) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //cost centre
   if ($field->id == 468) {
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 469) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }
}

if ($field->form_id == 11) {  //Enroll Personal Device

   if ($field->id == 267 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 152 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 150) {
      $field_options['value'] = $result['FirstName'];
      //$field_options['value'] = $result['data']['FirstName'];
   }

   //Lname
   if ($field->id == 151) {
      $field_options['value'] = $result['LastName'];
   }

   //Current Cost Centre
   if ($field->id == 301) {
      $field_options['value'] = $result['CostCentre'];
   }

   //Cost Center List

   if ($field->id == 302) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //   if($field->id == 302){

   //      //$field_options['options'] = array('option1','option2');
   //      $field_options['options'] = !empty($result['BillableCostCentre'])?array_unique(explode(',',$result['BillableCostCentre'])):[];

   //      //$field_options['options'] = $result['CostCentre'];
   //   }
}


if ($field->form_id == 10) {  //Change Cost Centre

   if ($field->id == 264 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 139 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 137) {
      $field_options['value'] = $result['FirstName'];
      //$field_options['value'] = $result['data']['FirstName'];
   }

   //Lname
   if ($field->id == 138) {
      $field_options['value'] = $result['LastName'];
   }

   //Current Cost Centre
   if ($field->id == 291) {
      //$field_options['value'] = $result['CostCentre'];
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
   }

   //Cost Center List
   if ($field->id == 298) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //Remove cost center search for Form Change Cost Centre for Current Cost Centre
   // if($field->id == 291){
   //  $field_options['type'] = "select";
   //  $field_options['options'] = []; // Initialize options array

   // Add the search placeholder option
   //   $field_options['options'][] = [
   //    'value' => '',
   //    'label' => '',
   // ];
   //   }

   //Carrier
   if ($field->id == 141) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Wireless Mobile No
   if ($field->id == 142) {
      $field_options['type'] = 'select';
      // $field_options['options'] = array('option1','option2');
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Device Model
   if ($field->id == 265) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 266) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 290) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

if ($field->form_id == 15) {  //Return Device

   if ($field->id == 275 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 204 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 202) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 203) {
      $field_options['value'] = $result['LastName'];
   }
}

if ($field->form_id == 5) {  //Activate Existing Corporate Device

   if ($field->id == 249 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 68 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 66) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 67) {
      $field_options['value'] = $result['LastName'];
   }

   //Current Cost Centre
   if ($field->id == 294) {
      $field_options['value'] = $result['CostCentre'];
   }

   //Cost Center List
   // if($field->id == 295){

   //   //$field_options['options'] = array('option1','option2');
   //   $field_options['options'] = !empty($result['BillableCostCentre'])?array_unique(explode(',',$result['BillableCostCentre'])):[];
   // }

   if ($field->id == 295) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }
}

if ($field->form_id == 18) {  //Change Switch Device (Spare Device)

   if ($field->id == 425 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 424 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 428) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 429) {
      $field_options['value'] = $result['LastName'];
   }

   // Manager Details
   if ($field->id == 513) {
      $field_options['value'] = $result['ManagerFirstName'];
   }

   if ($field->id == 514) {
      $field_options['value'] = $result['ManagerLastName'];
   }

   if ($field->id == 515) {
      $field_options['value'] = $result['ManagerEmailId'];
   }

   //Wireless Mobile No
   if ($field->id == 452) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Wireless Mobile No second user
   if ($field->id == 490) {
      $field_options['type'] = 'select';
      $field_options['default_value'] = "";
   }

   //Carrier
   if ($field->id == 451) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Current Cost Centre
   if ($field->id == 430) {
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
   }

   if ($field->id == 410) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   if ($field->id == 308) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //Device Model
   if ($field->id == 272) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 273) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 440) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}


if ($field->form_id == 13) {  //Transfer Corporate Device to Personal Account Request

  /* if ($field->id == 271 && current_user_can('employee')) {
      $field_options['description'] = "";
   } 

   if ($field->id == 178 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   } */

   //Fname
   if ($field->id == 176) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 177) {
      $field_options['value'] = $result['LastName'];
   }

   //Wireless Mobile No
   if ($field->id == 181) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 180) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Current Cost Centre
   if ($field->id == 597) {
     // $field_options['value'] = $result['CostCentre'];
      $field_options['value'] =  $LOSCostCentre[$service_type_fst_index];
   }

   if ($field->id == 598) {
      $field_options['value'] = $result['WorkCountry'];
   }

   if ($field->id == 599) {
      $field_options['value'] = $result['ManagerFirstName'].' '.$result['ManagerLastName'];
   }   

   if ($field->id == 600) {
      $field_options['value'] = $result['ManagerEmailId'];
   } 

   if ($field->id == 410) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   if ($field->id == 308) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //Device Model
   if ($field->id == 272) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 273) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 311) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

if ($field->form_id == 17) {  //Transfer Corporate Device to Personal Account Request
   
   //Fname
   if ($field->id == 335) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 336) {
      $field_options['value'] = $result['LastName'];
   }

   if ($field->id == 630) {
      $field_options['value'] = $result['WorkCountry'];
   }

   if ($field->id == 631) {
      $field_options['value'] = $result['ManagerFirstName'].' '.$result['ManagerLastName'];
   }

   if ($field->id == 632) {
      $field_options['value'] = $result['ManagerEmailId'];
   }

   //Wireless Mobile No
  /* if ($field->id == 338) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   } */

   //Carrier
  /* if ($field->id == 337) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   } */

   //Current Cost Centre
   if ($field->id == 629) {
      $field_options['value'] = $result['CostCentre'];
   }

   if ($field->id == 342) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   if ($field->id == 347) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

if ($field->form_id == 7) {  //Temporary Suspension Request

   if ($field->id == 254 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 100 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 98) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 99) {
      $field_options['value'] = $result['LastName'];
   }

   // Manager Details
   if ($field->id == 529) {
      $field_options['value'] = $result['ManagerFirstName'];
   }

   if ($field->id == 530) {
      $field_options['value'] = $result['ManagerLastName'];
   }

   if ($field->id == 531) {
      $field_options['value'] = $result['ManagerEmailId'];
   }

   //Wireless Mobile No
   if ($field->id == 103) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 102) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Current Cost Centre
   if ($field->id == 305) {
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
   }

   if ($field->id == 306) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //Device Model
   if ($field->id == 256) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 252) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 312) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

if ($field->form_id == 22) {
   //fname
   if ($field->id == 619) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 620) {
      $field_options['value'] = $result['LastName'];
   }
   //country
   if ($field->id == 623) {
      $field_options['value'] = $result['WorkCountry'];
   }
   if ($field->id == 621) {
      $field_options['value'] = $current_user_first_name;
   }


}   

if ($field->form_id == 6) {  //Unsuspend a Line of Service

  /* if ($field->id == 253 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 87 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   } */

   //Fname
   if ($field->id == 85) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 86) {
      $field_options['value'] = $result['LastName'];
   }

   // Manager Details
   if ($field->id == 525) {
      $field_options['value'] = $result['ManagerFirstName'].' '.$result['ManagerLastName'];
   }

   
   if ($field->id == 527) {
      $field_options['value'] = $result['ManagerEmailId'];
   }
   if ($field->id == 607) {
      $field_options['value'] = $result['WorkCountry'];
   }
   

   //Wireless Mobile No
   if ($field->id == 396) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 89) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 648) {
      //$field_options['type'] = 'text';
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Current Cost Centre
   if ($field->id == 309) {
    //  $field_options['value'] = $result['CostCentre'];
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
   }

   if ($field->id == 310) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //Device Model
   if ($field->id == 255) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 250) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 313) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

if ($field->form_id == 12) {  //Change My Mobile Number

   if ($field->id == 268 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 165 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 163) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 164) {
      $field_options['value'] = $result['LastName'];
   }

   // Manager Details
   if ($field->id == 521) {
      $field_options['value'] = $result['ManagerFirstName'];
   }

   if ($field->id == 522) {
      $field_options['value'] = $result['ManagerLastName'];
   }

   if ($field->id == 523) {
      $field_options['value'] = $result['ManagerEmailId'];
   }

   //Wireless Mobile No
   if ($field->id == 168) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 167) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Current Cost Centre
   if ($field->id == 299) {
      // $field_options['value'] = $result['CostCentre'];
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
   }

   if ($field->id == 300) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //Device Model
   if ($field->id == 269) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 270) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 314) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

if ($field->form_id == 9) {  //Reassign Device to Another User Request

   /*if ($field->id == 262 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 126 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   } */

   //Fname
   if ($field->id == 124) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 125) {
      $field_options['value'] = $result['LastName'];
   }

    if ($field->id == 604) {
      $field_options['value'] = $result['WorkCountry'];
   }

   //Current Cost Centre
   if ($field->id == 303) {
      //$field_options['value'] = $result['CostCentre'];
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];;
   }

   // Manager Details
   if ($field->id == 500) {
      $field_options['value'] = $result['ManagerFirstName'].' '.$result['ManagerLastName'];
   }

 /*  if ($field->id == 501) {
      $field_options['value'] = $result['ManagerLastName'];
   } */

   if ($field->id == 502) {
      $field_options['value'] = $result['ManagerEmailId'];
   }

   //Wireless Mobile No
   if ($field->id == 129) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 128) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   

   if ($field->id == 304) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   //Device Model
   if ($field->id == 260) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 261) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 378) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

if ($field->form_id == 16) {  //Cancel a Wireless Contract Request

   if ($field->id == 257 && current_user_can('employee')) {
      $field_options['description'] = "";
   }

   if ($field->id == 217 && current_user_can('employee')) {
      $field_options['description'] = "";
      $field_options['read_only'] = 1;
   }

   //Fname
   if ($field->id == 215) {
      $field_options['value'] = $result['FirstName'];
   }

   //Lname
   if ($field->id == 216) {
      $field_options['value'] = $result['LastName'];
   }

   // Manager Details
   if ($field->id == 509) {
      $field_options['value'] = $result['ManagerFirstName'];
   }

   if ($field->id == 510) {
      $field_options['value'] = $result['ManagerLastName'];
   }

   if ($field->id == 511) {
      $field_options['value'] = $result['ManagerEmailId'];
   }

   //Wireless Mobile No
   if ($field->id == 220) {
      $field_options['type'] = 'select';
      $field_options['options'] = $SubscriptionNumber;
      $field_options['default_value'] = $field_options['options'][$service_type_fst_index];
   }

   //Carrier
   if ($field->id == 219) {
      $field_options['value'] = $WirelessCarrier[$service_type_fst_index];
   }

   //Current Cost Centre
   if ($field->id == 296) {
      $field_options['value'] = $LOSCostCentre[$service_type_fst_index];
   }

   if ($field->id == 297) {
      $field_options['type'] = "select";
      $field_options['options'] = []; // Initialize options array

      // Add the search placeholder option
      $field_options['options'][] = [
         'value' => '',
         'label' => '',
      ];
   }

   if ($field->id == 400) {
      $field_options['value'] = $ContractExpirationDate[$service_type_fst_index] != ' ' ? $ContractExpirationDate[$service_type_fst_index] : 'Yes';
   }

   //Device Model
   if ($field->id == 258) {
      $field_options['value'] = $DeviceModel[$service_type_fst_index];
   }

   //Subscription Status
   if ($field->id == 259) {
      $field_options['value'] = $CarrierStatus[$service_type_fst_index];
   }

   if ($field->id == 380) { // added by apu
      // Keep only the required keys
      $filteredData = array_intersect_key($result, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
      $field_options['value'] = json_encode($filteredData); // complete result in json
   }
}

?>