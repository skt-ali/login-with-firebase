jQuery(document).ready(function($) {
    var modal = document.getElementById('wp12441sk-myModal');

    // To apply the default browser preference instead of explicitly setting it.
    firebase.auth().useDeviceLanguage();


    // To Open Modal
    $('#wp12441sk-myBtn').on("click",function(e) {
         modal.style.display = "block";

        window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier('recaptcha-container', {
            'size': 'normal',
            'callback': (response) => {
              // reCAPTCHA solved, allow signInWithPhoneNumber.
              // ...
            },
            'expired-callback': () => {
              // Response expired. Ask user to solve reCAPTCHA again.
              
            }
          }); 
          recaptchaVerifier.render().then((widgetId) => {
            window.recaptchaWidgetId = widgetId;
            grecaptcha.reset(window.widgetId);
          });

    });


// Close Modal
   $('.wp12441sk-close-modal').on("click",function(e) {
        modal.style.display = "none";
        location.reload();
    });
    



var otpForm=
            '<div class="wp12441sk-modal-content wp12441sk-modal-content-otp">'+
            '<span class="close-modal"><span></span></span>'+
            '<center>'+
            '<h3 class="wp12441sk-otp-modal-title">Enter OTP</h3>'+
            '<form method="post" id="wp12441sk-otp-verify-form" autocomplete="off">'+
            '<div id="otp">'+
            '<input class="wp12441sk-form-control form-control-solid" type="text" id="1" maxlength="1" name="user_otp[]"/>'+
            '<input class="wp12441sk-form-control form-control-solid" type="text" id="2" maxlength="1" name="user_otp[]"/>'+
            '<input class="wp12441sk-form-control form-control-solid" type="text" id="3" maxlength="1" name="user_otp[]"/>'+
            '<input class="wp12441sk-form-control form-control-solid" type="text" id="4" maxlength="1" name="user_otp[]"/>'+
            '<input class="wp12441sk-form-control form-control-solid" type="text" id="5" maxlength="1" name="user_otp[]"/>'+
            '<input class="wp12441sk-form-control form-control-solid" type="text" id="6" maxlength="1" name="user_otp[]"/>'+
            '</div>'+ 
            '<div class="wp12441sk-otp-phone-wrapper">'+
            '<input type="submit" class="wp12441sk-otp-submit-btn" value="verify OTP" id="otp-btn">'+
            '</div>'+
            '</form>'+ 
            '</center>'+
            '</div>';

var loader='<div class="wp12441sk-modal-box" style="padding:20px;"><center><img src="'+loader_url()+'"><h3 style="padding:0;margin:10px;">loading</h3></center></div>';

$( '#wp12441sk-otp-phone-form' ).submit(function( event ) {
        event.preventDefault();
        var formData = new FormData(event.target);
        var countryCode = $("#phone").intlTelInput("getSelectedCountryData").dialCode;
        const phone_no='+'+countryCode+formData.get('user_phone');
        window.phoneNumber=countryCode+formData.get('user_phone');
        const appVerifier = window.recaptchaVerifier;
        if(formData.get('user_phone')!=""&& formData.get('user_phone').length==10){
        firebase.auth().signInWithPhoneNumber(phone_no, appVerifier)
            .then((confirmationResult) => {
             window.confirmationResult = confirmationResult;
             // ...
             $.ajax({
                type: 'get',
                data: {'otp-sent':'true'},
                success: function(response){
                    $('.wp12441sk-modal-content').children().remove();
                    $('.wp12441sk-modal-content').html(otpForm);
                    OTPInput();
                }
             }); 
            
            }).catch((error) => {
             // Error; SMS not sent
             // ...
        });
        }else{
            alert('PLease Enter valid Phone No.');
        }
        
         // $.ajax({
         //        type: 'get',
         //        data: {'otp-sent':'true'},
         //        success: function(response){
         //            $('.wp12441sk-modal-content').children().remove();
         //            $('.wp12441sk-modal-content').html(otpForm);
         //            OTPInput();
         //        }
         //     }); 
    
   });
        
 
$('body').on('submit', '#wp12441sk-otp-verify-form',function( event ) {
     event.preventDefault();
        var formData = new FormData(event.target);
        var code = "";
        var input = document.getElementsByName('user_otp[]');
         for (var i = 0; i < input.length; i++) {
              var a =input[i].value;
              code +=a.toString();
            }
        formData.append('action','wp12441sk_reg_new_user');
        formData.append('username',window.phoneNumber);
         $('.wp12441sk-modal-box').remove();
         $('#wp12441sk-myModal').html(loader);
        confirmationResult.confirm(code).then((result) => {
          //User signed in successfully.
           const user = result.user;
            $.ajax({
                url:wp12441sk_admin_url(),
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response){
                   wp12441sk_user_login(response);
                }
             });      
         }).catch((error) => {
           // User couldn't sign in (bad verification code?)
           // ...
         });

});

    function OTPInput() {
      const inputs = document.querySelectorAll('#otp > *[id]');
       inputs[0].focus();
      for (let i = 0; i < inputs.length; i++) {    
        inputs[i].addEventListener('keydown', function(event) {
          if (event.key === "Backspace") {
            inputs[i].value = '';
            if (i !== 0)
              inputs[i - 1].focus();
          } else {
            if (i === inputs.length - 1 && inputs[i].value !== '') {
              return true;
            } else if ((event.keyCode > 47 && event.keyCode < 58) || (event.keyCode >= 96 && event.keyCode <= 105)) {
              inputs[i].value = event.key;
              if (i !== inputs.length - 1)
                inputs[i + 1].focus();
              event.preventDefault();
            } else if (event.keyCode > 64 && event.keyCode < 91) {
              inputs[i].value = String.fromCharCode(event.keyCode);
              if (i !== inputs.length - 1)
                inputs[i + 1].focus();
              event.preventDefault();
            }
          }
        });
      }
    }



// -------------------------------- Google authentication ----------------------------------

    
    $('#wp8303sk-google-btn').click(function(){
        var providerGoogle = new firebase.auth.GoogleAuthProvider();
        providerGoogle.addScope('https://www.googleapis.com/auth/contacts.readonly');

        providerGoogle.setCustomParameters({
            'login_hint': 'user@example.com'
        });

        firebase.auth().signInWithRedirect(providerGoogle);
        
    });

// -------------------------------  Facebook authentication ---------------------------------

    $('#wp8303sk-fb-btn').click(function(){
        var providerFacebook = new firebase.auth.FacebookAuthProvider();
        firebase.auth().signInWithRedirect(providerFacebook);
    });

// ------------------------------ Get Redirect Result from Firebase -------------------------

    firebase.auth()
      .getRedirectResult()
      .then((result) => {
        if (result.credential) {
          /** @type {firebase.auth.OAuthCredential} */
          var credential = result.credential;
          var token = credential.accessToken;
          // ...
        }
        // The signed-in user info.
        var user = result.user;
        var data=[{name:'username',value:user.displayName},{name:'action',value:'wp12441sk_reg_new_user'}];
            $.ajax({
                url:wp12441sk_admin_url(),
                type: "POST",
                data: data,
                success: function(response){
                   $('#wp8303sk-myModal').show();
                    $('#wp8303sk-myModal').html(loader);
                     wp12441sk_user_login(response);
                   }
                
             });
         }).catch((error) => {
        // Handle Errors here.
        var errorCode = error.code;
        var errorMessage = error.message;
        // The email of the user's account used.
        var email = error.email;
        // The firebase.auth.AuthCredential type that was used.
        var credential = error.credential;
        // ...
        //alert(errorMessage);
      });



// -------------- User Login ------------------------------

     function wp12441sk_user_login(userId){
        var data=[{name:"user_id",value:userId},{ name:"action",value:"wp12441sk_username_login" }];
        $.ajax({
            url:wp12441sk_admin_url(),
            type: "POST",
            dataType: "json",
            data:data,
            success:function(response){
                location.reload();
            }
        });
    }

});



