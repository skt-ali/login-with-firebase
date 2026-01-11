<?php

  if (!empty($_POST)) {
     if(isset($_POST['wp12441fc_form'])){
      $wp12441sk_firebase_ApiKey=$_POST['wp12441fc_ApiKey'];
      $wp12441sk_firebase_AuthDomain=$_POST['wp12441fc_AuthDomain'];
      $wp12441sk_firebase_DatabaseURL=$_POST['wp12441fc_DatabaseURL'];
      $wp12441sk_firebase_ProjectId=$_POST['wp12441fc_ProjectId'];
      $wp12441sk_firebase_StorageBucket=$_POST['wp12441fc_StorageBucket'];
      $wp12441sk_firebase_MessagingSenderId=$_POST['wp12441fc_MessagingSenderId'];
      $wp12441sk_firebase_MessagingSenderId=$_POST['wp12441fc_MessagingSenderId'];
      $wp12441sk_firebase_AppId=$_POST['wp12441fc_AppId'];
      $wp12441sk_firebase_MeasurementId=$_POST['wp12441fc_MeasurementId'];

      if(get_option('wp12441fc_ApiKey') || get_option('wp12441fc_ApiKey')==''){
         update_option('wp12441fc_ApiKey',$wp12441sk_firebase_ApiKey);
      }else{
        add_option('wp12441fc_ApiKey',$wp12441sk_firebase_ApiKey);
      }

      if(get_option('wp12441fc_AuthDomain') || get_option('wp12441fc_AuthDomain')==''){
        update_option('wp12441fc_AuthDomain',$wp12441sk_firebase_AuthDomain);
        }else{
        add_option('wp12441fc_AuthDomain',$wp12441sk_firebase_AuthDomain);
      }

      if(get_option('wp12441fc_DatabaseURL') || get_option('wp12441fc_DatabaseURL')==''){
        update_option('wp12441fc_DatabaseURL',$wp12441sk_firebase_DatabaseURL);
      }else{
        add_option('wp12441fc_DatabaseURL',$wp12441sk_firebase_DatabaseURL);
      }

      if(get_option('wp12441fc_ProjectId') || get_option('wp12441fc_ProjectId')==''){
        update_option('wp12441fc_ProjectId',$wp12441sk_firebase_ProjectId);
      }else{
        add_option('wp12441fc_ProjectId',$wp12441sk_firebase_ProjectId);

      }

      if(get_option('wp12441fc_StorageBucket') || get_option('wp12441fc_StorageBucket')==''){
       update_option('wp12441fc_StorageBucket',$wp12441sk_firebase_StorageBucket);
       }else{
         add_option('wp12441fc_StorageBucket',$wp12441sk_firebase_StorageBucket);
      }

      if(get_option('wp12441fc_MessagingSenderId') || get_option('wp12441fc_MessagingSenderId')==''){
        update_option('wp12441fc_MessagingSenderId',$wp12441sk_firebase_MessagingSenderId);
      }else{
        add_option('wp12441fc_MessagingSenderId',$wp12441sk_firebase_MessagingSenderId);
      }

      if(get_option('wp12441fc_AppId') || get_option('wp12441fc_AppId')==''){
        update_option('wp12441fc_AppId',$wp12441sk_firebase_AppId);
      }else{
        add_option('wp12441fc_AppId',$wp12441sk_firebase_AppId);
      }

      if(get_option('wp12441fc_MeasurementId') || get_option('wp12441fc_MeasurementId')==''){
        update_option('wp12441fc_MeasurementId',$wp12441sk_firebase_MeasurementId);
      }else{
        add_option('wp12441fc_MeasurementId',$wp12441sk_firebase_MeasurementId);
      }
    }
    if(isset($_POST['wp12441fc_provider_submit'])){
      if(isset($_POST['wp12441fc_provider'])){
        $wp12441fc_provider=$_POST['wp12441fc_provider'];
      }else{
        $wp12441fc_provider="";
      }
     
      // --------- Phone Option -----------------
      if(get_option('wp12441fc_provider') || get_option('wp12441fc_provider')==''){
        update_option('wp12441fc_provider',$wp12441fc_provider);
      }else{
        add_option('wp12441fc_provider',$wp12441fc_provider);

      }
    }


}

$options=get_option('wp12441fc_provider');

  //we check if the page is visited by click on the tabs or on the menu button.
  //then we get the active tab.
  $active_tab = "api-configuraion";
  if(isset($_GET["tab"]))
  {
      if($_GET["tab"] == "api-configuraion")
      {
          $active_tab = "api-configuraion";
      }
      else
      {
          $active_tab = "providers-options";
      }
  }
  $active_page=$_GET["page"];
?>
<style>
   label{font-size: 15px;}
    input{font-size: 14px;width:50%;}
    select{font-size: 14px;width:20%;}
    table{border-spacing: 0px 20px;width:100%;margin-left: 100px;}
    th{text-align: left;width: 30%;}
    #wp12441fc_provider_submit{width: 20%;}
  </style>
<div class="wrap">
  <h1> Firebase Authentication Setup</h1>
  <!-- wordpress tabs. -->
<h2 class="nav-tab-wrapper">
    <!-- when tab buttons are clicked we jump back to the same page but with a new parameter that represents the clicked tab. accordingly we make it active -->
    <a href="?page=<?=$active_page?>&tab=api-configuraion" class="nav-tab <?php if($active_tab == 'api-configuraion'){echo 'nav-tab-active';} ?> "><?php _e('API Configuration', ' '); ?></a>
    <a href="?page=<?=$active_page?>&tab=providers-options" class="nav-tab <?php if($active_tab == 'providers-options'){echo 'nav-tab-active';} ?>"><?php _e('Providers Options', ' '); ?></a>
</h2>

<?php 
if(isset($_GET["tab"]) &&$active_tab != "api-configuraion"){
  if($_GET["tab"] == "providers-options"){
?>
<form method="POST">
    <table style="width:50%">
      <tr>
        <th><label for="wp12441fc_provider_phone">Phone</label></th>
          <td>
            <select name="wp12441fc_provider[phone]">
                <option value="0" <?php selected(isset($options['phone'])?$options['phone']:'', 0 ); ?>>No</option>
                <option value="1" <?php selected(isset($options['phone'])?$options['phone']:'', 1 ); ?>>Yes</option>
            </select>            
          </td>
      </tr>
      <tr>
        <th><label for="wp12441fc_provider_google">Google</label></th>
          <td>
            <select name="wp12441fc_provider[google]">
                <option value="0" <?php selected(isset($options['google'])?$options['google']:'', 0 ); ?>>No</option>
                 <option value="1" <?php selected(isset($options['google'])?$options['google']:'', 1 ); ?>>Yes</option>
            </select>
          </td> 
         </tr>
      <tr>
        <th><label for="wp12441fc_provider_facebook">Facebook</label></th>
        <td>
          <select name="wp12441fc_provider[facebook]">
                <option value="0" <?php selected( isset($options['facebook'])?$options['facebook']:'', 0 ); ?>>No</option>
                <option value="1" <?php selected(isset($options['facebook'])?$options['facebook']:'', 1 ); ?>>Yes</option>
            </select>
        </td>
      </tr>
     <tr >
      <td style="padding-top:20px;" colspan="2"><?php submit_button( __( 'Save Changes' ), 'primary', 'wp12441fc_provider_submit' );?></td>
  </tr>
  </table>
  </form>
<?php 
}
?>
<?php }elseif($active_tab == "api-configuraion"){?>
   <form method="POST">
    <table>
      <tr>
        <th><label for="wp12441fc_ApiKey">API Key</label></th>
          <td><input type="text" id="wp12441fc_ApiKey" name="wp12441fc_ApiKey" value="<?php echo get_option('wp12441fc_ApiKey');?>" > </td>
      </tr>
      <tr>
        <th><label for="wp12441fc_AuthDomain">Authentication Domain</label></th>
        <td><input type="text" id="wp12441fc_AuthDomain" name="wp12441fc_AuthDomain" value="<?php echo get_option('wp12441fc_AuthDomain');?>" ></td>
      </tr>
      <tr>
        <th><label for="wp12441fc_DatabaseURL"> Database URL </label></th>
        <td><input type="text" id="wp12441fc_DatabaseURL" name="wp12441fc_DatabaseURL" value="<?php echo get_option('wp12441fc_DatabaseURL');?>"></td>
      </tr>
      <tr>
        <th><label for="wp12441fc_ProjectId"> Project Id</label></th>
        <td><input type="text" id="wp12441fc_ProjectId" name="wp12441fc_ProjectId" value="<?php echo get_option('wp12441fc_ProjectId');?>" ></td>
    </tr>
    <tr>
        <th><label for="wp12441fc_StorageBucket">Storage Bucket</label></th>
        <td><input type="text" id="wp12441fc_StorageBucket" name="wp12441fc_StorageBucket" value="<?php echo get_option('wp12441fc_StorageBucket');?>" ></td>
    </tr>
    <tr>
        <th><label for="wp12441fc_MessagingSenderId">Messaging Sender Id</label></th>
        <td><input type="text" id="wp12441fc_MessagingSenderId" name="wp12441fc_MessagingSenderId" value="<?php echo get_option('wp12441fc_MessagingSenderId');?>" ></td>
    </tr>
    <tr>
        <th><label for="wp12441fc_AppId">App Id</label></th>
        <td><input type="text" id="wp12441fc_AppId" name="wp12441fc_AppId" value="<?php echo get_option('wp12441fc_AppId');?>" ></td>
    </tr>
    <tr>
        <th><label for="wp12441fc_MeasurementId">Measurement Id</label></th>
        <td><input type="text" id="wp12441fc_MeasurementId" name="wp12441fc_MeasurementId" value="<?php echo get_option('wp12441fc_MeasurementId');?>" ></td>
    </tr>
    <tr >
      <td style="padding-top:20px;"><?php submit_button( __( 'Save Changes' ), 'primary', 'wp12441fc_form' );?>
      </td>
    </tr>
  </table>
  </form>
</div>
<?php  
}
?>

