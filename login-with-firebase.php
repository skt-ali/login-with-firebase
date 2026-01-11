<?php
/**
* Plugin Name: OTP Generator
* Plugin URI: 
* Description: Plugin To  Generate OTP
* Version: 1.0
* Author: 
* Author URI: 
**/ 
/**
 * Exit if file is open directly
 */

if (!defined('ABSPATH')) {
    exit;
}

if ( !function_exists( 'add_action' ) ) {
    echo 'Hi there!  I\'m just a plugin, not much I can do when called directly.';
    exit;
}

define( 'lOGIN_WITH_FIREBASE_VERSION', '1.0' );
define( 'lOGIN_WITH_FIREBASE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define('lOGIN_WITH_FIREBASE_PLUGIN_NAME', plugin_basename(dirname(__FILE__)));
define('lOGIN_WITH_FIREBASE_URL', plugin_dir_url(__FILE__));
define('lOGIN_WITH_FIREBASE_VENDOR_DIR', lOGIN_WITH_FIREBASE_PLUGIN_DIR . 'vendor/');
define('lOGIN_WITH_FIREBASE_VENDOR_URL', lOGIN_WITH_FIREBASE_URL . 'vendor/');

/**
 * -------------- CSS and JavaScript ----------
 */

require_once( lOGIN_WITH_FIREBASE_PLUGIN_DIR . 'script_and_style.php' );

add_action('admin_menu', 'wp12441sk_add_Admin_Link');
function wp12441sk_add_Admin_Link(){
    add_menu_page(
        'Configuration Firebase',
        'Login with Firebase',
        'manage_options',
        'login-with-firebase',
        'login_with_firebase_output'
    );
}

function login_with_firebase_output(){
   require_once( lOGIN_WITH_FIREBASE_PLUGIN_DIR . 'firebase_config.php' );
}



// Add Buttons

 require_once( lOGIN_WITH_FIREBASE_PLUGIN_DIR . 'login_buttons.php' );


 // Register/login function file

 require_once( lOGIN_WITH_FIREBASE_PLUGIN_DIR . 'reg_login_firebase.php' );
