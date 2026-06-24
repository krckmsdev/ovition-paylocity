<?php 
/*
*Template Name: SSO Login
*/
$email = sanitize_email(base64_decode($_GET['email']));
$sso_verify = sanitize_text_field(rawurldecode($_GET['sso_verify']));
// Verify the nonce
//if (!wp_check_password($email, $sso_verify)) {

//exit;
if (!empty($email)) {
    // Get the user by email
    $user = get_user_by('email', $email);

    if ($user) {

        if (get_user_meta($user->ID, 'password_hash', true) == $sso_verify) {
            // Log the user in
            wp_set_current_user($user->ID);
            wp_set_auth_cookie($user->ID);
            do_action('wp_login', $user->user_login, $user);
            update_user_meta($user->ID, 'password_hash', '');
           ?>
           <script>
            setTimeout(() => {
                window.location.href = '/my-account';
            }, 1000);

            </script>
           <?php
            //sleep(2); // Delay for 2 seconds
            //wp_redirect('/my-account');
           // exit;
          
        }
    }
}
?>
