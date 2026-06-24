<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
$current_user = wp_get_current_user();
$user_name = $current_user->display_name;
// Get the user's first name, last name, and email
$first_name = $current_user->first_name;
$last_name = $current_user->last_name;
$email = $current_user->user_email;

/*$result= getEmployee($email);
$result = json_decode($result,true);*/

//echo "heloo";
//$background_color = fluid_edge_get_meta_field_intersect('title_area_background_color');
$background_image = fluid_edge_get_meta_field_intersect('title_area_background_image');
?>
<div class="edgtf-title edgtf-standard-type edgtf-content-left-alignment edgtf-has-background edgtf-has-responsive-background edgtf-title-image-responsive" style="height:200px;" data-height="200">
        <div class="edgtf-title-image">
            <img itemprop="image" src="<?php echo $background_image; ?>" alt="My Account">
        </div>
        <div class="edgtf-title-holder">
        <div class="edgtf-container clearfix">
            <div class="edgtf-container-inner">
                <div class="edgtf-title-subtitle-holder" style="">
                    <div class="edgtf-title-subtitle-holder-inner">
                       <h1 style="text-align:center;"><font color="#ffffff">Mobility Services Portal
					   </font></h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!---->
<div class="welcomeSection" >
	<span>WELCOME:</span> <name_ style="color:<?php echo THEMECOLOR; ?>"><?php echo $first_name.' '.$last_name; ?></name_>
</div>

<div class="navContentWrap">
	<?php 
	/**
	 * My Account navigation.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_navigation' ); 
	?>

	<div class="woocommerce-MyAccount-content">
		<?php
			/**
			 * My Account content.
			 *
			 * @since 2.6.0
			 */
			do_action( 'woocommerce_account_content' );
		?>
	</div>
	
</div>
<div class="clearfix"></div>