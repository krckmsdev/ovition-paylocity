<?php
$edgtf_sidebar_layout  = fluid_edge_sidebar_layout();

get_header();
//fluid_edge_get_title();
?>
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
<?php
get_template_part('slider');
?>
<div class="edgtf-container edgtf-default-page-template">
	<?php do_action('fluid_edge_action_after_container_open'); ?>
	<div class="edgtf-container-inner clearfix">
		<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
			<div class="edgtf-grid-row">
				<div <?php echo fluid_edge_get_content_sidebar_class(); ?>>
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
<?php get_footer(); ?>