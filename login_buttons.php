<?php

$wp12441fc_providers_btn=get_option('wp12441fc_provider');

// woocommerce_login_form_end

if(isset($wp12441fc_providers_btn['phone'])&& $wp12441fc_providers_btn['phone']==1){

function action_woocommerce_after_customer_login_form() { 
   echo '<div class="wp12441sk-btn-div"><button type="button" class="button button-primary otp-btn" id="wp12441sk-myBtn">
     Continue with Phone
 </button></div>';
}    
add_action( 'woocommerce_after_customer_login_form', 'action_woocommerce_after_customer_login_form', 10, 1 ); 

// Modal 


function wp12441sk_add_modal(){
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
   echo '<div id="wp12441sk-myModal" class="wp12441sk-modal">';
    

   echo '
    <!-- Modal content -->
    <div class="wp12441sk-modal-box">
    <span class="wp12441sk-close-modal"><span></span></span>
    ';
    if ( has_custom_logo() ) {
        echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '">';
    } else {
        echo '<h1><center>'. get_bloginfo( 'name' ) .'</center></h1>';
    }
    echo '
        <div class="wp12441sk-modal-content">
            <h3 class="wp12441sk-otp-modal-title">Login With Mobile No.</h3>
            <p>Enter Mobile No. for send code on your Mobile</p>
            <form method="post" id="wp12441sk-otp-phone-form">
                <div class="wp12441sk-otp-phone-wrapper">
                    <input type="tel" name="user_phone" id="phone" class="wp12441sk-otp-phone-input"/>
                </div> 
                <div id="recaptcha-container" style="transform:scale(0.90);-webkit-transform:scale(0.90);transform-origin:0 0;-webkit-transform-origin:0 0;"></div>
                <div class="wp12441sk-otp-phone-wrapper">
                    <center><input type="submit" class="wp12441sk-otp-submit-btn" value="Sent OTP"></center>
                    <div class="clear-both"></div>
                </div>
            </form> 
        </div>
    </div>';
echo '</div>';
}
add_action( 'woocommerce_after_customer_login_form','wp12441sk_add_modal',10);

}

if(isset($wp12441fc_providers_btn['google'])&& $wp12441fc_providers_btn['google']==1){


	function wp8303sk_after_customer_login_form_google_btn() { 
   echo '<div class="wp12441sk-btn-div"><button type="button" class="button button-primary" id="wp8303sk-google-btn">
     Continue with Google
 </button></div>
 ';
echo '<div id="wp8303sk-myModal" class="wp12441sk-modal">
     </div>';
}   

add_action('woocommerce_after_customer_login_form','wp8303sk_after_customer_login_form_google_btn',12);

}

if(isset($wp12441fc_providers_btn['facebook'])&& $wp12441fc_providers_btn['facebook']==1){
function wp8303sk_after_customer_login_form_fb_btn() { 
   echo '<div class="wp12441sk-btn-div"><button type="button" class="button button-primary" id="wp8303sk-fb-btn">
     Continue with Facebook
 </button></div>
 ';
echo '<div id="wp12441sk-myModal" class="wp12441sk-modal">
     </div>';
} 

add_action('woocommerce_after_customer_login_form','wp8303sk_after_customer_login_form_fb_btn',12);

}