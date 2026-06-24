<?php
defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

// Get current category
$term = get_queried_object();
echo 'ssssssssssssssssss';
// Get subcategories of current category
$subcategories = get_terms( array(
    'taxonomy'   => 'product_cat',
    'parent'     => $term->term_id,
    'hide_empty' => false,
) );

if ( $subcategories ) {
    foreach ( $subcategories as $subcategory ) {
        echo '<h4>' . esc_html( $subcategory->name ) . '</h4>';

        // Query products for this subcategory
        $products = new WP_Query( array(
            'post_type'      => 'product',
            'posts_per_page' => -1,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field'    => 'term_id',
                    'terms'    => $subcategory->term_id,
                ),
            ),
        ) );

        if ( $products->have_posts() ) {
            echo '<ul class="subcategory-products">';
            while ( $products->have_posts() ) {
                $products->the_post();
                global $product;

                echo '<li>';
                echo '<a href="' . get_the_permalink() . '">' . get_the_title() . '</a>';
                // Optional: show price
                echo ' - ' . $product->get_price_html();
                echo '</li>';
            }
            echo '</ul>';
        }

        wp_reset_postdata();
    }
}

get_footer( 'shop' );