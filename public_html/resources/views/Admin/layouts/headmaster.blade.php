
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="Cache-control" content="public">
  <meta name="author" content="https://digitalclassworld.com" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
<script> 


</script>



  <title>@yield('title', 'VCEC | Vinayak Computer Education Center')</title>
  <meta name="description" content="@yield('description', 'VCEC - Vinayak Computer Education Center, An ISO 21001:2025 Certified Institute')"/>
  <link rel="canonical" href="@yield('canonical')"/>
  <meta name="robots" content="noindex,nofollow">


  <meta property="og:title" content="@yield('og_title')"/>
  <meta property="og:type" content="@yield('og_type')"/>
  <meta property="og:image" content="@yield('og_image')">
  <meta property="og:url" content="@yield('og_url')"/>
  <meta property="og:description" content="@yield('og_description')"/>
  <meta property="og:locale" content="en_US" />
  <meta property="og:site_name" content="Digital Class"/>
  <meta property="og:image:type" content="image/png"/>
  

  <meta name="twitter:card" content="summary" />
  <meta name="twitter:title"content="@yield('title')" />
  <meta name="twitter:description" content="@yield('description')" />
  <meta name="twitter:url" content="@yield('og_url')">
  <meta name="twitter:site" content="@DigitalClassIN" />
  <meta name="twitter:creator" content="@DigitalClassIN" />
  
  


  <script type='application/ld+json'> 
    {
      "@context": "http://www.schema.org",
      "@type": "WebSite",
      "name": "Digital Class",
      "alternateName": "Digital Class E-Learning Marketplace",
      "url": "https://digitalclassworld.com/e-learning/"
    }
  </script>


  <link rel="preconnect" href="https://digitalclassworld.com/e-learning/" />
  <link rel="dns-prefetch" href="https://digitalclassworld.com/e-learning/" />




  <!-- Custom CSS -->
  <link rel="stylesheet" href="https://cdn.digitalclassworld.com/e-learning/public/assets/css/styles.css">


  <link rel="stylesheet" href="https://cdn.digitalclassworld.com/e-learning/public/assets/css/login_style.css">

 <link rel="stylesheet"  href="https://digitalclassworld.com/public/assets/css/newheaderstyle.css">
 
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />



  <link rel="apple-touch-icon" sizes="57x57" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="60x60" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="72x72" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="76x76" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="114x114" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="120x120" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="144x144" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="152x152" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="apple-touch-icon" sizes="180x180" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="icon" type="image/png" sizes="192x192"  href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="icon" type="image/png" sizes="32x32" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="icon" type="image/png" sizes="96x96" href="{!! asset('public/assets/img/favicon.ico') !!}">
  <link rel="icon" type="image/png" sizes="16x16" href="{!! asset('public/assets/img/favicon.ico') !!}">

  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="msapplication-TileImage" content="{!! asset('public/assets/img/favicon.ico') !!}">
  <meta name="theme-color" content="#ff6620">
  <meta name="msapplication-TileColor" content="#da532c">
  <meta name="theme-color" content="#ffffff">

  <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=60125d117c7d460011f75ba7&product=inline-share-buttons" async="async"></script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-P5W4L5XKQH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-P5W4L5XKQH');
</script>

<style>
*{
    font-family: 'Inter', sans-serif; 
}
body{
    font-family: 'Inter', sans-serif; 
}

  html {
    scroll-behavior: smooth;
  }

  .toast {
    padding: 15px 20px;
    color: #fff;
/*background: rgba(0, 0, 10, 0.7);*/
background :#000000;
display: inline-block;
position: fixed;
top: -100px;
right: 25px;
opacity: 0;
font-size:1em;
font-weight:bold;
transition: all 0.4s ease-out;
border-radius: 10px;



}
ul#menu li {
  display:inline;
}




.video-play-button {
  position: absolute;
  z-index: 10;
  top: 50%;
  left: 50%;
  transform: translateX(-50%) translateY(-50%);
  box-sizing: content-box;
  display: block;
  width: 32px;
  height: 44px;
/* background: #fa183d; */
border-radius: 50%;
padding: 18px 20px 18px 28px;
}

.video-play-button:before {
  content: "";
  position: absolute;
  z-index: 0;
  left: 50%;
  top: 50%;
  transform: translateX(-50%) translateY(-50%);
  display: block;
  width: 80px;
  height: 80px;
  background: #ba1f24;
  border-radius: 50%;
  -webkit-animation: pulse-border 1500ms ease-out infinite;
  animation: pulse-border 1500ms ease-out infinite;
}

.video-play-button:after {
  content: "";
  position: absolute;
  z-index: 1;
  left: 50%;
  top: 50%;
  transform: translateX(-50%) translateY(-50%);
  display: block;
  width: 80px;
  height: 80px;
  background: #fa183d;
  border-radius: 50%;
  transition: all 200ms;
}

.video-play-button:hover:after {
  background-color: #da0528;
}

.video-play-button img {
  position: relative;
  z-index: 3;
  max-width: 100%;
  width: auto;
  height: auto;
}

.video-play-button span {
  display: block;
  position: relative;
  z-index: 3;
  width: 0;
  height: 0;
  border-left: 32px solid #fff;
  border-top: 22px solid transparent;
  border-bottom: 22px solid transparent;
}

@-webkit-keyframes pulse-border {
  0% {
    transform: translateX(-50%) translateY(-50%) translateZ(0) scale(1);
    opacity: 1;
  }
  100% {
    transform: translateX(-50%) translateY(-50%) translateZ(0) scale(1.5);
    opacity: 0;
  }
}

@keyframes pulse-border {
  0% {
    transform: translateX(-50%) translateY(-50%) translateZ(0) scale(1);
    opacity: 1;
  }
  100% {
    transform: translateX(-50%) translateY(-50%) translateZ(0) scale(1.5);
    opacity: 0;
  }
}
.video-overlay {
  position: fixed;
  z-index: -1;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.8);
  opacity: 0;
  transition: all ease 500ms;
}

.video-overlay.open {
  position: fixed;
  z-index: 1000;
  opacity: 1;
}

.video-overlay-close {
  position: absolute;
  z-index: 1000;
  top: 15px;
  right: 20px;
  font-size: 36px;
  line-height: 1;
  font-weight: 400;
  color: #fff;
  text-decoration: none;
  cursor: pointer;
  transition: all 200ms;
}

.video-overlay-close:hover {
  color: #fa183d;
}

.video-overlay iframe {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translateX(-50%) translateY(-50%);
/* width: 90%; */
/* height: auto; */
box-shadow: 0 0 15px rgba(0, 0, 0, 0.75);
}

.bucket{

  display: block;
  -moz-border-radius: 6px;
  -webkit-border-radius: 6px;
  border-radius: 6px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
  -moz-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
  -webkit-box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
}

a.add-to-cart {
  width: 216px;
  height: 48px;
  background: #ffab00;
  font-size: 18px;
  line-height: 48px;
  letter-spacing: 2px;
  color: rgb(255, 255, 255);
  text-transform: uppercase;
  -moz-border-radius: 24px;
  -webkit-border-radius: 24px;
  border-radius: 24px;
  text-decoration: none;
  text-align: center;
  left: 24px;
  position: absolute;
  top: 48px;
  display: block;
  box-shadow: 0 3px 6px rgba(255, 171, 0, 0.16), 0 3px 6px rgba(255, 171, 0, 0.23);
  -moz-box-shadow: 0 3px 6px rgba(255, 171, 0, 0.16), 0 3px 6px rgba(255, 171, 0, 0.23);
  -webkit-box-shadow: 0 3px 6px rgba(255, 171, 0, 0.16), 0 3px 6px rgba(255, 171, 0, 0.23);
}

a.add-to-cart.size {
  width: 48px;
  left: 108px;
  font-size: 0;
  color: #e7bb45;
  letter-spacing: 0;
  -webkit-transition: .2s linear;
  -moz-transition: .2s linear;
  -ms-transition: .2s linear;
  -o-transition: .2s linear;
  transition: .2s linear;
}

a.add-to-cart.hover {
  -webkit-transition: .2s linear;
  -moz-transition: .2s linear;
  -ms-transition: .2s linear;
  -o-transition: .2s linear;
  transition: .2s linear;
  -webkit-transform: rotate(180deg);
  -moz-transform: rotate(180deg);
  -ms-transform: rotate(180deg);
  -o-transform: rotate(180deg);
  transform: rotate(180deg);
  -webkit-transform-origin: 108px 24px;
  -moz-transform-origin: 108px 24px;
  -o-transform-origin: 108px 24px;
  -ms-transform-origin: 108px 24px;
  transform-origin: 108px 24px;
}

a.cart {
  width: 40px;
  height: 40px;
  -moz-border-radius: 36px;
  -webkit-border-radius: 36px;
  border-radius: 36px;
  font-size: 18px;
  text-align: center;
  color: #616161;
  text-decoration: none;
  position: absolute;
  right: 24px;
  top: 36px;
  display: block;
  background: url(http://images.vfl.ru/ii/1484930184/14435803/15757225.png
  ) center no-repeat;
  background-size: 30px;
  box-shadow: 0 3px 6px rgba(97, 97, 97 0.16), 0 3px 6px rgba(97, 97, 97 0.23);
  -moz-box-shadow: 0 3px 6px rgba(97, 97, 97 0.16), 0 3px 6px rgba(97, 97, 97 0.23);
  -webkit-box-shadow: 0 3px 6px rgba(97, 97, 97 0.16), 0 3px 6px rgba(97, 97, 97 0.23);
}

a.cart > span {
  width: 24px;
  height: 24px;
  font-size: 16px;
  color: #fff;
  line-height: 24px;
  position: absolute;
  -moz-border-radius: 12px;
  -webkit-border-radius: 12px;
  border-radius: 12px;
  display: block;
  transform: scale(0);
  -o-transform: scale(0);
  -ms-transform: scale(0);
  -moz-transform: scale(0);
  -webkit-transform: scale(0);
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  margin: auto;
  background: #ffab00;
  box-shadow: 0 3px 6px rgba(255, 171, 0, 0.16), 0 3px 6px rgba(255, 171, 0, 0.23);
  -moz-box-shadow: 0 3px 6px rgba(255, 171, 0, 0.16), 0 3px 6px rgba(255, 171, 0, 0.23);
  -webkit-box-shadow: 0 3px 6px rgba(255, 171, 0, 0.16), 0 3px 6px rgba(255, 171, 0, 0.23);
}

a.cart > span.counter {
  left: 48px;
  bottom: 48px;
  -webkit-transition: .2s linear;
  -moz-transition: .2s linear;
  -ms-transition: .2s linear;
  -o-transition: .2s linear;
  transition: .2s linear;
  transform: scale(1);
  -o-transform: scale(1);
  -ms-transform: scale(1);
  -moz-transform: scale(1);
  -webkit-transform: scale(1);
}


li{
  font-family: 'Poppins';
}

p{
  font-family: 'Poppins';
}
h1{
  font-family: 'Poppins';
}
h2{
  font-family: 'Poppins';
}
h3{
  font-family: 'Poppins';
}
h4{
  font-family: 'Poppins';
}
h5{
  font-family: 'Poppins';
}
h6{
  font-family: 'Poppins';
}









.cookie-container {
 display: none;
 position: fixed;
 bottom: -100%;
 left: 0;
 right: 0;
 background: #000;
 color: #f5f6fa;
 padding: 0 32px;
 box-shadow: 0 -2px 16px rgba(47, 54, 64, 0.39);

 transition: 400ms;
}

.cookie-container.active {
  bottom: 0;
}

.cookie-container a {
  color: #f5f6fa;
}

.cookie-btn {
  background: #ff6620;
  border: 0;
  color: #f5f6fa;
  font-size: 18px;
  cursor: pointer;
  width: auto;
  
  font-weight: bold;
  border-radius: 3px;
}


.btn-secondary.active, .btn-secondary:active, .show>.btn-secondary.dropdown-toggle{
  
  border-color: #ff6620;
}

.btn-secondary.active, .btn-secondary:active, .btn-secondary:focus, .btn-secondary.disabled.active, .btn-secondary.disabled:active, .btn-secondary.disabled:focus{
  
  border-color: #ff6620;
}

#loader {
  border: 7px solid #f8f8f8;
  border-radius: 50%;
  border-top: 5px solid #ccc;
  width:55px;
  height: 55px;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}

.center {
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  margin: auto;
}
.navigation-portrait .nav-toggle {
    display: block;
}
@media only screen and (max-width: 600px) {
  .logo_normal {
    margin-left: 100px;
  }
  #main_logo{
      margin-left: 88px !important;
          height: 35px;
  }
}

   @media screen and (max-width: 643px) {
         .topmenubarone{
         display:none;
         }
         #searchbar{
         display:none;
         }
                 #side_slider {
         display:none;
  }
         #group_brands{
         display:none;
         }
         }
         
         
         .topmenubarone {
            background: #f5f5f5;
            padding: 7px 2px 2px 2px;
            
        }
        
        .topbannermenu {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            padding-top: 9px;
            font-size: 15px;
            height: 55px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .topbannermenu li {
            display: inline-grid;
            font-size: 15px;
            margin-left: 20px;
        }
        .padding{
            
            padding: 1px 5px;
        }
         .main-menu nav ul li a{
             font-size:15px;
             line-height:20px;
         }
     
       #headerbottom{
        padding-left:1rem !important;
    }
    
</style>


<script id="mcjs">!function(c,h,i,m,p){m=c.createElement(h),p=c.getElementsByTagName(h)[0],m.async=1,m.src=i,p.parentNode.insertBefore(m,p)}(document,"script","https://chimpstatic.com/mcjs-connected/js/users/5561feb6a7400dca0f5970101/26ebdffbb52e312c0d6495c00.js");</script>

</head>

<body class="red-skin">
  
 
    <div id="preloader"><div class="preloader"><span></span><span></span></div></div>
    
    <div id="main-wrapper">

@if(!empty($studentsess))
@foreach($studentsess as $data)
<input type="hidden" name="studentsession" value="{{$data->id}}" />
@endforeach

@else

@endif
<br>
   <div class="topmenubarone" style="padding: 0px 2px 2px 2px;">
            <div class="container-lg" style="background: #ebebeb;" >
               <ul class="topbannermenu">
                  <li style="" class="dropdownmenu">
                     <a style="font-weight:300;color:black;font-size:13px !important;" href="https://digitalclassworld.com/e-learning/tutor-signup?utm_source=home_header&utm_medium=main_domain" class="dropbtntop">Sell Courses</a>&emsp;
                     
                     <!-- <div class="dropdown-content-menu">
                        <a style="font-size:15px;" href="https://digitalclassworld.com/e-learning/tutor-signup">Sell Courses</a>
                        <a style="font-size:15px;" href="#">Sell Products</a>
                        </div> -->
                  </li>
                  <li style="" class="dropdownmenu">
                  <a style="font-weight:300;color:black;font-size:13px !important;" href="https://digitalclassworld.com/business-listing/why-join-us" class="dropbtntop">List Business</a>
                  </li>
                  <li  style="padding:0px 5px 0px 0px !important;"><a style="font-weight:300;color:black;font-size:13px !important; " href="https://digitalclassworld.com/business-listing/admission-partner-program">Join Admission Partner</a></li>
                  <li>
                     <!--<div class="d-none d-lg-flex social-links align-items-center" style="display: flex!important;">-->
                     <!--   <a style=";font-size:12px;font-weight:300;color:black;" href="https://twitter.com/digitalclassin" class="twitter padding"><i class="fa-brands fa-twitter"></i></a>-->
                     <!--   <a  style="font-size:12px;font-weight:300;color:black;" href="https://www.youtube.com/digitalclass" class="twitter padding"><i class="fa-brands fa-youtube"></i></a>-->
                     <!--   <a  style="font-size:12px;font-weight:300;color:black;"href="https://www.facebook.com/digitalclassin/" class="facebook padding"><i class="fa-brands fa-facebook"></i></a>-->
                     <!--   <a  style="font-size:12px;font-weight:300;color:black;" href="https://www.instagram.com/digitalclassin/" class="instagram padding"><i class="fa-brands fa-instagram"></i></a>-->
                     <!--   <a  style="font-size:12px;font-weight:300;color:black;" href="https://www.linkedin.com/company/digitalclassin" class="linkedin padding"><i class="fa-brands fa-linkedin"></i></a>-->
                     <!--   <a style="font-size:12px;font-weight:300;color:black;" href="https://in.pinterest.com/digitalclassin/" class="linkedin padding"><i class="fa-brands fa-pinterest"></i></a>-->
                     <!--</div>-->
                  </li>
                  <li class="float-right" style="margin-right:15px;" ><a style="font-size:13px !important;font-weight:300;color:black;"  href="https://play.google.com/store/apps/details?id=com.horizzon.vcec&referrer=utm_source%3Dhome_header%26utm_medium%3Dmain_domain"  style="font-size:15px;">Download App<img src="https://img.icons8.com/material/24/null/smartphone.png" alt="smartphone"/></li>
                  </a>
               </ul>
            </div>
         </div> 
         <div class="container">
             
             
         </div>
      <header id="headermain" class="navbar navbar-sticky " style="position: relative;">
                
                
  
         <div class="header-bottom sticky-bar clearfix" style="height: 55px;">
        <div class="d-flex">
            <div class="row " id="headerbottom" style="">
                <div class="" style="flex: 0 0 auto;;
                ">
                    <div class="logo">
                        <a href="https://digitalclassworld.com/">
                    
            <img src="https://digitalclassworld.com/public/logonew.png" height="35px;" width="156px" alt="Digital Class" id="main_logo" Style="
 
       "
         > 
    
    
                        </a>
                    </div>
                </div>
    <!--             <div class="p-2 flex-grow-1">-->
    <!--                 <div class="menu-car-wrap">-->
    <!--                     <div class="main-menu">-->
    <!--                         <nav>-->
    <!--                             <ul>-->
    <!--                                  <li ><a style="color: black;font-weight: 600;" href="#" >Category<i class="fa fa-angle-down"></i></a>-->
    <!--                                        <ul class="submenu">-->
    <!--  <li>-->
    <!--    <a class="dropdown-item" style="border-bottom: 0px !important;font-size:12px;" href="https://digitalclassworld.com/e-learning/"> Online Courses </a>-->
    <!--    <ul class="submenu" style="left: 100% !important; width:700px;margin-top:-33%;">-->
    <!--      <div class="d-flex flex-row mb-3"  style="">-->
    <!--        <div class="" style="border-right:1px solid  #ddddbb !important;">-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;font-family: 'Inter', sans-serif;" href="https://digitalclassworld.com/e-learning/categories/15/accounts-and-finance">&emsp;Accounts & Finance</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;font-family: 'Inter', sans-serif;" href="https://digitalclassworld.com/e-learning/categories/50/body-health-and-fitness">&emsp;Body Health & Fitness</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/47/business-administrations">&emsp;Business Administations</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/16/business-management">&emsp;Business Management</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/18/business-marketing">&emsp;Business Marketing</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/27/cbse">&emsp;CBSE</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/41/coding-for-kids">&emsp;Coding for Kids</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/44/competitive--exams">&emsp;Competitive Exams</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/51/computer-masters">&emsp;Computer Masters</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/33/corporate-training">&emsp;Corporate Training</a>-->
    <!--          </li>-->
    <!--        </div>-->
    <!--        <div class="" style="border-right:1px solid  #ddddbb !important;">-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/42/higher-academics">&emsp;Higher Academics</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/49/marketing">&emsp;Marketing</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/40/math-for-kids">&emsp;Math for Kids</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/11/medical">&emsp;Medical</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/39/office-tools">&emsp;Office Tools</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/19/personal-lifestyle">&emsp;Personal Lifestyle</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/17/personality-development">&emsp;Personality Development</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/38/reading-and-speaking">&emsp;Reading & Speaking</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/1/spoken-english">&emsp;Spoken English</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/43/state-board">&emsp;State Board</a>-->
    <!--          </li>-->
    <!--        </div>-->
    <!--        <div class="">-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/37/designing">&emsp;Designing</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/46/entrance-exam">&emsp;Entrance Exam</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/4/foreign-languages">&emsp;Foreign Languages</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/3/grade-k-to-12-academic">&emsp;Grade K to 12 Academic</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/42/higher-academics">&emsp;Higher Academics</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/30/icse">&emsp;ICSE</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/2/it-and-software-development">&emsp;IT & Software Development</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/10/kids">&emsp;Kids</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="font-size:12px;" style="border-bottom: 0px;" href="https://digitalclassworld.com/e-learning/categories/32/teachers-training">&emsp;Teachers Training</a>-->
    <!--          </li>-->
    <!--          <li>-->
    <!--            <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/e-learning/categories/12/dance-and-music">&emsp;Dance & Music</a>-->
    <!--          </li>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </ul>-->
    <!--  </li>-->
    <!--  <li>-->
    <!--    <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/business-listing/">&emsp;Institutions</a>-->
    <!--    <ul class="submenu" style="left: 100% !important; width:;margin-top:-33%;">-->
    <!--      <li>-->
    <!--        <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;font-weight:600;" href="https://digitalclassworld.com/business-listing/">&emsp;All</a>-->
    <!--        </a>-->
    <!--      </li>-->
    <!--      <li>-->
    <!--        <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/business-listing/coaching-institutes">&emsp;Coaching Institute</a>-->
    <!--      </li>-->
    <!--      <li>-->
    <!--        <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/business-listing/schools">&emsp;School</a>-->
    <!--      </li>-->
    <!--      <li>-->
    <!--        <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/business-listing/colleges">&emsp;collage/University</a>-->
    <!--      </li>-->
    <!--      <li>-->
    <!--        <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/business-listing/websites">&emsp;Ed.Tech Company</a>-->
    <!--      </li>-->
    <!--      <li>-->
    <!--        <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/business-listing/educational-apps">&emsp;Educational Apps</a>-->
    <!--      </li>-->
    <!--      <li>-->
    <!--        <a class="dropdown-item" style="border-bottom: 0px;font-size:12px;" href="https://digitalclassworld.com/business-listing/youtube-channels">&emsp;Youtubers</a>-->
    <!--      </li>-->
    <!--    </ul>-->
    <!--  </li>-->
    <!--</ul>-->
    <!--                                </li>-->
    <!--                             </ul>-->
    <!--                         </nav>-->
    <!--                     </div>-->
    <!--                 </div>-->
    <!--             </div>
                
    <!--            <div class="p-2" id="featured">-->
    <!--                <div class="menu-cart-wrap">-->
    <!--                    <div class="main-menu">-->
    <!--                        <nav style="display: table;font-family: 'Poppins';">-->
    <!--                            <ul id="remul">-->
                                  
                                  
                                      
                                    
                                   
                                    
                                    
    <!--                                <li style="" id="accountlil"><a href="https://digitalclassworld.com/cart_new"> -->
    <!--                                  <img src="https://img.icons8.com/material-outlined/24/null/shopping-cart--v1.png" alt="shopping"/>-->
                                    
    <!--                                </a></li>-->
    <!--                                <li style="margin-left:rem;"><a href=""> -->
    <!--                              <img src="https://img.icons8.com/material-outlined/24/null/hearts.png" alt="hearts" />-->
                                    
    <!--                                </a></li>-->
    <!--                                @if(Session::get('student_login')) -->
    <!--                                @foreach(session()->get('student_login') as $studentlogin)-->
                            
                             
    <!--                                <li><a href="#">{{$studentlogin->username}}<i class="fa fa-angle-down"></i></a>-->
                                     
    <!--                                    <ul class="submenu" style="width:380px;left: -109%;%;border-radius:2%;">-->
    <!--                                      <div class="d-flex flex-row mb-3" style="" >-->
    <!--                                        <div class="" style="border-right:1px solid  #ddddbb !important;">-->
                                                
    <!--                                                   <li  style="font-size:15px;font-weight:600;">&emsp;Login/Signup</li>-->
    <!--                                              <li style="padding-bottom:1px !important;"><a href="https://digitalclassworld.com/e-learning/tutor-signup?utm_source=home_header&utm_medium=main_domain" style="font-size:13px;">&emsp;Seller Account</a></li>-->
    <!--                                              <li><a href="https://admission-partner-program.digitalclassworld.in/admin/login">&emsp;Partner Account.</a></li>-->
    <!--                                              <li><a href="https://digitalclassworld.com/business-listing/login">&emsp;Business Listing Account</a></li>-->
    <!--                                        </div>-->
    <!--                                        <div class="">-->
    <!--                                      <li style="font-size:15px;font-weight:600;">Your Account</li>-->
    <!--                                      <li style="font-weight:300;"><a href="">&emsp;Your Account</a></li>-->
    <!--                                      <li><a href="https://digitalclassworld.com/cart_new" style="font-size:13px;">&emsp;Your Cart</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Wishlist</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Purchase</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Wishlist</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Recently Viewed</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Refferal </a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Recommendation </a></li>-->
    <!--                                         <li><a href="{{route('studentlogout')}}" style="font-size:13px;">&emsp;Logout </a></li>-->
                                          
    <!--                                        </div>-->
                                       
    <!--                                        </div>-->
                                          
                                          
                                           
    <!--                                    </ul>-->
    <!--                                </li>-->
    <!--                                     @endforeach-->
                                         
                                         
    <!--                                   @else -->
    <!--                                   <li><a style="color: black;font-weight: 600;" href="#">My Account<i class="fa fa-angle-down"></i></a>-->
    <!--                                    <ul class="submenu" style="width:380px;left: -230%;border-radius:2%;">-->
    <!--                                      <div class="d-flex flex-row mb-3" style="" >-->
    <!--                                        <div class="" style="border-right:1px solid  #ddddbb !important;">-->
    <!--                                                   <li  style="font-size:15px;font-weight:600;">&emsp;Login/Signup</li>-->
    <!--                                              <li style="padding-bottom:1px !important;"><a href="https://digitalclassworld.com/e-learning/student-signup?utm_source=student-login-page" style="font-size:13px;">&emsp;User/Student Account</a></a></li>-->
    <!--                                              <li style="padding-bottom:1px !important;"><a href="https://digitalclassworld.com/e-learning/tutor-signup?utm_source=home_header&utm_medium=main_domain" style="font-size:13px;">&emsp;Seller Account</a></li>-->
    <!--                                              <li><a href="https://admission-partner-program.digitalclassworld.in/admin/login">&emsp;Partner Account.</a></li>-->
    <!--                                              <li><a href="https://digitalclassworld.com/business-listing/login">&emsp;Business Listing Account</a></li>-->
    <!--                                        </div>-->
    <!--                                        <div class="">-->
    <!--                                      <li style="font-size:15px;font-weight:600;">Your Account</li>-->
    <!--                                      <li style="font-weight:300;"><a href="">&emsp;Your Account</a></li>-->
    <!--                                      <li><a href="https://digitalclassworld.com/cart_new" style="font-size:13px;">&emsp;Your Cart</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Wishlist</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Purchase</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Wishlist</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Recently Viewed</a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Refferal </a></li>-->
    <!--                                      <li><a href="" style="font-size:13px;">&emsp;Your Recommendation </a></li>-->
                                       
                                          
    <!--                                        </div>-->
                                       
    <!--                                        </div>-->
                                          
                                          
                                           
    <!--                                    </ul>-->
    <!--                                </li>-->
    <!--                                   @endif-->
    <!--                                </li>-->
                              
    <!--                            </ul>-->
    <!--                        </nav>-->
    <!--                    </div>-->
                      
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <div class="mobile-menu-area">-->
    <!--            <div class="mobile-menu">-->
    <!--                <nav id="mobile-menu-active">-->
    <!--                    <ul class="menu-overflow">-->
    <!--                        <li><a href="#nav">HOME</a>-->
                               
    <!--                        </li>-->
    <!--                        <li><a href="">Offer</a></li>-->
                       
                                
    <!--                        </li>-->
    <!--                        <li><a href="#">My Account</a>-->
    <!--                            <ul>-->
    <!--                                <li><a href="">My Profile</a></li>-->
    <!--                                <li><a href="">My Booking</a></li>-->
    <!--                                <li><a href="">My Wallet</a></li>-->
    <!--                                <li><a href="event-details.html">My Cart</a></li>-->
    <!--                                <li><a href="">Wishlist</a></li>-->
    <!--                                <li><a href="">Recently Viewed</a></li>-->
    <!--                                <li><a href="">Need Help</a></li>-->
                                   
    <!--                            </ul>-->
    <!--                        </li>-->
                  
    <!--                    </ul>-->
    <!--                </nav>-->
    <!--            </div>-->
    <!--        </div>-->
        </div>
    </div>
        
    </div>

        
        </header>


 <!-- End Navigation -->
 <div class="clearfix"></div>            

 <div class="clearfix"></div>




 @yield('content')



<footer class="footer-area" style="background-color: #06132a;opacity: 0.89;">
    <div class="footer-top bg-img default-overlay pt-130 " style="">
        <div class="container">
            <div class="row" style="" >
              <div class="col-lg-1 col-md-6 col-sm-6" style="height: 260px;" id="top_div"></div>
                <div class="col-lg-3 col-md-6 col-sm-6" style="height: 260px;">
                    <div class="footer-widget">
                       
                        <div class="footer-about" style="">
                            <a href="https://digitalclassworld.com/">
                            <img src="https://digitalclassworld.com/public/logonew.png" alt="Digital Class" style="height: 49px;width: 188px;    background-blend-mode: color-burn;"></a>
                       </a>
                            <div class="f-contact-info">
                                <!-- <div class="single-f-contact-info">
                                    <i class="fa fa-home"></i>
                                    <span>Your Address Gose Here</span>
                                </div> -->
                                <div class="single-f-contact-info" style="     margin-top: 23px;   font-size: 12px;
                                            font-weight: 500;">
                                    <i style="color:#ff6620 !important;" class="fa fa-envelope"></i>
                                    <span ><a style="color:white !important;" href="mailto:support@digitalclassworld.com">support@digitalclassworld.com</a></span>
                                </div>
                               
<!--                                 <div class="single-f-contact-info" style="    font-size: 12px;-->
<!--    font-weight: 500;">-->
<!--                                    <i style="color:#ff6620 !important;" class="fa fa-home"></i>-->
<!--                                    <span style="color:white;">2nd Floor Poojan Complex, Nr<br>&ensp; &ensp;Rajhans Cinema,-->
<!--Shukan Cross<br>&ensp;&ensp; Road Nikol</span>-->
<!--                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>
                <!--<div class="col-lg-1"></div>-->
                <div class="col-lg-2 col-md-3 col-sm-6" style="height: 260px;">
                    <div class="footer-widget">
                        <div class="footer-title">
                            <h4 style="color:white !important;     font-weight: 500; ">QUICK LINK</h4>
                        </div>
                        <div class="footer-list" style="font-size: 13px;">
                            <ul>
                                <li><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/business-listing/schools">Schools</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/business-listing/colleges">Colleges</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/business-listing/websites">Websites</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/business-listing/youtube-channels">Youtube Channels</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/business-listing/educational-apps">Educational Apps</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/business-listing/coaching-institutes">Coaching Institutes</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                 <div class="col-lg-3 col-md-3 col-sm-6"  style="height: 260px;">
                    <div class="footer-widget negative-mrg-30 " style="height: 260px;">
                        <div class="footer-title">
                            <h4 style="color:white !important;    font-weight: 500;">COURSES CATEGORIES</h4>
                        </div>
                        <div class="footer-list" style="font-size: 13px;">
                            <ul>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/e-learning/categories/1/spoken-english">Spoken English</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/e-learning/categories/2/it-and-software-development">IT & Software Development</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/e-learning/categories/3/grade-k-to-12-academic">Grade K to 12 Academic</a></li>
                                <li><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/e-learning/categories/4/foreign-languages">Foreign Languages</a></li>
                                <li ><a style="color:white !important;margin-top: 10px !important;" href="https://digitalclassworld.com/e-learning/categories/15/accounts-and-finance">Competitive Exams</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
               
            
                <div class="col-lg-3 col-md-6 col-sm-12" style="height: 260px;">
                    <div class="footer-widget mb-40">
                        <div class="footer-title">
                            <h4 style="color:white !important;     font-weight: 500;   padding-bottom: 20px;">News Latter</h4>
                        </div>
                        <div class="subscribe-style">
                            <p style="color:white !important;">Subscribe to our newsletter for latest update</p>
                            <div id="mc_embed_signup" class="subscribe-form">
                                <form method="post" id="news_form" enctype="multipart/form-data" >
                                    <div id="mc_embed_signup_scroll" class="mc-form">
                                        <input class="email" type="email" required="" placeholder="Your E-mail Address" name="email" value="" style="    background: #ffffff;
    border: none;
    height: 43px;
    padding: 2px 20px;
    font-size: 14px;
    color: #333;
">
                                        <div class="clear">
                                            <input id="mc-embedded-subscribe" class="button" type="submit" 
                                            style="    width: auto;
    font-weight: bold;
    text-transform: uppercase;
    color: #ff6620;
    height: auto;
    padding: 9px 40px;
    margin-top: 20px;
    font-size: 14px;
    letter-spacing: 0.5px;">
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom pt-15 pb-15" style=" background-color: #ff6620">
        <div class="container">
            <div class="row align-items-center d-flex" style="font-family: roboto sans-serif;
    font-weight: 500;">
                        <div class="col-lg-1 col-md-12"></div>
                <div class="col-lg-4 col-md-12">
                    <div class="copyright">
                        <p style="color:white !important;font-size: 16px;font-weight: 400;">
                            Copyright ©
                            <a href="https://digitalclassworld.com/" style="color:white !important;">DIGITAL CLASS</a>
                            . All Right Reserved.
                        </p>
                    </div>
                </div> 
        
                <div class="col-lg-6 col-md-12">
                    <div class="footer-menu-social" style="display:flex;  margin-left: 34px;
    position: relative;">
                        <div class="footer-menu">
                            <ul class="d-flex">
                                <li style="color:white !important;font-size: 16px;margin-top: 10px;"><a href="https://digitalclassworld.com/privacy/" style="color:white !important;">Privacy & Policy</a></li>&emsp;
                                <li style="    margin-top: 10px;"><a href="#" style="color:white !important;font-size: 16px;">Terms & Conditions of Use</a></li>
                            </ul>
                        </div>
                        <div class="footer-social" style="margin-left: 34px !important;position:relative;">
                            <ul class="d-flex">
                                <li style="padding: 4px;"><a class="facebook" href="https://facebook.com/digitalclassin/" style="    display: inline-block;
    width: 40px;
    height: 36px;
    background-color: #fff;
    border-radius: 100%;
    text-align: center;
    line-height: 37px;
    font-size: 24px;"><i  style="color: #0054a6;"class="fab fa-facebook"></i></a></li>
                                <li style="padding: 4px;"><a class="youtube" href="https://youtube.com/digitalclass" style="    display: inline-block;
    width: 40px;
    height: 36px;
    background-color: #fff;
    border-radius: 100%;
    text-align: center;
    line-height: 37px;
    font-size: 24px;"><i style="color: #c4302b" class="fab fa-youtube"></i></a></li>
                                <li style="padding: 4px;"><a class="twitter" href="https://twitter.com/digitalclassin" style="    display: inline-block;
    width: 40px;
    height: 36px;
    background-color: #fff;
    border-radius: 100%;
    text-align: center;
    line-height: 37px;
    font-size: 24px;"><i style="color: #38a1f3;" class="fab fa-twitter"></i></a></li>
                                <li style="padding: 4px;"><a class="google-plus" href="https://instagram.com/digitalclassin/" style="    display: inline-block;
    width: 40px;
    height: 36px;
    background-color: #fff;
    border-radius: 100%;
    text-align: center;
    line-height: 37px;
    font-size: 24px;"><i style="color: #cc3333;" class="fab fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>





</div>



<div class="cookie-container">
  <p style=" margin: 10px 0;
  line-height: 2;color: white;">
  We use cookies in this website to give you the best experience on our
  site and show you relevant ads. To find out more, read our
  <a href="https://digitalclassworld.com/privacy/" target="_blank" style="color: #ff6620;    font-weight: bold;">privacy policy</a> and <a href="https://digitalclassworld.com/privacy/" target="_blank" style="color: #ff6620;    font-weight: bold;">cookie policy</a>.
</p>

<button class="cookie-btn">
  Okay
</button>
</div>


<script src="https://digitalclassworld.com/e-learning/public/assets/js/jquery.min.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/popper.min.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/bootstrap.min.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/select2.min.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/slick.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/jquery.counterup.min.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/counterup.min.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/custom.js" defer></script>
<script src="https://digitalclassworld.com/e-learning/public/assets/js/show-toast.js" defer></script>

<script type="text/JavaScript">
  
  !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '108082621191571'); // pixel ID
  
 

  $( document ).ready(function() {


   /* $('body').bind('cut copy paste', function (e) {

      e.preventDefault();

    });

//Disable mouse right click

$("body").on("contextmenu",function(e){

  return false;

});


window.oncontextmenu = function() {return false;}
function killCopy(e){
  return false
}
function reEnable(){
  return true
}
document.onselectstart=new Function ("return false")
if (window.sidebar){
  document.onmousedown=killCopy
  document.onclick=reEnable
}
});*/


$('#play-video').on('click', function(e){
  e.preventDefault();
  $('#video-overlay').addClass('open');
  $("#video-overlay").append('<iframe width="560" height="315" src="https://www.youtube.com/embed/4rStLjEKGNE" frameborder="0" allowfullscreen></iframe>');
});

$('.video-overlay, .video-overlay-close').on('click', function(e){
  e.preventDefault();
  close_video();
});

$(document).keyup(function(e){
  if(e.keyCode === 27) { close_video(); }
});

function close_video() {
  $('.video-overlay.open').removeClass('open').find('iframe').remove();
};

$("#search").keyup(function() {

  var val = $(this).val();


  if(val ===""){

    $('#result').empty();

  }else{



    $.ajax({
      url: '{{ url("course_search")}}',
      type: 'POST',
      data: {name: val},
      dataType: 'json',
      success: function(data){ 

        $('#result').empty();
        for(var i = 0; i < data.length; i++) {
          var d = data[i];


          var str1 = d.course_name.replace(/[^a-zA-Z0-9\s]/g,"");
          var str2 = str1.toLowerCase();
          var str3 = str2.replace(/\s/g,'-');

          $('#result').append('<a target="_blank" href="https://digitalclassworld.com/e-learning/course/'+d.id+'/'+str3+'"><li class="list-group-item link-class"><img src="'+d.course_thumbnail+'" style="height: 100px;width: 170px;" class="img-thumbnail" alt="Digital Class"/> <span style="color:black !important;position: absolute;margin-top: 1.5rem;margin-left:0.8rem;font-weight:bold;">'+d.course_name+'</span>  <span class="text-muted" style="color: black !important;color: black !important;position: absolute;display: block;margin-left: 11.5rem;margin-top: -2.7rem;">Course by - '+d.tutor_name+' <br><span class="text-muted" style="color: black !important;">'+d.cname+'</span></span> </li></a>');

        };






      },
      error: function(errResponse) {

      }
    });    


  }

});

$("#search").click(function(){

  $('#result').empty();
});

const cookieContainer = document.querySelector(".cookie-container");
const cookieButton = document.querySelector(".cookie-btn");

cookieButton.addEventListener("click", () => {
  cookieContainer.classList.remove("active");
  localStorage.setItem("site_cookie_accept", "true");
});

setTimeout(() => {
  if (!localStorage.getItem("site_cookie_accept")) {
    cookieContainer.classList.add("active");
  }
}, 2000);


});
 

        myVar =  $("input[name=studentsession]").val();

        sessionStorage.setItem('studentsession', myVar);
        var mastersession = sessionStorage.getItem('studentsession');
        // alert(mastersession);
        
        // alert(mastersession);
    
// Newslatter
   

$('#news_form').submit(function(e){


$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "https://digitalclassworld.com/newsletter",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
  success: function(data) {
            if (data.success === "1") {
                 alertify.set('notifier','position', 'top-left');
               alertify.success('Successfully Subscribed for Latest Updates '); 
            } else {
                 alertify.set('notifier','position', 'top-left');
                alertify.error('Already Subscribed '); 
            }
         },
error: function(errResponse) {
    alertify.set('notifier','position', 'top-left');
               alertify.error('Already Subscribed ');
$("#btn_news").prop('disabled', false);


}
});

});   


</script>





</body>

</html>