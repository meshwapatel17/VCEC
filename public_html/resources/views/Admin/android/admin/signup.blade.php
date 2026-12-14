<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
      <title>Signup</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
      <style>
         label{
         font-family:Poppins;
         }
         .form {
         border-top-left-radius: 30px;
         border-top-right-radius: 30px;     
         left: 0px;
         top:18%;
         height: -webkit-fill-available;     
         position: absolute;
         display: flex;
         flex-direction: column;
         gap: 10px;
         background-color: #ffffff;
         padding: 30px;
         width: -webkit-fill-available;;
         font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
         }
         ::placeholder {
         font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
         }
         .form button {
         align-self: flex-end;
         }
         .flex-column > label {
         color: #151717;
         font-weight: 600;
         }
         .inputForm {
         border: 1.5px solid #ecedec;
         border-radius: 10px;
         height: 50px;
         display: flex;
         align-items: center;
         padding-left: 10px;
         transition: 0.2s ease-in-out;
         }
         .input {
         margin-left: 10px;
         border-radius: 10px;
         border: none;
         width: 85%;
         height: 100%;
         background: transparent;
         }
         .input:focus {
         outline: none;
         }
         .inputForm:focus-within {
         border: 1.5px solid #2d79f3;
         }
         .flex-row {
         display: flex;
         flex-direction: row;
         align-items: center;
         gap: 10px;
         justify-content: space-between;
         }
         .flex-row > div > label {
         font-size: 14px;
         color: black;
         font-weight: 400;
         }
         .span {
         font-size: 14px;
         margin-left: 5px;
         color: #2d79f3;
         font-weight: 500;
         cursor: pointer;
         }
         .button-submit {
         font-family: 'Poppins';          
         margin: 20px 0 10px 0;
         background-color: #673ab7;
         border: none;
         color: white;
         font-size: 16px;
         font-weight: 500;
         border-radius: 3px;
         height: 40px;
         width: 100%;
         cursor: pointer;
         }
         .p {
         font-family: 'Poppins';           
         text-align: center;
         color: black;
         font-size: 14px;
         margin: 5px 0;
         text-align: center;
         }
         .btn {
         margin-top: 10px;
         width: 100%;
         height: 50px;
         border-radius: 10px;
         display: flex;
         justify-content: center;
         align-items: center;
         font-weight: 500;
         gap: 10px;
         border: 1px solid #ededef;
         background-color: white;
         cursor: pointer;
         transition: 0.2s ease-in-out;
         }
         .btn:hover {
         border: 1px solid #2d79f3;
         ;
         }
         .spinner {
         width: 16px;
         height: 16px;
         border: 2px solid #ccc;
         border-top: 2px solid #333;
         border-radius: 50%;
         display: inline-block;
         animation: spin 0.8s linear infinite;
         margin-right: 8px;
         vertical-align: middle;
         }
         @keyframes spin {
         0% {
         transform: rotate(0deg);
         }
         100% {
         transform: rotate(360deg);
         }
         }
         .toast {
         background-color: #333;
         color: #fff;
         padding: 10px 20px;
         border-radius: 5px;
         margin-bottom: 10px;
         opacity: 0;
         transition: opacity 0.3s ease, transform 0.3s ease;
         transform: translateY(-20px);
         }
         .toast.show {
         opacity: 1;
         transform: translateY(0);
         }
      </style>
   </head>
   <body style="background: #f1f1f19c;">
      <div id="toast-container" style="position: fixed; top: 10px; right: 10px; z-index: 9999;"></div>
      <h3 style="font-family: poppins;font-size: 25px;font-weight: 500;text-align: center;margin: 0px;padding-top: 10%;padding-bottom:2%;color: #673ab7;">Signup Here.</h3>
      <small style="font-family: poppins;position: absolute;left: 6%;text-align: center;">Sign up now and start exploring your dashboard!</small>
      <div class="container">
         <form class="form" id="signup" method="POST"  action="javascript:void:void(0);" >
            
            <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}" />
            <div class="flex-column">
               <label>Institute Name </label>
            </div>
            <div class="inputForm">
               <svg height="20" viewBox="0 0 32 32" width="20" xmlns="http://www.w3.org/2000/svg">
                  <g id="Layer_3" data-name="Layer 3">
                     <path d="m30.853 13.87a15 15 0 0 0 -29.729 4.082 15.1 15.1 0 0 0 12.876 12.918 15.6 15.6 0 0 0 2.016.13 14.85 14.85 0 0 0 7.715-2.145 1 1 0 1 0 -1.031-1.711 13.007 13.007 0 1 1 5.458-6.529 2.149 2.149 0 0 1 -4.158-.759v-10.856a1 1 0 0 0 -2 0v1.726a8 8 0 1 0 .2 10.325 4.135 4.135 0 0 0 7.83.274 15.2 15.2 0 0 0 .823-7.455zm-14.853 8.13a6 6 0 1 1 6-6 6.006 6.006 0 0 1 -6 6z"></path>
                  </g>
               </svg>
               <input type="text" class="input" name="business_name" id="business_name"  placeholder="Enter Institute Name ">
            </div>
            <div class="flex-column">
               <label>Email </label>
            </div>
            <div class="inputForm">
               <svg height="20" viewBox="0 0 32 32" width="20" xmlns="http://www.w3.org/2000/svg">
                  <g id="Layer_3" data-name="Layer 3">
                     <path d="m30.853 13.87a15 15 0 0 0 -29.729 4.082 15.1 15.1 0 0 0 12.876 12.918 15.6 15.6 0 0 0 2.016.13 14.85 14.85 0 0 0 7.715-2.145 1 1 0 1 0 -1.031-1.711 13.007 13.007 0 1 1 5.458-6.529 2.149 2.149 0 0 1 -4.158-.759v-10.856a1 1 0 0 0 -2 0v1.726a8 8 0 1 0 .2 10.325 4.135 4.135 0 0 0 7.83.274 15.2 15.2 0 0 0 .823-7.455zm-14.853 8.13a6 6 0 1 1 6-6 6.006 6.006 0 0 1 -6 6z"></path>
                  </g>
               </svg>
               <input type="email" class="input" name="email" id="email"  placeholder="Enter your Email">
            </div>
            <div class="flex-column">
               <label>Password </label>
            </div>
            <div class="inputForm">
               <svg  height="20" viewBox="-64 0 512 512" width="20" xmlns="http://www.w3.org/2000/svg">
                  <path d="m336 512h-288c-26.453125 0-48-21.523438-48-48v-224c0-26.476562 21.546875-48 48-48h288c26.453125 0 48 21.523438 48 48v224c0 26.476562-21.546875 48-48 48zm-288-288c-8.8125 0-16 7.167969-16 16v224c0 8.832031 7.1875 16 16 16h288c8.8125 0 16-7.167969 16-16v-224c0-8.832031-7.1875-16-16-16zm0 0"></path>
                  <path d="m304 224c-8.832031 0-16-7.167969-16-16v-80c0-52.929688-43.070312-96-96-96s-96 43.070312-96 96v80c0 8.832031-7.167969 16-16 16s-16-7.167969-16-16v-80c0-70.59375 57.40625-128 128-128s128 57.40625 128 128v80c0 8.832031-7.167969 16-16 16zm0 0"></path>
               </svg>
               <input type="password" class="input" name="password" id="password" minlength="6"  placeholder="Enter your Password">
               <svg style="margin-right: 15px;" viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                  <path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"></path>
               </svg>
            </div>
            <div class="flex-column">
               <label>Mobile </label>
            </div>
            <div class="inputForm">
               <svg height="20" viewBox="0 0 32 32" width="20" xmlns="http://www.w3.org/2000/svg">
                  <g id="Layer_3" data-name="Layer 3">
                     <path d="m30.853 13.87a15 15 0 0 0 -29.729 4.082 15.1 15.1 0 0 0 12.876 12.918 15.6 15.6 0 0 0 2.016.13 14.85 14.85 0 0 0 7.715-2.145 1 1 0 1 0 -1.031-1.711 13.007 13.007 0 1 1 5.458-6.529 2.149 2.149 0 0 1 -4.158-.759v-10.856a1 1 0 0 0 -2 0v1.726a8 8 0 1 0 .2 10.325 4.135 4.135 0 0 0 7.83.274 15.2 15.2 0 0 0 .823-7.455zm-14.853 8.13a6 6 0 1 1 6-6 6.006 6.006 0 0 1 -6 6z"></path>
                  </g>
               </svg>
               <input type="number" class="input" name="contact" id="contact" minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"  placeholder="Enter your Contact">
               <span><button id="send_otp" type="button" class="btn btn-success" style="background: #673ab7;color: #ffffff;float: right;width: 75px !important;min-width: 70px !important;padding: 5px;height: 45px;margin-top: 0px;margin-right: 2px;font-weight: 400;border-radius: 5px;font-size: 12px;">Get OTP <span id="send_timer_code"></span>
               </button></span>
            </div>
            <div class="flex-column">
               <label>Enter OTP </label>
            </div>
            <div class="inputForm">
               <svg height="20" viewBox="0 0 32 32" width="20" xmlns="http://www.w3.org/2000/svg">
                  <g id="Layer_3" data-name="Layer 3">
                     <path d="m30.853 13.87a15 15 0 0 0 -29.729 4.082 15.1 15.1 0 0 0 12.876 12.918 15.6 15.6 0 0 0 2.016.13 14.85 14.85 0 0 0 7.715-2.145 1 1 0 1 0 -1.031-1.711 13.007 13.007 0 1 1 5.458-6.529 2.149 2.149 0 0 1 -4.158-.759v-10.856a1 1 0 0 0 -2 0v1.726a8 8 0 1 0 .2 10.325 4.135 4.135 0 0 0 7.83.274 15.2 15.2 0 0 0 .823-7.455zm-14.853 8.13a6 6 0 1 1 6-6 6.006 6.006 0 0 1 -6 6z"></path>
                  </g>
               </svg>
               <input type="number" class="input" id="otp"  placeholder="Enter OTP">
            </div>
            <button class="button-submit" disabled  type="submit" id="btn_submit" style="margin: 0px;">
            <span class="spinner" style="display: none;"></span> Sign In
            </button>
            <p class="p" style="position: absolute;bottom: 15px;left: 18%;">Already have an account? <a class="span" href="{{url('android/admin/login')}}" style="color:#673ab7;">Logi In</a>
         </form>
         </p>
      </div>
   </body>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
   <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
   <script async src="https://www.googletagmanager.com/gtag/js?id=G-P5W4L5XKQH"></script>
   <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      
      gtag('config', 'G-P5W4L5XKQH');
      
      !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
      n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
      document,'script','https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '108082621191571');
      fbq('track', 'PageView');// pixel ID
      $( document ).ready(function() {
      
      
      
      
      
      var queryString = window.location.search;
      var query = queryString.replace("?", "");
      
      sessionStorage.clear();
      });
      
      var reg_number = $("#contact").val();
      
      
      let timerOn = true;
      var code = "";
      $(function () {
      
      $('#contact').val(code);
      
      var input = document.querySelector("#contact");
      
      
      
      }); 
      
      $( "#resend_code").click(function() {
      
      sendOTP();
      
      });    
      
      $( "#send_otp" ).click(function() {
      
      
      sendOTP();
      
      });    
      
      $('#signup').submit(function(e){
      
      
      $("#btn_submit").attr('disabled', true);
      $(".spinner-border-sm").css("display","inline-block");
      
      e.preventDefault(); 
      
      
      var fd = new FormData();
      
      
      fd.append('business_name', $("#business_name").val());
      fd.append('email', $("#email").val());
      fd.append('contact', $("#contact").val());
      fd.append('password', $("#password").val());
      
      $.ajax({
      type: "POST",
      url: "{{url('admin/registration_done')}}",
      data: fd,
      processData: false,
      contentType: false,
      dataType: 'json', 
      encode  : true,
      success: function(res)
      {
      
      
      $("#btn_submit").attr('disabled', false);
      
      
      
      gtag('event', 'Partner_Registration', {
      'method': 'OnSite'
      });
      
      
      
      fbq('track', 'Partner_Registration', {
      content_name: 'Partner_Registration'
      });
      
      
      location.href = 'https://partner.digitalclassworld.com/android/admin';
      
      },error: function(errResponse) {
      $("#btn_submit").attr('disabled', false);
      $(".spinner-border-sm").css("display","none");
      
      }
      });  
      
      
      
      });
      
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
      
      
      
      $("#send_timer_code").text("");
      $("#resend_code").css("display", "block");
      $("#resend_code").attr("disabled", false);
      
      
      }
      
      function resendTimer(remaining) {
      
      $("#resend_code").attr("disabled", true);
      
      
      var m = Math.floor(remaining / 60);
      var s = remaining % 60;
      
      m = m < 10 ? '0' + m : m;
      s = s < 10 ? '0' + s : s;
      document.getElementById('resend_timer_code').innerHTML = m + ':' + s;
      remaining -= 1;
      
      if(remaining >= 0 && timerOn) {
      setTimeout(function() {
      resendTimer(remaining);
      }, 1000);
      return;
      }
      
      if(!timerOn) {
      return;
      }
      
      
      }
      
      function numberOnly(id) {
      // Get element by id which passed as parameter within HTML element event
      var element = document.getElementById(id);
      // This removes any other character but numbers as entered by user
      element.value = element.value.replace(/[^0-9]/gi, "");
      }
      
      function sendOTP(){
      
      
      var number = $("#contact").val();
      var length_num = number.length;
      if(length_num != 10){
      
      showtoast("Please input 10 Digit!");
      
      
      $("#msg_failed").css("display", "block");
      $("#msg_failed").fadeOut(4300);
      
      }else{
      
      var number = code+number;
      
      $.ajax({
      url: "https://partner.digitalclassworld.com/admin/business-listing/send_otp",
      type: "POST",
      data: {number:number},
      dataType: "json",
      success: function(data){ 
      
      if(data === 1){
      
      
      $("#send_otp").fadeTo("slow", 0.7);
      $("#send_otp").attr("disabled", true);
      
      
      $("#resend_code").fadeTo("slow", 0.7);
      $("#resend_code").attr("disabled", true);
      
      sendTimer(120);   
      
      $("#msg_failed").css("display","none");
      $("#msg_failed").text("");
      
      
      showtoast("OTP send successfully!");
      
      
      }else{
      
      showtoast("Account is already registered with us!");
      
      }
      
      
      },
      error: function(errResponse) {
      
      
      
      }
      });
      
      }
      
      
      }
      
      function verify(){
      var number = $("#contact").val();
      number = number;
      
      var otp = $("#otp").val();
      var otp_verified = sessionStorage.getItem("otp_verified_number");
      
      if(otp_verified === number){
      
      
      
      }else{
      
      if (otp.length == 6) {
      
      
      $.ajax({
      url: "https://partner.digitalclassworld.com/admin/business-listing/verify_otp_signup",
      type: "POST",
      data: {otp: otp,number:number},
      dataType: "json",
      async:false,
      success: function(response){ 
      
      if(response === 1){
      
      
      sessionStorage.setItem("otp_verified_number", number);
      
      var otp_verified = sessionStorage.getItem("otp_verified_number");
      
      
      if(otp_verified === number){  
       
      $("#otp").attr('readonly', true);    
      
      $("#msg_failed").css("display","none");
      $("#msg_failed").text("");
      
      
      
      showtoast("OTP verification successfully done !");
      
      
      $("#send_timer_code").text("");
      
      $("#resend_code").css("display","none");
      $("#send_otp").css("display","none");
      
      $("#btn_submit").removeAttr('disabled');
      
      }else{
       
       
      }
      
      }
      
      else{
      
      
      showtoast("Invalid OTP !");
      
      
      }
      
      },
      error: function(errResponse) {
      
      
      },
      });
      
      }else{
      
      
      showtoast("Invalid OTP !");
      
      
      
      }        
      
      }
      
      }
      
      
      var executed = false;
      $("#otp").keyup(function(){
      
      
        var code  = $("#otp").val();
        if(code.length == 6){
           
           var number = $("#contact").val();
      
           verify();
      
           }else{
              
           }
           
      
      });
      
      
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
         
      function showtoast(message) {
      const container = document.getElementById('toast-container');
      
      // Create toast element
      const toast = document.createElement('div');
      toast.className = 'toast';
      toast.textContent = message;
      
      // Append toast to container
      container.appendChild(toast);
      
      // Show toast
      setTimeout(() => {
       toast.classList.add('show');
      }, 100); // Delay for transition
      
      // Hide and remove toast after 3 seconds
      setTimeout(() => {
       toast.classList.remove('show');
       setTimeout(() => {
         container.removeChild(toast);
       }, 300); // Match transition duration
      }, 3000);
      }
      
   </script>
</html>