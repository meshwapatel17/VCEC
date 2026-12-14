@if(Session::get('admin_login'))
@php $adminlogin = session()->get('admin_login')[0] ?? null; @endphp
@php 

$url_slug=$adminlogin->url_slug;

$courses = DB::table('app_program_affliliate_course_listing')->where('affiliate_id',$adminlogin->id)->get();
$sitesetting= DB::table('app_program_affiliate_account')->where('url_slug',$url_slug)->first();
 $socialmedia=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$sitesetting->id)->first();  

   $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

$font_color=$socialmedia->font_color ?? '#000000';

$hashtags = explode('#', $font_color);
$hashtags = array_filter($hashtags);
$iconcolor=$hashtags[1];
$menubar = DB::table('app_program_sidebar')->where('affiliate_id',$adminlogin->id)->first();
$trial_plan=DB::table('app_program_trails')->where('affiliate_id',$adminlogin->id)->first();

@endphp



<!DOCTYPE html>
<html lang="en">

<head>
    <title>VCEC | Manage Institute</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/jpeg" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link rel="shortcut icon" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link rel="apple-touch-icon" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <!-- Custom fonts for this template-->
    <link href="{{asset('assets/admin/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{asset('assets/admin/css/sb-admin-2.min.css')}}" rel="stylesheet">
     <!-- Custom styles for this page -->
    <link href="{{asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script type="text/javascript" id="zsiqchat">var $zoho=$zoho || {};$zoho.salesiq = $zoho.salesiq || {widgetcode: "siq3c86578d6bfd0b4a82dce54f217c6adccc67fe44a81ecd5ea804fff6fe659328", values:{},ready:function(){}};var d=document;s=d.createElement("script");s.type="text/javascript";s.id="zsiqscript";s.defer=true;s.src="https://salesiq.zohopublic.in/widget";t=d.getElementsByTagName("script")[0];t.parentNode.insertBefore(s,t);</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-P5W4L5XKQH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-P5W4L5XKQH');
</script>

<style>
 @media only screen and (min-width: 768px) {
      
     .treat-button{
     
  }  
  }
@media only screen and (max-width: 600px) {
 .logo_main{
    padding:10px;
}
}

.form-control{
    height:calc(2em + .75rem + 2px);
}
#myTable_filter{
    text-align:left;
}
.dt-buttons{
        float: right;
    margin-bottom: 10px;
}
.dt-button{
    border:unset !important;
    background:transparent !important;
}

:root {   
   
--color1: {{$socialmedia->color ?? '#EEEEEE'}} !important; 
--color2: {{$socialmedia->font_color ?? '#000000'}} !important; 
font-size:13.5px;
}    

.bg-gradient-primary {
    background-color: var(--color1) !important;
    background-image: linear-gradient(180deg,var(--color1) 10%,var(--color1) 100%) !important;
   
}
  body{
   font-family: 'Inter', sans-serif;
    font-size:13.5px;
  }
  .nav-link{
      background:var(--color1) !important; 
      color:var(--color2) !important;
  }
  .nav-pills .nav-link.active, .nav-pills .show>.nav-link {
    color: var(--color2) !important;
      background:var(--color1) !important; 
}
  .btn-primary{
     border:1px solid var(--color1) !important;
        background:var(--color1) !important;  
  }
    .btn{
        border-radius:5px;
       
    }
    h3{
      color: #000000 !important;;
    font-size: 22px;
    margin-bottom: 22px;
    font-weight: 300;
    }
.btn-primary {
    color: #ffffff !important;
    background-color: #4e73df;
    border-color: #4e73df;
    border-radius: 2px !important;
    font-size: 15px;
    font-weight: 300;
}.nav-pills .nav-link {
    border-radius: 2px !important;
}.form-control-sm{
  height: 50px !important;
}.sidebar hr.sidebar-divider {
    margin: 1px !important;
}

li b{
     color:black !important;
    font-weight:500;
}   


.float{
position: fixed;
    width: 45px;
    height: 45px;
    top: 250px;
    right: 0px;
    background-color:#000000 !important; 
    color: #FFF;
     border-radius: 5px; 
    text-align: center;
    font-size: 25px;
    box-shadow: 2px 2px 3px #999;
    z-index: 100;
}

.my-float{
	margin-top:16px;
}

.sidebar-dark .nav-item .nav-link[data-toggle=collapse]::after{
    color: var(--color2) !important;
    
}
.sidebar-dark #sidebarToggle::after {
     color: var(--color2) !important;
}
.navbar{
  background:var(--color1) !important;     
}
 .navbar-expand .navbar-nav{
    background-color:var(--color1) !important;  
 }
 .nav-link{
     background:var(--color1) !important;
 }
.quick_tags{
    
    color: black;
    margin: auto;
    font-size: 12px;
}
.quick_tags_links{
    color: black !important;
}
.quick_tags_links:hover {
    color: var(--color2) !important;
    text-decoration: unset;
}

.close_full_modal_buttonn{
    padding:10px;
        justify-content: end;
    display: grid;
    color: #000000 !important;
    background: transparent;
    margin-top: -10px;
    font-size: 30px;
    cursor: pointer;
        color: #224abe;
    text-decoration: unset !important;
}

  @media only screen and (max-width: 600px) {
     .desktop_plan_show{
      display:none;
  }
        .treat-button{
        display:none;
     }
  }
  @media only screen and (min-width: 768px) {
         .mobile_plan_show{
            display:none; 
         }
    
  }
  .topbar #sidebarToggleTop {
    background-color: #eaecf4;
    height: 2.5rem;
    width: 2.5rem;
  }
  </style>
      <style>
      .treat-button {
font-family: 'Fascinate Inline', cursive;
/*font-size: 4vmin;*/
appearance: none;
background: linear-gradient(to bottom, #F46001, #E14802);
border: none;
color: #FFFFFF !important;
border-radius: 2em;
padding: .6em 1.5em;
overflow: hidden;
user-select: none;
cursor: pointer;
z-index: 9999;
box-shadow: 0 0 1em rgba(white, .2);
transition: transform .1s cubic-bezier(.5, 0, .5, 1),
  box-shadow .2s;
      margin-top: 23px;

&:hover {
    color: #FFFFFF !important;
  box-shadow: 0 0 2em rgba(white, .3);
}

outline: none;

&:active {
  transform: scale(0.8) translateY(10%);
  transition-timing-function: cubic-bezier(.5, 0, .5, 1);
}
}

.treat {
--scale-x: 0;
--scale-y: 0;
pointer-events: none;

position: absolute;
top: 0;
left: calc(50% - .5rem);
border-radius: 50%;
width: 1em;
height: 1em;
display: flex;
justify-content: center;
align-items: center;
font-size: 5vmin;
transform: 
  translate(
    calc( var(--x) * 1px ), 
    calc( var(--y) * 1px )
  ) 
  translate(-50%, -50%);
pointer-events: none;
animation: 
  treat-enter .1s ease-in backwards, 
  treat-exit 300ms linear 
  calc( (var(--lifetime, 3000) * 1ms) - 300ms) 
  forwards;

@keyframes treat-enter {
  from {
    opacity: 0;
  }
}
@keyframes treat-exit {
  to {
    opacity: 0;
  }
}

.inner {
  animation: inner-rotate .6s linear infinite;
  transform: rotate( 
    calc(-1turn * var(--direction) )
  ); 
  @keyframes inner-rotate {
    to { 
      transform: none;
    } 
  }
}
}
.fa-bars{
    color:black !important;
    
}
 
</style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
 <input type="hidden" id="affiliate_id"  value="{{$adminlogin->id ?? ''}}"  />
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar" >

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" style="height:100px;" href="/admin">
                <div class="sidebar-brand-icon"  >
                @if($adminlogin->id == 411)  
 <img   src="{{$adminlogin->logo ?? 'https://admission-partner-program.digitalclassworld.in/storage/logo/63e21949381d5.png'}}" height="60" width="55" class="logo_main" alt="logo" />

 @else
         <img   src="{{$adminlogin->logo ?? 'https://admission-partner-program.digitalclassworld.in/storage/logo/63e21949381d5.png'}}" style="width:100px;" class="logo_main" alt="logo" />

 
 @endif
                   
                </div> 
            </a>
   <!-- Divider -->
            <hr class="sidebar-divider my-0">
  <!-- Nav Item - Dashboard -->
   @if($plan == !null)
  @if($plan->package == "Premium")
            <li class="nav-item active">
                <a class="nav-link quick_links" href="javascript:void(0);" >
               Quick Links<span> <img width="20" height="20" src="https://img.icons8.com/fluency-systems-filled/20/{{$iconcolor}}/diversity.png" alt="diversity"/></span></a>
            </li>
            @elseif($plan->package == "Free Trial")
             <li class="nav-item active">
                <a class="nav-link quick_links" href="javascript:void(0);" >
               Quick Links<span> <img width="20" height="20" src="https://img.icons8.com/fluency-systems-filled/20/{{$iconcolor}}/diversity.png" alt="diversity"/></span></a>
            </li>
            @elseif($plan->package == "Start-Up Plan")
            <li class="nav-item active">
                <a class="nav-link quick_links_startup" href="javascript:void(0);" >
               Quick Links<span> <img width="20" height="20" src="https://img.icons8.com/fluency-systems-filled/20/{{$iconcolor}}/diversity.png" alt="diversity"/></span></a>
            </li>
            @else
            
            @endif
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="/admin" >
                <img  src="https://img.icons8.com/material-outlined/25/{{$iconcolor}}/person-at-home.png" style="    margin-top: -7px;" alt="person-at-home"/> <span style="    font-weight: 600;font-size: 13px;">Dashboard</span></a>
            </li>
  <hr class="sidebar-divider" >
      
            
            <li class="nav-item">
   <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapslisting_business"
       aria-expanded="true" aria-controls="collapsIncome">
    <img width="24" height="24" src="https://img.icons8.com/material-rounded/25/{{$iconcolor}}/overview-pages-3.png" alt="growing-money"/> <span style="font-size:13px;font-weight:600;"> List Business </span><span style="color:red;font-size:11px;margin-top:12px;">Free</span>
   </a>
   <div id="collapslisting_business" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
       <div class="bg-white py-2 collapse-inner rounded">
           <h6 class="collapse-header">Business Components:</h6>
           <a class="collapse-item" href="/business-listing/home" style="font-size: 14px;">Home</a>


   
       </div>
   </div>
</li>
            
               
   @if($menubar == null) 
  <!-- Nav Item - Charts -->

   <li class="nav-item">
    <a class="nav-link" target="_blank" href="https://digitalclassworld.com/e-learning/tutor-signup?utm=partner-dashboard-menu">
    <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/sell.png" alt="sell"/> <span style="font-size:13px;font-weight:600;">Sell Courses</span></a>
</li>
<hr class="sidebar-divider">
<!-- Nav Item - Charts -->

<!-- show hide else start  -->

@else 

@if($menubar->Sell_Courses == 1)

  <!-- Nav Item - Charts -->

  <li class="nav-item">
    <a class="nav-link" target="_blank" href="https://digitalclassworld.com/e-learning/tutor-signup?utm=partner-dashboard-menu">
    <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/sell.png" alt="sell"/><span style="font-size:13px;font-weight:600;">Sell Courses</span></a>
</li>
<hr class="sidebar-divider">
<!-- Nav Item - Charts -->
@else

@endif
@endif
   

            <!-- Divider -->
            <hr class="sidebar-divider" >

            <!-- Heading -->
            
            <!-- Nav Item - Pages Collapse Menu -->
            
            @if($menubar == null)
            
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/domain.png" alt="domain"/> <span style="    font-weight: 600;font-size: 13px;"> Website Manage </span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Websites Components:</h6>
                        <a class="collapse-item" href="{{route('managehome')}}" style="font-size: 14px;">Home Page</a>
                        <a class="collapse-item" href="{{route('courselist')}}" style="font-size: 14px;">Course Page</a>
                        <a class="collapse-item" href="{{route('aboutusinfo')}}" style="font-size: 14px;">About Us Page</a>
                        <a class="collapse-item" href="{{route('addteacher')}}" style="font-size: 14px;">Educators Page</a>
                        <a class="collapse-item" href="{{route('addfaq')}}" style="font-size: 14px;">FAQ's Page</a>
                        <a class="collapse-item" href="{{route('addblog')}}" style="font-size: 14px;">Add Blogs</a>
                        <a class="collapse-item" href="{{route('ourresults')}}" style="font-size: 14px;">Our Results</a>
                        <a class="collapse-item" href="{{url('newsletters')}}" style="font-size: 14px;">Newsletter</a>
                        <a class="collapse-item" href="{{url('digitalclass/color-setting')}}" style="font-size: 14px;">Colors</a>
                        <a class="collapse-item" href="/{{$url_slug}}" style="font-size: 14px;">My Website</a>
                    </div>
                </div>
            </li>
                           <hr class="sidebar-divider" style="    border-top: 3px solid rgba(255,255,255,.15);
">
            @else
            @if($menubar->Website_Builder == 1)
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/domain.png" alt="domain"/><span style="    font-weight: 600;font-size: 13px;"> Website Manage </span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Websites Components:</h6>
                        <a class="collapse-item" href="{{route('managehome')}}" style="font-size: 14px;">Home Page</a>
                        <a class="collapse-item" href="{{route('courselist')}}" style="font-size: 14px;">Course Page</a>
                        <a class="collapse-item" href="{{route('aboutusinfo')}}" style="font-size: 14px;">About Us Page</a>
                        <a class="collapse-item" href="{{route('addteacher')}}" style="font-size: 14px;">Educators Page</a>
                        <a class="collapse-item" href="{{route('addfaq')}}" style="font-size: 14px;">FAQ's Page</a>
                        <a class="collapse-item" href="{{route('addblog')}}" style="font-size: 14px;">Add Blogs</a>
                        <a class="collapse-item" href="{{route('ourresults')}}" style="font-size: 14px;">Our Results</a>
                        <a class="collapse-item" href="{{url('newsletters')}}" style="font-size: 14px;">Newsletter</a>
                        <a class="collapse-item" href="{{url('digitalclass/color-setting')}}" style="font-size: 14px;">Colors</a>
                        <a class="collapse-item" href="/{{$url_slug}}" style="font-size: 14px;">My Website</a>
                    </div>
                </div>
            </li>
               <hr class="sidebar-divider" style="    border-top: 3px solid rgba(255,255,255,.15);
">
            @else
            
            
            @endif
            @endif
            
            
            

                @if($plan == !null)
              @if($plan->package == "Premium")
                  <li class="nav-item" style="  margin-bottom:10px;margin-top:10px;  font-size: 15px;
      margin-left: 15px;color:var(--color2) !important;"><img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/erp-system.png" alt="erp-system"/> <span  style="    font-weight: 600;font-size: 13px;">ERP</span></li>
       @elseif($plan->package == "Free Trial")
                         <li class="nav-item" style="  margin-bottom:10px;margin-top:10px;  font-size: 15px;
      margin-left: 15px;color:var(--color2) !important;"><img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/erp-system.png" alt="erp-system"/> <span  style="    font-weight: 600;font-size: 13px;">ERP</span></li>
       @else
                         <li class="nav-item" style="  margin-bottom:10px;margin-top:10px;  font-size: 15px;
      margin-left: 15px;color:var(--color2) !important;"><img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/erp-system.png" alt="erp-system"/> <span  style="    font-weight: 600;font-size: 13px;">ERP</span><img width="18" height="18" style="" src="https://img.icons8.com/material-outlined/18/{{$iconcolor}}/lock--v1.png" alt="lock--v1"/></li>
       
       @endif
       @else
              <li class="nav-item" style="  margin-bottom:10px;margin-top:10px;  font-size: 15px;
      margin-left: 15px;color:var(--color2) !important;"><img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/erp-system.png" alt="erp-system"/> <span  style="    font-weight: 600;font-size: 13px;">ERP<span></span><img width="18" height="18" style="" src="https://img.icons8.com/material-outlined/18/{{$iconcolor}}/lock--v1.png" alt="lock--v1"/></li>
       
       
       @endif
             <hr class="sidebar-divider">
          <!-- Nav Item - Charts -->
            <!-- Nav Item - Pages Collapse Menu -->
            
            
              
      
      
      @if(empty($menubar))
     
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsefront"
                    aria-expanded="true" aria-controls="collapsefront">
                   <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/system-task.png" alt="system-task"/> <span style="    font-weight: 600;font-size: 13px;"> Front Office </span>
                </a>
                <div id="collapsefront" class="collapse" aria-labelledby="headingfront" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Office Components:</h6>
                        <a class="collapse-item" href="{{route('viewenquiry')}}" style="font-size: 14px;">Admission Enquiry</a>
                        <a class="collapse-item" href="{{route('visitors')}}" style="font-size: 14px;">Visitor Book</a>
                        <a class="collapse-item" href="{{route('generalcalls')}}" style="font-size: 14px;">Absent Calling</a>

                        <a class="collapse-item" href="{{url('digitalclass/sources')}}" style="font-size: 14px;">Add Source</a>
                        <a class="collapse-item" href="{{url('digitalclass/enquiry_reason')}}" style="font-size: 14px;">Add Enquiry Reason</a>
                
                    </div>
                </div>
            </li>
               <hr class="sidebar-divider">
            

            <!-- show hide else  -->
               @else
               
               @if($menubar->Front_Office == 1)

             <li class="nav-item">
                 <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsefront"
                     aria-expanded="true" aria-controls="collapsefront">
                    <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/system-task.png" alt="system-task"/> <span style="    font-weight: 600;font-size: 13px;"> Front Office </span>
                 </a>
                 <div id="collapsefront" class="collapse" aria-labelledby="headingfront" data-parent="#accordionSidebar">
                     <div class="bg-white py-2 collapse-inner rounded">
                         <h6 class="collapse-header">Office Components:</h6>
                         <a class="collapse-item" href="{{route('viewenquiry')}}" style="font-size: 14px;">Admission Enquiry</a>
                         <a class="collapse-item" href="{{route('visitors')}}" style="font-size: 14px;">Visitor Book</a>
                         <a class="collapse-item" href="{{route('generalcalls')}}" style="font-size: 14px;">Absent Calling</a>
                         <a class="collapse-item" href="{{url('digitalclass/sources')}}" style="font-size: 14px;">Add Source</a>
                          <a class="collapse-item" href="{{url('digitalclass/enquiry_reason')}}" style="font-size: 14px;">Add Enquiry Reason</a>
                 
                     </div>
                 </div>
             </li>
                <hr class="sidebar-divider">
            


               @else




               @endif





               @endif
               
               
               
  
  
  @if($menubar == null)
  
  <!-- Nav Item - Charts -->
  
 <li class="nav-item">
     <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsestudent"
         aria-expanded="true" aria-controls="collapsefront">
        <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/{{$iconcolor}}/student-male.png" alt="student-male"/> <span style="font-weight:600;font-size:13px;"> Student Info. </span>
     </a>
     <div id="collapsestudent" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
         <div class="bg-white py-2 collapse-inner rounded">
             <h6 class="collapse-header">Student Components:</h6>
             <!--<a class="collapse-item" href="{{url('student/detaills')}}" >Student Details</a>-->
             <a class="collapse-item" href="{{url('student/admission')}}" style="font-size: 14px;">Student Admission</a>
             <a class="collapse-item" href="{{url('student/category')}}" style="font-size: 14px;">Student Category</a>
             <a class="collapse-item" href="{{url('section/class')}}" style="font-size: 14px;">Section & Class</a>
           
     
         </div>
     </div>
 </li>
  <hr class="sidebar-divider">


 <!-- show hide else  -->

 @else
 @if($menubar->Student_Information == 1)


<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsestudent"
        aria-expanded="true" aria-controls="collapsefront">
        <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/{{$iconcolor}}/student-male.png" alt="student-male"/> <span style="font-weight:600;font-size:13px;"> Student Info. </span>
    </a>
    <div id="collapsestudent" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Student Components:</h6>
            <!--<a class="collapse-item" href="{{url('student/detaills')}}">Student Details</a>-->
            <a class="collapse-item" href="{{url('student/admission')}}" style="font-size: 14px;">Student Admission</a>
            <a class="collapse-item" href="{{url('student/category')}}" style="font-size: 14px;">Student Category</a>
             <a class="collapse-item" href="{{url('section/class')}}" style="font-size: 14px;">Section & Class</a>
          
    
        </div>
    </div>
</li>
 <hr class="sidebar-divider">
@else



   @endif




               @endif



            
            
            
            
            
            
            
              <!-- Nav Item - Charts -->
              
   @if($menubar == null) 


<li class="nav-item">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsefee"
      aria-expanded="true" aria-controls="collapsefee">
      <img src="https://img.icons8.com/fluency-systems-regular/25/{{$iconcolor}}/pay.png" alt="pay"/> <span style="font-weight:600;font-size:13px;"> Fee Collections </span>
  </a>

  <div id="collapsefee" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
          <h6 class="collapse-header">Fees Components:</h6>
          <a class="collapse-item" href="{{url('digitalclass/fee')}}" style="font-size: 14px;">Collect Fees</a>
          <a class="collapse-item" href="{{url('offiline-collection')}}" style="font-size: 14px;"> Offline Payments</a>
          <a class="collapse-item" href="{{url('online-collection')}}" style="font-size: 14px;">Online Payment</a>
          <a class="collapse-item" href="{{url('fee/master')}}" style="font-size: 14px;">Fee Master</a>
          <a class="collapse-item" href="{{url('fee/group')}}" style="font-size: 14px;">Fee Group</a>
          <a class="collapse-item" href="{{url('fee/type')}}" style="font-size: 14px;">Fee Type</a>
          <a class="collapse-item" href="{{url('fee/discount')}}" style="font-size: 14px;">Fee Discount</a>
        
  
      </div>
  </div>
</li>
<hr class="sidebar-divider">


<!-- show hide else  -->

@else
@if($menubar->Fee_Collections == 1)

<li class="nav-item">
  <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsefee"
      aria-expanded="true" aria-controls="collapsefee">
      <img src="https://img.icons8.com/fluency-systems-regular/25/{{$iconcolor}}/pay.png" alt="pay"/> <span style="font-weight:600;font-size:13px;"> Fee Collections </span>
  </a>

  <div id="collapsefee" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
          <h6 class="collapse-header">Fees Components:</h6>
          <a class="collapse-item" href="{{url('digitalclass/fee')}}" style="font-size: 14px;">Collect Fees</a>
          <a class="collapse-item" href="{{url('offiline-collection')}}" style="font-size: 14px;"> Offline Payments</a>
          <a class="collapse-item" href="{{url('online-collection')}}" style="font-size: 14px;">Online Payment</a>
          <a class="collapse-item" href="{{url('fee/master')}}" style="font-size: 14px;">Fee Master</a>
          <a class="collapse-item" href="{{url('fee/group')}}" style="font-size: 14px;">Fee Group</a>
          <a class="collapse-item" href="{{url('fee/type')}}" style="font-size: 14px;">Fee Type</a>
          <a class="collapse-item" href="{{url('fee/discount')}}" style="font-size: 14px;">Fee Discount</a>
        
  
      </div>
  </div>
</li>
<hr class="sidebar-divider">



@else



@endif



@endif
            
<!--end            -->
            
            
   @if($menubar == null) 
  
  <!-- Nav Item - Charts -->

<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseexam"
        aria-expanded="true" aria-controls="collapseexam">
  <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/exam.png" alt="exam"/> <span style="font-size:13px;font-weight:600;"> Examination  </span>
    </a>
    <div id="collapseexam" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Exam Components:</h6>
            <a class="collapse-item" href="{{url('exam-group')}}" style="font-size: 14px;">Exam Group</a>
            <a class="collapse-item" href="{{url('exam-schedule')}}" style="font-size: 14px;">Exam Schdule</a>
            <a class="collapse-item" href="{{url('design-admit')}}" style="font-size: 14px;">Design Admit Card</a>
            <a class="collapse-item" href="{{url('print-admitcard')}}" style="font-size: 14px;">Print Admit Card</a>
            <a class="collapse-item" href="{{url('design-marksheet')}}" style="font-size: 14px;">Design Marksheet</a>
            <a class="collapse-item" href="{{url('add/mark')}}" style="font-size: 14px;">Add Marks</a>
            <!--<a class="collapse-item" href="{{url('print-marksheet')}}">Print Marksheet</a>-->
            <!--<a class="collapse-item" href="{{url('mark-division')}}">Mark Division</a>-->
      
          
    
        </div>
    </div>
</li>
 <hr class="sidebar-divider">

  <!-- show hide else  -->
@else 

@if($menubar->examination == 1)


 <!-- Nav Item - Charts -->
   

<li class="nav-item">
   <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseexam"
       aria-expanded="true" aria-controls="collapseexam">
<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/exam.png" alt="exam"/><span style="font-size:13px;font-weight:600;"> Examination  </span>
   </a>
   <div id="collapseexam" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
       <div class="bg-white py-2 collapse-inner rounded">
           <h6 class="collapse-header">Exam Components:</h6>
           <a class="collapse-item" href="{{url('exam-group')}}" style="font-size: 14px;">Exam Group</a>
           <a class="collapse-item" href="{{url('exam-schedule')}}" style="font-size: 14px;">Exam Schdule</a>
           <a class="collapse-item" href="{{url('design-admit')}}" style="font-size: 14px;">Design Admit Card</a>
           <a class="collapse-item" href="{{url('print-admitcard')}}" style="font-size: 14px;">Print Admit Card</a>
           <a class="collapse-item" href="{{url('design-marksheet')}}" style="font-size: 14px;">Design Marksheet</a>
           <a class="collapse-item" href="{{url('add/mark')}}" style="font-size: 14px;">Add Marks</a>
           <!--<a class="collapse-item" href="{{url('print-marksheet')}}">Print Marksheet</a>-->
           <!--<a class="collapse-item" href="{{url('mark-division')}}">Mark Division</a>-->
     
         
   
       </div>
   </div>
</li>
<hr class="sidebar-divider">

<!-- Nav Item - Charts -->






@else 


@endif

@endif         
 
   
  
  @if($menubar == null) 
  <!-- Nav Item - Charts -->
 
 <li class="nav-item">
     <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsehuman"
         aria-expanded="true" aria-controls="collapsehuman">
<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/networking-manager.png" alt="networking-manager"/> <span style="font-size:13px;font-weight:600;"> HR Manager  </span>
     </a>
     <div id="collapsehuman" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
         <div class="bg-white py-2 collapse-inner rounded">
             <h6 class="collapse-header">Resources Components:</h6>
             <a class="collapse-item"  href="/add-staff-idcard" style="font-size: 14px;">Staff Directory</a>
             <a class="collapse-item" href="{{url('leave-request')}}" style="font-size: 14px;">Leave Request</a>
             <a class="collapse-item" href="{{url('leave-type')}}" style="font-size: 14px;">Leave Type</a>
             <a class="collapse-item" href="{{url('staff-department')}}" style="font-size: 14px;">Department</a>
             <a class="collapse-item" href="{{url('staff-designation')}}" style="font-size: 14px;">Designation</a>
             <a class="collapse-item" href="{{url('payroll')}}" style="font-size: 14px;">Payroll</a>
         
       
           
     
         </div>
     </div>
 </li>
   <hr class="sidebar-divider">
   
   



<!-- show hide else start  -->

@else 
@if($menubar->HR_Manager == 1)

  <!-- Nav Item - Charts -->
  
 
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsehuman"
        aria-expanded="true" aria-controls="collapsehuman">
<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/networking-manager.png" alt="networking-manager"/> <span style="font-size:13px;font-weight:600;"> HR Manager  </span>
    </a>
    <div id="collapsehuman" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Resources Components:</h6>
            <a class="collapse-item" href="/add-staff-idcard" style="font-size: 14px;">Staff Directory</a>
            <a class="collapse-item" href="{{url('leave-request')}}" style="font-size: 14px;">Leave Request</a>
            <a class="collapse-item" href="{{url('leave-type')}}" style="font-size: 14px;">Leave Type</a>
            <a class="collapse-item" href="{{url('staff-department')}}" style="font-size: 14px;">Department</a>
            <a class="collapse-item" href="{{url('staff-designation')}}" style="font-size: 14px;">Designation</a>
            <a class="collapse-item" href="{{url('payroll')}}" style="font-size: 14px;">Payroll</a>
        
      
          
    
        </div>
    </div>
</li>
  <hr class="sidebar-divider">
  
  




@else 







@endif 
@endif 
   
   
 
   
   @if($menubar == null) 
   <!-- Nav Item - Charts -->

 <li class="nav-item">
     <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapscertificate"
         aria-expanded="true" aria-controls="collapscertificate">
<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/contract.png" alt="contract"/> <span style="font-size:13px;font-weight:600;"> Certificates </span>
     </a>
     <div id="collapscertificate" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
         <div class="bg-white py-2 collapse-inner rounded">
             <h6 class="collapse-header">Certificate Components:</h6>
             <a class="collapse-item" href="{{url('add-student-certificate')}}" style="font-size: 14px;">Student Certificate</a>
             <a class="collapse-item" href="{{url('/generate-certificate')}}" style="font-size: 14px;">Generate Certificate</a>
             <a class="collapse-item" href="{{url('/add-student-idcard')}}" style="font-size: 14px;">Student Id Card</a>
             <a class="collapse-item" href="{{url('/generate-studentid')}}" style="font-size: 14px;">Generate Student Id</a>
             <a class="collapse-item" href="{{url('/add-staff-idcard')}}" style="font-size: 14px;">Staff Id Card</a>

     
         </div>
     </div>
 </li>
  <hr class="sidebar-divider">

<!-- hide show else start  -->
@else 
@if($menubar->Certificates == 1)
  <!-- Nav Item - Charts -->

<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapscertificate"
        aria-expanded="true" aria-controls="collapscertificate">
  <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/contract.png" alt="contract"/> <span style="font-size:13px;font-weight:600;"> Certificates </span>
    </a>
    <div id="collapscertificate" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Certificate Components:</h6>
            <a class="collapse-item" href="{{url('add-student-certificate')}}" style="font-size: 14px;">Student Certificate</a>
            <a class="collapse-item" href="{{url('/generate-certificate')}}" style="font-size: 14px;">Generate Certificate</a>
            <a class="collapse-item" href="{{url('/add-student-idcard')}}" style="font-size: 14px;">Student Id Card</a>
            <a class="collapse-item" href="{{url('/generate-studentid')}}" style="font-size: 14px;">Generate Student Id</a>
            <a class="collapse-item" href="{{url('/add-staff-idcard')}}" style="font-size: 14px;">Staff Id Card</a>

    
        </div>
    </div>
</li>
 <hr class="sidebar-divider">

@else 


@endif
@endif
           
           
            
   
   @if($menubar == null)
   <!-- Nav Item - Charts -->
  
 
<li class="nav-item">
     <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsAttendance"
         aria-expanded="true" aria-controls="collapsAttendance">
<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/checked-user-male.png" alt="checked-user-male"/> <span style="font-size:13px;font-weight:600;"> Attendance </span>
     </a>
     <div id="collapsAttendance" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
         <div class="bg-white py-2 collapse-inner rounded">
             <h6 class="collapse-header">Attendance Components:</h6>
             <a class="collapse-item" href="{{url('student-attendance')}}" style="font-size: 14px;">Student Attendance</a>
          

     
         </div>
     </div>
 </li>
    <hr class="sidebar-divider">

 
   <!-- Nav Item - Charts -->

   <!-- show hide else start  -->

   @else 
   @if($menubar->Attendance == 1)




  <!-- Nav Item - Charts -->

<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsAttendance"
    aria-expanded="true" aria-controls="collapsAttendance">
<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/checked-user-male.png" alt="checked-user-male"/> <span style="font-size:13px;font-weight:600;"> Attendance </span>
    </a>
    <div id="collapsAttendance" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Attendance Components:</h6>
            <a class="collapse-item" href="{{url('student-attendance')}}" style="font-size: 14px;">Student Attendance</a>
         

    
        </div>
    </div>
</li>
   <hr class="sidebar-divider">


  <!-- Nav Item - Charts -->






   @else   

   @endif
   @endif

@if($menubar == null) 


 <!-- Nav Item - Charts -->

<li class="nav-item">
   <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsIncome"
       aria-expanded="true" aria-controls="collapsIncome">
     <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/growing-money.png" alt="growing-money"/> <span style="font-size:13px;font-weight:600;"> Incomes </span>
   </a>
   <div id="collapsIncome" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
       <div class="bg-white py-2 collapse-inner rounded">
           <h6 class="collapse-header">Income Components:</h6>
           <a class="collapse-item" href="{{url('add-income')}}" style="font-size: 14px;">Add Income</a>
           <a class="collapse-item" href="{{url('income-head')}}" style="font-size: 14px;">Income Head</a>
        

   
       </div>
   </div>
</li>
<hr class="sidebar-divider">


<!-- Nav Item - Charts -->

<!-- show hide else start  -->

@else
@if($menubar->Incomes == 1)

 <!-- Nav Item - Charts -->

<li class="nav-item">
   <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsIncome"
       aria-expanded="true" aria-controls="collapsIncome">
    <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/growing-money.png" alt="growing-money"/> <span style="font-size:13px;font-weight:600;"> Incomes </span>
   </a>
   <div id="collapsIncome" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
       <div class="bg-white py-2 collapse-inner rounded">
           <h6 class="collapse-header">Income Components:</h6>
           <a class="collapse-item" href="{{url('add-income')}}" style="font-size: 14px;">Add Income</a>
           <a class="collapse-item" href="{{url('income-head')}}" style="font-size: 14px;">Income Head</a>
        

   
       </div>
   </div>
</li>
<hr class="sidebar-divider">



@else


@endif
@endif

  
  
  
  @if($menubar == null) 
 
 <!-- Nav Item - Charts -->

<li class="nav-item">
   <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsExpenses"
       aria-expanded="true" aria-controls="collapsExpenses">
 <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/tax.png" alt="tax"/> <span style="font-size:13px;font-weight:600;"> Expenses </span>
   </a>
   <div id="collapsExpenses" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
       <div class="bg-white py-2 collapse-inner rounded">
           <h6 class="collapse-header">Expenses Components:</h6>
           <a class="collapse-item" href="{{url('add-expense')}}" style="font-size: 14px;">Add Expense</a>
           <a class="collapse-item" href="{{url('expense-head')}}" style="font-size: 14px;">Expense Head</a>
        

   
       </div>
   </div>
</li>
 <hr class="sidebar-divider">


<!-- show hide else start  -->

@else
@if($menubar->Expenses == 1)



 <!-- Nav Item - Charts -->

<li class="nav-item">
   <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsExpenses"
       aria-expanded="true" aria-controls="collapsExpenses">
<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/tax.png" alt="tax"/> <span style="font-size:13px;font-weight:600;"> Expenses </span>
   </a>
   <div id="collapsExpenses" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
       <div class="bg-white py-2 collapse-inner rounded">
           <h6 class="collapse-header">Expenses Components:</h6>
           <a class="collapse-item" href="{{url('add-expense')}}" style="font-size: 14px;">Add Expense</a>
           <a class="collapse-item" href="{{url('expense-head')}}" style="font-size: 14px;">Expense Head</a>
        

   
       </div>
   </div>
</li>
 <hr class="sidebar-divider">



<!-- Nav Item - Charts -->


@else


@endif
@endif
  
  
  
   
   
   @if($menubar == null)


  <!-- Nav Item - Charts -->
 
<li class="nav-item">
     <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapscomunicate"
         aria-expanded="true" aria-controls="collapsExpenses">
 <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/internet-of-things.png" alt="internet-of-things"/>
     <span style="font-size:13px;font-weight:600;"> Communicate </span>
     </a>
     <div id="collapscomunicate" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
         <div class="bg-white py-2 collapse-inner rounded">
             <h6 class="collapse-header">Communicate Components:</h6>
             <a class="collapse-item" href="{{url('notice-board')}}" style="font-size: 14px;">Notice board</a>
             <!--<a class="collapse-item" href="{{url('send-mails')}}">Send Mail</a>-->
             <a class="collapse-item" href="{{url('sms-template')}}" style="font-size: 14px;">SMS Template</a>
             <a class="collapse-item" href="{{url('email-template')}}" style="font-size: 14px;">Email Template</a>
             
          

     
         </div>
     </div>
 </li>
   <hr class="sidebar-divider">

 
  <!-- Nav Item - Charts -->

  <!-- show hide else start  -->

  @else 

  @if($menubar->Communicate == 1)


  <!-- Nav Item - Charts -->
 
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapscomunicate"
        aria-expanded="true" aria-controls="collapsExpenses">
  <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/internet-of-things.png" alt="internet-of-things"/>
    <span style="font-size:13px;font-weight:600;"> Communicate </span>
    </a>
    <div id="collapscomunicate" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Communicate Components:</h6>
            <a class="collapse-item" href="{{url('notice-board')}}" style="font-size: 14px;">Notice board</a>
            <!--<a class="collapse-item" href="{{url('send-mails')}}">Send Mail</a>-->
            <a class="collapse-item" href="{{url('sms-template')}}" style="font-size: 14px;">SMS Template</a>
            <a class="collapse-item" href="{{url('email-template')}}" style="font-size: 14px;">Email Template</a>
            
         

    
        </div>
    </div>
</li>
  <hr class="sidebar-divider">

 <!-- Nav Item - Charts -->


  @else



  @endif
  @endif
   
   
   
   
@if($menubar == null) 


  <!-- Nav Item - Charts -->
  
<li class="nav-item">
     <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsdownload"
         aria-expanded="true" aria-controls="collapsExpenses">
 <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/downloads.png" alt="downloads"/> <span style="font-size:13px;font-weight:600;"> Download Center </span>
     </a>
     <div id="collapsdownload" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
         <div class="bg-white py-2 collapse-inner rounded">
             <h6 class="collapse-header">Download Components:</h6>
             <a class="collapse-item" href="{{url('content-type')}}" style="font-size: 14px;">Content Type</a>
             <a class="collapse-item" href="{{url('upload-content')}}" style="font-size: 14px;">Upload/Share Content</a>
             <a class="collapse-item" href="{{url('video-tutorial')}}" style="font-size: 14px;">Video Tutorial</a>
             
          

     
         </div>
     </div>
 </li>
    <hr class="sidebar-divider" style="    border-top: 3px solid rgba(255,255,255,.15);">

 

<!-- Nav Item - Charts -->

<!-- show hide else start  -->

@else 

@if($menubar->Download_Center == 1)


  <!-- Nav Item - Charts -->

<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsdownload"
        aria-expanded="true" aria-controls="collapsExpenses">
   <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/downloads.png" alt="downloads"/> <span style="font-size:13px;font-weight:600;"> Download Center </span>
    </a>
    <div id="collapsdownload" class="collapse" aria-labelledby="headingstudent" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Download Components:</h6>
            <a class="collapse-item" href="{{url('content-type')}}" style="font-size: 14px;">Content Type</a>
            <a class="collapse-item" href="{{url('upload-content')}}" style="font-size: 14px;">Upload/Share Content</a>
            <a class="collapse-item" href="{{url('video-tutorial')}}" style="font-size: 14px;">Video Tutorial</a>
            
         

    
        </div>
    </div>
</li>
   <hr class="sidebar-divider" style="    border-top: 3px solid rgba(255,255,255,.15);">



@else



@endif
@endif
 
   
 

   

   
   @if($menubar == null) 
   <!-- Nav Item - Charts -->
   <li class="nav-item">
    <a class="nav-link" href="javascript:void(0);">
    <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/fast-cart.png" alt="fast-cart"/>
        <span style="font-size:13px;font-weight:600;">Shopping</span></a>
</li>
<hr class="sidebar-divider">
         <!-- Nav Item - Utilities Collapse Menu -->

<!-- show hide else start  -->

@else 

@if($menubar->Shopping == 1)

   <!-- Nav Item - Charts -->
   <li class="nav-item">
    <a class="nav-link" href="javascript:void(0);">
    <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/fast-cart.png" alt="fast-cart"/>
        <span style="font-size:13px;font-weight:600;">Shopping</span></a>
</li>
<hr class="sidebar-divider">
         <!-- Nav Item - Utilities Collapse Menu -->
@else

@endif
@endif



            <!-- Divider -->
        
            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseaccount"
                    aria-expanded="true" aria-controls="collapseaccount">
                    <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/android-user.png" alt="android-user"/> <span style="font-size:13px;font-weight:600;">System Settings </span>
                </a>
                <div id="collapseaccount" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Custom Utilities:</h6>
                        <a class="collapse-item" href="{{route('purchase')}}" style="font-size: 14px;">Billing & Account</a>
                        <a class="collapse-item" href="{{url('digitalclass/manage/profile')}}" style="font-size: 14px;">Profile</a>
                        <a class="collapse-item" href="{{route('sitesettings')}}" style="font-size: 14px;">Site Settings</a>
                        <a class="collapse-item" href="{{url('sidebar-menu')}}" style="font-size: 14px;">Sidebar Menu</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

           


         
            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal" >
                <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/exit.png" alt="exit"/>
                    <span style="font-size:13px;font-weight:600;">Logout</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline mt-2">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

          

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow" style="background-color:color1 !important;">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100">
                      
                        <h2 class="mt-2" style="font-size: 22px;
    font-weight: 300;
    color: #000000;">{{$formattedDateTime}} || Welcome, {{$adminlogin->business_name ?? ''}}</h2>
                       
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                          <li class="nav-item dropdown no-arrow">
                            
                            <div class="treat-wrapper" style="margin-top: 20px;background-color:color1 !important;">
        <a href="https://digitalclassworld.com/" class="treat-button" target="_blank">Explore Marketplace</a>
      </div>
                        </li> 
                        <li class="nav-item dropdown no-arrow" >
                            
                            <a class="nav-link dropdown-toggle" style="background-color:color1 !important;" title="Languages Settings" href="#" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false" style="background:#ffffff !important;">
                                                         <img width="20" height="20" src="https://img.icons8.com/ios/20/language.png" alt="language"/>
</a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="padding: 10px;width: max-content;">
                                
                                  <div  id="google_translate_element" >
                            </div>
                          
                         
                            </div>
                        </li>
                      

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
<!--                         <li class="nav-item dropdown no-arrow">-->
                          
<!--                         <a class="nav-link dropdown-toggle" href="#" title="To do list" style="background:#ffffff !important;"-->
<!--                                 >-->
<!--<img  src="https://img.icons8.com/external-yogi-aprelliyanto-basic-outline-yogi-aprelliyanto/20/external-calender-time-and-date-yogi-aprelliyanto-basic-outline-yogi-aprelliyanto.png" alt="yogi" />-->
<!--                            </a>-->
<!--                        </li>-->
                        
                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <!-- <li class="nav-item dropdown no-arrow">-->
                          
                        <!-- <a class="nav-link dropdown-toggle" href="#" title="To do list" style="background:#ffffff !important;"-->
                        <!--         >-->
                        <!--         <img src="https://img.icons8.com/ios/20/task.png" alt="task"/>-->
                        <!--    </a>-->
                        <!--</li>-->
                    <!--<div class="topbar-divider d-none d-sm-block"></div>-->

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                         <li class="nav-item dropdown no-arrow">
                          
                         <a class="nav-link dropdown-toggle" style="background-color:color1 !important;" href="https://wa.me/919173860404?text=Hello Sir !"  target="_blank" title="whatsapp Support" style="background:#ffffff !important;"
                                 >
<img src="https://img.icons8.com/color/24/whatsapp--v1.png" alt="whatsapp--v1"/>                            </a>
                        </li>

                     
                    
                        <!--<div class="topbar-divider d-none d-sm-block"></div>-->

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            
                            <a class="nav-link dropdown-toggle" style="background-color:color1 !important;" title="Account Settings" href="#" id="userDropdown" role="button" style="background:#ffffff !important;"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                       <img src="https://img.icons8.com/wired/20/user-male-circle.png" alt="user-male-circle"/>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{url('digitalclass/manage/profile')}}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                  <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{route('sitesettings')}}">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Site Settings
                                </a>
                               
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->


                @yield('main_material')
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Digital Class 2024</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>








        
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" id="btn_logout"  style="border-radius: 5px !important;border:1px solid black !important;color:black !important;"href="">Logout</a>
                </div>
            </div>
        </div>
    </div>
  
    <div class="modal fade" id="benefitmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
     <div class="modal-header" style="">

        <button type="button" class="btn close_benefit" data-bs-dismiss="modal" aria-label="Close" ><img src="https://img.icons8.com/material-sharp/24/null/multiply.png" style="" alt="multiply"/></button>
      </div>
      <div class="modal-body">
          <div class="col-md-12">
                  <div class="text-left" style="">
                    <div class="header" style="border:unset; ">
                      <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                        <b  style="font-size:22px;">Premium</b>
                      </h5>
               
                      </div>
                      </p>
                    </div>
                    <div class="card-body" style="padding:0px !important;">
                              <ul class="pricing-plan-features">
                    
                        <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                   
                    
                    
                      </ul>
                    </div>
                  </div>
                </div>
      </div>
  
      </div>
    </div>
  </div>

      <!--Professional Modal-->
<div class="modal fade" id="profmodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
   <div class="modal-header" style="padding: 7px;">

        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close" ><img src="https://img.icons8.com/material-sharp/24/null/multiply.png" alt="multiply" /></button>
      </div>
      <div class="modal-body">
          <div class="col-md-12">
                  <div class="card pricing-card text-left shadow border-0" style="border-radius: var(--border-radius-lg);">
                    <div class="card-header" style="padding-top: 10px !important;   ">
                      <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                        <b  style="font-size:17px;">Standard</b>
                      </h5>
                      
                      <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                      <!--<span style="font-size: 14px;">Starts at</span>-->
                      <div class="d-flex flex-row">
                        <div class="p-2">
                          <h4 class="pricing-plan-title d-flex" style="font-size: 1.8rem;font-weight: bold;">
                            <span style="font-family: sans-serif;"     style="font-size: 20px;">₹</span style="float:right;">
                            <span id="basic_amount" style="font-size: 28px !important;">3500</span>
                            
                            <span style="font-size:12px;" id="tenure">/Yearly</span>
                          </h4>
                        </div>
                        <div class="p-2">
                          <button type="button"  class="btn btn-primary btn_free" style="border-color: #ff6620;    width: -webkit-fill-available;
                     font-family: 'Poppins';">Upgrade Plan</button>
                        </div>
                      </div>
                      <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                      </p>
                    </div>
                    <div class="card-body" style="padding:0px !important;">
                     <ul class="pricing-plan-features">
                    
                        <li>
                        
                          <b>Dynamic 40+ pages website with your name & logo

</b>
                          <ul class="pricing-plan-features"></ul>
                        </li>
                        <li>
                     
                          <b>Seo enabled & 100 % responsive webpages
</b>
                          <ul class="pricing-plan-features"></ul>
                        </li>
                        <li>
                        
                          <b>Showcase on 5 placement*
</b>
                          <ul class="pricing-plan-features"></ul>
                        </li>
                        <li>
                        
                          <b>Dynamic portfolio & Dashboard (with unlimited time edit access
</b>
                          <ul class="pricing-plan-features"></ul>
                        </li>
                        <li>
                        
                          <b>Get student inquiries

</b>
                          <ul class="pricing-plan-features"></ul>
                        </li>
                        <li>
                        
                          <b>Showcase your course details

</b>
                          <ul class="pricing-plan-features"></ul>
                        </li>
                    
                      </ul>
                    </div>
                  </div>
                </div>
      </div>
  
      </div>
    </div>
  </div>
   <!--Premuim  modal-->
<div class="modal fade" id="399_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="">
   <div class="modal-header" style="padding: 7px;">

        <button type="button" class="Closepremuim" data-bs-dismiss="modal" aria-label="Close" style=" background: transparent;border:none;" ><img src="https://img.icons8.com/material-sharp/24/null/multiply.png" alt="multiply"/></button>
      </div>
      <div class="modal-body">
          <div class="col-md-12">
                  <div style="border-radius: var(--border-radius-lg);">
                    <div class="" style="padding-top: 10px !important;   ">
                      <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                        <b  style="font-size:17px;">Premium Plan</b>
                      </h5>
                      
                      <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                      <!--<span style="font-size: 14px;">Starts at</span>-->
                      <div class="d-flex flex-row">
                        <div class="p-2">
                          <h4 class="pricing-plan-title d-flex" style="font-size: 1.8rem;font-weight: bold;">
                            <span style="font-family: sans-serif;"     style="font-size: 20px;">₹</span style="float:right;">
                            <span id="basic_amount" style="font-size: 28px !important;">12999</span>
                            
                            <span style="font-size:12px;" id="tenure">/Yearly</span>
                          </h4>
                        </div>
                        <div class="p-2">
                          <button type="button"  class="btn btn-primary btn_free_three" style="color:black !important;width: -webkit-fill-available;
                    ">Select</button>
                        </div>
                      </div>
                      <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                      </p>
                    </div>
                    <div class="card-body" style="padding:0px !important;">
                           <ul class="pricing-plan-features">
                    
                          <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                   
                    
                  
                    
                      </ul>
                    </div>
                  </div>
                </div>
      </div>
  
      </div>
    </div>
  </div>
  <!--end 399 Rs modal-->
  
  <!--Startup Modal-->
  
  <div class="modal fade" id="startups_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" style="">
   <div class="modal-header" style="padding: 7px;">

        <button type="button" class="Closepremuim" data-bs-dismiss="modal" aria-label="Close" style=" background: transparent;border:none;" ><img src="https://img.icons8.com/material-sharp/24/null/multiply.png" alt="multiply" /></button>
      </div>
      <div class="modal-body">
          <div class="col-md-12">
                  <div style="border-radius: var(--border-radius-lg);">
                    <div class="" style="padding-top: 10px !important;   ">
                      <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                        <b  style="font-size:17px;">Startup Plan</b>
                      </h5>
                      
                      <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                      <!--<span style="font-size: 14px;">Starts at</span>-->
                    <!--  <div class="d-flex flex-row">-->
                    <!--    <div class="p-2">-->
                    <!--      <h4 class="pricing-plan-title d-flex" style="font-size: 1.8rem;font-weight: bold;">-->
                    <!--        <span style="font-family: sans-serif;"     style="font-size: 20px;">₹</span style="float:right;">-->
                    <!--        <span id="basic_amount" style="font-size: 28px !important;">700</span>-->
                            
                    <!--        <span style="font-size:12px;" id="tenure">/Yearly</span>-->
                    <!--      </h4>-->
                    <!--    </div>-->
                    <!--    <div class="p-2">-->
                    <!--      <button type="button"  class="btn btn-primary btn_start_up" style="width: -webkit-fill-available;-->
                    <!--">Select</button>-->
                    <!--    </div>-->
                    <!--  </div>-->
                      <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                      </p>
                    </div>
                    <div class="card-body" style="padding:0px !important;">
                           <ul class="pricing-plan-features">
                    
                          <li>
                        
                          <b>Your Brand Visible on Marketplace</b>
                          <ul class="pricing-plan-features">
                             <p>🌐 Increase Your Online Presence with Digital Class Optimisation  </p> 
                          </ul>
                        </li>
                        <li>
                     
                          <b> Get Students Inquiries


</b>
                          <ul class="pricing-plan-features">
                       <p>📣 Attract Potential Students via digital class app and Web in high volume traffic 
 </p> 

                          </ul>
                        </li>
                        <li>
                     
                          <b>Build Your Own Website



</b>
                          <ul class="pricing-plan-features">
                              <p>🖥 Create a Stunning Website with</p>
                              <p>🎨 Pre Designed Template</p>
                              <p>📩 Inquiry Management</p>
                              <p>🏬 Your Own Digital Store</p>
                              <p>📱 Mobile Responsive Design</p>
                              <p>💼 Sell Courses via Omni Channel</p>
                              <p>📝 Blog Management</p>
                              <p>🖼 Media Integrates</p>
                              <p>🔍 SEO Base Optimization</p>
                              <p>📚 Educators Page Setup</p>
                          </ul>
                        </li>
                        <li>
                     
                          <b>Get Program Benefits</b>
                          <ul class="pricing-plan-features">
                              <p>🚀 Unlock Program Benefits</p>
                              <p>	💻 Traffic Via Digital Class</p>
                              <p>🤝 Affiliate Program</p>
                              <p>🤝 Admission Partner Program</p>
                          </ul>
                        </li>
                      
                  
                    
                      </ul>
                    </div>
                  </div>
                </div>
      </div>
  
      </div>
    </div>
  </div>
  
  <!--Startup Modal-->
<!--  <a href="javascript:void(0)" title="Change Theme" class="float">-->
<!--<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/ffffff/fill-color.png" alt="fill-color"/>-->
<!--</a>-->

<!--Theme Modal-->

<!-- Modal -->
<div class="modal fade" id="thememodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
       <div class="modal-header">
        <h5 class="modal-title" id="cancelModalTitle">Change Theme & Font Color </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form method="POST"  id="color_settings" >
            @csrf
            <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
            
            <input type="hidden" name="id" value="{{$socialmedia->id ?? ''}}">
              
              <fieldset>
            
           
            

                  <div class="row">
                    
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label for="">Click to choose Theme  color </label><br>
                        <input class="form-control" name="color" value="{{$socialmedia->color ?? ''}}" id="color-picker"  type="color" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="mb-3">
                        <label for="">Click to choose Font  color </label><br>
                        <input class="form-control" name="font_color" value="{{$socialmedia->font_color ?? ''}}" id="color-picker2"   type="color" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  
                  
                 
                  </div>
               

        <button type="submit" class="btn btn-primary" id="site_btn">Submit</button>

              
                
                </div>
               

              </fieldset>
            </form>
      </div>
    
    </div>
  </div>
</div>

<!--Theme Modal-->

<!--Quick Links Modal-->


<!-- Modal -->

<div class="modal fade" id="quicklinksstartup"  data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog" style="      left: 15%;
    float: left;
    top: 10% !important;
    ">
    <div class="modal-content">
      
      <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                
                <div class="quick_div">
                <p>
                    <img width="20" height="20" src="https://img.icons8.com/material-outlined/20/{{$iconcolor}}/domain.png" alt="domain"/> <span style="    font-weight: 600;font-size: 13px;"> Website Manage </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('managehome')}}">Home Page</a> 
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('courselist')}}">Course Page</a> 
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('aboutusinfo')}}">About Us Page</a>
                   </p>
                   <p class="quick_tags" >
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('addteacher')}}">Educators Page</a>
  
                   </p>
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('addfaq')}}">FAQ's Page</a>

                       
                   </p>
                   <p class="quick_tags" >
                       
                      <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{route('addblog')}}">Add Blogs</a>
                       
                   </p>
                   
                   <p class="quick_tags" >
                       
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('newsletters')}}">Newsletter</a>   
                       
                   </p>
                   
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('digitalclass/color-setting')}}">Colors</a>
                   </p>
                   
                   <p class="quick_tags" >
                       
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="/{{$url_slug}}">My Website</a>
  
                   </p>
               </ul>
                        
                       
                     </div>
                
                     
                        
                       
                        
                   
          
            </div>
          
            <div class="col-md-6">
                    
                       
                        
                     
                    <div class="quick_div">
                <p>
              <img width="20" height="20" src="https://img.icons8.com/material-outlined/20/{{$iconcolor}}/android-user.png" alt="android-user"/> <span> System Settings </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('purchase')}}">Billing & Account</a>
                   </p>
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('digitalclass/manage/profile')}}">Profile</a>
                   </p>
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('sitesettings')}}">Site Settings</a>
                   </p>
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('sidebar-menu')}}">Sidebar Menu</a>
                   </p>
                 
                
                   
              
               </ul>
                        
                       
                     </div>        
                       
                        
                   
          
            </div>
          
        </div>
      </div>
     
    </div>
  </div>
</div>

<!--Quick Links Modal-->

<!-- Modal -->

<div class="modal fade" id="quicklinks"  data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" style="   left:7%; top:10% !important;
    margin: auto !important;">
    <div class="modal-content">
      
      <div class="modal-body">
        <div class="row">
            <div class="col-md-3">
                
                <div class="quick_div">
                <p>
                    <img width="20" height="20" src="https://img.icons8.com/material-outlined/20/{{$iconcolor}}/domain.png" alt="domain"/><span> Website Builder </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('managehome')}}">Home Page</a> 
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('courselist')}}">Course Page</a> 
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('aboutusinfo')}}">About Us Page</a>
                   </p>
                   <p class="quick_tags" >
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('addteacher')}}">Educators Page</a>
  
                   </p>
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('addfaq')}}">FAQ's Page</a>

                       
                   </p>
                   <p class="quick_tags" >
                       
                      <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{route('addblog')}}">Add Blogs</a>
                       
                   </p>
                   
                   <p class="quick_tags" >
                       
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('newsletters')}}">Newsletter</a>   
                       
                   </p>
                   
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('digitalclass/color-setting')}}">Colors</a>
                   </p>
                   
                   <p class="quick_tags" >
                       
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="/{{$url_slug}}">My Website</a>
  
                   </p>
               </ul>
                        
                       
                     </div>
                <div class="quick_div">
                <p>
                    <img  src="https://img.icons8.com/ios/20/{{$iconcolor}}/exam.png" alt="exam"/><span> Examination </span>
                </p>
               <ul style="padding:0px !important;">
                 
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links"  href="{{url('exam-group')}}">Exam Group</a>

                       
                   </p>
                   <p class="quick_tags" >
                       
                      <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('exam-schedule')}}">Exam Schdule</a>
                       
                   </p>
                   
                   <p class="quick_tags" >
                       
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('design-admit')}}">Design Admit Card</a>   
                       
                   </p>
                   
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links"  href="{{url('print-admitcard')}}">Print Admit Card</a>
                   </p>
                   
                   <p class="quick_tags" >
                       
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('design-marksheet')}}">Design Marksheet</a>
  
                   </p>
                   <p class="quick_tags" >
                       
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('add/mark')}}">Add Marks</a>
  
                   </p>
                   <!--<p class="quick_tags" >-->
                       
                   <!--  <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('print-marksheet')}}">Print Marksheet</a>-->
  
                   <!--</p>-->
               </ul>
                        
                       
                     </div>
                     
                        
                       
                        
                   
          
            </div>
            <div class="col-md-3">
                  <div class="quick_div"> 
                <p>
             <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/system-task.png" alt="system-task"/> <span style="    font-weight: 600;font-size: 13px;"> Front Office </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{route('viewenquiry')}}">Admission Enquiry</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{route('visitors')}}">Visitor Book</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{route('generalcalls')}}">Absent Calling</a>
                   </p>
                   <p class="quick_tags" >
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('complains')}}">Complains</a>
  
                   </p>
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{route('postals')}}">Postal Service</a>

                       
                   </p>
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('digitalclass/sources')}}">Add Source</a>

                       
                   </p>
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('digitalclass/enquiry_reason')}}">Add Enquiry Reason</a>

                        
                   </p>
             
                
               </ul>
                        
                      </div> 
                    <div class="quick_div">
                <p>
<img width="20" height="20" src="https://img.icons8.com/external-justicon-lineal-justicon/20/{{$iconcolor}}/external-human-resources-design-amp-thinking-process-justicon-lineal-justicon.png" alt="justicon"/><span> HR Manager </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="/add-staff-idcard">Staff Directory</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('leave-request')}}">Leave Request</a> 
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('leave-type')}}">Leave Type</a>
                   </p>
                   <p class="quick_tags" >
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('staff-department')}}">Department</a>
  
                   </p>
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('staff-designation')}}">Designation</a>

                       
                   </p>
                   <p class="quick_tags" >
                       
                      <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('payroll')}}">Payroll</a>
                       
                   </p>
                   
              
               </ul>
                        
                       
                     </div>     
                        
                                        <div class="quick_div"> 
                <p>
       <img  src="https://img.icons8.com/ios/20/{{$iconcolor}}/us-dollar-circled--v1.png" alt="us-dollar-circled--v1" alt="dollar"/><span> Incomes </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('add-income')}}">Add Income</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('income-head')}}">Income Head</a>
                   </p>
                   
                
             
                
               </ul>
                    </div>    

                        
                   
          
            </div>
            <div class="col-md-3">
                  <div class="quick_div">
                <p>
                        <img  src="https://img.icons8.com/material-outlined/24/{{$iconcolor}}/{{$iconcolor}}/student-male.png" alt="student-male"/> <span style="font-weight:600;font-size:13px;"> Student Info. </span>
                </p>
               <ul style="padding:0px !important;">
                   <!--<p class="quick_tags"  style="">-->
                   <!--  <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('student/detaills')}}">Student Details</a>-->
                   <!--</p>-->
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('student/admission')}}">Student Admission</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('student/category')}}">Student Category</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('section/class')}}">Section & Class</a>
                   </p>
  
             
                
               </ul>
               </div>
               
               <div class="quick_div">
                <p>
                    <img  src="https://img.icons8.com/ios/20/{{$iconcolor}}/exam.png" alt="exam"/><span> Certificates </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('add-student-certificate')}}">Student Certificate</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('/generate-certificate')}}">Generate Certificate</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('/add-student-idcard')}}">Student Id Card</a>
                   </p>
                   <p class="quick_tags" >
                     <i class="fa fa-angle-double-right"></i> <a class="quick_tags_links" href="{{url('/generate-studentid')}}">Generate Student Id</a>
  
                   </p>
                   <p class="quick_tags" >
                    <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('/add-staff-idcard')}}">Staff Id Card</a>

                       
                   </p>
                
                   
              
               </ul>
                        
                       
                     </div>   
                        
                       
                   <div class="quick_div"> 
                <p>
       <img  src="https://img.icons8.com/ios/20/{{$iconcolor}}/us-dollar-circled--v1.png" alt="us-dollar-circled--v1"/><span> Expenses </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('add-expense')}}">Add Expense</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('expense-head')}}">Expense Head</a>
                   </p>
                   
                
             
                
               </ul>
                    </div>         
                        
                       
                        
                   
          
            </div>
            <div class="col-md-3">
                 <div class="quick_div"> 
                <p>
        <img src="https://img.icons8.com/fluency-systems-regular/20/{{$iconcolor}}/pay.png" alt="pay"/><span> Fee Collections </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('digitalclass/fee')}}">Collect Fees</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('offiline-collection')}}"> Offline Payments</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('online-collection')}}">Online Payment</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('fee/master')}}">Fee Master</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('fee/group')}}">Fee Group</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links" href="{{url('fee/type')}}">Fee Type</a>
                   </p>
                   <p class="quick_tags" >
                       <i class="fa fa-angle-double-right"></i>  <a class="quick_tags_links"  href="{{url('fee/discount')}}">Fee Discount</a>
                   </p>
            
             
                
               </ul>
                    </div>    
                       
                        
                    <div class="quick_div">
                <p>
                   <img  src="https://img.icons8.com/ios/20/{{$iconcolor}}/attendance-mark.png" alt="attendance-mark"/><span> Attendance </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('student-attendance')}}">Student Attendance</a>
                   </p>
                 
                
                   
              
               </ul>
                        
                       
                     </div>        
                    <div class="quick_div">
                <p>
              <img width="20" height="20" src="https://img.icons8.com/material-outlined/20/{{$iconcolor}}/android-user.png" alt="android-user"/> <span> System Settings </span>
                </p>
               <ul style="padding:0px !important;">
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('purchase')}}">Billing & Account</a>
                   </p>
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('digitalclass/manage/profile')}}">Profile</a>
                   </p>
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{route('sitesettings')}}">Site Settings</a>
                   </p>
                   <p class="quick_tags"  style="">
                     <i class="fa fa-angle-double-right"></i> <a  class="quick_tags_links" href="{{url('sidebar-menu')}}">Sidebar Menu</a>
                   </p>
                 
                
                   
              
               </ul>
                        
                       
                     </div>        
                       
                        
                   
          
            </div>
          
        </div>
      </div>
     
    </div>
  </div>
</div>

<!--All Plan Modal-->

<div class="modal fade" id="all_plan_modal" role="dialog" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2" tabindex="-1">
     @if($plan == null)
     <div class="modal-dialog  modal-xl">
          @else @if($plan->package === "Start-Up Plan") 
          <div class="modal-dialog modal-dialog-centered modal-lg">
               @elseif($plan->package === "Premium") 
               
               @elseif($plan->package === "Free Trial")
                 <div class="modal-dialog  modal-lg">
               @else
    <div class="modal-dialog modal-dialog-centered modal-lg">
     @endif 
     @endif
      <div class="modal-content" style=" ">
               @if($plan == null)

                      <a href="javascript:void(0);" class="close_full_modal_buttonn">&times;</a>
                      @elseif($plan->package === "Free Trial") 
                     <a href="javascript:void(0);" class="close_full_modal_buttonn">&times;</a>

                      @else
                      
                      @endif

          <!--<h2 class="small-title text-center" style="font-weight:bold;font-size:23px !important;">Choose Plan</h2>-->
          <div class="modal-body" style="">
            <div class="container" style="">
              <div class="tab-content pricing-tab-content" id="pills-tabContent">
                <div class="tab-pane show active" id="monthly-plans" role="tabpanel" aria-labelledby="monthly-plans-tab">
                      @if($plan == null ||  "Free Trial")
                      
                      @else
                    
                      
                       <button type="button" class="Closepremuimindex" data-dismiss="modal" aria-label="Closepremuim" style=" font-size: 26px;margin-bottom:10px;    background: transparent;border:none; ">
                        <span aria-hidden="true" style="margin-top: -30px;
                               ">&times;</span>
                            
                      </button>
                      
                      
                         @endif
                  <div class="row d-flex " id="mob_show_null" style="    margin-bottom: 10px;">
                      
                   @if($plan == null)
                    <div class="col-md-4" id="2day_div">
                      <div class="card " style="">
                        <div class="card-header" style=" ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:25px;">START FREE TRIAL</b>
                          </h5>
                         
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                              <div class="p-2">
                                <h4 class="pricing-plan-title d-flex" style="font-size: 1.8rem;font-weight: bold;">
                                <span id="basic_amount" style="font-size: 18px !important;color:#000000 !important;">Free Trial for 2 Days</span>
                              </h4>
                            </div>
                            <div class="p-2">
                                @if(empty($trial_plan))
                              <button type="button" class="btn btn-primary btn_2days" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Start </button>
                     @else
                     <button type="button" class="btn btn-primary btn_availed_offer" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Start </button>
                     @endif
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        
                          <div class="mobile_plan_show">
                        
                        <a class="btn btn-primary-outline mt-2" data-bs-toggle="collapse" style="font-size: 15px;
    font-weight: 500;
    color: #263a4a;
    width: -webkit-fill-available;" href="#collapseExample3" role="button" aria-expanded="false" aria-controls="collapseExample3">
    Click to view all Benefits..
  </a>
                         <div class="collapse" id="collapseExample3">
                        <div class="card-body" style="padding:0px !important;">
                        
                           <ul class="pricing-plan-features">
                       <br>
                        <li>
                        
                          <b>Your Business Showcase On Marketplace</b>
                         
                        </li>
                       
                        <li>
                        
                          <b>Expanded Audience Reach</b>
                         
                        </li>
                        
                        <li>
                        
                          <b>Organic Marketing and Promotion</b>
                         
                        </li>
                       
                        <li>
                        
                          <b>Access to Technology</b>
                         
                        </li>
                       
                        <li>
                        
                          <b>Quality Leads Organically</b>
                         
                        </li>
                        <li>
                        
                          <b>Community Building </b>
                         
                        </li>
                        <li>
                        
                          <b>Feedback and Reviews </b>
                         
                        </li>
                        <li>
                        
                          <b>Brand Exposure </b>
                         
                        </li>
                        <li>
                        
                          <b>Global Reach </b>
                         
                        </li>
                       
                      
                      
                  
                    
                      </ul>
                         
                        </div>
                        </div>
                        </div>
                         <div class="desktop_plan_show">
                             
                             <div class="card-body" style="padding:0px !important;">
                        
                         <ul class="pricing-plan-features">
                       <br>
                        <li>
                        
                          <b>Your Business Showcase On Marketplace</b>
                        
                        </li>
                       
                        <li>
                        
                          <b>Expanded Audience Reach</b>
                         
                        </li>
                        
                        <li>
                        
                          <b>Organic Marketing and Promotion</b>
                         
                        </li>
                       
                        <li>
                        
                          <b>Access to Technology</b>
                         
                        </li>
                       
                        <li>
                        
                          <b>Quality Leads Organically</b>
                         
                        </li>
                        <li>
                        
                          <b>Community Building </b>
                         
                        </li>
                        <li>
                        
                          <b>Feedback and Reviews </b>
                         
                        </li>
                        <li>
                        
                          <b>Brand Exposure </b>
                         
                        </li>
                        <li>
                        
                          <b>Global Reach </b>
                         
                        </li>
                       
                      
                      
                  
                    
                      </ul>
                         
                        </div> 
                             
                         </div>
                      </div>
                    </div>
                    <div class="col-md-4" id="free_div">
                      <div class="card " style="">
                        <div class="card-header" style=" ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:25px;">Start-Up Plan</b>
                          </h5>
                         
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                              <div class="p-2">
                                <h4 class="pricing-plan-title d-flex" style="font-size: 15px;font-weight: bold;">
                                <span style="font-family: sans-serif;" style="font-size: 18px;color:#000000 !important;">₹</span>
                                <span id="basic_amount" style="font-size: 18px !important;color:#000000 !important;">1299</span>
                                <span style="font-size:18px;color:#000000 !important;" id="tenure">/Yearly</span>
                              </h4>
                            </div>
                            <div class="p-2">
                              <button type="button" class="btn btn-primary btn_start_up" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Select</button>
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        
                          <div class="mobile_plan_show">
                        
                        <a class="btn btn-primary-outline mt-2" data-bs-toggle="collapse" style="font-size: 15px;
    font-weight: 500;
    color: #263a4a;
    width: -webkit-fill-available;" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
     Click to view all Benefits..
  </a>
                         <div class="collapse" id="collapseExample">
                        <div class="card-body" style="padding:0px !important;">
                        
                           <ul class="pricing-plan-features">
                       <br>
                        <li>
                        
                          <b>Your Brand Visible on Marketplace</b>
                          <ul class="pricing-plan-features">
                             <p>🌐 Increase Your Online Presence with Digital Class Optimisation  </p> 
                          </ul>
                        </li>
                        <li>
                     
                          <b> Get Students Inquiries


</b>
                          <ul class="pricing-plan-features">
                       <p>📣 Attract Potential Students via digital class app and Web in high volume traffic 
 </p> 

                          </ul>
                        </li>
                        <li>
                     
                          <b>Build Your Own Website



</b>
                          <ul class="pricing-plan-features">
                              <p>🖥 Create a Stunning Website with</p>
                              <p>🎨 Pre Designed Template</p>
                              <p>📩 Inquiry Management</p>
                              <p>🏬 Your Own Digital Store</p>
                              <p>📱 Mobile Responsive Design</p>
                              <p>💼 Sell Courses via Omni Channel</p>
                              <p>📝 Blog Management</p>
                              <p>🖼 Media Integrates</p>
                              <p>🔍 SEO Base Optimization</p>
                              <p>📚 Educators Page Setup</p>
                          </ul>
                        </li>
                        <li>
                     
                          <b>Get Program Benefits</b>
                          <ul class="pricing-plan-features">
                              <p>🚀 Unlock Program Benefits</p>
                              <p>	💻 Traffic Via Digital Class</p>
                              <p>🤝 Affiliate Program</p>
                              <p>🤝 Admission Partner Program</p>
                          </ul>
                        </li>
                      
                      
                  
                    
                      </ul>
                         
                        </div>
                        </div>
                        </div>
                         <div class="desktop_plan_show">
                             
                             <div class="card-body" style="padding:0px !important;">
                        
                           <ul class="pricing-plan-features">
                       <br>
                        <li>
                        
                          <b>Your Brand Visible on Marketplace</b>
                          <ul class="pricing-plan-features">
                             <p>🌐 Increase Your Online Presence with Digital Class Optimisation  </p> 
                          </ul>
                        </li>
                        <li>
                     
                          <b> Get Students Inquiries


</b>
                          <ul class="pricing-plan-features">
                       <p>📣 Attract Potential Students via digital class app and Web in high volume traffic 
 </p> 

                          </ul>
                        </li>
                        <li>
                     
                          <b>Build Your Own Website



</b>
                          <ul class="pricing-plan-features">
                              <p>🖥 Create a Stunning Website with</p>
                              <p>🎨 Pre Designed Template</p>
                              <p>📩 Inquiry Management</p>
                              <p>🏬 Your Own Digital Store</p>
                              <p>📱 Mobile Responsive Design</p>
                              <p>💼 Sell Courses via Omni Channel</p>
                              <p>📝 Blog Management</p>
                              <p>🖼 Media Integrates</p>
                              <p>🔍 SEO Base Optimization</p>
                              <p>📚 Educators Page Setup</p>
                          </ul>
                        </li>
                        <li>
                     
                          <b>Get Program Benefits</b>
                          <ul class="pricing-plan-features">
                              <p>🚀 Unlock Program Benefits</p>
                              <p>	💻 Traffic Via Digital Class</p>
                              <p>🤝 Affiliate Program</p>
                              <p>🤝 Admission Partner Program</p>
                          </ul>
                        </li>
                      
                      
                  
                    
                      </ul>
                         
                        </div> 
                             
                         </div>
                      </div>
                    </div>
                    <div class="col-md-4" id="fill_md_2">
                      <div class="card pricing-card text-left" style="">
                        <div class="card-header" style="   ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:25px;">Premium Plan</b>
                          </h5>
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                            <div class="p-2">
                              <h4 class="pricing-plan-title d-flex" style="font-size: 15px;font-weight: bold;">
                                <span style="font-family: sans-serif;" style="font-size: 18px;color:#000000 !important;">₹</span style="float:right;">
                                <span id="basic_amount" style="font-size: 18px !important;color:#000000 !important;">12999</span>
                                <span style="font-size:18px;color:#000000 !important;">/Yearly</span>
                              </h4>
                            </div>
                            <div class="p-2">
                              <button type="button" class="btn btn-primary btn_free_three" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Select</button>
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        <div class="mobile_plan_show">
        <a class="btn btn-primary-outline mt-2" data-bs-toggle="collapse"  style="font-size: 15px;
    font-weight: 500;
    color: #263a4a;
    width: -webkit-fill-available;" href="#collapseExample2" role="button" aria-expanded="false" aria-controls="collapseExample2">
     Click to view all Benefits..
  </a>
  
                         <div class="collapse" id="collapseExample2">
                        <div class="card-body" style="padding:0px !important;">
                          <ul class="pricing-plan-features">
                    <br>
                        <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                   
                    
                        
                  
                    
                      </ul>
                        </div>
                        
                        </div>
                        </div>
                        <div class="desktop_plan_show">
                             <div class="card-body" style="padding:0px !important;">
                          <ul class="pricing-plan-features">
                    <br>
                        <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                   
                    
                        
                  
                    
                      </ul>
                        </div>
                        </div>
                      </div>
                    </div>
                     @else 
                     @if($plan->package === "Start-Up Plan") 
                <div class="modal-header" style="padding: 0px;">
                   
                      
                      
                    </div>
                    <div class="col-md-12">
                      <div class=" text-left" style="">
                        <div class="" style="  ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:25px;">Premium Plan</b>
                          </h5>
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                            <div class="p-2">
                              <h4 class="pricing-plan-title d-flex" style="font-size: 15px;font-weight: bold;">
                                <span style="font-family: sans-serif;" style="font-size: 18px;color:#000000 !important;">₹</span style="float:right;">
                                <span id="basic_amount" style="font-size: 18px !important;color:#000000 !important;">12999</span>
                                <span style="font-size:18px;color:#000000 !important;" id="tenure">/Yearly</span>
                              </h4>
                            </div>
                            <div class="p-2">
                              <button type="button" class="btn btn-primary btn_free_three" style="color:#ffffff !important;background:#ff6620 !important;  width: -webkit-fill-available;
                     ">Select</button>
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        <div class="card-body" style="padding:0px !important;">
                           <ul class="pricing-plan-features">
                    
                      
                    <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                    
                      </ul>
                        </div>
                      </div>
                    </div>
                    @elseif($plan->package === "Premium")
                    @elseif($plan->package === "Free Trial")
                     <div class="col-md-6" id="free_div">
                      <div class="card " style="">
                        <div class="card-header" style=" ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:25px;">Start-Up Plan</b>
                          </h5>
                         
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                              <div class="p-2">
                                <h4 class="pricing-plan-title d-flex" style="font-size: 15;font-weight: bold;">
                                <span style="font-family: sans-serif;" style="font-size: 18px;color:#000000 !important;">₹</span>
                                <span id="basic_amount" style="font-size: 18px !important;color:#000000 !important;">1299</span>
                                <span style="font-size:18px;color:#000000 !important;" id="tenure">/Yearly</span>
                              </h4>
                            </div>
                            <div class="p-2">
                              <button type="button" class="btn btn-primary btn_start_up" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Select</button>
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        
                          <div class="mobile_plan_show">
                        
                        <a class="btn btn-primary-outline mt-2" data-bs-toggle="collapse" style="font-size: 15px;
    font-weight: 500;
    color: #263a4a;
    width: -webkit-fill-available;" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
     Click to view all Benefits..
  </a>
                         <div class="collapse" id="collapseExample">
                        <div class="card-body" style="padding:0px !important;">
                        
                           <ul class="pricing-plan-features">
                       <br>
                        <li>
                        
                          <b>Your Brand Visible on Marketplace</b>
                          <ul class="pricing-plan-features">
                             <p>🌐 Increase Your Online Presence with Digital Class Optimisation  </p> 
                          </ul>
                        </li>
                        <li>
                     
                          <b> Get Students Inquiries


</b>
                          <ul class="pricing-plan-features">
                       <p>📣 Attract Potential Students via digital class app and Web in high volume traffic 
 </p> 

                          </ul>
                        </li>
                        <li>
                     
                          <b>Build Your Own Website



</b>
                          <ul class="pricing-plan-features">
                              <p>🖥 Create a Stunning Website with</p>
                              <p>🎨 Pre Designed Template</p>
                              <p>📩 Inquiry Management</p>
                              <p>🏬 Your Own Digital Store</p>
                              <p>📱 Mobile Responsive Design</p>
                              <p>💼 Sell Courses via Omni Channel</p>
                              <p>📝 Blog Management</p>
                              <p>🖼 Media Integrates</p>
                              <p>🔍 SEO Base Optimization</p>
                              <p>📚 Educators Page Setup</p>
                          </ul>
                        </li>
                        <li>
                     
                          <b>Get Program Benefits</b>
                          <ul class="pricing-plan-features">
                              <p>🚀 Unlock Program Benefits</p>
                              <p>	💻 Traffic Via Digital Class</p>
                              <p>🤝 Affiliate Program</p>
                              <p>🤝 Admission Partner Program</p>
                          </ul>
                        </li>
                      
                      
                  
                    
                      </ul>
                         
                        </div>
                        </div>
                        </div>
                         <div class="desktop_plan_show">
                             
                             <div class="card-body" style="padding:0px !important;">
                        
                           <ul class="pricing-plan-features">
                       <br>
                        <li>
                        
                          <b>Your Brand Visible on Marketplace</b>
                          <ul class="pricing-plan-features">
                             <p>🌐 Increase Your Online Presence with Digital Class Optimisation  </p> 
                          </ul>
                        </li>
                        <li>
                     
                          <b> Get Students Inquiries


</b>
                          <ul class="pricing-plan-features">
                       <p>📣 Attract Potential Students via digital class app and Web in high volume traffic 
 </p> 

                          </ul>
                        </li>
                        <li>
                     
                          <b>Build Your Own Website



</b>
                          <ul class="pricing-plan-features">
                              <p>🖥 Create a Stunning Website with</p>
                              <p>🎨 Pre Designed Template</p>
                              <p>📩 Inquiry Management</p>
                              <p>🏬 Your Own Digital Store</p>
                              <p>📱 Mobile Responsive Design</p>
                              <p>💼 Sell Courses via Omni Channel</p>
                              <p>📝 Blog Management</p>
                              <p>🖼 Media Integrates</p>
                              <p>🔍 SEO Base Optimization</p>
                              <p>📚 Educators Page Setup</p>
                          </ul>
                        </li>
                        <li>
                     
                          <b>Get Program Benefits</b>
                          <ul class="pricing-plan-features">
                              <p>🚀 Unlock Program Benefits</p>
                              <p>	💻 Traffic Via Digital Class</p>
                              <p>🤝 Affiliate Program</p>
                              <p>🤝 Admission Partner Program</p>
                          </ul>
                        </li>
                      
                      
                  
                    
                      </ul>
                         
                        </div> 
                             
                         </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="fill_md_2">
                      <div class="card pricing-card text-left" style="">
                        <div class="card-header" style="   ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:25px;">Premium Plan</b>
                          </h5>
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                            <div class="p-2">
                              <h4 class="pricing-plan-title d-flex" style="font-size: 15;font-weight: bold;">
                                <span style="font-family: sans-serif;" style="font-size: 18px;color:#000000 !important;">₹</span style="float:right;">
                                <span id="basic_amount" style="font-size: 18px !important;color:#000000 !important;">1299</span>
                                <span style="font-size:18px;color:#000000 !important;">/Yearly</span>
                              </h4>
                            </div>
                            <div class="p-2">
                              <button type="button" class="btn btn-primary btn_free_three" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Select</button>
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        <div class="mobile_plan_show">
        <a class="btn btn-primary-outline mt-2" data-bs-toggle="collapse"  style="font-size: 15px;
    font-weight: 500;
    color: #263a4a;
    width: -webkit-fill-available;" href="#collapseExample2" role="button" aria-expanded="false" aria-controls="collapseExample2">
     Click to view all Benefits..
  </a>
  
                         <div class="collapse" id="collapseExample2">
                        <div class="card-body" style="padding:0px !important;">
                          <ul class="pricing-plan-features">
                    <br>
                        <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                   
                    
                        
                  
                    
                      </ul>
                        </div>
                        
                        </div>
                        </div>
                        <div class="desktop_plan_show">
                             <div class="card-body" style="padding:0px !important;">
                          <ul class="pricing-plan-features">
                    <br>
                        <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                   
                    
                        
                  
                    
                      </ul>
                        </div>
                        </div>
                      </div>
                    </div>
                    @else
                    <div class="col-md-6">
                      <div class="card pricing-card text-left shadow border-0" style="border-radius: var(--border-radius-lg);">
                        <div class="card-header" style="padding-top: 10px !important;   ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:17px;">Standard</b>
                          </h5>
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                            <div class="p-2">
                              <h4 class="pricing-plan-title d-flex" style="font-size: 1.8rem;font-weight: bold;">
                                <span style="font-family: sans-serif;" style="font-size: 20px;color:#000000 !important;">₹</span style="float:right;">
                                <span id="basic_amount" style="font-size: 28px !important;color:#000000 !important;">12999</span>
                                <span style="font-size:14px;margin-top: 10px !important;color:#000000 !important;" id="tenure">/Yearly</span>
                              </h4>
                            </div>
                            <div class="p-2">
                              <button type="button" class="btn btn-primary btn_free" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Select</button>
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        <div class="card-body" style="padding:0px !important;">
                          <ul class="pricing-plan-features">
                             <li>
                        
                          <b>All Including In Startup plan 




</b>
                          <ul class="pricing-plan-features"></ul>
                        </li><br>
                        <li>
                     
                            <b>Get ERP Solution for better Management 

                                    </b>
                            <ul class="pricing-plan-features">
                              <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                              <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                                     </p>
                              <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                              <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                              <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                              <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                              <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                              <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                              <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                              <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                              <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                              <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                               </p>
                          </ul>
                        </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="free_div">
                      <div class="card pricing-card text-left shadow border-0" style="border-radius: var(--border-radius-lg);">
                        <div class="card-header" style="padding-top: 10px !important;   ">
                          <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                            <b style="font-size:17px;">Start-Up Plan</b>
                          </h5>
                          <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                          <!--<span style="font-size: 14px;">Starts at</span>-->
                          <div class="d-flex flex-row" style="justify-content: space-between;">
                             <div class="p-2">
                                <h4 class="pricing-plan-title d-flex" style="font-size: 1.8rem;font-weight: bold;">
                                <span style="font-family: sans-serif;" style="font-size: 20px;">₹</span style="float:right;">
                                <span id="basic_amount" style="font-size: 28px !important;">1299</span>
                                <span style="font-size:14px;margin-top: 10px !important;" id="tenure">/Yearly</span>
                              </h4>
                            </div>
                            <div class="p-2">
                              <button type="button" class="btn btn-primary btn_start_up" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
                     ">Select</button>
                            </div>
                          </div>
                          <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                          </p>
                        </div>
                        <div class="card-body" style="padding:0px !important;">
                          <ul class="pricing-plan-features">
                           <ul class="pricing-plan-features">
                    
                          <li>
                        
                          <b>Your Brand Visible on Marketplace</b>
                          <ul class="pricing-plan-features">
                             <p>🌐 Increase Your Online Presence with Digital Class Optimisation  </p> 
                          </ul>
                        </li>
                        <li>
                     
                          <b> Get Students Inquiries


</b>
                          <ul class="pricing-plan-features">
                       <p>📣 Attract Potential Students via digital class app and Web in high volume traffic 
 </p> 

                          </ul>
                        </li>
                        <li>
                     
                          <b>Build Your Own Website



</b>
                          <ul class="pricing-plan-features">
                              <p>🖥 Create a Stunning Website with</p>
                              <p>🎨 Pre Designed Template</p>
                              <p>📩 Inquiry Management</p>
                              <p>🏬 Your Own Digital Store</p>
                              <p>📱 Mobile Responsive Design</p>
                              <p>💼 Sell Courses via Omni Channel</p>
                              <p>📝 Blog Management</p>
                              <p>🖼 Media Integrates</p>
                              <p>🔍 SEO Base Optimization</p>
                              <p>📚 Educators Page Setup</p>
                          </ul>
                        </li>
                        <li>
                     
                          <b>Get Program Benefits</b>
                          <ul class="pricing-plan-features">
                              <p>🚀 Unlock Program Benefits</p>
                              <p>	💻 Traffic Via Digital Class</p>
                              <p>🤝 Affiliate Program</p>
                              <p>🤝 Admission Partner Program</p>
                          </ul>
                        </li>
                      
                  
                    
                      </ul>
                          </ul>
                        </div>
                      </div>
                    </div>
                    @endif
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        </div>
        </div>
     




    <div class="modal fade" id="enquiry_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content" style="">
        <div class="modal-header" style="">
          <h4 class="" id="exampleModalLabel" style="font-size:22px;    margin-left: 12rem;">Enquiry</h4>
          <button type="button" class="close" id="enquiry_close" data-dismiss="modal" aria-label="Close" style="background: transparent;
                 border: none;
                   font-size: 22px;">
            <span aria-hidden="true">x</span>
          </button>
        </div>
        <div class="modal-body">
          <form method="POST" id="enquiry_form">
            <div class="form-group">
              <input type="text" class="form-control " id="exampleInputEmail1" name="name" aria-describedby="emailHelp" placeholder="Enter Name" style="height: 45px;">
            </div>
            <div class="form-group">
              <input type="email" class="form-control" id="exampleInputEmail1" name="email" aria-describedby="emailHelp" placeholder="Enter Email" style="height: 45px;">
            </div>
            <div class="form-group">
              <input type="text" class="form-control" id="exampleInputEmail1" name="phone" maxlength="10" minlength="10" aria-describedby="emailHelp" placeholder="Enter Number" style="height: 45px;">
            </div>
            <div class="form-group">
              <select class="form-control" aria-label="Default select example" name="enquiry_for" id="select_opt" class="form-control" onchange="showfield(this.options[this.selectedIndex].value)" style="height: 45px;">
                <option selected disabled>Select Requirement</option>
                <option value="Advertisement on Digital Class
                    ">Advertisement on Digital Class </option>
                <option value="Student Leads, Call or Enquiries">Student Leads, Call or Enquiries </option>
                <option value="Marketing & promotion">Marketing & promotion </option>
                <option value="Need Own Website

                  ">Need Own Website </option>
                <option value="Need Application
                       ">Need Application </option>
                </option>
                <option value="Sell Online Courses
                   ">Sell Online Courses </option>
                <option value="Other">other </option>
              </select>
            </div>
       
            <div id="div1"></div>
            <br>
            <div class="form-group">
              <button type="submit" class="btn btn-primary" id="btn_enquiry">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
</div>


<!--All Plan Modal-->

<!--If Start up Plan Modal-->

<!-- Modal -->
<div class="modal fade" id="ifstartup_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="padding:1px !important; display: grid !important;justify-content: right !important;">
        <button type="" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="    font-size: 34px;
    background: transparent;
    border: none;">&times;</button>
      </div>
      <div class="modal-body">
        <div class="container" style="">
          <div class="row d-flex " id="mob_show_null" style="    margin-bottom: 10px;">
        
           
            <div class="col-md-12" id="fill_md_2">
              <div class="card pricing-card text-left" style="">
                <div class="card-header" style="   ">
                  <h5 class="pricing-plan-cost" style="font-weight: 500;font-size:1.8rem;color:green;">
                    <b style="font-size:25px;">Premium Plan</b>
                  </h5>
                  <!--<l style="font-size: 12px;margin-bottom: 3px;">Showcase your business in front of Millions of targeted Users using Digital Class platform</l>-->
                  <!--<span style="font-size: 14px;">Starts at</span>-->
                  <div class="d-flex flex-row" style="justify-content: space-between;">
                    <div class="p-2">
                      <h4 class="pricing-plan-title d-flex" style="font-size: 15px;font-weight: bold;">
                        <span style="font-family: sans-serif;" style="font-size: 18px;color:#000000 !important;">₹</span style="float:right;">
                        <span id="basic_amount" style="font-size: 18px !important;color:#000000 !important;">12999</span>
                        <span style="font-size:18px;color:#000000 !important;">/Yearly</span>
                      </h4>
                    </div>
                    <div class="p-2">
                      <button type="button" class="btn btn-primary btn_free_three" style="color:#ffffff !important;background:#ff6620 !important;width: -webkit-fill-available;
             ">Select</button>
                    </div>
                  </div>
                  <!--<p data-toggle="tooltip" data-placement="bottom" title="₹6000/year" style="margin-bottom: 0px;font-size: 12px;" id="billed_anual_basic">&emsp;Billed annually <span style="color:green;color: green;font-weight: bold;border-bottom: 1px solid;">You save <span style="font-family: sans-serif;">₹</span>3600 </span>-->
                  </p>
                </div>
                <div class="mobile_plan_show">
<a class="btn btn-primary-outline mt-2" data-bs-toggle="collapse"  style="font-size: 15px;
font-weight: 500;
color: #263a4a;
width: -webkit-fill-available;" href="#collapseExample2" role="button" aria-expanded="false" aria-controls="collapseExample2">
Click to view all Benefits..
</a>

                 <div class="collapse" id="collapseExample2">
                <div class="card-body" style="padding:0px !important;">
                  <ul class="pricing-plan-features">
            <br>
                <li>
                
                  <b>All Including In Startup plan 




</b>
                  <ul class="pricing-plan-features"></ul>
                </li><br>
                <li>
             
                    <b>Get ERP Solution for better Management 

                            </b>
                    <ul class="pricing-plan-features">
                      <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                      <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                             </p>
                      <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                      <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                      <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                      <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                      <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                      <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                      <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                      <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                      <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                      <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                       </p>
                  </ul>
                </li>
           
            
                
          
            
              </ul>
                </div>
                
                </div>
                </div>
                <div class="desktop_plan_show">
                     <div class="card-body" style="padding:0px !important;">
                  <ul class="pricing-plan-features">
            <br>
                <li>
                
                  <b>All Including In Startup plan 




</b>
                  <ul class="pricing-plan-features"></ul>
                </li><br>
                <li>
             
                    <b>Get ERP Solution for better Management 

                            </b>
                    <ul class="pricing-plan-features">
                      <p>🏢 <b>Reception Management</b>:Streamline visitor check-ins and front desk operations.</p>
                      <p>👩‍💼 <b>HR Management</b>: Efficiently handle recruitment, payroll, and employee records.
                             </p>
                      <p>📚 <b>Students Management</b>:Organize admissions, enrollments, and academic records.</p>
                      <p>💰 <b>Fees Management</b>: Easily collect fees and manage financial transactions.</p>
                      <p>📜 <b>Certificate Management</b>:Organize qualifications and certifications.</p>
                      <p>💸 <b>Income Management</b>: Maximize revenue and analyze financial transactions.</p>
                      <p>💼 <b>Expense Management</b>: Control expenditures and budgeting.</p>
                      <p>📝 <b>Examination</b>: Simplify exam scheduling and grading.</p>
                      <p> 🙋 <b>Attendants Management</b>: Track attendance records effortlessly.</p>
                      <p> 👨‍🏫 <b>Teacher Management</b>: Support educators with scheduling and performance tracking.</p>
                      <p>📞 <b>Communication System</b>:Manage and send emails, Notifications, Sms ect.</p>
                      <p>📈 <b>Reports Analysis</b>: Make data-driven decisions using insightful reports.
                       </p>
                  </ul>
                </li>
           
            
                
          
            
              </ul>
                </div>
                </div>
              </div>
            </div>
          
          
          </div>
        
        </div>
      </div>
   
    </div>
  </div>
</div>
<!--If Start up Plan Modal-->
<!--Quick Links Modal-->
    <!-- Bootstrap core JavaScript-->
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{asset('assets/admin/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{asset('assets/admin/js/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{asset('assets/admin/vendor/chart.js/Chart.min.js')}}"></script>
    <!-- Page level plugins -->
    <script src="{{asset('assets/admin/vendor/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>

    <!-- Page level custom scripts -->
    <script src="{{asset('assets/admin/js/datatables-demo.js')}}"></script>
    <!-- Page level custom scripts -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <!--<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>-->
 <script type="text/javascript">

function googleTranslateElementInit() {

  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');

}

</script>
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
fbq('init', '108082621191571'); // pixel ID


$(".no_plan").click(function() {
        $("#exampleModalToggle").modal('show');
        
 });


    $("#btn_logout").click(function() {
        
        localStorage.removeItem("isAppLogin");
        
    });

 $(document).ready(function() {
//      var windowWidth = $(window).width();

//      if (windowWidth <= 768) {
// $('#accordionSidebar').addClass('navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled');


// }else{
    
// }
  if(localStorage.getItem("isAppLogin")){
      
    $("#btn_logout").attr("href", "/application/login");  
      
  }else{
      
    $("#btn_logout").attr("href", "/admin/login");  

  }

   var premuim = $("#premuim").val();
   var affiliate_id = $("#affiliate_id").val();

 
   var expiry_date = $("#expiry_date").val();

   if (premuim === "Premium") {
    
    //   $('#basic_divs').hide();
    //   $('#startup_divs').hide();
       if(today > expiry_date){
        //   $("#exampleModalToggle").modal('show');
           //ajax for delete
       }else{
        //   $("#exampleModalToggle").modal('hide');
       }
     
   
     
   }
   else if (premuim === "Start-Up Plan") {
         //$('#startup_divs').hide();
    
       if(today > expiry_date){
        //   $("#exampleModalToggle").modal('show');
           //ajax for delete
       }else{
        //   $("#ifstartup_modal").modal('show');
       }
     
   
     
   }
   else if (premuim === "Premium") {
    
          $('#basic_divs').hide();
       if(today > expiry_date){
        //   $("#exampleModalToggle").modal('show');
           //ajax for delete
       }else{
        //   $("#exampleModalToggle").modal('hide');
       }
     
   
     
   }
   
   else if (premuim === "Free Trial") {
       
var date = new Date(expiry_date);

date.setDate(date.getDate() - 1);

var onedaybefore = date.toISOString().split('T')[0];


       if(today > expiry_date){
           
           
// $("#exampleModalToggle").modal('show');

       var formdata = new FormData();
                 
    formdata.append('affiliate_id', $("#affiliate_id").val());
         
          $.ajax({
type: "POST",
url: "{{url('delete_plan')}}",
data: formdata,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{



},
error: function(errResponse) {


}
});

          $.ajax({
type: "POST",
url: "{{url('send_after_message')}}",
data: formdata,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{



},
error: function(errResponse) {


}
});
           
       }

       else if(today === onedaybefore){
           
          
           var formdata = new FormData();
                 
    formdata.append('affiliate_id', $("#affiliate_id").val());
         
           $.ajax({
type: "POST",
url: "{{url('send_before_message')}}",
data: formdata,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{



},
error: function(errResponse) {


}
});
           
           
           console.log("hi")
       }

       else{
           
        //   $("#exampleModalToggle").modal('show');
       }
     
   
     
   }
   else{
    
       
    //   $("#exampleModalToggle").modal('show');
       
   }
 });

function showfield(name){
 if(name=='Other'){
     document.getElementById('div1').innerHTML='<textarea class="form-control"  name="enquiry_for" placeholder="Please Especify" style=""/></textarea>';
 }
 else{ document.getElementById('div1').innerHTML='';
 }
}

// Enquiry 


 $('#enquiry_form').submit(function(e){

$("#btn_enquiry").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('enterprise/enquiry')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
        $("#enquiry_modal").modal('hide');

 swal("Request Submited Successfully", "Our Team Contact You Soon", "success");

$("#btn_enquiry").prop('disabled', false);

},
error: function(errResponse) {
 swal("Somthing Went Wrong!", "Enquiry not Submited", "error");
$("#btn_enquiry").prop('disabled', false);


}
});

});


// Enquiry End
$(".enquiry_button").click(function() {
        $("#enquiry_modal").modal('show');
        
        $("#profmodal").modal('hide');
 });
$("#enquiry_close").click(function() {
        $("#enquiry_modal").modal('hide');
        
       
 });
 
$(".btn_availed_offer").click(function() {
        
         swal("Oops !", "You already taken this trial", "error");
       
 });



var today = new Date();
var dd = String(today.getDate()).padStart(2, '0');
var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
var yyyy = today.getFullYear();

today = yyyy + '-' + mm + '-' + dd;


 
 
 $(".prof_btn").click(function() {
        $("#profmodal").modal('show');
 });
 $(".prof_btn_three").click(function() {
        $("#399_modal").modal('show');
 });
 
 $(".Benefits_btn").click(function() {
        $("#benefitmodal").modal('show');
 });
 $(".startup_btn").click(function() {
        $("#startups_modal").modal('show');
 });
 
 
 const items = document.querySelectorAll(".accordion button");

 function toggleAccordion() {
   const itemToggle = this.getAttribute('aria-expanded');
   for (i = 0; i < items.length; i++) {
     items[i].setAttribute('aria-expanded', 'false');
   }
   if (itemToggle == 'false') {
     this.setAttribute('aria-expanded', 'true');
   }
 }
 items.forEach(item => item.addEventListener('click', toggleAccordion));
 ! function(f, b, e, v, n, t, s) {
   if (f.fbq) return;
   n = f.fbq = function() {
     n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
   };
   if (!f._fbq) f._fbq = n;
   n.push = n;
   n.loaded = !0;
   n.version = '2.0';
   n.queue = [];
   t = b.createElement(e);
   t.async = !0;
   t.src = v;
   s = b.getElementsByTagName(e)[0];
   s.parentNode.insertBefore(t, s)
 }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
 fbq('init', '108082621191571'); // pixel ID
 $("#chk_basic").change(function() {
   if (this.checked) {
     $("#basic_amount").text("6000");
     $("#tenure").text("/Year");
     
     $("#lbl_basic").text("Annually");
     $("#ahref_basic").attr("href", "https://pages.razorpay.com/sellerbasicyr");
     $("#billed_anual_basic").css("display", "block");
   } else {
     $("#basic_amount").text("800");
     $("#tenure").text("/Month");
     $("#lbl_basic").text("Monthly");
     $("#ahref_basic").attr("href", "https://pages.razorpay.com/listingbasicmon");
     $("#billed_anual_basic").css("display", "block");
   }
 });
 $("#chk_list_basic").change(function() {
   if (this.checked) {
     $("#list_basic_amount").text("500");
     $("#lbl_list_basic").text("Annually");
     $("#list_ahref_basic").attr("href", "https://pages.razorpay.com/sellerbasicyr");
     $("#list_billed_anual_basic").css("display", "block");
   } else {
     $("#list_basic_amount").text("800");
     $("#lbl_list_basic").text("Monthly");
     $("#list_ahref_basic").attr("href", "https://pages.razorpay.com/listingbasicmon");
     $("#list_billed_anual_basic").css("display", "none");
   }
 });
 $("#chk_list_standard").change(function() {
   if (this.checked) {
     $("#list_standard_amount").text("1350");
     $("#lbl_list_standard").text("Annually");
     $("#list_ahref_standard").attr("href", "https://pages.razorpay.com/listingstanplan");
     $("#list_billed_anual_standard").css("display", "block");
   } else {
     $("#list_standard_amount").text("1600");
     $("#lbl_list_standard").text("Monthly");
     $("#list_ahref_standard").attr("href", "https://pages.razorpay.com/listingstanmon");
     $("#list_billed_anual_standard").css("display", "none");
   }
 });
 $("#chk_list_premium").change(function() {
   if (this.checked) {
     $("#list_premium_amount").text("2050");
     $("#list_lbl_premium").text("Annually");
     $("#list_ahref_premium").attr("href", "https://pages.razorpay.com/listingpremplan");
     $("#list_billed_anual_premium").css("display", "block");
   } else {
     $("#list_premium_amount").text("2450");
     $("#list_lbl_premium").text("Monthly");
     $("#list_ahref_premium").attr("href", "https://pages.razorpay.com/listingpremmon");
     $("#list_billed_anual_premium").css("display", "none");
   }
 });
 

 $(".btn_2days").click(function() {
     
     
    
   var affiliate_id = $("#affiliate_id").val();

   var package = "Free Trial";
   var validity = "2";
   var payment_method = "-";
    
   $.ajax({
     url: '/digitalclass/business-listing/premuim',
     type: 'post',
     dataType: 'json',
     data: {
       affiliate_id: affiliate_id,
       package: package,
       validity: validity,
       payment_method: payment_method
     },
     success: function(data) {
                   swal({ title: "Welcome to Dashboard!",
text: "Successfully subscribed for free trial",
type: "success"}).then(okay => {
  if (okay) {
   window.location.href = "/admin";
 }
});
    
     },
     error: function(XMLHttpRequest, textStatus, errorThrown) {}
   });
 });
 

 // New
 // AJAX
//   $(".btn_free").click(function() {

//     $.ajaxSetup({
//       headers: {
//         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//       }
//     });
//     var tran_amount = $("#basic_amount").text();
//     var package = "Professional";
//       var validity = "365";
//     var affiliate_id = $("#affiliate_id").val();
//     var _token = "";
//       var payment_method = "Razorpay";
//     var options = {
//       "key": "rzp_live_24mVv8Mabsi3xt",
//       "amount": (tran_amount * 100), // 2000 paise = INR 20
//       "name": "Digital Class",
//       "description": "Payment",
//       "image": "/public/assets/admin/images/razorlogo.png",
//       "handler": function(response) {
//         $.ajax({
//           url: 'digitalclass/business-listing/premuim',
//           type: 'post',
//           dataType: 'json',
//           data: {
//             razorpay_payment_id: response.razorpay_payment_id,
//             tran_amount: tran_amount,
//             affiliate_id: affiliate_id,
//             package: package,
//             validity: validity,
//             payment_method: payment_method,
//             _token: _token
//           },
//           success: function(msg) {
// swal("Good job!", " Successfully subscribed for 365 days", "success");
//         window.location.href = "/admin";          },
//           error: function(XMLHttpRequest, textStatus, errorThrown) {
//             //success coming here
//           }
//         });
//       },
//       "prefill": {
//         "contact": '',
//         "email": '',
//       },
//       "theme": {
//         "color": "#ff6620"
//       }
//     };
//     var rzp1 = new Razorpay(options);
//     rzp1.open();
//     e.preventDefault();
//   });
 
  
 // New 399 Plan
 // AJAX
 $(".btn_free_three").click(function() {

   $.ajaxSetup({
     headers: {
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
     }
   });
   var tran_amount = "12999";
   var package = "Premium";
     var validity = "365";
   var affiliate_id = $("#affiliate_id").val();
   var _token = "";
     var payment_method = "Razorpay";
   var options = {
     "key": "rzp_live_24mVv8Mabsi3xt",
     "amount": (tran_amount * 100), // 2000 paise = INR 20
     "name": "Digital Class",
     "description": "Payment",
     "image": "/public/razorpaylogo2.png",
     "handler": function(response) {
       $.ajax({
         url: '/digitalclass/business-listing/premuim',
         type: 'post',
         dataType: 'json',
         data: {
           razorpay_payment_id: response.razorpay_payment_id,
           tran_amount: tran_amount,
           affiliate_id: affiliate_id,
           package: package,
           validity: validity,
           payment_method: payment_method,
           _token: _token
         },
         success: function(msg) {
             
             swal({ title: "Successfully subscribed Premium Plan",
text: "",
type: "success"}).then(okay => {
  if (okay) {
   window.location.href = "/admin";
 }
});
             
        },
       
       
       
       
         error: function(XMLHttpRequest, textStatus, errorThrown) {
           //success coming here
         }
       });
     },
     "prefill": {
       "contact": '',
       "email": '',
     },
     "theme": {
       "color": "#ff6620"
     }
   };
   var rzp1 = new Razorpay(options);
   rzp1.open();
   e.preventDefault();
 });
 
 $(".btn_start_up").click(function() {

   $.ajaxSetup({
     headers: {
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
     }
   });
   var tran_amount = "1299";
   var package = "Start-Up Plan";
     var validity = "365";
   var affiliate_id = $("#affiliate_id").val();
   var _token = "";
     var payment_method = "Razorpay";
   var options = {
     "key": "rzp_live_24mVv8Mabsi3xt",
     "amount": (tran_amount * 100), // 2000 paise = INR 20
     "name": "Digital Class",
     "description": "Payment",
     "image": "/public/razorpaylogo2.png",
     "handler": function(response) {
       $.ajax({
         url: '/digitalclass/business-listing/premuim',
         type: 'post',
         dataType: 'json',
         data: {
           razorpay_payment_id: response.razorpay_payment_id,
           tran_amount: tran_amount,
           affiliate_id: affiliate_id,
           package: package,
           validity: validity,
           payment_method: payment_method,
           _token: _token
         },
         success: function(msg) {
             
             swal({ title: "Start-Up Plan Activated",
text: "",
type: "success"}).then(okay => {
  if (okay) {
   window.location.href = "/admin";
 }
});
             
        },
       
       
       
       
         error: function(XMLHttpRequest, textStatus, errorThrown) {
           //success coming here
         }
       });
     },
     "prefill": {
       "contact": '',
       "email": '',
     },
     "theme": {
       "color": "#ff6620"
     }
   };
   var rzp1 = new Razorpay(options);
   rzp1.open();
   e.preventDefault();
 });
 // Sell Course Plan
 $(".btn_sell_course_plan").click(function() {

   $.ajaxSetup({
     headers: {
       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
     }
   });
   var tran_amount = "1499";
   var package = "Sell Course Plan";
     var validity = "365";
   var affiliate_id = $("#affiliate_id").val();
   var _token = "";
     var payment_method = "Razorpay";
   var options = {
     "key": "rzp_live_24mVv8Mabsi3xt",
     "amount": (tran_amount * 100), // 2000 paise = INR 20
     "name": "Digital Class",
     "description": "Payment",
     "image": "/public/razorpaylogo2.png",
     "handler": function(response) {
       $.ajax({
         url: '/digitalclass/business-listing/premuim',
         type: 'post',
         dataType: 'json',
         data: {
           razorpay_payment_id: response.razorpay_payment_id,
           tran_amount: tran_amount,
           affiliate_id: affiliate_id,
           package: package,
           validity: validity,
           payment_method: payment_method,
           _token: _token
         },
         success: function(msg) {
             
             swal({ title: "Sell Courses  Plan Activated",
text: "",
type: "success"}).then(okay => {
  if (okay) {
   window.location.href = "/admin";
 }
});
             
        },
       
       
       
       
         error: function(XMLHttpRequest, textStatus, errorThrown) {
           //success coming here
         }
       });
     },
     "prefill": {
       "contact": '',
       "email": '',
     },
     "theme": {
       "color": "#ff6620"
     }
   };
   var rzp1 = new Razorpay(options);
   rzp1.open();
   e.preventDefault();
 });
</script>
<script>
        window.onload = function funLoad() { 
           $(".rtl").css("visibility","visible");

        } 

        $( ".color_changer" ).click(function() {
        var color = $(this).attr("data-info");


                 var formdata = new FormData();
                 
                 formdata.append('affiliate_id', $("#affiliate_id").val());
                 formdata.append('color', $("color").color = $(this).attr("data-info"));
                 

           
        $.ajax({
        type: "POST",
        url: "{{url('digitalclass/colorchange')}}",
        data:formdata,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode  : true,
        success: function(data)
        {

        swal("Awesome!", "Theme Changed Successfully", "success");





        },error: function(errResponse) {
        swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");


        }
        });

        });


       
 $(".Closepremuim").click(function() {
         $("#exampleModalToggle").modal('hide');
         
        
  });
  
  
 $(".close_benefit").click(function() {
         $("#benefitmodal").modal('hide');
         
        
  });
 $(".close").click(function() {
         $("#thememodal").modal('hide');
         
        
  });
  
 $(".quick_links").click(function() {
         $("#quicklinks").modal('show');
         
        
  });
 $(".quick_links_startup").click(function() {
         $("#quicklinksstartup").modal('show');
         
        
  });

     </script>
<script>
     
   
$( document ).ready(function() {
 
$('#color-picker').spectrum({
  type: "component"
});
$('#color-picker2').spectrum({
  type: "component"
  
});
 
});
      $(".float").click(function() {
$("#thememodal").modal('show');
   });
   
   $('#color_settings').submit(function(e){

$("#site_btn").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

   $.ajax({
        type: "POST",
        url: "{{url('digitalclass/colorchange')}}",
        data:formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        encode  : true,
        success: function(data)
        {
            $("#thememodal").modal('hide');
swal("Awesome! Theme Changed Successfully", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});


$("#site_btn").prop('disabled', false);


        },error: function(errResponse) {
        swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");


        }
        });


});
    $('.close_full_modal_buttonn').on('click', function(e) {
$('#all_plan_modal').modal('hide');



});     
     </script>
     
     <script>
         $(document).ready(function() {

      $('#myTable').DataTable({
    dom: 'Bfrtip',
    order: [[0, 'desc']], // Sort the first column (sequence numbers) in descending order
    columns: [
        null, // Leave the first column as is (sequence numbers)
        null, // Leave the second column as is (name)
        null, // Leave the third column as is
        null, // Leave the fourth column as is
        null, // Leave the fifth column as is
        null, // Leave the sixth column as is
        null, // Leave the seventh column as is
        null, // Leave the eighth column as is
        null, // Leave the ninth column as is
        null  // Leave the tenth column as is
    ],
    buttons: [
        {
            extend: 'copyHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/office/25/copy.png" alt="copy"/>',
            titleAttr: 'Copy'
        },
        {
            extend: 'excelHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/color/25/export-excel.png" alt="ms-excel"/>',
            titleAttr: 'Excel'
        },
        {
            extend: 'csvHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/color/25/export-csv.png" alt="export-csv"/>',
            titleAttr: 'CSV'
        },
        {
            extend: 'pdfHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/color/25/export-pdf.png" alt="export-csv"/>',
            titleAttr: 'PDF'
        },
    ]
});


      $('#myTable2').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            {
                extend:    'copyHtml5',
                text:     '<img width="25" height="25" src="https://img.icons8.com/office/25/copy.png" alt="copy"/>',
                titleAttr: 'Copy'
            },
            {
                extend:    'excelHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-excel.png" alt="ms-excel"/>',
                titleAttr: 'Excel'
            },
            {
                extend:    'csvHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-csv.png" alt="export-csv"/>',
                titleAttr: 'CSV'
            },
            {
                extend:    'pdfHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-pdf.png" alt="export-csv"/>',
                titleAttr: 'PDF'
            },
         
        ]
    } );
        
      $('#myTable3').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            {
                extend:    'copyHtml5',
                text:     '<img width="25" height="25" src="https://img.icons8.com/office/25/copy.png" alt="copy"/>',
                titleAttr: 'Copy'
            },
            {
                extend:    'excelHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-excel.png" alt="ms-excel"/>',
                titleAttr: 'Excel'
            },
            {
                extend:    'csvHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-csv.png" alt="export-csv"/>',
                titleAttr: 'CSV'
            },
            {
                extend:    'pdfHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-pdf.png" alt="export-csv"/>',
                titleAttr: 'PDF'
            },
         
        ]
    } );
         });
 // Enquiry End


     </script>
     
     <script>
        // console.clear();

let width = window.innerWidth;
let height = window.innerHeight;
const body = document.body;

const elButton = document.querySelector(".treat-button");
const elWrapper = document.querySelector(".treat-wrapper");

function getRandomArbitrary(min, max) {
  return Math.random() * (max - min) + min;
}

function getRandomInt(min, max) {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}

const treatmojis = ["🍬", "🍫", "🍭", "🍡", "🍩", "🍪", "🍒"];
const treats = [];
const radius = 15;

const Cd = 0.47; // Dimensionless
const rho = 1.22; // kg / m^3
const A = Math.PI * radius * radius / 10000; // m^2
const ag = 9.81; // m / s^2
const frameRate = 1 / 60;

function createTreat() /* create a treat */ {
  const vx = getRandomArbitrary(-10, 10); // x velocity
  const vy = getRandomArbitrary(-10, 1);  // y velocity
  
  const el = document.createElement("div");
  el.className = "treat";

  const inner = document.createElement("span");
  inner.className = "inner";
  inner.innerText = treatmojis[getRandomInt(0, treatmojis.length - 1)];
  el.appendChild(inner);
  
  elWrapper.appendChild(el);

  const rect = el.getBoundingClientRect();

  const lifetime = getRandomArbitrary(2000, 3000);

  el.style.setProperty("--lifetime", lifetime);

  const treat = {
    el,
    absolutePosition: { x: rect.left, y: rect.top },
    position: { x: rect.left, y: rect.top },
    velocity: { x: vx, y: vy },
    mass: 0.1, //kg
    radius: el.offsetWidth, // 1px = 1cm
    restitution: -.7,
    
    lifetime,
    direction: vx > 0 ? 1 : -1,

    animating: true,

    remove() {
      this.animating = false;
      this.el.parentNode.removeChild(this.el);
    },

    animate() {
      const treat = this;
      let Fx =
        -0.5 *
        Cd *
        A *
        rho *
        treat.velocity.x *
        treat.velocity.x *
        treat.velocity.x /
        Math.abs(treat.velocity.x);
      let Fy =
        -0.5 *
        Cd *
        A *
        rho *
        treat.velocity.y *
        treat.velocity.y *
        treat.velocity.y /
        Math.abs(treat.velocity.y);

      Fx = isNaN(Fx) ? 0 : Fx;
      Fy = isNaN(Fy) ? 0 : Fy;

      // Calculate acceleration ( F = ma )
      var ax = Fx / treat.mass;
      var ay = ag + Fy / treat.mass;
      // Integrate to get velocity
      treat.velocity.x += ax * frameRate;
      treat.velocity.y += ay * frameRate;

      // Integrate to get position
      treat.position.x += treat.velocity.x * frameRate * 100;
      treat.position.y += treat.velocity.y * frameRate * 100;
      
      treat.checkBounds();
      treat.update();
    },
    
    checkBounds() {

      if (treat.position.y > height - treat.radius) {
        treat.velocity.y *= treat.restitution;
        treat.position.y = height - treat.radius;
      }
      if (treat.position.x > width - treat.radius) {
        treat.velocity.x *= treat.restitution;
        treat.position.x = width - treat.radius;
        treat.direction = -1;
      }
      if (treat.position.x < treat.radius) {
        treat.velocity.x *= treat.restitution;
        treat.position.x = treat.radius;
        treat.direction = 1;
      }

    },

    update() {
      const relX = this.position.x - this.absolutePosition.x;
      const relY = this.position.y - this.absolutePosition.y;

      this.el.style.setProperty("--x", relX);
      this.el.style.setProperty("--y", relY);
      this.el.style.setProperty("--direction", this.direction);
    }
  };

  setTimeout(() => {
    treat.remove();
  }, lifetime);

  return treat;
}


function animationLoop() {
  var i = treats.length;
  while (i--) {
    treats[i].animate();

    if (!treats[i].animating) {
      treats.splice(i, 1);
    }
  }

  requestAnimationFrame(animationLoop);
}

animationLoop();

function addTreats() {
  //cancelAnimationFrame(frame);
  if (treats.length > 40) {
    return;
  }
  for (let i = 0; i < 10; i++) {
    treats.push(createTreat());
  }
}

elButton.addEventListener("click", addTreats);
// elButton.click();

window.addEventListener("resize", () => {
  width = window.innerWidth;
  height = window.innerHeight;
});


      </script>
</body>

</html>

@else
<script>window.location = "{{ url('admin/login')}}";</script>    
@endif