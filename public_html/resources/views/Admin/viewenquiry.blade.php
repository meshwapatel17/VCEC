@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
try {
    $sources = DB::table('app_program_enquiry_source')
        ->where('affiliate_id', $adminlogin->id)
        ->orderBy('created_at', 'desc')
        ->get();
} catch (\Exception $e) {
    $sources = collect();
}

try {
    $enquiry_reason = DB::table('app_program_enquiry_reason')
        ->where('affiliate_id', $adminlogin->id)
        ->orderBy('created_at', 'desc')
        ->get();
} catch (\Exception $e) {
    $enquiry_reason = collect();
}
    
try {
    $enquiry = DB::table('app_program_enquiries')
        ->where('affiliate_id', $adminlogin->id)
        ->where('delete_status','=','0')
        ->where('direct_admission','=', '0')
        ->orderBy('id', 'desc')
        ->get();
        
    $active_enquiry = DB::table('app_program_enquiries')
        ->where('affiliate_id', $adminlogin->id)
        ->where('direct_admission','=', '0')
        ->where('delete_status','=','0')
        ->where('status','=','Active')
        ->count();
        
    $inactive_enquiry = DB::table('app_program_enquiries')
        ->where('affiliate_id', $adminlogin->id)
        ->where('status','=','Inactive')
        ->where('direct_admission','=', '0')
        ->where('delete_status','=','0')
        ->count();
        
    $done_enquiry = DB::table('app_program_enquiries')
        ->where('affiliate_id', $adminlogin->id)
        ->where('delete_status','=','0')
        ->where('direct_admission','=', '0')
        ->where('status','=','Done')
        ->count();
        
    $rejected_enquiry = DB::table('app_program_enquiries')
        ->where('affiliate_id', $adminlogin->id)
        ->where('delete_status','=','0')
        ->where('direct_admission','=', '0')
        ->where('status','=','Rejected')
        ->count();
} catch (\Exception $e) {
    $enquiry = collect();
    $active_enquiry = 0;
    $inactive_enquiry = 0;
    $done_enquiry = 0;
    $rejected_enquiry = 0;
}
    
try {
    $plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();
} catch (\Exception $e) {
    $plan = null;
}

try {
    $admission_location= DB::table('app_program_student_location')->where('affiliate_id',$adminlogin->id)->get();
} catch (\Exception $e) {
    $admission_location = collect();
}

 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));


@endphp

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
    
<input type="hidden"  id="institute_name" value="{{$adminlogin->business_name}}"   />
<input type="hidden"  id="institute_phone" value="{{$adminlogin->contact ?? ''}}"   />
<input type="hidden"  id="website" value="/{{$adminlogin->url_slug}}"   />
        <section class="main" style="">
      
           <!-- Begin Page Content -->


                    <!-- DataTales Example -->
                    <div class="card shadow mb-2">
                        <div class="row" style="border-bottom:1px solid #ebebeb;">
         <div class="col-lg-3 p-4 mb-0">
             
             <div class="card" >
  <div class="card-body">
    <h5 class="card-title">Active  
</h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/glassmorphism/48/toggle-on.png" alt="toggle-on"/>   &ensp;<span style="  font-size: 20px;font-weight: 600;" id="active_enq">{{$active_enquiry ?? '0'}}</span></p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-4 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Inactive  </h5>
    <p class="card-text">  <img width="48" height="48" src="https://img.icons8.com/glassmorphism/48/toggle-off.png" alt="toggle-off"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" id="notactive_enq">{{$inactive_enquiry ?? '0'}}</span>  </p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-4 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Total Admission <br></h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/checkmark.png" alt="checkmark"/> &ensp;<span style="  font-size: 20px;font-weight: 600;" id="done_enq">{{$done_enquiry ?? '0'}}</span></p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-4 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Rejected  </h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/delete-sign.png" alt="delete-sign"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" id="rejected_enq">{{$rejected_enquiry ?? '0'}}</span></p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-4 mb-0">
               <div class="card" >
             
              <div class="text-center" style="border-left: 1px solid #ebebeb; padding-left: 15px;">
                <!-- Auto-generated QR Code via API -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=https://ascentinstitute.co.in/ascent/enquiry" alt="QR Code" style="width: 65px; height: 65px; border: 1px solid #ddd; border-radius: 4px; padding: 2px;">
                
                <!-- Action Buttons (Copy & Download) -->
                <div class="mt-2 d-flex justify-content-center" style="gap: 5px;">
                    <button class="btn btn-sm btn-outline-primary copy_public_link" data-link="https://ascentinstitute.co.in/ascent/enquiry" title="Copy Link">
                        🔗 Copy
                    </button>
                    <!-- Download button grabs a higher resolution 500x500 QR code -->
                    <button class="btn btn-sm btn-outline-success download_qr_btn" data-url="https://api.qrserver.com/v1/create-qr-code/?size=500x500&data=https://ascentinstitute.co.in/ascent/enquiry" title="Download QR">
                        ⬇️ Save
                    </button>
                </div>
            </div>
     
         </div>
         </div>
        
    </div>
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                         
                                         <div class="col-lg-3">
                                             <label class="form-label">Enquiry Source</label>
                                             <select class="form-select" id="enquirySource" aria-label="Default select example">
                                                 
  <option selected disabled>Source</option>
@foreach($sources as $index => $data)
  <option value="{{$data->source}}" >{{$data->source}}</option>
@endforeach
</select>
                                         </div>
                                          @if($adminlogin->id == '2834')
                                                                  <div class="form-group mb-2 col-md-3">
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
                                         <div class="col-lg-3">
                                             <label class="form-label">Enquiry For</label>
                                             <select class="form-control" id="searchsubject" aria-label="Default select example">
     <option selected disable>Select</option>
   <option value="Course" >Course</option>
     <option value="Training">Training</option>
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
                                         </div>
                                         <div class="col-lg-3">
<label class="form-label">Enquiry From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-3">
<label class="form-label">Enquiry To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         
                                                                                  <div class="col-lg-3">
                                             <label class="form-label">Enquiry Status</label>
                                             <select class="form-select" aria-label="Default select example" id="enquiryStatus">
                                                 
  <option selected disabled>Status</option>
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
                                         </div>
                                         <div class="col-lg12">
                                             <div class="d-flex mt-2" style="  justify-content: end;">
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>
                                                 <button class="btn " id="searchButton" style="background:#000000;color:#ffffff;" >Search</button>
                                                 
                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Admission  Enquiries  (<span id="total_inq">0</span>)</b>
                                            @if(!empty($plan))
                                                                                       @if(($plan->package) == 'Premium' || ($plan->package) == 'Free Trial')
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_admission" >Add New+</a> 
@else
 <a href="javascript:void(0);"   class="btn btn-primary btn-sm all_plan_modal" >Add New+</a> 
@endif
                                            @else
<a href="javascript:void(0);"   class="btn btn-primary btn-sm all_plan_modal" >Add New+</a> 

@endif
    
    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row mb-2">
                                 
                                    <div class="col-lg-8">
                                                                               <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."    />  

                                    </div>
                                    
                                     <div class="col-lg-4">
                                       <a href="javascript:void(0);" style="  width: max-content;" class="me-3" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                </div>
                                
                                   
                                </div>
                            <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                         <th>Action</th>
                                          <th>Status</th>
                                         <th style="white-space: pre !important;">Move</th>
                                         <th style="white-space: pre !important;">Share On</th>
                                        <th>Source</th>
                                        <th style="white-space: pre !important;">Enquiry Date</th>
                                        <th style="white-space: pre !important;">Follow Up Date</th>
                                       
                                       
                                           @if($adminlogin->id == '2834')
                                            <th style="white-space: pre !important;">First Name</th>
                                              <th style="white-space: pre !important;">Last Name</th>
                                              
                                              @else
                                             <th style="white-space: pre !important;">Student Name</th>
                                              @endif
                                        <th>Mobile</th>
                                        <th style="white-space: pre !important;">From Staff</th>
                                        <th style="white-space: pre !important;">Demo Taken</th>
                                        <th style="white-space: pre !important;">Enquiry Category</th>
                                        <th style="white-space: pre !important;">Enquiry For</th>
                                        <th style="white-space: pre !important;">Remark</th>
                                       
                                    
                            
                                           
                                          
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
            <!--Add Modal   -->
 <div class="modal fade" id="modal_enquiry" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add New Enquiry   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>    

<div class="modal-body">
<div class="contact-cotant">

<div class="contact_form">
<form method="post" id="admission_enquiry_form">

@csrf
<input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<div class="row">
    
    @if($adminlogin->id == '2834')
<div class="form-group mb-2 col-md-6">
<label class="form-label">First Name</label>
<input class="form-control"  type="text" name="name"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Last Name</label>
<input class="form-control"  type="text" name="l_name"   required placeholder=""/>
<span class="Error"></span>
</div>
@else


<div class="form-group mb-2 col-md-6">
<label class="form-label">Name</label>
<input class="form-control"  type="text" name="name"   required placeholder=""/>
<span class="Error"></span>
</div>

@endif

<div class="form-group mb-2 col-md-6">
     <label class="form-label">Email</label>
<input class="form-control" type="email" name="email"  placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label">Phone</label>
<input class="form-control" type="text" name="phone"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  title="Exact 10 Digits"  minlength="10" maxlength="10"  placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label"> ENQUIRE FOR COURSE OR CLASS</label>
 <select class="form-control" name="subject" aria-label="Default select example">
     <option selected disable>Select</option>
   <option value="Course" >Course</option>
     <option value="Training">Training</option>
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
 @if($adminlogin->id == '2834')
<div class="form-group mb-2 col-md-6">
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
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
    <select class="form-control" name="source" aria-label="Default select example">
         <option selected disable>Select</option>
@foreach($sources as $index => $data)
  <option value="{{$data->source}}" {{ $index == 0 ? 'selected' : '' }}>{{$data->source}}</option>
@endforeach

</select>


</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>

<div class="form-group mb-2 col-md-6">
    <label class="form-label">Demo Taken</label>
<select class="form-control" name="demo_taken"   aria-label="Default select example">
  <option selected disabled>Select</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Category</label>
<select class="form-control" name="enquiry_category" id="enquiry_category" aria-label="Default select example">
  <option selected disabled>Select</option>
  <option value="Hot">Hot</option>
  <option value="Cold">Cold</option>
  <option value="Medium">Medium</option>
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label" >City</label>
    <input class="form-control" type="text" name="city"   placeholder=""/>

</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label" >State</label>
 <input class="form-control" type="text" name="state"  placeholder=""/>
</div>
<div class="col-md-12 form-group mb-2">
    <label class="form-label" >Address</label>
<textarea id="form_message" name="address" class="form-control "  rows="2" placeholder="Address" /></textarea>
</div>
<div class="col-md-12 form-group mb-2">
     <label class="form-label" >Remark</label>
<textarea id="form_message" name="message" class="form-control "  rows="3" placeholder="Remark" /></textarea>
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
  <!--Add Modal   -->
  
  <!--Edit Modal-->
  
   <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
<div class="modal-content">
        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Enquiry   </h1>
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
@if($adminlogin->id == '2834')
<div class="form-group mb-2 col-md-6">
<label class="form-label">First Name</label>
<input class="form-control"  type="text" name="name" id="name"   required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Last Name</label>
<input class="form-control"  type="text" name="l_name" id="l_name"   required placeholder=""/>
<span class="Error"></span>
</div>
@else
<div class="form-group mb-2 col-md-6">
<label class="form-label">Name</label>
<input class="form-control"  type="text" name="name" id="name"   required placeholder=""/>
<span class="Error"></span>
</div>

@endif

<div class="form-group mb-2 col-md-6">
     <label class="form-label" >Email</label>
<input class="form-control" type="email" name="email" id="email"   placeholder="Email"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
     <label class="form-label" >Phone</label>
<input class="form-control" type="text" name="phone" id="phone" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"  title="Exact 10 Digits"  minlength="10" maxlength="10"  placeholder="Phone"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
  <label class="form-label">Enquiry For</label>
 <select class="form-control" name="subject" id="subject" aria-label="Default select example">
        @foreach($enquiry_reason as $data)
  <option value="{{$data->reason}}">{{$data->reason}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Date</label>
<input class="form-control" type="date" name="enquiry_date" id="enquiry_date" title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>

 @if($adminlogin->id == '2834')
<div class="form-group mb-2 col-md-6">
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
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Follow Up Date</label>
<input class="form-control" type="date" name="follow_date" id="follow_date"  title="letters only"   placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-4" style="display:none;">
    <label class="form-label">Next Follow Up Date</label>
<input class="form-control" type="date" name="next_date" id="next_date"  title="letters only"    placeholder="Enquiry Date"/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Source</label>
 <select class="form-control" name="source" id="source"aria-label="Default select example">
        @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Status</label>
<select class="form-control" name="status" id="status" aria-label="Default select example">
  <option value="Active">Active</option>
  <option value="Inactive">Inactive</option>
  <option value="Done">Done</option>
  <option value="Rejected">Rejected</option>
</select>
</div>

<div class="form-group mb-2 col-md-6">
    <label class="form-label">Demo Taken</label>
<select class="form-control" name="demo_taken"  id="demo_taken" aria-label="Default select example">
  <option selected disabled>Select</option>
  <option value="Yes">Yes</option>
  <option value="No">No</option>
</select>
</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label">Enquiry Category</label>
<select class="form-control" name="enquiry_category" id="enquiry_category" aria-label="Default select example">
  <option selected disabled>Select</option>
  <option value="Hot">Hot</option>
  <option value="Cold">Cold</option>
  <option value="Medium">Medium</option>
</select>
</div>

<div class="form-group mb-2 col-md-6">
    <label class="form-label" >City</label>
    <input class="form-control" type="text" name="city" id="city"   placeholder=""/>

</div>
<div class="form-group mb-2 col-md-6">
    <label class="form-label" >State</label>
 <input class="form-control" type="text" name="state" id="state"  placeholder=""/>
</div>
<div class="col-md-12 form-group mb-2">
       <label class="form-label" >Address</label>
<textarea  name="address" class="form-control "  id="address"   rows="2" placeholder="Address" /></textarea>
</div>
<div class="col-md-12 form-group mb-2">
       <label class="form-label" >Remark</label>
<textarea  name="message" id="message" class="form-control "  rows="3"  /></textarea>
</div>
<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact" >Update Now</button>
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
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record   </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="delete_yes">
              @csrf
      <div class="modal-body">
         
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->
 <!--Count Follow Up Modal-->
<!-- Modal -->
<div class="modal fade" id="CountModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Follow Up </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-center" style="font-size:20px;">You have missed <span  id="missed_count"> </span> Follow Up</p>
         <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="missedfollowup_table" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                         <th style="white-space: pre !important;">Name</th>
    
                                        <th style="white-space: pre !important;"> Email</th>
                                        <th style="white-space: pre !important;">Contact</th>
                                        <th style="white-space: pre !important;">Follow Up Date</th>
                                       
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                      
  

                                      
                                    </tbody>
                                </table>
                                
   
                            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Understood</button>
      </div>
    </div>
  </div>
</div>
<!--Count Follow Up Modal-->
  <!--Move Modal Start -->
  <div class="modal fade" id="moveModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
                   <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Move to Admission    </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
       <form method="POST" id="move_yes">
              @csrf
      <div class="modal-body">
         
              
                   <input type="hidden" name="id" id="move_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">Are you sure to move this record to Admission List,this process can not be undo</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="moved">Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>
  <!--Move Modal End-->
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
     let plan = $('#plan').val();
       // Ensure jsPDF and autoTable are available in the global scope
        const { jsPDF } = window.jspdf;
       var currentPage = 1;
       var source='';
       var fromDate ='';
       var toDate ='';
       var status ='';
       var locationsearch='';
       var searchKeyword='';
       
       
       
$(document).ready(function() {
    var currentFilter = '';

    $('.search_data').keyup(function() {
         searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_enquiry_api(currentPage, searchKeyword);
        } else {
            view_enquiry_api(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
        source = $('#enquirySource').val();
        searchsubject = $('#searchsubject').val();
        fromDate = $('#enquiryFromDate').val();
        toDate = $('#enquiryToDate').val();
        status = $('#enquiryStatus').val();
        locationsearch = $('#locationsearch').val();
        searchKeyword = $('.search_data').val();
    

        view_enquiry_api(currentPage, searchKeyword, source,locationsearch,searchsubject, fromDate, toDate, status);
    });

    $('#resetButton').on('click', function() {
        $('#enquirySource').val('Source');
        $('#searchsubject').val('Select');
        $('#locationsearch').val('Select');
        $('#enquiryFromDate').val('');
        $('#enquiryToDate').val('');
        $('#enquiryStatus').val('');
        $('.search_data').val('');
          source='';
        fromDate ='';
        toDate ='';
        locationsearch ='';
        status ='';
        searchKeyword='';

        view_enquiry_api(1);
    });
    view_enquiry_api(); // Initial load

  
});
let modalShown = false;
  function view_enquiry_api(page = 1, search = '', source = '',locationsearch='',searchsubject='', fromDate = '', toDate = '', status = '') {
    var affiliate_id = $("#affiliate_id").val();
    var search_data = search || $("#search_data").val();

    $.ajax({
        url: "{{ url('partner/view_enquiry_api') }}",
        type: 'POST',
        data: {
            affiliate_id: affiliate_id,
            search: search_data,
            page: page,
            source: source,
            subject: searchsubject,
            location: locationsearch,
            from_date: fromDate,
            to_date: toDate,
            status: status
        },
        success: function(response) {
            var tbody = $('#myTable_enq tbody');
            var pagination = $('#pagination');

            var result = response.data;
            var statusCounts = response.statusCounts;

$('#active_enq').text(statusCounts.Active || 0);
$('#notactive_enq').text(statusCounts.Inactive || 0);
$('#done_enq').text(statusCounts.Done || 0);
$('#rejected_enq').text(statusCounts.Rejected || 0);
let followcount = 0;
let followdata = response.followup_data;
            $('#total_inq').text(response.total);
            console.log(result);

            tbody.empty();
            pagination.empty();

            var total_enquiries = response.total;
            var per_page = response.per_page;
            currentPage =response.current_page;
            lastPage =response.last_page;
            var start_serial_number = total_enquiries - ((page - 1) * per_page);

            result.forEach(function(data, index) {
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
                        button_status = '<button style="white-space: pre !important;" class="btn btn-sm btn-info" style="width: -webkit-fill-available;">No Action</button>';
                        break;
                }
                
    let new_enq_date = data.enquiry_date 
    ? new Date(data.enquiry_date).toLocaleDateString('en-GB').replace(/\//g, '-') 
    : 'Not Available';


                let source_data = data.source || 'Not Available';
                let followup_date = data.follow_date || 'Not Available';
                





let show_names ='';

 if(affiliate_id == '2834'){
        
        show_names =`<td><span>${data.name ?? '-'}</span></td><td><span>${data.l_name ?? '-'}</span></td>`;
    }else{
        
        show_names =`<td><span>${data.name ?? '-'}</span></td>`;
    }
    
    
let show_demo ='';

if(data.demo_taken == 'Yes'){
    
    show_demo =`<a href="javascript:void(0);" class="btn btn-sm btn-success">Yes</sapan>`;
}else if(data.demo_taken == 'No'){
    
     show_demo =`<a href="javascript:void(0);" class="btn btn-sm btn-danger">No</sapan>`;
}else{
    
    show_demo =`<a href="javascript:void(0);" class="btn btn-sm btn-dark">Not_Avilable</sapan>`;
}

let show_enquiry_category ='';

if(data.enquiry_category == 'Hot'){
    
    show_enquiry_category =`<a href="javascript:void(0);" class="btn btn-sm btn-danger">Hot</sapan>`;
}else if(data.enquiry_category == 'Medium'){
    
   show_enquiry_category =`<a href="javascript:void(0);" class="btn btn-sm btn-info">Medium</sapan>`; 
}else if(data.enquiry_category == 'Cold'){
    
   show_enquiry_category =`<a href="javascript:void(0);" class="btn btn-sm btn-secondary">Cold</sapan>`;  
}else{
    
    show_enquiry_category =`<a href="javascript:void(0);" class="btn btn-sm btn-dark">Not_Avilable</sapan>`;
}


                tbody.append(`
                    <tr>
                        <td>${start_serial_number - index}</td>
                        <td class="d-flex" style="gap:5px;">
                            <a href="javascript:void(0);" class="edit" data-enquiry_category="${data.enquiry_category}" data-demo_taken="${data.demo_taken}" data-l_name="${data.l_name}" data-location="${data.location}" data-address="${data.address}" data-state="${data.state}"  data-city="${data.city}"    data-id="${data.id}" data-name="${data.name}" data-email="${data.email}"
                            data-phone="${data.phone}" data-enquiry_date="${data.enquiry_date}" data-follow_date="${data.follow_date}" data-next_date="${data.next_date}"
                            data-source="${data.source}" data-status="${data.status}" data-subject="${data.subject}" data-message="${data.message}">
                                <img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/>
                            </a>
                            <a href="javascript:void(0);" data-id="${data.id}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
                        </td>
                        <td>${button_status}</td>
                        <td class="text-center" title="Move to Admission"><a href="javascript:void(0);" class="moved_to_admission" data-id="${data.id}"><img width="24" height="24" src="https://img.icons8.com/material/24/hand-drag.png" alt="hand-drag"/></a></td>
                        <td class="text-center" title="Share On Whatsapp"><a href="javascript:void(0);" class="share_to_whatsapp" data-phone="${data.phone}" data-name="${data.name}" data-course="${data.subject}"><img width="24" height="24" src="https://img.icons8.com/color/24/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>
                        <td style="white-space: pre !important;">${source_data}</td>
                        <td style="white-space: pre !important;">${new_enq_date}</td>
                        <td style="white-space: pre !important;">${followup_date}</td>
                        
                        ${show_names}
                        <td>${data.phone ?? ''}</td>
                        <td style="white-space: pre !important;">${data.staff_name ?? ''}</td>
                        <td>${show_demo}</td>
                        <td>${show_enquiry_category}</td>
                        <td style="white-space: pre !important;">${data.subject ?? ''}</td>
                        <td style="white-space: pre !important;">${data.message ?? ''}</td>
                    </tr>
                `);
                
                
            });
            
console.log(followdata);
let tbodymissed = $('#missedfollowup_table tbody');
tbodymissed.empty();

 followdata.forEach(function(datam, index) {
             
                tbodymissed.append(`
                    <tr>
                        <td>${index + 1 }</td>
                  
                        <td style="white-space: pre !important;">${datam.name}</td>
                        <td style="white-space: pre !important;">${datam.email ?? ''}</td>
                    
                        <td>${datam.phone}</td>
                        <td>${datam.follow_date}</td>
             
                    </tr>
                `);
            });

 // Show modal only the first time the function runs
    if (!modalShown && Array.isArray(followdata) && followdata.length > 0) {  // use length to check empty array [web:25][web:32]
    $('#CountModal').modal('show');                                       // Bootstrap modal show method [web:3]
    modalShown = true;
}
       // Function to handle the pagination links with ellipsis (1 2 ... 7 8)
function generatePaginationLinks(currentPage, lastPage, searchKeyword, source,locationsearch,searchsubject, fromDate, toDate, status) {
    let pagination = $('#pagination'); // assuming pagination is a container for pagination links
    pagination.html(''); // Clear existing pagination
    source = source || ''; 
    status = status || '';
    // Show the first two pages
    if (currentPage > 3) {
        pagination.append(`
            <li class="page-item">
                <a class="page-link" href="javascript:void(0);" onclick="view_enquiry_api(1, '${searchKeyword}', '${source}','${locationsearch}','${searchsubject}', '${fromDate}', '${toDate}', '${status}')">1</a>
            </li>
            <li class="page-item">
                <a class="page-link" href="javascript:void(0);" onclick="view_enquiry_api(2, '${searchKeyword}', '${source}','${locationsearch}','${searchsubject}', '${fromDate}', '${toDate}', '${status}')">2</a>
            </li>
            <li class="page-item disabled"><a class="page-link">...</a></li>
        `);
    }

    // Show the current page and two pages before and after it
    for (let i = Math.max(1, currentPage - 2); i <= Math.min(lastPage, currentPage + 2); i++) {
        pagination.append(`
            <li class="page-item ${i === currentPage ? 'active' : ''}">
                <a class="page-link" href="javascript:void(0);" onclick="view_enquiry_api(${i}, '${searchKeyword}', '${source}','${locationsearch}','${searchsubject}', '${fromDate}', '${toDate}', '${status}')">${i}</a>
            </li>
        `);
    }

    // Show the last two pages
    if (currentPage < lastPage - 2) {
        pagination.append(`
            <li class="page-item disabled"><a class="page-link">...</a></li>
            <li class="page-item">
                <a class="page-link" href="javascript:void(0);" onclick="view_enquiry_api(${lastPage - 1}, '${searchKeyword}', '${source}','${locationsearch}','${searchsubject}', '${fromDate}', '${toDate}', '${status}')">${lastPage - 1}</a>
            </li>
            <li class="page-item">
                <a class="page-link" href="javascript:void(0);" onclick="view_enquiry_api(${lastPage}, '${searchKeyword}', '${source}','${locationsearch}', '${fromDate}','${searchsubject}', '${toDate}', '${status}')">${lastPage}</a>
            </li>
        `);
    }
}

// Call this function where you handle pagination
if (response.last_page > 1) {
    generatePaginationLinks(response.current_page, response.last_page, searchKeyword, source,locationsearch,searchsubject, fromDate, toDate, status);
}

               

            // Edit Enquiry
            $('.edit').on('click', function(e) {
                var id = $(this).attr("data-id");
                var name = $(this).attr("data-name");
                var email = $(this).attr("data-email");
                var phone = $(this).attr("data-phone");
                var enquiry_date = $(this).attr("data-enquiry_date");
                var follow_date = $(this).attr("data-follow_date");
                var next_date = $(this).attr("data-next_date");
                var source = $(this).attr("data-source");
                var status = $(this).attr("data-status");
                var subject = $(this).attr("data-subject");
                var message = $(this).attr("data-message");
                var city = $(this).attr("data-city");
                var state = $(this).attr("data-state");
                var address = $(this).attr("data-address");
                var location = $(this).attr("data-location");
                var l_name = $(this).attr("data-l_name");
                var demo_taken = $(this).attr("data-demo_taken");
                var enquiry_category = $(this).attr("data-enquiry_category");

                $('#id').val(id);
                $('#name').val(name);
                  $('#email').val(email && email !== 'null' ? email : '');
                   $('#phone').val(phone && phone !== 'null' ? phone : '');
                   $('#l_name').val(l_name && l_name !== 'null' ? l_name : '');
                $('#enquiry_date').val(enquiry_date);
                $('#follow_date').val(follow_date);
                $('#next_date').val(next_date);
                $('#source').val(source);
                $('#status').val(status);
                $('#subject').val(subject);
                  $('#message').val(message && message !== 'null' ? message : '');
                  $('#city').val(city && city !== 'null' ? city : '');
                  $('#state').val(state && state !== 'null' ? state : '');
                  $('#address').val(address && address !== 'null' ? address : '');
                  $('#location').val(location && location !== 'null' ? location : '');
                  $('#demo_taken').val(demo_taken && demo_taken !== 'null' ? demo_taken : '');
                  $('#enquiry_category').val(enquiry_category && enquiry_category !== 'null' ? enquiry_category : '');
             

                if(plan == 'Premium' || plan == 'Free Trial' ) {
                    $('#edit_modal').modal('show');
                } else {
                    $('#getpremiummodal').modal('show');
                }
            });

            // Delete Enquiry
            $('.delete').on('click', function(e) {
                var id = $(this).attr("data-id");
                $('#deleted_id').val(id);

                if(plan == 'Premium' || plan == 'Free Trial' ) {
                    $('#deleteModal').modal('show');
                } else {
                    $('#getpremiummodal').modal('show');
                }
            });

            // Moved to Admission
            $('.moved_to_admission').on('click', function(e) {
                var id = $(this).attr("data-id"); 
                $('#move_id').val(id);

                if(plan == 'Premium' || plan == 'Free Trial' ) {
                    $('#moveModal').modal('show');
                } else {
                    $('#getpremiummodal').modal('show');
                }
            });
            
$(document).on('click', '.share_to_whatsapp', function() {
    // Get dynamic data
    var studentName = $(this).data('name') ? $(this).data('name').toUpperCase() : 'Student';
    var studentPhone = $(this).data('phone') || ''; 
    var instituteName = $('#institute_name').val() ? $('#institute_name').val().toUpperCase() : 'Institute';
    var phone = $('#institute_phone').val() || '';
    var website = $('#website').val() || '';

    let courseName = $(this).data('course') ? $(this).data('course').toUpperCase() : 'No Class Details Available';

    // Ensure phone number is formatted correctly
    // studentPhone = studentPhone.replace(/\D/g, ''); // Remove non-numeric characters

    if (!studentPhone) {
        alert("Invalid student phone number!");
        return;
    }

    // Construct WhatsApp message
    var message = `Hello, *${studentName}*\n\n` +
                  `Thank you for your inquiry at *${instituteName}* for *${courseName}*\n\n` +
                  `If you have any questions, reply here.\n\n` +
                  `Team\n*${instituteName}*\n\n` +
                  `Visit Website: ${website}\n` +
                  `Mobile No.: *${phone}*`;

    // Encode message properly
    var encodedMessage = encodeURIComponent(message).replace(/%20/g, '+');

    // Detect if on mobile or desktop
    var isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
    var whatsappUrl = isMobile 
        ? `https://api.whatsapp.com/send?phone=91${studentPhone}&text=${encodedMessage}`
        : `https://web.whatsapp.com/send?phone=91${studentPhone}&text=${encodedMessage}`;

    // Debugging: Log the final URL
    console.log("WhatsApp URL:", whatsappUrl);

    // Open WhatsApp
 // Open WhatsApp
    window.open(whatsappUrl, '_blank');
});



        }
    });
}

        
        
        $('.add_admission').on('click', function(e) {

$('#modal_enquiry').modal('show');
});

     $('#admission_enquiry_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/sendnqury')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#modal_enquiry').modal('hide');


swal("Enquiry Submited  Successfully", "", "success");
 $('#admission_enquiry_form')[0].reset();
view_enquiry_api();

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Enquiry not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

   
    


 $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('digitalclass/manage/editenquiry')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');

swal("Enquiry Updated  Successfully", "", "success");
 view_enquiry_api(currentPage, searchKeyword);

$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Enquiry not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  


// Delete Enquiry

$('.delete').on('click', function(e) {
var id = $(this).attr("data-id");
$('#deleted_id').val(id);
$('#deleteModal').modal('show');

 

});


// Delete Yes 

    $('#delete_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('delete_enquiry')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');

swal("Data Deleted  Successfully", "", "success");
$("#remove").prop('disabled', false);
view_enquiry_api();




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 

$('.all_plan_modal').on('click', function(e) {
$('#getpremiummodal').modal('show');

});

$('.ifstartup').on('click', function(e) {
  
$('#getpremiummodal').modal('show');

});

$('.close_full_modal_buttonn').on('click', function(e) {
$('#getpremiummodal').modal('hide');



});



 $('#move_yes').submit(function(e){

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('move_to_admission')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#moveModal').modal('hide');

swal("Moved to Admission List  Successfully", "", "success");
view_enquiry_api();




$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Data not deleted ", "error");
$("#btn_contact").prop('disabled', false);


}
});

}); 




$('#exportButtonExcel').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();
    var newValue = $('#edit_list_id').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
            affiliate_id: affiliate_id,
            data_name: "student_enquiry",
            search: searchKeyword,
            source: source,
            from_date: fromDate,
            to_date: toDate,
            status: status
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
                formData.append('file', blob, 'Admission_enquiry.xlsx');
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
                            downloadLink.download = 'Admission_enquiry.xlsx';  // File name for download
                            document.body.appendChild(downloadLink);
                            downloadLink.click();
                            document.body.removeChild(downloadLink);  // Clean up
                        } else {
                            alert('File uploaded but no download link found.');
                        }
                    },
                    error: function() {
                        alert('Failed to upload file.');
                    }
                });
                
 }else{
     
     saveAs(blob, 'Admission_enquiry.xlsx');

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
            data_name: "student_enquiry",
            search: searchKeyword,
            source: source,
            from_date: fromDate,
            to_date: toDate,
            status: status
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
                    formData.append('file', pdfBlob, 'Admission_enquiry.pdf');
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
                                downloadLink.download = 'Admission_enquiry.pdf';  // File name for download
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
                    doc.save('Admission_enquiry.pdf');
                }
            }
        }
    });
});







 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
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
 @endforeach
@else
 <script>
window.location = "{{ url('admin/login')}}";
</script> @endif