<?php 
/*
Template Name: WooCommerce
*/ 
?>
<?php
$edgtf_sidebar_layout  = fluid_edge_sidebar_layout();

get_header();
fluid_edge_get_title();


?>

<div class="category-landing-page">

	<?php 


	$carriers_has_no_sub_cat = "";
	$has_grand_parent = "";
	$has_one_level_only= "";

	$current_category_id = get_queried_object_id();

	
	$term = get_term( $current_category_id, 'product_cat' ); 


	if ( $term->parent != 0 ) {
		
		$parent_term = get_term( $term->parent, 'product_cat' );

		
		if ( $parent_term->parent != 0 ) {
			
			$grandparent_term = get_term( $parent_term->parent, 'product_cat' );

			
			//echo 'Grandparent category ID: ' . $grandparent_term->term_id;
			$has_grand_parent = 1;
			
		} else {
			//echo 'This category has no grandparent (parent is a top-level category).';
			$category_main_landing = 1;
		}
	} else {
		//echo 'This category has no parent (it is a top-level category).';
	}
						
        


		
        

        // Get the first-level subcategories of the current category
        $first_level_subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'parent'     => $current_category_id,
            'hide_empty' => false, // Include even categories with no products
        ) );

        // Check if the current category has first-level subcategories
        if ( ! empty( $first_level_subcategories )) {
            $has_second_level_subcategories = false;

            // Loop through each first-level subcategory
            foreach ( $first_level_subcategories as $subcategory ) {
            // Check if this subcategory has its own subcategories (second level)
            $second_level_subcategories = get_terms( array(
                'taxonomy'   => 'product_cat',
                'parent'     => $subcategory->term_id,
                'hide_empty' => false, // Include even categories with no products
            ));

            // If any first-level subcategory has second-level subcategories, set the flag
                if ( ! empty( $second_level_subcategories ) ) {
                    $has_second_level_subcategories = true;
                    break; // No need to check further once we find one second-level subcategory
                }
            }

            // Check if the category has exactly 2 levels of subcategories
            if ( $has_second_level_subcategories ) {
                //echo 'This category has 2 levels of subcategories.';
				$has_two_level_only= 1;
                
            } else {
                //echo 'This category has only 1 level of subcategories.';
				$has_one_level_only= 1;
               
            }
        } else {
        //echo 'This category has no subcategories.';

	
        }



	?>



	<?php if (($has_grand_parent == 1) && ($has_one_level_only == 1)) { 
		
		do_action('custom_before_product_loop');
		?>
    <h1><?php //woocommerce_page_title(); ?></h1>
    <div class="category-description">
        <?php echo category_description(); ?>
    </div>

    <div class="edgtf-pl-main-holder">
        <?php


	$categories = get_terms( array(
	'taxonomy'   => 'product_cat',
	'hierarchical' => 1,
	'show_option_none' => '',
	 'hide_empty' => 0,
	'parent'      =>   get_queried_object_id()
	 ));

	 foreach($categories as $subcategory){

		
		
		


		$category_id = $subcategory->term_id; // Replace with your category ID

		$args = array(
    	'post_type'      => 'product',   // Specify the post type as product
    	'posts_per_page' => -1,          // -1 to get all products
    	'tax_query'      => array(
        array(
            'taxonomy' => 'product_cat',  // WooCommerce product category
            'field'    => 'id',           // Query by category ID
            'terms'    => $category_id,   // The category ID you want to filter by
            'operator' => 'IN',
        ),
    	),
		);

		$query = new WP_Query( $args );

		// Loop through the products
		if ( $query->have_posts() ) {
		
			echo "<h3>".$subcategory->name."</h3>";

		?>
		<div class="edgtf-pl-main-holder">
			<ul class="products columns-4">

			<?php
			while ( $query->have_posts() ) : $query->the_post();
				// Do something with the product, e.g., display the title
				wc_get_template_part( 'content', 'product' );
			endwhile;

			?>
			</ul>
		</div>
		<?php
		}else {
			//echo 'No products found in this category.';
		}



		wp_reset_postdata();


	}
	
   
    ?>
    </div>
</div>
<?php } else {
		//Woocommerce content
				if ( ! is_singular('product') ) {
					get_template_part('slider');
				?>
					<div class="edgtf-container">
						<div class="edgtf-container-inner clearfix">
							<div class="edgtf-grid-row">
								<div <?php echo fluid_edge_get_content_sidebar_class(); ?>>
									<?php fluid_edge_woocommerce_content(); ?>
								</div>
								<?php if($edgtf_sidebar_layout !== 'no-sidebar') { ?>
									<div <?php echo fluid_edge_get_sidebar_holder_class(); ?>>
										<?php get_sidebar(); ?>
									</div>
								<?php } ?>


							</div>
						</div>
					</div>

					



				<?php } else { ?>
					<div class="edgtf-container">
						<div class="edgtf-container-inner clearfix">
							<?php fluid_edge_woocommerce_content(); ?>
						</div>
					</div>
				<?php } 
				
				}?>
<?php get_footer(); ?>


