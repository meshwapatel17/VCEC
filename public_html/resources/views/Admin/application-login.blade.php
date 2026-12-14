<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="google-signin-client_id" content="70354484269-pd6es399m3k7ionqob5vn08t1sc0oro9.apps.googleusercontent.com">
      <title>Login - Digital Class World</title>
     
      <!-- Google Fonts -->
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&family=Roboto:wght@400;500;700&display=swap">
      <!-- Plugins CSS -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css">
      <!-- Bootstrap 5 CSS -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- Theme CSS -->
      <link rel="stylesheet" type="text/css" href="https://digitalclassworld.com/public/assets2024/style.css">
      <style>
         input {
         display: block;
         width: 100%;
         height: 44px;
         box-sizing: border-box;
         border-radius: 2px;
         text-indent: 12px;
         font-size: 16px;
         outline: none;
         border: none;
         padding-right: 12px;
         transition: all .2s ease-in-out;
         background: #f8f8f8;
         border: 1px solid #E4E4E4;
         }
         section {
         background: url(https://static.zohocdn.com/iam/v2/components/images/bg.49756b7c711696d95133fa95451f8e13.svg);
         margin-top: -25px;
         }
         #row_main {
         display: block;
         min-height: 540px;
         background-color: #fff;
         box-shadow: 0px 2px 30px rgba(204, 204, 204, 0.36);
         margin: auto;
         position: relative;
         z-index: 1;
         overflow: hidden;
         }
         @media screen and (max-width: 600px) {
         header, footer, #mob_slider, .header, .footer {
         display: none;
         }
         .page-wrapper {
         background: #ebebeb;
         }
         #google_sign_auth {
         margin-left: 5% !important;
         }
         .mob_logo2, .logo_mob {
         display: none;
         }
         }
         @media screen and (min-width: 767px) {
         .mob_logo2 {
         display: none;
         }
         }
         @media screen and (min-width: 967px) {
         #row_main {
         width: 890px;
         }
         #container_login {
         padding: 2rem;
         }
         #google_sign_auth {
         margin-left: 22% !important;
         }
         .mob_logo2 {
         display: none;
         }
         }
      </style>
   </head>
   <body>
      <section style="  margin-top: -25px;">
         <input type="hidden" name="source" value="" id="source"  />
         <div class="container" id="container_login"style="">
            <div class="col-md-12">
               <div class="row d-flex" id="row_main" style="
                  display: block;
                  min-height:540px;
                  background-color: #fff;
                  box-shadow: 0px 2px 30px #ccc6;
                  margin: auto;
                  position: relative;
                  z-index: 1;
                  overflow: hidden;
                  ">
                  <div class="col-lg-6" style="margin-top:4%;border-right:1px solid #ddd5d5;">
                     <div class="right-signin" style="padding:20px;">
                        <div class="head-sign">
                           <h3>Sign In</h3>
                           <!--<span>to Access Business Partner Dashboard</span>-->
                        </div>
                        <br>
                        <!-- Social btn -->
                        <!--<div class="col-xxl-12 d-grid">-->
                        <!--	<a href="javascript:void(0);" data-onsuccess="onSignIn"  data-height="40"  class="g-signin2 btn bg-google mb-2 mb-xxl-0"><i class="fab fa-fw fa-google text-white me-2"></i>Login with Google</a>-->
                        <!--</div>-->
                        <!--<p class="text-center">Or</p>-->
                        <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}" />
                        <div class="mb-3">
                           <input type="email" class="form-control" name="email" id="email" placeholder="Email address" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                           <input type="password" class="form-control" placeholder="Password" id="password" name="password" >
                           <a href="javascript:void(0);" style="float:right;  " class="show_password"  ><img width="25" height="25" src="https://img.icons8.com/material-outlined/24/visible--v1.png" style="padding: 2px;
                              margin-top: -64px;padding:6px;" alt="visible--v1"/></a>
                        </div>
                        <button type="button" id="btn__login" class="btn btn-primary" style="cursor: pointer;
                           display: block;
                           width: 100%;
                           height: 44px;
                           line-height:10px;
                           border-radius: 4px;
                           letter-spacing: .5px;
                           font-size: 16px;
                           font-weight: 500;
                           outline: none;
                           border: none;
                           margin: auto;
                           transition: all .2s ease-in-out;">Log in</button>
                        <a href="/student/login" class="text-center mb-3"style="display: block;
                           text-align: center;
                           color: #159AFF;
                           font-size: 16px;margin-top: 15px;
                           font-weight: 500;
                           text-decoration: none;" >Student Login here</a>
                        <hr>
                       <a href="/staff/login" class="text-center mb-3"style="display: block;
                           text-align: center;
                           color: #159AFF;
                           font-size: 16px;margin-top: 15px;
                           font-weight: 500;
                           text-decoration: none;" >Staff Login here</a>
                     </div>
                     <div class="position-relative my-4">
                        <hr>
                        <p class="small position-absolute top-50 start-50 translate-middle bg-body px-5">Or</p>
                     </div>
                     <!--<a href="javascript:void(0);" class="btn btn-info mb-2 mb-xxl-0 mobile_login_btn" style="width: 90%; display: block;margin: auto;"  ><i class="fa fa-fw fa-phone text-white me-2"></i>Login with Mobile</a>-->
                     <br>
                     <div class="forget">
                        <a href="{{url('forget-password')}}" class="text-center mb-3"style="display: block;
                           text-align: center;
                           color: #159AFF;
                           font-size: 16px;margin-top: 15px;
                           font-weight: 500;
                           text-decoration: none;" >Forgot Password ?</a>
                     </div>
                  </div>
                  <div class="col-lg-6" id="mob_slider">
                     <div class="left-slider" style="margin-top:5%;padding:50px;">
                        <div id="carouselBanner" class="carousel slide" data-ride="carousel">
                           <ol class="carousel-indicators">
                              <li data-target="#carouselBanner" data-slide-to="0" class="active"></li>
                              <li data-target="#carouselBanner" data-slide-to="1" class=""></li>
                           </ol>
                           <div class="carousel-inner">
                              <div class="carousel-item active">
                                 <a href="javascript:void(0);">
                                 <img class="d-block w-100" src="{{asset('partnerlog.jpg')}}" alt="First slide">
                                 </a>
                              </div>
                              <div class="carousel-item">
                                 <a href="javascript:void(0);">
                                 <img class="d-block w-100" src="{{asset('partnerlog2.jpg')}}" alt="Secound slide">
                                 </a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Modal Login Modal -->
         <div class="modal fade" id="MobileLoginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
               <div class="modal-content">
                  <div class="modal-header">
                     <h1 class="modal-title fs-5" id="staticBackdropLabel">Mobile Login</h1>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div class="content-form" style="min-height:200px;padding:10px;">
                        <div class="mb-3">
                           <input type="text" class="form-control" name="contact" id="contact"  placeholder="Enter Mobile Number"  minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  maxlength="10" style="height:50px;" aria-describedby="emailHelp">
                           <button id="send_otp" type="button" class="btn btn-info" style="float:right;width:110px !important;min-width:70px !important;padding: 5px;height: 45px;margin-top: -48px;margin-right: 2px;font-weight: 400;border-radius: 5px;font-size: 12px;">Send OTP <span id="send_timer_code"></span>
                           </button>
                           <p id="msg_success"style="font-size: 13px;margin-top:10px;margin-top: 15px;color: green;font-weight: 500;display:none;margin-bottom: 5px;"></p>
                           <p id="msg_failed"style="font-size: 13px;margin-top:10px;margin-top: 15px;color: red;font-weight: 500;display:none;margin-bottom: 5px;"></p>
                        </div>
                        <div class="mb-3">
                           <input class="form-control" type="text" id="otp" readonly   placeholder="Enter OTP" oninput="numberOnly(this.id);" maxlength="6" />
                        </div>
                        <div class="mb-3">
                           <button disabled class="btn btn-success login_mobile_done" >Login Now</button>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>    
      <script src="https://colorlib.com/etc/lf/Login_v1/js/main.js"></script>
      <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vaafb692b2aea4879b33c060e79fe94621666317369993" integrity="sha512-0ahDYl866UMhKuYcW078ScMalXqtFJggm7TmlUtp0UlD4eQk0Ixfnm5ykXKvGJNFjLMoortdseTfsRT8oCfgGA==" data-cf-beacon='{"rayId":"781ace223b990c97","token":"cd0b4b3a733644fc843ef0b185f98241","version":"2022.11.3","si":100}' crossorigin="anonymous"></script>
      <script>
         $(".show_password").click(function(){
         var passwordInput = $("#password");
         var currentType = passwordInput.attr("type");
         
         if (currentType === "text") {
         passwordInput.attr("type", "password");
         } else { 
         passwordInput.attr("type", "text");
         }
         });
         
         let timerOn = true;
         var utm_url= $("#source").val();
         var utm_valueall = utm_url.split('?');
         var utm_value_source=utm_valueall[1];
         
         document.addEventListener('DOMContentLoaded', function() {
         // Check if the session already exists
         if (!localStorage.getItem('utm_session')) {
         
         var random5DigitNumber = Math.floor(10000 + Math.random() * 90000);
         
         
         var utm_value = utm_value_source + random5DigitNumber;
         localStorage.setItem('utm_session', utm_value);
         console.log('Session created with utm_value: ' + utm_value);
         } else {
         // Session already exists
         var utm_value = localStorage.getItem('utm_session');
         console.log('Session already exists with utm_value: ' + utm_value);
         }
         });
         
         
         window.dataLayer = window.dataLayer || [];
         function gtag(){dataLayer.push(arguments);}
         gtag('js', new Date());
         
         gtag('config', 'G-P5W4L5XKQH');
         
         !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
         n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
         n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
         t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
         document,'script','https://connect.facebook.net/en_US/fbevents.js');
         fbq('init', '108082621191571'); // pixel ID
         
         
         
         
         $("#btn__login").click(function() {
         if (validation()) {
         login();
         } else {}
         });
         
         function login() {
         var fd = new FormData();
         fd.append('email', $("#email").val());
         fd.append('password', $("#password").val());
         fd.append('_token', $("#_token").val());
         fd.append('login_from', 'Application');
         
         $.ajax({
         type: "POST",
         url: "{{route('admin_login')}}",
         data: fd,
         processData: false,
         contentType: false,
         dataType: 'json',
         encode: true,
         success: function(data) {
         if (data.success === "1") {
         var len = data.data.length;
         for (var i = 0; i < len; i++) {
           var id = data.data[i]['id'];
           var name = data.data[i]['name'];
           var contact = data.data[i]['contact'];
         }
         
         
         
             swal("Login Successful", "Redirecting to Dashboard ", "success", {
         button: "OK",
         }).then((value) => {
         window.location = "/admin";
         });
         
         } else {
         swal("Hmm!", "INVALID PASSWORD!", "error");
         }
         },
         error: function(errResponse) {
         console.log(errResponse);
         }
         });
         }
         
         function validation() {
         if ($("#email").val() == "") {
         showtoast("Email Required");
         return false;
         } else if ($("#password").val() == "") {
         showtoast("Password Required");
         return false;
         } else {
         return true;
         }
         }
         
         
         // Google Signin
         
         function handleCredentialResponse(response) {
         // decodeJwtResponse() is a custom function defined by you
         // to decode the credential response.
         
         
         const responsePayload = jwt_decode(response.credential);
         
         var email=responsePayload.email;
         var name=responsePayload.name;
         var picture=responsePayload.picture;
         
         //onSignIn(responsePayload.sub,responsePayload.name,r,responsePayload.picture)
         
         var sd = new FormData();
         sd.append('source', localStorage.getItem('utm_session'));
         sd.append('email', email);
         sd.append('name', name);
         sd.append('picture', picture);
         
         
         $.ajax({
         type: "POST",
         url: "{{url('adminsocialauth')}}",
         data: sd,
         processData: false,
         contentType: false,
         dataType: 'json', 
         encode  : true,
         success: function(res)
         {
         if(res.data ==="1"){
         
         gtag('event', 'Partner_Registration', {
         'method': 'OnSite'
         });
         
         
         
         fbq('track', 'Partner_Registration', {
         content_name: 'Partner_Registration'
         });
         
         location.href = '/admin';
         
         }
         else
         {
         
         location.href = '/admin';
         
         }
         
         
         
         },
         error: function(errResponse) {
         //   swal("Somthing Went Wrong!", "Data not Updated ", "error");
         
         
         }
         });
         }
         
         
         // Mobile Login 
         
         $(".mobile_login_btn").click(function(){
         
         
         $('#MobileLoginModal').modal('show');  
         $('#MobileLoginModal').css('background','black');  
         
         });
         function numberOnly(id) {
         // Get element by id which passed as parameter within HTML element event
         var element = document.getElementById(id);
         // This removes any other character but numbers as entered by user
         element.value = element.value.replace(/[^0-9]/gi, "");
         }
         function sendTimer(remaining) {
         var m = Math.floor(remaining / 60);
         var s = remaining % 60;
         
         m = m < 10 ? '0' + m : m;
         s = s < 10 ? '0' + s : s;
         document.getElementById('send_timer_code').innerHTML = m + ':' + s;
         remaining -= 1;
         
         if(remaining >= 0 && timerOn) {
         setTimeout(function() {
         sendTimer(remaining);
         }, 1000);
         return;
         }
         
         if(!timerOn) {
         return;
         }
         
         // Do timeout stuff here
         $("#msg_success").css("display", "none");
         $("#msg_failed").css("display", "none");
         
         $("#send_timer_code").text("");
         $("#resend_code").css("display", "block");
         $("#resend_code").attr("disabled", false);
         
         
         }
         
         // Send OTP
         $( "#send_otp" ).click(function() {
         
         
         sendOTP();
         
         }); 
         function sendOTP(){
         
         
         var number = $("#contact").val();
         var length_num = number.length;
         if(length_num != 10){
         swal("Please input 10 Digit!", "Mobile number required!", "error");
         
         $("#msg_failed").css("display", "block");
         $("#msg_failed").fadeOut(4300);
         
         
         
         
         }else{
         
         
         $.ajax({
         url: "{{url('mobile_login_otp')}}",
         type: "POST",
         data: {number:number},
         dataType: "json",
         success: function(data){ 
         
         if(data === 1){
         
         
         $("#send_otp").fadeTo("slow", 0.7);
         $("#send_otp").attr("disabled", true);
         
         $("#otp").attr('readonly', false); 
         
         sendTimer(120);   
         
         
         $("#msg_success").css("display", "block");
         $("#msg_success").text("We have send OTP on your register mobile number !");
         $("#msg_success").fadeOut(4300);   
         
         }else if(data === 2){
              $('#MobileLoginModal').modal('hide');  
         
         
         swal("Login with Registered  E-mail ", " ", "error");   
         }
         else{
         
         $("#msg_failed").css("display", "block");
         $("#msg_failed").text("Your number not registered with us !");
         $("#msg_failed").fadeOut(4300);   
         }
         
         
         
         
         
         },
         error: function(errResponse) {
         
         
         $("#msg_failed").css("display","none");
         $("#msg_success").css("display", "block");
         
         
         }
         });
         
         }
         
         
         
         
         
         }
         
         
         // Verify OTP
         var executed = false;
         $("#otp").keyup(function(){
         
         
         var code  = $("#otp").val();
         if(code.length == 6){
         
         var number = $("#contact").val();
         
         verify();
         
         }else{
         
         
           
           
         }
         
         });
         
         
         function verify(){
         var number = $("#contact").val();
         number = number;
         
         var otp = $("#otp").val();
         
         
         
         if (otp.length == 6) {
         
         
         $.ajax({
         url: "/admin/business-listing/verify_otp_signup",
         type: "POST",
         data: {otp: otp,number:number},
         dataType: "json",
         async:false,
         success: function(response){ 
         
         if(response === 1){
         
         
         $("#otp").attr('readonly', true);    
         
         $("#msg_failed").css("display","none");
         $("#msg_failed").text("");
         
         
         swal("Great!", "OTP verification successfully done !", "success");
         
         
         $("#send_timer_code").text("");
         
         $("#resend_code").css("display","none");
         $("#send_otp").css("display","none");
         
         $(".login_mobile_done").removeAttr('disabled');
         
         }
         
         else{
         
         $("#msg_success").css("display", "none");
         
         swal("Oops!", "Invalid OTP !", "error");
         $("#msg_failed").css("display", "block");
         
         }
         
         },
         error: function(errResponse) {
         
         $("#msg_success").css("display", "none");
         $("#msg_failed").css("display", "none");
         
         },
         });
         
         }else{
         
         $("#msg_success").css("display", "none");
         $("#msg_failed").text("Invalid OTP");
         $("#msg_failed").css("display", "block");
         
         
         }        
         
         
         
         
         
         }
         
         //Mobile Login Done
         
         $(".login_mobile_done").click(function(){
         
         var contact = $('#contact').val();
         
          var formdata = new FormData();
         formdata.append('contact', contact);
         
         $.ajax({
         type: "POST",
         url: "{{url('login_mobile_done')}}",
         data: formdata,
         processData: false,
         contentType: false,
         dataType: 'json',
         encode: true,
         success: function(data) {
         if (data.success === "1") {
         $('#MobileLoginModal').modal('hide'); 
             swal("Login Successful", "Redirecting to Dashboard ", "success", {
         button: "OK",
         }).then((value) => {
         window.location = "/admin";
         });
         
         } else {
         swal("Hmm!", "INVALID PASSWORD!", "error");
         }
         },
         error: function(errResponse) {
         console.log(errResponse);
         }
         });
         
         
         
         });
         
      </script>
   </body>
</html>