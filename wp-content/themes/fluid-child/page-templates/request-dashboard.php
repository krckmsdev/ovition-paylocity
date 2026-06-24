<?php 
/*
*Template Name: Request Dashboard
*/
is_user_logged_in() or wp_redirect('/my-account');
$edgtf_sidebar_layout  = fluid_edge_sidebar_layout();
$user = wp_get_current_user();
get_header();
//fluid_edge_get_title();
?>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css">
<div class="edgtf-title edgtf-standard-type edgtf-content-left-alignment edgtf-has-background edgtf-has-responsive-background edgtf-title-image-responsive" style="height:200px;" data-height="200">
            <div class="edgtf-title-image">
            <img itemprop="image" src="/wp-content/uploads/2026/02/banner-323E48.png" alt="Title Image">
        </div>
        <div class="edgtf-title-holder">
        <div class="edgtf-container clearfix">
            <div class="edgtf-container-inner">
                <div class="edgtf-title-subtitle-holder" style="">
                    <div class="edgtf-title-subtitle-holder-inner">
                     <h1 style="text-align:center;"><?php echo get_the_title(); ?></h1>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="edgtf-container edgtf-default-page-template">
	<?php do_action('fluid_edge_action_after_container_open'); ?>
	<div class="edgtf-container-inner clearfix">
		<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
			<div class="edgtf-grid-row myrequests-datatable-wrapper">
				<div <?php echo fluid_edge_get_content_sidebar_class(); ?>>
                    <!----->
                 
                    <table id="myrequests" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>Service type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <?php  if ( array_intersect( ['client_admin'], (array) $user->roles ) ) { ?><th>Action</th><?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                           
                        </tbody>
                    </table>
                    <!------->
					<?php
						the_content();
						do_action('fluid_edge_action_page_after_content');
					?>
				</div>
				<?php if($edgtf_sidebar_layout !== 'no-sidebar') { ?>
					<div <?php echo fluid_edge_get_sidebar_holder_class(); ?>>
						<?php get_sidebar(); ?>
					</div>
				<?php } ?>
			</div>
		<?php endwhile; endif; ?>
	</div>
	<?php do_action('fluid_edge_action_before_container_close'); ?>
</div>
<script>
$(document).ready(function() {
    var table = $('#myrequests').DataTable({
        "ajax": {
            "url": "<?php echo admin_url('admin-ajax.php'); ?>",
            "type": "POST",
            "data": function (d) {
                d.action = "fluent_support_my_requests";
                d.status = $('.statusFilter').val(); 
                d.keyword = $('#dt-search-0').val();
                d.staff = $('.staffFilter').val();
                d.tags = $('.tagFilter').val();
            }
        },
        language: {
            lengthMenu: "_MENU_ /page"
        },
        initComplete: function () {

            <?php 
               global $wpdb;
               $table = $wpdb->prefix . 'fs_tickets';
               $statuses = $wpdb->get_col("SELECT DISTINCT status FROM $table");

            ?>

            $status_filter = `Status <select class="statusFilter">
                <option value="">All</option>`;
            <?php foreach ($statuses as $label) : ?>
                $status_filter += `<option value="<?php echo esc_attr($label); ?>"><?php echo esc_html($label); ?></option>`;
            <?php endforeach; ?>
               
             $status_filter +=`</select>`;

            //My tickets Start
            $my_tickets = `Role <select class="staffFilter">
             <option value="">My Tickets</option>`; 
             $my_tickets += `<option value="employee">Employee Tickets</option>`;
             $my_tickets += `</select>`;
            <?php 
            if ( ! array_intersect( ['administrator', 'manager', 'client_admin'], (array) $user->roles ) ) {
                ?>
                $my_tickets = ``;
                <?php
            }
            ?>
         
            //My tickets End
            $tag_filter = ``;
            /*
            $tag_filter += `Service Type <select class="tagFilter">
                <option value="">Select type</option>
                <option value="Activate an Existing Corporate Device Request">Activate an Existing Corporate Device Request</option>
            </select>`;*/
            
            $('.dt-layout-row').first().addClass('myrequests-table-header');
            $('.dt-layout-row').eq(1).addClass('myrequests-body'); 
            $('.dt-layout-row').eq(2).addClass('myrequests-footer');
            $('.dt-layout-start').first().append($status_filter).append($my_tickets).append($tag_filter);


            $('.statusFilter').on('change', function() {
                table.ajax.reload();
            });
            $('.staffFilter').on('change', function() {
                table.ajax.reload();
            });
            $('.tagFilter').on('change', function() {
                table.ajax.reload();
            });
            $('#dt-search-0').on('change keyup', function() {
                table.ajax.reload();
            });
        },
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        order: [[0, 'desc']]
    });
});
</script>
<?php get_footer(); ?>