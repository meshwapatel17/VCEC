@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent') 
@php 
$student_class = collect();
$student_section = collect();
$admission_session = collect();
$sources = collect();
$student_transfer = collect();
$total_admission = collect();
$today_fee = collect();
$submitted_fee_details = collect();
$total_fee = 0;
$fee_due = 0;
$total_sbmited_fee = 0;

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($adminlogin->business_name ?? 'V', 0, 1));
$todayDate = \Carbon\Carbon::now()->format('Y-m-d');

try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_class')) {
        $student_class = DB::table('app_program_student_class')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_section')) {
        $student_section = DB::table('app_program_student_section')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_session')) {
        $admission_session = DB::table('app_program_student_session')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_source')) {
        $sources = DB::table('app_program_enquiry_source')->where('affiliate_id', $adminlogin->id)->orderBy('created_at', 'desc')->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_transfer')) {
        $student_transfer = DB::table('app_program_enquiry_transfer')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiries')) {
        $total_admission = DB::table('app_program_enquiries')
            ->where('app_program_enquiries.is_admission', 1)
            ->where('app_program_enquiries.upgrade_status', 0)
            ->where('app_program_enquiries.status', 'DONE')
            ->where('app_program_enquiries.course_status', 0)
            ->where('app_program_enquiries.delete_status', 0)
            ->where('affiliate_id', $adminlogin->id)
            ->get();

        $today_fee = DB::table('app_program_enquiries')
            ->where('is_admission', '=', '1')
            ->where('upgrade_status', '=', '0')
            ->where('status', '=', 'DONE')
            ->where('delete_status', '=', '0')
            ->where('next_due_date', $todayDate)
            ->where('affiliate_id', $adminlogin->id)
            ->get();

        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_fee')) {
            $submitted_fee_details = DB::table('app_program_affiliate_fee')
                ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_affiliate_fee.student_id')
                ->where('app_program_affiliate_fee.affiliate_id', $adminlogin->id)
                ->where('app_program_affiliate_fee.paid_status', '=', 'Paid')
                ->where('app_program_enquiries.is_admission', 1)
                ->where('app_program_enquiries.upgrade_status', 0)
                ->where('app_program_enquiries.status', 'DONE')
                ->where('app_program_enquiries.course_status', 0)
                ->where('app_program_enquiries.delete_status', 0)
                ->get();

            foreach ($submitted_fee_details as $data) {
                $total_sbmited_fee += is_numeric($data->submited_fee) ? $data->submited_fee : 0;
            }
        }

        foreach ($total_admission as $fee_details) {
            $total_fee += is_numeric($fee_details->total_fee) ? $fee_details->total_fee : 0;
        }

        $fee_due = $total_fee - $total_sbmited_fee;
    }
} catch (\Exception $e) {}
@endphp
    
    <style>
 
  @media only screen and (max-width: 600px) {
    .main_heading {
      display: none;
    }
  }

  @media only screen and (max-width: 768px) {
    .dt-button {
      display: none !important;
    }
  }

  @media only screen and (min-width: 768px) {
    .mobile_excel {
      display: none !important;
    }
  }

  .container {
    padding: unset !important;
  }

  .dt-button {
    float: right;
  }

  .buttons-html5 {
    background: unset;
    border: unset;
  }

  .dataTables_filter {
    margin-bottom: 15px;
  }
</style>
<div class="layout-page">
  <!-- Navbar -->
  <!-- / Navbar -->
  <!-- Content wrapper -->
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      <!-- Content -->
      <body> 
     
        
        <section>
          <div class="card shadow  mb-4">
              
              <h3 class="mt-3  mb-0 px-3" style="margin-left:15px;">Total Due Fees</h3>
                <div class="row mb-2 p-3" style="border-bottom:1px solid #ebebeb;">
         <div class="col-lg-3 p-2  mb-0">
             
             <div class="card" >
  <div class="card-body">
    <h5 class="card-title">Total Student  
</h5><img width="40" height="40" src="https://img.icons8.com/fluency/40/student-female.png" alt="student-female"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" class="total_admission">0</span></p>
  </div>
</div>
         </div>
         
         <div class="col-lg-3 p-2 mb-0">
        
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Due Fees  </h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/delete-sign.png" alt="delete-sign"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" >₹ {{$fee_due ?? '0'}}</span></p>
  </div>
</div>
 
         </div>
         
          <div class="col-lg-12 p-4 mb-0" >
                                     <h5>Select Criteria</h5>
                                     <div class="row">
                                           <div class="col-md-4 mt-2">
                  <label   class="form-label">Admission Session</label>
                    <select class="form-select" aria-label="Default select example" id="admissionsession">
<option selected disabled>Select</option>
     @foreach($admission_session as $data)
  <option value="{{$data->session_name}}">{{$data->session_name}}</option>
 @endforeach

</select>
              </div>
                                         
              <div class="col-md-4 mt-2">
                  @if($adminlogin->id == '2977') 
                  <label  class="form-label">COurse</label>
                  @else
                  <label  class="form-label">Class</label>
                  
                  @endif
                  <select class="form-select" aria-label="Default select example"   id="standard" >
                  <option selected disabled>Select</option>
  @foreach($student_class as $data)
  <option value="{{$data->class_name}}">{{$data->class_name}}</option>
 @endforeach
 </select>
                 
              </div>
              <div class="col-md-4 mt-2">
                  @if($adminlogin->id == '2977') 
                  <label   class="form-label">Batch</label>
                  @else
                  <label   class="form-label">Section</label>
                  @endif
                    <select class="form-select" aria-label="Default select example" id="section">
<option selected disabled>Select</option>
   @foreach($student_section as $data)
  <option value="{{$data->section}}">{{$data->section}}</option>
 @endforeach

</select>
              </div>
                                    <div class="col-md-4 mt-2">
                  <label   class="form-label">Admission Source</label>
                    <select class="form-select" aria-label="Default select example" id="enquirySource">
<option selected disabled>Select</option>
   @foreach($sources as $data)
  <option value="{{$data->source}}">{{$data->source}}</option>
 @endforeach

</select>
              </div>
             <div class="col-md-4 mt-2">
<label class="form-label"> From Date</label>
<input type="date" class="form-control"  id="enquiryFromDate" />

                                         </div>
                   
                                         <div class="col-md-4 mt-2">
<label class="form-label"> To Date</label>
<input type="date" class="form-control" id="enquiryToDate"   />

                                         </div>
                                         <div class="col-md-4 mt-2">
<label class="form-label">Fee Status </label>
                                             <select class="form-select" aria-label="Default select example" id="class_type">
<option selected disabled>Select</option>
<option value="0">Paid</option>
<option value="1">Due</option>
 

</select>

                                         </div>
                                         <div class="col-md-4 mt-2">
<label class="form-label">Transfer To </label>
                                
<select class="form-control" name="transfer_name" id="transfer_name" aria-label="Default select example">
    <option selected disabled>Select</option>
    @foreach($student_transfer as $data)
  <option value="{{$data->transfer}}">{{$data->transfer}}</option>
 @endforeach
</select>

                                         </div>
                                       
                                         
                                      
                                         

                                         <div class="col-md-12">
                                            <div class="d-flex mt-2" style="  justify-content: end;">
                                                 <button class="btn  btn-danger me-3" id="resetButton" >Reset</button>
                                                 <button class="btn " id="searchButton" style="background:#000000;color:#ffffff;" >Search</button>
                                                 
                                             </div>
                                             
                                         </div>
                                     </div>
                                 </div>
        
    </div>
            <div class="card-header py-3">
                <h3 class="mt-2" ><b style="font-size:18px;"> Due Fee Record  (<span class="total_admission">0</span>)</b>
  
    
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
                                                                               <!--<a href="javascript:void(0);" class="mt-2 ms-3 btn btn-secondary" style="    width: auto;" id="import_data">Import Data</a>-->

                                </div>
                <div class="table-responsive">
                  <table class="table table-bordered" id="myTable_enq" width="100%" cellspacing="0">
                  
                    <thead>
                      <tr>
                        <th>#</th>
                         <th class="text-center" style="white-space:nowrap;">View Details</th>
                         <th class="text-center" style="white-space:nowrap;">Collect Fee</th>
                         <th class="text-center" style="white-space:nowrap;">Due Fees</th>
                        <th class="text-center" style="white-space:nowrap;">Collected Fees</th>
                        
                        <th class="text-center" style="white-space:nowrap;">Total Fees</th>

                        <th class="text-center" style="white-space:nowrap;">Roll No</th>
                     
                        @if($adminlogin->id == '2834')
                                            <th style="white-space: pre !important;">First Name</th>
                                              <th style="white-space: pre !important;">Last Name</th>
                                              
                                              @else
                                             <th style="white-space: pre !important;">Student Name</th>
                                              @endif
                                              @if($adminlogin->id == '2977') 
                        <th class="text-center" style="white-space:nowrap;">Course</th>
                        @else
                        <th class="text-center" style="white-space:nowrap;">Class</th>
                        @endif
                        <th class="text-center" style="white-space:nowrap;">Admission Source</th>
                        @if($adminlogin->id == '2977') 
                        <th class="text-center" style="white-space:nowrap;">Batch</th>
                        @else
                        <th class="text-center" style="white-space:nowrap;">Section</th>
                        @endif
                        <th class="text-center" style="white-space:nowrap;">Session</th>
                        <th class="text-center" style="white-space:nowrap;">Transfer To</th>
                       
                        <th class="text-center" style="white-space:nowrap;">Fine</th>
                        <th class="text-center" style="white-space:nowrap;">Other Amount</th>
                        <th class="text-center" style="white-space:nowrap;">Next Due Date</th>
                        
                      </tr>
                    </thead>
                    <tbody></tbody>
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
          <!--Delete Modal-->
          <!--Delete Modal-->
          <!--Edit Modal-->
          <div class="modal fade" id="SchedulefeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Collect Fee </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="schedulefee_form">
                        <input type="hidden" name="student_id" id="student_id" value="">
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                        <fieldset>
                          <div class="row">
                           
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Due  Fee </label>
                                <input class="form-control" id="fee_due"  readonly type="text" >
                              </div>
                            </div>
                             <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Collecting Amount  </label>
                                <input class="form-control" id="collecting_amount"  name="submited_fee" type="text"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" >
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Fine Amount </label>
                                <input class="form-control" name="fines"   type="text" >
                              </div>
                            </div>
                             <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Other Amount  </label>
                                <input class="form-control"   name="other_amount" type="text" >
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Date </label>
                                <input class="form-control" name="date" type="date" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Reciept No. </label>
                                <input class="form-control" name="receipet_no" type="text" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for=""> Payment Mode</label>
                                <select class="form-control" name="payment_mode" id="selecetion_payment_mode" required aria-label="Default select example">
                                  <option value="Online">Online</option>
                                  <option value="Offline">Offline</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="row" id="payment_selected_option"></div>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-sm-12">
                              <div class="mb-3" id="transaction_id_div">
                                <label class="form-label" for=""> Transaction Id</label>
                                <input class="form-control form-control-sm" name="transaction_id" type="text">
                              </div>
                              <div class="mb-3" id="cheque_no_div"></div>
                            </div>
                          </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Next Due Date</label>
                                <input class="form-control" name="next_due_date" type="date"  >
                              </div>
                            </div>
                          <button type="submit" class="btn btn-primary" id="btn_fee_received">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--Fine Modal-->
          <div class="modal fade" id="FineModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Collect Fine </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="fine_form">
                        <input type="hidden" name="student_id" id="fine_id" value="">
                        <fieldset>
                          <div class="row">
                           
                            <div class="col-sm-12">
                              <div class="mb-3">
                                <label class="form-label" for="">Enter Fine Amount  </label>
                                <input class="form-control" name="fines"   type="text" >
                              </div>
                            </div>
                           
                          </div>
                       
                          <button type="submit" class="btn btn-primary" id="btn_fine_received">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!--Edit Modal-->
          <div class="modal fade" id="editfeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Edit Fee </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" id="editfee_form">
                           @csrf
                           <input type="hidden" name="id" id="edit_id" value="">
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                        <fieldset>
                          <div class="row">
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Transaction Amount </label>
                                <input class="form-control" id="edit_submited_fee" name="submited_fee" type="text" readonly>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Date  </label>
                                <input class="form-control" name="date" id="edit_date" type="date" required >
                              </div>
                            </div>
                          
                          </div>
                        
                          <button type="submit" class="btn btn-primary" id="btn_fee">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--Edit Modal-->
          
          <!-- Import Modal -->
<div class="modal fade" id="ImportModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Import Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="import_form" method="POST" action="javascript:void(0);">
    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />

  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Choose CSV File</label>
    <input type="file" class="form-control" name="file_import"  aria-describedby="emailHelp">
  </div>

  <button type="submit" class="btn btn-primary" id="import_submit_btn">Submit</button>
</form>
      </div>
  
    </div>
  </div>
</div>
       

<!--Count Follow Up Modal-->
        </section> 
        
     
        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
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
       
               var source = '';
        var fromDate = '';
        var toDate = '';
        var class_type = '';
        var transfer_name = '';
        var searchKeyword = '';
        var standard = '';
        var session_name = '';
        var section = '';
        
$(document).ready(function() {
    
    var currentFilter = '';

    $('.search_data').keyup(function() {
        var searchKeyword = $(this).val();
        if (searchKeyword.length >= 3) {
            currentPage = 1;
            all_schdelue_data(currentPage, searchKeyword);
        } else {
            all_schdelue_data(currentPage);
        }
    });

    $('#searchButton').on('click', function() {
         source = $('#enquirySource').val();
         fromDate = $('#enquiryFromDate').val();
         toDate = $('#enquiryToDate').val();
         class_type = $('#class_type').val();
         transfer_name = $('#transfer_name').val();
         searchKeyword = $('.search_data').val();
         standard = $('#standard').val();
         session_name = $('#admissionsession').val();
         section = $('#section').val();
         
           
    

        all_schdelue_data(currentPage, searchKeyword, source, fromDate, toDate, class_type,standard,section,session_name,transfer_name);
    });

    $('#resetButton').on('click', function() {
        
         $('#enquirySource').val('Select');
    $('#admissionsession').val('Select');
    $('#enquiryFromDate').val('Select');
    $('#enquiryToDate').val('Select');
    $('#class_type').val('Select');
    $('#section').val('Select');
    $('#standard').val('Select');
    $('#transfer_name').val('Select');
    $('.search_data').val('');
        
        
         source = '';
         fromDate = '';
         toDate = '';
         class_type = '';
         transfer_name = '';
         searchKeyword = '';
         standard = '';
         session_name = '';
         section = '';

        all_schdelue_data(1);
    });
    all_schdelue_data(); // Initial load
    
    
      // Get the select element by its id
              var selectElement = document.getElementById('selecetion_payment_mode');
              // Add a change event listener to the select element
              selectElement.addEventListener('change', function(){
                  // Get the selected option value
                  var selectedOption = selectElement.value;
                  if (selectedOption == "Online") {
                    $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label" class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control" name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                        $('#cheque_no_div').html(''); 
                        $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss" required  type="text">'); 
                        }
                        else if (selectedOption == "Offline") {
                          $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss"  type="text">'); 
                          $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"    class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"   name = "online_offline_payment_option"    id = "online_offline_payment_option" > <option value = "CASH" > CASH </option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                            // cheque function 
                            var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                            console.log(cheqyesselectElement);
                            cheqyesselectElement.addEventListener('change', function() {
                                var chequeselectedOption = cheqyesselectElement.value;
                                if (chequeselectedOption == "CHEQUE") {
                                 $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss"  required type="text">'); 
                                  $('#cheque_no_div').html('<label class = "form-label"    class = "control-label mb-10" > Cheque No. </label> <input class = "form-control"   type = "text"   name = "cheque_no" />');
                                  }
                                  else {
                                    $('#cheque_no_div').html('');
                                    
                                     $('#transaction_id_div').html('<label class = "form-label" for = "" >Transaction Id</label><input class="form-control form-control-sm"  name="transaction_idsss" required type="text">'); 
                                  }
                                });
                            }
                            else {
                              $('#payment_selected_option').html('');
                            }
                          });
                        // already select
                        var selectElement = document.getElementById('selecetion_payment_mode');
                        var selectedOption = selectElement.value;
                        if (selectedOption == "Online") {
                          $('#payment_selected_option').html('<div class = "col-lg-12" ><label class = "form-label"    class = "control-label mb-10" >Select Option<small style = "color:green;"></label><select class = "form-control"    name = "online_offline_payment_option" > <option value = "UPI" > UPI </option> <option value = "NET BANKING" > NET BANKING </option> <option value = "CREDIT CARD" > CREDIT CARD </option> <option value = "DEBIT CARD" > DEBIT CARD </option> </select> </div>');
                          }
                          else if (selectedOption == "Offline") {
                            $('#payment_selected_option').html('<div class = "col-lg-12" > <label class = "form-label"  class = "control-label mb-10" > Select Option <small style = "color:green;" > </label> <select class = "form-control"  name = "online_offline_payment_option"  id = "online_offline_payment_option" > <option value = "CASH" > CASH < /option> <option value = "CHEQUE" > CHEQUE </option> </select> </div>');
                              // cheque function 
                              var cheqyesselectElement = document.getElementById('online_offline_payment_option');
                              
                              cheqyesselectElement.addEventListener('change', function() {
                                  var chequeselectedOption = cheqyesselectElement.value;
                                  if (chequeselectedOption == "CHEQUE") {
                                    $('#cheque_no_div').html('<label class = "form-label"  class = "control-label mb-10" > Cheque No. </label>');
                                    }
                                    else {
                                      $('#cheque_no_div').html('');
                                    }
                                  });
                              }
                              else {
                                $('#payment_selected_option').html('');
                              }
                              
                               // End already select

  
});
function all_schdelue_data(page = 1, search = '', source = '', fromDate = '', toDate = '', class_type = '', section = '', standard = '', session_name = '', transfer_name = '') {
    var affiliate_id = $("#affiliate_id").val();
    var search_data = search || $("#search_data").val();

    $.ajax({
        url: "{{ url('all_schdelue_data_due') }}",
        type: 'POST',
        data: {
            affiliate_id: affiliate_id,
            search: search_data,
            page: page,
            source: source,
            from_date: fromDate,
            to_date: toDate,
            class_type: class_type,
            section: standard,
            standard: section,
            session_name: session_name,
            transfer_name: transfer_name
        },
        success: function(response) {
            var tbody = $('#myTable_enq tbody');
            var pagination = $('#pagination');
            var result = response.data;
            var total = response.total;
            var affiliate_id = $('#affiliate_id').val();
            $('.total_admission').text(total);

            // Clear existing content only once
            tbody.empty();
            pagination.empty();

            // Cache grand totals calculation variables
            let grandTotalFee = 0, grandFeeDue = 0, total_received_fee = 0;
            


            // Use document fragment for batch DOM manipulations
            var fragment = $(document.createDocumentFragment());

           result.forEach(function(data, index) {
    // Skip rows where the due fee is 0
    if (data.dueFee == data.total_fee) {
        return;
    }

    // Calculate serial number and fees
    let serialNumber = response.total - (index + (response.current_page - 1) * response.per_page);
    let paid_status = `<a href="javascript:void(0);" class="btn btn-info btn-sm schdelue_btn" data-student_id="${data.id}" data-fee_due="${data.dueFee}" data-total_fee="${data.total_fee}">Collect</a>`;
    
    let total_fee = data.total_fee || 0;
    let due_fee_show = `<td style="background:#3b5998; color: aliceblue;white-space:nowrap;">&#8377; ${data.dueFee || total_fee}</td>`;
    let next_due_date = data.next_due_date || '';
if (next_due_date) {
    let date = new Date(next_due_date); // Convert to Date object
    let formattedDate = date.toLocaleDateString('en-GB'); // Format as DD/MM/YYYY
    next_due_date = formattedDate.replace(/\//g, '-'); // Replace '/' with '-'
} 
 let show_names ='';
 
         if(affiliate_id == '2834'){
        
        show_names =`<td><span>${data.name ?? '-'}</span></td><td><span>${data.l_name ?? '-'}</span></td>`;
    }else{
        
        show_names =`<td><span>${data.name ?? '-'}</span></td>`;
    }
    
    let row = `
        <tr>
            <td>${serialNumber}</td>
            <td class="text-center">
                <a href="{{ url('digitalclass/${data.id}/student-details') }}" data-id="${data.id}">
                    <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible"/>
                </a>
            </td>
            <td class="text-center">${paid_status}</td>
            ${due_fee_show}
            <td style="white-space:nowrap;">&#8377; ${data.CollectedFee || '-'}</td>
            <td style="white-space:nowrap;">&#8377; ${total_fee}</td>
            <td style="white-space:nowrap;">${data.roll_no || '-'}</td>
             ${show_names}
            <td style="white-space:nowrap;">${data.standard || '-'}</td>
            <td style="white-space:nowrap;">${data.source || '-'}</td>
            <td style="white-space:nowrap;">${data.section || '-'}</td>
            <td style="white-space:nowrap;">${data.session_name || '-'}</td>
            <td style="white-space:nowrap;">${data.transfer_name || '-'}</td>
            <td style="white-space:nowrap;">${data.fine ? `â‚¹ ${data.fine}` : '-'}</td>
            <td style="white-space:nowrap;">${data.OtherAmount ? `â‚¹ ${data.OtherAmount}` : '-'}</td>
            <td style="white-space:nowrap;">${next_due_date}</td>
        </tr>
    `;

    fragment.append(row);

    // Update grand totals
    grandTotalFee += parseFloat(total_fee);
    grandFeeDue += parseFloat(data.dueFee || 0);
});


            tbody.append(fragment);  // Append fragment after loop

            // Update grand totals in UI
            $('#grandTotalFee').text(`â‚¹${grandTotalFee.toFixed(0)}`);
            $('#grandFeeDue').text(`â‚¹${grandFeeDue.toFixed(0)}`);
            total_received_fee = grandTotalFee - grandFeeDue;
            $('#grandReceivedFee').text(`â‚¹${total_received_fee}`);

            // Pagination handling
         
         if (response.last_page > 1) {
    for (let i = 1; i <= response.last_page; i++) {
   pagination.append(`
    <li class="page-item ${i === response.current_page ? 'active' : ''}">
        <a class="page-link" href="javascript:void(0);" 
            onclick="all_schdelue_data(${i}, 
                '${search || ''}', 
                '${source || ''}', 
                '${fromDate || ''}', 
                '${toDate || ''}', 
                '${class_type || ''}', 
                '${section || ''}', 
                '${standard || ''}', 
                '${session_name || ''}', 
                '${transfer_name || ''}'
            )">${i}</a>
    </li>
`);

    }
}


            // Fee collection event handler
            $('.schdelue_btn').off('click').on('click', function() {
                var student_id = $(this).data('student_id');
                var fee_due = $(this).data('fee_due') || $(this).data('total_fee');
                var total_fee = $(this).data('total_fee');

                $('#student_id').val(student_id);
                $('#fee_due').val(fee_due);
                $('#total_fee').val(total_fee);
                $('#SchedulefeeModal').modal('show');
            });
        }
    });
}
      
      //  schedulefee_form
$('#schedulefee_form').submit(function(e) {
    
   var fee_due = parseFloat($('#fee_due').val());
    var collecting_amount = parseFloat($('#collecting_amount').val());

   

    if (collecting_amount > fee_due) {
        swal("Collecting Amount should be more than the due fee!", "", "error");
        return;
    }
     
     
     
            $("#btn_fee_received").prop('disabled', true);
            $(".spinner-border-sm").css("display", "inline-block");
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('schedulefee_collect')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#SchedulefeeModal').modal('hide');
                swal("Fee Collected   Successfully", "", "success");
                 $('#schedulefee_form')[0].reset();
                 all_schdelue_data(currentPage);
                 $("#btn_fee_received").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#btn_fee_received").prop('disabled', false);
              }
            });
          });
          
        //   Fine Form
$('#fine_form').submit(function(e) {
    

     
     
            $("#btn_fine_received").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('fine_collect')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#FineModal').modal('hide');
                swal("Fine Collected   Successfully", "", "success");
                all_schdelue_data(currentPage);
                 $("#btn_fine_received").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#btn_fine_received").prop('disabled', false);
              }
            });
          });
          
        


$('#exportButtonExcel').on('click', function() {
    var affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        data: {
            affiliate_id: affiliate_id,
             data_name: "student_fee_data_individual",
            source: source,
            from_date: fromDate,
            to_date: toDate,
            status: class_type,
            section:section,
            class_type:standard,
            session_name:session_name,
            transfer_name:transfer_name
        },
        success: function(response) {
            var result = JSON.parse(response);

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
                formData.append('file', blob, 'fees.xlsx');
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
                            downloadLink.download = 'fees.xlsx';  // File name for download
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
     
     saveAs(blob, 'fees.xlsx');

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
        data: {
          affiliate_id: affiliate_id,
             data_name: "student_fee_data_individual",
            source: source,
            from_date: fromDate,
            to_date: toDate,
            status: class_type,
           section:section,
            class_type:standard,
            session_name:session_name,
            transfer_name:transfer_name
        },
        success: function(response) {
            var result = JSON.parse(response);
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
                    formData.append('file', pdfBlob, 'fees.pdf');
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
                                downloadLink.download = 'fees.pdf';  // File name for download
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
                    doc.save('fees.pdf');
                }
            }
        }
    });
});
          
          $('.all_plan_modal').on('click', function(e) {
            $('#getpremiummodal').modal('show');
          });
          $('.ifstartup').on('click', function(e) {
            $('#getpremiummodal').modal('show');
          });
          $(".common_modal_btn").click(function() {
            $("#commonmodal").modal('show');
          });
          
          // Import fee Data 
          
             $('#import_data').on('click', function(e) {
            $('#ImportModal').modal('show');
          });
          
          
                  //   Fine Form
        $('#import_form').submit(function(e) {
 
            $("#import_submit_btn").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('import/fee/data')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#ImportModal').modal('hide');
                swal("Fine Collected   Successfully", "", "success");
                all_schdelue_data(currentPage);
                 $("#import_submit_btn").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#import_submit_btn").prop('disabled', false);
              }
            });
          });
  
        </script>
      </body>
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