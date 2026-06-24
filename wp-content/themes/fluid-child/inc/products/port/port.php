<?php 

function port_device() {
        
    
        global $product;
        $current_user = wp_get_current_user();
		$user_name = $current_user->display_name;
		$first_name = $current_user->first_name;
		$last_name = $current_user->last_name;
		$uemail = $current_user->user_email;


        // if(isset($_SESSION['order_for_other']) && !empty($_SESSION['order_for_other'])){
        //     $uemail = $_SESSION['order_for_other'];
        // }
        // //echo $uemail;
		//$result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
        //$result = json_decode($result,true);

       /* $accessory_options = accessory_options([
            "Carrier" =>"Rogers Wireless",
            "DeviceModel" => "Apple iPhone SE (2022)"
        ]
        );*/


         if(isset($_SESSION['order_for_other']) && !empty($_SESSION['order_for_other'])){
            $empId = $_SESSION['order_for_other'];
           $result = lookup_api(['EmailAddress' => "", "PhoneNumber" => "", "UserId" =>  $empId]);
        }else{
            $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "UserId" => ""]);
        }
       



        //$accessory_options = accessory_options([]);
		// echo '<pre>';
		// print_r($accessory_options);
		// echo '</pre>';


?>

<div>
    <h4>Device Owner Information Section:</h4>

    <?php 
    wp_nonce_field('emp_nonce', 'emp_nonce_field'); 

    // Split the string by '–'
    $product_name = explode(' ', trim($product->get_name()));
	$product_name = explode($product_name[1], trim($product->get_name()));
    // Trim the result to remove any leading or trailing spaces
    

    //echo "@@@@@@@@@@@@@@".$product_name[1]; 
     
    
    
    ?>
    <input type = "hidden"  id="proSku" name="proSku" value ="<?php echo $product->get_sku()?>">
    <!-- <input type = "hidden"  id="proName" name="proName" value ="<?php //echo trim($product_name[1]);?>"> -->

    <input type = "hidden"  id="proName" name="proName" value ="<?php echo trim(get_field('device_name'));?>">
    <input type = "hidden"  id="request_type" name="request_type" value ="Iron Mountain: New Device / New Service">
    
    
    <!--<span>Email Address</span>
    <span class="wcpa_required_ast">*</span>
    <input type="email" name="uemail" id="uemail" value="<?php // echo $uemail; ?>" readonly  />-->

    <span>Employee Id</span>
    <span class="wcpa_required_ast">*</span>
    <input type="email" name="uid" id="uid" value="<?php echo $result['data']['EmployeeId']; ?>" readonly  />


   

    <?php /* if(!current_user_can( 'employee' )){ ?>
   
   <p>*Ordering on behalf of someone?  Enter email address of new device owner and <a class="employee-details" href="javascript:void(0)" style="font-weight: bold; color: #005293;">click HERE </a> to update the user information.</p>
   
   <?php } */ ?>
    

    <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest" >

    Unable to find information for the email address entered, we can not proceed with this request.
    </p>


    <div class="accordion_container">
        <div class="accordion_head">Additional Owner Information<span class="plusminus">+</span></div>
        <div class="accordion_body_">
            <span>First Name </span><span class="wcpa_required_ast">*</span><input type="text" name="fname" readonly value="<?php echo $result['data']['FirstName'] ;?>"/>
            <span>Last Name</span><span class="wcpa_required_ast">*</span><input type="text" name="lname" readonly value= "<?php echo  $result['data']['LastName'] ;?>"/>
            <span>Email Address</span><span class="wcpa_required_ast">*</span><input type="email" name="uemail" id="uemail" value="<?php  echo $result['data']['EmailAddress']; ?>" readonly  />
            <!--<span>Country</span><input type="text" name="country" readonly value= "<?php // echo  $result['data']['WorkCountry'] ;?>"/>-->
           <!-- <span>GL Code</span><input type="text" name="current_cost_centre" readonly value= "<?php //echo  $result['data']['CostCentre'] ;?>"/>-->
        </div>
    </div>

    <!--<div class="accordion_container">
        <div class="accordion_head">Manager Information<span class="plusminus">+</span></div>
        <div class="accordion_body">
            <span>Manager Name: </span><input type="text" name="manager_fname" readonly value="<?php //echo $result['data']['ManagerFirstName'].' '.$result['data']['ManagerLastName']; ?> "/>
            <span>Manager Email Address</span><input type="text" name="manager_email" readonly value= "<?php //echo  $result['data']['ManagerEmailId'] ;?>"/>
        </div>
    </div>-->
<?php
/*
    <span>Wireless Carrier</span>
    <span class="wcpa_required_ast">*</span>
    

    <?php if(current_user_can( 'client_admin' )){ ?>

       

        <select name="wirelessCarrier" id="wirelessCarrier" class="customselect">

                            <option value=" ">
                                 </option>
        </select>

    <?php } else {?>

        <input type="text" name="wirelessCarrier" id="wirelessCarrier" value="" />

    <?php } ?>
   
*/?>


       



                
                
                    

                    
                
</div>

<?php 
}

?>
