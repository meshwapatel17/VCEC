@if(Session::get('admin_login'))
 @php $adminlogin = session()->get('admin_login')[0]; @endphp
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s'); 
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));


@endphp
 <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
<style>

.switch {
  position: relative;
  display: inline-block;
  width: 40px;
  height: 20px;
}

.switch input { display: none; }

.slider {
  position: absolute;
  cursor: pointer;
  background-color: #ccc;
  border-radius: 20px;
  top: 0; left: 0; right: 0; bottom: 0;
}

.slider:before {
  position: absolute;
  content: "";
  height: 14px;
  width: 14px;
  left: 3px;
  bottom: 3px;
  background: white;
  border-radius: 50%;
  transition: .3s;
}

input:checked + .slider {
  background-color: #28a745;
}

input:checked + .slider:before {
  transform: translateX(18px);
}
/* Make Select2 look like Bootstrap form-control */

.select2-container--default .select2-selection--multiple {
    min-height: 38px;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    padding: 4px 6px;
}

.select2-container--default .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    padding: 5px 10px;
}

/* Align text vertically */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 28px;
}

/* Remove weird arrow spacing */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 36px;
}

/* Multi select tags */
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #0d6efd;
    border: none;
    color: #fff;
    padding: 2px 6px;
    margin-top: 4px;
    border-radius: 4px;
}

/* Focus effect like Bootstrap */
.select2-container--default.select2-container--focus .select2-selection--multiple {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}

.select2-container--default.select2-container--focus .select2-selection--single {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}

/* Dropdown style */
.select2-dropdown {
    border-radius: 0.375rem;
    border: 1px solid #ced4da;
}

/* Fix width */
.select2-container {
    width: 100% !important;
}
</style>
<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">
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
      
         
 <div class="col-lg-4 p-4 mb-0">
    <div class="card h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
            <!-- Left Side: Total Students -->
            <div>
                <h5 class="card-title">Total Student</h5>
                <div class="d-flex align-items-center mt-2">
                    <img width="48" height="48" src="https://img.icons8.com/fluency/48/student-female.png" alt="student-female"/>  
                    <span style="font-size: 24px; font-weight: 600; margin-left: 10px;" id="total_admission">0</span>
                </div>
            </div>
            
            <!-- Right Side: QR Code & Actions -->
            <div class="text-center" style="border-left: 1px solid #ebebeb; padding-left: 15px;">
                <!-- Auto-generated QR Code via API -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ url('form/vcec/student-admission') }}" alt="QR Code" style="width: 65px; height: 65px; border: 1px solid #ddd; border-radius: 4px; padding: 2px;">
                
                <!-- Action Buttons (Copy & Download) -->
                <div class="mt-2 d-flex justify-content-center" style="gap: 5px;">
                    <button class="btn btn-sm btn-outline-primary copy_public_link" data-link="{{ url('form/vcec/student-admission') }}" title="Copy Link">
                        🔗 Copy
                    </button>
                    <!-- Download button grabs a higher resolution 500x500 QR code -->
                    <button class="btn btn-sm btn-outline-success download_qr_btn" data-url="https://api.qrserver.com/v1/create-qr-code/?size=500x500&data={{ url('form/vcec/student-admission') }}" title="Download QR">
                        ⬇️ Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
          <div class="col-lg-3 p-4 mb-0"></div>
          <div class="col-lg-3 p-4 mb-0"></div>
         <div class="col-lg-3 p-4 mb-0" style="text-align: end;">
          <a href="javascript:void(0);"   class="btn btn-primary add_new" >Add New Admission +</a>
          
          </div>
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
                                             <select class="form-select" aria-label="Default select example" id="filtersection">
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
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Admission List  (<span id="total_inq">0</span>)</b>
                                           
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_new" >Add New+</a> 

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
                                           <!-- NEW COLUMNS ADDED HERE -->
                                           <th style="white-space: pre !important;">School Name</th>
                                           <th style="white-space: pre !important;">Prev. Marks %</th>
                                           <!-- END NEW COLUMNS -->
                                           
                                            <th style="white-space: pre !important;">First Name</th>
                                              <th style="white-space: pre !important;">Last Name</th>
                                              
                                            

                                               <th style="white-space: pre !important;">Roll No.</th>
                                               <th style="white-space: pre !important;">Admission Source</th>
                                              
                                               @if($adminlogin->id == '2977') 
                                                 <th style="white-space: pre !important;">Course</th>
                                                 @else
                                                 <th style="white-space: pre !important;">Class/Course</th>
                                                 @endif
                                                 <th style="white-space: pre !important;">Session</th>
                                                   <th style="white-space: pre !important;">Mobile</th>
                                                   
                                                   <th style="white-space: pre !important;">Remarks</th>
                                               
                                               
                                        
                                         <th style="white-space: pre !important;">Login Status</th>
                                         
                                          <th style="white-space: pre !important;">Category </th>
                                          <th style="white-space: pre !important;">Transfer To </th>
                                          <th style="white-space: pre !important;">Upgrade</th>
                                        <th style="white-space: pre !important;">Share On</th>
                                         <th style="white-space: pre !important;">Course Status</th>
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
  

                                      
                                    </tbody>
                                </table>
                                
                   <nav class="mt-2">
        <ul id="pagination" class="pagination" style="display: flex;
  justify-content: center;">
            <!-- Pagination links will be populated here -->
        </ul>
    </nav>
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
    @if($adminlogin->id == '2977') 
<label class="form-label">Course</label>
@else
<label class="form-label">Class/Course</label>
@endif
<select class="form-control" name="standard" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($student_class as $data)
        <option value="{{$data->class_name}}">
            {{$data->class_name}}
        </option>
    @endforeach
</select>

</div>
<div class="form-group mb-2 col-md-4">
    @if($adminlogin->id == '2977') 
<label class="form-label">Batch</label>
@else
<label class="form-label">Section</label>
@endif
<select class="form-control" name="section" aria-label="Default select example" >
    <option selected disabled>Select</option>
    @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>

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
    @if($adminlogin->id == '2977') 
<label class="form-label">Course Duration</label>
@else
<label class="form-label">Course/Class Duration</label>
@endif
<input class="form-control"  type="text" name="duration"    placeholder=""/>
<span class="Error"></span>
</div>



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

@if($adminlogin->id == '2834')
<div class="form-group mb-2 col-md-4">
<label class="form-label">City </label>
<input class="form-control" type="text"   name="city"      />
<span class="Error"></span> 
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">State </label>
<input class="form-control" type="text"   name="state"      />
<span class="Error"></span> 
</div>
@endif

<!-- NEW: PIN CODE FIELD IN ADD FORM -->
<div class="form-group mb-2 col-md-4">
<label class="form-label">Pin Code</label>
<input class="form-control" type="text" name="pin_code" placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12">
<label class="form-label">Address</label>
<textarea class="form-control"  name="address"     ></textarea>
<span class="Error"></span>
</div>

<!-- NEW: ACADEMIC DETAILS IN ADD FORM -->
<div class="form-group mb-2 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Previous Academic Details</h3>
</div>
<div class="form-group mb-2 col-md-12">
    <label class="form-label">School Name & Address</label>
    <textarea class="form-control" name="school_name_address" placeholder=""></textarea>
    <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
    <label class="form-label">Marks Obtained (Prev. Class %)</label>
    <input class="form-control" type="text" name="previous_marks_percentage" placeholder=""/>
    <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
    <label class="form-label">Science Marks</label>
    <input class="form-control" type="text" name="science_marks" placeholder=""/>
    <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
    <label class="form-label">Mathematics Marks</label>
    <input class="form-control" type="text" name="maths_marks" placeholder=""/>
    <span class="Error"></span>
</div>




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
@if($adminlogin->id == '2823')

<div class="form-group mb-2 col-md-6">
<label class="form-label">Transport Fee</label>
<input class="form-control" type="text" name="transport_fee"    minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10"     placeholder=""/>
<span class="Error"></span>
</div>

@endif

    @if($adminlogin->id == 2264)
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
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Mother's Name</label>
<input class="form-control"  type="text" name="mother_name"    placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mother's Mobile</label>
<input class="form-control" type="text" name="mother_phone"   pattern="[0-9]{10}"  title="Exact 10 Digits"  minlength="10" maxlength="10"    placeholder=""/>
<span class="Error"></span>
</div>

<!-- NEW: MOTHER OCCUPATION IN ADD FORM -->
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mother's Occupation</label>
<input class="form-control" type="text" name="mother_occupation" placeholder=""/>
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
    @if($adminlogin->id == '2977') 
<label class="form-label">Course</label>
@else
<label class="form-label">Class/Course</label>
@endif
<select class="form-control" name="standard" id="standard" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($student_class as $data)
        <option value="{{$data->class_name}}">
            {{$data->class_name}}
        </option>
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
    <option selected disabled>Select</option>
    @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>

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
    @if($adminlogin->id == '2977') 
<label class="form-label">Course Duration</label>
@else
<label class="form-label">Course/Class Duration</label>
@endif
<input class="form-control"  type="text" name="duration" id="duration"   placeholder=""/>
<span class="Error"></span>
</div>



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




<div class="form-group mb-2 col-md-4">
<label class="form-label">D.O.B.</label>
<input class="form-control"  type="date" name="dob" id="dob"     placeholder=""/>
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


<!-- NEW: PIN CODE FIELD IN EDIT FORM -->
<div class="form-group mb-2 col-md-4">
<label class="form-label">Pin Code</label>
<input class="form-control" type="text" name="pin_code" id="pin_code" placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-12">
<label class="form-label">Address</label>
<textarea class="form-control"  name="address"  id="address"   required ></textarea>
<span class="Error"></span>
</div>

<!-- NEW: ACADEMIC DETAILS IN EDIT FORM -->
<div class="form-group mb-2 col-md-12">
    <h3 style="margin-bottom:2px !important;font-size:18px;">Previous Academic Details</h3>
</div>
<div class="form-group mb-2 col-md-12">
    <label class="form-label">School Name & Address</label>
    <textarea class="form-control" name="school_name_address" id="school_name_address"></textarea>
    <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
    <label class="form-label">Marks Obtained (Prev. Class %)</label>
    <input class="form-control" type="text" name="previous_marks_percentage" id="previous_marks_percentage" placeholder=""/>
    <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
    <label class="form-label">Science Marks</label>
    <input class="form-control" type="text" name="science_marks" id="science_marks" placeholder=""/>
    <span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4">
    <label class="form-label">Mathematics Marks</label>
    <input class="form-control" type="text" name="maths_marks" id="maths_marks" placeholder=""/>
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
    <div class="form-group mb-2 col-md-4">
<label class="form-label">Mother's Name</label>
<input class="form-control"  type="text" name="mother_name" id="mother_name"    placeholder=""/>
<span class="Error"></span>
</div>
    
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mother's Mobile</label>
<input class="form-control" type="text" name="mother_phone" id="mother_phone"  pattern="[0-9]{10}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" title="Exact 10 Digits"  minlength="10" maxlength="10"     placeholder=""/>
<span class="Error"></span>
</div>

<!-- NEW: MOTHER OCCUPATION IN EDIT FORM -->
<div class="form-group mb-2 col-md-4">
<label class="form-label">Mother's Occupation</label>
<input class="form-control" type="text" name="mother_occupation" id="mother_occupation" placeholder=""/>
<span class="Error"></span>
</div>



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
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          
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
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>



<script>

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
  
const { jsPDF } = window.jspdf;

let currentPage = 1;
const pageSize = 10;

let filters = {
    search: '',
    source: '',
    session_name: '',
    fromDate: '',
    toDate: '',
    class_type: '',
    section: '',
    location: '',
    transferto: '',
    category: '',
    gender: ''
};

let plan = $('#plan').val();

$(document).ready(function () {
    
     $('#add_modal').on('shown.bs.modal', function () {
        $('.select2').select2({
            dropdownParent: $('#add_modal'),
            placeholder: "Select",
            allowClear: true,
            width: '100%'
        });
    });

    let debounce;

    $('.search_data').on('keyup', function () {
        clearTimeout(debounce);
        debounce = setTimeout(() => {
            filters.search = $(this).val();
            currentPage = 1;
            fetchData();
        }, 300);
    });

    $('#searchButton').click(function () {
        filters = {
            search: $('.search_data').val(),
            source: $('#enquirySource').val(),
            session_name: $('#admissionsession').val(),
            fromDate: $('#enquiryFromDate').val(),
            toDate: $('#enquiryToDate').val(),
            class_type: $('#class_type').val(),
            section: $('#filtersection').val(),
            location: $('#locationsearch').val(),
            transferto: $('#transferto').val(),
            category: $('#enquiryCategory').val(),
            gender: $('#enquiryGender').val()
        };

        currentPage = 1;
        fetchData();
    });

    $('#resetButton').click(function () {
        $('select').prop('selectedIndex', 0);
        $('input').val('');
        filters = {};
        currentPage = 1;
        fetchData();
    });

    fetchData();
});


// 🚀 FETCH DATA
function fetchData(page = currentPage) {

    $.ajax({
        url: "{{ url('partner/view_admission_api') }}",
        type: 'POST',
        data: {
            affiliate_id: $('#affiliate_id').val(),
            page: page,
            size: pageSize,

            search: filters.search,
            source: filters.source,
            session_name: filters.session_name,
            from_date: filters.fromDate,
            to_date: filters.toDate,
            class_type: filters.class_type,
            section: filters.section,
            location: filters.location,
            transferto: filters.transferto,
            category: filters.category,
            gender: filters.gender
        },

        success: function (res) {

    let tbody = $('#myTable_enq tbody');
    tbody.empty();
    currentPage = res.current_page;
    
    $('#total_inq, #total_admission').text(res.total);

    let html = '';

    res.data.forEach((data, index) => {

        let serialNumber = res.total - (index + (res.current_page - 1) * res.per_page);

        let admission_no = data.admission_no || 'Not Updated';
        let roll_no = data.roll_no || 'Not Updated';
        let standard = data.standard || 'Not Updated';
        let transfer_name = data.transfer_name || 'Not Updated';

        let date = data.admission_date
            ? new Date(data.admission_date).toLocaleDateString('en-GB').replace(/\//g, '-')
            : '-';



        // FEE BUTTON
        const limitDate = new Date('2025-11-22');
        const rowDate = new Date(data.created_at);
        const isEnabled = rowDate >= limitDate;

        const feerow = `
            <a class="btn btn-sm btn-dark ${isEnabled ? '' : 'disabled'}" style="white-space: nowrap;"
               href="${isEnabled ? `/sites/${data.id}/fee-setup` : 'javascript:void(0)'}">
                Fee Setup
            </a>`;

        // REMARK
        let remark_button = `
        <td class="text-center">
            <a href="javascript:void(0);" 
               data-id="${data.id}"  style="white-space: nowrap;"
               data-student_remarks="${data.student_remarks ?? ''}"
               class="btn btn-sm btn-info add_remark">
               Add Remark +
            </a>
        </td>`;

        // TOGGLES
        let loginToggle = `
        <label class="switch">
            <input type="checkbox" class="StatusSwitch"
                value="${data.id}" ${data.login_status == 1 ? 'checked' : ''}>
            <span class="slider round"></span>
        </label>`;

        let courseToggle = `
        <label class="switch">
            <input type="checkbox" class="courseStatusSwitch"
                value="${data.id}" ${data.course_status == 1 ? 'checked' : ''}>
            <span class="slider round"></span>
        </label>`;

        html += `
        <tr>
            <td>${serialNumber}</td>

            <!-- ACTION -->
            <td style="display:flex;gap:5px;">
                <a href="javascript:void(0);" class="edit"
                   data-all='${JSON.stringify(data)}'>✏️</a>
                <a href="javascript:void(0);" class="delete"
                   data-id="${data.id}">🗑️</a>
            </td>

            <!-- VIEW -->
            <td class="text-center">
                <a href="/digitalclass/${data.id}/student-details"><img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible--v1"/>️</a>
            </td>

            <!-- HOME WORK -->
            <td class="text-center">
                <a href="/sites/${data.id}/home/work" style="white-space: nowrap;"
                   class="btn btn-sm btn-primary">Home Work</a>
            </td>

            <!-- FEE -->
            <td class="text-center">${feerow}</td>

            <!-- BASIC -->
            <td>${date}</td>
            <td>${admission_no}</td>

            <!-- NEW COLUMNS DATA ADDED HERE -->
            <td>${data.school_name_address ?? '-'}</td>
            <td>${data.previous_marks_percentage ?? '-'}</td>
            <!-- END NEW COLUMNS -->

           <td>${data.name ?? ''}</td>
           <td>${data.l_name ?? ''}</td>

            <td>${roll_no}</td>
            <td>${data.source ?? ''}</td>


            <td style="white-space: nowrap;">${standard}</td>
            <td>${data.session_name ?? ''}</td>
            <td>${data.phone ?? ''}</td>

            ${remark_button}

            <!-- LOGIN -->
            <td class="text-center">${loginToggle}</td>

            <td>${data.category ?? ''}</td>
            <td>${transfer_name}</td>

            <!-- UPGRADE -->
            <td class="text-center">
                <button class="btn btn-sm btn-primary uprade_btn"
                    data-id="${data.id}"
                    data-fee_due="${data.dueFee}">
                    Upgrade
                </button>
            </td>

            <!-- WHATSAPP -->
            <td class="text-center">
                <a href="javascript:void(0);" class="share_to_whatsapp"
                   data-phone="${data.phone}"
                   data-name="${data.name}"
                   data-course="${data.standard}">
                   <img width="24" height="24" src="https://img.icons8.com/color/24/whatsapp--v1.png" alt="whatsapp--v1"/>
                </a>
            </td>

            <!-- COURSE -->
            <td class="text-center">${courseToggle}</td>

        </tr>`;
    });

    tbody.html(html);
    
    updatePagination(currentPage, res.last_page);;
}
    });
}


// ✅ PAGINATION (FINAL)
function updatePagination(page, totalPages) {


    let container = $('#pagination');
    container.empty();

    if (totalPages <= 1) return;

    let maxVisible = 6;

    let start = Math.max(1, page - Math.floor(maxVisible / 2));
    let end = Math.min(totalPages, start + maxVisible - 1);

    if (end - start < maxVisible) {
        start = Math.max(1, end - maxVisible + 1);
    }

    // PREV
    container.append(`
        <li class="page-item ${page === 1 ? 'opacity-50' : ''}">
            <a href="javascript:void(0)" class="page-link page-btn"
               data-page="${page > 1 ? page - 1 : 1}">
               Prev
            </a>
        </li>
    `);

    // FIRST
    if (start > 1) {
        container.append(`
            <li class="page-item">
                <a href="javascript:void(0)" class="page-link page-btn" data-page="1">1</a>
            </li>
        `);

        if (start > 2) {
            container.append(`<li><span class="page-link">...</span></li>`);
        }
    }

    // MIDDLE
    for (let i = start; i <= end; i++) {
        container.append(`
            <li class="page-item ${i === page ? 'active' : ''}">
                <a href="javascript:void(0)" class="page-link page-btn" data-page="${i}">
                    ${i}
                </a>
            </li>
        `);
    }

    // LAST
    if (end < totalPages) {
        if (end < totalPages - 1) {
            container.append(`<li><span class="page-link">...</span></li>`);
        }

        container.append(`
            <li class="page-item">
                <a href="javascript:void(0)" class="page-link page-btn" data-page="${totalPages}">
                    ${totalPages}
                </a>
            </li>
        `);
    }

    // NEXT
    container.append(`
        <li class="page-item ${page === totalPages ? 'opacity-50' : ''}">
            <a href="javascript:void(0)" class="page-link page-btn"
               data-page="${page < totalPages ? page + 1 : totalPages}">
               Next
            </a>
        </li>
    `);
}


// CLICK

$(document).on('click', '.page-btn', function (e) {

    e.preventDefault();

    let page = parseInt($(this).attr('data-page'));

    console.log("Clicked Page:", page); // ✅ DEBUG

    if (!page || page === currentPage) return;

    currentPage = page;

    fetchData(page);
});

$(document).on('click', '.edit', function () {

    let data = $(this).data('all');

    if (typeof data === 'string') {
        data = JSON.parse(data);
    }

    // ✅ Fill normal fields
    Object.keys(data).forEach(key => {

        let fieldId = key === 'name' ? 'f_name' : key;
        let el = $('#' + fieldId);

        if (el.length) {

            if (['photo','id_proof','address_proof'].includes(key)) {
                el.attr('src', data[key] || '');
            }

            else if (key === 'standard') {
                if (data[key]) {
                    let values = data[key].split(',');
                    $('#standard').val(values).trigger('change');
                }
            }

            else {
                el.val(data[key] ?? '');
            }
        }
    });

    // ✅ INIT select2
    $('#standard').select2({
        dropdownParent: $('#edit_modal'),
        width: '100%'
    });

    // ✅ FETCH CUSTOM FIELDS (NEW 🔥)
    if (data.id) {

        $.ajax({
            url: '/get-admission-details/' + data.id,
            type: 'GET',
            success: function (res) {

                if (res.custom_fields) {

                    Object.keys(res.custom_fields).forEach(function(field_id){

                        let value = res.custom_fields[field_id];

                        if ($('#custom_fields_' + field_id).length) {
    $('#custom_fields_' + field_id).val(value);
}
                    });
                }
            }
        });
    }

    $('#edit_modal').modal('show');
});


$(document).on('change', '.StatusSwitch', function () {

    let isChecked = $(this).is(':checked');
    let switchLabel = $(this).val();
    let checkedVal = isChecked ? 1 : 0;

    let formData = new FormData();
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
        success: function () {
            swal("Status Updated Successfully", "", "success");
            fetchData(currentPage);
        }
    });
});


$(document).on('click', '.delete', function () {

    let id = $(this).data('id');

    if ($('#plan').val() !== 'Premium') {
        $('#getpremiummodal').modal('show');
        return;
    }

    swal({
        title: "Are you sure?",
        text: "This admission will be permanently deleted!",
        icon: "warning",
        buttons: ["Cancel", "Yes, Delete"],
        dangerMode: true,
    })
    .then((willDelete) => {

        if (willDelete) {

            $.ajax({
                url: "{{url('delete_admission')}}",
                type: "POST",
                data: {
                    deleted_id: id,
                    _token: "{{ csrf_token() }}"
                },

                success: function () {

                    swal("Deleted Successfully!", "", "success");

                    // 🔄 reload table
                    fetchData(currentPage);
                },

                error: function () {
                    swal("Something went wrong!", "", "error");
                }
            });

        }
    });
});

$(document).on('change', '.courseStatusSwitch', function () {

    let isChecked = $(this).is(':checked');
    let switchLabel = $(this).val();
    let checkedVal = isChecked ? 1 : 0;

    let formData = new FormData();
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
        success: function () {
            swal("Course Status Updated Successfully", "", "success");
            fetchData(currentPage);
        }
    });
});

$(document).on('click', '.add_remark', function () {

    let id = $(this).data('id');
    let student_remarks = $(this).data('student_remarks');

    $('#remark_id').val(id);

    $('#student_remarks').val(
        student_remarks && student_remarks !== 'null' ? student_remarks : ''
    );

    if ($('#plan').val() === 'Premium') {
        $('#remarkModal').modal('show');
    } else {
        $('#getpremiummodal').modal('show');
    }
});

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

$(document).on('click', '.uprade_btn', function () {

    let id = $(this).data('id');
    let fee_due = $(this).data('fee_due');

    $('#upgrade_id').val(id);

    if ($('#plan').val() === 'Premium') {

    
            $('#upgradeModal').modal('show');
        

    } else {
        $('#getpremiummodal').modal('show');
    }
});


$('#exportButtonExcel').click(function () {

    let affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
            affiliate_id: affiliate_id,
            data_name: "admission_list",

            source: filters.source,
            session_name: filters.session_name,
            from_date: filters.fromDate,
            to_date: filters.toDate,
            class_type: filters.class_type,
            section: filters.section,
            transferto: filters.transferto,
            searchKeyword: filters.search
        },

        success: function(result) {

            if (!result.data) return;

            // 📊 CREATE WORKBOOK
            let workbook = XLSX.utils.book_new();

            // 🧹 CLEAN DATA
            let cleanedData = result.data.map((row, index) => {

                let cleanedRow = {};

                Object.keys(row).forEach(key => {

                    let value = row[key];

                    if (typeof value === 'string') {
                        value = value.replace(/<a\b[^>]*>(.*?)<\/a>/gi, '$1');
                    }

                    cleanedRow[key] = value;
                });

                // Add serial number
                cleanedRow["Sr No"] = index + 1;

                return cleanedRow;
            });

            // 📄 SHEET
            let worksheet = XLSX.utils.json_to_sheet(cleanedData);
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Admission');

            // 📦 FILE
            let excelData = XLSX.write(workbook, {
                bookType: 'xlsx',
                type: 'array'
            });

            let blob = new Blob([excelData], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });

            let isAndroid = /Android/i.test(navigator.userAgent);

            // 📲 ANDROID FIX
            if (isAndroid) {

                let formData = new FormData();
                formData.append('file', blob, 'Admission.xlsx');
                formData.append('affiliate_id', affiliate_id);

                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,

                    success: function(res) {
                        if (res.data) {
                            let a = document.createElement('a');
                            a.href = res.data;
                            a.download = 'Admission.xlsx';
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                        }
                    }
                });

            } else {
                // 💻 NORMAL DOWNLOAD
                saveAs(blob, 'Admission.xlsx');
            }
        }
    });
});


// =======================
// 📄 EXPORT PDF (FIXED)
// =======================

$('#exportButtonPdf').click(function () {

    let affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
            affiliate_id: affiliate_id,
            data_name: "admission_list",

            // ✅ filters
            source: filters.source,
            session_name: filters.session_name,
            from_date: filters.fromDate,
            to_date: filters.toDate,
            class_type: filters.class_type,
            section: filters.section,
            transferto: filters.transferto,
            searchKeyword: filters.search
        },

        success: function (res) {

            if (!res.data || res.data.length === 0) return;

            const doc = new jsPDF('l', 'mm', 'a4');

            // 🧾 TITLE
            doc.setFontSize(14);
            doc.text("Admission Report", 14, 15);

            doc.setFontSize(8);

            // 📊 FULL DATA ROWS
            let rows = res.data.map((d, i) => [
                i + 1,
                d.name ?? '',
                d.phone ?? '',
                d.standard ?? '',
                d.admission_no ?? '',
                d.roll_no ?? '',
                d.session_name ?? '',
                d.source ?? '',
                d.category ?? ''
            ]);

            // 🧠 HEADERS
            let headers = [[
                "Sr No",
                "Name",
                "Phone",
                "Course",
                "Admission No",
                "Roll No",
                "Session",
                "Source",
                "Category"
            ]];

            doc.autoTable({
                head: headers,
                body: rows,
                startY: 20,

                theme: 'grid',

                styles: {
                    fontSize: 8,
                    cellPadding: 2
                },

                headStyles: {
                    fillColor: [22, 160, 133],
                    textColor: [255, 255, 255],
                    fontStyle: 'bold'
                },

                alternateRowStyles: {
                    fillColor: [245, 245, 245]
                }
            });

            // 📲 ANDROID SUPPORT
            let isAndroid = /Android/i.test(navigator.userAgent);

            if (isAndroid) {

                let pdfBlob = doc.output('blob');

                let formData = new FormData();
                formData.append('file', pdfBlob, 'Admission.pdf');
                formData.append('affiliate_id', affiliate_id);

                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,

                    success: function(response) {
                        if (response.data) {
                            let a = document.createElement('a');
                            a.href = response.data;
                            a.download = 'Admission.pdf';
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                        }
                    }
                });

            } else {
                // 💻 NORMAL DOWNLOAD
                doc.save("Admission.pdf");
            }
        }
    });
});



// Add 

        $('.add_new').on('click', function(e) {


   $('#add_modal').on('shown.bs.modal', function () {
        $('.select2').select2({
            dropdownParent: $('#add_modal'),
            placeholder: "Select",
            allowClear: true,
            width: '100%'
        });
    });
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
if (data.success === true || data.success === 'success') {
$('#add_modal').modal('hide');
$('#add_form')[0].reset();
fetchData();
swal("Admission Added Successfully", "", "success");
} else {
swal("Submission Error!", data.message || "Failed to add admission", "error");
}
$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Could not save admission", "error");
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
fetchData(currentPage);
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



// QR 

// Force Download QR Code
// Copy Public Link 
$(document).on('click', '.copy_public_link', function(e) {
    e.preventDefault();
    var link = $(this).data('link');
    
    // 1. Try Modern Clipboard API (Best for modern browsers)
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(link).then(function() {
            swal("Copied!", "Public admission form link copied to clipboard.", "success");
        }).catch(function(err) {
            console.error("Clipboard API failed: ", err);
            fallbackCopy(link);
        });
    } else {
        // 2. Fallback for older browsers or HTTP connections
        fallbackCopy(link);
    }
});

// Fallback function
function fallbackCopy(textToCopy) {
    var tempInput = $("<input>");
    $("body").append(tempInput);
    tempInput.val(textToCopy).select();
    
    try {
        document.execCommand("copy");
        swal("Copied!", "Public admission form link copied to clipboard.", "success");
    } catch (err) {
        console.error("Fallback copy failed: ", err);
        swal("Error", "Could not copy the link. Please copy it manually.", "error");
    }
    
    tempInput.remove();
}


$(document).on('click', '.download_qr_btn', function() {
    let imageUrl = $(this).data('url');
    let fileName = "QR_Code.png";

    // Fetch image as blob to ensure cross-origin download works smoothly
    fetch(imageUrl)
        .then(response => response.blob())
        .then(blob => {
            let blobUrl = window.URL.createObjectURL(blob);
            let a = document.createElement('a');
            a.href = blobUrl;
            a.download = fileName;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(blobUrl);
        })
        .catch(error => {
            console.error('Error downloading QR code:', error);
            swal("Error", "Failed to download QR code", "error");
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

@else
 <script>
window.location = "{{ url('admin/login')}}";
</script>
@endif