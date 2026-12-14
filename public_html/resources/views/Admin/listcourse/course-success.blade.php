@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php 
$category = DB::table('dc_elearn_categories')
                ->where('status', '=', 'active')
                ->orderBy('name', 'asc')
                ->get();
                

    $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
         
@endphp

<!--<link href="https://partner.digitalclassworld.com/public/assets/css/utility.scss"   />-->
   <style>
   td{
      white-space: pre !important;
   }
 @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
.tabs_button{
    border:unset;
    color:white !important;
    background: #2986cc !important;
}

#pills-tab{
    gap:10px;
}
.nav-pills .nav-link.active, .nav-pills .show>.nav-link {
    color: white !important;
    background: blue !important;
}
       body{
    font-size:11px !important;
}
.tabs_button{
padding: 0.30rem 0.55rem;
font-size:11px !important;
}
  tbody{
    color:#000 !important;
}
  form{
    color:#000 !important;
}

.fill-success{
    
    fill: #0cbc87 !important;
}
.fill-white{
  fill: #ffffff !important;  
}

.fill-warning {
    fill: #f7c32e !important;
}
.fill-blue {
    fill: #1d3b53 !important;
}
.fill-info {
    fill: #17a2b8 !important;
}
.fill-orange {
    fill: #fd7e14 !important;
}
.fill-body {
    fill: #ffffff !important;
}
.fill-purple {
    fill: #6f42c1 !important;
}
.fill-danger {
    fill: #d6293e !important;
}
.btn-primary-soft {
    color: #066ac9;
    background-color: rgba(6, 106, 201, 0.1);
}
   </style>
  <!-- Begin Page Content -->
  <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;font-weight: 300;color: #000000;">{{$formattedDateTime}} </h2>

                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Place this tag where you want the button to render. -->
      
           <!-- Style Switcher -->
          <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
              <i class='bx bx-sm'></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                  <span class="align-middle"><i class='bx bx-sun me-2'></i>Light</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                  <span class="align-middle"><i class="bx bx-moon me-2"></i>Dark</span>
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                  <span class="align-middle"><i class="bx bx-desktop me-2"></i>System</span>
                </a>
              </li>
            </ul>
          </li>
       
              @if(!empty($plan))
                 <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
          </li>
              @else
                   <li>
                         <a href="javascript:void(0);" style="background-color: #696cff;
    color: #fff;font-size:16px;" class="btn  common_modal_btn">Upgrade Plan 🚀</a>
          </li>
          @endif
          <!-- / Style Switcher-->
          
          <li>&emsp;</li>
          <li>&emsp;</li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow"  style="color: #ffffff;
    border-radius: 50%;
    background: #696cff;padding:3px;" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar ">
                        
                      <span style="font-size:25px;display: block;text-align:center;">{{$firstLetter ?? 'A'}}</span>
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                  
                    
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/manage/profile">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/sitesettings">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="https://partner.digitalclassworld.com/digitalclass/purchase">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                          <span class="flex-grow-1 align-middle">Billing</span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item btn_logout" href="javascript:void(0);" >
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Log Out</span>
                      </a>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
<body>

<section class="overflow-hidden pt-0 pt-sm-5">

    <div class="row">
      <div class="col-md-8 text-center mx-auto">
        <!-- SVG decoration START -->
        <figure class="ms-n4">
          <svg width="334.7px" height="224px">
            <path class="fill-info" d="M314.2,176.9c-2.8-1.4-3.2-2.3-2.6-5.4c1.2-5.8-0.5-11.6-4.7-15.4c0,2.2,0.3,4.2,0,6.2 c-0.8,5.8-4.7,10.2-10.2,11.6c-5.4,1.3-11-0.8-14.1-5.4c-3.5-5.1-3.1-11.5,1.2-17.1c1.6-2.2,3.6-4,6-5.2c2-1,1.1-1.4,0-2.1 c-7.9-4.8-16.4-7.1-25.6-6.7c-2.6,0.1-4.2-1.1-4.3-3.2c-0.1-2.1,1.5-3.4,4.1-3.5c14-0.5,26.3,3.9,36.7,13.3c1.2,1.1,2.6,1.9,4.1,2.6 c10.3,4.5,15.9,15.7,13.4,26.6c-0.3,1.3-0.9,2.3-1.6,3.3C315.7,176.5,315,176.7,314.2,176.9z"></path>
            <path class="fill-body" d="M300.6,155.1c0.5,2.2,0.6,4.1,0.2,5.9c-0.8,4-4.6,6.3-8.4,5.3c-3.8-1.1-5.8-5.2-4.3-8.9c1-2.7,2.8-4.8,5.3-6.3 c2.9-1.7,4.7-1.2,6.2,1.8C300.1,153.6,300.5,154.5,300.6,155.1z"></path>
            <path class="fill-blue" d="M113.1,48.4c-3.7,0-6.8-3.1-6.7-6.8c0.1-3.7,3.2-6.7,6.9-6.6c3.6,0.1,6.6,3.1,6.6,6.7 C119.9,45.4,116.9,48.4,113.1,48.4z"></path>
            <path class="fill-info opacity-6" d="M201.2,24.2c-3.7,0-6.8-3.1-6.7-6.8c0.1-3.7,3.2-6.7,6.9-6.6c3.6,0.1,6.6,3.1,6.6,6.7 C208,21.2,204.9,24.2,201.2,24.2z"></path>
            <path class="fill-warning" d="M88.6,106.9c-3-1.9-5.7-3.4-8.2-5.2c-1.3-0.9-2.3-0.8-3.6-0.2c-2.8,1.3-5.6,2.4-8.8,3.8 c0.8-3.1,1.4-5.9,2.2-8.6c0.5-1.8,0.4-3.2-1-4.7c-2-2.1-3.6-4.5-5.3-6.8c2.7-0.2,5.7-0.5,8.8-0.6c1.5,0,2.4-0.5,3.1-1.8 c1.5-2.7,3.1-5.3,4.9-8.3c1.3,3.1,2.5,5.9,3.5,8.6c0.6,1.6,1.4,2.4,3.2,2.7c2.9,0.5,5.8,1.3,8.6,1.9c-2.3,2.1-4.4,4.3-6.8,6.2 c-1.4,1.1-1.6,2.3-1.4,3.9C88.1,100.6,88.3,103.5,88.6,106.9z"></path>
            <path class="fill-primary" d="M98.2,173.6c3.4,0,5,1.1,5,3.3c0,2.2-1.7,3.4-5,3.4c-0.8,0-1.6,0-2.3-0.2c-1.8-0.4-2.7-1.6-2.7-3.4 c0-1.7,1.3-3,3.1-3.1C96.9,173.6,97.5,173.6,98.2,173.6z"></path>
            <path class="fill-primary" d="M103.2,168.5c0-0.6,0-1.2,0-1.8c0.1-1.9,1.4-3.2,3.2-3.3c1.7-0.1,3.2,1.3,3.4,3.1c0.1,1.1,0.1,2.2,0,3.3 c-0.1,2.2-1.5,3.6-3.4,3.6c-1.9,0-3.2-1.5-3.3-3.6C103.2,169.5,103.2,169,103.2,168.5C103.2,168.5,103.2,168.5,103.2,168.5z"></path>
            <path class="fill-primary" d="M103.2,185.2c0-0.6,0-1.2,0-1.8c0.1-1.9,1.3-3.1,3.1-3.2c1.8-0.1,3.3,1.1,3.5,2.9c0.1,1.2,0.1,2.5,0,3.7 c-0.1,2-1.6,3.3-3.4,3.3c-1.9,0-3.1-1.3-3.2-3.4C103.2,186.3,103.2,185.8,103.2,185.2C103.2,185.2,103.2,185.2,103.2,185.2z"></path>
            <path class="fill-primary" d="M114.9,173.6c0.7,0,1.3-0.1,2,0c1.7,0.2,2.9,1.4,3,3c0.1,1.8-0.8,3-2.5,3.4c-1.5,0.4-3.1,0.3-4.7,0 c-1.8-0.3-2.9-1.8-2.7-3.5c0.1-1.7,1.4-2.9,3.2-3C113.7,173.6,114.3,173.6,114.9,173.6C114.9,173.6,114.9,173.6,114.9,173.6z"></path>
            <path class="fill-success" d="M62.5,127c7.5,7.4,13.4,16,19.3,24.6c0.8,1.2,1.5,2.5,0.7,4c-0.6,1.2-1.6,1.9-3,1.9c-1.7,0-2.7-1.2-3.5-2.5 c-3.3-4.6-6.4-9.2-9.8-13.7c-3.2-4.2-6.6-8.1-10.7-11.3c-2.7-3-6-5.3-9.2-7.6c-6.7-4.7-13.9-8.4-21.5-11.2c-2.1-0.8-3.1-2.6-2.4-4.4 c0.6-1.8,2.6-2.6,4.7-1.8c13,4.7,24.6,11.9,34.6,21.4C62,126.6,62.3,126.8,62.5,127z"></path>
            <path class="fill-orange" d="M278.5,48.1c0.5,1.1,1.3,1.5,2.5,1.6c2.5,0.3,5.1,0.7,7.6,1.1c1.8,0.3,2.2,1.5,0.9,2.8 c-1.9,1.9-3.9,3.8-5.8,5.7c-0.6,0.6-0.9,1.1-0.7,2c0.5,2.4,0.9,4.9,1.3,7.4c0.1,0.9,0.5,1.9-0.5,2.5c-0.9,0.6-1.7,0-2.4-0.4 c-2-1-4-2-6-3.2c-1.2-0.7-2.2-0.9-3.3-0.1c-0.4-0.9-0.1-1.8,0.1-2.7c0.3-1.4,0.1-2.5-1.1-3.6c-1.7-1.4-3.1-3.2-4.8-4.6 c-0.8-0.7-1.3-1.5-1-2.6c0.3-1,1.2-1.2,2.1-1.4c2.2-0.4,4.3-0.7,6.5-0.9c1.6-0.2,2.7-0.8,3.3-2.3C277.3,49.1,277.5,48.1,278.5,48.1z "></path>
            <path class="fill-orange" d="M278.5,48.1c-0.6,0.4-0.8,1.1-1,1.7c-0.5,1.9-1.9,2.5-3.7,2.7c-2.2,0.2-4.3,0.6-6.5,0.9c-0.7,0.1-1.5,0.2-1.7,1 c-0.2,0.9,0.2,1.6,0.8,2.2c2,1.5,3.6,3.5,5.4,5.2c0.7,0.7,1.1,1.3,0.8,2.4c-0.4,1.1-0.4,2.4-0.6,3.6c-2.2,1.2-4.5,2.4-6.7,3.6 c-0.6,0.3-1.3,0.4-1.9,0c-0.6-0.4-0.7-1.1-0.6-1.8c0.5-2.6,0.9-5.1,1.4-7.7c0.2-1.1,0-1.9-0.9-2.7c-1.9-1.7-3.6-3.5-5.4-5.2 c-0.5-0.5-1.1-1.1-0.8-2c0.3-0.9,1.1-1.1,1.8-1.2c2.4-0.4,4.7-0.8,7.1-1c1.4-0.1,2.2-0.6,2.8-1.9c1-2.3,2.1-4.4,3.2-6.6 c0.3-0.6,0.7-1.3,1.5-1.3c1,0,1.4,0.6,1.7,1.3C276.3,43.5,277.7,45.7,278.5,48.1z"></path>
            <path class="fill-danger" d="M142.4,214.7c-3.7,0-6.8-3.1-6.7-6.8c0.1-3.7,3.2-6.7,6.9-6.6c3.6,0.1,6.6,3.1,6.6,6.7 C149.1,211.8,146.1,214.8,142.4,214.7z"></path>
            <path class="fill-purple" d="M255,194.9c-3.7,0-6.8-3.1-6.7-6.8c0.1-3.7,3.2-6.7,6.9-6.6c3.6,0.1,6.6,3.1,6.6,6.7 C261.8,192,258.8,195,255,194.9z"></path>
            <circle class="fill-success" cx="175.3" cy="116.6" r="69.5"></circle>
            <path class="fill-white" d="M145.1,107.5c0.4,0.3,0.7,0.6,1,0.9c5.4,5.3,10.7,10.6,16,15.9c0.9,0.9,1.3,0.9,2.2,0 c13.3-13.4,26.7-26.7,40-40.1c1-1,1.5-0.9,2.4,0c3.4,3.5,6.9,6.9,10.4,10.2c0.7,0.7,0.7,1.1,0,1.8c-17.7,17.6-35.3,35.3-53,53 c-0.7,0.7-1,0.7-1.8,0c-9.6-9.6-19.2-19.1-28.8-28.6c-0.7-0.7-0.9-1.1-0.1-1.9c3.6-3.5,7.2-7,10.8-10.5 C144.5,108,144.8,107.8,145.1,107.5z"></path>
          </svg>
        </figure>
        <!-- SVG decoration END -->
        <!-- Title -->
        <h3 style="color:#24292d;font-size: calc(1.3125rem + 0.75vw);font-weight: 700;
    line-height: 1.25;">Your course has been submitted successfully.</h3>
        <!-- Subtitle -->
        <p style="    font-size: 14px;">We will review your course shortly. it takes upto 48 hrs, You will be informed by email that your course has been live. Also, make sure your Payment and Tax information is correct and valid. </p>
        <a href="https://partner.digitalclassworld.com/cosurse-listing/home" class="btn btn-primary-soft mb-5">Back to Homepage</a>
      </div>
    </div>
 
</section>



</body>
 </div>
            <!-- / Content -->

            

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
@endsection
@endforeach
@else
<script>window.location = "{{ url('admin/login')}}";</script>    
@endif