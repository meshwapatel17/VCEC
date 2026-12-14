@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php

    $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();
            
                 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    $ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
  
  $tutor_details=DB::table('dc_elearn_tutor')->where('email',$adminlogin->email)->first();
 
$total_course=DB::table('dc_elearn_course')->where('tutor_id',$tutor_details->id)->count();
$active_course=DB::table('dc_elearn_course')->where('tutor_id',$tutor_details->id)->where('status','=','active')->where('course_status','=','active')->count();
$draft_course=DB::table('dc_elearn_course')->where('tutor_id',$tutor_details->id)->where('status','=','not_active')->where('course_status','=','notactive')->count();

$sold_courses=DB::table('dc_elearn_transaction')
             ->join('dc_elearn_course','dc_elearn_course.id','dc_elearn_transaction.course_id')
             ->select('dc_elearn_course.*','dc_elearn_transaction.*')
             ->where('dc_elearn_course.tutor_id',$tutor_details->id)
             ->get();
             
        
@endphp
<link href="https://digitalclassworld.com/business-listing/public/dist/vendors4/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="https://digitalclassworld.com/public/assets2024/vendor/apexcharts/css/apexcharts.css"  />         

<style>
  @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}




 
 @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}
    @media only screen and (max-width: 768px) {
     
           .dt-button{
           display:none !important;
       } 
       
   }
   @media only screen and (min-width: 768px) {
     
           .mobile_excel{
         display:none !important;
     }
      }
   
    .dt-button{
        
        float:right;
    }
    .buttons-html5{
        
        background:unset;
        border:unset;
    }
    .dataTables_filter{
        margin-bottom:15px;
    }

#myTable3_filter label{
    
    
    width: -webkit-fill-available;
}
#myTable3_filter label input{
    height: 40px;
    
}
</style>
<input type="hidden" id="affiliate_id"  value="{{$adminlogin->id}}"   />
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
              

      <div class="container-xxl flex-grow-1 container-p-y">
          
          <body>
              <div class="card d-flex mb-2 p-2">
               <div class="row">
             
             
                 
                 <div class="col-xxl-6">
                    <h2 class="mt-2 main_heading"  style="font-size: 22px;font-weight: 300;color: #000000;">Welcome , {{$adminlogin->business_name}} </h2>

                 </div>
                 <div class="col-xxl-6">
                     
                     <div class="row">
                          <div class="col-xxl-3" >
                     
                 </div>
                         
                           <div class="col-xxl-5 mb-2"   style="display: flex;
    justify-content: center;">
                     
                                             <a href="javascript:void(0);" style="background-color: #ffffff;border:1px solid #696cff;
    color: #696cff;" class="btn btn-outline-primary me-2 appointment_open_btn"><img width="25" height="25" src="https://img.icons8.com/pastel-glyph/25/696cff/appointment-time.png" alt="appointment-time"/>&emsp;Book Appointment</a> 
                 </div>
                 
                  
              <div class="col-xxl-4 mb-2" style="display: flex;
    justify-content: center;">
        
                                <a href="javascript:void(0);" style="background-color: #ffffff;border:1px solid #696cff;
    color: #696cff;" class="btn btn-outline-primary"><img width="25" height="25" src="https://img.icons8.com/ios-filled/25/696cff/headset.png" alt="headset"/>&emsp;Need Help ?</a>
        
            </div>
                     </div>
                     
                 </div>
               
             </div>
         </div>
              <div class="row">
       
             
              
             
         
          
         
          
          <div class="col-lg-8">
              
              <div class="nav-align-top mb-4">
                  <div class="card mb-2 p-3">
  <ul class="nav nav-tabs" role="tablist" style="">
    <li class="nav-item mb-2 me-2" role="presentation">
      <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-home" aria-controls="navs-top-home" aria-selected="true">Overview</button>
    </li>
    <li class="nav-item mb-2 me-2" role="presentation">
      <a href="https://partner.digitalclassworld.com/seller-profile" type="button" class="nav-link" role="tab" aria-selected="false" tabindex="-1">Profile Setup</a>
    </li>
    <li class="nav-item mb-2 me-2" role="presentation">
      <a href="https://partner.digitalclassworld.com/cosurse-listing/home" type="button" class="nav-link" role="tab"   aria-selected="false" tabindex="-1">Create Course</a>
    </li>
    <li class="nav-item mb-2 me-2" role="presentation">
      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-earning" aria-controls="navs-top-earning" aria-selected="false" tabindex="-1">Earning</button>
    </li>
    <li class="nav-item mb-2 me-2" role="presentation">
      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-payout" aria-controls="navs-top-payout" aria-selected="false" tabindex="-1">Payout</button>
    </li>
    <li class="nav-item mb-2 me-2" role="presentation">
      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-userreport" aria-controls="navs-top-userreport" aria-selected="false" tabindex="-1">User Report</button>
    </li>
  </ul>
  </div>
  <div class="tab-content" style="background:transparent !important;box-shadow:unset;padding: unset;">
    <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
     <div class="row">
     <div class=" col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-15 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1958" data-purecounter-delay="200" data-purecounter-duration="0">{{$total_course ?? ''}}</h2>
             <span class="mb-0 h6 fw-light">Total Courses</span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-warning text-white mb-0">
             <i class="fas fa-tv fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class="col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-10 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1235" data-purecounter-delay="200" data-purecounter-duration="0">{{$draft_course ?? ''}}</h2>
             <span class="mb-0 h6 fw-light">Under Review</span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-primary text-white mb-0">
             <i class="fas fa-user-graduate fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class="col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-10 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1600" data-purecounter-delay="200" data-purecounter-duration="0">{{$active_course ?? ''}}</h2>
             <span class="mb-0 h6 fw-light">Active Courses</span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-purple text-white mb-0">
             <i class="fas fa-user-tie fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class="col-md-12 mt-2">
       <div class="card card-body  border p-4 h-100">
         <div class="row g-4">
           <!-- Content -->
           <div class="col-sm-6 col-md-4">
             <span class="badge text-bg-dark">Current Month</span>
             <h4 class="text-primary my-2">₹ 0</h4>
             <p class="mb-0">
               <span class="text-success me-1">0.0% <i class="bi bi-arrow-up"></i>
               </span>vs last month
             </p>
           </div>
           <!-- Content -->
           <div class="col-sm-6 col-md-4">
             <span class="badge text-bg-dark">Last Month</span>
             <h4 class="my-2">₹ 0</h4>
             <p class="mb-0">
               <span class="text-danger me-1">0.0% <i class="bi bi-arrow-down"></i>
               </span>Then last month
             </p>
           </div>
         </div>
         <!-- Apex chart -->
         <div id="ChartPayout" style="min-height: 200px;"></div>
       </div>
     </div>
   </div>
    </div>
    <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
      <p> Donut dragÃ©e jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream cheesecake fruitcake. </p>
      <p class="mb-0"> Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah cotton candy liquorice caramels. </p>
    </div>
    <div class="tab-pane fade" id="navs-top-messages" role="tabpanel">
      <p> Oat cake chupa chups dragÃ©e donut toffee. Sweet cotton candy jelly beans macaroon gummies cupcake gummi bears cake chocolate. </p>
      <p class="mb-0"> Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly jelly-o tart brownie jelly. </p>
    </div>
    <div class="tab-pane fade" id="navs-top-earning" role="tabpanel" >
     
      
      <div class="row">
     <div class=" col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-15 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1958" data-purecounter-delay="200" data-purecounter-duration="0">₹ 0</h2>
             <span class="mb-0 h6 fw-light">Sales this month</span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-warning text-white mb-0">
             <i class="fas fa-tv fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class="col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-10 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1235" data-purecounter-delay="200" data-purecounter-duration="0">₹ 0</h2>
             <span class="mb-0 h6 fw-light">To be Paid </span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-primary text-white mb-0">
             <i class="fas fa-user-graduate fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class="col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-10 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1600" data-purecounter-delay="200" data-purecounter-duration="0">₹ 0</h2>
             <span class="mb-0 h6 fw-light">Lifetime Earning</span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-purple text-white mb-0">
             <i class="fas fa-user-tie fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class=" col-md-12 col-xxl-12 mb-2" >
         <div class="card card-body  bg-opacity-10 p-4 h-100"  id="earningchart">
             
             </div>
         
     </div>
<!--      <div class="col-md-12 col-xxl-12">-->
<!--               <div class="card card-body  bg-opacity-10 p-4 h-100">        -->
<!--                        <div class="table-responsive">-->
<!--  <a style="float: right;" class="mobile_excel" href="https://partner.digitalclassworld.com/digitalclass/export_to_excel/fee_list">-->
<!--    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1">-->
<!--  </a>-->
<!--  <table class="table table-bordered" id="myTableschedule" width="100%" cellspacing="0">-->
<!--    <thead>-->
<!--      <tr>-->
<!--        <th>#</th>-->
<!--        <th class="text-center" style="white-space:nowrap;">Course Name</th>-->
<!--        <th class="text-center" style="white-space:nowrap;">Date</th>-->
<!--        <th class="text-center" style="white-space:nowrap;">Student Name</th>-->
<!--        <th class="text-center" style="white-space:nowrap;">Amount</th>-->
<!--      </tr>-->
<!--    </thead>-->
<!--    <tbody>-->
<!--        @foreach($sold_courses as $data)-->
<!--      <tr>-->
<!--        <td>1</td>-->
<!--           <td class="text-center" style="white-space:nowrap;">Laravel</td>-->
<!--           <td class="text-center" style="white-space:nowrap;">2024-07-25</td>-->
<!--           <td class="text-center" style="white-space:nowrap;">fahad test</td>-->

        
<!--        <td class="text-center" style="white-space:nowrap;">â‚¹ 7000</td>-->
       
<!--      </tr>-->
<!--     @endforeach-->
   
<!--    </tbody>-->
<!--  </table>-->
<!--</div>-->
<!--              </div>           -->
<!--</div>-->
      </div>
      


               
    </div>
    <div class="tab-pane fade" id="navs-top-payout" role="tabpanel">
  <div class="row">

                <div class=" col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-15 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1958" data-purecounter-delay="200" data-purecounter-duration="0">₹ 0</h2>
             <span class="mb-0 h6 fw-light">Last Month Payout</span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-warning text-white mb-0">
             <i class="fas fa-tv fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class="col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-10 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1235" data-purecounter-delay="200" data-purecounter-duration="0">₹ 0</h2>
             <span class="mb-0 h6 fw-light">This Month Earning </span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-primary text-white mb-0">
             <i class="fas fa-user-graduate fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
     <div class="col-md-4 col-xxl-4 mb-2">
       <div class="card card-body  bg-opacity-10 p-4 h-100">
         <div class="d-flex justify-content-between align-items-center">
           <!-- Digit -->
           <div>
             <h2 class="purecounter mb-0 fw-bold" data-purecounter-start="0" data-purecounter-end="1600" data-purecounter-delay="200" data-purecounter-duration="0">₹ 0</h2>
             <span class="mb-0 h6 fw-light">Balance</span>
           </div>
           <!-- Icon -->
           <div class="icon-lg rounded-circle bg-purple text-white mb-0">
             <i class="fas fa-user-tie fa-fw"></i>
           </div>
         </div>
       </div>
     </div>
                   <div class="col-md-12 col-xxl-12">
                        <div class="card card-body  bg-opacity-10 p-4 h-100">
              <h3>Payouts</h3>
                        <div class="table-responsive">

  <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
    <thead >
      <tr>
        <th >#</th>
        <th  class="text-center" style="white-space:nowrap;">Payout</th>
        <th  class="text-center" style="white-space:nowrap;">Amount</th>
        <th  class="text-center" style="white-space:nowrap;">Status</th>
        <th  class="text-center" style="white-space:nowrap;">Date</th>

      </tr>
    </thead>
    <tbody>
        

   
    </tbody>
  </table>
</div>
                        
</div>
</div>


         </div>  
    </div>
    
      <div class="tab-pane fade" id="navs-top-userreport" role="tabpanel">
           <div class="card p-3">
          <div class="col-md-12 col-xxl-12">
              <h3>User List</h3>
                        <div class="table-responsive">

  <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
    <thead >
      <tr>
        <th >#</th>
        <th  class="text-center" style="white-space:nowrap;">Student Name</th>
        <th  class="text-center" style="white-space:nowrap;">Course Name</th>
        <th  class="text-center" style="white-space:nowrap;">Enroll Date</th>
        <th  class="text-center" style="white-space:nowrap;">Purchase Price</th>

      </tr>
    </thead>
    <tbody>
        

   
    </tbody>
  </table>
</div>
                        
</div>
</div>
      </div>
  </div>
</div>
          </div>
          
          <div class="col-lg-4">
              <div class="card p-3 mb-2">
                  <h5 style="font-weight:bold;">Useful Link</h5>
                  <p class="mb-1">Learn to operate and sell your courses on Digital Class.</p>
                
                      <p class="p-1" style="border-bottom:1px solid #ebebeb;border-radius:10px;">
                          <img  src="https://img.icons8.com/color/35/youtube-play.png" alt="youtube-play"/>&ensp;How to list courses on Digital Class

                      </p>
                      <p class="p-1" style="border-bottom:1px solid #ebebeb;border-radius:10px;">
                         <img  src="https://img.icons8.com/material-sharp/35/percentage.png" alt="percentage"/>&ensp;How Digital Class sell your courses
                      </p>
                      <p class="p-1" style="border-bottom:1px solid #ebebeb;border-radius:10px;">
                         <img  src="https://img.icons8.com/ios/35/delivery--v1.png" alt="delivery--v1"/>&ensp;Pricing & Commission
                
              </div>
          </div>
          
          </div>
          
           </body>
<!-- Modal -->
<div class="modal fade" id="BankModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Bank Details</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
    <form id="seller_bank_form" method="POST" action="javascript:void(0);">
        <input  type="hidden" name="id" id="tutor_id" value="{{$tutor_details->id}}"    />
        <div class="form-content">
    <div class="form-group mb-2">
      <label for="email">Account Holder Name</label>
      <input class="form-control" id="acname" name="acname" value="{{$tutor_details->acname ?? ''}}" type="text" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)">
    </div>
    <div class="form-group mb-2">
      <label for="address">Account No</label>
      <input id="acno" name="acno"  value="{{$tutor_details->acno ?? ''}}" class="form-control sigmup-me" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text"  maxlength="16">
    </div>
    <div class="form-group mb-2">
      <label for="address">Bank Name</label>
      <input class="form-control" id="bankname" name="bankname" value="{{$tutor_details->bankname ?? ''}}" type="text" onkeypress="return (event.charCode > 64 &amp;&amp; event.charCode < 91) || (event.charCode > 96 &amp;&amp; event.charCode < 123) || (event.charCode==32)">
    </div>
    <div class="form-group mb-2">
      <label for="address">IFSC Code</label>
      <input class="form-control" id="ifsc" name="ifsc" value="{{$tutor_details->ifsc ?? ''}}" type="text" maxlength="11">
    </div>
            <button type="button" id="bank_submit_btn" class="btn btn-primary">Update</button>

  </div>
    </form>
      </div>
     
    </div>
  </div>
</div>

<!--Appointment Modal-->
<!-- Modal -->
<div class="modal fade" id="appointmentmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="border-bottom:1px solid #ebebeb;">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Book Appointment</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <div class="content-form">
    <form action="javascript:void(0);" method="POST" id="appointment_form">
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Select Language</label><br>
        <input type="radio" class="btn-check" name="language" id="option1" autocomplete="off" checked>
        <label class="btn btn-outline-primary me-3" for="option1" style="border-radius: 20px;">Hindi</label>

        <input type="radio" class="btn-check" name="language" id="option2" autocomplete="off">
        <label class="btn btn-outline-primary" for="option2" style="border-radius: 20px;">English</label>
    </div>

    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Select Date</label><br>
        <input type="radio" class="btn-check" name="date" value="{{ \Carbon\Carbon::now()->format('d M Y') }}" id="option11" autocomplete="off" checked>
        <label class="btn btn-outline-primary me-3" for="option11" style="border-radius: 20px;">{{ \Carbon\Carbon::now()->format('d M Y') }}</label>

        <input type="radio" class="btn-check" name="date" value="{{ \Carbon\Carbon::now()->addDay()->format('d M Y') }}" id="option22" autocomplete="off">
        <label class="btn btn-outline-primary me-3" for="option22" style="border-radius: 20px;">{{ \Carbon\Carbon::now()->addDay()->format('d M Y') }}</label>

        <input type="radio" class="btn-check" name="date" value="{{ \Carbon\Carbon::now()->addDays(2)->format('d M Y') }}" id="option33" autocomplete="off">
        <label class="btn btn-outline-primary me-3" for="option33" style="border-radius: 20px;">{{ \Carbon\Carbon::now()->addDays(2)->format('d M Y') }}</label>
    </div>
    
    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Select Time Slot</label><br>
        <input type="radio" class="btn-check" name="time" id="slot1" autocomplete="off" checked>
        <label class="btn btn-outline-primary me-1 mb-2" for="slot1" style="border-radius: 20px;">10 AM - 12 PM</label>

        <input type="radio" class="btn-check" name="time" id="slot2" autocomplete="off">
        <label class="btn btn-outline-primary me-1 mb-2" for="slot2" style="border-radius: 20px;">12:00 PM-2:00 PM</label>

        <input type="radio" class="btn-check" name="time" id="slot3" autocomplete="off">
        <label class="btn btn-outline-primary mb-2" for="slot3" style="border-radius: 20px;">2:00 PM-4:00 PM</label>
        <input type="radio" class="btn-check" name="time" id="slot4" autocomplete="off">
        <label class="btn btn-outline-primary mb-2" for="slot4" style="border-radius: 20px;">4:00 PM-6:00 PM</label>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
</form>

</div>

      </div>
     
    </div>
  </div>
</div>
<!--Appointment Modal-->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
$(document).ready(function() {

    
    // START: 13 Dashboard Chart
    var options = {
        series: [{
            name: 'Payout',
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
        }],
        chart: {
            height: 300,
            type: 'area',
            toolbar: {
                show: false
            },
        },
        dataLabels: {
            enabled: true
        },
        stroke: {
            curve: 'smooth'
        },
        colors: ['#0d6efd'],  // Replace with the appropriate color
        xaxis: {
            type: 'category',
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },
        },
        yaxis: [{
            axisTicks: {
                show: false
            },
            axisBorder: {
                show: false
            },
        }],
        tooltip: {
            y: {
                title: {
                    formatter: function (e) {
                        return "$";
                    }
                }
            },
            marker: {
                show: false
            }
        }
    };
    
    var chart = new ApexCharts(document.querySelector("#ChartPayout"), options);
    chart.render();
    // END: Dashboard Chart  
    
    //Earning CHart
   var options = {
        series: [{
            name: 'Payout',
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
        }],
        chart: {
            height: 300,
            type: 'area',
            toolbar: {
                show: false
            },
        },
        dataLabels: {
            enabled: true
        },
        stroke: {
            curve: 'smooth'
        },
        colors: ['#0d6efd'],  // Replace with the appropriate color
        xaxis: {
            type: 'category',
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },
        },
        yaxis: [{
            axisTicks: {
                show: false
            },
            axisBorder: {
                show: false
            },
        }],
        tooltip: {
            y: {
                title: {
                    formatter: function (e) {
                        return "$";
                    }
                }
            },
            marker: {
                show: false
            }
        }
    };
    
    var chart = new ApexCharts(document.querySelector("#earningchart"), options);
    chart.render();

    //Earning CHart
});




  
   $(".bank_open_btn").click(function() {
              $("#BankModal").modal('show');

        
  });
   $(".appointment_open_btn").click(function() {
              $("#appointmentmodal").modal('show');

        
  });
  
   $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
  
   $(".all_plan_modal").click(function() {
              $("#getsellcoursemodal").modal('show');

        
  });
  
  

      
   $("#bank_submit_btn").click(function() {
    

    var id = $('#tutor_id').val();
    var acname = $('#acname').val();
    var acno = $('#acno').val();
    var bankname = $('#bankname').val();
    var ifsc = $('#ifsc').val();
    

    
    var formData = new FormData();
    formData.append('id', id);
    formData.append('acname', acname);
    formData.append('acno', acno);
    formData.append('bankname', bankname);
    formData.append('ifsc', ifsc);
  
  $.ajax({
    type: "POST",
    url: "{{url('seller_bank_form')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(response) {
         $("#BankModal").modal('hide');
          swal("Details  Updated  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });

   
    
},
error: function(errResponse) {
    $("#listing_btn").prop('disabled', false);

    console.log(errResponse);
}
});
  



}); 


$( "#appointment_form" ).on( "submit", function( event ) {

    
    // Get the selected language value
        var selectedLanguage = $('input[name="language"]:checked').next('label').text();
        
        // Get the selected date value
        var selectedDate = $('input[name="date"]:checked').val();
        
        // Get the selected time slot value
        var selectedTimeSlot = $('input[name="time"]:checked').next('label').text();
        var affiliate_id = $('#affiliate_id').val();
       

    

    
        var formData = new FormData();
    formData.append('affiliate_id', affiliate_id);
    formData.append('language', selectedLanguage);
    formData.append('date', selectedDate);
    formData.append('time_slot', selectedTimeSlot);
   
  
  $.ajax({
    type: "POST",
    url: "{{url('partner_book_appointment')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(response) {
         $("#appointmentmodal").modal('hide');
          swal("Appointment  Booked  Successfully", "", "success", {
                  button: "OK",
                }).then((value) => {
                  location.reload();
                });

   
    
},
error: function(errResponse) {
    $("#listing_btn").prop('disabled', false);

    console.log(errResponse);
}
});
  



}); 
      

</script>

</div>

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
@endsection 
@endforeach 
@else 
<script>
  window.location = "{{ url('admin/login')}}";
</script> 
@endif