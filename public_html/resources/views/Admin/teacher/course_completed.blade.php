@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 


$adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first();
$student_class = DB::table('app_program_student_class')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$student_transfer = DB::table('app_program_enquiry_transfer')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$student_category= DB::table('app_program_affiliate_student_category')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$admission_session= DB::table('app_program_student_session')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$admission_location= DB::table('app_program_student_location')->where('affiliate_id',$teacherlogin->affiliate_id)->get();

$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('created_at', 'desc')
    ->get();
    $enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('created_at', 'desc')
    ->get();
    
$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

$customFields = DB::table('admission_form_field')->where('field_status','=','1')->where('affiliate_id', $teacherlogin->affiliate_id)->get();

@endphp
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
<style>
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
        .add-subject{
    
        margin-bottom: 5px;
        margin-top: 5px;
        
    font-weight: bolder;
    width: 35px;
    border-radius: 50%;
    border: unset;
    float: right;
    background: #039BE5;
    color: white;
    font-size: 22px;
}
.remove-subject{
    
    margin-bottom: 5px;
    font-weight: bolder;
    width: 35px;
    border-radius: 50%;
    border: unset;
    float: right;
    background: #f44336;
    color: white;
    font-size: 22px;
}
 .form-container {
     max-width:650px;
            border: 1px solid #ddd;
            padding: 30px;
         
            background: #fff;
        }
        .form-header img {
            max-width: 100%;
        }
        .form-header, .form-footer {
            text-align: center;
        }
        .form-section {
            margin-bottom: 20px;
        }
        .signature {
            border-bottom: 1px solid #000;
            width: 150px;
        }
   
   td input{
       font-size:11px !important;
   }
   .table td{
       padding:10px !important;
   }

         .custom-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 30px;
  }
  
  .custom-switch input { 
    opacity: 0;
    width: 0;
    height: 0;
  }
  
  .custom-switch-indicator {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: red;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  .custom-switch-indicator:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 0px;
    bottom: 5px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
  }
  
  input:checked + .custom-switch-indicator {
    background-color: #1cc88a;
  }
  
  
  
  input:checked + .custom-switch-indicator:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(26px);
  }
  
  /* Rounded sliders */
  .custom-switch-indicator {
    border-radius: 34px;
  }
  
  .custom-switch-indicator:before {
    border-radius: 50%;
  }
</style>
<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<input type="hidden"  id="institute_name" value="{{$adminlogin->business_name}}"   />

<input type="hidden"  id="institute_phone" value="{{$adminlogin->contact ?? ''}}"   />
 <div class="layout-page">
          <!-- Navbar -->

         

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container flex-grow-1 container-p-y">
<body>
    

        <section class="main" style="">
      
           <!-- Begin Page Content -->
               


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                          <div class="row" style="border-bottom:1px solid #ebebeb;">
         <div class="col-lg-3 p-4 mb-0">
             
             <div class="card" >
  <div class="card-body">
    <h5 class="card-title">Total Student  
</h5><img width="48" height="48" src="https://img.icons8.com/fluency/48/student-female.png" alt="student-female"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" id="total_admission">0</span></p>
  </div>
</div>
         </div>
          <div class="col-lg-3 p-4 mb-0"></div>
          <div class="col-lg-3 p-4 mb-0"></div>
         <div class="col-lg-3 p-4 mb-0" style="text-align: end;">
          <!--<a href="javascript:void(0);"   class="btn btn-primary add_new" >Add New Admission +</a>-->
          
          </div>
<!--         <div class="col-lg-3 p-4 mb-0">-->
             
<!--             <div class="card" >-->

<!--  <div class="card-body">-->
<!--    <h5 class="card-title">Total Fees  </h5>-->
<!--    <p class="card-text"> <img width="48" height="48" src="https://img.icons8.com/external-flaticons-flat-flat-icons/48/external-fees-university-flaticons-flat-flat-icons-2.png" alt="external-fees-university-flaticons-flat-flat-icons-2"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" class="grand_total">0</span>  </p>-->
<!--  </div>-->
<!--</div>-->
<!--         </div>-->
<!--         <div class="col-lg-3 p-4 mb-0">-->
             
<!--             <div class="card" >-->

<!--  <div class="card-body">-->
<!--    <h5 class="card-title">Collected Fees <br></h5>-->
<!--    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/checkmark.png" alt="checkmark"/> &ensp;<span style="  font-size: 20px;font-weight: 600;" class="grand_total_collected_fee">0</span></p>-->
<!--  </div>-->
<!--</div>-->
<!--         </div>-->
<!--         <div class="col-lg-3 p-4 mb-0">-->
             
<!--             <div class="card" >-->

<!--  <div class="card-body">-->
<!--    <h5 class="card-title">Due Fees  </h5>-->
<!--    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/delete-sign.png" alt="delete-sign"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" class="grand_total_due_fee">{{$rejected_enquiry ?? '0'}}</span></p>-->
<!--  </div>-->
<!--</div>-->
<!--         </div>-->
        
    </div>
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                                                                  <div class="col-lg-4 mt-2">
                  <label   class="form-label">Admission Session</label>
                    <select class="form-select" aria-label="Default select example" id="admissionsession">
<option selected disabled>Select</option>
     @foreach($admission_session as $data)
  <option value="{{$data->session_name}}">{{$data->session_name}}</option>
 @endforeach

</select>
              </div>
              
                                                       <div class="col-lg-4 mt-2">
   @if($teacherlogin->affiliate_id == '2977')                                                         
<label class="form-label">Course </label>
@else
<label class="form-label">Class </label>
@endif
                                             <select class="form-select" aria-label="Default select example" id="class_type">
<option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach

</select>

                                         </div>
                                         <div class="col-lg-4 mt-2">
    @if($teacherlogin->affiliate_id == '2977')                                          
<label class="form-label">Batch </label>
@else
<label class="form-label">Section </label>
@endif
                                             <select class="form-select" aria-label="Default select example" id="filtersection">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>

                                         </div>
                                          @if($teacherlogin->affiliate_id == '2834')
                                         <div class="form-group mb-2 col-md-4">
<label class="form-label">Location</label>
<select class="form-control" id="locationsearch" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($admission_location as $data)
  <option value="{{$data->location_name}}">{{$data->location_name}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>

@endif
                                             <div class="col-lg-4 mt-2">
                  <label   class="form-label">Admission Source</label>
                    <select class="form-select" aria-label="Default select example" id="enquirySource">
<option selected disabled>Select</option>
   @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach

</select>
              </div>
              
              <div class="mt-2 col-lg-4">
<label class="form-label">Category</label>
<select class="form-control" id="enquiryCategory" aria-label="Default select example">
     <option selected disabled>Select</option>
    @foreach($student_category as $data)
  <option value="{{$data->category}}">{{$data->category}}</option>
 @endforeach
</select>
</div>

<div class="form-group mt-2 col-lg-4">
<label class="form-label">Gender</label>
<select class="form-control" id="enquiryGender" aria-label="Default select example">
  <option selected disabled>Select</option>
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>
                                             <div class="col-lg-4 mt-2">
                  <label   class="form-label">Transfer To  </label>
                    <select class="form-select" aria-label="Default select example" id="transferto">
<option selected disabled>Select</option>
   @foreach($student_transfer as $data)
  <option value="{{$data->transfer}}">{{$data->transfer}}</option>
 @endforeach

</select>
              </div>
                                     


                                         <div class="col-lg-4 mt-2">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4 mt-2">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         
                                      
                                         

                                         <div class="col-lg-12">
                                            <div class="d-flex mt-2" style="  justify-content: end;">
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>
                                                 <button class="btn " id="searchButton" style="background:#000000;color:#ffffff;" >Search</button>
                                                 
                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Course Completed List  (<span id="total_inq">0</span>)</b>
                                    
    
    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 
                                    <div class="col-lg-8">
                                       <input type="text"  class="form-control mb-2 mt-2 search_data" placeholder="Search Data...."   />  
                                    </div>
                                    <div class="col-lg-4">
                                       
                                            
                                             <a href="javascript:void(0);" class="" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                     
                                       
                                    </div>
                                   
                                </div>
                            <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                         <th style="white-space: pre !important;">Action</th>
                                         <th style="white-space: pre !important;">Details</th>
                                            <th style="white-space: pre !important;">Home Work</th>
                                            <th style="white-space: pre !important;">Fee Setup</th>
                                            <th style="white-space: pre !important;">Admission Date</th>
                                           <th style="white-space: pre !important;">Admission No.</th>
                                           @if($teacherlogin->affiliate_id == '2834')
                                            <th style="white-space: pre !important;">First Name</th>
                                              <th style="white-space: pre !important;">Last Name</th>
                                              
                                              @else
                                             <th style="white-space: pre !important;">Student Name</th>
                                              @endif
                                               <th style="white-space: pre !important;">Roll No.</th>
                                               <th style="white-space: pre !important;">Admission Source</th>
                                               @if($teacherlogin->affiliate_id == '2834')
                                               <th style="white-space: pre !important;">Location</th>
                                               @endif
                                               @if($teacherlogin->affiliate_id == '2977') 
                                                 <th style="white-space: pre !important;">Course</th>
                                                 @else
                                                 <th style="white-space: pre !important;">Class/Course</th>
                                                 @endif
                                                 
                                                 <th style="white-space: pre !important;">Session</th>
                                                   <th style="white-space: pre !important;">Mobile</th>
                                                   
                                                   <th style="white-space: pre !important;">Remarks</th>
                                               
                                               
                                         <th style="white-space: pre !important;">Course Status</th>
                                         <th style="white-space: pre !important;">Login Status</th>
                                         
                                          <th style="white-space: pre !important;">Category </th>
                                          <th style="white-space: pre !important;">Transfer To </th>
                                          <th style="white-space: pre !important;">Upgrade</th>
                                        <th style="white-space: pre !important;">Share On</th>
                                        <!--<th style="white-space: pre !important;">Add To Biometric</th>-->

                                         
                                         <!--<th style="white-space: pre !important;">Admission Form</th>-->
                                       
                                         
                                         
                                          
                                        
                                         
                                        
                                         
                                          
                                       
                                       
                                        
                                       
                                      
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
  

                                      
                                    </tbody>
                                </table>
                                
  <div id="pagination" class="pagination-container mt-2" style="text-align: center;">
    <button id="prev" class="pagination-btn btn-sm btn-primary" disabled>Previous</button>
    <span id="page-info" class="pagination-info"></span>
    <button id="next" class="pagination-btn btn-sm btn-primary">Next</button>
</div>
                            </div>
                        </div>
                    </div>

          
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
          <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Admission Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="add_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission No.</label>
<input class="form-control" type="text" name="admission_no"  title="Number only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Roll No.</label>
<input class="form-control" type="text" name="roll_no"  title="Number only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Source</label>
<select class="form-control" name="source" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Class/Course</label>
<select class="form-control" name="standard" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Section</label>
<select class="form-control" name="section" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
 @if($teacherlogin->affiliate_id == '2834')
<div class="form-group mb-2 col-md-4">
<label class="form-label">Location</label>
<select class="form-control" name="location" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($admission_location as $data)
  <option value="{{$data->location_name}}">{{$data->location_name}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
@endif
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Transfer To</label>
<select class="form-control" name="transfer_name" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($student_transfer as $data)
  <option value="{{$data->transfer}}">{{$data->transfer}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Course/Class Duration
</label>
<input class="form-control"  type="text" name="duration"    placeholder=""/>
<span class="Error"></span>
</div>


@if($teacherlogin->affiliate_id == '2834')
<div class="form-group mb-2 col-md-4">
<label class="form-label">First Name</label>
<input class="form-control"  type="text" name="name"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Last Name</label>
<input class="form-control"  type="text" name="l_name"   required placeholder=""/>
<span class="Error"></span>
</div>
@else


<div class="form-group mb-2 col-md-4">
<label class="form-label">Name</label>
<input class="form-control"  type="text" name="name"   required placeholder=""/>
<span class="Error"></span>
</div>

@endif



<div class="form-group mb-2 col-md-4">
<label class="form-label">D.O.B.</label>
<input class="form-control"  type="date" name="dob"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Gender</label>
<select class="form-control" name="gender" aria-label="Default select example">
    <option selected disabled>Select</option>
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Category</label>
<select class="form-control" name="category" aria-label="Default select example">
   <option selected disabled>Select</option>
    @foreach($student_category as $data)
  <option value="{{$data->category}}">{{$data->category}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Religion</label>
<select class="form-control" name="religion" aria-label="Default select example">
    <option selected disabled>Select</option>
  <option value="Hindu">Hindu</option>
  <option value="Muslim">Muslim</option>
  <option value="Christian">Christian</option>
  <option value="Sikh">Sikh</option>
  <option value="Others">Other</option>
</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mobile</label>
<input class="form-control" type="text" name="phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"    placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Email</label>
<input class="form-control" type="email" name="email"     placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Education Qualification</label>
<input class="form-control" type="text" name="edu_qualification"     placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Blood Group</label>
<input class="form-control" type="text" name="blood_group"     placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Student Photo</label>
<input class="form-control" type="file" accept="image/*,application/pdf"  name="photo"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">ID Proof</label>
<input class="form-control" type="file" accept="image/*,application/pdf"  name="id_proof"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Address Proof</label>
<input class="form-control" type="file" accept="image/*,application/pdf"  name="address_proof"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Date</label>
<input class="form-control" type="date" name="admission_date"     placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Session</label>
<select class="form-control" name="session_name" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($admission_session as $data)
  <option value="{{$data->session_name}}">{{$data->session_name}}</option>
 @endforeach
 </select>
 <span class="Error"></span>
</div>

@if($teacherlogin->affiliate_id == '2834')
<div class="form-group mb-2 col-md-6">
<label class="form-label">City </label>
<input class="form-control" type="text"   name="city"      />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">State </label>
<input class="form-control" type="text"   name="state"      />
<span class="Error"></span> 
</div>
@endif
<div class="form-group mb-2 col-md-12">
<label class="form-label">Address</label>
<textarea class="form-control"  name="address"     ></textarea>
<span class="Error"></span>
</div>

@if(!empty($customFields) && count($customFields) > 0)
  <div class="form-group mb-2 col-md-12">
       <h5>Custom Fields</h5>
  </div>

  @foreach($customFields as $field)
    <div class="form-group mb-2 col-md-4">
      <label>{{ $field->field_name }}</label>
      <input type="text" name="custom_fields[{{ $field->id }}]" class="form-control" />
    </div>
  @endforeach
@endif


<div class="form-group mb-2 col-md-12">
       <h1 class="modal-title fs-5" id="staticBackdropLabel">Student Fee Details </h1>

    </div>
    
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Grand Total Fee</label>
<input class="form-control g_total_fee" type="text" name="g_total_fee"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"   placeholder=""/>
<span class="Error"></span>
</div>
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Applicable Discount</label>
<input class="form-control discount" type="text" name="discount"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"   placeholder=""/>
<span class="Error"></span>
</div>
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Net Total Fee</label>
<input class="form-control total_fee" type="text" name="total_fee"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"   placeholder=""/>
<span class="Error"></span>
</div>
@if($teacherlogin->affiliate_id == '2823')

<div class="form-group mb-2 col-md-6">
<label class="form-label">Transport Fee</label>
<input class="form-control" type="text" name="transport_fee"    minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"     placeholder=""/>
<span class="Error"></span>
</div>

@endif

    @if($teacherlogin->affiliate_id == 2264)
<div class="form-group mb-2 col-md-12">
       <h1 class="modal-title fs-5" id="staticBackdropLabel">Adhar & Other Details </h1>

    </div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Student Adhar No.</label>
<input class="form-control" type="text" name="student_adhar_no"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father Adhar No.</label>
<input class="form-control" type="text" name="father_adhar_no"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mother Adhar No.</label>
<input class="form-control" type="text" name="mother_adhar_no"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-3">
<label class="form-label">Family ID</label>
<input class="form-control" type="text" name="family_id"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">SRN No.</label>
<input class="form-control" type="text" name="srn_no"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>

    
    @endif
    
  

<div class="form-group mb-2 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Parent Details</h3>
    </div>
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Name</label>
<input class="form-control"  type="text" name="father_name"    placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Mobile</label>
<input class="form-control" type="text" name="father_phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Occupation</label>
<input class="form-control" type="text" name="father_occuption"     placeholder=""/>
<span class="Error"></span>
</div>
    <div class="form-group mb-2 col-md-6">
<label class="form-label">Mother's Name</label>
<input class="form-control"  type="text" name="mother_name"    placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-6">
<label class="form-label">Mother's Mobile</label>
<input class="form-control" type="text" name="mother_phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"    placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12 ">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Login Credential</h3>
    </div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Login E-mail</label>
<input class="form-control"  type="text" name="login_email"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Login Password</label>
<input class="form-control"  type="text" name="login_password"    placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>
 <!--Add Modal -->


<!--Edit Modal-->
<div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Admission Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="edit_form">

@csrf
<input type="hidden" name="id" id="id" value="">
<input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission No.</label>
<input class="form-control" type="text" name="admission_no" id="admission_no"  title="Number only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Roll No.</label>
<input class="form-control" type="text" name="roll_no" id="roll_no"  title="Number only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Source</label>
<select class="form-control" name="source" id="source" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Class/Course</label>
<select class="form-control" name="standard" id="standard" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Section</label>
<select class="form-control" name="section" id="section" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
 @if($teacherlogin->affiliate_id == '2834')
<div class="form-group mb-2 col-md-4">
<label class="form-label">Location</label>
<select class="form-control" name="location" id="location" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($admission_location as $data)
  <option value="{{$data->location_name}}">{{$data->location_name}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
@endif
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Transfer To</label>
<select class="form-control" name="transfer_name" id="transfer_name" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($student_transfer as $data)
  <option value="{{$data->transfer}}">{{$data->transfer}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Course/Class Duration
</label>
<input class="form-control"  type="text" name="duration" id="duration"   placeholder=""/>
<span class="Error"></span>
</div>


@if($teacherlogin->affiliate_id == '2834')
<div class="form-group mb-2 col-md-4">
<label class="form-label">First Name</label>
<input class="form-control"  type="text" name="name" id="f_name"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Last Name</label>
<input class="form-control"  type="text" name="l_name" id="l_name"   required placeholder=""/>
<span class="Error"></span>
</div>
@else
<div class="form-group mb-2 col-md-4">
<label class="form-label">Name</label>
<input class="form-control"  type="text" name="name" id="f_name"   required placeholder=""/>
<span class="Error"></span>
</div>

@endif



<div class="form-group mb-2 col-md-4">
<label class="form-label">D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Gender</label>
<select class="form-control" name="gender" id="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Category</label>
<select class="form-control" name="category" id="category" aria-label="Default select example">
     <option value="Prefer not to say">Prefer not to say</option>
    @foreach($student_category as $data)
  <option value="{{$data->category}}">{{$data->category}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Religion</label>
<select class="form-control" name="religion" id="religion" aria-label="Default select example">
  <option value="Prefer not to say">Prefer not to say</option>
  <option value="Hindu">Hindu</option>
  <option value="Muslim">Muslim</option>
  <option value="Christian">Christian</option>
  <option value="Sikh">Sikh</option>
  <option value="Others">Others</option>
</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mobile</label>
<input class="form-control" type="text" name="phone" id="phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Email</label>
<input class="form-control" type="email" name="email" id="email"     placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4"> 
<label class="form-label">Education Qualification</label>
<input class="form-control" type="text" name="edu_qualification"   id="edu_qualification"  placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Blood Group</label>
<input class="form-control" type="text" name="blood_group"  id="blood_group"     placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Date</label>
<input class="form-control" type="date" name="admission_date" id="admission_date"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Session</label>
<select class="form-control" name="session_name" id="session_name" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($admission_session as $data)
  <option value="{{$data->session_name}}">{{$data->session_name}}</option>
 @endforeach
 </select>
 <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Student Photo</label><br>
<img src="" class="mb-2" id="photo"  height="100"  />
<input class="form-control" type="file"  accept="image/*,application/pdf"  name="photo" />
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">ID Proof</label><br>
<img class="mb-2"  src=""   id="id_proof"  height="100"  />
<input class="form-control" type="file" accept="image/*,application/pdf"   name="id_proof"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Address Proof</label><br>
<img class="mb-2" src=""   id="address_proof"  height="100"  />
<input class="form-control" type="file" accept="image/*,application/pdf"  name="address_proof"     />
<span class="Error"></span> 
</div>


@if($teacherlogin->affiliate_id == '2834')
<div class="form-group mb-2 col-md-6">
<label class="form-label">City </label>
<input class="form-control" type="text"   name="city" id="city"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">State </label>
<input class="form-control" type="text"   name="state" id="state"     />
<span class="Error"></span> 
</div>
@endif
<div class="form-group mb-2 col-md-12">
<label class="form-label">Address</label>
<textarea class="form-control"  name="address"  id="address"   required ></textarea>
<span class="Error"></span>
</div>



<div class="form-group mt-3 mb-2 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Parent Details</h3>
    </div>
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Name</label>
<input class="form-control"  type="text" name="father_name" id="father_name"    placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Mobile</label>
<input class="form-control" type="text" name="father_phone" id="father_phone"   pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" title="Exact 10 Digits"  minlength="10" maxlength="10"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Occupation</label>
<input class="form-control" type="text" name="father_occuption"  id="father_occuption"   placeholder=""/>
<span class="Error"></span>
</div>
    <div class="form-group mb-2 col-md-6">
<label class="form-label">Mother's Name</label>
<input class="form-control"  type="text" name="mother_name" id="mother_name"    placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-6">
<label class="form-label">Mother's Mobile</label>
<input class="form-control" type="text" name="mother_phone" id="mother_phone"  pattern="[0-9]{10}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" title="Exact 10 Digits"  minlength="10" maxlength="10"     placeholder=""/>
<span class="Error"></span>
</div>


    @if($teacherlogin->affiliate_id == 2264)
<div class="form-group mb-2 col-md-12">
       <h1 class="modal-title fs-5" id="staticBackdropLabel">Adhar & Other Details </h1>

    </div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Student Adhar No.</label>
<input class="form-control" type="text" name="student_adhar_no"  id="student_adhar_no" minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father Adhar No.</label>
<input class="form-control" type="text" name="father_adhar_no" id="father_adhar_no"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mother Adhar No.</label>
<input class="form-control" type="text" name="mother_adhar_no" id="mother_adhar_no"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-3">
<label class="form-label">Family ID</label>
<input class="form-control" type="text" name="family_id" id="family_id"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">SRN No.</label>
<input class="form-control" type="text" name="srn_no" id="srn_no"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="12"   placeholder=""/>
<span class="Error"></span>
</div>

    
    @endif
    
    @if(!empty($customFields) && count($customFields) > 0)
  <div class="form-group mb-2 col-md-12">
       <h5>Custom Fields</h5>
  </div>

  @foreach($customFields as $field)
    <div class="form-group mb-2 col-md-4">
      <label>{{ $field->field_name }}</label>
      <input type="text" name="custom_fields[{{ $field->id }}]" id="custom_fields[{{ $field->id }}]" class="form-control" />
    </div>
  @endforeach
@endif

<div class="form-group mt-3 mb-2 col-md-12">
      <h1 class="modal-title fs-5" id="staticBackdropLabel">Student Fee Details </h1>

    </div>

     <div class="form-group mb-2 col-md-4">
<label class="form-label">Grand Total Fee</label>
<input class="form-control g_total_fee" type="text" name="g_total_fee" id="g_total_fee" minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"   placeholder=""/>
<span class="Error"></span>
</div>
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Applicable Discount</label>
<input class="form-control discount" type="text" name="discount" id="discount"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"   placeholder=""/>
<span class="Error"></span>
</div>  
<div class="form-group mb-2 col-md-4">
<label class="form-label">Net Total Fee</label>
<input class="form-control total_fee" type="text" name="total_fee"  id="total_fee"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"     placeholder=""/>
<span class="Error"></span>
</div>
@if($teacherlogin->affiliate_id == '2823')
<div class="form-group mb-2 col-md-6">
<label class="form-label">Transport Fee</label>
<input class="form-control" type="text" name="transport_fee"  id="transport_fee"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"     placeholder=""/>
<span class="Error"></span>
</div>

@endif

<div class="form-group mb-2 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Login Credential</h3>
    </div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Login E-mail</label> 
<input class="form-control"  type="text" name="login_email" id="login_email"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Login Password</label>
<input class="form-control"  type="text" name="login_password"  id="login_password"   placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Submit Now</button>
</div>
</div>
</form>
</div>
</div>
</div>

</div>
</div>
</div>

<!--Edit Modal-->



 <!--Delete Modal-->
 <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
                <form method="POST" id="delete_yes">

      <div class="modal-body">
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove" >Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->
 
 <!--Delete Modal-->
 <div class="modal fade" id="remarkModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Remark  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div> 
                <form method="POST" id="remark_form" action="javascript:void(0);">

      <div class="modal-body">
              @csrf
              
                   <input type="hidden" name="id" id="remark_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
          
          <div class="form-group mb-2 col-md-12">
<label class="form-label">Remarks</label> 
<textarea class="form-control"  type="text" name="student_remarks" id="student_remarks"  row="2"  reguired ></textarea>
<span class="Error"></span>
</div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="btn_remark" >Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->
 
 <!--// Fee Set Modal-->
     <!-- Modal -->
<div class="modal fade" id="FeesetModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Set-up Fee Schedule</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <fieledset>
    <form id="feeset_form" method="POST" action="javascript:void(0);">
        <input type="hidden" name="student_id"  id="fee_admission_id"  value=""  />
        <input type="hidden" name="affiliate_id"  value="{{$teacherlogin->affiliate_id}}"  />
        <input type="hidden" name="total_fee" id="total_fee"  value=""  />
    <div class="col-sm-12">
  <div id="subject-container">
    <div class="row subject">
   
    
      <div class="col-sm-6">
           <div class="mb-2">
        <label class="form-label">Transaction Amount</label>
       
        <input class="form-control transaction-amount" type="text"  name="transaction_amount[]" placeholder="Transaction Amount">
      </div>
      </div>
    
      <div class="col-sm-6">
           <div class="mb-2">
        <label class="form-label">Date</label>
       
        <input class="form-control" type="date" name="transaction_date[]" required >
      </div>
      </div>
    </div>
  </div>
   <button class="add-subject" type="button" style="float: right;">&#x002B;</button>
</div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</fieledset>
      </div>
    
    </div>
  </div>
</div>
  
 <!--// Fee Set Modal-->
 


 
 <!--Upgrade Modal -->
 
 <!-- Modal -->
<div class="modal fade" id="upgradeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Upgrade Now</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="upgrade_form" action="javascript:void(0);" method="Post">
            <input type="hidden" name="affiliate_id"  value="{{$teacherlogin->affiliate_id ?? ''}}">
            <input type="hidden" name="id" id="upgrade_id"  value="{{$teacherlogin->affiliate_id ?? ''}}">

       <div class="row">
           
           <div class="form-group mb-2 col-md-4">
<label class="form-label">Admission No.</label>
<input class="form-control" type="text" name="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Roll No.</label>
<input class="form-control" type="text" name="roll_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Session</label>
<select class="form-control" name="session_name"  aria-label="Default select example">
    @foreach($admission_session as $data)
  <option value="{{$data->session_name}}">{{$data->session_name}}</option>
 @endforeach
 </select>
 <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Class/Course(Subject)</label>
<select class="form-control" name="standard" aria-label="Default select example">
    @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Section</label>
<select class="form-control" name="section" aria-label="Default select example">
    @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Course/Class Duration
</label>
<input class="form-control"  type="text" name="duration"   required placeholder=""/>
<span class="Error"></span>
</div>

    
<div class="form-group mb-2 col-md-6">
<label class="form-label">Total Fee</label>
<input class="form-control" type="text" name="total_fee"      required placeholder=""/>
<span class="Error"></span>
</div>
       </div>

  <button type="submit" class="btn btn-primary" id="btn_upgrade">Submit</button>
</form>
      </div>
     
    </div>
  </div>
</div>
 
 <!--Upgrade Modal -->
    </section>
    
    

      <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <script>
    var page = 1;
var currentPage = 1;
var pageSize = 10;
var totalRecords =0;
var source = '';
var session_name = '';
var fromDate = '';
var transferto = '';
var toDate = '';
var class_type = '';
var locationsearch='';
var category ='';
var gender ='';
var section = '';
var searchKeyword = '';
     let plan = $('#plan').val();
       // Ensure jsPDF and autoTable are available in the global scope
        const { jsPDF } = window.jspdf;
       currentPage = 1;
$(document).ready(function() {
    

   let debounceTimeout;
$('.search_data').keyup(function() {
    clearTimeout(debounceTimeout);
    debounceTimeout = setTimeout(function() {
         searchKeyword = $('.search_data').val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
    fetchData(currentPage, searchKeyword, source, fromDate, toDate, class_type, section, session_name,transferto,category,gender);
        } else {
            fetchData(currentPage);
        }
    }, 300); // Debounce delay
});

// Search button handler
$('#searchButton').on('click', function() {
    // Update filter values when a new search is made
    source = $('#enquirySource').val();
    session_name = $('#admissionsession').val();
    fromDate = $('#enquiryFromDate').val();
    toDate = $('#enquiryToDate').val();
    class_type = $('#class_type').val();
    transferto = $('#transferto').val();
    category = $('#enquiryCategory').val();
    gender = $('#enquiryGender').val();
    section = $('#filtersection').val();
    locationsearch = $('#locationsearch').val();
    searchKeyword = $('.search_data').val();

    currentPage = 1; // Reset to first page when new search is made
    fetchData(currentPage, searchKeyword, source, fromDate, toDate, class_type, section,locationsearch, session_name,transferto,category,gender);
});
    $('#resetButton').on('click', function() {
    // Reset form fields
    $('#enquirySource').val('Select');
    $('#transferto').val('Select');
    $('#admissionsession').val('Select');
    $('#enquiryFromDate').val('Select');
    $('#enquiryToDate').val('Select');
    $('#enquiryCategory').val('Select');
    $('#enquiryGender').val('Select');
    $('#class_type').val('Select');
    $('#locationsearch').val('Select');
    $('#filtersection').val('Select');
    $('.search_data').val('');

    // Reset global variables
    source = '';
    session_name = '';
    fromDate = '';
    toDate = '';
    class_type = '';
    transferto = '';
    category = '';
    gender = '';
    section = '';
    locationsearch ='';
    searchKeyword = '';

    currentPage = 1; // Reset to first page on reset
    fetchData(currentPage); // Fetch data with reset filters
});


    fetchData(); // Initial load
});


function fetchData(page = 1, search = '', source = '', fromDate = '', toDate = '', class_type = '',section='',locationsearch='',session_name='',transferto='',category='',gender='') {
    var affiliate_id = $("#affiliate_id").val();
    var search_data = search || $("#search_data").val();

    $.ajax({
        url: "{{ url('partner/view_course_completed_api') }}",
        type: 'POST',
        data: {
            affiliate_id: affiliate_id,
            search: search_data,
            page: page,
            size:pageSize,
            source: source,
            from_date: fromDate,
            to_date: toDate,
            class_type: class_type,
            section:section,
            session_name:session_name,
            location:locationsearch,
            category:category,
            gender:gender,
            transferto:transferto
        },
        success: function(response) {
            var tbody = $('#myTable_enq tbody');
            var totalEntries = response.total;
            var perPage = response.per_page;
            var currentPage = response.current_page;
            var result = response.data;

            // Update total entries and admission count
            $('#total_inq, #total_admission').text(totalEntries);

            // Clear the table body
            tbody.empty();

            // Use a single large HTML string to reduce DOM manipulation
            var rows = result.map(function(data, index) {
                let serialNumber = totalEntries - (index + (currentPage - 1) * perPage);
                let status = data.status;
                let button_status = {
                    'Done': '<button class="btn btn-sm btn-success" style="width: -webkit-fill-available;">Done</button>',
                    'Active': '<button class="btn btn-sm btn-warning" style="width: -webkit-fill-available;">Active</button>',
                    'Inactive': '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Inactive</button>'
                }[status] || '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Rejected</button>';

                let fee_setup = (data.fee_set == '0') 
                    ? `<a href="javascript:void(0);" class="btn btn-info btn-sm fee_set" data-id="${data.id}" data-total_fee="${data.total_fee}">Fee Setup</a>`
                    : `<a href="javascript:void(0);" class="btn btn-sm btn-secondary">Fee Setup</a>`;
                let remark_button ='';
               
                    
                    remark_button =` <td class="text-center"><a href="javascript:void(0);" data-id="${data.id}" data-student_remarks="${data.student_remarks}" style="white-space:nowrap;" class="btn btn-sm btn-info add_remark">
                                Add Remark +
                            </a></td>`;
             
                
                let roll_no = data.roll_no || 'Not Updated';
                let admission_no = data.admission_no || 'Not Updated';
                let standard = data.standard || 'Not Updated';
                let transfer_name = data.transfer_name || 'Not Updated';
                var affiliate_id = $('#affiliate_id').val();
                
                   let new_admission_date = data.admission_date 
    ? new Date(data.admission_date).toLocaleDateString('en-GB').replace(/\//g, '-') 
    : 'Not Available';
    
    let show_location ='';
    let show_names ='';
    
    if(affiliate_id == '2834'){
        
        show_location =`<td><span>${data.location ?? '-'}</span></td>`;
    }
    
    if(affiliate_id == '2834'){
        
        show_names =`<td><span>${data.name ?? '-'}</span></td><td><span>${data.l_name ?? '-'}</span></td>`;
    }else{
        
        show_names =`<td><span>${data.name ?? '-'}</span></td>`;
    }
    
const limitDate = new Date('2025-11-22T00:00:00'); // cutoff date
limitDate.setHours(0,0,0,0); // normalize time

const rowDate = new Date(data.created_at);
console.log(rowDate);
rowDate.setHours(0,0,0,0); // normalize time

const isEnabled = rowDate >= limitDate;

const btnClass = isEnabled ? '' : 'disabled';
const hrefValue = isEnabled ? `/sites/${data.id}/fee-setup` : 'javascript:void(0);';

// Use in your row template
const feerow = `
        <a class="btn btn-sm btn-dark ${btnClass}" href="${hrefValue}">
            Fee Setup
        </a>
   
`;




                return `
                    <tr>
                        <td>${serialNumber}</td>
                        <td class="d-flex" style="gap:5px;">
                             <a href="javascript:void(0);" data-state="${data.state}" data-city="${data.city}" data-l_name="${data.l_name}" data-location="${data.location}" data-discount="${data.g_total_fee}" data-g_total_fee="${data.g_total_fee}" data-transport_fee="${data.transport_fee}"  data-apar_id="${data.apar_id}" data-pen_no="${data.pen_no}" data-srn_no="${data.srn_no}" data-family_id="${data.family_id}" data-mother_adhar_no="${data.mother_adhar_no}" data-father_adhar_no="${data.father_adhar_no}" data-student_adhar_no="${data.student_adhar_no}" data-transfer_name="${data.transfer_name}" data-session_name="${data.session_name}" data-source="${data.source}" data-login_password="${data.login_password}"  data-login_email="${data.login_email}" data-id_proof="${data.id_proof}" data-address_proof="${data.address_proof}"   data-domicile="${data.domicile}" data-edu_qualification="${data.edu_qualification}" data-duration="${data.duration}"  data-blood_group="${data.blood_group}" data-father_occuption="${data.father_occuption}" data-id="${data.id}" data-photo="${data.photo}" data-admission_date="${data.admission_date}" data-section="${data.section}" data-address="${data.address}" data-admission_no="${data.admission_no}" data-roll_no="${data.roll_no}" data-name="${data.name}" data-standard="${data.standard}"
                                    data-dob="${data.dob}" data-father_name="${data.father_name}" data-father_phone="${data.father_phone}" data-mother_name="${data.mother_name}" data-mother_phone="${data.mother_phone}" data-religion="${data.religion}" data-email="${data.email}" data-phone="${data.phone}" data-subject_name="${data.subject_name}" data-total_fee="${data.total_fee}" data-gender="${data.gender}" data-category="${data.category}" class="edit">
                                    <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                                </a>
                            <a href="javascript:void(0);" class="delete" data-id="${data.id}">
                                <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/> 
                            </a>
                        </td>
                          <td class="text-center">
                            <a href="{{ url('digitalclass/${data.id}/staff/student-details') }}">
                                <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                            </a>
                        </td>
                            <td class="text-center">
                            <a href="{{ url('sites/${data.id}/home/work') }}" class="btn btn-sm btn-primary">
                                Home Work
                            </a>
                        </td>
                        <td class="text-center" >
                               ${feerow}
                            </td>
                        <td style="white-space:nowrap;">${new_admission_date}</td>
                        <td style="white-space:nowrap;">${admission_no}</td> 
                         ${show_names}
                          <td style="white-space:nowrap;">${roll_no}</td>
                          <td style="white-space:nowrap;">${data.source}</td>
                           ${show_location}
                           <td style="white-space:nowrap;">${standard}</td>
                          
                            <td style="white-space:nowrap;">${data.session_name ?? ''}</td>
                            <td style="white-space:nowrap;">${data.phone}</td>
                            
                           ${remark_button}
                       
                       
                       <td class="text-center">
                            <label class="custom-switch">
                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input courseStatusSwitch" value="${data.id}" ${data.course_status == 1 ? 'checked' : ''}>
                                <span class="custom-switch-indicator"></span>
                            </label>
                        </td>
                        
                        <td class="text-center">
                            <label class="custom-switch">
                                <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="${data.id}" ${data.login_status == 1 ? 'checked' : ''}>
                                <span class="custom-switch-indicator"></span>
                            </label>
                        </td>
                        
                         <td style="white-space:nowrap;">${data.category ?? ''}</td>
                         <td style="white-space:nowrap;">${transfer_name}</td>
                        
                          <td class="text-center">
                            <a href="javascript:void(0)" class="btn btn-sm btn-primary uprade_btn" data-fee_due="${data.dueFee}" data-id="${data.id}">Upgrade</a>
                        </td>
                        <td class="text-center" title="Share On Whatsapp"><a href="javascript:void(0);" class="share_to_whatsapp" data-phone="${data.phone}" data-name="${data.name}" data-course="${data.standard}"><img width="24" height="24" src="https://img.icons8.com/color/24/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>

                       
                        
                        
                       
                     
                        
                       
                       
                       
                        
                    </tr>
                `;
            }).join('');

            tbody.html(rows);
            
           updatePagination(page, totalEntries);



                  const fields = [
  "id", "admission_no", "admission_date", "roll_no", "standard", "section", "name", "dob", "gender", "email", "category", "address", "phone", "subject_name", "total_fee", "mother_name", "mother_phone", "father_phone", "father_name", "photo", "blood_group", "edu_qualification", "duration", "father_occuption", "religion", "domicile", "id_proof", "address_proof", "login_email", "login_password", "source", "session_name", "transfer_name", "student_adhar_no", "father_adhar_no", "mother_adhar_no", "family_id", "srn_no", "pen_no", "apar_id", "transport_fee", "g_total_fee", "location", "l_name", "state", "city"
];

$('.edit').on('click', function(e) {
    
    // Custom Fields
    var admissionId = $(this).data('id');
    
     $.ajax({
    url: '/get-admission-details/' + admissionId,
    method: 'GET',
    dataType: 'json',
    success: function(response) {
      // Populate standard fields
      $('#name').val(response.name);
      // ...other fields...

      // Populate custom fields
      let customFields = response.custom_fields; // Should be object {field_id: value}
      for (const [fieldId, value] of Object.entries(customFields)) {
        $(`input[name='custom_fields[${fieldId}]']`).val(value);
      }

    },
    error: function() {
        
    }
  });
    
    // Custom Fields
    
  fields.forEach(function(field) {
    var value = $(e.currentTarget).attr("data-" + field);
    if (value !== null && value !== 'null' && value !== undefined) {
      if(field === "photo" || field === "id_proof" || field === "address_proof") {
        $('#' + field).attr('src', value);
      } else {
        $('#' + field).val(value);
      }
    } else {
      if(field === "photo" || field === "id_proof" || field === "address_proof") {
        $('#' + field).attr('src', '');
      } else {
        $('#' + field).val('');
      }
    }
  });

  var discount = ($(e.currentTarget).attr("data-g_total_fee") || 0) - ($(e.currentTarget).attr("data-total_fee") || 0);
  $('#discount').val(discount);

  if (plan == 'Premium') {
    $('#edit_modal').modal('show');
  } else {
    $('#getpremiummodal').modal('show');
  }
});



                // Update Call Logs
                $('.edit').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    var admission_no = $(this).attr("data-admission_no");
                    var admission_date = $(this).attr("data-admission_date");
                    var roll_no = $(this).attr("data-roll_no");
                    var standard = $(this).attr("data-standard");
                    var section = $(this).attr("data-section");
                    var name = $(this).attr("data-name");
                    var dob = $(this).attr("data-dob");
                    var gender = $(this).attr("data-gender");
                    var email = $(this).attr("data-email");
                    var category = $(this).attr("data-category");
                    var address = $(this).attr("data-address");
                    var phone = $(this).attr("data-phone");
                    var subject_name = $(this).attr("data-subject_name");
                    var total_fee = $(this).attr("data-total_fee");
                    var mother_name = $(this).attr("data-mother_name");
                    var mother_phone = $(this).attr("data-mother_phone");
                    var father_phone = $(this).attr("data-father_phone");
                    var father_name = $(this).attr("data-father_name");
                    var photo = $(this).attr("data-photo");
                    var blood_group = $(this).attr("data-blood_group");
                    var edu_qualification = $(this).attr("data-edu_qualification");
                    var duration = $(this).attr("data-duration");
                    var father_occuption = $(this).attr("data-father_occuption");
                    var religion = $(this).attr("data-religion");
                    var domicile = $(this).attr("data-domicile");
                    var id_proof = $(this).attr("data-id_proof");
                    var address_proof = $(this).attr("data-address_proof");
                    var login_email = $(this).attr("data-login_email");
                    var login_password = $(this).attr("data-login_password");
                    var source = $(this).attr("data-source");
                    var session_name = $(this).attr("data-session_name");
                    var transfer_name = $(this).attr("data-transfer_name");
                    var student_adhar_no = $(this).attr("data-student_adhar_no");
                    var father_adhar_no = $(this).attr("data-father_adhar_no");
                    var mother_adhar_no = $(this).attr("data-mother_adhar_no");
                    var family_id = $(this).attr("data-family_id");
                    var srn_no = $(this).attr("data-srn_no");
                    var pen_no = $(this).attr("data-pen_no");
                    var apar_id = $(this).attr("data-apar_id");
                    var transport_fee = $(this).attr("data-transport_fee");
                    var g_total_fee = $(this).attr("data-g_total_fee");
                    var location = $(this).attr("data-location");
                    var l_name = $(this).attr("data-l_name");
                    var state = $(this).attr("data-state");
                    var city = $(this).attr("data-city");
                    var discount = g_total_fee - total_fee;
                    
            
                    $('#id').val(id);
                    
                      if (admission_no !== null && admission_no !== 'null') {
                       
                     $('#admission_no').val(admission_no);
                   
                     }else{
                         $('#admission_no').val('');
                         
                     }
                      if (roll_no !== null && roll_no !== 'null') {
                       
                     $('#roll_no').val(roll_no);
                   
                     }else{
                         
                         $('#roll_no').val('');
                         
                     }
                   
                  $('#edu_qualification').val(edu_qualification && edu_qualification !== 'null' ? edu_qualification : '');
                  $('#dob').val(dob && dob !== 'null' ? dob : '');
                  $('#blood_group').val(blood_group && blood_group !== 'null' ? blood_group : '');
                  $('#father_name').val(father_name && father_name !== 'null' ? father_name : '');
                  $('#father_phone').val(father_phone && father_phone !== 'null' ? father_phone : '');
                  $('#father_occuption').val(father_occuption && father_occuption !== 'null' ? father_occuption : '');
                  $('#mother_name').val(mother_name && mother_name !== 'null' ? mother_name : '');
                  $('#mother_phone').val(mother_phone && mother_phone !== 'null' ? mother_phone : '');
                  $('#domicile').val(domicile && domicile !== 'null' ? domicile : '');
                  $('#total_fee').val(total_fee && total_fee !== 'null' ? total_fee : '');
                  $('#login_email').val(login_email && login_email !== 'null' ? login_email : '');
                  $('#login_password').val(login_password && login_password !== 'null' ? login_password : '');
                  $('#student_adhar_no').val(student_adhar_no && student_adhar_no !== 'null' ? student_adhar_no : '');
                  $('#father_adhar_no').val(father_adhar_no && father_adhar_no !== 'null' ? father_adhar_no : '');
                  $('#mother_adhar_no').val(mother_adhar_no && mother_adhar_no !== 'null' ? mother_adhar_no : '');
                  $('#family_id').val(family_id && family_id !== 'null' ? family_id : '');
                  $('#srn_no').val(srn_no && srn_no !== 'null' ? srn_no : '');
                  $('#pen_no').val(pen_no && pen_no !== 'null' ? pen_no : '');
                  $('#apar_id').val(apar_id && apar_id !== 'null' ? apar_id : '');
                  $('#transport_fee').val(transport_fee && transport_fee !== 'null' ? transport_fee : '');
                  $('#g_total_fee').val(g_total_fee && g_total_fee !== 'null' ? g_total_fee : '');
                  $('#discount').val(discount && discount !== 'null' ? discount : '');
                  $('#section').val(section && section !== 'null' ? section : '');
                  $('#duration').val(duration && duration !== 'null' ? duration : '');
                  $('#location').val(location && location !== 'null' ? location : '');
                  $('#l_name').val(l_name && l_name !== 'null' ? l_name : '');
                  $('#city').val(city && city !== 'null' ? city : '');
                  $('#state').val(state && state !== 'null' ? state : '');


                    $('#admission_date').val(admission_date);

                    $('#f_name').val(name);
                    $('#standard').val(standard);
                    $('#gender').val(gender);
                    $('#category').val(category);
                     $('#address').val(address && address !== 'null' ? address : '');
                     $('#phone').val(phone && phone !== 'null' ? phone : '');
                     $('#email').val(email && email !== 'null' ? email : '');
                    $('#subject_name').val(subject_name);
                    $('#photo').attr('src', photo);
                    $('#id_proof').attr('src', id_proof);
                    $('#address_proof').attr('src', address_proof);

                    
                    $('#religion').val(religion);
                    $('#source').val(source);
                    $('#session_name').val(session_name);
                    $('#transfer_name').val(transfer_name);

                    if (plan == 'Premium') {
                        $('#edit_modal').modal('show');
                    } else {
                        $('#getpremiummodal').modal('show');
                    }
                });

                // Delete
                $('.delete').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    $('#deleted_id').val(id);

                    if (plan == 'Premium') {
                        $('#deleteModal').modal('show');
                    } else {
                        $('#getpremiummodal').modal('show');
                    }
                });
                
                // Remarks
                $('.add_remark').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    var student_remarks = $(this).attr("data-student_remarks");
                    $('#remark_id').val(id);
        
                      $('#student_remarks').val(student_remarks && student_remarks !== 'null' ? student_remarks : '');

                    if (plan == 'Premium') {
                        $('#remarkModal').modal('show');
                    } else {
                        $('#getpremiummodal').modal('show');
                    }
                });
                // Upgrade 
                
                $('.uprade_btn').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    var fee_due = $(this).attr("data-fee_due");
                    $('#upgrade_id').val(id);

                    if (plan == 'Premium') {
                        
                      
                        $('#upgradeModal').modal('show');
                       
                    } else {
                        $('#getpremiummodal').modal('show');
                    }
                });

                // Fee Set
                $('.fee_set').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    var total_fee = $(this).attr("data-total_fee");

                    $('#fee_admission_id').val(id);
                    $('#total_fee').val(total_fee);

                    $('#FeesetModal').modal('show');
                });
                
           
                // login status student
                $('.StatusSwitch').change(function() {
            var isChecked = $(this).is(':checked');
            var switchLabel = this.value;
            var checkedVal = isChecked ? 1 : 0;

            var formData = new FormData();
            formData.append('id', switchLabel);
            formData.append('status', checkedVal);

            $.ajax({
                type: "POST",
                url: "{{url('login_student_status')}}",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                encode: true,
                success: function() {
                    swal("Status Updated Successfully", " ", "success");
                    fetchData(currentPage);
                }
            });
        });
        
                // course status student
                $('.courseStatusSwitch').change(function() {
            var isChecked = $(this).is(':checked');
            var switchLabel = this.value;
            var checkedVal = isChecked ? 1 : 0;

            var formData = new FormData();
            formData.append('id', switchLabel);
            formData.append('status', checkedVal);

            $.ajax({
                type: "POST",
                url: "{{url('course_student_status')}}",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                encode: true,
                success: function() {
                    swal("Course Status Updated Successfully", " ", "success");
                    fetchData(currentPage);
                }
            });
        });
        
                $('.biometric_btn').click(function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
          

            var formData = new FormData();
            formData.append('id', id);
            formData.append('name', name);

            $.ajax({
                type: "POST",
                url: "{{url('add_to_biometric')}}",
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                encode: true,
                success: function() {
                    swal("Added  Successfully", " ", "success");
                    fetchData(currentPage);
                }
            });
        });
        
                // whatsapp
                          $(document).on('click', '.share_to_whatsapp', function() {
    // Get the dynamic data from data attributes and input fields
    var studentName = $(this).data('name').toUpperCase(); // Convert to uppercase
    var studentPhone = $(this).data('phone'); // Convert to uppercase
    var instituteName = $('#institute_name').val().toUpperCase(); // Convert to uppercase
    var phone = $('#institute_phone').val();
    var website = $('#website').val();
var courseName = $(this).data('course') || 'Not Available';

 

    // Construct the personalized message with bold formatting using '*'
    var message = "Hello, *" + studentName + "*\n\n" +
                  "Congratulations your admission at *" + instituteName + "* has successfully done\n\n" +
                  "If you have any question, reply here.\n\n" +
                  "Team\n*" + instituteName + "*\n\n";
                  
    // URL encode the message for proper formatting in the WhatsApp link
    var encodedMessage = encodeURIComponent(message);
        var isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
 var whatsappUrl = isMobile 
        ? `https://api.whatsapp.com/send?phone=91${studentPhone}&text=${encodedMessage}`
        : `https://web.whatsapp.com/send?phone=91${studentPhone}&text=${encodedMessage}`;
    // Construct the WhatsApp sharing URL

    // Open WhatsApp with the constructed message
    window.open(whatsappUrl, '_blank');
});

            
        }
    });
}

        // End Function
        
// Function to update pagination buttons
function updatePagination(currentPage, totalRecords) {
    var totalPages = Math.ceil(totalRecords / pageSize);
    var pageNumbersContainer = $('#page-numbers');
    pageNumbersContainer.empty();

    // Add page numbers
    for (var i = 1; i <= totalPages; i++) {
        var pageNumberBtn = $('<button>', {
            text: i,
            class: 'page-number ' + (i === currentPage ? 'active' : ''),
            click: (function(page) {
                return function() {
                    currentPage = page;
                    // Fetch data with the stored filters and the new page number
                    fetchData(currentPage, searchKeyword, source, fromDate, toDate, class_type, section,locationsearch, session_name,transferto,category,gender);
                };
            })(i)
        });
        pageNumbersContainer.append(pageNumberBtn);
    }

    $('#page-info').text(`Page ${currentPage} of ${totalPages}`);
    $('#prev').prop('disabled', currentPage <= 1);
    $('#next').prop('disabled', currentPage >= totalPages);
}

// Previous button handler
$('#prev').on('click', function() {
    if (currentPage > 1) {
        currentPage--;
        // Fetch data with the stored filters and previous page number
        fetchData(currentPage, searchKeyword, source, fromDate, toDate, class_type, section,locationsearch, session_name,transferto,category,gender);
    }
});

// Next button handler
$('#next').on('click', function() {
    currentPage++;
    // Fetch data with the stored filters and next page number
    fetchData(currentPage, searchKeyword, source, fromDate, toDate, class_type, section,locationsearch, session_name,transferto,category,gender);
});
          
        $('.add_new').on('click', function(e) {

$('#add_modal').modal('show');
});

     $('#add_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('add_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');
$('#add_form')[0].reset();
fetchData();
swal("Admission  Added  Successfully", "", "success");

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 


 
    
 

// Delete Yes 

    $('#delete_yes').submit(function(e){

$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');
$('#delete_yes')[0].reset();
swal("Admission Deleted  Successfully", "", "success");
 fetchData(currentPage);




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

// Add Remark
    $('#remark_form').submit(function(e){


$("#btn_remark").prop('disabled', true);
e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('add_remark_for_student')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#remarkModal').modal('hide');
$('#remark_form')[0].reset();
swal("Remark Updated  Successfully", "", "success");
 fetchData(currentPage);




$("#btn_remark").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_remark").prop('disabled', false);


}
});

});  


 
 // Edit
 $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');
$('#edit_form')[0].reset();
fetchData(currentPage, searchKeyword);
swal("Admission Details  Updated  Successfully", "", "success");


$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "", "error");
$("#btn_contact").prop('disabled', false);


}
});

});   

// Upgrade Admission
 $('#upgrade_form').submit(function(e){

$("#btn_upgrade").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('upgrade/admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#upgradeModal').modal('hide');
 fetchData(currentPage);
swal("Admission Details  Updated  Successfully", "", "success");


$("#btn_upgrade").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "", "error");
$("#btn_upgrade").prop('disabled', false);


}
});

});   

// Fee Set
$('#feeset_form').submit(function(e){
    
    const inputFields = document.querySelectorAll('.transaction-amount');
    var total_fee=$('#total_fee').val();
    
  let total_transaction_amount = 0;

      
        inputFields.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total_transaction_amount += value;
        });

 
  
  if(total_transaction_amount == total_fee){
      
  }else{
      swal("Total Amount sholud be equal to Total Fee!", "", "error");

     return; 
  }
  

$("#btn_contact").prop('disabled', true);


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('fee_schedule')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#FeesetModal').modal('hide');
fetchData();

swal("Fee Setup  Successfull", "", "success");
$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {


}
});

}); 

$('.all_plan_modal').on('click', function(e) {
$('#getpremiummodal').modal('show');

});

$('.ifstartup').on('click', function(e) {
  
$('#getpremiummodal').modal('show');

});







$('#exportButtonExcel').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
             affiliate_id: affiliate_id,
        data_name: "course_completed_list",
        source:source,
        session_name:session_name,
        from_date:fromDate,
        to_date:toDate,
        class_type:class_type,
        section:section,
        transferto:transferto,
        searchKeyword:searchKeyword
        },
        success: function(result) {

            if (result.data) {
                // Create a new Workbook and Worksheet
                var workbook = XLSX.utils.book_new();

                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row) {
                    var cleanedRow = Object.assign({}, row);

                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }

                    return cleanedRow;
                });

                // Convert the data to a worksheet
                var worksheet = XLSX.utils.json_to_sheet(cleanedData);

                // Add the Worksheet to the Workbook
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

                // Convert the Workbook to an Excel file
                var excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });

                // Save the Excel file as a Blob
                var blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    var isAndroid = /Android/i.test(navigator.userAgent);
 if (isAndroid) {
     
                // Prepare FormData to send the file
                var formData = new FormData();
                formData.append('file', blob, 'Admission.xlsx');
                formData.append('affiliate_id', affiliate_id); // additional data

                // Send the file to the server
                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Assuming the response contains the file path
                        if (response.data) {

                            // Trigger file download
                            var downloadLink = document.createElement('a');
                            downloadLink.href = response.data;  // Path to the file
                            downloadLink.download = 'Admission.xlsx';  // File name for download
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);  // Clean up
                        } else {
                            console.log('File uploaded but no download link found.');
                        }
                    },
                    error: function() {
                        console.log('Failed to upload file.');
                    }
                });
                
 }else{
     
     saveAs(blob, 'Admission.xlsx');

 }
            }
        }
    });
});



$('#exportButtonPdf').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
        affiliate_id: affiliate_id,
        data_name: "course_completed_list",
        source:source,
        session_name:session_name,
        from_date:fromDate,
        to_date:toDate,
        class_type:class_type,
        section:section,
        transferto:transferto,
        searchKeyword:searchKeyword
        },
        success: function(result) {
            
            if (result.data) {
                // Remove anchor tags and their contents from the data
                var cleanedData = result.data.map(function(row, index) {
                    var cleanedRow = Object.assign({}, row);
                    cleanedRow["Sr No."] = index + 1; // Add "Sr No." column with sequential numbers
                    for (var key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]>(.?)<\/a>/g, '');
                        }
                    }
                    return cleanedRow;
                });

                // Get the table headers from the keys of the first object
                let headers = Object.keys(cleanedData[0]);

                // Move "Sr No." to the first column position
                headers = ["Sr No.", ...headers.filter(header => header !== "Sr No.")];

                // Create a new jsPDF instance in landscape mode
                const doc = new jsPDF('l', 'mm', 'a4');

                // Set font size to be smaller
                const fontSize = 8; // Smaller font size
                doc.setFontSize(fontSize);

                // Calculate column widths
                const pageWidth = doc.internal.pageSize.width - 20; // Page width with margin
                const columnCount = headers.length;
                const columnWidth = pageWidth / columnCount; // Divide the available page width by the number of columns

                // Generate the PDF table
                doc.autoTable({
                    head: [headers],
                    body: cleanedData.map(row => headers.map(header => String(row[header] || ''))),
                    theme: 'grid', // Optional: 'grid', 'striped', 'plain'
                    styles: {
                        fontSize: fontSize, // Apply the smaller font size
                        cellPadding: 1, // Adjust padding for smaller font
                        overflow: 'linebreak'
                    },
                    headStyles: {
                        fillColor: [22, 160, 133], // Custom header background color
                        textColor: [255, 255, 255], // Custom header text color
                        fontSize: fontSize + 1, // Slightly larger font size for headers
                        fontStyle: 'bold'
                    },
                    columnStyles: headers.reduce((styles, header, index) => {
                        styles[index] = { cellWidth: columnWidth };
                        return styles;
                    }, {}),
                    margin: { top: 10 }, // Adjust margin as needed
                    pageBreak: 'auto', // Automatically handle page breaks if needed
                    startY: 20 // Adjust the starting vertical position
                });
                
                // Detect Android Device
                var isAndroid = /Android/i.test(navigator.userAgent);
                
                if (isAndroid) {
                    // Convert PDF to Blob
                    var pdfBlob = doc.output('blob');
                    
                    // Prepare FormData to send the file
                    var formData = new FormData();
                    formData.append('file', pdfBlob, 'Admission.pdf');
                    formData.append('affiliate_id', affiliate_id); // additional data

                    // Send the PDF file to the server
                    $.ajax({
                        url: "{{url('save_excel_file/admission_inquiry')}}",
                        type: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            // Assuming the response contains the file path
                            if (response.data) {
                                // Trigger file download from server
                                var downloadLink = document.createElement('a');
                                downloadLink.href = response.data;  // Path to the file on the server
                                downloadLink.download = 'Admission.pdf';  // File name for download
                                document.body.appendChild(downloadLink);
                                downloadLink.click();
                                document.body.removeChild(downloadLink);  // Clean up
                            } else {
                                console.log('File uploaded but no download link found.');
                            }
                        },
                        error: function() {
                            console.log('Failed to upload PDF file.');
                        }
                    });
                } else {
                    // Non-Android devices: Directly download the PDF
                    doc.save('Admission.pdf');
                }
            }
        }
    });
});


 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
  });


// Fee Set

    let subjectCounter = 'a'; // Initialize counter as 'a'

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
  if (event.target.classList.contains('add-subject')) {
    addSubject(event); // Call addSubject function when "Add" button is clicked
  }
});

// Event listener for dynamically added "Remove" buttons
document.addEventListener('click', function(event) {
  if (event.target.classList.contains('remove-subject')) {
    removeSubject(event); // Call removeSubject function when "Remove" button is clicked
  }
});

// Function to add a new subject
function addSubject(event) {
  // Increment subjectCounter
  subjectCounter = nextAlphabetic(subjectCounter);

  // Create new subject div
  const newSubject = document.createElement('div');
  newSubject.classList.add('subject');
  newSubject.innerHTML = `
    <div class="row subject">
     
    
      <div class="col-sm-6">
        <div class="mb-2" style="margin-top:10px !important;">
          <label class="form-label">Transaction Amount</label>
          <input class="form-control transaction-amount" type="text" name="transaction_amount[]" placeholder="Transaction Amount">
        </div>
      </div>
      <div class="col-sm-6">
        <div class="mb-2">
          <button class="remove-subject" type="button" >-</button>
          <label class="form-label">Date</label>
          <input class="form-control" type="date" name="transaction_date[]" placeholder="">
        </div>
      </div>
    </div>
  `;
  
  // Append newSubject to subject-container
  document.getElementById('subject-container').appendChild(newSubject);
}

// Function to remove a subject
function removeSubject(event) {
  const subject = event.target.closest('.subject');
  subject.remove();
}

// Function to get the next alphabetic character
function nextAlphabetic(char) {
  if (char === 'z') return 'a'; // Reset to 'a' when 'z' is reached
  return String.fromCharCode(char.charCodeAt(0) + 1); // Increment to next alphabetic character
}

// Print Form




// Print Form




// Calculate Total Fee

document.addEventListener('DOMContentLoaded', function () {
    const grandFeeInputs = document.querySelectorAll('.g_total_fee');
    const discountInputs = document.querySelectorAll('.discount');

    function calculateTotal(input) {
      const form = input.closest('form') || document; // Adjust if outside form
      const grandFee = parseFloat(form.querySelector('.g_total_fee').value) || 0;
      const discount = parseFloat(form.querySelector('.discount').value) || 0;
      const totalField = form.querySelector('.total_fee');
      totalField.value = (grandFee - discount).toFixed(0);
    }

    grandFeeInputs.forEach(input => {
      input.addEventListener('input', function () {
        calculateTotal(this);
      });
    });

    discountInputs.forEach(input => {
      input.addEventListener('input', function () {
        calculateTotal(this);
      });
    });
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
window.location = "{{ url('staff/login')}}";
</script>
@endif