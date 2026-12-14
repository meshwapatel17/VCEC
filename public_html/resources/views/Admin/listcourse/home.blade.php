@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php
$category = DB::table('dc_elearn_categories')
                ->where('status', '=', 'active')
                ->orderBy('name', 'asc')
                ->get();
    $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();
            
                 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    $ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

@endphp
<link href="https://digitalclassworld.com/business-listing/public/dist/vendors4/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
<style>

  .accordion {
            width: 100%;
            border: unset !important;
            border-radius: 4px;
            margin: 20px 0;
        }
        .accordion-item {
            margin-bottom:15px;
            border-top: 1px solid #ccc;
        }
        .accordion-item:first-child {
            border-top: none;
        }
        .accordion-header {
            border-radius: 0.325rem;
            border: 1px solid #ebebeb;
            cursor: pointer;
            padding: 10px;
            background: #f5f7f9;
            transition: background 0.3s ease;
        }
        .accordion-header span {
           font-size: 15px;
    color: #24292d;
    font-weight:700 !important;
        }
        .accordion-header:hover {
            background: #e2e2e2;
        }
        .accordion-content {
            display: none;
            padding: 10px;
            background: #fff;
        }
        .accordion-content p {
            margin: 0;
        }
         .accordion-item.active .accordion-content {
            display: block;
        }
        .accordion-header .icon {
            font-size: 18px;
            transition: transform 0.3s ease;
        }
        .accordion-item.active .accordion-header .icon {
            transform: rotate(45deg);
        }
  @media only screen and (max-width: 600px) {
  .main_heading{
        display:none;
    }
}

.store_card_offer{
    
    position:absolute;
    left:0;
    top:0;
    font-size:13px;
    background:#da0325;
    color:#ffffff;
    font-weight:bold;
    height:24px;
    line-height:24px;
    padding-left:10px;
    border-top-left-radius:6px;
}


.store_card_offer:before {
    content: "";
    width: 0;
    height: 0;
    border-width: 12px;
    border-style: solid;
    border-color: #da0325 transparent #da0325 #da0325;
    position: absolute;
    top: 0;
    right: -20px;
}

.store_card_offergreen{
    
    position:absolute;
    left:0;
    top:0;
    font-size:13px;
    background:#4caf50;
    color:#ffffff;
    font-weight:bold;
    height:24px;
    line-height:24px;
    padding-left:10px;
    border-top-left-radius:6px;
}
.store_card_offergreen:before {
    content: "";
    width: 0;
    height: 0;
    border-width: 12px;
    border-style: solid;
    border-color: #4caf50 transparent #4caf50 #4caf50;
    position: absolute;
    top: 0;
    right: -20px;
}



.bottom_border{
     border-bottom: 2px solid blue;
}
  .contentStep1 {
    display: block;
  }

  .contentStep2 {
    display: none;
  }

  .contentStep3 {
    display: none;
  }

  .contentStep4 {
    display: none;
  }
  .select2-container {
width: -webkit-fill-available !important;
}
.select2-container--default .select2-selection--single {
height:40px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #444;
    line-height: 40px !important;
}

  input[type="text"]::placeholder { /* Firefox, Chrome, Opera */
      color: black;
   }
   input[type="email"]:-ms-input-placeholder { /* Internet Explorer 10-11 */
      color: black;
   }
   label{
   color: black;
   }
   
   .nav-pills .nav-link:not(.active,.disabled) {
    background: rgba(67, 89, 113, .1);
    
   }
.text-purple{
    background:#6f42c11a;
    color:#6f42c1;
}


</style>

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
            <!-- Content -->
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id}}" />
<input type="hidden" name="email" id="email" value="{{$adminlogin->email}}" />
<input type="hidden" name="logo" id="mainlogo" value="{{$adminlogin->logo}}" />
<input type="hidden" name="password" id="password" value="{{$adminlogin->password}}" />
<input type="hidden" name="business_address" id="business_address" value="{{$adminlogin->business_address}}" />
<input type="hidden" name="business_type" id="business_type" value="{{$adminlogin->business_type}}" />
<input type="hidden" name="business_name" id="business_name" value="{{$adminlogin->business_name}}" />
<input type="hidden" name="contact" id="contact" value="{{$adminlogin->contact}}" />
<input type="hidden" name="created_at" id="created_at" value="{{$adminlogin->created_at}}" />

 <div class="card" > 

         
       
     
       
      <div class="row" style="margin-top: 10px;
    padding: 10px;
       border-radius: 10px;
">
          <div class="col-xl-12 mb-2">
    
   <a href="https://partner.digitalclassworld.com/public/assets/sellermou.pdf" style="" class="btn btn-outline-secondary"><img src="https://img.icons8.com/color/25/pdf.png" alt="pdf"/><span style="font-size:16px;">Download Seller Agreement</span> </a> 
   <a href="https://partner.digitalclassworld.com/cosurse-listing/dashboard" style="float:right;" class="btn btn-outline-primary">Back to Dashboard</a> 
</div>
          
           <div class="col-xl-12">
    <div class="nav-align-top mb-4">
      <ul class="nav nav-pills nav-fill" style="gap:10px;" role="tablist">
        <li class="nav-item">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-home" aria-controls="navs-justified-home" aria-selected="true"><i class="tf-icons bx bx-home me-1"></i> Create Course </button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-justified-profile" aria-controls="navs-justified-profile" aria-selected="false"><i class="tf-icons bx bx-message-square me-1"></i> Listed Course <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1" id="course_count">0</span></button>
        </li>
       
      </ul>
      <hr>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">
            
             <div class="col-lg-12">
               <div class="button-content" id="new_business">
          <div class="row d-flex mt-3" style="    flex-wrap: wrap;">
            <div class="col-md-3">
              <div class="step-1" style="text-align:center;">
                <p class=" btn_step1  add_class_border1" style="cursor: pointer;font-size:16px;font-weight: 800;"><img width="40" height="40" src="https://img.icons8.com/ios-filled/40/1-circle.png" alt="1-circle"/><br>
                 <span>Course Details</span>
                </p>
               
              </div>
            </div>
            <div class="col-md-3">
              <div class="step-2" style="text-align:center;">
                <p class=" btn_step2  add_class_border2" style="cursor: pointer;font-size:16px;font-weight: 800;"><img width="40" height="40" src="https://img.icons8.com/ios-filled/40/2-circle.png" alt="2-circle"/><br>
                <span>Course Media</span>
                </p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="step-3" style="text-align:center;">
                <p class=" btn_step3  add_class_border3" style="cursor: pointer;font-size:16px;font-weight: 800;"><img width="40" height="40" src="https://img.icons8.com/ios-filled/40/3-circle.png" alt="3-circle"/><br>
                <span>Additional Details</span>
                </p>
              </div>
            </div>
              <div class="col-md-3 step_4_div">
              <div class="step-4" style="text-align:center;">
                <p class=" btn_step4  add_class_border4" style="cursor: pointer;font-size:16px;font-weight: 800;"><img width="40" height="40" src="https://img.icons8.com/ios-filled/40/4-circle.png" alt="4-circle"/> <br>
                <span>Add Lectures</span>
                </p>
              </div>
            </div>
          
          </div>
       
            
            <div class="master-content">
                   <form action="javascript:void(0);" method="POST" id="upload_form">
                <input type="hidden" value="" name="tutor_id" id="tutor_id"/>
              <div class="contentStep1">
                <div class="col-lg-12">
            
                  <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                      <div class="row">
                           <div class="col-lg-6">
                                      <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Course Mode <span style="color:red;">*</span>
                      </label>
                     <select class="form-select" aria-label="Default select example" name="course_video_mode" id="course_video_mode">
  <option selected>Open this select menu</option>
  <option value="Pre-Recorded">Pre-Recorded</option>
  <option value="Live Classes">Live Classes</option>
  <option value="Live Training">Live Training</option>
  <option value="Recorded + Live Sessions">Recorded + Live Sessions</option>
  <option value="Hybrid Classes">Hybrid Classes</option>
  <option value="Live with Placements">Live with Placements</option>
</select>
                    </div>
                    </div>
                                            <div class="col-lg-6">
                            <div class="mb-3">
         <label class="form-label">Course Type<b style="    color: #ff6620;
">*</b></label>
<select class="form-control" class="form-control" required  name="course_price_type" id="course_price_type" >
    
    <option value="Paid" selected>Paid</option>
    <option value="Free" >Free</option>
</select>
        </div>
        </div>
    
<div class="row" style="padding-right:unset;"  id="div1">
    
   

</div>
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Course Name or Content Name <span style="color:red;">*</span>
                      </label>
                      <input type="text" name="course_name" id="course_name" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  class="form-control" required>
                      </span>
                    </div>
                    </div>
                                          <div class="col-lg-6">
                        <div class="mb-3" style="    width: -webkit-fill-available;">
                          <label class="form-label" for="coaching_category" style="font-weight:400;display: contents;">Select Category <span style="color:red;">*</span>
                          </label>
                          <select class="form-control" id="category_id" name="category_id" required >
                             <option selected disabled>Select Category</option>
                              @foreach($category as $data)
                            <option  value="{{$data->id}}" >{{$data->name}}</option>
                              @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="mb-3" style="    width: -webkit-fill-available;">

                     
 <label class="form-label" for="coaching_category" style="font-weight:400;display: contents;">Select Sub Category <span style="color:red;">*</span>
                          </label>
<select class="form-control"  name="sub_category_id" id="sub_category_id">
 
 <option selected disbled>Select</option>
 
</select>


                </div>
                      </div>
 <div class="col-sm-6">
        
       <div class="mb-3">
        <label class="form-label ">Language <b style="    color: #ff6620;
        font-weight: bold;
        font-size: 17px;
       ">*</b></label>
    
    <select class="form-control" class="form-control"  name="course_language" id="course_language">
        
        <option selected disbled>Select</option>
        <option value="Arabic">Arabic</option>
        
        <option value="Assamese">Assamese</option>
        
        <option value="Bengali">Bengali</option>
        <option value="Bodo">Bodo</option>
        
        <option value="Chinese">Chinese</option>
        <option value="Dutch">Dutch</option>
        <option value="English">English</option>
        <option value="French">French</option>
        <option value="German">German</option>
        <option value="Gujarati">Gujarati</option>
        <option value="Hindi">Hindi</option>
        <option value="Italian">Italian</option>
        <option value="Japanese">Japanese</option>
        <option value="Kannada">Kannada</option>
        <option value="Korean">Korean</option>
        <option value="Marathi">Marathi</option>
        <option value="Malyalam">Malyalam</option>
        <option value="Nepali">Nepali</option>
        <option value="Odia">Odia</option>
        <option value="Portuguese">Portuguese</option>
        <option value="Punjabi">Punjabi</option>
        <option value="Romanian">Romanian</option>
        <option value="Russian">Russian</option>
        <option value="Sindhi">Sindhi</option>
        <option value="Spanish">Spanish</option>
        <option value="Tamil">Tamil</option>
        <option value="Telugu">Telugu</option>
        <option value="Thai">Thai</option>
        <option value="Turkish">Turkish</option>
        <option value="Urdu">Urdu</option>
        <option value="Vietnamese">Vietnamese</option>
    </select>   
    
</div>

</div>

                        <div class="col-sm-6">
                        <div class="mb-3" style="    width: -webkit-fill-available;">
                 
                 
                    <label class="form-label">Want to provide certificate of completion ? <b style="    color: #ff6620;
    font-weight: bold;
    font-size: 17px;
">*</b></label>
<select class="form-control" class="form-control"  name="course_certification" id="course_certification">
    
    <option selected disbled>Select</option>
    <option value="Yes">Yes</option>
    <option value="No">No</option>
</select>  
                        </div>
                      </div>
                   
                    <div class="col-lg-6">
                                      <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Skill Level <span style="color:red;">*</span>
                      </label>
                     <select class="form-select" aria-label="Default select example" name="skill_level" id="skill_level">
  <option selected>Open this select menu</option>
  <option value="Professional ">Professional</option>
  <option value="Beginners ">Beginners</option>
  <option value="Expert ">Expert</option>
  <option value="Intermediate ">Intermediate</option>
  <option value="All levels ">All levels</option>
 
</select>
                    </div>
                    </div>
                    <div class="col-lg-6" id="course_activation_div">
                                      <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Course Activation Instruction <span style="color:red;">*</span>
                      </label>
       <textarea  name="course_activation_instruction" class="form-control mb-2" rows="3" ></textarea>
                    </div>
                    </div>
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Short Description <span style="color:green;font-size:12px;">*</span>
                      </label>
                      <textarea id="short_desc" name="short_desc" class="form-control mb-2" rows="2" required maxlength="1000"></textarea>
                     <span  style="color:#FF5722;font-weight:500;" id="short_desc_length_show"></span>

                    </div>
                    </div>
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Full Description <span style="color:green;font-size:12px;">*</span>
                      </label>
                      <textarea id="course_desc" name="course_desc" class="form-control mb-2" rows="3" required maxlength="8000"></textarea>
                     <span  style="color:#FF5722;font-weight:500;" id="desc_length_show"></span>

                    </div>
                    </div>
                    


  
    
    
    
  <div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label">Duration (In Month) (Optional)</label>
<input type="text" placeholder=""  class="form-control"  name="course_month" id="course_month" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
type = "text"
maxlength = "3">
</div>

</div>


<div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label ">Hours (Optional)</label>
    <input type="text" placeholder=""  class="form-control"  name="course_hours" id="course_hours" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text"
    maxlength = "3">
</div>

</div>



    
    <div class="col-lg-6">
        
       <div class="mb-3">
        <label class="form-label">Total Chapter or Session (Optional)</label>
    <input type="text" placeholder=""  class="form-control"  name="course_chapter" id="course_chapter" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text"
    maxlength = "3">
</div>

</div>


<div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label ">Total Videos Lectures (Optional)</b></label>
    <input type="text" placeholder=""  class="form-control"  name="course_video" id="course_video" 
    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text"
    maxlength = "3">
</div>

</div>
                    <div class="col-lg-12">
            
                        <div class="mb-2" style="display: flex;justify-content: end;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step2" title="Next page"   style="min-width: 80px; border: 1px solid;margin-top: 27px;"> Save & Next</a>
                        </div>
                      </div>
                      
                      
                      
                      </div>
                      <!--Row ENd-->
                  </div>
                 
           
                </div>
              </div>
              <div class="contentStep2">
                <div class="col-lg-12">
                  <div class="content-form mt-3" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     <div class="row">
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label">Upload Your Image  <span style="font-size:12px;color:green;">(600X450)*</span></label>
                      <input type="file" id="course_thumbnail" name="course_thumbnail" accept="image/*" class="hidden form-control" required />
                    </div>
                    </div>
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label">Upload Demo Video  <span style="font-size:12px;color:green;">( ADD YOUTUBE VIDEO UNLISTED URL )</span></label>
                      <input type="text" id="course_demo_video_url" name="course_demo_video_url"  class="hidden form-control" required />
                    </div>
                    </div>
                  
                 
                      
                        <div class="col-sm-12">
                        <div class="mb-2" style="display: flex!important;justify-content: space-between;gap:20px;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step1" title="Previous page"  style="min-width: 80px; border: 1px solid;margin-top: 27px;">Previous</a>
                          <a href="javascript:void(0);" class="btn btn-info btn_step3" title="Next page" style="min-width: 80px; border: 1px solid;margin-top: 27px;">Save & Next</a>
                        </div>
                      </div>


                    </div>
                   
                   
                    
                  
                  </div>
                </div>
              </div>
              <div class="contentStep3">
                <div class="col-lg-12">
                  <div class="content-form" style="background:#f5f7f9;border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     
<div class="row" style="">
   <div class="col-lg-12" >
  <div id="curriculum-container"  style="background:#ffffff;padding:10px;border-radius:10px;">
    <div class="row curriculum">
   
    
      <div class="col-sm-12">
           <div class="mb-2">
        <label class="form-label">Curriculum A</label>
       
        <input class="form-control " type="text"  name="curriculum[]" placeholder="">
      </div>
      </div>
    
    </div>
  </div>
   <button class="mt-2 mb-2 btn btn-sm btn-success add-curriculum" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>

<br>

   <div class="col-lg-12">
  <div id="coveringtopic-container"  style="background:#ffffff;padding:10px;border-radius:10px;">
    <div class="row coveringtopic">
   
    
      <div class="col-sm-12">
           <div class="mb-2">
        <label class="form-label">Covering Topic A</label>
       
        <input class="form-control " type="text"  name="covering_topic[]" placeholder="">
      </div>
      </div>
    
    </div>
  </div>
   <button class="mt-2 mb-2 btn btn-sm btn-success add-coveringtopic" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>

<br>

   <div class="col-lg-12">
  <div id="faq-container" style="background:#ffffff;padding:10px;border-radius:10px;">
    <div class="row faq">
   
    
      <div class="col-sm-12">
           <div class="mb-2">
        <label class="form-label">Faq Question A </label>
       
        <input class="form-control " type="text"  name="faqs_quest[]" placeholder="">
      </div>
      </div>
      <div class="col-sm-12">
           <div class="mb-2">
        <label class="form-label">Faq Answer A</label>
       
        <input class="form-control " type="text"  name="faqs_ans[]" placeholder="">
      </div>
      </div>
    
    </div>
  </div>
   <button class=" mt-2 mb-2 btn btn-sm btn-success add-faq" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>


 
    


                   
                  
                     <div class="col-sm-12">
                        <div class="mb-2" style="display: flex!important;justify-content: space-between;gap:20px;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step2" title="Previous page"  style="min-width: 80px; border: 1px solid;margin-top: 27px;">Previous</a>
                        <button class="btn btn-info" id="listing_btn" style="min-width: 80px; border: 1px solid;margin-top: 27px;" type="submit">Save & Next</button>

                        </div>
                      </div>
                          <div class="col-sm-12">
                                 <div class="mt-3">
                                 </div>
                             </div>
                             
                                </form>
                  </div>
                </div>
              </div>
            </div>
              <div class="contentStep4">
                <div class="col-lg-12">
                  <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     
<div class="row">
    
           <input type="hidden"  name="course_id" id="inserted_course_id" val=""  />
                <div class="col-lg-12">
                  <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     
              <div class="row">
    
  
  <div class="col-lg-12 mt-2">
      <h4>Upload Lectures <a href="javascript:void(0);" style="    float: right;" class="btn btn-sm  btn-outline-info add_lecture_btn"> Add Lectures +</a></h4>
  </div>

 <div class="col-lg-12 mt-2">

<div id="accordion-container">
    
    
</div>
         
  
     
     
     </div>
                   
                    <div class="row">
                       
                       
                    </div>
                     <div class="col-sm-12">
                        <div class="mb-2" style="">
                            <a href="https://partner.digitalclassworld.com/cosurse-listing/success" class="btn btn-primary" style="color:#ffffff;"  >Submit a Course</a>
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
                </div>
              </div>
            </div>
       
   
        <div class="tab-pane fade" id="navs-justified-profile" role="tabpanel">
          <div class="col-lg-12">
              
              <div class="row"> 
                  
                   <div class="row" id="content_data" style="--bs-gutter-x:unset;padding:unset;width:-webkit-fill-available;">
                       
                      
                   </div>
              </div>
          </div>
        </div>
    </div>
  </div>
          
          
          
        
          
      </div>
      
       
    </div>
 

<!-- /Container -->
<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="consetmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Course Selling MOU Acceptance </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<form action="javascript:void(0);" method="POST" id="acceptance_form">
    <input type="hidden" name="seller_id" id="seller_id"  value="" />
    <input type="hidden" name="course_id" id="course_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Seller name</label>
    <input type="text" class="form-control" name="seller_name" id="seller_name" readonly required>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Acceptance Date</label>
    <input type="date" class="form-control" name="acceptance_date" required>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Commission</label>
    <select  class="form-select" name="commission">
        <option value="30"> 30%</option>
        <option value="40"> 40%</option>
        <option value="50"> 50%</option>
      </select>
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
    <label class="form-check-label" for="exampleCheck1"><a href="{{url('cosurse-seller/mou')}}" target="_blank">Term & Conditions for course selling</a></label>
  </div>
  <button type="submit" class="btn btn-primary" id="acceptance_btn">Submit</button>
</form>
      </div>
    
    </div>
  </div>
</div>
<!-- Modal -->


<!-- Modal -->
<div class="modal fade" id="addlectureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Lecture </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<form action="javascript:void(0);" method="POST" id="lecture_form">

    <div class="mb-3">
        <label for="chapter_name" class="form-label">Lecture Name</label>
        <input type="text" class="form-control" id="chapter_name" name="chapter_name" required>
    </div>
    <button type="submit" class="btn btn-primary" id="lectureform_btn">Submit</button>
</form>
      </div>
    
    </div>
  </div>
</div>
<!-- Modal -->

<!-- Popup modal for add topic START -->
<div class="modal fade" id="addTopicModal" tabindex="-1" aria-labelledby="addTopicLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-dark">
        <h5 class="modal-title text-white" id="addTopicLabel">Add topic</h5>
        <button type="button" class="btn btn-sm btn-light mb-0 ms-auto" data-bs-dismiss="modal" aria-label="Close">X</button>
      </div>
      <div class="modal-body">
        <form class="row text-start g-3"  action="javascript:void(0);" id="upload_chapter" method="POST">
            
            <input type="hidden" name="chapter_id" id="chapter_id" value=""  />
					<!-- Topic name -->
					<div class="col-md-6">
						<label class="form-label">Topic name</label>
						<input class="form-control" type="text" name="lesson_name" id="lesson_name" placeholder="Enter topic name">
					</div>
					<!-- Video link -->
					<div class="col-md-6">
						<label class="form-label">Video Duration</label>
						<input class="form-control" type="text" name="duration" id="duration" >
					</div>
					<div class="col-md-12 mt-3">
						<label class="form-label">Video link</label>
						<input class="form-control" type="text" name="video_link" id="video_link" placeholder="Enter Video link">
					</div>
					<!-- Description -->
					<div class="col-12 mt-3">
						<label class="form-label">Course description</label>
						<textarea class="form-control" name="course_description" id="course_description"  rows="4" placeholder="" spellcheck="false"></textarea>
					</div>
					<!-- Buttons -->
					<div class="col-6 mt-3">
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<!-- Free button -->
							<input type="radio"  name="access_type" id="access_type" value="Free">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option1">Free</label>
							<!-- Premium button -->
							<input type="radio"  name="access_type" id="access_type" value="Premium">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option2">Premium</label>
						</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger-soft my-0" data-bs-dismiss="modal">Close</button>
        <button type="button" id="upload_chapter_btn" class="btn btn-success my-0">Save topic</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editTopicModal" tabindex="-1" aria-labelledby="addTopicLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-dark">
        <h5 class="modal-title text-white" id="addTopicLabel">Edit topic</h5>
        <button type="button" class="btn btn-sm btn-light mb-0 ms-auto" data-bs-dismiss="modal" aria-label="Close">X</button>
      </div>
      <div class="modal-body">
        <form class="row text-start g-3"  action="javascript:void(0);" id="edit_chapter" method="POST">
            
            <input type="hidden" name="topic_id" id="topic_id" value=""  />
					<!-- Topic name -->
					<div class="col-md-6">
						<label class="form-label">Topic name</label>
						<input class="form-control" type="text" name="lesson_name" id="edit_lesson_name" placeholder="Enter topic name">
					</div>
					<!-- Video link -->
					<div class="col-md-6">
						<label class="form-label">Video Duration</label>
						<input class="form-control" type="text" name="duration" id="edit_duration" >
					</div>
					<div class="col-md-12 mt-3">
						<label class="form-label">Video link</label>
						<input class="form-control" type="text" name="video_link" id="edit_video_link" placeholder="Enter Video link">
					</div>
					<!-- Description -->
					<div class="col-12 mt-3">
						<label class="form-label">Course description</label>
						<textarea class="form-control" name="course_description" id="edit_course_description"  rows="4" placeholder="" spellcheck="false"></textarea>
					</div>
					<!-- Buttons -->
					<div class="col-6 mt-3">
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<!-- Free button -->
							<input type="radio"  name="access_type" id="edit_access_type" value="Free">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option1">Free</label>
							<!-- Premium button -->
							<input type="radio"  name="access_type" id="edit_access_type" value="Premium">
							<label class="btn btn-sm btn-light btn-primary-soft-check border-0 m-0" for="option2">Premium</label>
						</div>
					</div>
				</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger-soft my-0" data-bs-dismiss="modal">Close</button>
        <button type="button" id="upload_chapter_btn" class="btn btn-success my-0">Save topic</button>
      </div>
    </div>
  </div>
</div>
<!-- Popup modal for add topic END -->


<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  $(document).ready(function(){
      
  $('#course_video_mode').change(function() {
      
        var selectedvideomode = $(this).val();
        

        if (selectedvideomode == 'Pre-Recorded') {
             $('.step_4_div').css('display', 'block');
             $('#course_activation_div').css('display', 'none');
            
        } else {
            
            $('.step_4_div').css('display', 'none');
            $('#course_activation_div').css('display', 'block');
           
        }
    });
    
  $('#course_price_type').change(function() {
      
        var selectedpricemode = $(this).val();
        
                
 if(selectedpricemode=='Paid'){
     document.getElementById('div1').innerHTML='<div class="col-lg-6"><div class="mb-3"><label class="form-label">Price (<b style="    color: #ff6620;">Minimum ₹ 500</b>)</label><input  placeholder=""  class="form-control"  name="course_price" id="course_price"   type = "text"></div></div><div class="col-lg-6"><div class="mb-3"><label class="form-label">Discount (%) <b style="    color: #ff6620;">*</b></label><input type="text" placeholder=""  class="form-control"  name="course_discount" id="course_discount"  min="0" max="100" maxlength="5"><input type="hidden" name="course_final_amount" id="course_final_amount"></div></div>';
 }
 else{ document.getElementById('div1').innerHTML='';
 }

    });
    
      
        var name =  $('#course_price_type').val();
         if(name=='Paid'){
     document.getElementById('div1').innerHTML='<div class="col-lg-6"><div class="mb-3"><label class="form-label">Price (<b style="    color: #ff6620;">Minimum ₹ 500</b>)</label><input  placeholder=""  class="form-control"  name="course_price" id="course_price"   type = "text"></div></div><div class="col-lg-6"><div class="mb-3"><label class="form-label">Discount (%) <b style="    color: #ff6620;">*</b></label><input type="text" placeholder=""  class="form-control"  name="course_discount" id="course_discount"  min="0" max="100" maxlength="5"><input type="hidden" name="course_final_amount" id="course_final_amount"></div></div>';
 }
 else{ document.getElementById('div1').innerHTML='';
 }


      // API Start 
    $('.add_class_border1').addClass('bottom_border');
    var affiliate_id = $("#affiliate_id").val();
    var email = $("#email").val();
    var logo = $("#mainlogo").val();
    var password = $("#password").val();
    var business_address = $("#business_address").val();
    var business_type = $("#business_type").val();
    var business_name = $("#business_name").val();
    var contact = $("#contact").val();
    var created_at = $("#created_at").val();
    $("#lister_name").text(business_name);
    $("#seller_name").val(business_name);
    
    
    business_signup(affiliate_id, email, logo, password, business_address, business_type, business_name, contact, created_at);
    
 
   
       var full_desc = document.querySelector('#course_desc');
         
        $('#course_desc').keyup(function() {
        var full_desc_value  =$(this).val();
        var full_desc_value_len =full_desc_value.length;
       
        $("#desc_length_show").text("Current length is " + full_desc_value_len);
        });
       // Show Hide Steps
    $(".btn_step1").on("click", function() {
        
      $('.contentStep1').css('display', 'block');
      $('.contentStep2').css('display', 'none');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'none');
      $('.add_class_border1').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');
      $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');

    });
    $(".btn_step2").on("click", function() {
    
      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'block');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'none');

      $('.add_class_border1').removeClass('bottom_border');
      $('.add_class_border2').addClass('bottom_border');
      $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');
      

      
   
    });
    $(".btn_step3").on("click", function() {
        
      
      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'none');
      $('.contentStep4').css('display', 'none');
      $('.contentStep3').css('display', 'block');
       $('.add_class_border1').removeClass('bottom_border');
      $('.add_class_border3').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');

       
     
    });
    
    $(".btn_step4").on("click", function() {
        
        
        var newCourseId = $('#inserted_course_id').val();
        
        if(newCourseId){
      
      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'none');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'block');
       $('.add_class_border1').removeClass('bottom_border');
       $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');

       
        }else{
            
           swal("Complete First 3 Steps", "", "error"); 
        }
     
    });
  
        



  

   

$("#category_id").change(function(){
    
  var category_id = $(this).val();
 
  $.ajax({
    url: 'https://digitalclassworld.com/e-learning/sub_category',
    type: 'post',
    data: {category_id:category_id},
    dataType: 'json',
    success:function(response){
console.log(response);
        var len = response.length;

        $("#sub_category_id").empty();
        for( var i = 0; i<len; i++){
          
            var id = response[i]['id'];
            var name = response[i]['name'];
            
            $("#sub_category_id").append("<option value='"+id+"'>"+name+"</option>");
            
            
        }
    }
});
      
      
      // API End
      
      

    
  

    
    
    
  
  
  
  });
  

    // Submit Form
    
$('#upload_form').submit(function(e) {
    
    

    
    
 e.preventDefault();
 
$("#listing_btn").prop('disabled', true);
  var formData = new FormData(this);
  
  $.ajax({
    type: "POST",
    url: "{{url('tutoraddcourse')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(response) {
        if(response.success == '1'){
            
            
            var course_id = response.data;
            
            $('#inserted_course_id').val(course_id);
        

        
      
      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'none');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'block');
       $('.add_class_border1').removeClass('bottom_border');
       $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');



        }else{

window.location.href = "https://partner.digitalclassworld.com/cosurse-listing/success";

  
           gtag('event', 'Course Added', {
            'method': 'OnSite'
        });


         
         $("#listing_btn").prop('disabled', false);
  
           
        } 
    
},
error: function(errResponse) {
    $("#listing_btn").prop('disabled', false);

    console.log(errResponse);
}
});
  



}); 

// Acceptance Form
$('#acceptance_form').submit(function(e) {
    
    
    
 e.preventDefault();
 
$("#acceptance_btn").prop('disabled', true);
  var formData = new FormData(this);
  
  $.ajax({
    type: "POST",
    url: "{{url('agreetomou')}}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json', 
    encode  : true,
    success: function(data) {
        
        $('#consetmodal').modal('hide');
                    swal("Our Team Shortly Publish Your Course On Digital Class", "", "success", {
button: "OK",
}).then((value) => {
location.reload();
});

            
        


         
         $("#acceptance_btn").prop('disabled', false);
  
           
   
    
},
error: function(errResponse) {
    $("#acceptance_btn").prop('disabled', false);

    console.log(errResponse);
}
});
  



}); 

  

        
   
  
     
  }); 

    // End API coutry state and city
  function business_signup(affiliate_id, email, logo, password, business_address, business_type, business_name, contact, created_at) {
    var formData = new FormData();
    formData.append('affiliate_id', affiliate_id);
    formData.append('email', email);
    formData.append('logo', logo);
    formData.append('password', password);
    formData.append('business_address', business_address);
    formData.append('business_type', business_type);
    formData.append('business_name', business_name);
    formData.append('contact', contact);
    formData.append('created_at', created_at);
    $.ajax({
      type: "POST",
      url: "{{url('tutor_signup')}}",
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      encode: true,
      success: function(data) {
        id = data.data;
        console.log(id);
        $('#tutor_id').val(id);
        $('#seller_id').val(id);
        showlistedCourse(id);
      },
      error: function(errResponse) {}
    });
  }

 function showlistedCourse(id) {
    $.ajax({
        url: "{{url('all_listed_course')}}",
        type: 'post',
        data: { tutor_id: id },
        dataType: 'json',
        success: function(response) {
            var content = $('#content_data'); 
            content.html('');
            var result = response.data;

            var course_count = result.length;
            $('#course_count').text(course_count);

            function createSlug(inputString) {
                return inputString.toLowerCase().replace(/\s+/g, '-');
            }

            var htmlContent = '';
            result.forEach(function(data, index) {
                var slug = createSlug(data.course_name);
                var course_status = '';

                if (data.gstatus == "not_active" && data.course_status == "notactive") {
                    course_status = '<p class="text-center course-status draft"  style="line-height: 14px;height: 0px;" >Under Review</p>';
                } else if (data.gstatus == "not_active" && data.course_status == "active") {
                    course_status = '<p class="text-center course-status review" style="line-height: 14px;height: 0px;">Under Review</p>';
                } else if (data.gstatus == "active" && data.course_status == "notactive") {
                    course_status = '<p class="text-center course-status draft">Not Active</p>';
                } else if (data.gstatus == "active" && data.course_status == "active") {
                    course_status = '<p class="text-center course-status active">Active</p>';
                }

                var publish_status = '';
                if (data.course_status == "active") {
                    publish_status = "<a class='dropdown-item' data-course_id='" + data.id + "' href='javascript:void(0);'>Under Review</a>";
                } else if (data.ci == "yes" && data.cc == "yes" && data.cct == "yes" && data.cfaq == "yes") {
                    publish_status = "<a class='dropdown-item conset_form' data-course_id='" + data.id + "' href='javascript:void(0);'>On Digital Class</a><a class='dropdown-item conset_form' data-course_id='" + data.id + "' href='javascript:void(0);'>On Both</a>";
                } else {
                    publish_status = '<a class="dropdown-item upload_content" href="javascript:void(0);">On Digital Class</a><a class="dropdown-item upload_content" href="javascript:void(0);">On Both</a>';
                }

                var course_description = data.course_desc.substring(0, 70);

                htmlContent += `
                <div class="col-sm-6 col-lg-4 col-xl-4 tns-item" id="tns2-item34" aria-hidden="true" tabindex="-1">
  <div class="card shadow h-100">
    <!-- Image -->
    <img src="${data.course_thumbnail}" class="card-img-top" style="height: 170px;width: 100%;" alt="course image">
    <!-- Card body -->
    <div class="card-body pb-0">
      <!-- Badge and favorite -->
      <div class=" mb-2">
        <a href="#" class="badge bg-purple bg-opacity-10 text-purple">${course_status} </a>
        
      </div>
      <!-- Title -->
      <h5 class="card-title fw-normal" style="">
        <a href="javascript:void(0);" class="text-bold" style="color:black;" >${data.course_name}</a>
      </h5>
      <p class="mb-2 text-truncate-2">${course_description}</p>
    
    </div>
    <!-- Card footer -->
    <div class="card-footer pt-0 pb-3">
      <div class="d-flex align-items-center">
        <h3 class="fw-bold mb-0 me-2" style="font-size:18px;">₹ ${Math.round(data.course_final_amount)}</h3>
        <span class="text-decoration-line-through mb-0 me-2">₹ ${Math.round(data.course_price)}</span>
        <span class="badge text-bg-orange mb-0" style="color:#ff6620;">${Math.round(data.course_discount)}% off</span>
      </div>
      <hr>
   
      <div class="d-flex justify-content-between " style="gap:5px;">
      <a  target="_blank"  href="https://digitalclassworld.com/e-learning/course-preview/${data.id}/${slug}"  class=" mt-2 btn btn-success" style="width:-webkit-fill-available;">Preview </a>
      <a  href="edit-course/${data.id}"  class=" mt-2 btn btn-info" style="width:-webkit-fill-available;">Edit </a>
      </div>
    </div>
  </div>
</div>
                
         
                `;
            });

            content.append(htmlContent);

            $(".conset_form").on("click", function() {
                var course_id = $(this).attr("data-course_id");
                $('#course_id').val(course_id);
                $('#consetmodal').modal('show');
            });

            $(".upload_content").on("click", function() {
                swal("Please Upload Content from Edit section then Publish course", "", "error");
            });
        },
        error: function(errResponse) {
            console.error("Error fetching courses:", errResponse);
        }
    });
}

  
   $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
  
   $(".all_plan_modal").click(function() {
              $("#getsellcoursemodal").modal('show');

        
  });
  
  
  // Add Curriculum
  
     let curriculumCounter = 'a'; // Initialize counter as 'a'

// Call calculateSum function whenever an rf_value[] input field changes
document.addEventListener('input', function(event) {
  if (event.target.matches('input[name="rf_value[]"]')) {
    calculateSum();
  }
  if (event.target.matches('input[name="rf_gst_value[]"]')) {
    calculateSum();
  }
});

// Event listener for dynamically added "Add" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('add-curriculum')) {
    addCurriculum(event); // Call addSubject function when "Add" button is clicked
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-curriculum')) {
    removeCurriculum(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addCurriculum(event) {
  // Increment subjectCounter
  curriculumCounter = nextAlphabetic(curriculumCounter);

  // Create new subject div
  const newCurriculum = document.createElement('div');
  newCurriculum.classList.add('curriculum');
  newCurriculum.innerHTML = `
    <div class="row curriculum">
     
    
      <div class="col-sm-12">
        <button class="btn btn-sm btn-danger remove-curriculum" type="button" style="    border-radius: 50%;float: right;font-size: 30px;height: 35px;">-</button>
        <div class="mb-2" style="margin-top:10px !important;">
          <label class="form-label">Curriculum ${curriculumCounter}</label>
          <input class="form-control" type="text" name="curriculum[]" placeholder="">
        </div>
      </div>
    
    </div>
  `;
  
  // Append newSubject to subject-container
  document.getElementById('curriculum-container').appendChild(newCurriculum);
}

// Function to remove a subject
function removeCurriculum(event) {
  const curriculum = event.target.closest('.curriculum');
  curriculum.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}
  
  // End Curriculum
      
      
    //   Add Covering Topic
    
        let coveringtopicCounter = 'a'; // Initialize counter as 'a'


// Event listener for dynamically added "Add" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('add-coveringtopic')) {
    addCoveringtopic(event); 
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-coveringtopic')) {
    removeCoveringtopic(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addCoveringtopic(event) {
  // Increment subjectCounter
  coveringtopicCounter = nextAlphabetic(coveringtopicCounter);

  // Create new subject div
  const newCoveringtopic = document.createElement('div');
  newCoveringtopic.classList.add('coveringtopic');
  newCoveringtopic.innerHTML = `
    <div class="row coveringtopic">
     
    
      <div class="col-sm-12">
        <button class="btn btn-sm btn-danger remove-coveringtopic" type="button" style="    border-radius: 50%;float: right;font-size: 30px;height: 35px;">-</button>
        <div class="mb-2" style="margin-top:10px !important;">
          <label class="form-label">Covering Topic ${coveringtopicCounter}</label>
          <input class="form-control" type="text" name="covering_topic[]" placeholder="">
        </div>
      </div>
    
    </div>
  `;
  
  // Append newSubject to subject-container
  document.getElementById('coveringtopic-container').appendChild(newCoveringtopic);
}

// Function to remove a subject
function removeCoveringtopic(event) {
  const coveringtopic = event.target.closest('.coveringtopic');
  coveringtopic.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}
  
    
    //   End Covering Topic
      
    //   Add FAQ
    
        let faqCounter = 'a'; // Initialize counter as 'a'


// Event listener for dynamically added "Add" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('add-faq')) {
    addFaq(event); 
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-faq')) {
    removeFaq(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addFaq(event) {
  // Increment subjectCounter
  faqCounter = nextAlphabetic(faqCounter);

  // Create new subject div
  const newFaq = document.createElement('div');
  newFaq.classList.add('faq');
  newFaq.innerHTML = `
    <div class="row faq">
     
    
      <div class="col-sm-12">
        <button class=" mb-2 btn btn-sm btn-danger remove-faq" type="button" style="    border-radius: 50%;float: right;font-size: 30px;height: 35px;">-</button>
        <div class="mb-2" style="margin-top:10px !important;">
          <label class="form-label">FAQ QUESTION ${faqCounter}</label>
          <input class="form-control" type="text" name="faqs_quest[]" placeholder="">
        </div>
      </div>
      <div class="col-sm-12">
        <div class="mb-2" style="margin-top:10px !important;">
          <label class="form-label">FAQ Answer ${faqCounter}</label>
          <input class="form-control" type="text" name="faqs_ans[]" placeholder="">
        </div>
      </div>
    
    </div>
  `;
  
  // Append newSubject to subject-container
  document.getElementById('faq-container').appendChild(newFaq);
}

// Function to remove a subject
function removeFaq(event) {
  const faq = event.target.closest('.faq');
  faq.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}
  
    
    //   End Covering Topic
    
    
    // Add Lecture
      $(".add_lecture_btn").click(function() {
    
              $("#addlectureModal").modal('show');

        
  }); 

    
    // End Lecture
    
    
   // Sample data
    const data = {
      id: 1,
      chapter_name: "Chapter 1"
    };
    
      // Function to create accordion item
     // Function to create accordion item
    function createAccordionItem(data) {
      const container = document.getElementById('accordion-container');
      const accordionItem = document.createElement('div');
      accordionItem.classList.add('accordion-item');
      accordionItem.id = `item-${data.id}`;

      accordionItem.innerHTML = `
         <div class="accordion-header">
        <span>${data.chapter_name}</span>
        <span class="icon" style="float: right;">+</span>
    </div>
    <div class="accordion-content">
        ${data.videos.map(video => `
            <p class="mb-3 p-3" style="border-bottom: 1px solid #ebebeb;">
                <img src="https://img.icons8.com/external-flaticons-flat-flat-icons/30/external-play-sign-web-flaticons-flat-flat-icons.png" />&ensp; ${video.lesson_name}
                <span class="d-flex" style="float: right;">
                    <a class="dropdown-item" data-id="${video.id}" href="javascript:void(0);"><i class="bx bx-trash me-1"></i></a>
                </span>
            </p>
        `).join('')}
        <button style="font-size: 12px; font-weight: 600; background: black; color: #ffffff;" data-id="${data.id}" class="addtopic_btn">Add Topic +</button>
    </div>
      `;

      container.appendChild(accordionItem);
    }

    // Event listener for accordion toggle
    document.addEventListener('DOMContentLoaded', (event) => {
      document.querySelectorAll('.accordion-header').forEach(header => {
        header.addEventListener('click', () => {
          const accordionContent = header.nextElementSibling;
          const icon = header.querySelector('.icon');

          // Toggle the content visibility
          if (accordionContent.style.display === "none" || accordionContent.style.display === "") {
            accordionContent.style.display = "block";
            icon.textContent = "-";
          } else {
            accordionContent.style.display = "none";
            icon.textContent = "+";
          }
        });
      });
    });
    
    
     // Add Lecture
    $('#lectureform_btn').click(function() {
      $("#lectureform_btn").prop('disabled', true);
      var course_id = $('#inserted_course_id').val();
      var chapter_name = $('#chapter_name').val();

      var formData = new FormData();
      formData.append('chapter_name', chapter_name);
      formData.append('course_id', course_id);

      $.ajax({
        type: "POST",
        url: "{{ url('add_lecture') }}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
          console.log(response);
          var lecture_content = $('#accordion-container');
          lecture_content.html('');
          var lectdata = response.data;
          $("#addlectureModal").modal('hide');

          lectdata.forEach(function(data, index) {
            createAccordionItem(data);
          });

          $("#lectureform_btn").prop('disabled', false);

          // Re-apply the event listener for the new accordion items
          document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', () => {
              const accordionContent = header.nextElementSibling;
              const icon = header.querySelector('.icon');

              // Toggle the content visibility
              if (accordionContent.style.display === "none" || accordionContent.style.display === "") {
                accordionContent.style.display = "block";
                icon.textContent = "-";
              } else {
                accordionContent.style.display = "none";
                icon.textContent = "+";
              }
            });
          });
          
           $(".addtopic_btn").click(function() {
       
       var chapter_id =$(this).data('id');
       
       $('#chapter_id').val(chapter_id);
      
    
              $("#addTopicModal").modal('show');

        
  }); 
        },
        error: function(errResponse) {
          $("#lectureform_btn").prop('disabled', false);
          console.log(errResponse);
        }
      });
    });
    
    
      // Add Video
    
       $('#upload_chapter_btn').click(function() {

    
    
    $("#upload_chapter_btn").prop('disabled', true); 
    var course_id=$('#inserted_course_id').val();
    var chapter_id=$('#chapter_id').val();
    var lesson_name=$('#lesson_name').val();
    var video_link=$('#video_link').val();
    var course_description=$('#course_description').val();
    var duration=$('#duration').val();
    var access_type=$('#access_type').val();
    
    var formData = new FormData();
    formData.append('chapter_id', chapter_id);
    formData.append('lesson_name', lesson_name);
    formData.append('video_link', video_link);
    formData.append('course_description', course_description);
    formData.append('duration', duration);
    formData.append('access_type', access_type);
    formData.append('course_id', course_id);
        
        

        $.ajax({
            type: "POST",
            url: "{{ url('upload_chapter') }}", // Ensure the URL is correctly set
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting the content type
            dataType: 'json',
            success: function(response) {
                   $("#addTopicModal").modal('hide');
                   
                console.log(response);
          var lecture_content = $('#accordion-container');
          lecture_content.html('');
          var lectdata = response.data;

          lectdata.forEach(function(data, index) {
            createAccordionItem(data);
          });

          $("#lectureform_btn").prop('disabled', false);

          // Re-apply the event listener for the new accordion items
          document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', () => {
              const accordionContent = header.nextElementSibling;
              const icon = header.querySelector('.icon');

              // Toggle the content visibility
              if (accordionContent.style.display === "none" || accordionContent.style.display === "") {
                accordionContent.style.display = "block";
                icon.textContent = "-";
              } else {
                accordionContent.style.display = "none";
                icon.textContent = "+";
              }
            });
          });
          
           $(".addtopic_btn").click(function() {
       
       var chapter_id =$(this).data('id');
       
       $('#chapter_id').val(chapter_id);
      
    
              $("#addTopicModal").modal('show');

        
  }); 

                $("#upload_chapter_btn").prop('disabled', false); // Re-enable the button
            },
            error: function(errResponse) {
                $("#upload_chapter_btn").prop('disabled', false); // Re-enable the button

                console.log(errResponse); // Log any errors
            }
        });
    });
    
    
    // End Video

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