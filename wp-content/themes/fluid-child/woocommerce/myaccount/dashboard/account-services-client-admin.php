<?php 
		
    $current_user = wp_get_current_user();
    $user_name = $current_user->display_name;
    $first_name = $current_user->first_name;
    $last_name = $current_user->last_name;
    $uemail = $current_user->user_email;
    $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
	$urole = 'client_admin';

	//print_r($result);


    $service_types = explode(',', $result['data']['ServiceType']);
    $SubscriptionNumber = explode(',', $result['data']['SubscriptionNumber']);
    $WirelessCarrier = explode(',', $result['data']['WirelessCarrier']);
    $DeviceModel = explode(',', $result['data']['DeviceModel']);
    $CarrierStatus = explode(',', $result['data']['CarrierStatus']);
    $ContractExpirationDate = explode(',', $result['data']['ContractExpirationDate']);
    $BillableCostCentre = explode(',', $result['data']['BillableCostCentre']);
    $losCostCentre = explode(',', $result['data']['LOSCostCentre']);
	$usercountry = $result['data']['WorkCountry'] ;

    $clean_service_types = array_filter(array_map('trim', $service_types), function ($value, $key) {
        return $value !== "" && trim($key) !== "";
    }, ARRAY_FILTER_USE_BOTH);

    $service_type_fst_index = array_keys($clean_service_types)[0];

    $api_res = $result['data'];

    $filteredData = array_intersect_key($api_res, array_flip(['DeviceModel', 'CarrierStatus', 'WirelessCarrier', 'ContractExpirationDate', 'LOSCostCentre']));
    

	//print_r($result['data']);
	
	/*$redirectUrlObj = [
		"Verizon" => "/product-category/cadmin/cadmin_upgrade_device/cadmin_verizon_upgrade/",
		"Verizon US" => "/product-category/cadmin/cadmin_upgrade_device/cadmin_verizon_upgrade/",
		"ATT (NEW) US"=>"/product-category/cadmin/cadmin_upgrade_device/cadmin_att_upgrade/",		
		"AT&T" => "/product-category/cadmin/cadmin_upgrade_device/cadmin_att_upgrade/",
		"Telus CA" => "/product-category/cadmin/cadmin_upgrade_device/telus_upgrade_device/",
		"Telus" => "product-category/cadmin/cadmin_upgrade_device/telus_upgrade_device/"
		]; */

	$redirectUrlObj = [
		"carrierName" => $filteredData['WirelessCarrier'],
			"Verizon" => "/product-category/upgrade_device/verizon_upgrade_device/",
			"Verizon US" => "/product-category/upgrade_device/verizon_upgrade_device/",
			"ATT (NEW) US"=>"/product-category/upgrade_device/att_upgrade_device/",		
			"AT&T" => "/product-category/upgrade_device/att_upgrade_device/",
			"changeToAtt" => "/product-category/change_carrier/att_change_carrier/",
			"changeToVerizon" => "/product-category/change_carrier/verizon_change_carrier/" ,
			
	];

	// $portRedirectUrlObj = [
	// 	"Verizon" => "/product-category/cadmin/cadmin_port/cadmin_verizon_port/",
	// 	"Verizon US" => "/product-category/cadmin/cadmin_port/cadmin_verizon_port/",
	// 	"Rogers Wireless" => "/product-category/cadmin/cadmin_port/rogers_port/",
	// 	"Rogers" => "/product-category/cadmin/cadmin_port/rogers_port/",
	// 	"Rogers CA" => "/product-category/cadmin/cadmin_port/rogers_port/",
	// 	"AT&T" => "/product-category/cadmin/cadmin_port/cadmin_att_port/",
	// 	"FirstNet (NEW) US" => "/product-category/cadmin/cadmin_port/cadmin_att_port/",
	// ];
?>

<div class="new-device-popup custom-modal-main" >
        <div class="custom-modal-inner">        
        <div class="close-btn">X</div>
            <div class="custom-modal-wrap">
				<div class="divopt">
					<h2 style="text-align:center;">Who are you ordering for?</h2>
					<input type="hidden" name="categoryId" class="categoryId" value="300"/>
					<div class="orderopt" style="display: flex;flex-wrap: wrap;justify-content: center; gap: 50px; margin-bottom:20px">
						<div class="form-check">
							<input class="form-check-input orderfor" type="radio" name="order_for_new" id="orderopt1" value="self" checked="checked" >
							<label class="form-check-label" for="orderopt1">
								Myself
							</label>
							</div>

							<div class="form-check">
							<input class="form-check-input orderfor" type="radio" name="order_for_new" id="orderopt2" value="other">
							<label class="form-check-label" for="orderopt2">
								Someone Else
							</label>
							</div>
							
					</div>
					<div>
						<div class="Selfblock" >
							<div class="infoinnerdiv">
                                <span> Your ID:</span>
                                <input class="myemail" type="text" name="email" value="<?php echo $result['data']['EmployeeId'];?>" readonly="readonly">
								<input type="hidden" name="userRole" value="<?php echo $urole;?>">
								<input type="hidden" name="userCountry" value="<?php echo $usercountry;?>" >
                            </div>
						</div>
						<div class="otherblock" style="display:none">
							<div class="infoinnerdiv">
                                <span> Please enter the ID of the employee you wish to order on behalf of:​</span>
                                <input class="otheremail" type="text" name="otheremail_new" value="" >

								<div class="botbottom" style = "text-align:center; margin-bottom:30px"> 
									<input type="submit" class="button otherlookup" value="Lookup" /> 	
								</div>
                            </div>
						</div>
					</div>

				</div>	

                <div class="pop-up-content-wrap">
                  


                </div>
            </div>  
        </div>  
        <div class="bg-overlay"></div>
</div>
<!--upgrade req-->
<div class="upgrade-device-popup custom-modal-main" >
		<input type="hidden" id="redirectUrlsObj" value="<?php echo htmlspecialchars(json_encode($redirectUrlObj), ENT_QUOTES, 'UTF-8'); ?>">
		<?php
		if ( is_user_logged_in() ) {
    $current_user = wp_get_current_user();
    $user_roles   = $current_user->roles;
    $role_slug    = !empty( $user_roles ) ? $user_roles[0] : '';

    if ( $role_slug ) {
        global $wp_roles;
        // Translate the slug to the actual display name
        $role_name = isset( $wp_roles->roles[$role_slug]['name'] ) ? $wp_roles->roles[$role_slug]['name'] : $role_slug;
        
        //echo 'Your role is: ' . esc_html( translate_user_role( $role_name ) );
    }
}
		?>
		<input type="hidden" id="userRole" value="<?php echo $role_name; ?>">
        <div class="custom-modal-inner">        
        <div class="close-btn">X</div>
            <div class="custom-modal-wrap">


				<div style='text-align:center; color:#005293; '>
					 
					<h2 style='text-align:center; color:#005293;'>Who are you ordering for?</h2>
					
					<div class="radio-button-container" style="display: flex;flex-wrap: wrap;justify-content: center; gap: 50px; margin-bottom:20px">
						<div class="radio-button">
							<input type="radio" id="upgrade_myself" name="upgrade_order_for" checked="checked" value="myself" data-role="client_admin"
							data-user-email="<?php echo $uemail; ?>">
							<label for="upgrade_myself">Myself</label>
						</div>
						<div class="radio-button">
							<input type="radio" id="upgrade_someone_else" name="upgrade_order_for" value="someone_else"  data-role="client_admin" 
							data-user-email="">
							<label for="upgrade_someone_else">Someone else</label>
						</div>
					</div>

				</div>
				
				<div style='text-align:center; color:#005293;' class="new-device-email-sec">
					<div id='upgrade_user_email_sec' style='display:block; margin-top:10px;'>
						<label for='upgrade-user-email' style='display:none;'>Your email:</label>
						<input type='hidden' id='upgrade-user-email' name='upgrade-user-email' 
						value='<?php echo $uemail?>' readonly style='width:100%; margin-right:10px;'>
					</div>
					<div id='upgrade_emp_email_sec' style='display:none; margin-top:10px;'>
						<label for='upgrade_emp_email' style="padding:0">Please enter the ID of the employee you wish to order on behalf of:</label>
						<!-- input field for another employee email -->
						<input type='email' id='upgrade_emp_email' name='upgrade_emp_email' 
                        placeholder='Enter another employee id' style='width:100%;'>
						
						<div class="botbottom" style = "text-align:center; margin:0"> 	
							<button id='upgrade_continue_button' data-term="625"  class="button updnextbutton"
								data-role="client_admin" data-carrier-segment=""
								style='margin:10px 0 10px 10px;'>Lookup</button>
						</div>	
					</div>

					<!-- <h2 style='text-align:center; color:#005293; '>Select Current Wireless Mobile Number</h2> -->
				</div>
                <div class="pop-up-content-wrap upgrade-device-content">
                  


                </div>
            </div>  
        </div>  
        <div class="bg-overlay"></div>
</div>
<!--port modal-->
<div class="port-personal-popup custom-modal-main" >
        <div class="custom-modal-inner">        
        <div class="close-btn">X</div>
            <div class="custom-modal-wrap">
				<div class="divopt">
					<h2>Who are you ordering for?</h2>
					<input type="hidden" name="categoryIdPort" class="categoryIdPort" value="605"/>
					<div class="orderopt" style="display: flex;flex-wrap: wrap;justify-content: center; gap: 50px; margin-bottom:20px">
						<div class="form-check">
							<input class="form-check-input orderfor" type="radio" name="order_for_port" id="orderopt1_port" value="self" checked="checked" >
							<label class="form-check-label" for="orderopt1">
								Myself
							</label>
							</div>

							 <div class="form-check">
							<input class="form-check-input orderfor" type="radio" name="order_for_port" id="orderopt2" value="other">
							<label class="form-check-label" for="orderopt2">
								Someone Else
							</label>
							</div>
							 
					</div>
					<div>
						<div class="Selfblock" >
							<div class="infoinnerdiv">
                                <span> Your ID:</span>
                                <input class="myemailport" type="text" name="myemailport" value="<?php echo $result['data']['EmployeeId'];?>" readonly="readonly">
								<input type="hidden" name="userRole" value="<?php echo $urole;?>">
								<input type="hidden" name="userCountry" value="<?php echo $usercountry;?>" >
                            </div>
						</div>
						<div class="otherblock" style="display:none">
							<div class="infoinnerdiv">
                                <span> Please enter the ID of the employee you wish to order on behalf of:​</span>
                                <input class="otheremailport" type="text" name="otheremailport" value="" >

								<div class="botbottom" style = "text-align:center; margin-bottom:30px"> 
									<input type="submit" class="button otherlookupport" value="Lookup" /> 	
								</div>
                            </div>
						</div>
					</div>

				</div>	

                <div class="pop-up-content-wrap">
                  


                </div>
            </div>  
        </div>  
        <div class="bg-overlay"></div>
</div>
<!--change carrier -->
<div class="change-carrier-popup  custom-modal-main" >
        <input type="hidden" id="redirectUrlsObj" value="<?php echo htmlspecialchars(json_encode($redirectUrlObj), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="custom-modal-inner">        
        <div class="close-btn">X</div>
            <div class="custom-modal-wrap">


				<div style='text-align:center; color:#005293; '>
					 
					<h2 style='text-align:center; color:#005293;'>Who are you ordering for?</h2>
					
					<div class="radio-button-container" style="display: flex;flex-wrap: wrap;justify-content: center; gap: 50px; margin-bottom:20px">
						<div class="radio-button">
							<input type="radio" id="change_myself" name="change_order_for" checked="checked" value="change_myself" data-role="client_admin"
							data-user-email="<?php echo $uemail; ?>">
							<label for="change_myself">Myself</label>
						</div>
						<div class="radio-button">
							<input type="radio" id="change_someone_else" name="change_order_for" value="change_someone_else"  data-role="client_admin" 
							data-user-email="">
							<label for="change_someone_else">Someone else</label>
						</div>
					</div>

				</div>
				
				<div style='text-align:center; color:#005293;' class="new-device-email-sec">
					<div id='change_user_email_sec' style='display:block; margin-top:10px;'>
						<label for='change-user-email' style=''>Your employee Id:</label>
						<input type='text' id='change-user-email' name='change-user-email' 
						value='<?php echo $result['data']['EmployeeId'];?>' readonly style='width:100%; margin-right:10px;'>
					</div>
					<div id='change_emp_email_sec' style='display:none; margin-top:10px;'>
						<label for='change_emp_email' style="padding:0">Please enter the employee Id of the employee you wish to order on behalf of:</label>
						<!-- input field for another employee email -->
						<input type='email' id='change_emp_email' name='change_emp_email' 
                        placeholder='Enter another employee id' style='width:100%;'>
						
						<div class="botbottom" style = "text-align:center; margin:0"> 	
							<button id='change_continue_button' data-term="625"  class="button changenextbutton"
								data-role="client_admin" data-carrier-segment=""
								style='margin:10px 0 10px 10px;'>Lookup</button>
						</div>	
					</div>

					<!-- <h2 style='text-align:center; color:#005293; '>Select Current Wireless Mobile Number</h2> -->
				</div>
                <div class="pop-up-content-wrap change-carrier-content">
                  


                </div>
            </div>  
        </div>  
        <div class="bg-overlay"></div>
</div>


<div class="accountServices">
	<h2>Account Services</h2>
	<ul>
		<?php 

		$current_user = wp_get_current_user();
		$user_name = $current_user->display_name;
		// Get the user's first name, last name, and email
		$first_name = $current_user->first_name;
		$last_name = $current_user->last_name;
		$email = $current_user->user_email;


		$newDevice = get_field('new_device');
		$upgrade_existing_device = get_field('upgrade_existing_device');
		$newDevice = $newDevice?$newDevice:"#";
		$upgrade_existing_device = $upgrade_existing_device?$upgrade_existing_device:"#";



		$new_device_cat="/product-category/employee/employee_new_device/";
		$upgrade_device_cat="/product-category/employee/employee_upgrade_device/telus_upgrade_device-employee_upgrade_device";
		$port_to_car_cat="/product/change-carriers";
		$accessories_link="/product/accessories";
		
			
			
			
	
		//if($newDevice){
			?>

			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">
				<a itemprop="url" href="/employee-eligibility-lookup/" target="_self">
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#F14023">
				<i class="edgtf-icon-et-line icon-search edgtf-icon-element" style="color: #F14023;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px;line-height: 19px;">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a itemprop="url" href="/employee-eligibility-lookup/" target="_self">
				<span class="edgtf-iwt-title-text">Lookup Employee My Device Information </span>
				</a>
				</p>
				</div>
				</div>
			</li>


			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">

				
				<a class="new-device" itemprop="url" href="#" target="_self" data-term="300">
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#F14023">
				<i class="edgtf-icon-et-line icon-phone edgtf-icon-element" style="color: #F14023;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px;line-height: 19px;">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a class="new-device" itemprop="url" href="#" target="_self" data-term="300">
				
				<span class="edgtf-iwt-title-text">New Device /</span><span class="edgtf-iwt-title-text"> New Service </span>
				</a>
				</p>
				</div>
				</div>
			</li>

			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">
				<?php
				$upgrade_link = '<a class="upgrade-device" itemprop="url" href="#" target="_self" 
					 data-role="client_admin" data-term="302" data-carrier-redirect="'.htmlspecialchars(json_encode($redirectUrlObj), ENT_QUOTES, 'UTF-8').'"
					 data-user-email="'.$email.'" data-country="'.$usercountry.'">';

				echo $upgrade_link;
				?>
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#F14023">
					<i class="edgtf-icon-et-line icon-mobile edgtf-icon-element" style="color: #F14023;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px;line-height: 19px;">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<?php echo $upgrade_link;?>
				<span class="edgtf-iwt-title-text">Upgrade / Replace Device</span>
				</a>
				</p>
				</div>
				</div>
			</li>
			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">

				
				<a class="port-personal" itemprop="url" href="#" target="_self" data-term="605">
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#F14023">
				<i class="edgtf-icon-et-line icon-briefcase edgtf-icon-element" style="color: #F14023;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px;line-height: 19px;">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a class="port-personal" itemprop="url" href="#" target="_self" data-term="605">
				
				<span class="edgtf-iwt-title-text">Port My Personal Number to Paylocity</span>
				</a>
				</p>
				</div>
				</div>
			</li>

			


			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">
				<a class="change-carrier" itemprop="url" href="#" target="_self" data-term="608" data-user-email="<?php echo $uemail; ?>" data-country="'.$usercountry.'">
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#F14023">
				<i class="edgtf-icon-et-line icon-rss edgtf-icon-element" style="color: #F14023;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px;line-height: 19px;">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a class="change-carrier" itemprop="url" href="#" target="_self" data-term="608" data-user-email="<?php echo $uemail; ?>" data-country="'.$usercountry.'">
				<span class="edgtf-iwt-title-text">Change Corporate Carrier</span>
				</a>
				</p>
				</div>
				</div>
			</li>

		<!--	<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon">
				<a itemprop="url" href="/service-request/" target="_self">
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#F14023">
				<i class="edgtf-icon-et-line icon-tools-2 edgtf-icon-element" style="color: #F14023;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content" style="padding-top: 7px;line-height: 19px;">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a itemprop="url" href="/service-request/" target="_self">
				<span class="edgtf-iwt-title-text">Service Request</span>
				</a>
				</p>
				</div>
				</div>
			</li>


			<li>
				<div class="edgtf-iwt clearfix edgtf-iwt-icon-top edgtf-iwt-icon-medium edgtf-iwt-center edgtf-iwt-underline">
				<div class="edgtf-iwt-icon reporting2" >
				<a href="https://pp-prod.ezwim.com/ords/f?p=101:41:616709308883805::NO" >
				<span class="edgtf-icon-shortcode edgtf-normal" data-color="#F14023">
					<i class="edgtf-icon-et-line icon-wallet edgtf-icon-element" style="color: #F14023;font-size:35px"></i>
				</span>
				</a>
				</div>
				<div class="edgtf-iwt-line" style="background-color: #666666"></div>
				<div class="edgtf-iwt-content reporting2" style="padding-top: 7px;line-height: 19px;">
				<p class="edgtf-iwt-title" style="margin-top: 17px">
				<a href="https://pp-prod.ezwim.com/ords/f?p=101:41:616709308883805::NO">
				<span class="edgtf-iwt-title-text">Billing</span>
				</a>
				</p>
				</div>
				</div>
			</li> -->







		


	
	</ul>
</div>
<div class="clearfix"></div>