<?php

class service_urls
{
    private $current_user;
    private $current_user_email;
    private $user_id;
    private $session_id;
    private $token;
    public function __construct()
    {
       
       
    //    print "<pre>";
    //            print_r($_COOKIE);
    //            print_r($_SESSION);
    //    print "</pre>";
        $this->current_user = wp_get_current_user();
        $this->current_user_email = $this->current_user->user_email;
        $this->user_id = $this->current_user->ID;
        $this->current_user_first_name = $this->current_user->first_name;
        $this->current_user_last_name = $this->current_user->last_name;
        $this->token = wp_get_session_token();
        if(!empty($this->token))
        {
            $this->session_id = $this->token;
        }
        add_action('init', array($this,'register_my_session') );
        add_action('wp_logout', array($this,'deregister_my_session') );
        // if (!isset($_SESSION['service_urls'])) {
        //     $_SESSION['service_urls'] = array();
        // }

        // $reporting_url = $this->get_reporting_url();
        // if ($reporting_url && !empty($reporting_url)) {
        //     $_SESSION['service_urls']['reporting_url'] = $reporting_url;
        // }

        // $aquire_passthrough_url = $this->get_aquire_passthrough_url();
        // if ($aquire_passthrough_url && !empty($aquire_passthrough_url)) {
        //     $_SESSION['service_urls']['aquire_passthrough_url'] = $aquire_passthrough_url;
        // }
        add_action('wp_ajax_get_reporting_pass_through_url', [$this, 'fun_get_reporting_pass_through_url']);
        add_action('wp_ajax_get_shop_pass_through_url', [$this, 'fun_get_shop_pass_through_url']);
        add_action('wp_ajax_get_subscriptions_numbers', [$this, 'fun_get_subscriptions_numbers']);
		add_action('wp_ajax_get_mobile_subscriptions_numbers', [$this, 'fun_get_mobile_subscriptions_numbers']);
        add_action('wp_ajax_get_manager_subscriptions_numbers', [$this, 'fun_get_manager_subscriptions_numbers']);
        add_action('wp_ajax_create_secure_channel', [$this, 'fun_create_secure_channel']);




		
        add_action('wp_ajax_nopriv_get_reporting_pass_through_url', [$this, 'fun_get_reporting_pass_through_url']);
        add_action('wp_ajax_nopriv_get_shop_pass_through_url', [$this, 'fun_get_shop_pass_through_url']);
        add_action('wp_ajax_nopriv_get_subscriptions_numbers', [$this, 'fun_get_subscriptions_numbers']);
		add_action('wp_ajax_nopriv_get_mobile_subscriptions_numbers', [$this, 'fun_get_mobile_subscriptions_numbers']);
        add_action('wp_ajax_nopriv_get_manager_subscriptions_numbers', [$this, 'fun_get_manager_subscriptions_numbers']);
        add_action('wp_ajax_nopriv_create_secure_channel', [$this, 'fun_create_secure_channel']);
        
        //echo "Welcome".$session_id;
    }
    public function register_my_session()
    {
        if( !session_id() )
        {
            session_start();
        }
    }
    public function deregister_my_session()
    {
        session_destroy ();
       
    }
    public function generate_string($input, $strength = 16) 
    {
        $input_length = strlen($input);
        $random_string = '';
        for($i = 0; $i < $strength; $i++) {
            $random_character = $input[mt_rand(0, $input_length - 1)];
            $random_string .= $random_character;
        }
        return $random_string;
    }
    public function fun_get_reporting_pass_through_url()
    {
        $result = array();
        $reporting_url = '';
        $result[0] = $reporting_url;
        $result[1] = '';

        if (isset($this->current_user_email) && !empty($this->current_user_email)) {
            $userinfo = get_user_by( 'email', $this->current_user_email );
            $user_id = $userinfo->ID;
            if(!empty($user_id))
            {
               
               $old_hash_key = get_user_meta( $user_id, 'old_hash_key_'.$this->session_id, true );
               $new_hash_key = get_user_meta( $user_id, 'new_hash_key_'.$this->session_id, true );
            }
            
            $encode_email = base64_encode($this->current_user_email);
            //$encode_email = 'Z2xvcmlhLnJvYmJpbnNAZmlzZ2xvYmFsLmNvbQ==';
            //$endpoint = 'http://owm-udm1.cloudapp.net:8086/Passthrough.svc/GetRedirectURL';
            $endpoint = 'http://ezwimpassthrough.wirelesshelp.com:8099/Passthrough.svc/GetRedirectURL';
            
            $data_array = [
                "strEmployeeEmailID" => $encode_email,
                 "strClientName" => "jfpetroleum",
            ];
            if(!empty($old_hash_key))
            {
                $data_array['frontednapikey'] = $old_hash_key;
            }
            if(!empty($new_hash_key))
            {
                $data_array['backendapikey'] = $new_hash_key;
            }
            // print "<pre>";
            // print_r($data_array);
            // print "</pre>";
            // exit;
           // echo json_encode($data_array);die();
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

        } else {
            $result = $result;
        }
        //return $result;
        echo json_encode($result);die();

    }
    public function fun_get_shop_pass_through_url()
    {

        $result = array();
        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $old_hash_key = $this->generate_string($permitted_chars, 30);
        $user_id = $this->user_id;
        $old_hash_created = date("Y-m-d h:i:s");
        $session_id = $this->session_id;
        $passthrough_hash = $old_hash_key;
        //$passthrough_hash = wp_generate_password( 24, false );
        if ( ! add_user_meta( $user_id, 'old_hash_key_'.$passthrough_hash, $old_hash_key, true ) ) 
        { 
            update_user_meta ( $user_id, 'old_hash_key_'.$passthrough_hash, $old_hash_key );
        }
        if ( ! add_user_meta( $user_id, 'sessionid_'.$passthrough_hash, $session_id, true ) ) 
        { 
            update_user_meta ( $user_id, 'sessionid_'.$passthrough_hash, $session_id );
        }
        if ( ! add_user_meta( $user_id, 'oldhashcreated_'.$passthrough_hash, $old_hash_created, true ) ) 
        { 
            update_user_meta ( $user_id, 'oldhashcreated_'.$passthrough_hash, $old_hash_created );
        }
       



   

       
        if ( ! add_user_meta( $this->user_id, 'passthrough_hash', $passthrough_hash, true ) ) 
        { 
        	update_user_meta ( $this->user_id, 'passthrough_hash', $passthrough_hash );
        }
        
        $user_id = $this->user_id;

        $encode_email = base64_encode($this->current_user_email);
        //$passthrough_url = "https://dxcpurchase.wirelesshelp.com/shop/index?email=" . $encode_email;
        $passthrough_url = "https://dxcpurchase.wirelesshelp.com:8090/shop/index/index?email=" . $encode_email."&passthrough_hash=".$passthrough_hash;
        $result = array($passthrough_url);
        echo json_encode($result);die();
    }
    public function fun_get_subscriptions_numbers1()
    {
        $result = array();
        if (isset($this->current_user_email) && !empty($this->current_user_email)) 
        {
            $userinfo = get_user_by( 'email', $this->current_user_email );
            $user_id = $userinfo->ID;
            if(!empty($user_id))
            {
                $old_hash_key = get_user_meta( $user_id, 'old_hash_key_'.$this->session_id, true );
                $new_hash_key = get_user_meta( $user_id, 'new_hash_key_'.$this->session_id, true );
            }
            //$encode_email = base64_encode($this->current_user_email);
            $encode_email = $this->current_user_email;
            //$encode_email = 'Z2xvcmlhLnJvYmJpbnNAZmlzZ2xvYmFsLmNvbQ==';
            //$endpoint = 'http://owm-udm1.cloudapp.net:8086/Passthrough.svc/GetRedirectURL';
            //$endpoint = 'http://owm-udm1.cloudapp.net:8081/ApprRequest.svc/FetchDXCEmployeeMobileSubscriptions';
            $endpoint = 'http://10.50.0.13:8081/FetchDXCEmployeeMobileSubscriptions';
            $data_array = [
                "emailid" => $encode_email,
    
            ];
            if(!empty($old_hash_key))
            {
                $data_array['frontednapikey'] = $old_hash_key;
            }
            if(!empty($new_hash_key))
            {
                $data_array['backendapikey'] = $new_hash_key;
            }
           // echo json_encode($data_array);die();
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
                    $resp = json_decode($response);

                    
                    $result["first_name"] = $resp->{'FirstName'};
                    $result["last_name"] = $resp->{'LastName'};

                    if (isset($this->current_user_first_name) && !empty($this->current_user_first_name)) 
                    {
                        $result["first_name"] = $this->current_user_first_name;
                    
                    }
                    if (isset($this->current_user_last_name) && !empty($this->current_user_last_name)) 
                    {
                        $result["last_name"] = $this->current_user_last_name;
                    }
                    
                    $result["email"] = $this->current_user_email;
                    $result["subscriptions_numbers"] = $resp->{'MobileNos'};
                }

            } catch (Exception $e) {
                //'Message: ' . $e->getMessage();
                $result[0] = "";
                $result[1] = '';

            }

        }
        //return $result;
        echo json_encode($result);die();

    }
    public function fun_get_subscriptions_numbers()
    {
        $result = array();
        if (isset($this->current_user_email) && !empty($this->current_user_email)) 
        {
            $userinfo = get_user_by( 'email', $this->current_user_email );
            $user_id = $userinfo->ID;
            if(!empty($user_id))
            {
               
               $old_hash_key = get_user_meta( $user_id, 'old_hash_key_'.$this->session_id, true );
               $new_hash_key = get_user_meta( $user_id, 'new_hash_key_'.$this->session_id, true );
            }
            //$encode_email = base64_encode($this->current_user_email);
            $encode_email = $this->current_user_email;
            //$encode_email = 'Z2xvcmlhLnJvYmJpbnNAZmlzZ2xvYmFsLmNvbQ==';
            //$endpoint = 'http://owm-udm1.cloudapp.net:8086/Passthrough.svc/GetRedirectURL';
            //$endpoint = 'http://owm-udm1.cloudapp.net:8081/ApprRequest.svc/FetchDXCEmployeeMobileSubscriptions';
	         //$endpoint = 'http://owm-webservice:8081/ApprRequest.svc/FetchDXCEmployeeMobileSubscriptions';
			$endpoint = 'http://dxcassets.wirelesshelp.com:8090/ApprRequest.svc/FetchDXCEmployeeMobileSubscriptionsNew';
            $data_array = [
                "emailid" => $encode_email,
    
            ];
            if(!empty($old_hash_key))
            {
                $data_array['frontednapikey'] = $old_hash_key;
            }
            if(!empty($new_hash_key))
            {
                $data_array['backendapikey'] = $new_hash_key;
            }

           // echo json_encode($data_array);die();
            $data_json = json_encode($data_array);
           
            try {
                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, $endpoint);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
                $response = curl_exec($ch);
				
                if ($response && !empty($response)) 
				{
                    $resp = json_decode($response);
					$results = $resp;
					 if(is_array($results) && count($results) > 0 )
					 {   
						 $modal_html = '<table class="table"><thead><tr><th scope="col">Subscription Number</th><th scope="col">Wireless Carrier</th><th scope="col">Country</th><th scope="col">Service Type</th><th scope="col">Subscription Type</th><th scope="col">Business Justification</th></tr></thead><tbody>';
						 foreach($results as $subscription)
						 {
							 $modal_html .= '<tr><th scope="row">'.$subscription->SubscriptionNumber.'</th><td>'.$subscription->WirelessCarrier.'</td><td>'.$subscription->Country.'</td><td>'.$subscription->ServiceType.'</td><td>'.$subscription->SubscriptionType.'</td><td>'.$subscription->BusinessJustification.'</td></tr>';
						 }
						 $modal_html .= '</tbody></table>';
						
							 if(!empty($modal_html) && $modal_html!="")
							 {
								
								 $result['modal_content'] = $modal_html;
							 }
					 }
					 else
					 {
						 $result['modal_content'] = '';
					 }
                }
				else
				{
					 $result['modal_content'] = '';
				}

            } catch (Exception $e) {
                //'Message: ' . $e->getMessage();
                $result[0] = "";
                $result[1] = '';

            }

        }
        //return $result;
        echo json_encode($result);die();

    }
	//Mobile Subscription Start
	public function fun_get_mobile_subscriptions_numbers()
    {
            $result = array();
            // if ( is_user_logged_in() ) {
            //     global $current_user;
            //     get_currentuserinfo();
            //     $user_email =  $current_user->user_email;
            //     //echo 'Welcome, registered user!';
            // } else {
            //    // echo 'Welcome, visitor!';
            // }
            if (isset($this->current_user_email) && !empty($this->current_user_email)) 
            {
                $userinfo = get_user_by( 'email', $this->current_user_email );
                $user_email =  $this->current_user_email;
                $user_id = $userinfo->ID;
                if(!empty($user_id))
                {
                    $old_hash_key = get_user_meta( $user_id, 'old_hash_key_'.$this->session_id, true );
                    $new_hash_key = get_user_meta( $user_id, 'new_hash_key_'.$this->session_id, true );
                }
                $modal_html = '<iframe src ="https://dxcaudit.wirelesshelp.com:8082/?emailid='.$user_email.'&frontednapikey='.$old_hash_key.'&backendapikey='.$new_hash_key.'" width="100%" height ="700" onload="injectJS()" ></iframe>';
                if(!empty($modal_html) && $modal_html!="")
                {
                    $result['modal_content'] = $modal_html;
                }
            }
           
            echo json_encode($result);die();
    }
	//Manager Subscription Start
	public function fun_get_manager_subscriptions_numbers()
    {
            $result = array();
            // if ( is_user_logged_in() ) {
            //     global $current_user;
            //     get_currentuserinfo();
            //     $user_email =  $current_user->user_email;
			// 	//$user_email = 'annette.diggs@dxc.com';
            //     //echo 'Welcome, registered user!';
            // } else {
            //    // echo 'Welcome, visitor!';
            // }

            if (isset($this->current_user_email) && !empty($this->current_user_email)) 
            {
                $userinfo = get_user_by( 'email', $this->current_user_email );
                $user_email =  $this->current_user_email;
                $user_id = $userinfo->ID;
                if(!empty($user_id))
                {
                    $old_hash_key = get_user_meta( $user_id, 'old_hash_key_'.$this->session_id, true );
                    $new_hash_key = get_user_meta( $user_id, 'new_hash_key_'.$this->session_id, true );
                }
                $modal_html = '<iframe src ="https://dxcaudit.wirelesshelp.com:8082/home/DXCManagerReportValidateEmployee/?emailid='.$user_email.'&frontednapikey='.$old_hash_key.'&backendapikey='.$new_hash_key.'" width="100%" height ="700" onload="injectJS()" ></iframe>';

                if(!empty($modal_html) && $modal_html!="")
                {
                    $result['modal_content'] = $modal_html;
                }
            }
            echo json_encode($result);
            die();
    }
	public function fun_create_secure_channel()
    {
        $result = array();
        $permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $old_hash_key = $this->generate_string($permitted_chars, 30);
        $user_id = $this->user_id;
        $old_hash_created = date("Y-m-d h:i:s");
        $session_id = $this->session_id;
        
        if ( ! add_user_meta( $user_id, 'old_hash_key_'.$session_id, $old_hash_key, true ) ) 
        { 
            update_user_meta ( $user_id, 'old_hash_key_'.$session_id, $old_hash_key );
        }
        if ( ! add_user_meta( $user_id, 'sessionid_'.$session_id, $session_id, true ) ) 
        { 
            update_user_meta ( $user_id, 'sessionid_'.$session_id, $session_id );
        }
        if ( ! add_user_meta( $user_id, 'oldhashcreated_'.$session_id, $old_hash_created, true ) ) 
        { 
            update_user_meta ( $user_id, 'oldhashcreated_'.$session_id, $old_hash_created );
        }
        if (isset($old_hash_key) && !empty($old_hash_key)) 
        {
			//$endpoint = 'http://20.40.217.59:8090/ApprRequest.svc/FetchOWMDEMOAPIKey';
            //$endpoint = 'http://20.48.178.28:8090/ApprRequest.svc/FetchInterPipelineAPIKey';
            $endpoint = 'http://20.48.178.28:8090/ApprRequest.svc/FetchJfPetroleumAPIKey';
            $data_array = [
                "emailid" => $this->current_user_email,
                "frontendkey" => $old_hash_key
            ];
            $data_json = json_encode($data_array);
            $result = array();
            try 
            {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $endpoint);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data_json);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
                $response = curl_exec($ch);

               
                if ($response && !empty($response)) 
				{
                    $resp = json_decode($response);
					$results = (array) $resp;

                    // print "<pre>";
                    // print_r($results);
                    // print "<pre>";
					 if(is_array($results) && count($results) > 0 )
					 {  
                        $result = $results;
					 }
					 else
					 {
						 
					 }
                }
				else
				{
					 
				}

            } 
            catch (Exception $e) 
            {
                //'Message: ' . $e->getMessage();
                $result[0] = "";
                $result[1] = '';

            }
        } 
        else 
        {
            $result = $result;
        }
        //return $result;
        //echo json_encode($result);die();



        

         $result['old_hash_key'] = $old_hash_key;
         $result['session_id'] = $this->session_id;
         $result['oldhashcreated'] = $old_hash_created;

         if($result['FrontendApiKey'] ===  $result['old_hash_key'] && !empty($result['BackendApiKey']))
         {
            $result = $result;
            $new_hash_key = $result['BackendApiKey'];
            if ( ! add_user_meta( $user_id, 'new_hash_key_'.$session_id, $new_hash_key, true ) ) 
            { 
                update_user_meta ( $user_id, 'new_hash_key_'.$session_id, $new_hash_key );
            }
           
         }
         else
         {
             $result = array();
         }

        // echo get_user_meta( $user_id, 'old_hash_key_'.$this->session_id, true )."<br/>"; 
        // echo get_user_meta( $user_id, 'sessionid_'.$this->session_id, true )."<br/>"; 
        // echo get_user_meta( $user_id, 'oldhashcreated_'.$this->session_id, true )."<br/>"; 

       echo json_encode($result);
        die();

    }
	
	
	
}


