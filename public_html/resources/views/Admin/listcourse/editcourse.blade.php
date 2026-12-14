@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php 
$category = DB::table('dc_elearn_categories')
                ->where('status', '=', 'active')
                ->orderBy('name', 'asc')
                ->get();
                
$course_slug = preg_replace("/-$/","",preg_replace('/[^a-z0-9]+/i', "-", strtolower($course_detail->course_name)));
   
    $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
         
@endphp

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

<input type="hidden" id="course_id"    value="{{$course_detail->id}}"  />
<div class="card p-3 mb-4">
    <div class="row d-flex" style="    flex-wrap: wrap;">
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
    <div class="contentStep1">
        <form action="javascript:void(0);" method="POST" id="from_step1">
            <input type="hidden"  name="course_id" value="{{$course_detail->id}}"  />
                <div class="col-lg-12">
            
                  <div class="content-form" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                      <div class="row">
                           <div class="col-lg-6">
                                      <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Course Mode <span style="color:red;">*</span>
                      </label>
                     <select class="form-select" aria-label="Default select example" name="course_video_mode" id="course_video_mode">
  <option selected value="{{$course_detail->course_video_mode}}">{{$course_detail->course_video_mode}}</option>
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
                                
                                <input type="hidden" id="editcourse_price" value="{{$course_detail->course_price}}"  />
                                <input type="hidden" id="editcourse_discount"  value="{{$course_detail->course_discount}}"  />
         <label class="form-label">Course Type<b style="    color: #ff6620;
">*</b></label>
<select class="form-control" class="form-control" required  name="course_price_type" id="course_price_type" >
    
    <option value="{{$course_detail->course_price_type}}" selected >{{$course_detail->course_price_type}}</option>
    <option value="Paid" >Paid</option>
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
                      <input type="text" name="course_name" id="course_name"  value="{{$course_detail->course_name}}" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  class="form-control" required>
                      </span>
                    </div>
                    </div>
                                          <div class="col-lg-6">
                        <div class="mb-3" style="    width: -webkit-fill-available;">
                          <label class="form-label" for="coaching_category" style="font-weight:400;display: contents;">Select Category <span style="color:red;">*</span>
                          </label>
                          <select class="form-control" id="category_id" name="category_id" required >
                             <option selected value="{{$course_detail->category_id}}">{{$course_detail->category_name}}</option>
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
 
 <option selected value="{{$course_detail->sub_category_id}}">{{$course_detail->subcategory_name}}</option>
 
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
        
        <option selected value="{{$course_detail->course_language}}">{{$course_detail->course_language}}</option>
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
    
    <option selected value="{{$course_detail->course_certification}}">{{$course_detail->course_certification}}</option>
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
  <option selected value="{{$course_detail->skill_level}}">{{$course_detail->skill_level}}</option>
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
       <textarea  name="course_activation_instruction" class="form-control mb-2" rows="3" >{{$course_detail->course_activation_instruction}}</textarea>
                    </div>
                    </div>
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Short Description <span style="color:green;font-size:12px;">*</span>
                      </label>
                      <textarea id="short_desc" name="short_desc" class="form-control mb-2" rows="2" required maxlength="1000">{{$course_detail->short_desc}}</textarea>
                     <span  style="color:#FF5722;font-weight:500;" id="short_desc_length_show"></span>

                    </div>
                    </div>
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label" style="font-weight:400;">Full Description <span style="color:green;font-size:12px;">*</span>
                      </label>
                      <textarea id="course_desc" name="course_desc" class="form-control mb-2" rows="3" required maxlength="8000">{{$course_detail->course_desc}}</textarea>
                     <span  style="color:#FF5722;font-weight:500;" id="desc_length_show"></span>

                    </div>
                    </div>
                    


  
    
    
    
  <div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label">Duration (In Month) (Optional)</label>
<input type="text" placeholder=""  class="form-control"  name="course_month" id="course_month" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
type = "text"  value="{{$course_detail->course_month}}"
maxlength = "3">
</div>

</div>


<div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label ">Hours (Optional)</label>
    <input type="text" placeholder=""  class="form-control"  name="course_hours" id="course_hours" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text" value="{{$course_detail->course_hours}}"
    maxlength = "3">
</div>

</div>



    
    <div class="col-lg-6">
        
       <div class="mb-3">
        <label class="form-label">Total Chapter or Session (Optional)</label>
    <input type="text" placeholder=""  class="form-control"  name="course_chapter" id="course_chapter" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text" value="{{$course_detail->course_chapter}}"
    maxlength = "3">
</div>

</div>


<div class="col-lg-6">
    
   <div class="mb-3">
    <label class="form-label ">Total Videos Lectures (Optional)</b></label>
    <input type="text" placeholder=""  class="form-control"  name="course_video" id="course_video" 
    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
    type = "text" value="{{$course_detail->course_video}}"
    maxlength = "3">
</div>

</div>
                    <div class="col-lg-12">
            
                        <div class="mb-2" style="display: flex;justify-content: end;">
                          <button class="btn btn-info" title="Next page"  type="submit" style="min-width: 80px; border: 1px solid;margin-top: 27px;"> Save & Next</button>
                        </div>
                      </div>
                      
                      
                      
                      </div>
                      <!--Row ENd-->
                  </div>
                 
           
                </div>
                
                </form>
              </div>
              <div class="contentStep2">
                  
                  <form id="from_step2" action="javascript:void(0);" method="POST"  />
                  <input type="hidden"  name="course_id" value="{{$course_detail->id}}"  />
                <div class="col-lg-12">
                  <div class="content-form mt-3" style="border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     <div class="row">
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label">Upload Your Image  <span style="font-size:12px;color:green;">(600X450)*</span></label><br>
                      <img class="mb-2" src="{{$course_detail->course_thumbnail}}"  style="width:140px;"  />
                      <input type="file" id="course_thumbnail" name="course_thumbnail" accept="image/*" class="hidden form-control"  />
                    </div>
                    </div>
                    <div class="col-lg-12">
                    <div class="mb-3">
                      <label class="form-label">Upload Demo Video  <span style="font-size:12px;color:green;">( ADD YOUTUBE VIDEO UNLISTED URL )</span></label>
                      <input type="text" id="course_demo_video_url" value="{{$course_detail->course_demo_video_url}}"  name="course_demo_video_url"  class="hidden form-control" required />
                    </div>
                    </div>
                  
                 
                      
                        <div class="col-sm-12">
                        <div class="mb-2" style="display: flex!important;justify-content: space-between;gap:20px;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step1" title="Previous page"  style="min-width: 80px; border: 1px solid;margin-top: 27px;">Previous</a>
                          <button  type="submit" class="btn btn-info " title="Next page" style="min-width: 80px; border: 1px solid;margin-top: 27px;">Save & Next</button>
                        </div>
                      </div>


                    </div>
                   
                   
                    
                  
                  </div>
                </div>
                </form>
              </div>
              <div class="contentStep3">
                <div class="col-lg-12">
                  <div class="content-form" style="background:#f5f7f9;border:1px solid #ebebeb;min-height:420px;padding:10px;">
                     
<div class="row" style="">
    
    <div class="col-sm-12">
               <div class="mb-2">
        <label class="form-label">Curriculums</label>
        <div id="curriculamtable">
        @foreach($curriculam as $data)
       <div class="input-group mb-2">
    <input class="form-control" type="text" value="{{$data->title}}" placeholder="">
    <div class="input-group-append">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-title="{{$data->title}}"  class="btn btn-outline-secondary edit-btn" type="button"><i class="bx bx-edit-alt"></i></a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-outline-secondary delete_curriculam" type="button"><i class="bx bx-trash"></i></a>
    </div>
</div>

       @endforeach
       
       </div>
      </div>
    </div>
    
   <div class="col-lg-12" >
   <button class="mt-2 mb-2 btn btn-sm btn-success curriculamopenmodal" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>

<br>

   <div class="col-lg-12">
               <label class="form-label">Covering Topics</label>

               <div id="coveringtable">
        @foreach($curriculam as $data)
       <div class="input-group mb-2">
    <input class="form-control" type="text" value="{{$data->title}}" placeholder="">
    <div class="input-group-append">
        <a href="javascript:void(0);" data-id="{{$data->id}}" data-title="{{$data->title}}"  class="btn btn-outline-secondary edit-btn" type="button"><i class="bx bx-edit-alt"></i></a>
        <a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-outline-secondary delete_curriculam" type="button"><i class="bx bx-trash"></i></a>
    </div>
</div>

       @endforeach
       
       </div>

   <button class="mt-2 mb-2 btn btn-sm btn-success coveringopenmodal" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>

<div class="col-lg-12 mb-3">
    <div class="card p-2">
    <h3>FAQs</h3>
    <div class="table-responsive">
<table class="table table-bordered dataTable no-footer" id="faqtable" width="100%" cellspacing="0" role="grid" aria-describedby="myTable2_info" style="width: 100%;">
                                    

    <thead>
        <tr>
            <th>Sr no.</th>
            <th>Title</th>
            <th>Action</th>
        </tr>
    </thead>
    
    <tbody>
        
    </tbody>
    
    
</table>
</div>
</div>
</div>
<br>

   <div class="col-lg-12">
   <button class=" mt-2 mb-2 btn btn-sm btn-success faqopenmodal" type="button" style="margin-right: 8px; border-radius: 50%;float: right;font-size: 25px;height: 35px;">+</button>
</div>


 
    


                   
                  
                     <div class="col-sm-12">
                        <div class="mb-2" style="display: flex!important;justify-content: space-between;gap:20px;">
                          <a href="javascript:void(0);" class="btn btn-info btn_step2" title="Previous page"  style="min-width: 80px; border: 1px solid;margin-top: 27px;">Previous</a>
                        <button class="btn btn-info btn_step4"  style="min-width: 80px; border: 1px solid;margin-top: 27px;" >Save & Next</button>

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
                            <a href="https://partner.digitalclassworld.com/cosurse-listing/home" class="btn btn-primary" style="color:#ffffff;"  ><i class="tf-icons bx bx-home me-1"></i>Back to Home</a>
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


<!--Section Modal-->

<div class="modal fade" id="sectionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Course Include</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="courseincludeform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="section_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Section Name</label>
    <input type="text" name="title"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="snapshotModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Snapshot</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="snapshotform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Heading</label>
    <input type="text" name="description"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>
<div class="modal fade" id="EditsnapshotModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Snapshot</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="editsnapshotform">
            <input type="hidden" name="snapshot_id" id="snapshot_id" value="">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Heading</label>
    <input type="text" name="description" id="description"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>


<div class="modal fade" id="EditsectionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Course Include</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="editcourseincludeform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="section_id" id="section_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Section Name</label>
    <input type="text" name="title" id="section_title" id="section_title" class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="DeletesectionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Course Include</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletecourseincludeform">
            <input type="hidden" name="delete_section_id" id="delete_section_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this section?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>
<!--End Section Modal-->
<!--Start Hightlight -->
<div class="modal fade" id="hightlightModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Highlight</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="highlightform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Title</label>
    <input type="text" name="title"  class="form-control"  aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Heading</label>
    <input type="text" name="heading"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="EdithighlightModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Highlight</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="highlighteditform">
            <input type="hidden" name="id" id="edit_highlight_id" value="">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Title</label>
    <input type="text" name="title"  id="highlight_title" class="form-control"  aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Heading</label>
    <input type="text" name="heading" id="highlight_heading" class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="AddpointModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Snapshot</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="pointform">
            <input type="hidden" name="highlight_id" id="add_point_id" value="">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Point Description</label>
    <input type="text" name="points"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="PointViewModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Points</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="height:400px;overflow: auto;">
 
 
 <div class="table-responsive">
                                <table class="table table-bordered" id="pointviewtable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Sr no.</th>
                                             <th>Action</th>
                                            <th>Points</th>
                                           
                                            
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

<!--End Hightlight -->

<!--Start Covering Modal-->

<div class="modal fade" id="coveringModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Course Covering Topics</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="coveringform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="covering_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Topic Name</label>
    <input type="text" name="title"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="EditcoveringModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Course Covering Topics</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="editcoveringform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="covering_id" id="covering_id" value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Topic Name</label>
    <input type="text" name="title" id="covering_title"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="DeletecoveringModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Covering Topic</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletecoveringform">
            <input type="hidden" name="delete_covering_id" id="delete_covering_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this section?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>


<!--End Covering Modal-->

<!--Start curriculam Modal-->

<div class="modal fade" id="curriculamModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Course Curriculam</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="curriculamform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="curriculam_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Curriculam Section</label>
    <input type="text" name="title"  class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="EditcurriculamModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Course Curriculam</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="editcurriculamform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="curriculam_id" id="curriculam_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Curriculam Section</label>
    <input type="text" name="title" id="curriculam_title" class="form-control"  aria-describedby="emailHelp">
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>


<div class="modal fade" id="DeletecurriculamModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Curriculam </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletecurriculamform">
            <input type="hidden" name="delete_curriculam_id" id="delete_curriculam_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this section?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>


<!--End curriculam Modal-->

<!--Add FAQ Modal-->

<div class="modal fade" id="faqModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Faq Section</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="faqform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="faq_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Title</label>
    <input type="text" name="title"  class="form-control"  aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Message</label>
    <input type="text" name="message"  class="form-control"  aria-describedby="emailHelp" >
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="EditfaqModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Faq Section</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="editfaqform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="faq_id" id="faq_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Title</label>
    <input type="text" name="title" id="faq_title"  class="form-control"  aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Message</label>
    <input type="text" name="message"  id="faq_message" class="form-control"  aria-describedby="emailHelp" >
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>


<div class="modal fade" id="DeletefaqModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Faq </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletefaqform">
            <input type="hidden" name="delete_faq_id" id="delete_faq_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this Faq?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<!--End FAQ Modal-->


<!--Add Demo Modal-->

<div class="modal fade" id="demoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Demo Chapter</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="demoform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="demo_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Cahpter No.</label>
    <input type="text" name="chapter_no"  class="form-control"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Chapter Name</label>
    <input type="text" name="chapter_name"  class="form-control"  aria-describedby="emailHelp" >
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>
<div class="modal fade" id="EditdemoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Demo Chapter</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="editdemoform">
            <input type="hidden" name="course_id" value="{{$course_detail->id ?? ''}}">
            <input type="hidden" name="demo_id" id="demo_id" value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Cahpter No.</label>
    <input type="text" name="chapter_no" id="chapter_no" class="form-control"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Chapter Name</label>
    <input type="text" name="chapter_name" id="chapter_name"  class="form-control"  aria-describedby="emailHelp" >
  </div>
 
 
  <button type="submit" class="btn btn-primary" id="btn_section">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>


<div class="modal fade" id="DeletedemoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Faq </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletedemoform">
            <input type="hidden" name="delete_demo_id" id="delete_demo_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this Data?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="DeletehighlightModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Highlight </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletehighlightform">
            <input type="hidden" name="id" id="delete_highlight_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this Data?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="DeletepointModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Point </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletepointform">
            <input type="hidden" name="id" id="delete_point_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this Data?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<div class="modal fade" id="DeletesnapshotModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Faq </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="javascript:void(0);" method="POST" id="deletesnapshotform">
            <input type="hidden" name="delete_snapshot_id" id="delete_snapshot_id"  value="" />
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Are you sure to delete this Data?</label>
  </div>
 
 
  <button type="submit" class="btn btn-danger" id="btn_section">Delete</button>
</form>
      </div>
     
    </div>
  </div>
</div>

<!--End Demo Modal-->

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
<input type="hidden" name="course_id"   value="{{$course_detail->id}}" />
    <div class="mb-3">
        <label for="chapter_name" class="form-label">Lecture Name</label>
        <input type="text" class="form-control" id="chapter_name_first" name="chapter_name" required>
    </div>
    <button type="submit" class="btn btn-primary" id="lectureform_btn">Submit</button>
</form>
      </div>
    
    </div>
  </div>
</div>
<!-- Modal -->

<!-- Delete Lecture Modal -->
<div class="modal fade" id="DeleteLectureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Lecture </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<form action="javascript:void(0);" method="POST" id="delete_lecture_form">
<input type="hidden" name="delete_chapter_id"  id="delete_chapter_id" value="" />
    <div class="mb-3">
        <label for="chapter_name" class="form-label">Are you sure to delete this lecture  ?</label>
    </div>
    <button type="submit" class="btn btn-primary" id="lectureform_btn">Submit</button>
</form>
      </div>
    
    </div>
  </div>
</div>
<!-- End Delete Lecture Modal -->

<!-- Delete Lecture Modal -->
<div class="modal fade" id="DeleteVideoModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Video </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<form action="javascript:void(0);" method="POST" id="delete_video_form">
<input type="hidden" name="video_id"  id="video_id" value="" />
    <div class="mb-3">
        <label for="chapter_name" class="form-label">Are you sure to delete this Video  ?</label>
    </div>
    <button type="submit" class="btn btn-primary" id="lectureform_btn">Submit</button>
</form>
      </div>
    
    </div>
  </div>
</div>
<!-- End Delete Lecture Modal -->
<!-- Edit Lecture Modal -->
<div class="modal fade" id="EditLectureModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Lecture </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<form action="javascript:void(0);" method="POST" id="edit_lecture_form">
<input type="hidden" name="edit_chapter_id"  id="edit_chapter_id" value="" />
    <div class="mb-3">
        <label for="chapter_name" class="form-label">Lecture Name</label>
        <input type="text" class="form-control"  name="chapter_name"   id="edit_chapter_name"   />
    </div>
    <button type="submit" class="btn btn-primary" id="lectureform_btn">Submit</button>
</form>
      </div>
    
    </div>
  </div>
</div>
<!-- End Edit Lecture Modal -->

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
        <h5 class="modal-title text-white" id="addTopicLabel">Edit Video topic</h5>
        <button type="button" class="btn btn-sm btn-light mb-0 ms-auto" data-bs-dismiss="modal" aria-label="Close">X</button>
      </div>
      <div class="modal-body">
        <form class="row text-start g-3"  action="javascript:void(0);" id="edit_video_chapter" method="POST">
            
            <input type="hidden" name="edit_video_id" id="edit_video_id" value=""  />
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
						<textarea class="form-control" name="course_description" id="edit_course_description"  rows="4" ></textarea>
					</div>
					<!-- Buttons -->
				
			
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger-soft my-0" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="upload_chapter_btn" class="btn btn-success my-0">Save topic</button>
      </div>
      	</form>
    </div>
  </div>
</div>
<!-- Popup modal for add topic END -->

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
// Modify Home Page

$( document ).ready(function() {
    
    
    var course_id = $('#course_id').val();
    

    show_curriculam_section(course_id);
    show_covering_topic(course_id);
    show_faq_section(course_id);
    show_all_lecture(course_id);
    
    var editcourse_price=$('#editcourse_price').val();
    var editcourse_discount=$('#editcourse_discount').val();
    
            var name =  $('#course_price_type').val();
         if(name=='Paid'){
     document.getElementById('div1').innerHTML='<div class="col-lg-6"><div class="mb-3"><label class="form-label">Price (<b style="    color: #ff6620;">Minimum ₹ 500</b>)</label><input  placeholder=""  class="form-control"  name="course_price" id="course_price"  value="' +editcourse_price +'"  type = "text"></div></div><div class="col-lg-6"><div class="mb-3"><label class="form-label">Discount (%) <b style="    color: #ff6620;">*</b></label><input type="text" placeholder=""  class="form-control"  name="course_discount" id="course_discount" value="' +editcourse_discount +'"  min="0" max="100" maxlength="5"><input type="hidden" name="course_final_amount" id="course_final_amount"></div></div>';
 }
 else{ document.getElementById('div1').innerHTML='';
 }
    
   
    
      

    $('.add_class_border1').addClass('bottom_border');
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
        
        
      
      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'none');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'block');
       $('.add_class_border1').removeClass('bottom_border');
       $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');

       
     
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
      
      
   
  
  
  });
});
     


   $('#course_price_type').change(function() {
      
        var selectedpricemode = $(this).val();
        
                
 if(selectedpricemode=='Paid'){
     document.getElementById('div1').innerHTML='<div class="col-lg-6"><div class="mb-3"><label class="form-label">Price (<b style="    color: #ff6620;">Minimum ₹ 500</b>)</label><input  placeholder=""  class="form-control"  name="course_price" id="course_price"   type = "text"></div></div><div class="col-lg-6"><div class="mb-3"><label class="form-label">Discount (%) <b style="    color: #ff6620;">*</b></label><input type="text" placeholder=""  class="form-control"  name="course_discount" id="course_discount"  min="0" max="100" maxlength="5"><input type="hidden" name="course_final_amount" id="course_final_amount"></div></div>';
 }
 else{ document.getElementById('div1').innerHTML='';
 }

    });
$('#from_step1').submit(function(e){




e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('listing_update_course_first')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
      
    swal("Good job!", "Course Updated Successfully", "success");


    
      $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'block');
      $('.contentStep3').css('display', 'none');
      $('.contentStep4').css('display', 'none');

      $('.add_class_border1').removeClass('bottom_border');
      $('.add_class_border2').addClass('bottom_border');
      $('.add_class_border3').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');
      




},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_home").prop('disabled', false);


}
});

});



$('#from_step2').submit(function(e){




e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('listing_update_course_second')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
      
    swal("Good job!", "Course Updated Successfully", "success");


  
        $('.contentStep1').css('display', 'none');
      $('.contentStep2').css('display', 'none');
      $('.contentStep4').css('display', 'none');
      $('.contentStep3').css('display', 'block');
       $('.add_class_border1').removeClass('bottom_border');
      $('.add_class_border3').addClass('bottom_border');
      $('.add_class_border2').removeClass('bottom_border');
      $('.add_class_border4').removeClass('bottom_border');





},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_home").prop('disabled', false);


}
});

});


// Add Section Start

$(".sectionopenmodal").click(function(){
    
   $('#sectionModal').modal('show'); 
});




$('#courseincludeform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('include_course_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_section(course_id);
    $('#sectionModal').modal('hide'); 
    swal("Good job!", "Section Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});
$('#editcourseincludeform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('include_course_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_section(course_id);
    $('#EditsectionModal').modal('hide'); 
    swal("Good job!", "Section Updated  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});
$('#deletecourseincludeform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('include_course_section_delete')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_section(course_id);
    $('#DeletesectionModal').modal('hide'); 
    swal("Good job!", "Section Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});
// Add Section End

// Add Covering Start
$(".coveringopenmodal").click(function(){
    
   $('#coveringModal').modal('show'); 
});

$('#coveringform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('covering_topics')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_covering_topic(course_id);
    $('#coveringModal').modal('hide'); 
    swal("Good job!", "Topic Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});


$('#editcoveringform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('covering_topics')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_covering_topic(course_id);
    $('#EditcoveringModal').modal('hide'); 
    swal("Good job!", "Topic Updated   Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});


$('#deletecoveringform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_covering_topics')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_covering_topic(course_id);
    $('#DeletecoveringModal').modal('hide'); 
    swal("Good job!", "Topic Updated   Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});


// Add Covering End


//Add Curriculam Start

$(".curriculamopenmodal").click(function(){
    
   $('#curriculamModal').modal('show'); 
});  

$('#curriculamform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('curriculam_sections')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_curriculam_section(course_id);
    $('#curriculamModal').modal('hide'); 
    swal("Good job!", "Curriculam Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

$('#editcurriculamform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('curriculam_sections')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_curriculam_section(course_id);
    $('#EditcurriculamModal').modal('hide'); 
    swal("Good job!", "Curriculam Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});


$('#deletecurriculamform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_curriculam_sections')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
    
    var course_id = $('#course_id').val();
    
    $('#DeletecurriculamModal').modal('hide'); 
                        swal("Good job!", "Curriculam Deleted  Successfully", "success");

                        show_curriculam_section(course_id);

    

$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});


//End Curriculam Start

// Add Faq Section


$(".faqopenmodal").click(function(){
    
   $('#faqModal').modal('show'); 
});  

$('#faqform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('faq_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_faq_section(course_id);
    $('#faqModal').modal('hide'); 
    swal("Good job!", "Faq Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

$('#editfaqform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('faq_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_faq_section(course_id);
    $('#EditfaqModal').modal('hide'); 
    swal("Good job!", "Faq  Updated  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});


$('#deletefaqform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_faq_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_faq_section(course_id);
    $('#DeletefaqModal').modal('hide'); 
    swal("Good job!", "Faq  Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});
// End Faq Section

// Add Demo Chapter

$(".demoopenmodal").click(function(){
    
   $('#demoModal').modal('show'); 
});


$('#demoform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('demo_chapter')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_demo_chapter(course_id);
    $('#demoModal').modal('hide'); 
    swal("Good job!", "Chapter Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

$('#editdemoform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('demo_chapter')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_demo_chapter(course_id);
    $('#EditdemoModal').modal('hide'); 
    swal("Good job!", "Chapter Updated  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

$('#deletedemoform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_demo_chapter')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_demo_chapter(course_id);
    $('#DeletedemoModal').modal('hide'); 
    swal("Good job!", "Chapter Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

// End Demo Chapter
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}


function show_section(course_id){
    
 var formData = new FormData();
formData.append('course_id', course_id);

$.ajax({
type: "POST",
url: "{{url('show_course_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
        var tbody = $('#sectiontable tbody');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
          <tr>
            <td>${index + 1}</td>
            <td>${data.title}</td>
            <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="btn btn-info edit_section_btn" data-id="${data.id}" data-section_title="${data.title}" >Edit</a>
            <a href="javascript:void(0);" class="btn btn-danger delete_section_btn"  data-id="${data.id}" >Delete</a>
            
            </td>
            
          </tr>
          
 
     
      `);
        });


$(".edit_section_btn").click(function(){
    
            var section_id = $(this).attr("data-id");
            var section_title = $(this).attr("data-section_title");
            $('#section_id').val(section_id);
            $('#section_title').val(section_title);
    
   $('#EditsectionModal').modal('show'); 
});
$(".delete_section_btn").click(function(){
    
            var section_id = $(this).attr("data-id");
            
            $('#delete_section_id').val(section_id);

   $('#DeletesectionModal').modal('show'); 
});


},error: function(errResponse) {


}
});   
    
}


function show_covering_topic(course_id){
    
 var formData = new FormData();
formData.append('course_id', course_id);

$.ajax({
type: "POST",
url: "{{url('show_covering_topic')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
        var tbody = $('#coveringtable');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
         
          
 
            <div class="input-group mb-2">
    <input class="form-control" type="text" value="${data.title}" readonly  placeholder="">
    <div class="input-group-append">
        <a href="javascript:void(0);" data-id="${data.id}" data-covering_title="${data.title}" class="btn btn-outline-secondary edit_covering_btn" type="button"><i class="bx bx-edit-alt"></i></a>
        <a href="javascript:void(0);" data-id="${data.id}" class="btn btn-outline-secondary delete_covering_btn" type="button"><i class="bx bx-trash"></i></a>
    </div>
</div>

      `);
        });

             $(".edit_covering_btn").click(function(){
                 
                var covering_id = $(this).attr("data-id");
                var covering_title = $(this).attr("data-covering_title");
                $('#covering_id').val(covering_id);
                $('#covering_title').val(covering_title);
                
               $('#EditcoveringModal').modal('show'); 
            });
             $(".delete_covering_btn").click(function(){
                 
                var delete_covering_id = $(this).attr("data-id");
                $('#delete_covering_id').val(delete_covering_id);
         
                
               $('#DeletecoveringModal').modal('show'); 
            });

},error: function(errResponse) {


}
});   
    
}


function show_curriculam_section(course_id){
    
    
    
 var formData = new FormData();
formData.append('course_id', course_id);

$.ajax({
type: "POST",
url: "{{url('show_curriculam_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
        var tbody = $('#curriculamtable');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
               <div class="input-group mb-2">
    <input class="form-control" readonly type="text" value="${data.title}" placeholder="">
    <div class="input-group-append">
        <a href="javascript:void(0);" data-id="${data.id}" data-curriculam_title="${data.title}"  class="btn btn-outline-secondary edit_curriculam_btn" type="button"><i class="bx bx-edit-alt"></i></a>
        <a href="javascript:void(0);" data-id="${data.id}" class="btn btn-outline-secondary delete_curriculam" type="button"><i class="bx bx-trash"></i></a>
    </div>
</div>
          
 
     
      `);
        });

             $(".edit_curriculam_btn").click(function(){
                 
                var curriculam_id = $(this).attr("data-id");
                var curriculam_title = $(this).attr("data-curriculam_title");
                $('#curriculam_id').val(curriculam_id);
                $('#curriculam_title').val(curriculam_title);
                
               $('#EditcurriculamModal').modal('show'); 
            });
            $(".delete_curriculam").click(function(){
    
    var id= $(this).data('id');
    $('#delete_curriculam_id').val(id);
   $('#DeletecurriculamModal').modal('show'); 
});

},error: function(errResponse) {


}
});   
    
}


function show_faq_section(course_id){
    
 var formData = new FormData();
formData.append('course_id', course_id);

$.ajax({
type: "POST",
url: "{{url('show_faq_section')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
        var tbody = $('#faqtable tbody');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
          <tr>
            <td>${index + 1}</td>
            <td>${data.title}</td>
            <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="btn btn-info edit_faq_btn" data-id="${data.id}" data-faq_title="${data.title}" data-message="${data.message}" >Edit</a>
            <a href="javascript:void(0);" class="btn btn-danger delete_faq_btn"  data-id="${data.id}" >Delete</a>
            
            </td>
            
          </tr>
          
 
     
      `);
        });

             $(".edit_faq_btn").click(function(){
                 
                var faq_id = $(this).attr("data-id");
                var faq_title = $(this).attr("data-faq_title");
                var faq_message = $(this).attr("data-message");
                $('#faq_id').val(faq_id);
                $('#faq_title').val(faq_title);
                $('#faq_message').val(faq_message);
                
               $('#EditfaqModal').modal('show'); 
            });
             $(".delete_faq_btn").click(function(){
                 
                var delete_faq_id = $(this).attr("data-id");
                $('#delete_faq_id').val(delete_faq_id);
         
                
               $('#DeletefaqModal').modal('show'); 
            });

},error: function(errResponse) {


}
});   
    
}


function show_demo_chapter(course_id){
    
 var formData = new FormData();
formData.append('course_id', course_id);

$.ajax({
type: "POST",
url: "{{url('show_demo_chapter')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
        var tbody = $('#demotable tbody');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
          <tr>
            <td>${index + 1}</td>
            <td>${data.chapter_no}</td>
            <td>${data.chapter_name}</td>
            <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="btn btn-info edit_demo_btn" data-id="${data.id}" data-chapter_no="${data.chapter_no}" data-chapter_name="${data.chapter_name}" >Edit</a>
            <a href="javascript:void(0);" class="btn btn-danger delete_demo_btn"  data-id="${data.id}" >Delete</a>
            
            </td>
            
          </tr>
          
 
     
      `);
        });

             $(".edit_demo_btn").click(function(){
                 
                var demo_id = $(this).attr("data-id");
                var chapter_no = $(this).attr("data-chapter_no");
                var chapter_name = $(this).attr("data-chapter_name");
                $('#demo_id').val(demo_id);
                $('#chapter_no').val(chapter_no);
                $('#chapter_name').val(chapter_name);
                
               $('#EditdemoModal').modal('show'); 
            });
             $(".delete_demo_btn").click(function(){
                 
                var delete_demo_id = $(this).attr("data-id");
                $('#delete_demo_id').val(delete_demo_id);
         
                
               $('#DeletedemoModal').modal('show'); 
            });

},error: function(errResponse) {


}
});   
    
}

function show_snapshot(course_id){
    
 var formData = new FormData();
formData.append('course_id', course_id);

$.ajax({
type: "POST",
url: "{{url('show_snapshot')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
        var tbody = $('#snapshottable tbody');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
          <tr>
            <td>${index + 1}</td>
            <td>${data.description}</td>
            <td class="d-flex" style="gap:5px;">
            <a href="javascript:void(0);" class="btn btn-info edit_snapshot_btn" data-id="${data.id}" data-description="${data.description}"  >Edit</a>
            <a href="javascript:void(0);" class="btn btn-danger delete_snapshot_btn"  data-id="${data.id}" >Delete</a>
            
            </td>
            
          </tr>
          
 
     
      `);
        });

             $(".edit_snapshot_btn").click(function(){
                 
                var snapshot_id = $(this).attr("data-id");
                var description = $(this).attr("data-description");
                $('#snapshot_id').val(snapshot_id);
                $('#description').val(description);

               $('#EditsnapshotModal').modal('show'); 
            });
             $(".delete_snapshot_btn").click(function(){
                 
                var delete_snapshot_id = $(this).attr("data-id");
                $('#delete_snapshot_id').val(delete_snapshot_id);
         
                
               $('#DeletesnapshotModal').modal('show'); 
            });

},error: function(errResponse) {


}
});   
    
}

 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');

        
  });
  
  // Snapshot Section
 $(".snapshotmodal_btn").click(function() {
              $("#snapshotModal").modal('show');

        
  });
  
  $('#snapshotform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_snapshot')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_snapshot(course_id);
    $('#snapshotModal').modal('hide'); 
    swal("Good job!", "Section Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});
  $('#editsnapshotform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_snapshot')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_snapshot(course_id);
    $('#EditsnapshotModal').modal('hide'); 
    swal("Good job!", "Section Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});
  
  $('#deletesnapshotform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_snapshot')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_snapshot(course_id);
    $('#DeletesnapshotModal').modal('hide'); 
    swal("Good job!", "Chapter Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});
  
  
//   Highlight Start

function show_highlights(course_id){
    
 var formData = new FormData();
formData.append('course_id', course_id);

$.ajax({
type: "POST",
url: "{{url('show_highlights')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
        var tbody = $('#highlighttable tbody');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
          <tr>
            <td>${index + 1}</td>
               <td class="d-flex" style="gap:8px;">
            <a href="javascript:void(0);" class="btn btn-success btn-sm add_points"  data-id="${data.id}" >Add Point</a>
            <a href="javascript:void(0);" class="btn btn-sm btn-secondary point_view_btn"  data-id="${data.id}" >View Points</a>
            
           
            <a href="javascript:void(0);" class="btn btn-info btn-sm edit_highlight_btn" data-id="${data.id}" data-title="${data.title}"  data-heading="${data.heading}" >Edit </a>
            <a href="javascript:void(0);" class="btn btn-danger btn-sm delete_highlight_btn"  data-id="${data.id}" >Delete</a>
            </td>
            <td>${data.title}</td>
            <td>${data.heading}</td>
         
            
          </tr>
          
 
     
      `);
        });

             $(".edit_highlight_btn").click(function(){
                 
                var highlight_id = $(this).attr("data-id");
                var highlight_title = $(this).attr("data-title");
                var highlight_heading = $(this).attr("data-heading");
                $('#edit_highlight_id').val(highlight_id);
                $('#highlight_title').val(highlight_title);
                $('#highlight_heading').val(highlight_heading);

               $('#EdithighlightModal').modal('show'); 
            });
             $(".delete_highlight_btn").click(function(){
                 
                var highlight_id = $(this).attr("data-id");
                $('#delete_highlight_id').val(highlight_id);
         
                
               $('#DeletehighlightModal').modal('show'); 
            });
             $(".add_points").click(function(){
                 
                var add_point_id = $(this).attr("data-id");
                $('#add_point_id').val(add_point_id);
         
                
               $('#AddpointModal').modal('show'); 
            });
            
             $(".point_view_btn").click(function(){
                 
                var highlight_id = $(this).attr("data-id");
                
 var formData = new FormData();
formData.append('highlight_id', highlight_id);


$.ajax({
type: "POST",
url: "{{url('view_points')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
   

 var tbody = $('#pointviewtable tbody');
        tbody.html('');
        result =response. data;
        console.log(result);
        result.forEach(function(data, index) {

          tbody.append(`
          <tr>
            <td>${index + 1}</td>
             <td>
            <a href="javascript:void(0);" class="btn btn-danger btn-sm delete_point_btn"  data-id="${data.id}" >Delete</a>
            
            </td>
            <td>${data.points}</td>
         
           
            
          </tr>
          
 
     
      `);
        });

   $(".delete_point_btn").click(function(){
                 
                var point_id = $(this).attr("data-id");
                $('#delete_point_id').val(point_id);
         
                
               $('#DeletepointModal').modal('show'); 
            });

},error: function(errResponse) {
    
 


}
});

               $('#PointViewModal').modal('show'); 
            });

},error: function(errResponse) {


}
});   
    
}
 $(".hightlightmodal_btn").click(function() {
              $("#hightlightModal").modal('show');

        
  });
  
   $('#highlightform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_hightlight')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_highlights(course_id);
    $('#hightlightModal').modal('hide'); 
    swal("Good job!", "Section Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

   $('#highlighteditform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_hightlight')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_highlights(course_id);
    $('#EdithighlightModal').modal('hide'); 
    swal("Good job!", "Section Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

 $('#deletehighlightform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_highlight')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_highlights(course_id);
    $('#DeletehighlightModal').modal('hide'); 
    swal("Good job!", "Chapter Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

 $('#deletepointform').submit(function(e){

$("#btn_section").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_point')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_highlights(course_id);
    $('#DeletepointModal').modal('hide'); 
     $('#PointViewModal').modal('hide');
    swal("Good job!", "Chapter Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

   $('#pointform').submit(function(e){

$("#btn_section").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_points')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_highlights(course_id);
    $('#AddpointModal').modal('hide'); 
    swal("Good job!", "Point Added  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});


// Delete Curriculam

$(".delete_curriculam").click(function(){
    
    var id= $(this).data('id');
    $('#delete_curriculam_id').val(id);
   $('#DeletecurriculamModal').modal('show'); 
});


    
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
            <button class="btn btn-sm btn-danger delete_lecture" data-id="${data.id}" >Delete Lecture</button>
            <button class="btn btn-sm btn-info edit_lecture" data-id="${data.id}" data-chapter_name="${data.chapter_name}"  >Edit Lecture</button>

        ${data.videos.map(video => `
            <p class="mb-3 p-3" style="border-bottom: 1px solid #ebebeb;">
                <img src="https://img.icons8.com/external-flaticons-flat-flat-icons/30/external-play-sign-web-flaticons-flat-flat-icons.png" />&ensp; ${video.lesson_name}
                <span class="d-flex" style="float: right;"> 
                     <a class="dropdown-item edit_video_btn" data-access_type="${video.access_type}" data-course_description="${video.course_description}" data-duration="${video.duration}" data-video_link="${video.video_link}"  data-lesson_name="${video.lesson_name}"  data-id="${video.id}" href="javascript:void(0);"><i class="bx bx-edit me-1"></i></a>
                    <a class="dropdown-item delete_video_btn" data-id="${video.id}" href="javascript:void(0);"><i class="bx bx-trash me-1"></i></a>
                    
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
      var course_id = $('#course_id').val();
      var chapter_name = $('#chapter_name_first').val();
      
      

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
            $("#addlectureModal").modal('hide');
          var course_id = $('#course_id').val();
          show_all_lecture(course_id);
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
    var course_id=$('#course_id').val();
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
                   var course_id = $('#course_id').val();
               show_all_lecture(course_id);
                   
        

            },
            error: function(errResponse) {
                $("#upload_chapter_btn").prop('disabled', false); // Re-enable the button

                console.log(errResponse); // Log any errors
            }
        });
    });
    
    
    // End Video
    
    
    // Show All Lecture
    
    function show_all_lecture(course_id){
        
       var formData = new FormData();
      formData.append('course_id', course_id);

      $.ajax({
        type: "POST",
        url: "{{ url('show_all_lecture') }}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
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
  
           $(".delete_lecture").click(function() {
       
       var chapter_id =$(this).data('id');
       
      
       $('#delete_chapter_id').val(chapter_id);
      
    
              $("#DeleteLectureModal").modal('show');

        
  }); 
  
           $(".edit_lecture").click(function() {
       
       var chapter_id =$(this).data('id');
       
       var chapter_name =$(this).data('chapter_name');
       
      
       $('#edit_chapter_id').val(chapter_id);
       $('#edit_chapter_name').val(chapter_name);
      
    
              $("#EditLectureModal").modal('show');

        
  }); 
  
           $(".delete_video_btn").click(function() {
       
       var video_id =$(this).data('id');
      
      
       $('#video_id').val(video_id);

    
              $("#DeleteVideoModal").modal('show');

        
  }); 
  
           $(".edit_video_btn").click(function() {
       
       var video_id =$(this).data('id');
       var lesson_name =$(this).data('lesson_name');
       var video_link =$(this).data('video_link');
       var duration =$(this).data('duration');
       var course_description =$(this).data('course_description');

      
       $('#edit_video_id').val(video_id);
       $('#edit_lesson_name').val(lesson_name);
       $('#edit_video_link').val(video_link);
       $('#edit_duration').val(duration);
       $('#edit_course_description').text(course_description);

    
              $("#editTopicModal").modal('show');

        
  }); 
        },
        error: function(errResponse) {
          $("#lectureform_btn").prop('disabled', false);
          console.log(errResponse);
        }
      });
    }
    
    // Delete Lecture
      $('#delete_lecture_form').submit(function(e){



e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_lecture')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_all_lecture(course_id);
    $('#DeleteLectureModal').modal('hide'); 
    swal("Good job!", "Lecture Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

// End Delete Lecture

// Edit Lecture
      $('#edit_lecture_form').submit(function(e){



e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_lecture')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_all_lecture(course_id);
    $('#EditLectureModal').modal('hide'); 
    swal("Good job!", "Lecture Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

// End Edit Lecture 

// Edit Video Chapter
      $('#edit_video_chapter').submit(function(e){



e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_video_chapter')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_all_lecture(course_id);
    $('#editTopicModal').modal('hide'); 
    swal("Good job!", "Lecture Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

// End Edit Video Chapter 

// Delete  Video
      $('#delete_video_form').submit(function(e){



e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('delete_video_topic')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(response)
{
      var course_id = $('#course_id').val();

    show_all_lecture(course_id);
    $('#DeleteVideoModal').modal('hide'); 
    swal("Good job!", "Video Deleted  Successfully", "success");



$("#btn_section").prop('disabled', false);


},error: function(errResponse) {
  swal("Somthing Went Wrong!", "Data not Updated ", "error");
$("#btn_section").prop('disabled', false);


}
});

});

// End Delete Video 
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
<script>window.location = "{{ url('admin/login')}}";</script>    
@endif