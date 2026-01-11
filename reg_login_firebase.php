<?php

// User Register

function wp12441sk_reg_new_user() {
 
  // Post values
    
         $username = $_POST['username'];
   
 
    /**
     * IMPORTANT: You should make server side validation here!
     *
     */
 
    $userdata = array(
        'user_login' => $username,
        'user_pass'  => '',
        'user_email' => '',
        'first_name' => '',
        'nickname'   => '',
    );
 
    $user_id = wp_insert_user( $userdata ) ;
 
    // Return
    if( !is_wp_error($user_id) ) {
        echo $user_id;
    } else {
        $user = get_user_by('login',$username);
        echo $user->ID;
    }
  die();
 
}
 
add_action('wp_ajax_wp12441sk_reg_new_user', 'wp12441sk_reg_new_user');
add_action('wp_ajax_nopriv_wp12441sk_reg_new_user', 'wp12441sk_reg_new_user');


function wp12441sk_username_login(){
// Automatic login //
$user_id = $_POST['user_id'];
$user = get_user_by('id', $user_id);
 // Redirect URL //
    if ( !is_wp_error( $user ) )
    {
        wp_clear_auth_cookie();
        wp_set_current_user ( $user->ID );
        wp_set_auth_cookie  ( $user->ID );

        $redirect_to = user_admin_url();
       
        echo true;
         exit();
    } else {
        echo false;
        exit();
    }
 exit();
}
add_action('wp_ajax_wp12441sk_username_login','wp12441sk_username_login');
add_action('wp_ajax_nopriv_wp12441sk_username_login','wp12441sk_username_login');
