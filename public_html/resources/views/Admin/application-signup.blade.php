@extends('Admin.layouts.digitalclass')
@section('content')
@section('title', 'Admin Register')
@section('og_image', 'https://cdn.digitalclassworld.com/public/assets/img/favicon.ico') 

@section('og_url', ''. url()->current().'')
@php

$currenturl = url()->full();

@endphp
<html lang="en">
  <head>
    <title>Admin Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  		<link rel="stylesheet" type="text/css" href="https://digitalclassworld.com/public/assets2024/style.css">



<style>

.input100 {
    font-family: Poppins-Medium;
    font-size: 15px;
    line-height: 1.5;
    color: #666;
    display: block;
    width: 100%;
    background: #f6f6f6;
    border: 1px solid #dee2e6;
    border-radius: 0px !important;
    padding: 0 30px 0 68px;
}
.wrap-login100{
    width:835px;
    height: 520px;
    padding: 30px 134px 20px 95px;
}


/* .container-login100{*/
/*    width:100%;*/
/*    min-height:80vh;*/
/*    display:-webkit-box;*/
/*    display:-webkit-flex;*/
/*    display:-moz-box;*/
/*    display:-ms-flexbox;*/
/*    display:flex;*/
/*    flex-wrap:wrap;*/
/*    justify-content:center;*/
/*    align-items:center;*/
/*    padding:15px;*/
/*    background:#ff6620 !important;*/
/*    background:-webkit-linear-gradient(-135deg,#c850c0,#4158d0);*/
/*    background:-o-linear-gradient(-135deg,#c850c0,#4158d0);*/
/*    background:-moz-linear-gradient(-135deg,#c850c0,#4158d0);*/
/*    background: linear-gradient(-135deg,#ddd,#ddd) !important;*/
/*}*/

.login100-form-btn{
    
      border-radius:0px !important; 
}

.login100-form {
    width: 100% !important;
}

#btn_login_button:hover{
        border-color: #ff6620 !important;
    background: #ffffff !important;
    display: block;
    margin: auto;
    border: 1px solid #ff6620;
    border-radius: 0px;
    color: #ff6620 !important;
}



 @media screen and (max-width: 600px) {
     
           header{
       display:none;
   }
   
   footer{
       display:none;
   
   }
   
     #mob_slider{
        display:none; 
     }
     .page-wrapper{
         background:#ebebeb;
     }
     .header{
         display:none;
     }
     .footer{
       display:none;  
     }
     
 #google_sign_auth{
        margin-left:5% !important;
    }
 }
   section{
        background:url(https://static.zohocdn.com/iam/v2/components/images/bg.49756b7c711696d95133fa95451f8e13.svg);
    }
    
     @media screen and (min-width: 967px) {
         .mob_logo2{
             display:none;
         }

#row_main{
    width: 890px;
    
}
#container_login{
    padding:2rem;
}

 #google_sign_auth{
        margin-left:22% !important;
    }
    }
</style>
   
  </head>
  <body>
     
<br>
 <section style="  margin-top: -25px;">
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
                   
                    <div class="col-lg-6" style="margin-top:1%;border-right:1px solid #ddd5d5;">
                        <div class="right-signin" style="padding:20px;">
                            @if(session()->has('successMsg'))
    <div class="alert alert-success">
        {{ session()->get('successMsg') }}
    </div>
@endif


    <div class="head-sign">
        <h3>Sign Up</h3>
        <span>to Access Business Partner Dashboard</span>
    </div><br>
    <!-- <div class="mb-3" id="google_sign_auth">-->
    <!--        <div id="g_id_onload"-->
    <!--     data-client_id="70354484269-pd6es399m3k7ionqob5vn08t1sc0oro9.apps.googleusercontent.com"-->
    <!--      data-callback="handleCredentialResponse"-->
    <!--     data-auto_prompt="false">-->
    <!--  </div>-->
    <!--  <div class="g_id_signin"-->
    <!--     data-type="standard"-->
    <!--     data-size="large"-->
    <!--     data-theme="outline"-->
    <!--     data-text="sign_in_with"-->
    <!--     data-shape="rectangular"-->
    <!--     data-logo_alignment="left">-->
    <!--  </div>-->
    <!--</div>-->
    <!--        <p class="text-center">Or</p>-->

       <form class="login100-form validate-form" id="signup" method="POST">
          @csrf
          <input type="hidden" name="source" value="{{$currenturl}}" id="source"  /><br>
            <p class=" " style="color:#000;font-weight:700;margin-bottom:20px;"> Get Start to Create Partner Account. </p>
            <div class="mb-2" >
              <input class="form-control" type="text" name="business_name" id="business_name"  required  placeholder="Institute Name" style="    background: #f6f6f6;
    height: 50px;
    box-shadow: none !important;
    border: 1px solid #dee2e6;
    border-radius: 2px;">
              
            </div>
            <div class="mb-2" >
              <input class="form-control" type="email" name="email" id="email"   required  placeholder="Email address"  style="    background: #f6f6f6;
    height: 50px;
    box-shadow: none !important;
    border: 1px solid #dee2e6;
    border-radius: 2px;">
              
            </div>
            <div class="mb-2" >
              <input class="form-control" type="password" name="password" id="password" minlength="6" placeholder="Password" required id="password" style="    background: #f6f6f6;
    height: 50px;
    box-shadow: none !important;
    border: 1px solid #dee2e6;
    border-radius: 2px;">
    <a href="javascript:void(0);" style="float:right;  " class="show_password"  ><img width="30" height="30" src="https://img.icons8.com/material-outlined/24/visible--v1.png" style="padding: 2px;
    margin-top: -64px;padding:5px;" alt="visible--v1"/></a>
              <span class="focus-input100"></span>
              <span class="symbol-input100">
           
              </span>
            </div>
            <div class="mb-2" >
              <input class="form-control" type="text" name="contact" id="contact" minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" placeholder="Mobile" maxlength="10" style="    background: #f6f6f6;
    height: 50px;
    box-shadow: none !important;
    border: 1px solid #dee2e6;
    border-radius: 2px;">
             
             
              <span><button id="send_otp" type="button" class="btn btn-success" style="color:#ffffff;float:right;width:75px !important;min-width:70px !important;padding: 5px;height: 45px;margin-top: -47px;margin-right: 2px;font-weight: 400;border-radius: 5px;font-size: 12px;">Get OTP <span id="send_timer_code"></span>
                  </button></span>
            </div>
            <div class="mb-2">
              <button type="button" id="resend_code" class="btn btn-link" style="width: max-content;color:blue;display:none;font-size: 14px;font-weight:500;text-decoration:underline;">Resend OTP  <span id="resend_timer_code"></span></button>
              </div>

                 
            <div class="mb-2" data-validate="Password is required">
              <input class="form-control" type="text"id="otp"   placeholder="Enter OTP" oninput="numberOnly(this.id);" maxlength="6" style="    background: #f6f6f6;
    height: 50px;
    box-shadow: none !important;
    border: 1px solid #dee2e6;
    border-radius: 2px;">
              <span class="focus-input100"></span>
              <span class="symbol-input100">
              </span>
            </div>
            <p id="msg_success"style="font-size: 13px;margin-top:10px;margin-top: 15px;color: green;font-weight: 500;display:none;margin-bottom: 5px;"></p>
           <p id="msg_failed"style="font-size: 13px;margin-top:10px;margin-top: 15px;color: red;font-weight: 500;display:none;margin-bottom: 5px;"></p>
            <div class="container-login100-form-btn">
              <button class="btn btn-primary" id="btn_submit" disabled style="width: -webkit-fill-available;
    font-weight: bold;
    font-size: 18px;"> Register </button>
            </div>
            
            <br>
                        <p class="text-center" style="margin-bottom:15px;"> Already have an Account!</p>

            <div class="text-center p-t-20" style="margin-bottom:15px;">
              <a class="btn btn-outline-danger" href="/application/login" id="btn_login_button" style="    border-color: #cccccc;
    display: block;
    margin: auto;
    font-size:18px;
    font-weight:500;
    border: 1px solid #cccccc;
    border-radius: 0px;
    color: #30363c;"> Login Here
              </a>
            </div>
          </form>
 
                        </div>
                        </div>
                    
                    
                    <div class="col-lg-6" id="mob_slider">
                        <div class="left-slider" style="margin-top:25% ! important;padding:50px;">
                            <div id="carouselBanner" class="carousel slide" data-ride="carousel">
<ol class="carousel-indicators">
<li data-target="#carouselBanner" data-slide-to="0" class="active"></li>
<li data-target="#carouselBanner" data-slide-to="1" class=""></li>

</ol>
<div class="carousel-inner">

<div class="carousel-item active">
<a href="javascript:void(0);">
<img class="d-block w-100" src="{{asset('logslide1.png')}}" alt="First slide">
</a>
</div>


<div class="carousel-item">
<a href="javascript:void(0);">
<img class="d-block w-100" src="{{asset('logslide2.jpg')}}" alt="Secound slide">
</a>
</div>


</div>

</div>
                         


                        </div>
                    </div>
                </div>
            </div>
        </div>
          <div id="g_id_onload"
     data-client_id="70354484269-pd6es399m3k7ionqob5vn08t1sc0oro9.apps.googleusercontent.com"
     data-callback="handleCredentialResponse">
</div>
   </section>
       



<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
   
      <script async src="https://www.googletagmanager.com/gtag/js?id=G-P5W4L5XKQH"></script>
    <script>
    
    var utm_url= $("#source").val();
    var utm_valueall = utm_url.split('?');
     var utm_value_source=utm_valueall[1];
     
     
    
    document.addEventListener('DOMContentLoaded', function() {
// Check if the session already exists
if (!localStorage.getItem('utm_session')) {
   
    var random5DigitNumber = Math.floor(10000 + Math.random() * 90000);
    
   
    var utm_value = utm_value_source + random5DigitNumber;
    localStorage.setItem('utm_session', utm_value);
   
} else {
    // Session already exists
    var utm_session = localStorage.getItem('utm_session');
    
}
});



console.log(localStorage.getItem('utm_session2'));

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


fd.append('source',  utm_value_source);

fd.append('business_name', $("#business_name").val());
fd.append('email', $("#email").val());
fd.append('contact', $("#contact").val());
fd.append('password', $("#password").val());
fd.append('login_from', 'Application');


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
$(".spinner-border-sm").css("display","none");


gtag('event', 'Partner_Registration', {
'method': 'OnSite'
});



fbq('track', 'Partner_Registration', {
content_name: 'Partner_Registration'
});




location.href = '/admin';

    
    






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

// Do timeout stuff here
$("#msg_success").css("display", "none");
$("#msg_failed").css("display", "none");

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

// Do timeout stuff here

$("#msg_success").css("display", "none");
$("#msg_failed").css("display", "none");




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
   swal("Please input 10 Digit!", "Mobile number required!", "error");

$("#msg_failed").css("display", "block");
$("#msg_failed").fadeOut(4300);




}else{



var number = code+number;

$.ajax({
   url: "/admin/business-listing/send_otp",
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
   
   
    $("#msg_success").text("We have send OTP on your register mobile number !");
    $("#msg_success").css("display", "block");
    $("#msg_success").fadeOut(4300);   
       
   }else{
       
     $("#msg_success").css("display", "none");
     $("#msg_failed").css("display", "block");
     $("#msg_failed").text("It look likes your account is already created with us. please go to signin page and login to continue !");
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
url: "/admin/business-listing/verify_otp_signup",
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


swal("Great!", "OTP verification successfully done !", "success");

$("#msg_success").css("display", "block");

$("#send_timer_code").text("");

$("#resend_code").css("display","none");
$("#send_otp").css("display","none");

$("#btn_submit").removeAttr('disabled');





        
}else{
        
        
}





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
        sd.append('source',  utm_value_source);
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
</script>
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
</script>
  </body>
</html>
@endsection