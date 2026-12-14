<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
      <title>Forget Password</title>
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
         height: -webkit-fill-available;     
         position: absolute;
         top: 25%;    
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
      <h3 style="font-family: poppins;font-size: 25px;font-weight: 500;text-align: center;margin: 0px;padding-top: 10%;padding-bottom:2%;color: #673ab7;">Forgot Password Here.</h3>
      <small style="font-family: poppins;position: absolute;left: 30%;">Let's get you back in!</small>
      <div class="container">
         <form class="form"  action="javascript:void:void(0);" >
            <input type="hidden" name="_token" id="_token" value="{{ csrf_token() }}" />
              <div class="flex-column">
               <label>Mobile </label>
            </div>
            <div class="inputForm">
               <svg height="20" viewBox="0 0 32 32" width="20" xmlns="http://www.w3.org/2000/svg">
                  <g id="Layer_3" data-name="Layer 3">
                     <path d="m30.853 13.87a15 15 0 0 0 -29.729 4.082 15.1 15.1 0 0 0 12.876 12.918 15.6 15.6 0 0 0 2.016.13 14.85 14.85 0 0 0 7.715-2.145 1 1 0 1 0 -1.031-1.711 13.007 13.007 0 1 1 5.458-6.529 2.149 2.149 0 0 1 -4.158-.759v-10.856a1 1 0 0 0 -2 0v1.726a8 8 0 1 0 .2 10.325 4.135 4.135 0 0 0 7.83.274 15.2 15.2 0 0 0 .823-7.455zm-14.853 8.13a6 6 0 1 1 6-6 6.006 6.006 0 0 1 -6 6z"></path>
                  </g>
               </svg>
               <input type="text" class="input" name="contact" id="contact" minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"  placeholder="Enter your Contact">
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
            <div class="flex-column">
               <label>Password </label>
            </div>
            <div class="inputForm">
               <svg  height="20" viewBox="-64 0 512 512" width="20" xmlns="http://www.w3.org/2000/svg">
                  <path d="m336 512h-288c-26.453125 0-48-21.523438-48-48v-224c0-26.476562 21.546875-48 48-48h288c26.453125 0 48 21.523438 48 48v224c0 26.476562-21.546875 48-48 48zm-288-288c-8.8125 0-16 7.167969-16 16v224c0 8.832031 7.1875 16 16 16h288c8.8125 0 16-7.167969 16-16v-224c0-8.832031-7.1875-16-16-16zm0 0"></path>
                  <path d="m304 224c-8.832031 0-16-7.167969-16-16v-80c0-52.929688-43.070312-96-96-96s-96 43.070312-96 96v80c0 8.832031-7.167969 16-16 16s-16-7.167969-16-16v-80c0-70.59375 57.40625-128 128-128s128 57.40625 128 128v80c0 8.832031-7.167969 16-16 16zm0 0"></path>
               </svg>
               <input type="password" class="input" id="password" name="password"  placeholder="Enter your Password">
               <svg style="margin-right: 15px;" viewBox="0 0 576 512" height="1em" xmlns="http://www.w3.org/2000/svg">
                  <path d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z"></path>
               </svg>
            </div>
          
            <button class="button-submit" type="submit" id="btn__submit" disabled >
            <span class="spinner" style="display: none;"></span> Forget Password
            </button>
            <p class="p" style="position: absolute;bottom: 15px;left: 18%;">Already have an account? <a class="span" href="{{url('android/admin/login')}}" style="color:#673ab7;">LogIn</a>
         </form>
         </p>
      </div>
   </body>
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
   <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
   <script>
      $('#send_otp').click(function(){
    

  

 var reg_number = $("#contact").val();
 

 
 if(reg_number === ''){
     
     swal("Hmm!", "Mobile number required!", "error");
 }else{
 
    sendOTP();
 }





 

});

$( "#btn__submit" ).click(function() {



 var reg_number = $("#contact").val();
 var password = $("#password").val();

var fd = new FormData();
fd.append('number', reg_number);
fd.append('password', password);

$.ajax({
type: "POST",
url: "{{url('forget/done')}}",
data: fd,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data) {

if(data.success === "1"){
    
    
showtoast("Password Reset Successfully!");

setTimeout(() => {
  location.replace("https://partner.digitalclassworld.com/android/admin/login");
}, 3000); // Redirect after 3 seconds (3000 milliseconds)


}else{



}

}
,error: function(errResponse) {
$("#btn_submit").attr('disabled', false);
$(".spinner-border-sm").css("display","none");

}
});  



});



function sendOTP(){


var number = $("#contact").val();

if(number === ''){
swal("Hmm!", "Mobile number required!", "error");


$("#msg_failed").css("display", "block");
$("#msg_failed").fadeOut(4300);




}else{



var number = $('#contact').val();

$.ajax({
url: "{{url('forget/send_otp')}}",
type: "POST",
data: {number:number},
dataType: "json",
success: function(data){ 

if(data === 1){






showtoast("OTP Sent successfully !");
 

}else{

showtoast("Mobile number not registered with us !");

  
}





},
error: function(errResponse) {


$("#msg_failed").css("display","none");
$("#msg_success").css("display", "block");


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
url: "{{url('forget/otp_verify')}}",
type: "POST",
data: {otp: otp,number:number},
dataType: "json",
async:false,
success: function(response){ 

if(response === 1){


showtoast("OTP Verified successfully !");

 $("#contact").attr('readonly', true); 
 $("#otp").attr('readonly', true); 

$("#btn__submit").removeAttr('disabled');





}

else{

showtoast("Invlid OTP !");

}

},
error: function(errResponse) {

$("#msg_success").css("display", "none");
$("#msg_failed").css("display", "none");

},
});

}else{

showtoast("Invlid OTP !");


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