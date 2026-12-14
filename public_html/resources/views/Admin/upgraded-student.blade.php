@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$student_class = DB::table('app_program_student_class')->where('affiliate_id',$adminlogin->id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$adminlogin->id)->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

$student_category= DB::table('app_program_affiliate_student_category')->where('affiliate_id',$adminlogin->id)->get();
$admission_session= DB::table('app_program_student_session')->where('affiliate_id',$adminlogin->id)->get();

$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    $enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    
$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));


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
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">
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
    <h5 class="card-title">Upgraded Student  
</h5><img width="48" height="48" src="https://img.icons8.com/fluency/48/student-female.png" alt="student-female"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" id="total_admission">0</span></p>
  </div>
</div>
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
              
                                                       <div class="col-lg-4">
 @if($adminlogin->id == '2977')                                                           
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
    @if($adminlogin->id == '2977')                                          
<label class="form-label">Batch </label>
@else
<label class="form-label">Section </label>
@endif
                                             <select class="form-select" aria-label="Default select example" id="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>

                                         </div>
                                             <div class="col-lg-4 mt-2">
                  <label   class="form-label">Admission Source</label>
                    <select class="form-select" aria-label="Default select example" id="enquirySource">
<option selected disabled>Select</option>
   @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach

</select>
              </div>
                                     


                                         <div class="col-lg-4">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4">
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
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Upgraded Admission List  (<span id="total_inq">0</span>)</b>
                                          
                                                                                      
    
    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 
                                    <div class="col-lg-8">
                                       <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   />  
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

                                          <th style="white-space: pre !important;">Date</th>
                                          <th style="white-space: pre !important;">Admission Source</th>
                                          <th style="white-space: pre !important;">Session</th>
                                         <th style="white-space: pre !important;">Admission No.</th>
                                          <th style="white-space: pre !important;">Roll No.</th>
                                          @if($adminlogin->id == '2977') 
                                            <th style="white-space: pre !important;">Course</th>
                                            @else
                                            <th style="white-space: pre !important;">Class/Course</th>
                                            @endif
                                          <th style="white-space: pre !important;">Name</th>
                                         <th style="white-space: pre !important;">Mobile</th>
                                        
                                       
                                      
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
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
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
<label class="form-label">Admission Source</label>
<select class="form-control" name="source" aria-label="Default select example">
    @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
    @if($adminlogin->id == '2977') 
<label class="form-label">Course</label>
@else
<label class="form-label">Class/Course</label>
@endif
<select class="form-control" name="standard" aria-label="Default select example">
    @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
    @if($adminlogin->id == '2977') 
<label class="form-label">Batch</label>
@else
<label class="form-label">Section</label>
@endif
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



<div class="form-group mb-2 col-md-4">
<label class="form-label">Name</label>
<input class="form-control"  type="text" name="name"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group mb-2 col-md-4">
<label class="form-label">D.O.B.</label>
<input class="form-control"  type="date" name="dob"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Gender</label>
<select class="form-control" name="gender" aria-label="Default select example">
  <option value="Male">Male</option>
  <option value="Female">Female</option>
</select>
</div>

<div class="form-group mb-2 col-md-4">
<label class="form-label">Category</label>
<select class="form-control" name="category" aria-label="Default select example">
     <option value="Prefer not to say">Prefer not to say</option>
    @foreach($student_category as $data)
  <option value="{{$data->category}}">{{$data->category}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Religion</label>
<select class="form-control" name="religion" aria-label="Default select example">
     <option value="Prefer not to say">Prefer not to say</option>
  <option value="Hindu">Hindu</option>
  <option value="Muslim">Muslim</option>
  <option value="Christian">Christian</option>
  <option value="Sikh">Sikh</option>
  <option value="Others">Other</option>
</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mobile</label>
<input class="form-control" type="text" name="phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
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
<input class="form-control" type="file" accept="image/*"  name="photo"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">ID Proof</label>
<input class="form-control" type="file" accept="image/*"  name="id_proof"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Address Proof</label>
<input class="form-control" type="file" accept="image/*"  name="address_proof"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Date</label>
<input class="form-control" type="date" name="admission_date"    required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Session</label>
<select class="form-control" name="session_name" aria-label="Default select example">
    @foreach($admission_session as $data)
  <option value="{{$data->session_name}}">{{$data->session_name}}</option>
 @endforeach
 </select>
 <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Student Domicile</label>
<input class="form-control" type="text"   name="domicile"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-12">
<label class="form-label">Address</label>
<textarea class="form-control"  name="address"    required ></textarea>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12">
       <h1 class="modal-title fs-5" id="staticBackdropLabel">Fee Details </h1>

    </div>

    
<div class="form-group mb-2 col-md-12">
<label class="form-label">Total Fee</label>
<input class="form-control" type="text" name="total_fee"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Parent Details</h3>
    </div>
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Name</label>
<input class="form-control"  type="text" name="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Mobile</label>
<input class="form-control" type="text" name="father_phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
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
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission No.</label>
<input class="form-control" type="text" name="admission_no" id="admission_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Roll No.</label>
<input class="form-control" type="text" name="roll_no" id="roll_no"  title="Number only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Source</label>
<select class="form-control" name="source" id="source" aria-label="Default select example">
    @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
    @if($adminlogin->id == '2977') 
<label class="form-label">Course</label>
@else
<label class="form-label">Class/Course</label>
@endif
<select class="form-control" name="standard" id="standard" aria-label="Default select example">
    @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
    @if($adminlogin->id == '2977') 
<label class="form-label">Batch</label>
@else
<label class="form-label">Section</label>
@endif
<select class="form-control" name="section" id="section" aria-label="Default select example">
    @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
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

<div class="form-group mb-2 col-md-4">
<label class="form-label">Name</label>
<input class="form-control"  type="text" name="name" id="f_name"   required placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group mb-2 col-md-4">
<label class="form-label">D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"   required placeholder=""/>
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
<input class="form-control" type="text" name="phone" id="phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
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
<label class="form-label">Student Photo</label><br>
<img src="" class="mb-2" id="photo"  height="100"  />
<input class="form-control" type="file"  accept="image/*" name="photo" />
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">ID Proof</label><br>
<img class="mb-2"  src=""   id="id_proof"  height="100"  />
<input class="form-control" type="file" accept="image/*"  name="id_proof"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Address Proof</label><br>
<img class="mb-2" src=""   id="address_proof"  height="100"  />
<input class="form-control" type="file" accept="image/*"  name="address_proof"     />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Date</label>
<input class="form-control" type="date" name="admission_date" id="admission_date"    required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Admission Session</label>
<select class="form-control" name="session_name" id="session_name" aria-label="Default select example">
    @foreach($admission_session as $data)
  <option value="{{$data->session_name}}">{{$data->session_name}}</option>
 @endforeach
 </select>
 <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Student Domicile</label>
<input class="form-control" type="text"   name="domicile" id="domicile"     />
<span class="Error"></span> 
</div>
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
<input class="form-control"  type="text" name="father_name" id="father_name"   required placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Father's Mobile</label>
<input class="form-control" type="text" name="father_phone" id="father_phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"   required placeholder=""/>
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
<input class="form-control" type="text" name="mother_phone" id="mother_phone"    placeholder=""/>
<span class="Error"></span>
</div>



<div class="form-group mt-3 mb-2 col-md-12">
      <h1 class="modal-title fs-5" id="staticBackdropLabel">Fee Details </h1>

    </div>

    
<div class="form-group mb-2 col-md-6">
<label class="form-label">Total Fee</label>
<input class="form-control" type="text" name="total_fee"  id="total_fee"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"    required placeholder=""/>
<span class="Error"></span>
</div>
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
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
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
        <input type="hidden" name="affiliate_id"  value="{{$adminlogin->id}}"  />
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
 

 <!--Admission Form-->
 <!-- Modal -->
<div class="modal fade" id="AdmissionForm" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Admission Form</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
            <div class="container mt-3 form-container" id="print_div">
        <div class="form-header">
            <div class="row">
                <div class="col-xxl-4 col-lg-4 col-sm-4" style="display: flex;">
                    <img src="{{$adminlogin->logo ?? ''}}" style="width:170px;  object-fit: contain;" alt="Decent IT Institute">
                </div>
                <div class="col-xxl-8 col-lg-8 col-sm-8" style="text-align: right;">
                    <p style="margin-bottom: 0rem;">Phone: {{$adminlogin->contact}}</p>
                    <p style="margin-bottom: 0rem;">Email: {{$adminlogin->email}}</p>
                </div>
            </div>
        </div>
        <form>
            <div class="row">
                <div class="col-xxl-9 col-lg-9 col-sm-9">
                    <div class="form-section">
                        <table class="table">
                            <tr>
                                
                                <td style="  font-size: 12px;">Admission No:</td>
                                <td><input type="text" class="form-control" style="height:30px;  min-width: 115px;" id="admissionNo"></td>
                                  <td style="  font-size: 12px;">Roll No:</td>
                                <td><input type="text" class="form-control" style="height:30px;" id="rollNo"></td>
                            </tr>
                            <tr>
                                <td style="  font-size: 12px;">Course Name:</td>
                                <td><input type="text" class="form-control" style="height:30px;min-width:180px;" id="courseName"></td>
                            
                                <td style="  font-size: 12px;">Blood Group:</td>
                                <td><input type="text" class="form-control"  style="height:30px;"  id="bloodGroup"></td>
                            </tr>
                          
                        </table> 
                    </div>  
                </div>
                <div class="col-xxl-3 col-lg-3 col-sm-3">
                    <div class="form-section ">
                        <img src="https://placehold.co/150x150" id="Studentphoto"  style="width:120px;height:100px;object-fit: contain;" alt="Decent IT Institute">
                    </div>
                </div>
            </div>
            <div class="form-section">
                <h5>Name of Student</h5>
                <div class="form-group">
                    <input type="text" class="form-control" style="height:30px;" id="studentName">
                </div>
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Date of Birth:</td>
                        <td><input type="date" class="form-control" style="height:30px;"  id="formdob"></td>
                        <td style="  font-size: 12px;">Gender:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="formgender"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Education Qualification:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="eduQualification"></td>
                        <td style="  font-size: 12px;">Nationality:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="nationality"></td>
                    </tr>
                    <tr>
                       
                        <td style="  font-size: 12px;">Religion:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="formreligion"></td>
                         <td style="  font-size: 12px;">Category:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="formcategory"></td>
                    </tr>
                </table>
            </div>
            <div class="form-section">
                <h5>Parents Information</h5>
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Father's Name:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="fatherName"></td>
                        <td style="  font-size: 12px;">Mother's Name:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="motherName"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Occupation (Father):</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="fatherOccupation"></td>
                        <td style="  font-size: 12px;">Occupation (Mother):</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="motherOccupation"></td>
                    </tr>
                </table>
            </div>
            <div class="form-section">
                <h5>Contact Information</h5>
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Student Contact:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="studentContact"></td>
                        <td style="  font-size: 12px;">Email:</td>
                        <td><input type="email" class="form-control" style="height:30px;min-width:210px;"  id="studentEmail"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Guardian Contact:</td>
                        <td><input type="text" class="form-control" style="height:30px;"  id="guardianContact"></td>
                        <td style="  font-size: 12px;">Email:</td>
                        <td><input type="email" class="form-control" style="height:30px;"  id="guardianEmail"></td>
                    </tr>
                    <tr>
                        <td style="  font-size: 12px;">Present Address:</td>
                        <td colspan="4"><input type="text" class="form-control" style="height:30px;"  id="presentAddress"></td>
                       
                    </tr>
                </table>
            </div>
            <div class="form-footer">
                <table class="table">
                    <tr>
                        <td style="  font-size: 12px;">Student Signature:</td>
                        <td class="signature"></td>
                        <td style="  font-size: 12px;">Authority Signature:</td>
                        <td class="signature"></td>
                    </tr>
                </table>
            </div>
        </form>
    </div>
    
    

      </div>
      <div class="modal-footer" style="display:flex;justify-content:center;">
        <button type="button"  class="btn btn-success print_form" >Print</button>
       
      </div>
    </div>
  </div>
</div>
 <!--Admission Form-->
 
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
            <input type="hidden" name="affiliate_id"  value="{{$adminlogin->id ?? ''}}">
            <input type="hidden" name="id" id="upgrade_id"  value="{{$adminlogin->id ?? ''}}">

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
    @if($adminlogin->id == '2977') 
<label class="form-label">Course</label>
@else
<label class="form-label">Class/Course(Subject)</label>
@endif
<select class="form-control" name="standard" aria-label="Default select example">
    @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
    @if($adminlogin->id == '2977') 
<label class="form-label">Batch</label>
@else
<label class="form-label">Section</label>
@endif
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
var toDate = '';
var class_type = '';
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
        var searchKeyword = $('.search_data').val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            fetchData(currentPage, searchKeyword);
        } else {
            fetchData(currentPage);
        }
    }, 300); // Debounce delay
});

    $('#searchButton').on('click', function() {
         source = $('#enquirySource').val();
         session_name = $('#admissionsession').val();
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         class_type = $('#class_type').val();
         section = $('#section').val();
         searchKeyword = $('.search_data').val();
        
        currentPage = 1; // Reset to first page when new search is made
        fetchData(currentPage, searchKeyword, source, fromDate, toDate, class_type, section,session_name);
    });

    $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#admissionsession').val('Select');
        $('#enquiryFromDate').val('Select');
        $('#enquiryToDate').val('Select');
        $('#class_type').val('Status');
        $('.search_data').val('');

        currentPage = 1; // Reset to first page on reset
        fetchData(currentPage);
    });

    fetchData(); // Initial load
});


function fetchData(page = 1, search = '', source = '', fromDate = '', toDate = '', class_type = '',section='',session_name='') {
    var affiliate_id = $("#affiliate_id").val();
    var search_data = search || $("#search_data").val();

    $.ajax({
        url: "{{ url('partner/view_upgraded_admission_api') }}",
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
            session_name:session_name
        },
        success: function(response) {
            var tbody = $('#myTable_enq tbody');
            var pagination = $('#pagination');

            var result = response.data;
            var totalEntries = response.total;
            var perPage = response.per_page;
            var currentPage = response.current_page;
            var totalRecords = response.total;

    
            $('#total_inq').text(totalEntries);
            $('#total_admission').text(totalEntries);

            tbody.empty();
       

           

            result.forEach(function(data, index) {
                // Calculate the descending serial number
                let serialNumber = totalEntries - (index + (currentPage - 1) * perPage);

              
                  
                   

                    let status = data.status;
                    let button_status;

                    switch (status) {
                        case "Done":
                            button_status = '<button class="btn btn-sm btn-success" style="width: -webkit-fill-available;">Done</button>';
                            break;
                        case "Active":
                            button_status = '<button class="btn btn-sm btn-warning" style="width: -webkit-fill-available;">Active</button>';
                            break;
                        case "Inactive":
                            button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Inactive</button>';
                            break;
                        default:
                            button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Rejected</button>';
                            break;
                    }

                    let fee_setup = '';
                    if (data.fee_set == '0') {
                        fee_setup = '<a href="javascript:void(0);"  style="white-space:nowrap;" class="btn btn-info btn-sm fee_set" data-id="' + data.id + '" data-total_fee="' + data.total_fee + '">Fee Setup</a>';
                    } else {
                        fee_setup = '<a href="javascript:void(0);" style="white-space:nowrap;" class="btn btn-sm btn-secondary" data-id="' + data.id + '">Fee Setup </a>';
                    }

                    let roll_no = data.roll_no || 'Not Updated';
                    let admission_no = data.admission_no || 'Not Updated';
                    let standard = data.standard || 'Not Updated';
                    let section = data.section || 'Not Updated';
                    let admission_date = data.admission_date || 'Not Updated';

                     tbody.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td class="d-flex" style="gap:5px;">
                                <a href="javascript:void(0);" data-session_name="${data.session_name}" data-source="${data.source}" data-login_password="${data.login_password}"  data-login_email="${data.login_email}" data-id_proof="${data.id_proof}" data-address_proof="${data.address_proof}"   data-domicile="${data.domicile}" data-edu_qualification="${data.edu_qualification}" data-duration="${data.duration}"  data-blood_group="${data.blood_group}" data-father_occuption="${data.father_occuption}" data-id="${data.id}" data-photo="${data.photo}" data-admission_date="${data.admission_date}" data-section="${data.section}" data-address="${data.address}" data-admission_no="${data.admission_no}" data-roll_no="${data.roll_no}" data-name="${data.name}" data-standard="${data.standard}"
                                    data-dob="${data.dob}" data-father_name="${data.father_name}" data-father_phone="${data.father_phone}" data-mother_name="${data.mother_name}" data-mother_phone="${data.mother_phone}" data-religion="${data.religion}" data-email="${data.email}" data-phone="${data.phone}" data-subject_name="${data.subject_name}" data-total_fee="${data.total_fee}" data-gender="${data.gender}" data-category="${data.category}" class="edit">
                                    <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                                </a>
                                <a href="javascript:void(0);" data-id="${data.id}" class="delete">
                                    <img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/> 
                                </a>
                            </td>
                             
                            <td class="text-center">
                                <a href="{{ url('digitalclass/${data.id}/student-details') }}" data-id="${data.id}">
                                    <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>
                                </a>
                            </td>
                        
                           
                          
                         
                             <td style="white-space:nowrap;">${admission_date}</td>
                             <td style="white-space:nowrap;">${data.source}</td>
                             <td style="white-space:nowrap;">${data.session_name}</td>
                            <td style="white-space:nowrap;">${admission_no}</td>
                             <td style="white-space:nowrap;">${roll_no}</td>
                            <td style="white-space:nowrap;">${standard}</td>
                            <td style="white-space:nowrap;">${data.name}</td>
                      
                            <td style="white-space:nowrap;">${data.phone}</td>
                           
                        </tr>
                     `);
            });
            
            updatePagination(page, totalRecords);



                
                $('.uprade_btn').on('click', function(e) {
                    var id = $(this).attr("data-id");
                    var fee_due = $(this).attr("data-fee_due");
                    $('#upgrade_id').val(id);

                    if (plan == 'Premium') {
                        
                        if(fee_due == 0){
                        $('#upgradeModal').modal('show');
                        }else{
                            alert("Fee Due");
                            swal("Fees not cleared yet !", "", "error");
                        }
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
                
                // Admission Form
                
                $('.admission_form_btn').on('click', function(e) {
                    
                    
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
                    
                   if (admission_no !== null && admission_no !== 'null') {
                       
                   $('#admissionNo').val(admission_no);
                   
                     }
                     if (standard !== null && standard !== 'null') {
                       
                   $('#courseName').val(standard);
                   
                     }
                      if (roll_no !== null && roll_no !== 'null') {
                       
                   $('#rollNo').val(roll_no);
                   
                     }
                      if (blood_group !== null && blood_group !== 'null') {
                       
                   $('#bloodGroup').val(blood_group);
                   
                     }
                      if (photo !== null && photo !== 'null') {
                       
                   $('#Studentphoto').attr('src', photo);
                   
                     }
                      if (name !== null && name !== 'null') {
                       
                   $('#studentName').val(name);
                   
                     }
                      if (dob !== null && dob !== 'null') {
                       
                   $('#formdob').val(dob);
                   
                     }
                      if (gender !== null && gender !== 'null') {
                       
                   $('#formgender').val(gender);
                   
                     }
                      if (edu_qualification !== null && edu_qualification !== 'null') {
                       
                   $('#eduQualification').val(edu_qualification);
                   
                     }
                     
                       
                   $('#nationality').val("Indian");
                   
                     if (religion !== null && religion !== 'null') {
                       
                   $('#formreligion').val(religion);
                   
                     }
                     if (category !== null && category !== 'null') {
                       
                   $('#formcategory').val(category);
                   
                     }
                     if (father_name !== null && father_name !== 'null') {
                       
                   $('#fatherName').val(father_name);
                   
                     }
                     if (mother_name !== null && mother_name !== 'null') {
                       
                   $('#motherName').val(mother_name);
                   
                     }
                     if (father_occuption !== null && father_occuption !== 'null') {
                       
                   $('#fatherOccupation').val(father_occuption);
                   
                     }
                     if (phone !== null && phone !== 'null') {
                       
                   $('#studentContact').val(phone);
                   
                     }
                     if (email !== null && email !== 'null') {
                       
                   $('#studentEmail').val(email);
                   
                     }
                     if (father_phone !== null && father_phone !== 'null') {
                       
                   $('#guardianContact').val(father_phone);
                   
                     }
                     if (address !== null && address !== 'null') {
                       
                   $('#presentAddress').val(address);
                   
                     }
                     
                    

                    $('#AdmissionForm').modal('show');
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
            
        }
    });
}

        // End Function
        
        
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
                        fetchData(page);
                    };
                })(i)
            });
            pageNumbersContainer.append(pageNumberBtn);
        }

        $('#page-info').text(`Page ${currentPage} of ${totalPages}`);
        $('#prev').prop('disabled', currentPage <= 1);
        $('#next').prop('disabled', currentPage >= totalPages);
    }
$('#prev').on('click', function() {
    if (currentPage > 1) {
        currentPage--;
        fetchData(currentPage);
    }
});

$('#next').on('click', function() {
    currentPage++;
    fetchData(currentPage);
});
          



 
    
 

// Delete Yes 



 
 // Edit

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
             data_name: "upgraded_list",
              source:source,
        session_name:session_name,
        from_date:fromDate,
        to_date:toDate,
        class_type:class_type,
        section:section,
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
                formData.append('file', blob, 'upgraded_list.xlsx');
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
                            downloadLink.download = 'upgraded_list.xlsx';  // File name for download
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
     
     saveAs(blob, 'upgraded_list.xlsx');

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
            data_name: "upgraded_list",
             source:source,
        session_name:session_name,
        from_date:fromDate,
        to_date:toDate,
        class_type:class_type,
        section:section,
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
                    formData.append('file', pdfBlob, 'upgraded_list.pdf');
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
                                downloadLink.download = 'upgraded_list.pdf';  // File name for download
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
                    doc.save('upgraded_list.pdf');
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

 $('.print_form').click(function(){
     
const invoice = document.getElementById("print_div");
          
          var opt = {
            margin: 1,
            filename: 'admission-form.pdf',
            image: {
              type: 'jpeg',
              quality: 0.98
            },
            html2canvas: {
              scale: 2
            },
            jsPDF: {
              unit: 'mm',
              format: [270, 297],
              orientation: 'portrait'
            }
          };
          html2pdf().from(invoice).set(opt).save();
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
window.location = "{{ url('admin/login')}}";
</script>
@endif