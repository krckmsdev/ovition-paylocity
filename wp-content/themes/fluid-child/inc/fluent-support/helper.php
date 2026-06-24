<?php 
use FluentSupport\App\Models\Ticket;
use FluentSupport\App\Models\Tag;
use Carbon\Carbon;
use FluentSupport\App\Models\Customer;
use FluentSupport\App\Services\Helper;
use WP_User;

function get_filtered_fluent_tickets($filters = []) {
    global $wpdb;
    $query = Ticket::with(['customer', 'tags']);

    // Filter by Status
    if (!empty($filters['status'])) {
        $query->where('status', $filters['status']);
    }

 

    // Search by Keyword (in subject/title or content)
    if (!empty($filters['keyword'])) {
        $keyword = $filters['keyword'];
        $query->where(function ($q) use ($keyword) {
            $q->where('title', 'LIKE', "%{$keyword}%")
              ->orWhere('content', 'LIKE', "%{$keyword}%")
              ->orWhereHas('customer', function ($qc) use ($keyword) {
                $qc->where('email', 'LIKE', "%{$keyword}%")
                   ->orWhere('first_name', 'LIKE', "%{$keyword}%");
            });
        });
    }
    // Filter by tag titles
    if (!empty($filters['tags'])) {
        $tagTitles = is_array($filters['tags']) ? $filters['tags'] : [$filters['tags']];
        $tagIds = Tag::whereIn('title', $tagTitles)->pluck('id')->toArray();

        if (!empty($tagIds)) {
            $query->whereHas('tags', function ($q) use ($tagIds) {
                $q->whereIn('fs_taggables.id', $tagIds); 
            });
        }
    }
    $customer = Customer::where('user_id', get_current_user_id())->first();
    if (!empty($filters['staff'])) {
        $staff = $filters['staff'];
        if ($staff == 'employee') {
            $query->where('customer_id', '!=', $customer->id);
        } else {
            $query->where('customer_id',$customer->id);
        }
        
    }else{
        $query->where('customer_id', $customer->id);
    }
    // Return result (limit as needed)
    $tickets = $query->reorder('id', 'desc')->get();
    foreach ($tickets as $ticket) {
        $meta_rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT `key`, `value` FROM `wp_fs_meta` WHERE `object_id` = %d",
                $ticket->id
            )
        );
    
        $ticket->meta= $meta_rows;
        // foreach ($meta_rows as $key=>$meta) {
        //     $ticket->meta[$key] = '##';
        // }
    }
    return $tickets;
}

add_action('wp_ajax_fluent_support_my_requests', 'load_my_requests');
//add_action('wp_ajax_nopriv_fluent_support_my_requests', 'load_my_requests');
function load_my_requests(){
    $user = wp_get_current_user();
    $tickets_args = [];
    if($_POST['status'] != '') {
        $tickets_args['status']= $_POST['status'];
    } 
    if($_POST['keyword'] != '') {
        $tickets_args['keyword']= $_POST['keyword'];
    }    
    if($_POST['tags'] != '') {
        $tickets_args['tags']= $_POST['tags'];
    }  
    if($_POST['staff'] != '') {
        $tickets_args['staff']= $_POST['staff'];
    } 
    $tickets = get_filtered_fluent_tickets($tickets_args); 

   


   $response = [];
   foreach ($tickets as $ticket) {

    $action = "";
   
    if($ticket->status == 'waitingforapproval'){
        $action = '<select name="change_status" data-id="'.$ticket->id.'" class="change_status"><option value="">Please Select</option><option value="approved">Approve</option><option value="rejected">Reject</option></select>';
        
        $approve_status = Helper::getTicketMeta($ticket->id, 'approve_status');


        //$action .= '@@'.$approve_status.$ticket->id;

        if($approve_status == 'approved'){
            $action ='Approved';
        }elseif($approve_status == 'rejected'){
            $action ='Rejected';
        }
   
    }
    if ( !array_intersect( ['client_admin'], (array) $user->roles ) ) {  $action = ""; }

        $response[] = [
            $ticket->id,
            '<a class="service_type" href="/my-requests/view-ticket/'.$ticket->id.'">'.$ticket->title.'<span>'.$ticket->customer->email.'</span></a>',
            '<span class="service_status">'.$ticket->status.'<span>',
            $ticket->created_at->diffForHumans(),
            $action
        ];


    }
    // Return JSON response
   

    echo json_encode([
        'draw' => 1,
        'recordsTotal' => 10,
        'recordsFiltered' => 10,
        'data' => $response
    ]);
    die;
}
/*
*Ticket Vew Page
*/
add_action('init', function() {
    add_rewrite_rule('^my-requests/view-ticket/([0-9]+)/?', 'index.php?view_ticket_id=$matches[1]', 'top');
});

add_filter('query_vars', function($vars) {
    $vars[] = 'view_ticket_id';
    return $vars;
});

add_action('template_redirect', function() {
    $ticket_id = get_query_var('view_ticket_id');
    if ($ticket_id) {
        include get_stylesheet_directory() . '/inc/fluent-support/ticket-view.php';
        exit;
    }
});

?>