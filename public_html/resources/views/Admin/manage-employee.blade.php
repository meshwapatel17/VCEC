@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    $enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('created_at', 'desc')
    ->get();
    
$enquiry = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where('is_admission','=','0')
    ->orderBy('id', 'desc')
    ->get();
$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();


 $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

$department = DB::table('app_program_department')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get(); 
$designation = DB::table('app_program_designation')->where('affiliate_id',$adminlogin->id)->orderBy('id', 'desc')->get();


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
    

        <section class="main" style="">
      
           <!-- Begin Page Content -->
               


                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
           <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                         
                                         <div class="col-lg-4 mb-2">
<label class="form-label"> From Date of Joining</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                                         <div class="col-lg-4  mb-2">
<label class="form-label"> To Date of Joining</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         <div class="col-lg-4  mb-2">
<label class="form-label">Department </label>
                                             <select class="form-select" aria-label="Default select example" id="call_type">
<option selected disabled>Select</option>
@foreach($department as $key=>$data)
<option value="{{$data->name}}">{{$data->name}}</option>
@endforeach

</select>

                                         </div>
                                         <div class="col-lg-4  mb-2">
<label class="form-label">Designation </label>
                                             <select class="form-select" aria-label="Default select example" id="enquirySource">
<option selected disabled>Select</option>
@foreach($designation as $key=>$data)
<option value="{{$data->name}}">{{$data->name}}</option>
@endforeach
</select>

                                         </div>
                                         
                                         <div class="col-lg-4">
                                             
                                              
                                         </div>
                                         
                                         <div class="col-lg12">
                                            <div class="d-flex mt-4" style="  justify-content: end;">
                                                 <button class="btn  btn-success me-2" id="searchButton" >Search</button>
                                                <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>

                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>
                        <div class="card-header py-3">
                                          <h3 class="mt-2" ><b style="font-size:18px;"> Employees   (<span id="total_inq">0</span>)</b>
                                            @if(!empty($plan))
                                                                                       @if(($plan->package) == 'Premium' || ($plan->package) == 'Free Trial')
  <a href="javascript:void(0);"   class="btn btn-primary btn-sm add_new" >Add New+</a> 
@else

@endif
                                            @else
<a href="javascript:void(0);"   class="btn btn-primary btn-sm all_plan_modal" >Add New+</a> 

@endif
    
    </h3> 
                        </div>
                        <div class="card-body">
                             <div class="row d-flex mb-2">
                                 
                                    <div class="col-lg-8">
                                       <input type="text"  class="form-control mb-2 search_data" placeholder="Search Data...."   />  
                                    </div>
                                   <div class="col-lg-4">
                                       <a href="javascript:void(0);" style="  width: max-content;" class="me-3" id="exportButtonExcel"><img width="30" height="30" src="https://img.icons8.com/color/30/export-excel.png" alt="ms-excel"/></a>
                                            <a href="javascript:void(0);" class="mt-4" id="exportButtonPdf"><img width="30" height="30" src="https://img.icons8.com/color/30/export-pdf.png" alt="ms-excel"/></a>

                                </div>
                                   
                                </div>
                                
                                <div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow mb-6">
    <ul class="nav nav-tabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-home" aria-controls="navs-top-home" aria-selected="true"><img width="24" height="24" src="https://img.icons8.com/material-outlined/24/bank-card-back-side.png" alt="bank-card-back-side"/>&ensp;Card</button>
      </li>
      <li class="nav-item" role="presentation">
        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-profile" aria-controls="navs-top-profile" aria-selected="false" tabindex="-1"><img width="24" height="24" src="https://img.icons8.com/ios/24/list--v1.png" alt="list--v1"/>&ensp;List</button>
      </li>
      
    </ul>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
  <div class="row card_view">


  </div>
      </div>
      <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
     <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="myTable_enq" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                        <th>Action</th>
                                         <th style="white-space: pre !important;">Name</th>
                                        <th style="white-space: pre !important;">Email </th>
                                        <th style="white-space: pre !important;">Phone </th>
                                        <th style="white-space: pre !important;">Designation</th>
                                        <th style="white-space: pre !important;">Department</th>
                                        <th style="white-space: pre !important;"> DOB</th>
                                        <th style="white-space: pre !important;" title="Date of Joining"> DOJ</th>

                                    
                                        
                                    
                            
                                           
                                          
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
  </div>
</div>
                           
                        </div>
                    </div>

          
                <!-- /.container-fluid -->
 <!--Add Modal-->
<div class="modal fade" id="add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-xl">
<div class="modal-content">
           <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Add Employee   </h1>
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
<label class="form-label">Employee Id</label>
<input class="form-control" type="text" name="employee_id_virtual"  title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>


<div class="form-group mb-2 col-md-4">
<label class="form-label">Department </label>
<select class="form-control"  name="department" aria-label="Default select example">
<option selected disabled>Select</option>
@foreach($department as $key=>$data)
<option value="{{$data->name}}">{{$data->name}}</option>
@endforeach


</select>
</div>
<div class="form-group mb-2 col-md-4">
<label class="form-label">Designation </label>
<select class="form-control"  name="designation" aria-label="Default select example">
<option selected disabled>Select</option>
@foreach($designation as $key=>$data)
<option value="{{$data->name}}">{{$data->name}}</option>
@endforeach


</select>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">First Name</label>
<input class="form-control" type="text" name="first_name"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Last Name</label>
<input class="form-control" type="text" name="last_name"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Father Name</label>
<input class="form-control" type="text" name="father_name"  title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Mother Name</label>
<input class="form-control" type="text" name="mother_name"  title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Email (Login Username)</label>
<input class="form-control" type="email" name="email"  title="letters only"  placeholder=" "/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Gender</label>
<select class="form-control"  name="gender" aria-label="Default select example">
<option selected disabled>Select</option>

<option value="Male">Male</option>
<option value="Female">Female</option>



</select><span class="Error"></span>
</div>


<div class="form-group mb-2 col-md-3">
<label class="form-label">Date of Birth</label>
<input class="form-control"  type="date" name="dob"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Date of Joining</label>
<input class="form-control"  type="date" name="doj"  required  placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Phone</label>
<input class="form-control"  type="text" name="phone"    placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-3">
<label class="form-label">Emergency contact</label>
<input class="form-control"  type="text" name="emergency_contact"    placeholder=""/>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-3">
<label class="form-label">Marital Status</label>
<select class="form-control"  name="marital_status" aria-label="Default select example">
<option selected disabled>Select</option>

<option value="Single">Single</option>
<option value="Married">Married</option>
<option value="Widowed">Widowed</option>
<option value="Separated">Separated</option>
<option value="Not Specified">Not Specified</option>



</select>
<span class="Error"></span>
</div>

<div class="form-group mb-2 col-md-3">
        <label class="form-label">Photo</label>
<input class="form-control" type="file" name="photo"    />
<span class="Error"></span>
</div>
<div class="col-md-6 form-group mb-2">
    <label class="form-label">Address</label>
<textarea  name="address" class="form-control " rows="1" placeholder="Address . . ."></textarea>
</div>
<div class="col-md-6 form-group mb-2">
    <label class="form-label">Permanent Address</label>
<textarea  name="permanent_address" class="form-control " rows="1" placeholder="Permanent Address . . ."></textarea>
</div>

<div class="col-md-3 form-group mb-2">
    <label class="form-label">Qualification</label>
<textarea  name="qualification" class="form-control " rows="1" placeholder="Qualification . . ."></textarea>
</div>
<div class="col-md-3 form-group mb-2">
    <label class="form-label">Work Experince</label>
<textarea  name="work_experience" class="form-control " rows="1" placeholder="Work Experince . . ."></textarea>
</div>
<div class="col-md-6 form-group mb-2">
    <label class="form-label">Notes</label>
<textarea  name="notes" class="form-control " rows="1" placeholder="Notes . . ."></textarea>
</div>

<div class="col-md-12 form-group mb-4 mt-4">
    <span class="btn  " id="detail_button" style="display: flex;background:transparent;color:black;   border-top-color: #8ac34a;
  box-shadow: 0 1px 3px rgba(0, 0, 0, .12), 0 1px 2px rgba(0, 0, 0, .24); border-radius: unset;
  justify-content: space-between;">
  <span  style="font-size: 18px;
">Add More Details </span>  &ensp;<span style="float:right;font-size:18px;" id="details_icon">+</span>
 </span>
</div>
<div class="col-md-12 form-group mb-2 more_details">
    
    

</div>


<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact"  >Submit Now</button>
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
<div class="modal-dialog">
<div class="modal-content">
 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Parcel   </h1>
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
<div class="form-group mb-2 col-md-6">
<label class="form-label">Name</label>
<input class="form-control" type="text" name="name" id="name"  title="letters only" required placeholder=" "/>
<span class="Error"></span>
</div>


<div class="form-group mb-2 col-md-6">
<label class="form-label">Parcel Type</label>
<select class="form-control"  name="parcel_type" id="parcel_type" aria-label="Default select example">
<option value="Sent">Sent</option>
<option value="Recieved">Recieved</option>


</select>
</div>

<div class="form-group mb-2 col-md-6">
<label class="form-label">Refernce No.</label>
<input class="form-control"  type="text" name="reference_no" id="reference_no"  required placeholder=""/>
<span class="Error"></span>
</div>
<div class="form-group mb-2 col-md-6">
<label class="form-label">Date</label>
<input class="form-control"  type="date" name="date" id="date"   required placeholder=""/>
<span class="Error"></span>
</div>


<div class="col-md-12 form-group mb-2">
<textarea  name="address" class="form-control required" id="address" rows="3" placeholder="Address . . ."></textarea>
</div>

<div class="col-md-12 form-group mb-2">
<textarea  name="note" class="form-control required" id="note" rows="3" placeholder="Notes . . ."></textarea>
</div>

<div class="form-group mb-2 col-md-12">
        <label class="form-label">Attach Document</label><br>
        <img src="" class="mb-2 "    style="height:50px;" id="documents" />
<input class="form-control" type="file" name="documents"   />
<span class="Error"></span>
</div>

<div class="form-group mb-2 contact-btn pl-3">
<button type="submit" class="btn btn-primary" id="btn_contact"  >Submit Now</button>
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
      <div class="modal-body">
         
              @csrf
              
                   <input type="hidden" name="deleted_id" id="deleted_id" value="" />
          <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
          <p class="text-center" style="color:black;font-weight:400;font-size:18px;">If you want to delete record,press Done</p>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="remove"  >Done</button>
      </div>
          </form>
     
</div>
    </div>
  </div>

 <!--Delete Modal-->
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
       let currentPage = 1;
       var  source='';
        var fromDate ='';
        var toDate ='';
        var call_type ='';
        var status ='';
        var searchKeyword='';
          var currentFilter = '';
$(document).ready(function() {
    
$('#detail_button').on('click', function() {
    // Check if the details div is already appended
    if ($('.payroll').length === 0) {
        $('#details_icon').text("-");
        
        // Append the detailed payroll and form structure
        $('.more_details').append(`
            <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Payroll</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">EPF No.</label>
                        <input class="form-control" type="text" name="epf_no"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Basic Salary</label>
                        <input class="form-control" type="text" name="basic_salary"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Contract Type</label>
                        <select class="form-control" name="contract_type" aria-label="Default select example">
                            <option selected disabled>Select</option>
                            <option value="Permanent">Permanent</option>
                            <option value="Probation">Probation</option>
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Work Shift</label>
                        <input class="form-control" type="text" name="work_shift"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Work Location</label>
                        <input class="form-control" type="text" name="work_location"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                </div>
            </div>

            <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Bank Account Details</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Account Title</label>
                        <input class="form-control" type="text" name="account_title"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Bank Account Number</label>
                        <input class="form-control" type="text" name="ac_no"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Bank Name</label>
                        <input class="form-control" type="text" name="bank_name"  placeholder=""/>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">IFSC Code</label>
                        <input class="form-control" type="text" name="ifsc_code"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Branch Name</label>
                        <input class="form-control" type="text" name="branch_name"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                </div>
            </div>

            <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Social Links</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Facebook URL</label>
                        <input class="form-control" type="text" name="fb_url"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Twitter URL</label>
                        <input class="form-control" type="text" name="twt_url"  placeholder=""/>
                        <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">LinkedIn URL</label>
                        <input class="form-control" type="text" name="linked_url"  placeholder=""/>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Instagram URL</label>
                        <input class="form-control" type="text" name="insta_url"  placeholder=""/>
                    </div>
                </div>
            </div>

            <div class="payroll mt-3">
                <h3 style="font-size: 18px;">Upload Documents</h3>
                <div class="row">
                    <div class="form-group mb-2 col-md-6">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Documents</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Resume</td>
                                    <td><input type="file" class="form-control" name="resume"/></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Resignation Letter</td>
                                    <td><input type="file" class="form-control" name="resignation_letter"/></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Documents</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>2</td>
                                    <td>Joining Letter</td>
                                    <td><input type="file" class="form-control" name="joining_letter"/></td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Other Document</td>
                                    <td><input type="file" class="form-control" name="other_document"/></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `);
    } else {
        // Remove the appended details if they already exist
        $('.payroll').remove();
        $('#details_icon').text("+");
    }
});

    
  
  
    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            view_employee_api(currentPage, searchKeyword);
            view_employee_api_card(currentPage, searchKeyword);
        } else {
            view_employee_api(currentPage);
            view_employee_api_card(currentPage);
        }
    });


 $('#searchButton').on('click', function() {
         source = $('#enquirySource').val();
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         call_type = $('#call_type').val();
         searchKeyword = $('.search_data').val();
    

        view_employee_api(currentPage, searchKeyword, source, fromDate, toDate, call_type);
        view_employee_api_card(currentPage, searchKeyword, source, fromDate, toDate, call_type);
    });

         $('#resetButton').on('click', function() {
    
          source='';
        fromDate ='';
        toDate ='';
        call_type ='';
        searchKeyword='';

view_employee_api();
view_employee_api_card();
});
  

   
    view_employee_api(); // Initial load
    view_employee_api_card(); // Initial load

  
});
  function view_employee_api(page = 1, search = '', source = '', fromDate = '', toDate = '', call_type = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();

        $.ajax({
            url: "{{ url('partner/view_employee_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                search: search_data,
                page: page,
                designation: source,
                from_date: fromDate,
                to_date: toDate,
                department: call_type
            },
            success: function(response) {
                var tbody = $('#myTable_enq tbody');
                var pagination = $('#pagination');

                var result = response.data;
                
                $('#total_inq').text(response.total);
                console.log(result);

                tbody.empty();
                pagination.empty();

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
                            button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Rejected</button>';
                            break;
                    }

                    let source_data = data.source || 'Not Available';
                    let followup_date = data.follow_date || 'Not Available';

let documents ='';
                    
                    if(data.documents){
                        
                    
                        documents ='<img src="' + data.documents + '" style="height:50px;"  />';
                    }else{
                        
                        documents='Not Avilable';
                    }
                    tbody.append(`
                        <tr>
                            <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                              <td class="d-flex" style="gap:5px;">
        <a href="/edit/employee/${data.id}" ><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"/></a>
        <a href="javascript:void(0);" data-id="${data.id}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
        </td>
                            <td style="white-space: pre !important;">${data.first_name} ${data.last_name}</td>
                            <td style="white-space: pre !important;">${data.email}</td>
                            <td style="white-space: pre !important;">${data.phone}</td>
                            <td style="white-space: pre !important;">${data.designation}</td>
                            <td style="white-space: pre !important;">${data.department}</td>
                            <td style="white-space: pre !important;">${data.dob}</td>
                            <td style="white-space: pre !important;">${data.doj}</td>
     
                        </tr>
                    `);
                });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_employee_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
                // Update Call Logs

        $('.edit').on('click', function(e) {
        
           var id = $(this).attr("data-id");
           var name = $(this).attr("data-name");
           var parcel_type = $(this).attr("data-parcel_type");
         
           var date = $(this).attr("data-date");
           var reference_no = $(this).attr("data-reference_no");
           var address = $(this).attr("data-address");
           var note = $(this).attr("data-note");
           var documents = $(this).attr("data-documents");


            $('#id').val(id);
            $('#name').val(name);
            $('#parcel_type').val(parcel_type);
            $('#reference_no').val(reference_no);
            $('#date').val(date);
            $('#address').val(address);
            $('#note').val(note);
             $('#documents').attr('src',documents);

         
              if(plan == 'Premium'){
            $('#edit_modal').modal('show');
            }else{
              $('#getpremiummodal').modal('show');  
            }
          

});

            //   Delete    
 $('.delete').on('click', function(e) {
var id = $(this).attr("data-id");
$('#deleted_id').val(id);


    if(plan == 'Premium'){
            $('#deleteModal').modal('show');
            }else{
              $('#getpremiummodal').modal('show');  
            }

});


                
                
            }
        });
    }
    
  function view_employee_api_card(page = 1, search = '', source = '', fromDate = '', toDate = '', call_type = '') {
        var affiliate_id = $("#affiliate_id").val();
        var search_data = search || $("#search_data").val();
        

        $.ajax({
            url: "{{ url('partner/view_employee_api') }}",
            type: 'POST',
            data: {
                affiliate_id: affiliate_id,
                search: search_data,
                page: page,
                designation: source,
                from_date: fromDate,
                to_date: toDate,
                department: call_type
            },
            success: function(response) {
                var tbody = $('.card_view');
                var pagination = $('#cardpagination');

                var result = response.data;
                

                tbody.empty();
                pagination.empty();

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
                            button_status = '<button class="btn btn-sm btn-danger" style="width: -webkit-fill-available;">Rejected</button>';
                            break;
                    }

                    let source_data = data.source || 'Not Available';
                    let followup_date = data.follow_date || 'Not Available';

let documents ='';
                    
                    if(data.documents){
                        
                    
                        documents ='<img src="' + data.documents + '" style="height:50px;"  />';
                    }else{
                        
                        documents='Not Avilable';
                    }
                    tbody.append(`
                   <div class="card mb-3 me-3" style="max-width: 540px;">
  <div class="row no-gutters">
    <div class="col-md-4">
      <img src="${data.photo}" class="card-img p-2" alt="Profile Image">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title">${data.first_name} ${data.last_name}</h5>
        <p class="card-text"><strong>Employee ID :</strong> ${data.employee_id_virtual}</p>
        <p class="card-text"><strong>Designation :</strong>${data.designation}</p>
        <div>
          <button type="button" class="btn btn-secondary btn-sm">${data.department}</button>
          <a href="/edit/employee/${data.id}" ><img width="20" height="20" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit--v1"></a>
           <a href="javascript:void(0);" data-id="${data.id}" class="delete"><img width="20" height="20" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="filled-trash"/></a>
          
        </div>
      </div>
    </div>
  </div>
</div>

                    `);
                });

                // Pagination links
                if (response.last_page > 1) {
                    for (let i = 1; i <= response.last_page; i++) {
                        pagination.append(`
                            <li class="page-item ${i === response.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" onclick="view_employee_api(${i})">${i}</a>
                            </li>
                        `);
                    }
                }
                
                // Update Call Logs

        $('.edit').on('click', function(e) {
        
           var id = $(this).attr("data-id");
           var name = $(this).attr("data-name");
           var parcel_type = $(this).attr("data-parcel_type");
         
           var date = $(this).attr("data-date");
           var reference_no = $(this).attr("data-reference_no");
           var address = $(this).attr("data-address");
           var note = $(this).attr("data-note");
           var documents = $(this).attr("data-documents");


            $('#id').val(id);
            $('#name').val(name);
            $('#parcel_type').val(parcel_type);
            $('#reference_no').val(reference_no);
            $('#date').val(date);
            $('#address').val(address);
            $('#note').val(note);
             $('#documents').attr('src',documents);

         
              if(plan == 'Premium'){
            $('#edit_modal').modal('show');
            }else{
              $('#getpremiummodal').modal('show');  
            }
          

});

            //   Delete    
 $('.delete').on('click', function(e) {
var id = $(this).attr("data-id");
$('#deleted_id').val(id);


    if(plan == 'Premium'){
            $('#deleteModal').modal('show');
            }else{
              $('#getpremiummodal').modal('show');  
            }

});


                
                
            }
        });
    }
        
        // End Function
        
        
        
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
url: "{{url('partner/add_employee')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#add_modal').modal('hide');

swal("Employee  Added  Successfully", "", "success");
view_employee_api();
view_employee_api_card();
 $('#add_form')[0].reset();
$("#btn_contact").prop('disabled', false);

},
error: function(errResponse) {
swal("Somthing Went Wrong!", "Call Log not Submited", "error");
$("#btn_contact").prop('disabled', false);


}
});

});  

 
    
    // Edit form
     $('#edit_form').submit(function(e){

$("#btn_contact").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);


$.ajax({
type: "POST",
url: "{{url('edit_postal')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#edit_modal').modal('hide');
view_employee_api();
swal("Parcel  Updated  Successfully", "", "success");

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

$("#remove").prop('disabled', true);
$(".spinner-border-sm").css("display","inline-block");


e.preventDefault(); 

var formData = new FormData(this);

$.ajax({
type: "POST",
url: "{{url('partner/delete_employee')}}",
data: formData,
processData: false,
contentType: false,
dataType: 'json', 
encode  : true,
success: function(data)
{
$('#deleteModal').modal('hide');
view_employee_api();
view_employee_api_card();
$("#remove").prop('disabled', false);
swal("Data Deleted  Successfully", "", "success");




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



$('#exportButtonExcel').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json', 
        data: {
             affiliate_id: affiliate_id,
             data_name: "postals",
              page: currentPage,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type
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
                formData.append('file', blob, 'postals.xlsx');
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
                            downloadLink.download = 'postals.xlsx';  // File name for download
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
     
     saveAs(blob, 'postals.xlsx');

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
             data_name: "postals",
              page: currentPage,
                source: source,
                from_date: fromDate,
                to_date: toDate,
                call_type: call_type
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
                    formData.append('file', pdfBlob, 'postals.pdf');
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
                                downloadLink.download = 'postals.pdf';  // File name for download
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
                    doc.save('postals.pdf');
                }
            }
        }
    });
});



 $(".common_modal_btn").click(function() {
              $("#commonmodal").modal('show');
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