<?php
    function transfer_to_corporate()
    {
        global $product;
        $current_user = wp_get_current_user();
        $user_name = $current_user->display_name;
        $first_name = $current_user->first_name;
        $last_name = $current_user->last_name;
        $uemail = $current_user->user_email;
        $result = lookup_api(['EmailAddress' => $uemail, "PhoneNumber" => "", "IsPhonenumber" => 0]);

        // $result = json_decode($result,true);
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

        <input type="hidden" id="proSku" value="<?php echo $product->get_sku() ?>">
        <input type="hidden" id="proName" value="<?php echo trim($product_name[1]); ?>">

        <span>Email Address:</span>

        <input type="email" name="uemail" id="uemail" value="<?php echo $uemail; ?>" />

        <p>*Ordering on behalf of someone? Enter email address of new device owner and <a class="employee-details"
                href="javascript:void(0)" style="font-weight: bold; color: #005293;">click HERE </a> to update the user
            information.</p>


        <p style="color:red; font-weight: bold; display: none;" class="showUpgradeRequest" >

        Unable to find information for the email address entered, we can not proceed with this request.
        </p>

        <?php if ($product->get_sku() == "transfer-corporate-to-personal") { ?>
            <p>*Please confirm the subscription number that you would like to transfer to your personal account.</p>
        <?php } ?>

        <div class="accordion_container">
            <div class="accordion_head">Additional Owner Information<span class="plusminus">+</span></div>
            <div class="accordion_body_">
                <span>First Name: </span><input type="text" name="fname" readonly
                    value="<?php echo $result['data']['FirstName']; ?>" />
                <span>Last Name:</span><input type="text" name="lname" readonly
                    value="<?php echo $result['data']['LastName']; ?>" />
                <span>Cost Centre:</span><input type="text" name="current_cost_centre" readonly
                    value="<?php echo $result['data']['CostCentre']; ?>" />
            </div>
        </div>

        <div class="accordion_container">
            <div class="accordion_head">Manager Information<span class="plusminus">+</span></div>
            <div class="accordion_body">
                <span>Manager First Name: </span><input type="text" name="manager_fname" readonly value="<?php echo $result['data']['ManagerFirstName'] ;?>"/>
                <span>Manager Last Name:</span><input type="text" name="manager_lname" readonly value= "<?php echo  $result['data']['ManagerLastName'] ;?>"/>
                <span>Manager Email Address:</span><input type="text" name="manager_email" readonly value= "<?php echo  $result['data']['ManagerEmailId'] ;?>"/>

            
                
            </div>
        </div>

       

       
        

<?php
    }


    
?>