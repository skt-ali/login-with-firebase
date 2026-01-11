<?php
/**
 * Register with hook 'wp_enqueue_scripts', which can be used for front end CSS and JavaScript
 */
add_action( 'wp_enqueue_scripts', 'wp12441sk_add_my_style_and_script',11 );

/**
 * Enqueue plugin style-file
 */
function wp12441sk_add_my_style_and_script($hook) {
    // Respects SSL, Style.css is relative to the current file
    // Css
    wp_register_style( 'wp12441sk-style', plugins_url('css/style.css', __FILE__) );
    wp_enqueue_style( 'wp12441sk-style' );
    // Js
    wp_register_script( 'wp12441sk-script', plugins_url('js/custom.js', __FILE__) );
    wp_enqueue_script( 'wp12441sk-script' );
    wp_register_script( 'wp12441sk-firebase-app', plugins_url('firebase/firebase-app.js', __FILE__) );
    wp_enqueue_script( 'wp12441sk-firebase-app' );
    wp_register_script( 'wp12441sk-firebase-auth', plugins_url('firebase/firebase-auth.js', __FILE__) );
    wp_enqueue_script( 'wp12441sk-firebase-auth' );
}

// intl-tel-input
function intl_tel_add_static_files(){
	$min='.min';
	if( defined('SCRIPT_DEBUG') && SCRIPT_DEBUG ) {
		$min='';
	}
  
    wp_enqueue_script( 'wp12441sk-intl-tel-lib-js', lOGIN_WITH_FIREBASE_VENDOR_URL . 'intl-tel-input/js/intlTelInput.js',array( 'jquery' ));
    wp_enqueue_style( 'wp12441sk-intl-tel-css', lOGIN_WITH_FIREBASE_VENDOR_URL . 'intl-tel-input/css/intlTelInput'. $min .'.css' ,);
    wp_enqueue_script( 'wp12441sk-intl-tel-js', lOGIN_WITH_FIREBASE_VENDOR_URL . 'intl-tel-input/js/utils.js' );
} 
add_action( 'wp_enqueue_scripts','intl_tel_add_static_files');




function wp12441sk_aditional_script(){
    echo '
        <script>
        jQuery(document).ready(function($) {

          $("#phone").intlTelInput({
            initialCountry: "in",
            separateDialCode: true ,
             hiddenInput: "full_number",
            });
        });

        function loader_url(){
            var url="'.lOGIN_WITH_FIREBASE_URL.'/spinner.gif";
            return url;
        }
        function wp12441sk_admin_url(){
            var url="'.admin_url("admin-ajax.php").'";
            return url;
        }

        // For Firebase JS SDK v7.20.0 and later, measurementId is optional
        const wp12441sk_firebaseConfig = {
          apiKey: "'.get_option('wp12441fc_ApiKey').'",
          authDomain: "'.get_option('wp12441fc_AuthDomain').'",
          databaseURL: "'.get_option('wp12441fc_DatabaseURL').'",
          projectId: "'.get_option('wp12441fc_ProjectId').'",
          storageBucket: "'.get_option('wp12441fc_StorageBucket').'",
          messagingSenderId: "'.get_option('wp12441fc_MessagingSenderId').'",
          appId: "'.get_option('wp12441fc_AppId').'",
          measurementId: "'.get_option('wp12441fc_MeasurementId').'"
        };

        firebase.initializeApp(wp12441sk_firebaseConfig);
        </script>
    ';
}

add_action('wp_footer','wp12441sk_aditional_script');