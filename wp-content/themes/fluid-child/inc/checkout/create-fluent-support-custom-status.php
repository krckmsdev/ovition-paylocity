<?php
function add_custom_fluent_support_ticket_statuses($statuses) {
    $statuses['pending'] = array('pending');
    $statuses['waitingforcarrier'] = array('waitingforcarrier');
    $statuses['waitingforcustomer'] = array('waitingforcustomer');
    $statuses['waitingforapproval'] = array('waitingforapproval');

    return $statuses;
}

add_filter('fluent_support/ticket_status_groups', 'add_custom_fluent_support_ticket_statuses');
?>