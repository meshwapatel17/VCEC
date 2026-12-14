@if(Session::get('admin_login')) 
@foreach(session()->get('admin_login') as $adminlogin) 
@extends('Admin.layouts.testmaster') 
@section('testcontent') 
<input type="hidden" id="affiliate_id" value="{{ $adminlogin->id ?? 1487 }}"/>
@php 
$student_class = collect();
$student_section = collect();
$admission_session = collect();
$sources = collect();
$student_transfer = collect();
$total_admission = collect();
$today_fee = collect();
$submitted_fee_details = collect();
$student_category = collect();
$admission_location = collect();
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
        $aff_id = $adminlogin->id ?? 1487;
        $total_admission = DB::table('app_program_enquiries')
            ->where(function ($q) {
                $q->where('is_admission', 1)
                  ->orWhere('direct_admission', 1)
                  ->orWhere('admission_status', 1)
                  ->orWhere('status', 'DONE')
                  ->orWhere('status', 'Active');
            })
            ->where(function ($q) {
                $q->where('delete_status', 0)->orWhereNull('delete_status');
            })
            ->where(function ($q) {
                $q->where('upgrade_status', 0)->orWhereNull('upgrade_status');
            })
            ->where(function ($q) {
                $q->where('course_status', 0)->orWhereNull('course_status');
            })
            ->where(function ($q) use ($aff_id) {
                if ($aff_id) {
                    $q->where('affiliate_id', $aff_id)->orWhereNull('affiliate_id')->orWhere('affiliate_id', 1487);
                }
            })
            ->get();

        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_fee')) {
            $today_fee = DB::table('app_program_enquiries')
                ->leftJoin('app_program_affiliate_fee', function ($join) {
                    $join->on('app_program_affiliate_fee.student_id', '=', 'app_program_enquiries.id');
                })
                ->where(function ($q) {
                    $q->where('app_program_enquiries.is_admission', 1)
                      ->orWhere('app_program_enquiries.direct_admission', 1)
                      ->orWhere('app_program_enquiries.admission_status', 1);
                })
                ->where(function ($q) {
                    $q->where('app_program_enquiries.delete_status', 0)->orWhereNull('app_program_enquiries.delete_status');
                })
                ->where(function ($q) {
                    $q->where('app_program_enquiries.upgrade_status', 0)->orWhereNull('app_program_enquiries.upgrade_status');
                })
                ->where(function ($q) {
                    $q->where('app_program_enquiries.course_status', 0)->orWhereNull('app_program_enquiries.course_status');
                })
                ->where(function ($q) use ($aff_id) {
                    if ($aff_id) {
                        $q->where('app_program_enquiries.affiliate_id', $aff_id)->orWhereNull('app_program_enquiries.affiliate_id');
                    }
                })
                ->select(
                    'app_program_enquiries.*',
                    DB::raw("
                        COALESCE(
                            SUM(
                                CASE 
                                    WHEN app_program_affiliate_fee.paid_status = 'Paid' 
                                    THEN app_program_affiliate_fee.submited_fee 
                                    ELSE 0 
                                END
                            ), 0
                        ) as submitted_fee_sum
                    "),
                    DB::raw("
                        app_program_enquiries.total_fee - COALESCE(
                            SUM(
                                CASE 
                                    WHEN app_program_affiliate_fee.paid_status = 'Paid' 
                                    THEN app_program_affiliate_fee.submited_fee 
                                    ELSE 0 
                                END
                            ), 0
                        ) as due_fee
                    ")
                )
                ->groupBy(
                    'app_program_enquiries.id',
                    'app_program_enquiries.name',
                    'app_program_enquiries.total_fee',
                    'app_program_enquiries.standard',
                    'app_program_enquiries.next_due_date'
                )
                ->having('due_fee', '>', 0)
                ->orderBy('app_program_enquiries.id', 'DESC')
                ->get();

            $submitted_fee_details = DB::table('app_program_affiliate_fee')
                ->join('app_program_enquiries', 'app_program_enquiries.id', 'app_program_affiliate_fee.student_id')
                ->where('app_program_affiliate_fee.affiliate_id', $adminlogin->id)
                ->where('app_program_enquiries.status', '=', 'DONE')
                ->where('app_program_enquiries.delete_status', '=', '0')
                ->where('app_program_enquiries.upgrade_status', '=', '0')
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

    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_student_category')) {
        $student_category = DB::table('app_program_affiliate_student_category')->where('affiliate_id', $adminlogin->id)->get();
    }
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_student_location')) {
        $admission_location = DB::table('app_program_student_location')->where('affiliate_id', $adminlogin->id)->get();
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

<input type="hidden"  id="institute_name" value="{{$adminlogin->business_name}}"   />

<input type="hidden"  id="institute_phone" value="{{$adminlogin->contact ?? ''}}"   />
<input type="hidden"  id="website" value="/{{$adminlogin->url_slug}}"   />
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
            <a href="{{url('due/fee')}}"> 
             <div class="card" >

  <div class="card-body">
        <span class="btn btn-sm btn-primary"  style="float:right;" > View More </span>
   
    <h5 class="card-title">Due Fees  </h5>  
  

    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/delete-sign.png" alt="delete-sign"/>  &ensp;<span style="  font-size: 20px;font-weight: 600;" >₹ <span id="grand_due">{{$fee_due ?? '0'}}</span></span></p>
  </div>

</div>
  </a>
         </div>
          @if($adminlogin->id == 2823)
         
           <div class="col-lg-3 p-2 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Total Transport Fee <br></h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/checkmark.png" alt="checkmark"/> &ensp;<span style="  font-size: 20px;font-weight: 600;" > ₹ <span id="grand_total_transport_fee">0</span></span></p>
  </div>
</div>
         </div>
           <div class="col-lg-3 p-2 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Collected Transport Fee <br></h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/checkmark.png" alt="checkmark"/> &ensp;<span style="  font-size: 20px;font-weight: 600;" > ₹ <span id="collected_transport_total">0</span></span></p>
  </div>
</div>
         </div>
           <div class="col-lg-3 p-2 mb-0">
             
             <div class="card" >

  <div class="card-body">
    <h5 class="card-title">Due Transport Fee <br></h5>
    <p class="card-text"><img width="48" height="48" src="https://img.icons8.com/keek/48/checkmark.png" alt="checkmark"/> &ensp;<span style="  font-size: 20px;font-weight: 600;" > ₹ <span id="due_transport_total">0</span></span></p>
  </div>
</div>
         </div>
         @endif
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
               @if($adminlogin->id == '2834')
              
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
                         <th style="white-space: pre !important;">Share Due Message</th>
                        <th class="text-center" style="white-space:nowrap;">Collected Fees</th>
                        
                        <th class="text-center" style="white-space:nowrap;">Total Fees</th>
                         @if($adminlogin->id == '2823')
                        <th class="text-center" style="white-space:nowrap;">Total Transport Fee</th>
                        <th class="text-center" style="white-space:nowrap;">Due Transport Fee</th>
                        
                        @endif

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
                         @if($adminlogin->id == '2834')
                                               <th style="white-space: pre !important;">Location</th>
                                               @endif
                                               @if($adminlogin->id == '2977') 
                        <th class="text-center" style="white-space:nowrap;">Course</th>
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
                         
                         @if($adminlogin->id == 2823)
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
                                <input class="form-control" name="receipet_no" type="text"  placeholder="1 2 3 . . .">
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
                                        @if($adminlogin->id == '2834')
                                         <th style="white-space: pre !important;">First Name</th>
                                         <th style="white-space: pre !important;">Last Name</th>
                                         @else
                                         <th style="white-space: pre !important;">Name</th>
                                         @endif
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
                                            <td><a href="/digitalclass/{{$data->id}}/student-details" target="_blank"><img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible"></a></td>
                                             @if($adminlogin->id == '2834')
                                            <td>{{$data->name}}</td>
                                            <td>{{$data->l_name}}</td>
                                            @else
                                            <td>{{$data->name}}</td>
                                            @endif
                                            <td>{{$data->phone}}</td>
                                            <td>{{$data->category}}</td>
                                            <td style="white-space: pre;">{{$data->next_due_date}}</td>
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
                       
                          <button type="submit" class="btn btn-primary" id="update_btn_due_date">Submit</button>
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
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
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
                                <input class="form-control" name="receipet_no" type="text"  placeholder="1 2 3 . . .">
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
  
  
//   sHARE

$(document).on('click', '.share_to_whatsapp', function () {

    var studentName     = $(this).data('name').toUpperCase();
    var studentPhone    = $(this).data('phone');
    var dueFee          = $(this).data('due_fee') || '0';
    var nextDueDate     = $(this).data('next_due_date') || 'N/A';
    var courseName      = $(this).data('course') || 'Not Available';

    var instituteName   = $('#institute_name').val().toUpperCase();
    var institutePhone  = $('#institute_phone').val();
    var website         = $('#website').val();

    var message =
        "Hello *" + studentName + "* 👋\n\n" +
        "We hope you are doing well.\n\n" +
        "This is a gentle reminder regarding the *pending fee* for your course at *" + instituteName + "*.\n\n" +
        "📘 *Course:* " + courseName + "\n" +
        "💰 *Pending Amount:* ₹" + dueFee + "\n" +
        "📅 *Next Due Date:* " + nextDueDate + "\n\n" +
        "We kindly request you to clear the dues at your earliest convenience to avoid any interruption in classes.\n\n" +
        "If you have already made the payment, please ignore this message.\n\n" +
        "For any assistance, feel free to contact us. 😊\n\n" +
        "Warm regards,\n*" + instituteName + "*\n" +
        "📞 " + institutePhone + "\n" +
        "🌐 " + website;

    var encodedMessage = encodeURIComponent(message);

    var isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
    var whatsappUrl = isMobile
        ? `https://api.whatsapp.com/send?phone=91${studentPhone}&text=${encodedMessage}`
        : `https://web.whatsapp.com/send?phone=91${studentPhone}&text=${encodedMessage}`;

    window.open(whatsappUrl, '_blank');
});

//   sHARE
    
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
      var grand_total_transport_fee   = response.grand_total_transport_fee || 0;
      var due_transport_total   = response.due_transport_total || 0;
      var collected_transport_total   = response.collected_transport_total || 0;

      $('.total_admission').text(total);
      $('#grand_total').text(grand_total);
      $('#grand_collected').text(grand_collected);
      $('#grand_due').text(grand_due);
      $('#grand_total_transport_fee').text(grand_total_transport_fee);
      $('#due_transport_total').text(due_transport_total);
      $('#collected_transport_total').text(collected_transport_total);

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
        
        show_location =`<td><span>${data.location ?? '-'}</span></td>`;
      
    }
    
    let show_trans_total ='';
    let show_trans_due ='';
           if(affiliate_id == '2823'){
        
        show_trans_total =`<td><span>${data.transport_fee ?? '-'}</span></td>`;
        show_trans_due =`<td><span>${data.duetransportfee ?? '-'}</span></td>`;
    }
    
    let show_full_name =''
    
    if(affiliate_id == '2834'){
        
        show_full_name =`<td><span>${data.name ?? '-'}</span></td><td><span>${data.l_name ?? '-'}</span></td>`;
    }else{
        
        show_full_name =`<td><span>${data.name ?? '-'}</span></td>`;
    }
    

        rows.push(`
          <tr>
            <td>${serialNumber}</td>
            <td class="text-center">
              <a href="{{ url('digitalclass/${data.id}/student-details') }}" data-id="${data.id}">
                <img width="20" height="20" src="https://img.icons8.com/ios/20/visible--v1.png" alt="visible"/>
              </a>
            </td>
            <td class="text-center">${paid_status}</td>
            ${due_fee_td}
            <td class="text-center" title="Share On Whatsapp"><a href="javascript:void(0);" class="share_to_whatsapp" data-next_due_date="${next_due_date ?? ''}" data-phone="${data.phone}" data-name="${data.name}" data-due_fee="${data.dueFee}" data-course="${data.standard}"><img width="24" height="24" src="https://img.icons8.com/color/24/whatsapp--v1.png" alt="whatsapp--v1"/></a></td>

            <td style="white-space:nowrap;">&#8377; ${data.CollectedFee || '-'}</td>
            <td style="white-space:nowrap;">&#8377; ${total_fee}</td>
            ${show_trans_total}
            ${show_trans_due}
            <td style="white-space:nowrap;">${data.roll_no || '-'}</td>
            ${show_full_name}
            <td style="white-space:nowrap;">${data.standard || '-'}</td>
            <td style="white-space:nowrap;">${data.source || '-'}</td>
            ${show_location || '-'}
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



$('#exportButtonExcel').on('click', function () {

    var $btn = $(this);

    if ($btn.prop('disabled')) return; // prevent double click
    $btn.prop('disabled', true);

    var affiliate_id = $('#affiliate_id').val();

    // Safe state fallback (avoid JS error if state undefined)
    var safeState = window.state || {};

    $.ajax({
        url: "{{ url('partner/export_to_excel') }}",
        type: 'GET',
        dataType: 'json',
        data: {
            affiliate_id: affiliate_id,
            data_name: "student_fee_data_individual",
            source: safeState.source || '',
            from_date: safeState.fromDate || '',
            to_date: safeState.toDate || '',
            standard: safeState.standard || '',
            section: safeState.section || '',
            session_name: safeState.session_name || '',
            transfer_name: safeState.transfer_name || '',
            class_type: safeState.class_type || '',
            status: safeState.status || ''
        },
        success: function (result) {

            if (!result || !result.data || result.data.length === 0) {
                alert("No data available to export.");
                return;
            }

            var workbook = XLSX.utils.book_new();

            var cleanedData = result.data.map(function (row) {

                var cleanedRow = {};

                for (var key in row) {
                    var value = row[key];

                    if (typeof value === 'string') {
                        // Remove all HTML tags (safer than only <a>)
                        value = value.replace(/<\/?[^>]+(>|$)/g, "");
                    }

                    cleanedRow[key] = value;
                }

                return cleanedRow;
            });

            var worksheet = XLSX.utils.json_to_sheet(cleanedData);

            // Auto column width adjustment
            var colWidths = Object.keys(cleanedData[0]).map(function (key) {
                var maxLength = key.length;
                cleanedData.forEach(function (row) {
                    var cell = row[key] ? row[key].toString() : "";
                    if (cell.length > maxLength) maxLength = cell.length;
                });
                return { wch: maxLength + 2 };
            });
            worksheet['!cols'] = colWidths;

            XLSX.utils.book_append_sheet(workbook, worksheet, 'Fees');

            var excelData = XLSX.write(workbook, {
                bookType: 'xlsx',
                type: 'array'
            });

            var blob = new Blob([excelData], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });

            var link = document.createElement('a');
            var url = URL.createObjectURL(blob);

            link.href = url;
            link.download = 'fees.xlsx';

            document.body.appendChild(link);
            link.click();

            setTimeout(function () {
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            }, 100);

        },
        error: function () {
            alert("Export failed.");
        },
        complete: function () {
            // ALWAYS re-enable button
            $btn.prop('disabled', false);
        }
    });
});

$('#exportButtonPdf').on('click', function () {

    var $btn = $(this);
    if ($btn.prop('disabled')) return;
    $btn.prop('disabled', true);

    var affiliate_id = $('#affiliate_id').val();
    var safeState = window.state || {};

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',   // ✅ IMPORTANT
        data: {
            affiliate_id: affiliate_id,
            data_name: "student_fee_data_individual",
            source: safeState.source || '',
            from_date: safeState.fromDate || '',
            to_date: safeState.toDate || '',
            class_type: safeState.class_type || '',
            section: safeState.section || '',
            standard: safeState.standard || '',
            session_name: safeState.session_name || '',
            transfer_name: safeState.transfer_name || '',
            category: safeState.enquiryCategory || '',
            locationsearch: safeState.locationsearch || ''
        },
        success: function (result) {

            if (!result || !result.data || result.data.length === 0) {
                alert("No data available.");
                return;
            }

            // Clean Data
            var cleanedData = result.data.map(function (row, index) {

                var cleanedRow = {};
                cleanedRow["Sr No."] = index + 1;

                for (var key in row) {
                    var value = row[key];

                    if (typeof value === 'string') {
                        // Remove ALL html tags (safer)
                        value = value.replace(/<\/?[^>]+(>|$)/g, "");
                    }

                    cleanedRow[key] = value;
                }

                return cleanedRow;
            });

            let headers = Object.keys(cleanedData[0]);
            headers = ["Sr No.", ...headers.filter(h => h !== "Sr No.")];

            const doc = new jsPDF('l', 'mm', 'a4');
            const fontSize = 8;

            const pageWidth = doc.internal.pageSize.width - 20;
            const columnWidth = pageWidth / headers.length;

            doc.autoTable({
                head: [headers],
                body: cleanedData.map(row =>
                    headers.map(header => String(row[header] || ''))
                ),
                theme: 'grid',
                styles: {
                    fontSize: fontSize,
                    cellPadding: 1,
                    overflow: 'linebreak'
                },
                headStyles: {
                    fillColor: [22, 160, 133],
                    textColor: [255, 255, 255],
                    fontSize: fontSize + 1,
                    fontStyle: 'bold'
                },
                columnStyles: headers.reduce((styles, header, index) => {
                    styles[index] = { cellWidth: columnWidth };
                    return styles;
                }, {}),
                margin: { top: 10 },
                startY: 20
            });

            // Detect Android
            var isAndroid = /Android/i.test(navigator.userAgent);

            if (isAndroid) {

                var pdfBlob = doc.output('blob');

                var formData = new FormData();
                formData.append('file', pdfBlob, 'fees.pdf');
                formData.append('affiliate_id', affiliate_id);

                $.ajax({
                    url: "{{url('save_excel_file/admission_inquiry')}}",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        if (res.data) {
                            window.location.href = res.data;
                        }
                    },
                    error: function () {
                        alert("PDF upload failed.");
                    }
                });

            } else {
                doc.save('fees.pdf');
            }
        },
        error: function () {
            alert("Export failed.");
        },
        complete: function () {
            $btn.prop('disabled', false);  // Always enable again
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
                $('#DuedateModal').modal('hide');
                swal("Date Updated Successfully", "", "success");
                all_schdelue_data(1);
                 $("#update_btn_due_date").prop('disabled', false);
              },
              error: function(errResponse) {
                swal("Somthing Went Wrong!", "", "error");
                 $("#update_btn_due_date").prop('disabled', false);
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
  window.location = "{{ url('admin/login')}}";
</script>
@endif