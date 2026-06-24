<?php
use FluentSupport\App\Models\Ticket;
use FluentSupport\App\Models\Customer;
use FluentSupport\App\Models\Conversation;
use FluentSupport\Framework\Support\Arr;
use FluentSupport\App\Services\Helper;
use WP_User;

$edgtf_sidebar_layout  = fluid_edge_sidebar_layout();
get_header();

$user = wp_get_current_user();
//get_template_part('slider');
?>
<div style="margin-top: 85px;" class="edgtf-title edgtf-standard-type edgtf-content-left-alignment edgtf-has-background edgtf-has-responsive-background edgtf-title-image-responsive" style="height:200px;" data-height="200">
        <div class="edgtf-title-image">
            <img itemprop="image" src="/wp-content/uploads/2026/02/banner-323E48.png" alt="Title Image">
        </div>
        <div class="edgtf-title-holder">
            <div class="edgtf-container clearfix">
                <div class="edgtf-container-inner">
                    <div class="edgtf-title-subtitle-holder" style="">
                        <div class="edgtf-title-subtitle-holder-inner">
                        <h1 style="text-align:center;">Requests Dashboard</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
<div class="back-button"><a href="/my-requests">Back to all tickets</a></div>
<div class="edgtf-container edgtf-default-page-template">
	<?php do_action('fluid_edge_action_after_container_open'); ?>
	<div class="edgtf-container-inner clearfix">
        <div class="edgtf-grid-row">
            <div <?php echo fluid_edge_get_content_sidebar_class(); ?>>
            <?php
            $ticket_id = get_query_var('view_ticket_id');
            if (!$ticket_id || !class_exists(Ticket::class)) {
                echo '<p>Ticket not found or Fluent Support not active.</p>';
                get_footer();
                return;
            }
            
            $ticket = Ticket::find($ticket_id);
            
            if (!$ticket) {
                echo '<p>Invalid ticket ID.</p>';
                get_footer();
                return;
            }

            /*
            *Ticket Meta
            */
            global $wpdb;

            $meta_fields = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM `wp_fs_meta` WHERE `key` = %s",
                   '_ticket_custom_fields'
                )
            );
        
            $meta_fields = unserialize($meta_fields[0]->value);
            $meta_fields = wp_list_pluck($meta_fields, 'label','slug');


            $meta_rows = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM `wp_fs_meta` WHERE `object_id` = %d",
                    $ticket_id
                )
            );
        
            $ticket->meta= $meta_rows;
            /*
            *Ticket Meta End
            */

            // Get Customer Info
            $customer = Customer::find($ticket->customer_id);
             // Show Conversations
             $conversations = Conversation::where('ticket_id', $ticket_id)->get();
            echo '<div class="ticket-conversations" style="margin-top:40px;">';
            echo '<h3>🗨️ Conversations</h3>';
            // echo '<pre>';
            // print_r($conversations);
            // echo '<pre>';
            if ($conversations->isEmpty()) {
                echo '<p>No replies found.</p>';
            } else {
                foreach ($conversations as $conv) {
                    $name = 'Unknown';
                
                    if ($conv->person_id) {
                        $customer = Customer::find($conv->person_id);
                        $name = $customer ? $customer->first_name.''.$customer->last_name.' ('.$customer->email.')' : 'Customer';
                    }
                
                    echo '<div style="border:1px solid #ccc; padding:10px; margin:10px 0;">';
                    echo '<strong>' . esc_html($name) . ':</strong>';
                    echo '<div>' . wp_kses_post($conv->content) . '</div>';
                    echo '<small><em>' . esc_html($conv->created_at->diffForHumans()) . '</em></small>';
                    echo '</div>';
                }
            }
            
            echo '</div>';
            echo '<div class="ticket-details">';
            echo '<h2>🎫 Ticket #' . esc_html($ticket->id) . ': ' . esc_html($ticket->title) . '</h2>';
            echo '<p><strong>Status:</strong> ' . esc_html(ucfirst($ticket->status)) . '</p>';
            echo '<p><strong>Priority:</strong> ' . esc_html(ucfirst($ticket->priority)) . '</p>';
            echo '<p><strong>Requestor:</strong> ' . esc_html($customer->full_name ?? 'Unknown') . ' (' . esc_html($customer->email) . ')</p>';
            echo '<p><strong>Created:</strong> ' . esc_html(date('F j, Y, g:i a', strtotime($ticket->created_at))) . '</p>';

            foreach($ticket->meta as $meta){
                if($meta->key != '_live_activity') {
                   // $cleaned = preg_replace('/^cf_/', '', $meta->key);
                   // $readable = ucwords(str_replace('_', ' ', $cleaned));
                    if($meta_fields[$meta->key] == 'Los Cost Centre'){
                        $meta_fields[$meta->key] = "GL Code";
                    }else if($meta_fields[$meta->key] == 'Subscription Status'){
                        $meta_fields[$meta->key] = 'Upgrade Eligibility Date';
                    }else if($meta_fields[$meta->key] == 'Corp Mobile Numbe'){
                        $meta_fields[$meta->key] = 'Wireless Mobile Number';
                    }

                   // echo '<p><strong>'.$readable.':</strong> '.$meta->value.'</p>';
                    echo '<p><strong data-name="'.$meta->key.'">'. $meta_fields[$meta->key].':</strong> '.$meta->value.'</p>';
                }
               
            }
            echo '</div>';
        
          

            $approver_email = Helper::getTicketMeta($ticket->id, 'cf_approver_email');
                $action = '';
                
                if ($ticket->status == 'waitingforapproval') {

    
                    if ( array_intersect( ['client_admin'], (array) $user->roles ))  { 

                        $approve_status = Helper::getTicketMeta($ticket->id, 'approve_status');

                        //$action .= '@@'.$approve_status.$ticket->id;

                       // var_dump($approve_status);
                    
                        if ($approve_status == 'approved') {
                            $action = '<div class="ticket_status_wrap" data-id="' . $ticket_id . '">
                                    <a javascript:void(0); style="text-align:center;" class="button ticket_status_changed approve">Approved</a></div>';

                        } elseif ($approve_status == 'rejected') {
                            $action = '<div class="ticket_status_wrap" data-id="' . $ticket_id . '"><a javascript:void(0); style="text-align:center;" class="button ticket_status_changed reject">Rejected</a></div>';

                        } else {
                            
                            $action = '
                            <p class="tdp-staus-loader" style="text-align:center; display: none;">Please wait...</p>
                            <input type="hidden" id="change_status_ticketID"  value="' . $ticket_id . '"/>

                            <div class="ticket_status_wrap" data-id="' . $ticket_id . '">
                                        <a href="javascript:void(0);" class="ticket_status_change button approve" data-tid="approved">Approve</a>
                                        <a href="javascript:void(0);" class="ticket_status_change button reject" data-tid="rejected">Reject</a>
                                    </div>';

                        }
                        echo $action;
                    }
                }
            ?>
        </div>
        </div>
    </div>
	<?php do_action('fluid_edge_action_before_container_close'); ?>
</div>
<?php
get_footer();
