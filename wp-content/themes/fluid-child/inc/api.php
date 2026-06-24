<?php 
define('API','http://20.40.217.59:8090/ApprRequest.svc');

function api($endpoint,$data_array = []){

        $result = array();
       /* $endpoint = API.'/FetchOWMDemoEmployeeDetails';
        $data_array = [
            "EmailAddress" =>$email
        ];*/
        $data_json = json_encode($data_array);



        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result[0] = json_decode($response);
                $result[1] = 'target="_blank"';

            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';

        }

    return json_encode($result);
}


// function getEmployee($email){

//     // echo $email;
//     // die;
//     $result = array();

//     $endpoint = API.'/FetchOWMDemoEmployeeDetails';

//     $data_array = [
//         "EmailAddress" =>$email
//     ];

//     $response = api($endpoint,$data_array);
    
//     return $response;
    

// }

function eligibility_lookup_callback($email, $empid,$empMob){

    $result = array();

    $endpoint = API.'/OWMDEMOGetEligibilityDetails';

    $data_array = [
        "UserId" =>$email
        //"EmployeeId" =>$empid,
        //"PhoneNumber"=>$empMob
    ];

    $response = api($endpoint,$data_array);
    
    return $response;

}

// add_action( 'wp_ajax_get_emp_details', 'get_emp_details_callback' );
// function get_emp_details_callback() {

//     if (isset($_POST['emp_nonce_field']) && wp_verify_nonce($_POST['emp_nonce_field'], 'emp_nonce')) {
//         $email = $_POST['email'];
//         //$response = api_callback($email);
//         $endpoint = API.'/FetchOWMDemoEmployeeDetails';
//         $data = [
//             "EmailAddress" =>$email
//         ];
//         $response = api($endpoint,$data);
//         echo $response;
//     } else{

//         echo "failed";
//     }
//  die;
// }


add_action( 'wp_ajax_get_manager_emp_details', 'get_manager_emp_details_callback' );

function get_manager_emp_details_callback() {

    // if (isset($_POST['emp_nonce_field']) && wp_verify_nonce($_POST['emp_nonce_field'], 'emp_nonce')) {
    //     $email = $_POST['email'];
    //     $response = eligibility_lookup_callback($email);
    //     echo $response;
    // } else{

    //     echo "failed";
    // }
    $email = $_POST['email'];
    $empid = $_POST['empid'];
    $empMob = $_POST['empMob'];
    $response = eligibility_lookup_callback($email, $empid,$empMob);
    echo $response;

 die;
}

add_action( 'wp_ajax_get_category_logo', 'get_category_logo_callback' );
function get_category_logo_callback() {

    // Initialize the response variable as an empty string.
    $response = '';
    $userRole = $_POST['userRole'];
    $country = $_POST['country'];
    unset($_SESSION['order_for_other']);
   // unset($_SESSION['orderfor_mobile']);

    // Check if the category ID is provided.
    if ( isset($_POST['categoryId']) ) {
        $parent_category_id = $_POST['categoryId']; 
        $term = get_term($parent_category_id, 'product_cat');
        $category_name = $term->name;
        $category_description = $term->description;

        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hierarchical' => 1,
            'show_option_none' => '',
            'hide_empty' => 0,
            'parent'      => $parent_category_id
        ));
           
        // Check if any subcategories are returned.
        if (!empty($subcategories)) {
           // echo 'hello'.$country;
            $response .= "<h2 style='text-align:center; color:#005293; '>" .$category_description
            ."</h2>";
            $response .= "<div style ='display: flex;flex-wrap: wrap;justify-content: center;'>";
            
            foreach ($subcategories as $subcategory) {
                $access_category = 0;
                // Get the subcategory name.
                $thumbnail_url = '';
                $subcategory_url = '';
                $subcategory_name = $subcategory->name;
               // echo $country .' ========='. $subcategory_name;
                //if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T' || $subcategory_name == 'Verizon' || $subcategory_name == "Telus Mobility"){
                    if($country == "Canada" && $subcategory_name == "Telus Mobility" ){
                        $access_category = 1;
                    }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) && $userRole == 'client_admin') {
                        if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'|| $subcategory_name == 'AT &amp;T' || $subcategory_name == 'Verizon'){
                            $access_category = 1;
                           // echo 'acc1';
                        }else{
                            $access_category = 0;
                            //echo 'acc0';
                        }
                    }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) && $userRole != 'client_admin'){
                        if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'  || $subcategory_name == 'Verizon'){
                           // echo 'testing';
                            $access_category = 1;
                        }else{
                            $access_category = 0;
                        }
                    } 
                    if($access_category == 1){   
                                $finalcategoryurl = '';              
                                $subcategory_url = get_term_link($subcategory);
                                $subterm_id = $subcategory->term_id;
                               // echo $subterm_id;
                               
                                $subsubcategories = get_terms( array(
                                    'taxonomy'   => 'product_cat',
                                    'parent'     => $subterm_id,
                                    'name'       => 'Smartphone Devices',
                                    'hide_empty' => true,
                                ) ); 
                               
                                //print_r($subsubcategories);
                                if(! empty( $subsubcategories )){
                                    $finalcategoryurl = get_term_link($subsubcategories[0]);
                                }
                                else{
                                    $finalcategoryurl = get_term_link($subterm_id);
                                }
                                //echo $finalcategoryurl;

                                $thumbnail_id = get_term_meta($subcategory->term_id, 'thumbnail_id', true);
                                $thumbnail_url = wp_get_attachment_url($thumbnail_id); 
                                        
                            // If the subcategory has a featured image, append it to the response.
                            if ($thumbnail_url){
                                $response .= '<div style="margin-bottom:10px; margin-right:20px">';
                                $response .= '<a href="' . esc_url($finalcategoryurl) . '" ><img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($subcategory_name) . '" style="max-width: 200px;"/> </a>';
                                // $response .= '<br><strong>' . esc_html($subcategory_name) . '</strong>';
                                // $response .= '<br><a href="' . esc_url($subcategory_url) . '" target="_blank">View Subcategory</a>';
                                $response .= '</div>';
                            } else {
                                // If no image is available, show a message.
                                $response .= '<div>';
                                $response .= '<strong>' . esc_html($subcategory_name) . '</strong> - No featured image available.<br>';
                                $response .= '<a href="' . esc_url($finalcategoryurl) . '">View Subcategory</a>';
                                $response .= '</div><br>';
                            } 
                       }
                       
               // }
            }
            $response .= "</div>";
        } else {
            // If no subcategories are found, show a message.
            $response = 'No subcategories found.';
        }
    } else {
        // If no category ID is provided, show an error message.
        $response = 'Category ID not provided.';
    }

    // Output the response and terminate the request properly.
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.
}


add_action( 'wp_ajax_get_category_upgrade_info', 'get_category_upgrade_info_callback' );
function get_category_upgrade_info_callback() {

    // Initialize the response variable as an empty string.
    $response = '';

    

    // Check if the category ID is provided.
    if ( isset($_POST['categoryId']) ) {
        $parent_category_id = $_POST['categoryId']; 
        $term = get_term($parent_category_id, 'product_cat');
        $category_name = $term->name;
        $category_description = $term->description; 
        
        // Fetch subcategories based on the parent category ID.
        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hierarchical' => 1,
            'show_option_none' => '',
            'hide_empty' => 0,
            'parent'      => $parent_category_id
        ));

        // Check if any subcategories are returned.
        if (!empty($subcategories)) {
 //echo 'test';
            $response .= "<h2 style='text-align:center; color:#005293; '>" .$category_description
            ."</h2>";
            $response .= "<div style ='display: flex;flex-wrap: wrap;justify-content: center;'>";
            foreach ($subcategories as $subcategory) {
                // Get the subcategory name.
                $subcategory_name = $subcategory->name;
                // only at & varizon category
                if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T' || $subcategory_name == 'Verizon'){
                    // Get the subcategory URL.
                    $subcategory_url = get_term_link($subcategory);

                    // Get the subcategory featured image.
                    $thumbnail_id = get_term_meta($subcategory->term_id, 'thumbnail_id', true);
                    $thumbnail_url = wp_get_attachment_url($thumbnail_id); // Get the image URL.

                
                    // If the subcategory has a featured image, append it to the response.
                    if ($thumbnail_url){
                        $response .= '<div style="margin-bottom:10px;">';
                        $response .= '<a href="' . esc_url($subcategory_url) . '" ><img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($subcategory_name) . '" style="max-width: 200px;"/> </a>';
                        // $response .= '<br><strong>' . esc_html($subcategory_name) . '</strong>';
                        // $response .= '<br><a href="' . esc_url($subcategory_url) . '" target="_blank">View Subcategory</a>';
                        $response .= '</div>';
                    } else {
                        // If no image is available, show a message.
                        $response .= '<div>';
                        $response .= '<strong>' . esc_html($subcategory_name) . '</strong> - No featured image available.<br>';
                        $response .= '<a href="' . esc_url($subcategory_url) . '">View Subcategory</a>';
                        $response .= '</div><br>';
                    }
                }
            }
            $response .= "</div>";
        } else {
            // If no subcategories are found, show a message.
            $response = 'No subcategories found.';
        }
    } else {
        // If no category ID is provided, show an error message.
        $response = 'Category ID not provided.';
    }

    // Output the response and terminate the request properly.
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.
}





function get_manager_employeelist($email){


    $result = array();

        $endpoint = API.'/OWMDEMOGetEmployeeDetailsForDropdown';

        $data_array = [
            "EmailAddress" =>$email
        ];
        $response = api($endpoint,$data_array);
    

        return $response;

}

//pass through url for login start


function generate_string($input, $strength = 16) 
    {
        $input_length = strlen($input);
        $random_string = '';
        for($i = 0; $i < $strength; $i++) {
            $random_character = $input[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
        }
        return $random_string;
    }
function get_pass_through_key_from_email($email){


    $result = array();

        $endpoint = API.'/FetchOWMDEMOAPIKey';

        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $old_hash_key = generate_string($permitted_chars, 30);

        $data_array = [
            "frontendkey" =>"EHEm2GeiMKsJzV6APSPcQkQxeFV8jO1",
            "emailid"=>$email
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result[0] = json_decode($response);
                

            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';

        }

    return json_encode($result);

}


function get_login_direct_url($email,$frontednapikey,$backendapikey){


    $result = array();

        $endpoint = 'http://ezwim-passthru.ovationwireless.com:8089/Passthrough.svc/GetRedirectURL';

        $data_array = [
            "strEmployeeEmailID"=>base64_encode($email),
            "strClientName"=>"owmdemo",
            "frontednapikey" =>$frontednapikey,
            "backendapikey"=>$backendapikey
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result = $response;
                

            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';

        }

    return $result;

}

add_action( 'wp_ajax_get_state_info', 'get_state_info_callback' );
function get_state_info_callback() {

    $response = '';
    if ( isset($_POST['country']) ) {
        $country = $_POST['country']; 
        $endpoint = 'http://52.191.66.247:8081/ApprRequest.svc/FetchIronMountainState';

        $data_array = [
            "Country"=>$country
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result = $response;
            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';
        }
    } else {
        $response = 'Country not provided.';
    }

    // Output the response and terminate the request properly.
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.
}

add_action( 'wp_ajax_get_city_info', 'get_city_info_callback' );
function get_city_info_callback() {

    $response = '';
    if ( isset($_POST['state']) ) {
        $State = $_POST['state']; 
        $endpoint = 'http://52.191.66.247:8081/ApprRequest.svc/FetchIronMountainCity';

        $data_array = [
            "State"=>$State
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result = $response;
            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';
        }
    } else {
        $response = 'State not provided.';
    }

    // Output the response and terminate the request properly.
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.
}

add_action( 'wp_ajax_get_address_info', 'get_address_info_callback' );
function get_address_info_callback() {

    $response = '';
    if ( isset($_POST['city']) ) {
        $City = $_POST['city']; 
        $endpoint = 'http://52.191.66.247:8081/ApprRequest.svc/FetchIronMountainAddress';

        $data_array = [
            "City"=>$City
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result = $response;
            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';
        }
    } else {
        $response = 'State not provided.';
    }

    // Output the response and terminate the request properly.
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.
}

add_action( 'wp_ajax_get_GLCode_info', 'get_GLCode_info_callback' );
function get_GLCode_info_callback() {

    $response = '';
    if ( isset($_POST['address']) ) {
        $Address = $_POST['address']; 
        $endpoint = 'http://52.191.66.247:8081/ApprRequest.svc/FetchIronMountainGLCode';

        $data_array = [
            "Address"=>$Address
        ];
        $data_json = json_encode($data_array);

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $response = curl_exec($ch);
            if ($response && !empty($response)) {
                $result = $response;
            }

        } catch (Exception $e) {
            //'Message: ' . $e->getMessage();
            $result[0] = "";
            $result[1] = '';
        }
    } else {
        $response = 'State not provided.';
    }

    // Output the response and terminate the request properly.
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.
}

add_action('wp_ajax_store_mobile_number', 'StoreMobileNumber');
function StoreMobileNumber(){
    unset($_SESSION['orderfor_mobile']);
    if(!empty($_POST['orderfor_mobile'])){
        $_SESSION['orderfor_mobile'] = $_POST['orderfor_mobile'];  
    }
    echo $_SESSION['orderfor_mobile']; 
    wp_die(); 
}


add_action('wp_ajax_product_get_data', 'ProductGetData');
function ProductGetData($data = []){
        $catId = '';
    if (!empty($_POST['email'])) {
        $email = $_POST['email'];
        $data = ['EmailAddress' => "", "PhoneNumber" => "", "UserId" =>$email ];
        $_SESSION['order_for_other'] = $email;   
         

        $result = lookup_api($data);

       if (empty($result['data']['EmployeeId']) && empty($result['data']['EmailAddress'])) {

            echo "<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%;margin: auto;' class='apiuser-not-found'> User not found, please enter another ID.</h2>";
            wp_die();
        }

        $country = $result['data']['WorkCountry'];
       // $userRole = getUserRole($email);  
        $catId = $_POST['categoryId'];
        
        $response = '';
    
    if ( $catId != '') {
        $parent_category_id = $catId; 
        $term = get_term($parent_category_id, 'product_cat');
        $category_name = $term->name;
        $category_description = $term->description;

        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hierarchical' => 1,
            'show_option_none' => '',
            'hide_empty' => 0,
            'parent'      => $parent_category_id
        ));
       
        if (!empty($subcategories)) {
            //echo 'next';
            // echo '<pre>';
             //print_r($subcategories);
            // echo '</pre>';
            $response .= "<h2 style='text-align:center; color:#005293; '>" .$category_description
            ."</h2>";
            $response .= "<div style ='display: flex;flex-wrap: wrap;justify-content: center;'>";
            
            foreach ($subcategories as $subcategory) {                
                $access_category = 0;
                $thumbnail_url = '';
                $subcategory_url = '';
                $subcategory_name = $subcategory->name;
                if($country == "Canada" && $subcategory_name == "Telus Mobility" ){
                    $access_category = 1;
                }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) ) {
                    if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'|| $subcategory_name == 'AT &amp;T' || $subcategory_name == 'Verizon'){
                        $access_category = 1;
                    }else{
                        $access_category = 0;
                    }
                }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) ){
                    if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'){
                        $access_category = 1;
                    }else{
                        $access_category = 0;
                    }
                } 
                if($access_category == 1){    
                    $finalcategoryurl="";             
                    $subcategory_url = get_term_link($subcategory);
                    $subterm_id = $subcategory->term_id;
					//echo $subterm_id;
                               
                    $subsubcategories = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'parent'     => $subterm_id,
                        'name'       => 'Smartphone Devices',
                        'hide_empty' => true,
                    ) ); 
                    
                    //print_r($subsubcategories);
                    if(! empty( $subsubcategories )){
                        $finalcategoryurl = get_term_link($subsubcategories[0]);
                    }
                    else{
                        $finalcategoryurl = get_term_link($subterm_id);
                    }
					//echo $subsubcategories[0].'-'.$finalcategoryurl.'url';


                    $thumbnail_id = get_term_meta($subcategory->term_id, 'thumbnail_id', true);
                    $thumbnail_url = wp_get_attachment_url($thumbnail_id); 
                    if ($thumbnail_url){
                        $response .= '<div style="margin-bottom:10px; margin-right: 20px">';
                        $response .= '<a href="' . esc_url($finalcategoryurl) . '" ><img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($subcategory_name) . '" style="max-width: 200px;"/> </a>';
                        // $response .= '<br><strong>' . esc_html($subcategory_name) . '</strong>';
                       // $response .= '<br><a href="' . esc_url($subcategory_url) . '" target="_blank">View Subcategory</a>';
                        $response .= '</div>';
                    } else {
                        // If no image is available, show a message.
                        $response .= '<div>';
                        $response .= '<strong>' . esc_html($subcategory_name) . '</strong> - No featured image available.<br>';
                        $response .= '<a href="' . esc_url($finalcategoryurl) . '">View Subcategory</a>';
                        $response .= '</div><br>';
                    }
                }  
            }
            $response .= "</div>";
        } else {
            $response = 'No subcategories found.';
        }
    } else {
        $response = 'Category ID not provided.';
    }
    }
    elseif (!empty($_POST['emailPort'])) {
        $email = $_POST['emailPort'];
        $data = ['EmailAddress' => "", "PhoneNumber" => "", "UserId" => $email];
        $_SESSION['order_for_other'] = $email;   
         

        $result = lookup_api($data);


        
        if (empty($result['data']['EmployeeId']) && empty($result['data']['EmailAddress'])) {

            echo "<h2 style='text-align:center;class=;font-size: 17px;color: #ff0000;border: 1px solid;padding: 15px;width: 70%;margin: auto;' class='apiuser-not-found'> User not found, please enter another ID.</h2>";
            wp_die();
        }




        $country = $result['data']['WorkCountry'];
       // $userRole = getUserRole($email);  
        $catId = $_POST['categoryIdPort'];
        
        $response = '';
    
    if ( $catId != '') {
        $parent_category_id = $catId; 
        $term = get_term($parent_category_id, 'product_cat');
        $category_name = $term->name;
        $category_description = $term->description;

        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hierarchical' => 1,
            'show_option_none' => '',
            'hide_empty' => 0,
            'parent'      => $parent_category_id
        ));
       
        if (!empty($subcategories)) {
            //echo 'next';
            // echo '<pre>';
             //print_r($subcategories);
            // echo '</pre>';
            $response .= "<h2 style='text-align:center; color:#005293; '>" .$category_description
            ."</h2>";
            $response .= "<div style ='display: flex;flex-wrap: wrap;justify-content: center;'>";
            
            foreach ($subcategories as $subcategory) {                
                $access_category = 0;
                $thumbnail_url = '';
                $subcategory_url = '';
                $subcategory_name = $subcategory->name;
                if($country == "Canada" && $subcategory_name == "Telus Mobility" ){
                    $access_category = 1;
                }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) ) {
                    if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'|| $subcategory_name == 'AT &amp;T' || $subcategory_name == 'Verizon'){
                        $access_category = 1;
                    }else{
                        $access_category = 0;
                    }
                }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) ){
                    if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'){
                        $access_category = 1;
                    }else{
                        $access_category = 0;
                    }
                } 
                if($access_category == 1){    
                    $finalcategoryurl="";             
                    $subcategory_url = get_term_link($subcategory);
                    $subterm_id = $subcategory->term_id;
					//echo $subterm_id;
                               
                    $subsubcategories = get_terms( array(
                        'taxonomy'   => 'product_cat',
                        'parent'     => $subterm_id,
                        'name'       => 'Smartphone Devices',
                        'hide_empty' => true,
                    ) ); 
                    
                    //print_r($subsubcategories);
                    if(! empty( $subsubcategories )){
                        $finalcategoryurl = get_term_link($subsubcategories[0]);
                    }
                    else{
                        $finalcategoryurl = get_term_link($subterm_id);
                    }
					//echo $subsubcategories[0].'-'.$finalcategoryurl.'url';


                    $thumbnail_id = get_term_meta($subcategory->term_id, 'thumbnail_id', true);
                    $thumbnail_url = wp_get_attachment_url($thumbnail_id); 
                    if ($thumbnail_url){
                        $response .= '<div style="margin-bottom:10px; margin-right: 20px">';
                        $response .= '<a href="' . esc_url($finalcategoryurl) . '" ><img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($subcategory_name) . '" style="max-width: 200px;"/> </a>';
                        // $response .= '<br><strong>' . esc_html($subcategory_name) . '</strong>';
                       // $response .= '<br><a href="' . esc_url($subcategory_url) . '" target="_blank">View Subcategory</a>';
                        $response .= '</div>';
                    } else {
                        // If no image is available, show a message.
                        $response .= '<div>';
                        $response .= '<strong>' . esc_html($subcategory_name) . '</strong> - No featured image available.<br>';
                        $response .= '<a href="' . esc_url($finalcategoryurl) . '">View Subcategory</a>';
                        $response .= '</div><br>';
                    }
                }  
            }
            $response .= "</div>";
        } else {
            $response = 'No subcategories found.';
        }
    } else {
        $response = 'Category ID not provided.';
    }
    }
    else{
        $response = 'Email Address not provided.';
    }
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.        
}  



add_action('wp_ajax_get_category_logo_by_mobile', 'GetCategoryLogoMobile');

function GetCategoryLogoMobile($data = []){
    $response = '';
    $userRole = $_POST['userRole'];
    $country = $_POST['country'];
    unset($_SESSION['order_for_other']);
    // Check if the category ID is provided.
    if ( isset($_POST['categoryId']) ) {
        $parent_category_id = $_POST['categoryId']; 
        $term = get_term($parent_category_id, 'product_cat');
        $category_name = $term->name;
        $category_description = $term->description;

        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hierarchical' => 1,
            'show_option_none' => '',
            'hide_empty' => 0,
            'parent'      => $parent_category_id
        ));
       
               
        // Check if any subcategories are returned.
        if (!empty($subcategories)) {
             //echo 'i am here';

            $response .= "<h2 style='text-align:center; color:#005293; '>" .$category_description
            ."</h2>";
            $response .= "<div style ='display: flex;flex-wrap: wrap;justify-content: center;'>";
            
            foreach ($subcategories as $subcategory) {
               
                $access_category = 0;
                // Get the subcategory name.
                $thumbnail_url = '';
                $subcategory_url = '';
                $subcategory_name = $subcategory->name;
               // echo $country .' ========='. $subcategory_name;
                //if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T' || $subcategory_name == 'Verizon' || $subcategory_name == "Telus Mobility"){
                    if($country == "Canada" && $subcategory_name == "Telus Mobility" ){
                        $access_category = 1;
                    }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) && $userRole == 'client_admin') {
                        if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'|| $subcategory_name == 'AT &amp;T' || $subcategory_name == 'Verizon'){
                            $access_category = 1;
                        }else{
                            $access_category = 0;
                        }
                    }else if(($country == "United States" || $country == "United States of America" || $country == "US" ) && $userRole != 'client_admin'){
                        if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T' || $subcategory_name == 'Verizon' ){
                            $access_category = 1;
                           // echo 'testing';
                        }else{
                            $access_category = 0;
                        }
                    } 
                    if($access_category == 1){                 
                                $subcategory_url = get_term_link($subcategory);

                                $thumbnail_id = get_term_meta($subcategory->term_id, 'thumbnail_id', true);
                                $thumbnail_url = wp_get_attachment_url($thumbnail_id); 
                                        
                            // If the subcategory has a featured image, append it to the response.
                            if ($thumbnail_url){
                                $response .= '<div style="margin-bottom:10px; margin-right:20px">';
                                $response .= '<a href="' . esc_url($subcategory_url) . '" ><img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($subcategory_name) . '" style="max-width: 200px;"/> </a>';
                                // $response .= '<br><strong>' . esc_html($subcategory_name) . '</strong>';
                                // $response .= '<br><a href="' . esc_url($subcategory_url) . '" target="_blank">View Subcategory</a>';
                                $response .= '</div>';
                            } else {
                                // If no image is available, show a message.
                                $response .= '<div>';
                                $response .= '<strong>' . esc_html($subcategory_name) . '</strong> - No featured image available.<br>';
                                $response .= '<a href="' . esc_url($subcategory_url) . '">View Subcategory</a>';
                                $response .= '</div><br>';
                            }
                       }
               // }
            }
            $response .= "</div>";
        } else {
            // If no subcategories are found, show a message.
            $response = 'No subcategories found.';
        }
    } else {
        // If no category ID is provided, show an error message.
        $response = 'Category ID not provided.';
    }

    // Output the response and terminate the request properly.
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.



   /* if (!empty($_POST['email'])) {
        $mobile = $_POST['mobile'];
        $data = ['EmailAddress' => '', "PhoneNumber" => $mobile, "IsPhonenumber" => 1];
    }
    $result = lookup_api($data);
    $country = $result['data']['WorkCountry'];
    $email = $result['data']['EmailAddress'];
    $userRole = getUserRole($email);  
    if( $userRole == 'client_admin'){
        $catId = $_POST['categoryId'];
    }else if($userRole == 'manager'){
        $catId = $_POST['mcategoryId'];
    }else{
        $catId = $_POST['ecategoryId'];
    }

    $response = '';
   
    if ( isset($_POST['categoryId']) ) {
        $parent_category_id = $_POST['categoryId']; 
        $term = get_term($parent_category_id, 'product_cat');
        $category_name = $term->name;
        $category_description = $term->description;

        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hierarchical' => 1,
            'show_option_none' => '',
            'hide_empty' => 0,
            'parent'      => $parent_category_id
        ));
       
        if (!empty($subcategories)) {
            $response .= "<h2 style='text-align:center; color:#005293; '>" .$category_description
            ."</h2>";
            $response .= "<div style ='display: flex;flex-wrap: wrap;justify-content: center;'>";
            
            foreach ($subcategories as $subcategory) {                
                $access_category = 0;
                $thumbnail_url = '';
                $subcategory_url = '';
                $subcategory_name = $subcategory->name;
                if($country == "Canada" && $subcategory_name == "Telus Mobility" ){
                    $access_category = 1;
                }else if(($country == "United States" || $country == "United States of America" ) && $userRole == 'client_admin') {
                    if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'|| $subcategory_name == 'AT &amp;T' || $subcategory_name == 'Verizon'){
                        $access_category = 1;
                    }else{
                        $access_category = 0;
                    }
                }else if(($country == "United States" || $country == "United States of America" ) && $userRole != 'client_admin'){
                    if($subcategory_name == 'AT&T' || $subcategory_name == 'AT&amp;T'){
                        $access_category = 1;
                    }else{
                        $access_category = 0;
                    }
                } 
                if($access_category == 1){                 
                    $subcategory_url = get_term_link($subcategory);
                    $thumbnail_id = get_term_meta($subcategory->term_id, 'thumbnail_id', true);
                    $thumbnail_url = wp_get_attachment_url($thumbnail_id); 
                    if ($thumbnail_url){
                        $response .= '<div style="margin-bottom:10px;">';
                        $response .= '<a href="' . esc_url($subcategory_url) . '" ><img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr($subcategory_name) . '" style="max-width: 200px;"/> </a>';
                        // $response .= '<br><strong>' . esc_html($subcategory_name) . '</strong>';
                        // $response .= '<br><a href="' . esc_url($subcategory_url) . '" target="_blank">View Subcategory</a>';
                        $response .= '</div>';
                    } else {
                        // If no image is available, show a message.
                        $response .= '<div>';
                        $response .= '<strong>' . esc_html($subcategory_name) . '</strong> - No featured image available.<br>';
                        $response .= '<a href="' . esc_url($subcategory_url) . '">View Subcategory</a>';
                        $response .= '</div><br>';
                    }
                }  
            }
            $response .= "</div>";
        } else {
            $response = 'No subcategories found.';
        }
    } else {
        $response = 'Category ID not provided.';
    }
    echo $response;
    wp_die(); // Required to properly terminate the AJAX request.    
    */    
} 

function getUserRole($email){
    $userRole = '';
    $user = get_user_by('email', $email);
        if ($user){
            if(in_array('client_admin', (array) $user->roles)) {
                $userRole = 'client_admin';
            } else if (in_array('manager', (array) $user->roles)) {
                $userRole = "manager";
            } else {
                $userRole = "employee";
            }
        }else{
            $userRole = "employee";
        }
    return $userRole;    
}

?>