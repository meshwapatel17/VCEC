@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php


$student_class = DB::table('app_program_student_class')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$student_section = DB::table('app_program_student_section')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
    $admission_session= DB::table('app_program_student_session')->where('affiliate_id',$teacherlogin->affiliate_id)->get();

    $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    // Format as "Monday 12 May $ongoingSeconds = $currentDateTime->format('s');
    // Extract the seconds part $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));
    
    $sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('created_at', 'desc')
    ->get();

    $total_fee =0;
$fee_due =0;

$total_sbmited_fee =0;

$student_transfer = DB::table('app_program_enquiry_transfer')->where('affiliate_id',$teacherlogin->affiliate_id)->get();

$total_admission = DB::table('app_program_enquiries')
    ->where('is_admission', '=', '1')
    ->where('upgrade_status', '=', '0')
    ->where('status', '=', 'DONE')
    ->where('delete_status', '=', '0')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->get();
  
  $todayDate = \Carbon\Carbon::now()->format('Y-m-d'); 

$today_fee = DB::table('app_program_enquiries')
    ->where('is_admission', '=', '1')
    ->where('upgrade_status', '=', '0')
    ->where('status', '=', 'DONE')
    ->where('course_status', '=', '0')
    ->where('delete_status', '=', '0')
    
    ->where('next_due_date', '<=', $todayDate)
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->get();
    
   
    
$submitted_fee_details = DB::table('app_program_affiliate_fee')
                        ->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id')
    ->where('app_program_affiliate_fee.affiliate_id', $teacherlogin->affiliate_id)
    ->where('app_program_enquiries.status','=','DONE')
    ->where('app_program_enquiries.delete_status', '=', '0')
    ->where('app_program_enquiries.upgrade_status', '=', '0')
    ->get();
    
    
        foreach($submitted_fee_details as $data){
    
        $total_sbmited_fee += is_numeric($data->submited_fee) ? $data->submited_fee : 0;
    }
    
    
foreach ($total_admission as $fee_details) {
    // Ensure the value is numeric
    $total_fee += is_numeric($fee_details->total_fee) ? $fee_details->total_fee : 0;
    
    
}

 $fee_due = $total_fee - $total_sbmited_fee;
 
 $student_category= DB::table('app_program_affiliate_student_category')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$admission_location= DB::table('app_program_student_location')->where('affiliate_id',$teacherlogin->affiliate_id)->get();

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
              @if($teacherlogin->affiliate_id != '1574')
                <div class="row mb-2 p-4" style="border-bottom:1px solid #ebebeb;">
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
    <h5 class="card-title">Total Fees  </h5>
    <p class="card-text"> <img width="48" height="48" src="https://img.icons8.com/external-flaticons-flat-flat-icons/48/external-fees-university-flaticons-flat-flat-icons-2.png" alt="external-fees-university-flaticons-flat-flat-icons-2"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;"  >₹ <span id="grand_total">{{$total_fee ?? '0'}}</span></span>  </p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-2 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Collected Fees <br></h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/checkmark.png" alt="checkmark"/> &ensp;<span style="  font-size: 20px;font-weight: 600;" > ₹ <span id="grand_collected">{{$total_sbmited_fee ?? '0'}}</span></span></p>
  </div>
</div>
         </div>
         <div class="col-lg-3 p-2 mb-0">
             <div class="card" >

  <div class="card-body">
        <!--<span class="btn btn-sm btn-primary"  style="float:right;" > View More </span>-->
   
    <h5 class="card-title">Due Fees  </h5>  
  

    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/delete-sign.png" alt="delete-sign"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" >₹ <span id="grand_due">{{$fee_due ?? '0'}}</span></span></p>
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
                   @if($teacherlogin->affiliate_id == '2977') 
                  <label  class="form-label">Course</label>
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
                   @if($teacherlogin->affiliate_id == '2977') 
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
               @if($teacherlogin->affiliate_id == '2834')
              
                                                       <div class=" mt-2 col-md-4">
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
                         <div class="mt-2 col-md-4">
<label class="form-label">Category</label>
<select class="form-control" id="enquiryCategory" aria-label="Default select example">
     <option selected disabled>Select</option>
    @foreach($student_category as $data)
  <option value="{{$data->category}}">{{$data->category}}</option>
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
           @endif
            <div class="card-header py-3">
                <h3 class="mt-2" ><b style="font-size:18px;"> Collect Fee  (<span class="total_admission">0</span>)</b>
  
    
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
                        <th class="text-center" style="white-space:nowrap;">Total Transport Fee</th>
                        <th class="text-center" style="white-space:nowrap;">Due Transport Fee</th>

                        <th class="text-center" style="white-space:nowrap;">Roll No</th>
                     
                        <th class="text-center" style="white-space:nowrap;">Student Name</th>
                         @if($teacherlogin->affiliate_id == '2977') 
                        <th class="text-center" style="white-space:nowrap;">Course</th>
                        @else
                        <th class="text-center" style="white-space:nowrap;">Class</th>
                        @endif
                        <th class="text-center" style="white-space:nowrap;">Admission Source</th>
                         @if($teacherlogin->affiliate_id == '2834')
                                               <th style="white-space: pre !important;">Location</th>
                                               @endif
                                                @if($teacherlogin->affiliate_id == '2977') 
                        <th class="text-center" style="white-space:nowrap;">Batch</th>
                        @else
                        <th class="text-center" style="white-space:nowrap;">Section</th>
                        @endif
                        <th class="text-center" style="white-space:nowrap;">Category</th>
                        <th class="text-center" style="white-space:nowrap;">Session</th>
                        <th class="text-center" style="white-space:nowrap;">Transfer To</th>
                       
                        <th class="text-center" style="white-space:nowrap;">Fine</th>
                        <th class="text-center" style="white-space:nowrap;">Other Amount</th>
                        <th class="text-center" style="white-space:nowrap;">Update Due Date</th>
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
          <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Record </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="delete_yes">
                  <div class="modal-body"> @csrf <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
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
                        <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
                        <input type="hidden" name="staff_id" value="{{$teacherlogin->id}}">
                        <fieldset>
                          <div class="row">
                           
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Due  Fee </label>
                                <input class="form-control" id="fee_due"  readonly type="text" >
                              </div>
                            </div>
                             <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Collecting Amount  </label>
                                <input class="form-control" id="collecting_amount"  name="submited_fee" type="text"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" >
                              </div>
                            </div>
                         
                         @if($teacherlogin->affiliate_id == 2823)
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Due Transport Fee  </label>
                                <input class="form-control" id="duetransportfee"   type="text" readonly >
                              </div>
                            </div>
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Collecting Transport Amount </label>
                                <input class="form-control" name="transport_amount" id="collecting_transport"   type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" >
                              </div>
                            </div>
                            
                            @endif
                        
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Fine Amount </label>
                                <input class="form-control" name="fines"   type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" >
                              </div>
                            </div>
                             <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Other Amount  </label>
                                <input class="form-control"   name="other_amount" type="text"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
                              </div>
                            </div>
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Date </label>
                                <input class="form-control" name="date" type="date" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-4">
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
                            <div class="col-sm-6">
                              <div class="mb-3" id="transaction_id_div">
                                <label class="form-label" for=""> Transaction Id</label>
                                <input class="form-control " name="transaction_id" type="text">
                              </div>
                              <div class="mb-3" id="cheque_no_div"></div>
                            </div>
                              <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for="">Next Due Date</label>
                                <input class="form-control" name="next_due_date" type="date"  >
                              </div>
                            </div>
                              <div class="col-sm-12">
                              <div class="mb-3">
                                <label class="form-label" for="">Remarks</label>
                                <input class="form-control" name="remark" type="text" >
                              </div>
                            </div>
                               
                            <div class="col-sm-12">
                              <div class="form-check mb-2">
  <input class="form-check-input" type="checkbox" value="1" name="student_copy">
  <label class="form-check-label" for="flexCheckDefault">
  Do you want to generated student copy ?
  </label>
</div>
                            </div>
                          </div>
                         
                          
                         
                          <button type="submit" class="btn btn-primary mt-3" id="btn_fee_received">Submit</button>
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
                        <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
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
    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />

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
       
       <!-- Modal -->
<div class="modal fade" id="CountModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Due Fee Details </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <div class="table-responsive">
                               
                               
                   <table class="table table-bordered" id="missedfollowup_table" style="width:-webkit-fill-available;" cellspacing="0">

                                    <thead>
                                        <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                        <th style="white-space: pre !important;">View</th>
                                         <th style="white-space: pre !important;">Name</th>
                                        <th style="white-space: pre !important;">Contact</th>
                                        <th style="white-space: pre !important;">Category</th>
                                        <th style="white-space: pre !important;">Due Date</th>
                                         <th style="white-space: pre !important;">Update Date</th>
                                       
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                        @foreach($today_fee as $key=>$data)
                                        <tr>
                                            <td>{{$key + 1}}</td>
                                            <td><a href="https://partner.digitalclassworld.com/digitalclass/{{$data->id}}/staff/student-details" target="_blank"><img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible"></a></td>
                                            <td>{{$data->name}}</td>
                                            <td>{{$data->phone}}</td>
                                            <td>{{$data->category}}</td>
                                            <td>{{$data->next_due_date}}</td>
                                             <td>
                                                <a href="javascript:void(0);"  data-id="{{$data->id}}"
                 data-due_date="{{$data->next_due_date}}"
                 class="btn btn-sm btn-info new_update_date_btn" >Update</a>
                                            </td>
                                            
                                        </tr>
                                      @endforeach
  

                                      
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

<div class="modal fade" id="DuedateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Due Date </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="update_date_form">
                        <input type="hidden" name="student_id" id="update_student_id" value="">
                       
                        <fieldset>
                          <div class="row">
                           
                            <div class="col-sm-12">
                              <div class="mb-3">
                                <label class="form-label" for="">Due Date  </label>
                                 <input type="date" class="form-control" name="next_due_date" id="update_due_date" value="">
                              </div>
                            </div>
                           
                          </div>
                       
                          <button type="submit" class="btn btn-primary" id="btn_due_date">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div class="modal fade" id="NewDuedateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Due Date </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="new_update_date_form">
                        <input type="hidden" name="student_id" id="new_update_student_id" value="">
                       
                        <fieldset>
                          <div class="row">
                           
                            <div class="col-sm-12">
                              <div class="mb-3">
                                <label class="form-label" for="">Due Date  </label>
                                 <input type="date" class="form-control" name="next_due_date" id="new_update_due_date" value="">
                              </div>
                            </div>
                           
                          </div>
                       
                          <button type="submit" class="btn btn-primary" id="update_btn_due_date">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>


        </section> 
        
 <div class="modal fade" id="EmiModal" tabindex="-1" aria-labelledby="EmiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Fee Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered" id="feeTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Due Date</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Pay</th>
            </tr>
          </thead>
          <tbody id="feeTableBody">
            <!-- Fee rows will be appended here -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

                            <div class="modal fade" id="EmifeeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Collect Fee </h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="contact-cotant">
                    <div class="contact_form">
                      <form method="post" action="javascript:void(0);" id="emifee_form">
                        <input type="hidden" name="id" id="emifees_id" value="">
                        <input type="hidden" name="staff_id" value="{{$teacherlogin->id}}">
                        <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
                        <fieldset>
                          <div class="row">
                           
                         
                             <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Collecting Amount  </label>
                                <input class="form-control" id="emicollecting_amount"  name="submited_fee" readonly type="text"  minlength="3" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" >
                              </div>
                            </div>
                          
                          
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Date </label>
                                <input class="form-control" name="date" type="date" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-4">
                              <div class="mb-3">
                                <label class="form-label" for="">Reciept No. </label>
                                <input class="form-control" name="receipet_no" type="text" required placeholder="1 2 3 . . .">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3">
                                <label class="form-label" for=""> Payment Mode</label>
                                <select class="form-control" name="payment_mode" required aria-label="Default select example">
                                  <option value="Online">Online</option>
                                  <option value="Offline">Offline</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-6">
                             
                                    <label class = "form-label"    class = "control-label mb-10" >Select Option</label>
                                    <select class = "form-control"    name = "online_offline_payment_option" > 
                                    <option value = "UPI" > UPI </option> 
                                    <option value = "NET BANKING" > NET BANKING </option> 
                                    <option value = "CREDIT CARD" > CREDIT CARD </option>
                                    <option value = "DEBIT CARD" > DEBIT CARD </option>
                                    <option value = "CASH" > CASH </option>
                                    
                                    </select> 
                                   
                            </div>
                            <div class="col-sm-6">
                              <div class="mb-3" id="transaction_id_div">
                                <label class="form-label" for=""> Transaction Id</label>
                                <input class="form-control " name="transaction_id" type="text">
                              </div>
                              <div class="mb-3" id="cheque_no_div"></div>
                            </div>
                             
                               
                            <div class="col-sm-12">
                              <div class="form-check mb-2">
  <input class="form-check-input" type="checkbox" value="1" name="student_copy">
  <label class="form-check-label" for="flexCheckDefault">
  Do you want to generated student copy ?
  </label>
</div>
                            </div>
                            
                            
                          </div>
                         
                          
                         
                          <button type="submit" class="btn btn-primary mt-3" id="btn_fee_received">Submit</button>
                        </fieldset>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

    
        <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    
<script>
/* ---------- GLOBAL STATE (persists across actions) ---------- */
var state = {
  currentPage: 1,
  search: "",
  source: "",
  fromDate: "",
  toDate: "",
  class_type: "",
  standard: "",
  section: "",
  session_name: "",
  transfer_name: "",
  enquiryCategory: "",
  locationsearch: ""
};

/* ---------- UTIL ---------- */
function debounce(fn, wait) {
  let t;
  return function () {
    clearTimeout(t);
    const ctx = this, args = arguments;
    t = setTimeout(() => fn.apply(ctx, args), wait);
  };
}

/* ---------- LOAD WRAPPER ---------- */
function load(page) {
  if (typeof page === "number" && !Number.isNaN(page)) {
    state.currentPage = page;
  }
  all_schdelue_data(state);
}

/* ---------- DOCUMENT READY ---------- */
$(document).ready(function () {
  $('#CountModal').modal('show');

  /* Search (debounced) */
  $('.search_data').on('keyup', debounce(function () {
    const val = $(this).val().trim();
    if (val.length >= 3) {
      state.search = val;
      load(1); // new search => go to page 1
    } else {
      state.search = ""; // clear search but keep page the same
      load(state.currentPage);
    }
  }, 300));

  /* Search button (filters) */
  $('#searchButton').on('click', function () {
    state.source        = $('#enquirySource').val() || '';
    state.fromDate      = $('#enquiryFromDate').val() || '';
    state.toDate        = $('#enquiryToDate').val() || '';
    state.class_type    = $('#class_type').val() || '';
    state.transfer_name = $('#transfer_name').val() || '';
    state.search        = $('.search_data').val() || '';
    state.standard      = $('#standard').val() || '';
    state.session_name  = $('#admissionsession').val() || '';
    state.section       = $('#section').val() || '';
    state.enquiryCategory = $('#enquiryCategory').val() || '';
    state.locationsearch = $('#locationsearch').val() || '';

    load(1); // new filter => page 1
  });

  /* Reset button (clear filters) */
  $('#resetButton').on('click', function () {
    $('#enquirySource, #admissionsession, #class_type, #section, #standard, #transfer_name, #enquiryCategory, #locationsearch').val('Select');
    $('#enquiryFromDate, #enquiryToDate').val('');
    $('.search_data').val('');

    state = {
      currentPage: 1,
      search: "",
      source: "",
      fromDate: "",
      toDate: "",
      class_type: "",
      standard: "",
      section: "",
      session_name: "",
      transfer_name: "",
      enquiryCategory: "",
      locationsearch: ""
    };

    load(1);
  });

  /* Payment Mode UI handling */
  function renderPaymentSubOption(mode) {
    if (mode === "Online") {
      $('#payment_selected_option').html(
        '<div class="col-lg-12">' +
          '<label class="form-label">Select Option</label>' +
          '<select class="form-control" name="online_offline_payment_option">' +
            '<option value="UPI">UPI</option>' +
            '<option value="NET BANKING">NET BANKING</option>' +
            '<option value="CREDIT CARD">CREDIT CARD</option>' +
            '<option value="DEBIT CARD">DEBIT CARD</option>' +
          '</select>' +
        '</div>'
      );
      $('#cheque_no_div').html('');
      $('#transaction_id_div').html(
        '<label class="form-label">Transaction Id</label>' +
        '<input class="form-control" name="transaction_id"  type="text">'
      );
    } else if (mode === "Offline") {
      $('#payment_selected_option').html(
        '<div class="col-lg-12">' +
          '<label class="form-label">Select Option</label>' +
          '<select class="form-control" name="online_offline_payment_option" id="online_offline_payment_option">' +
            '<option value="CASH">CASH</option>' +
            '<option value="CHEQUE">CHEQUE</option>' +
          '</select>' +
        '</div>'
      );
      $('#transaction_id_div').html(
        '<label class="form-label">Transaction Id</label>' +
        '<input class="form-control" name="transaction_id" type="text">'
      );
      $(document).off('change', '#online_offline_payment_option').on('change', '#online_offline_payment_option', function () {
        if (this.value === "CHEQUE") {
          $('#cheque_no_div').html(
            '<label class="form-label">Cheque No.</label>' +
            '<input class="form-control" type="text" name="cheque_no" />'
          );
          $('#transaction_id_div').html(
            '<label class="form-label">Transaction Id</label>' +
            '<input class="form-control" name="transaction_id"  type="text">'
          );
        } else {
          $('#cheque_no_div').html('');
          $('#transaction_id_div').html(
            '<label class="form-label">Transaction Id</label>' +
            '<input class="form-control" name="transaction_id"  type="text">'
          );
        }
      });
    } else {
      $('#payment_selected_option').html('');
      $('#cheque_no_div').html('');
      $('#transaction_id_div').html('');
    }
  }

  const modeEl = document.getElementById('selecetion_payment_mode');
  if (modeEl) {
    renderPaymentSubOption(modeEl.value);
    modeEl.addEventListener('change', function () {
      renderPaymentSubOption(this.value);
    });
  }

  /* One-time event delegation for dynamic rows */
  $(document).on('click', '.schdelue_btn', function () {
    var student_id        = $(this).data('student_id');
    var fee_due           = $(this).data('fee_due') || $(this).data('total_fee') || 0;
    var total_fee         = $(this).data('total_fee') || 0;
    var duetransportfee   = $(this).data('duetransportfee') || 0;

    $('#student_id').val(student_id);
    $('#fee_due').val(fee_due);
    $('#total_fee').val(total_fee);
    $('#duetransportfee').val(duetransportfee);
    $('#SchedulefeeModal').modal('show');
  });
  
    
             // View emi view_emis
  
     $(document).on('click', '.view_emis', function () {
    var student_id = $(this).data('student_id');
    $('#EmiModal').modal('show');

    $.ajax({
        url: '/get-student-emi-fee/' + student_id,
        type: 'GET',
        success: function (response) {
            $('#feeTableBody').empty(); // Clear previous data

            if (response.length > 0) {
$.each(response, function (index, fee) {
    // Format due date
    let dueDate = fee.due_date ? new Date(fee.due_date).toLocaleDateString('en-GB') : 'Not Available';

    let statusBtn = fee.paid_status == 'Paid' 
        ? `<button class="btn btn-success btn-sm" disabled>Paid</button>` 
        : `<button class="btn btn-danger btn-sm pay_fee">Due</button>`;

    let payBtn = fee.paid_status == 'Paid' 
        ? `<button class="btn btn-success btn-sm" disabled>PAID</button>` 
        : `<button class="btn btn-primary btn-sm pay_fee" data-id="${fee.id}" data-submited_fee="${fee.submited_fee}">Collect</button>`;

    $('#feeTableBody').append(`
        <tr>
            <td>${index + 1}</td>
            <td>${dueDate}</td>
            <td>${fee.submited_fee}</td>
            <td>${statusBtn}</td>
            <td>${payBtn}</td>
        </tr>
    `);
});




  
            $('.pay_fee').on('click', function(e) {
            var id = $(this).attr("data-id");
            var due_date = $(this).attr("data-due_date");
            var submited_fee = $(this).attr("data-submited_fee");
            
          
            $('#emifees_id').val(id);
            $('#emicollecting_amount').val(submited_fee);
            $('#EmifeeModal').modal('show');
          });
          
            } else {
                $('#feeTableBody').append(`<tr><td colspan="4">No fee records found.</td></tr>`);
            }
        },
        error: function () {
            $('#feeTableBody').html('<tr><td colspan="4">Failed to load data.</td></tr>');
        }
    });
});

  $(document).on('click', '.update_date_btn', function () {
    var due_date   = $(this).data('due_date') || '';
    var student_id = $(this).data('id') || '';
    $('#update_due_date').val(due_date);
    $('#update_student_id').val(student_id);
    $('#DuedateModal').modal('show');
  });

  /* Pagination (event delegation) */
  $(document).on('click', '#pagination .page-link[data-page]', function (e) {
    e.preventDefault();
    var p = parseInt($(this).data('page'), 10);
    if (!Number.isNaN(p)) load(p);
  });

  /* Initial load */
  load(1);
});

/* ---------- AJAX CORE ---------- */
function all_schdelue_data(s) {
  var affiliate_id = $("#affiliate_id").val();
  var search_data = s.search || ($(".search_data").val() || "");

  $.ajax({
    url: "{{ url('all_schdelue_data') }}",
    type: "POST",
    data: {
      affiliate_id: affiliate_id,
      search: search_data,
      page: s.currentPage,
      source: s.source,
      from_date: s.fromDate,
      to_date: s.toDate,
      class_type: s.class_type,
      section: s.section,    // ✅ correct mapping
      standard: s.standard,  // ✅ correct mapping
      session_name: s.session_name,
      transfer_name: s.transfer_name,
      category: s.enquiryCategory,
      locationsearch: s.locationsearch
    },
    success: function (response) {
      // Persist page from server
      state.currentPage = response.current_page || state.currentPage;

      var tbody       = $('#myTable_enq tbody');
      var pagination  = $('#pagination');
      var result      = response.data || [];
      var total       = response.total || 0;
      var grand_total = response.grand_total || 0;
      var grand_collected = response.collected_total || 0;
      var grand_due   = response.due_total || 0;

      $('.total_admission').text(total);
      $('#grand_total').text(grand_total);
      $('#grand_collected').text(grand_collected);
      $('#grand_due').text(grand_due);

      tbody.empty();
      pagination.empty();

      var rows = [];
      result.forEach(function (data, index) {
        var serialNumber = response.total - (index + (response.current_page - 1) * response.per_page);

var paid_status = '';

if (data.total_fee == null) {
    paid_status = '-';
} else {
    if (data.emi_status == '1') {
        // EMI active, show View EMI button
        paid_status = `<a href="javascript:void(0)" class="btn btn-sm btn-info view_emis" data-student_id="${data.id}">View EMI</a>`;
    } else {
        // EMI not active, check fees due
        if ((data.dueFee > 0) || (data.duetransportfee > 0)) {
            paid_status = `<a href="javascript:void(0);" class="btn btn-info btn-sm schdelue_btn"
                            data-student_id="${data.id}"
                            data-fee_due="${data.dueFee}"
                            data-total_fee="${data.total_fee}"
                            data-duetransportfee="${data.duetransportfee || 0}">Collect</a>`;
        } else {
            // No fees due, show Paid button
            paid_status = '<a href="javascript:void(0);" class="btn btn-success btn-sm">Paid</a>';
        }
    }
}



        var total_fee = data.total_fee || 0;

        var due_fee_td = (data.dueFee == 0)
          ? '<td>No Due</td>'
          : `<td style="background:#3b5998;color:#fff;white-space:nowrap;">&#8377; ${data.dueFee || total_fee}</td>`;

        var next_due_date = data.next_due_date || '';
        if (next_due_date) {
          var d = new Date(next_due_date);
          if (!isNaN(d)) {
            var formatted = d.toLocaleDateString('en-GB').replace(/\//g, '-'); // DD-MM-YYYY
            next_due_date = formatted;
          }
        }
          var affiliate_id = $('#affiliate_id').val();
           let show_location ='';
           
           if(affiliate_id == '2834'){
        
        show_location =`<span>${data.location ?? '-'}</span>`;
    }

        rows.push(`
          <tr>
            <td>${serialNumber}</td>
            <td class="text-center">
              <a href="{{ url('digitalclass/${data.id}/staff/student-details') }}" data-id="${data.id}">
                <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible"/>
              </a>
            </td>
            <td class="text-center">${paid_status}</td>
            ${due_fee_td}
            <td style="white-space:nowrap;">&#8377; ${data.CollectedFee || '-'}</td>
            <td style="white-space:nowrap;">&#8377; ${total_fee}</td>
            <td style="white-space:nowrap;">${data.transport_fee || '-'}</td>
            <td style="white-space:nowrap;">${data.duetransportfee || '-'}</td>
            <td style="white-space:nowrap;">${data.roll_no || '-'}</td>
            <td style="white-space:nowrap;">${data.name || '-'}</td>
            <td style="white-space:nowrap;">${data.standard || '-'}</td>
            <td style="white-space:nowrap;">${data.source || '-'}</td>
            <td style="white-space:nowrap;">${show_location || '-'}</td>
            <td style="white-space:nowrap;">${data.section || '-'}</td>
            <td style="white-space:nowrap;">${data.category || '-'}</td>
            <td style="white-space:nowrap;">${data.session_name || '-'}</td>
            <td style="white-space:nowrap;">${data.transfer_name || '-'}</td>
            <td style="white-space:nowrap;">${data.fine ? `&#8377; ${data.fine}` : '-'}</td>
            <td style="white-space:nowrap;">${data.OtherAmount ? `&#8377; ${data.OtherAmount}` : '-'}</td>
            <td style="white-space:nowrap;">${next_due_date}</td>
            <td style="white-space:nowrap;">
              <a class="btn btn-sm btn-primary update_date_btn"
                 href="javascript:void(0);"
                 data-id="${data.id}"
                 data-due_date="${data.next_due_date || ''}">
                 Update Due Date
              </a>
            </td>
          </tr>
        `);
      });

      tbody.html(rows.join(''));
      
      

      // Pagination
      renderPagination(response.current_page || 1, response.last_page || 1);
    },
    error: function () {
      // handle as needed
    }
  });
}

/* ---------- PAGINATION RENDER ---------- */
function renderPagination(current, last) {
  var $p = $('#pagination');
  $p.empty();
  if (last <= 1) return;

  function pageItem(p, isActive) {
    return `<li class="page-item ${isActive ? 'active' : ''}">
              <a class="page-link" href="#" data-page="${p}">${p}</a>
            </li>`;
  }
  function ellipsis() {
    return `<li class="page-item disabled"><span class="page-link">...</span></li>`;
  }

  if (current > 3) {
    $p.append(pageItem(1, false));
    $p.append(pageItem(2, false));
    $p.append(ellipsis());
  }

  var start = Math.max(1, current - 2);
  var end   = Math.min(last, current + 2);
  for (var i = start; i <= end; i++) {
    $p.append(pageItem(i, i === current));
  }

  if (current < last - 2) {
    $p.append(ellipsis());
    $p.append(pageItem(last - 1, false));
    $p.append(pageItem(last, false));
  }
}

/* ---------- FEE COLLECTION FORM (DO NOT RESET PAGE) ---------- */
$('#schedulefee_form').on('submit', function (e) {
  e.preventDefault();

  var fee_due = parseFloat($('#fee_due').val()) || 0;
  var collecting_amount = parseFloat($('#collecting_amount').val()) || 0;

  var duetransportfee = parseFloat($('#duetransportfee').val()) || 0;
  var collecting_transport_amount = parseFloat($('#collecting_transport').val()) || 0;

  if (collecting_amount > fee_due) {
    swal("Collecting Amount should not be more than the due fee!", "", "error");
    return;
  }
  if(duetransportfee){
      
  if (collecting_transport_amount > duetransportfee) {
    swal("Collecting Amount should not be more than the due fee!", "", "error");
    return;
  }
  
  }


  $("#btn_fee_received").prop('disabled', true);
  $(".spinner-border-sm").css("display", "inline-block");

  var formData = new FormData(this);

  $.ajax({
    type: "POST",
    url: "{{ url('schedulefee_collect') }}",
    data: formData,
    processData: false,
    contentType: false,
    dataType: 'json',
    encode: true,
    success: function (data) {
      $('#SchedulefeeModal').modal('hide');
      swal("Fee Collected Successfully", "", "success");
      $('#schedulefee_form')[0].reset();

      // ✅ reload the SAME page & SAME filters (no reset to 1)
      load(state.currentPage);

      $("#btn_fee_received").prop('disabled', false);
      $(".spinner-border-sm").hide();
    },
    error: function () {
      swal("Something Went Wrong!", "", "error");
      $("#btn_fee_received").prop('disabled', false);
      $(".spinner-border-sm").hide();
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
            source: state.source,
      from_date: state.fromDate,
      to_date: state.toDate,
      class_type: state.class_type,
      section: state.section,    // ✅ correct mapping
      standard: state.standard,  // ✅ correct mapping
      session_name: state.session_name,
      transfer_name: state.transfer_name,
      category: state.enquiryCategory,
      locationsearch: state.locationsearch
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
            source: state.source,
      from_date: state.fromDate,
      to_date: state.toDate,
      class_type: state.class_type,
      section: state.section,    // ✅ correct mapping
      standard: state.standard,  // ✅ correct mapping
      session_name: state.session_name,
      transfer_name: state.transfer_name,
      category: state.enquiryCategory,
      locationsearch: state.locationsearch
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
          
          
           // Update date form
          
        $('#update_date_form').submit(function(e) {
 
            $("#btn_due_date").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('update_next_due_date')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#DuedateModal').modal('hide');
                swal("Date Updated Successfully", "", "success");
                all_schdelue_data(1);
                 $("#btn_due_date").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#btn_due_date").prop('disabled', false);
              }
            });
          });
          
          
                  $('#new_update_date_form').submit(function(e) {
 
            $("#update_btn_due_date").prop('disabled', true);
            e.preventDefault();
            var formData = new FormData(this);
            $.ajax({
              type: "POST",
              url: "{{url('update_next_due_date')}}",
              data: formData,
              processData: false,
              contentType: false,
              dataType: 'json',
              encode: true,
              success: function(data) {
                $('#NewDuedateModal').modal('hide');
               swal("Date Updated Successfully", "", "success")
.then(function() {
    location.reload();
});
                
                 
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#update_btn_due_date").prop('disabled', false);
              }
            });
          });


            // Emi fee form
  
          $('#emifee_form').submit(function(e) {
        $("#btn_fee_received").prop('disabled', true);
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('student_submit_emi')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
           
          swal("Fee Submited  Successfully!", "success");
           
             load(state.currentPage);
           $('#emifee_form')[0].reset();
           
           $('#EmiModal').modal('hide');
           $('#EmifeeModal').modal('hide');

            $("#btn_fee_received").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
            $("#btn_fee_received").prop('disabled', false);
          }
        });
      });
  
  
  
      $(document).on('click', '.new_update_date_btn', function () {
    var due_date   = $(this).data('due_date') || '';
    var student_id = $(this).data('id') || '';
    $('#new_update_due_date').val(due_date);
    $('#new_update_student_id').val(student_id);
    $('#NewDuedateModal').modal('show');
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
  window.location = "{{ url('staff/login')}}";
</script>
@endif