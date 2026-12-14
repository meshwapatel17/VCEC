@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$courses = DB::table('app_program_affliliate_course_listing')->where('affiliate_id',$adminlogin->id)->get();
$url_slug=$adminlogin->url_slug;
$course_count=count($courses); $enquiries = DB::table('app_program_enquiries')->where('affiliate_id',$adminlogin->id)->get();
$sitesetting= DB::table('app_program_affiliate_account')->where('url_slug',$url_slug)->first();
$enquiry_count=count($enquiries);
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();
$plan1 = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->get();
$visitor = DB::table('affiliate_visitors')->where('affiliate_id',$adminlogin->id)->get();
$total_visitors= count($visitor);
$trial_plan=DB::table('app_program_trails')->where('affiliate_id',$adminlogin->id)->first();
$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
$ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
$firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
$present_student =DB::table('app_program_present_student')->where('affiliate_id',$adminlogin->id)->where('attendance_value','=','Present')->whereDate('attendance_date',$currentDateTime)->count();
$absent_student =DB::table('app_program_present_student')->where('affiliate_id',$adminlogin->id)->where('attendance_value','=','Absent')->whereDate('attendance_date',$currentDateTime)->count();
$late_student =DB::table('app_program_present_student')->where('affiliate_id',$adminlogin->id)->where('attendance_value','=','Late')->whereDate('attendance_date',$currentDateTime)->count();
$halfday_student =DB::table('app_program_present_student')->where('affiliate_id',$adminlogin->id)->where('attendance_value','=','Half Day')->whereDate('attendance_date',$currentDateTime)->count();
$total_fee =0;
$fee_due =0;
$total_sbmited_fee =0;
$total_admission = DB::table('app_program_enquiries')
->where('is_admission', '=', '1')
->where('upgrade_status', '=', '0')
->where('status', '=', 'DONE')
->where('delete_status', '=', '0')
->where('affiliate_id', $adminlogin->id)
->get();
$submitted_fee_details = DB::table('app_program_affiliate_fee')
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
->where('app_program_affiliate_fee.affiliate_id', $adminlogin->id)
->where('app_program_enquiries.status','=','DONE')
->where('app_program_enquiries.delete_status', '=', '0')
->where('app_program_enquiries.upgrade_status', '=', '0')
->get();
foreach($submitted_fee_details as $data){
$total_sbmited_fee += is_numeric($data->submited_fee) ? $data->submited_fee : 0;
}
$admission_count = count($total_admission);   
foreach ($total_admission as $fee_details) {
// Ensure the value is numeric
$total_fee += is_numeric($fee_details->total_fee) ? $fee_details->total_fee : 0;
}
$fee_due = $total_fee - $total_sbmited_fee;
@endphp 
<style>
   @media only screen and (max-width: 600px) {
   .main_heading{
   display:none;
   }
   }
   @media only screen and (max-width: 600px) {
   .main_headingmob{
   display:block;
   }
   }
   @media only screen and (min-width: 1100px) {
   .main_headingmob{
   display:none;
   }
   }
   @media only screen and (max-width: 600px) {
   #free_div{
   padding:15px;
   } 
   #fill_md_2{
   padding:15px;
   }
   .desktop_plan_show{
   display:none;
   }
   }
   @media only screen and (min-width: 768px) {
   .mobile_plan_show{
   display:none; 
   }
   #web_manage_row_mob{
   display:none; 
   }
   #whatsapp_mobile{
   display:none;
   }
   .about_info{
   display:flex;
   gap:15px;
   }
   .logo_android_mob{
   display:none;
   }
   #explore_market_image{
   height:50px;
   width:50px;
   }
   }
   @media only screen and (max-width: 768px) {
   #whatsapp_desktop{
   display:none;
   }
   #web_manage_row_desk{
   display:none; 
   }
   }
   .ribbon {
   position: absolute;
   right: -5px;
   top: -5px;
   z-index: 1;
   overflow: hidden;
   width: 93px;
   height: 93px;
   text-align: right;
   }
   .ribbon span {
   font-size: 9px;
   color: #fff;
   text-transform: uppercase;
   text-align: center;
   font-weight: bold;
   line-height: 32px;
   transform: rotate(45deg);
   width: 125px;
   display: block;
   background: #79a70a;
   background: linear-gradient(#9bc90d 0%, #79a70a 100%);
   box-shadow: 0 3px 10px -5px rgba(0, 0, 0, 1);
   position: absolute;
   top: 17px; // change this, if no border
   right: -29px; // change this, if no border
   }
   .ribbon span::before {
   content: '';
   position: absolute; 
   left: 0px; top: 100%;
   z-index: -1;
   border-left: 3px solid #79A70A;
   border-right: 3px solid transparent;
   border-bottom: 3px solid transparent;
   border-top: 3px solid #79A70A;
   }
   .ribbon span::after {
   content: '';
   position: absolute; 
   right: 0%; top: 100%;
   z-index: -1;
   border-right: 3px solid #79A70A;
   border-left: 3px solid transparent;
   border-bottom: 3px solid transparent;
   border-top: 3px solid #79A70A;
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
   @media (max-width: 1199.98px) {
   .layout-navbar.navbar-detached {
   width:-webkit-fill-available !important; 
   }
   }
   .layout-navbar.navbar-detached{
   margin:auto ; 
   border-radius: .375rem;
   padding: 0 1.5rem;
   }
   .row{
   padding:0px !important;
   }
</style>
<!-- Layout container -->
<div class="layout-page">
   <!-- Navbar -->
   <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
      <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0   d-xl-none ">
         <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
         <i class="bx bx-menu bx-md"></i>
         </a>
      </div>
      <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
         <!-- Search -->
         <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center">
               <h2 class="mt-3 "  style="font-size: 22px;
                  font-weight: 300;
                  color: #000000;">{{$adminlogin->business_name ?? ''}}</h2>
            </div>
         </div>
         <!-- /Search -->
         <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- Notification -->
            <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
               <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                  <span class="position-relative">
                     <i class="bx bx-bell bx-md"></i>
                     <!--<span class="badge rounded-pill bg-danger badge-dot badge-notifications border"></span>-->
                  </span>
               </a>
               <ul class="dropdown-menu dropdown-menu-end p-0">
                  <li class="dropdown-menu-header border-bottom">
                     <div class="dropdown-header d-flex align-items-center py-3">
                        <h6 class="mb-0 me-auto">Notification</h6>
                        <div class="d-flex align-items-center h6 mb-0">
                           <span class="badge bg-label-primary me-2">8 New</span>
                           <a href="javascript:void(0)" class="dropdown-notifications-all p-2" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Mark all as read" data-bs-original-title="Mark all as read"><i class="bx bx-envelope-open text-heading"></i></a>
                        </div>
                     </div>
                  </li>
                  <li class="dropdown-notifications-list scrollable-container ps">
                     <ul class="list-group list-group-flush">
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                           <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                 <div class="avatar">
                                    <img src="../../assets/img/avatars/1.png" alt="" class="rounded-circle">
                                 </div>
                              </div>
                              <div class="flex-grow-1">
                                 <h6 class="small mb-0">Congratulation Lettie 🎉</h6>
                                 <small class="mb-1 d-block text-body">Won the monthly best seller gold badge</small>
                                 <small class="text-muted">1h ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                 <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                                 <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="bx bx-x"></span></a>
                              </div>
                           </div>
                        </li>
                     </ul>
                     <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                        <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                     </div>
                     <div class="ps__rail-y" style="top: 0px; right: 0px;">
                        <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
                     </div>
                  </li>
                  <li class="border-top">
                     <div class="d-grid p-4">
                        <a class="btn btn-primary btn-sm d-flex" href="javascript:void(0);">
                        <small class="align-middle">View all notifications</small>
                        </a>
                     </div>
                  </li>
               </ul>
            </li>
            <!--/ Notification -->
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
                     <a class="dropdown-item " href="{{route('logout')}}" >
                     <i class="bx bx-power-off me-2"></i>
                     <span class="align-middle">Log Out</span>
                     </a>
                  </li>
               </ul>
            </li>
            <!--/ User -->
         </ul>
      </div>
      <!-- Search Small Screens -->
      <div class="navbar-search-wrapper search-input-wrapper d-none">
         <span class="twitter-typeahead" style="position: relative; display: inline-block;">
            <input type="text" class="form-control search-input container-xxl border-0 tt-input" placeholder="Search..." aria-label="Search..." autocomplete="off" spellcheck="false" dir="auto" style="position: relative; vertical-align: top;">
            <pre aria-hidden="true" style="position: absolute; visibility: hidden; white-space: pre; font-family: &quot;Public Sans&quot;, -apple-system, BlinkMacSystemFont, &quot;Segoe UI&quot;, Oxygen, Ubuntu, Cantarell, &quot;Fira Sans&quot;, &quot;Droid Sans&quot;, &quot;Helvetica Neue&quot;, sans-serif; font-size: 15px; font-style: normal; font-variant: normal; font-weight: 400; word-spacing: 0px; letter-spacing: 0px; text-indent: 0px; text-rendering: auto; text-transform: none;"></pre>
            <div class="tt-menu navbar-search-suggestion ps" style="position: absolute; top: 100%; left: 0px; z-index: 100; display: none;">
               <div class="tt-dataset tt-dataset-pages"></div>
               <div class="tt-dataset tt-dataset-files"></div>
               <div class="tt-dataset tt-dataset-members"></div>
               <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                  <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
               </div>
               <div class="ps__rail-y" style="top: 0px; right: 0px;">
                  <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
               </div>
            </div>
         </span>
         <i class="bx bx-x bx-md search-toggler cursor-pointer"></i>
      </div>
   </nav>
   <!-- / Navbar -->
   <!-- Content wrapper -->
   <div class="content-wrapper">
      <!-- Content -->
      <div class="container-xxl flex-grow-1 ">
            
            <img class="mt-1 mb-1" src="https://placehold.co/350x100"   style="height:120px;width: -webkit-fill-available;" />
          
     
       
         <body>
            <input type="hidden"  id="affiliate_id"    value="{{$adminlogin->id}}"/>
            <div class="row " style="margin: 1px;">
           

        

    
    
     <div class="card " style="margin: initial;">
         <p class="mt-2 " style="font-weight: bold;color: black;border-bottom: 1px solid;width: fit-content;margin-bottom: 20px !important;">Statistics</p>
      <div class="row d-flex flex-nowrap">
      <div class="col-3">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Total%20Inquiry.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Inquiry</p>
  </div>
</div>
      <div class="col-3">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Student%20Information.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Student</p>
  </div>
</div>
      <div class="col-3">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Staff%20Management.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Staff</p>
  </div>
</div>
      <div class="col-3">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Total%20Website%20Visitor.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Visitor</p>
  </div>
</div>

 
     
       
      </div>
    </div>
    
         <div class="card mt-2" style="margin: initial;">
         <p class="mt-2 " style="font-weight: bold;color: black;border-bottom: 1px solid;width: fit-content;margin-bottom: 0px !important;">Financial Analysis</p>
      <div class="row d-flex flex-nowrap">
          
      <div class="col-4">
          <a href="https://partner.digitalclassworld.com/collect/fee"> 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 150px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Total%20Fee.png" style="height: 50px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Total fee</p>
  </div>
   </a>
</div>

       <div class="col-4">
           <a href="https://partner.digitalclassworld.com/collect/fee"> 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 150px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Fees%20Collection.png" style="height: 50px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Submitted Fee</p>
  </div>
   </a>
</div>

      <div class="col-4">
          <a href="https://partner.digitalclassworld.com/collect/fee"> 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 150px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Due%20Fees.png" style="height: 50px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Due Fee</p>
  </div>
   </a>
</div>

      
     
       
      </div>
    </div>
    
         <div class="card mt-2" style="margin: initial;">
         <p class="mt-2 " style="font-weight: bold;color: black;border-bottom: 1px solid;width: fit-content;margin-bottom: 35px !important;">Management System</p>
      <div class="row d-flex flex-nowrap mb-2">
      <div class="col-3 mb-1 ">
          <a href="https://partner.digitalclassworld.com/digitalclass/viewenquiry"> 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Total%20Inquiry.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Student<br> Inquiry</p>
  </div>
  </a>
</div>
      <div class="col-3 mb-1">
          <a href="https://partner.digitalclassworld.com/student/admission">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Student%20Information.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Student<br> Info</p>
  </div>
   </a>
</div>
      <div class="col-3 mb-1">
          <a href="https://partner.digitalclassworld.com/collect/fee"> 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Fees%20Collection.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Fee<br> Collection</p>
  </div>
  </a>
</div>
      <div class="col-3 mb-1">
          <a href="https://partner.digitalclassworld.com/online/exam/setup" > 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
     <img src="https://partner.digitalclassworld.com/public/storage/static/Examination.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Exam<br> Manage. </p>
  </div>
  </a>
</div>

 
     
       
      </div>
      <br>
            <div class="row d-flex flex-nowrap mb-2">
      <div class="col-3 mb-1">
          <a href="https://partner.digitalclassworld.com/employee/directory"  >
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Human%20Resource.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">HR<br> Manager</p>
  </div>
   </a>
</div>
      <div class="col-3 mb-1">
          <a href="https://partner.digitalclassworld.com/add-student-certificate"> 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Certificate.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Certifictae <br> Manage.</p>
  </div>
  </a>
</div>
      <div class="col-3 mb-1">
          <a href="https://partner.digitalclassworld.com/student-attendance"  > 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Attendence.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Student<br> Attendance</p>
  </div>
  </a>
</div>
      <div class="col-3 mb-1">
          <a href="https://partner.digitalclassworld.com/digitalclass/visitors">  
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Total%20Website%20Visitor.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Visitor<br> Book</p>
  </div>
  </a>
</div>

 
     
       
      </div>
      <br>
            <div class="row d-flex flex-nowrap">
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/digitalclass/generalcalls"  > 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Communicate.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Calls<br> Manage.</p>
  </div>
  </a>
</div>
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/add-income"> 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Income.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Income<br> Manage.</p>
  </div>
  </a>
</div>
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/add-expense"  >  
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
   <img src="https://partner.digitalclassworld.com/public/storage/static/Expense.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Expense<br> Manage.</p>
  </div>
  </a>
</div>
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/sidebar-menu"   > 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/System%20Setting.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Sidebar<br> Settings</p>
  </div>
  </a>
</div>

 
     
       
      </div>
<br>
    </div>
    
         <div class="card mt-2" style="margin: initial;">
         <p class="mt-2 " style="font-weight: bold;color: black;border-bottom: 1px solid;width: fit-content;margin-bottom: 35px !important;">System</p>
      <div class="row d-flex flex-nowrap">
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/digitalclass/managehome">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Website%20Manage.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Website <br>manage</p>
  </div>
   </a>
</div>
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/teacher/management">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Staff%20Management.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Staff<br> Manage</p>
  </div>
   </a>
</div>
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/meta-management" > 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Meta%20Management.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Meta<br> Manage </p>
  </div>
  </a>
</div>
      <div class="col-3">
          <a href="javascript:void(0);"  > 
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Branch%20Management.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Branch<br> Manage</p>
  </div>
  </a>
</div>

     
       
      </div>
            
            
 <br>

    </div>
    
    
        <div class="card mt-2" style="margin: initial;">
         <p class="mt-2 " style="font-weight: bold;color: black;border-bottom: 1px solid;width: fit-content;margin-bottom: 35px !important;">Meetings</p>
      <div class="row d-flex flex-nowrap">
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/digitalclass/managehome">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Zoom.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Zoom <br>Meeting</p>
  </div>
   </a>
</div>
      <div class="col-3">
          <a href="https://partner.digitalclassworld.com/teacher/management">
  <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 100px;">
    <img src="https://partner.digitalclassworld.com/public/storage/static/Google%20Meet.png" style="height: 35px;border-radius: 30%;" />
    <p class="mt-2 text-center" style="white-space: nowrap;font-size: 14px;font-family: 'Public Sans';color: black;">Google<br> Meeting</p>
  </div>
   </a>
</div>
     
     
       
      </div>
            
            
 <br>

    </div>


            </div>
            <div class="row ">
             
            </div>
            
            <br>
            
            <!--page content-->

            
            
            
            <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
            <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
            <script>
               $(document).ready(function() {
                   
                   $('.float').css('display','none');
                   var affiliate_id = $('#affiliate_id').val();
                    var formData = new FormData();
                     formData.append('affiliate_id', affiliate_id);
                   
                    $.ajax({
                   type: "POST",
                   url: "{{url('income/chart')}}",
                   data: formData,
                   processData: false,
                   contentType: false,
                   dataType: 'json',
                   encode: true,
                   success: function(res) {
                       
               // Income Chart
               
               let income_result = res.income_data;
               
               let months = Object.keys(income_result);
               let values = Object.values(income_result);
               
               // Calculate the sum of the values
               let totalSum = values.reduce((acc, currentValue) => acc + currentValue, 0);
               
               $('#income_total').text("₹" + totalSum);
               
               var incomeOptions = {
                   series: [{
                       name: 'Income',
                       data: values // Use the extracted values
                   }],
                   chart: {
                       height: 350,
                       type: 'bar',
                   },
                   plotOptions: {
                       bar: {
                           borderRadius: 10,
                           dataLabels: {
                               position: 'top', // top, center, bottom
                           },
                       }
                   },
                   dataLabels: {
                       enabled: true,
                       formatter: function (val) {
                           return "₹" + val;
                       },
                       offsetY: -20,
                       style: {
                           fontSize: '12px',
                           colors: ["#304758"]
                       }
                   },
                   xaxis: {
                       categories: months, // Use the extracted month names
                       position: 'bottom', // Move the labels to the bottom
                       axisBorder: {
                           show: true // Show the axis border if desired
                       },
                       axisTicks: {
                           show: true // Show the axis ticks if desired
                       },
                       crosshairs: {
                           fill: {
                               type: 'gradient',
                               gradient: {
                                   colorFrom: '#D8E3F0',
                                   colorTo: '#BED1E6',
                                   stops: [0, 100],
                                   opacityFrom: 0.4,
                                   opacityTo: 0.5,
                               }
                           }
                       },
                       tooltip: {
                           enabled: true,
                       }
                   },
                   yaxis: {
                       axisBorder: {
                           show: false
                       },
                       axisTicks: {
                           show: false,
                       },
                       labels: {
                           show: true,
                           formatter: function (val) {
                               return "₹" + val; // Display currency format
                           }
                       }
                   },
                   title: {
                       text: 'Income by Month Wise',
                       floating: false, // Disable floating to align at the top
                       offsetY: 10, // Position the title at the top with a small margin
                       align: 'center',
                       style: {
                           color: '#444',
                           fontSize: '16px',
                           fontWeight: 'bold'
                       }
                   }
               };
               
               var incomeChart = new ApexCharts(document.querySelector("#income_chart"), incomeOptions);
               incomeChart.render();
               
               
               
               // Expense Chart
               
               let expense_result = res.expense_data;
               
               let expenseMonths = Object.keys(expense_result);
               let expenseValues = Object.values(expense_result);
               
               // Calculate the sum of the values
               let expenseTotalSum = expenseValues.reduce((acc, currentValue) => acc + currentValue, 0);
               
               $('#expense_total').text("₹" + expenseTotalSum);
               
               var expenseOptions = {
                   series: [{
                       name: 'Expense',
                       data: expenseValues // Use the extracted values
                   }],
                   chart: {
                       height: 350,
                       type: 'bar',
                   },
                   colors: ['#FF0000'], // Set the bar color to red
                   plotOptions: {
                       bar: {
                           borderRadius: 10,
                           dataLabels: {
                               position: 'top', // top, center, bottom
                           },
                       }
                   },
                   dataLabels: {
                       enabled: true,
                       formatter: function (val) {
                           return "₹" + val;
                       },
                       offsetY: -20,
                       style: {
                           fontSize: '12px',
                           colors: ["#304758"]
                       }
                   },
                   xaxis: {
                       categories: expenseMonths, // Use the extracted month names
                       position: 'bottom', // Move the labels to the bottom
                       axisBorder: {
                           show: true // Show the axis border if desired
                       },
                       axisTicks: {
                           show: true // Show the axis ticks if desired
                       },
                       crosshairs: {
                           fill: {
                               type: 'gradient',
                               gradient: {
                                   colorFrom: '#D8E3F0',
                                   colorTo: '#BED1E6',
                                   stops: [0, 100],
                                   opacityFrom: 0.4,
                                   opacityTo: 0.5,
                               }
                           }
                       },
                       tooltip: {
                           enabled: true,
                       }
                   },
                   yaxis: {
                       axisBorder: {
                           show: false
                       },
                       axisTicks: {
                           show: false,
                       },
                       labels: {
                           show: false,
                           formatter: function (val) {
                               return "₹" + val; // Remove "%" if not needed
                           }
                       }
                   
                   },
                   title: {
                       text: 'Expense by Month Wise',
                       floating: false, // Disable floating to align at the top
                       offsetY: 10, // Position the title at the top with a small margin
                       align: 'center',
                       style: {
                           color: '#444',
                           fontSize: '16px',
                           fontWeight: 'bold'
                       }
                   }
               };
               
               var expenseChart = new ApexCharts(document.querySelector("#expense_chart"), expenseOptions);
               expenseChart.render();
               
                     
                     // End Expense Charte 
                     
                      // Profit and Loss Chart
               
               let profitLossData = res.profit_loss_data;
               
               let profitMonths = Object.keys(profitLossData);
               let profitValues = Object.values(profitLossData);
               
               // Calculate the sum of the values
               let profitTotalSum = profitValues.reduce((acc, currentValue) => acc + currentValue, 0);
               
               $('#total_profit_loss').text("₹" + profitTotalSum);
               
               var profitLossOptions = {
                   series: [{
                       name: 'Profit/Loss',
                       data: profitValues // Use the extracted values
                   }],
                   chart: {
                       height: 350,
                       type: 'bar',
                   },
                   colors: ['#71dd37'], // Set the bar color to red
                   plotOptions: {
                       bar: {
                           borderRadius: 10,
                           dataLabels: {
                               position: 'top', // top, center, bottom
                           },
                       }
                   },
                   dataLabels: {
                       enabled: true,
                       formatter: function (val) {
                           return "₹" + val;
                       },
                       offsetY: -20,
                       style: {
                           fontSize: '12px',
                           colors: ["#304758"]
                       }
                   },
                   xaxis: {
                       categories: profitMonths, // Use the extracted month names
                       position: 'bottom', // Move the labels to the bottom
                       axisBorder: {
                           show: true // Show the axis border if desired
                       },
                       axisTicks: {
                           show: true // Show the axis ticks if desired
                       },
                       tooltip: {
                           enabled: true,
                       }
                   },
                   yaxis: {
                       axisBorder: {
                           show: true
                       },
                       axisTicks: {
                           show: true,
                       },
                       labels: {
                           show: true,
                           formatter: function (val) {
                               return "₹" + val; // Display currency format
                           }
                       }
                   },
                   title: {
                       text: 'Monthly Profit and Loss',
                       floating: false, // Title at the top
                       offsetY: 10, // Adjust offset for title positioning
                       align: 'center',
                       style: {
                           color: '#444',
                           fontSize: '16px',
                           fontWeight: 'bold'
                       }
                   }
               };
               
               var profitLossChart = new ApexCharts(document.querySelector("#profit_loss_chart"), profitLossOptions);
               profitLossChart.render();
               
               
                   },
                   error: function(errResponse) {
                       console.error("Error fetching data: ", errResponse);
                   }
               });
               
               
               
               
               });
               
                $(".premium_modal_btn").click(function() {
                             $("#getpremiummodal").modal('show');
               
                       
                 });
                $(".free_modal_btn").click(function() {
                             $("#getfreemodal").modal('show');
               
                       
                 });
                 
                 
                $(".common_modal_btn").click(function() {
                             $("#commonmodal").modal('show');
               
                       
                 });
               
               
               
               function copyURI() {
                   var e = document.getElementById("share_link");
                   e.select(), e.setSelectionRange(0, 99999999), navigator.clipboard.writeText(e.value), swal("Link Copied to clipboard!");
               }
               
               
               
               
               
               // Array of good morning quotes
               const goodMorningQuotes = [
                 "Rise up, start fresh, see the bright opportunity in each day.",
                 "Every morning brings new potential, but you won't see it if you dwell on the past.",
                 "The morning was full of sunlight and hope.",
                 "Wake up with determination. Go to bed with satisfaction.",
                 "The morning is not only the beginning of the day, but a miracle of life.",
                 "Opportunities are like sunrises. If you wait too long, you miss them.",
                 "This is a wonderful day, I have never seen this one before.",
                 "Morning is an important time of day, because how you spend your morning can often tell you what kind of day you are going to have.",
                 "The sun has not caught me in bed in fifty years.",
                 "Every morning is a blank canvas... it is whatever you make out of it.",
                 "Life is beautiful, what's the point of waiting for the sun to shine, to be happy?",
                 "Morning is wonderful. Its only drawback is that it comes at such an inconvenient time of day.",
                 "Today's goals: Coffee and kindness. Maybe two coffees, and then kindness.",
                 "Be willing to be a beginner every single morning.",
                 "Morning is when I am awake and there is a dawn in me.",
                 "I get up every morning and it's going to be a great day. You never know when it's going to be over so I refuse to have a bad day.",
                 "An early-morning walk is a blessing for the whole day.",
                 "The sunrise, of course, does not care if we watch it or not. It will keep on being beautiful, even if no one bothers to look at it.",
                 "Each morning we are born again. What we do today is what matters most.",
                 "Morning without you is a dwindled dawn.",
                 "I used to love night best but the older I get the more treasures and hope and joy I find in mornings.",
                 "I wake up every morning at nine and grab for the morning paper. Then I look at the obituary page. If my name is not on it, I get up.",
                 "Some people dream of success, while other people get up every morning and make it happen.",
                 "Morning is an important time of day because it sets the tone for the hours ahead.",
                 "I opened two gifts this morning. They were my eyes.",
                 "Every morning was a cheerful invitation to make my life of equal simplicity, and I may say innocence, with Nature herself.",
                 "Every morning I wake up and thank God.",
                 "When you arise in the morning, think of what a precious privilege it is to be alive, to breathe, to think, to enjoy, to love.",
                 "Smile in the mirror. Do that every morning and you'll start to see a big difference in your life.",
                 "The morning was full of sunlight and hope.",
                 "Every day may not be good, but there something good in every day."
               ];
               
               // Function to get today's date in YYYY-MM-DD format
               function getTodayDate() {
                 const today = new Date();
                 const year = today.getFullYear();
                 let month = today.getMonth() + 1;
                 let day = today.getDate();
               
                 // Adding leading zero if month/day is a single digit
                 if (month < 10) {
                   month = '0' + month;
                 }
                 if (day < 10) {
                   day = '0' + day;
                 }
               
                 return `${year}-${month}-${day}`;
               }
               
               // Function to get a random quote based on today's date
               function getTodaysQuote() {
                 const today = new Date();
                 const quoteIndex = today.getDate() % goodMorningQuotes.length;
                 return goodMorningQuotes[quoteIndex];
               }
               
               // Get today's date
               const todayDate = getTodayDate();
               
               // Get today's quote
               const todaysQuote = getTodaysQuote();
               
               $('.goodMorning_Quotes').text(todaysQuote);
               
               // Print today's date and quote
               console.log(`Today's date: ${todayDate}`);
               console.log(`Today's quote: "${todaysQuote}"`);
               
               // Set the date we're counting down to
               
               
               
               
                $(".sellcourses_see_modal").click(function() {
                    
                        $("#sellcoursePlan_modal").modal('show');
                        
                       
                 });
                $(".sell_course_close").click(function() {
                    
                        $("#sellcoursePlan_modal").modal('hide');
                        
                       
                 });
                 
                 
               
               
            </script>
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
<script>
   window.location = "{{ url('android/admin/login')}}";
</script> 
@endif