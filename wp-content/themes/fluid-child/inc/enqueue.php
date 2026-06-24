<?php 
define('PARENT_ASSETS',get_template_directory_uri().'/assets');
define('ASSETS',get_stylesheet_directory_uri().'/assets');
/*
*
*/
function my_enqueue_scripts() {
     /*
    *LIBS
    */
    wp_enqueue_style( 'toastr-css', 'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css', array(), null );
    wp_enqueue_script( 'toastr-js', 'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js', array( 'jquery' ), null, true );

    //sweetalert2
    wp_enqueue_script( 'sweetalert2', 'https://cdn.jsdelivr.net/npm/sweetalert2@11', array(), null, true );
    wp_enqueue_style( 'sweetalert2', 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css', array(), null );
    
	//Chosen
	wp_enqueue_script( 'chosen-js', 'https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js',null, null, true );
    /*
    *JS
    */
    /***Minified Bundle File***/
    //wp_enqueue_script('custom-script',ASSETS . '/js/dist/bundle.min.js',array('jquery'),'1.0',true);
    /***Development File***/
    wp_enqueue_script('custom-script',ASSETS . '/js/custom.js',array('jquery'),'1.1.75',true);
    add_filter('script_loader_tag', function($tag, $handle) {
        if ('custom-script' === $handle) {
            // Adding the type="module" to the script tag
            $src = ASSETS . '/js/custom.js';
            return '<script type="module" src="' . esc_url($src) . '"></script>';
        }
        return $tag;
    }, 10, 2);
    wp_localize_script('custom-script','ajax_object', 
        array(
            'ajaxurl' => admin_url('admin-ajax.php'), 
            'nonce'   => wp_create_nonce('ajax_nonce'),
			'currentUser' => wp_get_current_user()
        )
    );
    /*
    *CSS
    */
    wp_enqueue_style('custom-style',ASSETS.'/css/custom.css',array(),'1.1.10','all');
	 wp_enqueue_style('chosen-style','https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css',array(),'1.0');
}
add_action('wp_enqueue_scripts', 'my_enqueue_scripts',1);
?>