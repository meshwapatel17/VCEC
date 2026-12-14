@extends('Admin.layouts.digitalclass')
@section('content')
@section('title', 'Forget Password - Digital Class')
<html lang="en">
  <head>
    <title>Admin Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="https://colorlib.com/etc/lf/Login_v1/images/icons/favicon.ico" />
  

   <style>
        header{
       display:none;
   }
   
   .navbar-top{
       
       display:none !important; 
   }
   
   footer{
       display:none;
   
   }
 @media screen and (max-width: 600px) {
       header{
       display:none;
   }
     #mob_image{
        display:none;
    }
   footer{
       display:none;
   
   }
 }

   </style>
  </head>
  <body>

      <div class="container-fluid" style="  padding:unset !important;   width: -webkit-fill-available !important;">

          <div class="row d-flex" id="row_main" style="
                    display: block;
                    margin-top: 25px;
                   width:-webkit-fill-available;
                    margin: auto;
                    position: relative;
                    z-index: 1;
                
                    overflow: hidden;
                    ">
     
          <div class="col-md-4 p-3" style="margin-top: 5rem;
   ">
                     @if(!empty($successMsg))
  <div class="alert alert-success"> {{ $successMsg }}</div>
@endif 
<br>
            <h3 style="  font-size: 22px;"> Forgot Password  </h3>
               <div class="mb-3">
                   
              <input class="form-control" type="text" name="contact" id="contact" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" placeholder="Enter number here" maxlength="10">
             

             
              <button id="send_otp" type="button" class="btn btn-primary" style="     font-family: unset;   float: right;padding: 10px;margin-top: -39px;font-weight: 400;border-radius: 5px;font-size: 11px;
">Get OTP <span id="send_timer_code"></span>
                  </button>
            </div>
             <div class="mb-3">
              <input class="form-control" type="password" id="password" name="password" placeholder="Enter New Password">
              </span>
            </div>
             <div class="mb-3">
              <button class="btn btn-success" type="submit" id="btn__submit" style="    font-family: unset;" disabled> Reset Password </button>
            </div>
           <br>
            <div class="text-center p-t-15" style="display:none;">
              <a class="btn btn-primary" href="/admin/login" > Login to Your Account  <i class="fa fa-long-arrow-right m-l-5" aria-hidden="true"></i>
              </a>
            </div>
            <br>
          </div>
                          <div class="col-lg-8" id="mob_image" style="margin:0px;padding:unset !Important;" >
                        <img style=" height: 100vh;width: -webkit-fill-available;" src="/public/assets/images/edunexeimg.jpg"  />
                    </div>

             </div>
             
</div>
    
    
    <!--Modal 2-->
    <!-- Modal -->
<div class="modal fade" id="otpModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">OTP Verification</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <div class="d-flex justify-content-center align-items-center container">

   
   <div class="row"> 
        <div class="mb-3">
          <input type="text" class="form-control"  id="otp" placeholder="Enter OTP" maxlength="6">

        </div>
        <p id="msg_success"style="font-size: 13px;color: green;font-weight: 500;display:none; "></p>
        <p id="msg_failed"style="font-size: 13px;color: green;font-weight: 500;display:nocolor: red;"></p>

        <div class="text-center mt-1">
          <span class="d-block mobile-text">Don't receive the code?</span>
          <span class="font-weight-bold text-danger cursor">Resend</span>
        </div>
       </div>
    </div>
      </div>
     
    </div>
  </div>
</div>
      <!--Mobile OTP Modal -->
  <!--End OTP Modal-->
      <script src="{{asset('assets/admin/js/jquery-3.5.1.min.js')}}"></script>

    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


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
    
    

swal("Password Reset Successfully ", "", "success", {
button: "OK",
}).then((value) => {
location.replace("/admin/login");
});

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
url: "forget/send_otp",
type: "POST",
data: {number:number},
dataType: "json",
success: function(data){ 

if(data === 1){





$("#msg_success").text("OTP Sent successfully !");
$("#msg_success").css("display", "block");
$("#msg_success").fadeOut(3000);  
 $("#otpModal2").modal('show');

}else{

$("#msg_success").css("display", "none");
$("#msg_failed").css("display", "block");

$("#msg_failed").text("Mobile number not registered with use");
$("#msg_success").fadeOut(4300);   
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
url: "forget/otp_verify",
type: "POST",
data: {otp: otp,number:number},
dataType: "json",
async:false,
success: function(response){ 

if(response === 1){


 $("#otpModal2").modal('hide');

 
swal("OTP Verified Successfully", "", "success");

 $("#contact").attr('readonly', true); 

$("#btn__submit").removeAttr('disabled');





}

else{

$("#msg_success").css("display", "none");
swal("Invalid OTP !", "", "error");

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
    </script>
    <script src="https://colorlib.com/etc/lf/Login_v1/js/main.js"></script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vaafb692b2aea4879b33c060e79fe94621666317369993" integrity="sha512-0ahDYl866UMhKuYcW078ScMalXqtFJggm7TmlUtp0UlD4eQk0Ixfnm5ykXKvGJNFjLMoortdseTfsRT8oCfgGA==" data-cf-beacon='{"rayId":"781ace223b990c97","token":"cd0b4b3a733644fc843ef0b185f98241","version":"2022.11.3","si":100}' crossorigin="anonymous"></script>
  </body>
</html>
@endsection