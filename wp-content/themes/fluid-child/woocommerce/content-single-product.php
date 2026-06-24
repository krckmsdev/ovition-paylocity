<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

//echo $product->get_name();


$current_user = wp_get_current_user();

$email = $current_user->user_email;

//$result= getEmployee($email);
//$result = json_decode($result,true);

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action('woocommerce_before_single_product');

if (post_password_required()) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}

$product = wc_get_product(get_the_ID());
$attribute_value = $product->get_attribute('additional-information-policy');


?>

<style>
	.accSubInfo {
		margin-top: 10px;
	}
</style>
<?php
$sku = get_post_meta(get_the_ID(), '_sku', true);
?>

<?php if ($attribute_value) { ?>

	<div class="accSubInfo">
		<div class="inFo">
			<h4>Additional Information Policy Notification</h4>
			<p>
				<?php
				
					echo $attribute_value;
				?>
			</p>
		</div>
	</div>

<?php } else { ?>


	<div class="accSubInfo">



		<div class="inFo">
			<h4>Additional Information Policy Notification</h4>
			<?php 
			if (strpos(strtolower($sku), 'new') !== false) {
					echo '<span class="accVerbiage">Please complete the following request to purchase a new device and line of service.</span>';
				} elseif (strpos(strtolower($sku), 'upgrade') !== false) {
					echo '<span class="accVerbiage">Please complete the following request to upgrade or replace your current device.</span>';
				} elseif (strpos(strtolower($sku), 'change') !== false) {
					echo '<span class="accVerbiage">Please complete the following request to change corporate carriers. </span>';
				} elseif (strpos(strtolower($sku), 'port') !== false) {
					echo '<span class="accVerbiage">Please complete the following request to port your personal number to Paylocity.</span>';
				} else {
					echo '<p></p>';
				}
				?>
			
		</div>
	</div>
<?php } ?>
<div style="margin-top: 15px;" id="product-<?php the_ID(); ?>" <?php wc_product_class('', $product); ?>>

	<?php
	$current_user = wp_get_current_user();
	$current_user_roles = $current_user->roles;
	$current_user_role = $current_user_roles[0];
	$upgrade_existing_device = get_field('upgrade_existing_device');
	$product_categories = get_the_terms($product_id, 'product_cat');

	$breadcrumb = "<span><a href='/my-account'>Dashboard</a></span> > ";
	//print_r($product_categories);
	if ($product_categories && !is_wp_error($product_categories)) {
		foreach ($product_categories as $category) {
			if ($category->parent != 0) {
				$category_link = get_term_link($category);
				$user_role = get_term_meta($category->term_id, 'user_role', true);
				if ($current_user_role == $user_role) {
					// Check if the link is valid
					if (!is_wp_error($category_link)) {
						$breadcrumb = '<span style="font-weight: 400;"><a href="' . esc_url($category_link) . '">' . esc_html($category->name) . '</a> > </span>';
					}
				}

			}
		}
	}
	echo "<div style='padding-bottom:15px;'>" . $breadcrumb . "<span>" . get_the_title() . "</span></div>";
	/**
	 * Hook: woocommerce_before_single_product_summary.
	 *
	 * @hooked woocommerce_show_product_sale_flash - 10
	 * @hooked woocommerce_show_product_images - 20
	 */
	do_action('woocommerce_before_single_product_summary');
	?>

	<div class="summary entry-summary">
		<?php
		/**
		 * Hook: woocommerce_single_product_summary.
		 *
		 * @hooked woocommerce_template_single_title - 5
		 * @hooked woocommerce_template_single_rating - 10
		 * @hooked woocommerce_template_single_price - 10
		 * @hooked woocommerce_template_single_excerpt - 20
		 * @hooked woocommerce_template_single_add_to_cart - 30
		 * @hooked woocommerce_template_single_meta - 40
		 * @hooked woocommerce_template_single_sharing - 50
		 * @hooked WC_Structured_Data::generate_product_data() - 60
		 */

		do_action('woocommerce_single_product_summary');
		?>

	</div>

	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
	remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
	remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
	do_action('woocommerce_after_single_product_summary');
	?>

</div>

<?php do_action('woocommerce_after_single_product'); ?>