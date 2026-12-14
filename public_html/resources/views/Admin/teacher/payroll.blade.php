@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
$staffidcard = DB::table('app_program_staff_idcard')->where('affiliate_id',$teacherlogin->affiliate_id)->orderBy('id', 'desc')->get(); 
$department = DB::table('app_program_department')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$designation = DB::table('app_program_designation')->where('affiliate_id',$teacherlogin->affiliate_id)->get(); 
$payslips = DB::table('app_program_payslip')
          ->join('app_program_staff_idcard','app_program_staff_idcard.staff_id','app_program_payslip.staff_id')
          ->select('app_program_payslip.*','app_program_staff_idcard.staff_name','app_program_staff_idcard.designation','app_program_staff_idcard.department') 
          ->where('app_program_payslip.affiliate_id',$teacherlogin->affiliate_id)
          ->orderBy('app_program_payslip.id', 'desc')->get(); 
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
    
     $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
    
    
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));
 $adminlogin = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first(); 
   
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
    .container{
        padding:unset !important;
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

 <div class="layout-page">
          <!-- Navbar -->

         
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">

<body>
     @if($plan === null)
     <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
    
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" >
                <b style="font-size:18px;">Staff List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Payslip</th>
                      <th>Staff Name</th>
                      <th> Staff Id</th>
                      <th>Staff Address</th>
                      <th>D.O.B.</th>
                      <th>Joining Date</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($staffidcard as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled class="btn btn-info pay_slip" data-staff_id="{{$data->staff_id}}" data-id="{{$data->id}}" style="">Generate Payslip</a>
                      </td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->staff_id}}</td>
                      <td>{{$data->current_address}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->date_joining}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
         
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" >
                <b style="font-size:18px;">Generated Payslip</b>
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>View</th>
                      <th>Staff Name</th>
                      <th> Staff Id</th>
                      <th>Department</th>
                      <th>Designation</th>
                      <th>Month & Year</th>
                      <th>Gross Salary</th>
                      <th>Deduction</th>
                      <th>Net Salary</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($payslips as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled class="view_pay_slip" data-months="{{$data->month}}" data-years="{{$data->year}}" data-generation_date="{{$data->created_at}}" data-net_salary="{{$data->net_salary}}" data-deduction="{{$data->deduction}}" data-gross_salary="{{$data->gross_salary}}" data-designations="{{$data->designation}}" data-departments="{{$data->department}}" data-staff_name="{{$data->staff_name}}" data-staff_ids="{{$data->staff_id}}" data-id="{{$data->id}}" style="">
                          <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/visible--v1.png" alt="visible--v1" />
                        </a>
                      </td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->staff_id}}</td>
                      <td>{{$data->department}}</td>
                      <td>{{$data->designation}}</td>
                      <td>{{$data->month}} , {{$data->year}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->gross_salary}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->deduction}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->net_salary}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
        <!--Pay Modal-->
        <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                                <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generate Pay Slip  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="POST" id="generate_slip"> @csrf <input type="hidden" name="id" id="id" value="" />
                <input type="hidden" name="staff_id" id="staff_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-6 form-group">
                      <label>Month</label>
                      <select class="form-control" name="month" id="months" aria-label="Default select example"></select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Year</label>
                      <select class="form-control" name="year" aria-label="Default select example">
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                        <option value="2026" selected>2026</option>
                      </select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Gross Salary</label>
                      <input class="form-control" type="number" name="gross_salary" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Deduction</label>
                      <input class="form-control" type="number" name="deduction" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Net Slalry</label>
                      <input class="form-control" type="number" name="net_salary" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Payment Mode</label>
                      <select class="form-control" name="payment_mode" aria-label="Default select example">
                        <option value="Cash">Cash</option>
                        <option value="Cheque">Cheque</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" id="remove">Submit</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Pay Modal-->
        <!--View Modal-->
        <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">

                                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generated Pay Slip &emsp; <button class="btn" onclick="generatePdf()" title="Print PDF" style="float: revert;
    margin: auto;"> <img width="20" height="20" src="https://img.icons8.com/ios/20/printer-door-open.png" alt="printer-door-open" /></button></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body" style="padding-top:0px !important;padding-bottom:0px !important">
                <div id="html-2-pdfwrapper">
                  <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                      <div class="">
                        <table width="100%">
                          <tbody>
                            <tr>
                              <td style="height: 100px;width:50%;">
                                <div>
                                  <img src="{{$adminlogin->logo}}" style="height: 40px;">
                                  <h3 class="mt-3">{{$adminlogin->business_name}}</h3>
                                </div>
                              </td>
                              <td align="right" style="height: 100px;width:50%;">
                                <div>
                                  <p style="font-weight:600;">Address: <span>{{$adminlogin->business_address ?? ''}}</span>
                                  </p>
                                  <p style="font-weight:600;">E-mail: <span>{{$adminlogin->email}}</span>
                                  </p>
                                  <p style="font-weight:600;">Phone no:{{$adminlogin->phone ?? '0000000000'}}</p>
                                </div>
                              </td>
                            </tr>
                            <h3 class="text-center" style="color: #ffff;background: #000000;margin: 10px 0 20px;">Payslip For The Period Of <span id="monthsslip">August</span>
                              <span id="years">2023</span>
                            </h3>
                          </tbody>
                        </table>
                        <table width="100%" class="paytable2">
                          <tbody>
                            <tr>
                              <th>Payslip # <span id="payslipid"></span>
                              </th>
                              <td></td>
                              <th class="text-right"></th>
                              <th class="text-right">Payment Date: <span id="generation_date"> 09/13/2023</span>
                              </th>
                            </tr>
                          </tbody>
                        </table>
                        <hr>
                        <table width="100%" class="paytable2">
                          <tbody>
                            <tr>
                              <th width="25%">Staff ID</th>
                              <td width="25%" id="staff_ids"></td>
                              <th width="25%">Name</th>
                              <td width="25%" id="staff_name"></td>
                            </tr>
                            <tr>
                              <th>Department</th>
                              <td id="departments"></td>
                              <th>Designation</th>
                              <td id="designations"></td>
                            </tr>
                          </tbody>
                        </table>
                        <br>
                        <table class="earntable table table-striped table-responsive" style="display:table;">
                          <tbody>
                            <tr>
                              <th width="19%">Earning</th>
                              <th width="16%" class="pttright reborder">Amount (Ã¢â€šÂ¹)</th>
                              <th width="20%" class="pttleft">Deduction</th>
                              <th width="16%" class="text-right">Amount (Ã¢â€šÂ¹)</th>
                            </tr>
                            <tr>
                              <td id="gross_salaries"> 10000</td>
                              <td class="pttright reborder">0.00</td>
                              <td class="pttleft" id="deductions"></td>
                              <td class="text-right">0.00 </td>
                            </tr>
                            <tr>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                            </tr>
                            <tr>
                              <th>Total Earning</th>
                              <th class="pttright reborder">0.00</th>
                              <th class="pttleft">Total Deduction</th>
                              <th class="text-right">0.00</th>
                            </tr>
                          </tbody>
                        </table>
                        <table class="totaltable table table-striped table-responsive">
                          <tbody>
                            <tr>
                              <th width="25%">Payment Mode</th>
                              <td class="text-right">Transfer to Bank Account</td>
                            </tr>
                            <tr>
                              <th width="25%">Gross Salary (Ã¢â€šÂ¹)</th>
                              <td class="text-right" id="grossest_salary">10000.00</td>
                            </tr>
                            <tr>
                              <th width="25%">Net Salary (Ã¢â€šÂ¹)</th>
                              <td class="text-right" id="nets_salary">10000.00 </td>
                            </tr>
                            <tr>
                              <td align="center">
                                <div style="position: absolute;left:15px">
                                  <p></p>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <!--/.col (left) -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--View Modal-->
      </section>
    </a>
    @else
    @if($plan->package === "Premium")
    <section class="main" style="">
      <!-- Begin Page Content -->
    
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" >
              <b style="font-size:18px;">Staff List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'staff_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Generate Payslip</th>
                    <th>Staff Name</th>
                    <th> Staff Id</th>
                    <th>Staff Address</th>
                    <th>D.O.B.</th>
                    <th>Joining Date</th>
                  </tr>
                </thead>
                <tbody> @foreach($staffidcard as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" class="btn btn-info pay_slip" data-staff_id="{{$data->staff_id}}" data-id="{{$data->id}}" style="">Generate Payslip</a>
                    </td>
                    <td>{{$data->staff_name}}</td>
                    <td>{{$data->staff_id}}</td>
                    <td>{{$data->current_address}}</td>
                    <td>{{$data->dob}}</td>
                    <td>{{$data->date_joining}}</td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
       
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" >
              <b style="font-size:18px;">Generated Payslip</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'payslip_list']) }}">
                  <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" />
                </a>
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>View</th>
                    <th>Staff Name</th>
                    <th> Staff Id</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Month & Year</th>
                    <th>Gross Salary</th>
                    <th>Deduction</th>
                    <th>Net Salary</th>
                  </tr>
                </thead>
                <tbody> @foreach($payslips as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" class="view_pay_slip" data-months="{{$data->month}}" data-years="{{$data->year}}" data-generation_date="{{$data->created_at}}" data-net_salary="{{$data->net_salary}}" data-deduction="{{$data->deduction}}" data-gross_salary="{{$data->gross_salary}}" data-designations="{{$data->designation}}" data-departments="{{$data->department}}" data-staff_name="{{$data->staff_name}}" data-staff_ids="{{$data->staff_id}}" data-id="{{$data->id}}" style="">
                        <img width="24" height="24" src="https://img.icons8.com/material-outlined/24/visible--v1.png" alt="visible--v1" />
                      </a>
                    </td>
                    <td>{{$data->staff_name}}</td>
                    <td>{{$data->staff_id}}</td>
                    <td>{{$data->department}}</td>
                    <td>{{$data->designation}}</td>
                    <td>{{$data->month}} , {{$data->year}}</td>
                    <td>Ã¢â€šÂ¹ {{$data->gross_salary}}</td>
                    <td>Ã¢â€šÂ¹ {{$data->deduction}}</td>
                    <td>Ã¢â€šÂ¹ {{$data->net_salary}}</td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
     
      <!-- /.container-fluid -->
      <!--Pay Modal-->
      <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
                                       <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generate Pay Slip  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="POST" id="generate_slip"> @csrf <input type="hidden" name="id" id="id" value="" />
              <input type="hidden" name="staff_id" id="staff_id" value="" />
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label>Month</label>
                    <select class="form-control" name="month" id="months" aria-label="Default select example"></select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Year</label>
                    <select class="form-control" name="year" aria-label="Default select example">
                      <option value="2023">2023</option>
                      <option value="2024">2024</option>
                      <option value="2025">2025</option>
                    </select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Gross Salary</label>
                    <input class="form-control" type="number" name="gross_salary" />
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Deduction</label>
                    <input class="form-control" type="number" name="deduction" />
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Net Slalry</label>
                    <input class="form-control" type="number" name="net_salary" />
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Payment Mode</label>
                    <select class="form-control" name="payment_mode" aria-label="Default select example">
                      <option value="Cash">Cash</option>
                      <option value="Cheque">Cheque</option>
                      <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="remove">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Pay Modal-->
      <!--View Modal-->
      <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">

                                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generated Pay Slip &emsp; <button class="btn" onclick="generatePdf()" title="Print PDF" style="float: revert;
    margin: auto;"> <img width="20" height="20" src="https://img.icons8.com/ios/20/printer-door-open.png" alt="printer-door-open" /></button></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body" style="padding-top:0px !important;padding-bottom:0px !important">
              <div id="html-2-pdfwrapper">
                <div class="row">
                  <!-- left column -->
                  <div class="col-md-12">
                    <div class="">
                      <table width="100%">
                        <tbody>
                          <tr>
                            <td style="height: 100px;width:50%;">
                              <div>
                                <img src="{{$adminlogin->logo}}" style="height: 40px;">
                                <h3 class="mt-3">{{$adminlogin->business_name}}</h3>
                              </div>
                            </td>
                            <td align="right" style="height: 100px;width:50%;">
                              <div>
                                <p style="font-weight:600;">Address: <span>{{$adminlogin->business_address ?? ''}}</span>
                                </p>
                                <p style="font-weight:600;">E-mail: <span>{{$adminlogin->email}}</span>
                                </p>
                                <p style="font-weight:600;">Phone no:{{$adminlogin->phone ?? '0000000000'}}</p>
                              </div>
                            </td>
                          </tr>
                          <h3 class="text-center" style="color: #ffff;background: #000000;margin: 10px 0 20px;">Payslip For The Period Of <span id="monthsslip">August</span>
                            <span id="years">2023</span>
                          </h3>
                        </tbody>
                      </table>
                      <table width="100%" class="paytable2">
                        <tbody>
                          <tr>
                            <th>Payslip # <span id="payslipid"></span>
                            </th>
                            <td></td>
                            <th class="text-right"></th>
                            <th class="text-right">Payment Date: <span id="generation_date"> 09/13/2023</span>
                            </th>
                          </tr>
                        </tbody>
                      </table>
                      <hr>
                      <table width="100%" class="paytable2">
                        <tbody>
                          <tr>
                            <th width="25%">Staff ID</th>
                            <td width="25%" id="staff_ids"></td>
                            <th width="25%">Name</th>
                            <td width="25%" id="staff_name"></td>
                          </tr>
                          <tr>
                            <th>Department</th>
                            <td id="departments"></td>
                            <th>Designation</th>
                            <td id="designations"></td>
                          </tr>
                        </tbody>
                      </table>
                      <br>
                      <table class="earntable table table-striped table-responsive" style="display:table;">
                        <tbody>
                          <tr>
                            <th width="19%">Earning</th>
                            <th width="16%" class="pttright reborder">Amount (Ã¢â€šÂ¹)</th>
                            <th width="20%" class="pttleft">Deduction</th>
                            <th width="16%" class="text-right">Amount (Ã¢â€šÂ¹)</th>
                          </tr>
                          <tr>
                            <td id="gross_salaries"> 10000</td>
                            <td class="pttright reborder">0.00</td>
                            <td class="pttleft" id="deductions"></td>
                            <td class="text-right">0.00 </td>
                          </tr>
                          <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                          </tr>
                          <tr>
                            <th>Total Earning</th>
                            <th class="pttright reborder">0.00</th>
                            <th class="pttleft">Total Deduction</th>
                            <th class="text-right">0.00</th>
                          </tr>
                        </tbody>
                      </table>
                      <table class="totaltable table table-striped table-responsive">
                        <tbody>
                          <tr>
                            <th width="25%">Payment Mode</th>
                            <td class="text-right">Transfer to Bank Account</td>
                          </tr>
                          <tr>
                            <th width="25%">Gross Salary (Ã¢â€šÂ¹)</th>
                            <td class="text-right" id="grossest_salary">10000.00</td>
                          </tr>
                          <tr>
                            <th width="25%">Net Salary (Ã¢â€šÂ¹)</th>
                            <td class="text-right" id="nets_salary">10000.00 </td>
                          </tr>
                          <tr>
                            <td align="center">
                              <div style="position: absolute;left:15px">
                                <p></p>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <!--/.col (left) -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--View Modal-->
    </section>
    @elseif($plan->package === "Free Trial") 
    <section class="main" style="">
      <!-- Begin Page Content -->
     
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" >
              <b style="font-size:18px;">Staff List</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>Generate Payslip</th>
                    <th>Staff Name</th>
                    <th> Staff Id</th>
                    <th>Staff Address</th>
                    <th>D.O.B.</th>
                    <th>Joining Date</th>
                  </tr>
                </thead>
                <tbody> @foreach($staffidcard as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" class="btn btn-info pay_slip" data-staff_id="{{$data->staff_id}}" data-id="{{$data->id}}" style="">Generate Payslip</a>
                    </td>
                    <td>{{$data->staff_name}}</td>
                    <td>{{$data->staff_id}}</td>
                    <td>{{$data->current_address}}</td>
                    <td>{{$data->dob}}</td>
                    <td>{{$data->date_joining}}</td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
      
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" >
              <b style="font-size:18px;">Generated Payslip</b>
            </h3>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr no.</th>
                    <th>View</th>
                    <th>Staff Name</th>
                    <th> Staff Id</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Month & Year</th>
                    <th>Gross Salary</th>
                    <th>Deduction</th>
                    <th>Net Salary</th>
                  </tr>
                </thead>
                <tbody> @foreach($payslips as $key=>$data) <tr>
                    <td>{{$key+1}}</td>
                    <td class="d-flex" style="gap:5px;">
                      <a href="javascript:void(0);" class="btn btn-success view_pay_slip" data-months="{{$data->month}}" data-years="{{$data->year}}" data-generation_date="{{$data->created_at}}" data-net_salary="{{$data->net_salary}}" data-deduction="{{$data->deduction}}" data-gross_salary="{{$data->gross_salary}}" data-designations="{{$data->designation}}" data-departments="{{$data->department}}" data-staff_name="{{$data->staff_name}}" data-staff_ids="{{$data->staff_id}}" data-id="{{$data->id}}" style="">View</a>
                    </td>
                    <td>{{$data->staff_name}}</td>
                    <td>{{$data->staff_id}}</td>
                    <td>{{$data->department}}</td>
                    <td>{{$data->designation}}</td>
                    <td>{{$data->month}} , {{$data->year}}</td>
                    <td>Ã¢â€šÂ¹ {{$data->gross_salary}}</td>
                    <td>Ã¢â€šÂ¹ {{$data->deduction}}</td>
                    <td>Ã¢â€šÂ¹ {{$data->net_salary}}</td>
                  </tr> @endforeach </tbody>
              </table>
            </div>
          </div>
        </div>
   
      <!-- /.container-fluid -->
      <!--Pay Modal-->
      <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
                                      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generate Pay Slip  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <form method="POST" id="generate_slip"> @csrf <input type="hidden" name="id" id="id" value="" />
              <input type="hidden" name="staff_id" id="staff_id" value="" />
              <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label>Month</label>
                    <select class="form-control" name="month" id="months" aria-label="Default select example"></select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Year</label>
                    <select class="form-control" name="year" aria-label="Default select example">
                      <option value="2023">2023</option>
                      <option value="2024">2024</option>
                      <option value="2025">2025</option>
                    </select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Gross Salary</label>
                    <input class="form-control" type="number" name="gross_salary" />
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Deduction</label>
                    <input class="form-control" type="number" name="deduction" />
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Net Slalry</label>
                    <input class="form-control" type="number" name="net_salary" />
                  </div>
                  <div class="col-md-6 form-group">
                    <label>Payment Mode</label>
                    <select class="form-control" name="payment_mode" aria-label="Default select example">
                      <option value="Cash">Cash</option>
                      <option value="Cheque">Cheque</option>
                      <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="remove">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <!--Pay Modal-->
      <!--View Modal-->
      <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
          <div class="modal-content">

                                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generated Pay Slip &emsp; <button class="btn" onclick="generatePdf()" title="Print PDF" style="float: revert;
    margin: auto;"> <img width="20" height="20" src="https://img.icons8.com/ios/20/printer-door-open.png" alt="printer-door-open" /></button></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
            <div class="modal-body" style="padding-top:0px !important;padding-bottom:0px !important">
              <div id="html-2-pdfwrapper">
                <div class="row">
                  <!-- left column -->
                  <div class="col-md-12">
                    <div class="">
                      <table width="100%">
                        <tbody>
                          <tr>
                            <td style="height: 100px;width:50%;">
                              <div>
                                <img src="{{$adminlogin->logo}}" style="height: 40px;">
                                <h3 class="mt-3">{{$adminlogin->business_name}}</h3>
                              </div>
                            </td>
                            <td align="right" style="height: 100px;width:50%;">
                              <div>
                                <p style="font-weight:600;">Address: <span>{{$adminlogin->business_address ?? ''}}</span>
                                </p>
                                <p style="font-weight:600;">E-mail: <span>{{$adminlogin->email}}</span>
                                </p>
                                <p style="font-weight:600;">Phone no:{{$adminlogin->phone ?? '0000000000'}}</p>
                              </div>
                            </td>
                          </tr>
                          <h3 class="text-center" style="color: #ffff;background: #000000;margin: 10px 0 20px;">Payslip For The Period Of <span id="monthsslip">August</span>
                            <span id="years">2023</span>
                          </h3>
                        </tbody>
                      </table>
                      <table width="100%" class="paytable2">
                        <tbody>
                          <tr>
                            <th>Payslip # <span id="payslipid"></span>
                            </th>
                            <td></td>
                            <th class="text-right"></th>
                            <th class="text-right">Payment Date: <span id="generation_date"> 09/13/2023</span>
                            </th>
                          </tr>
                        </tbody>
                      </table>
                      <hr>
                      <table width="100%" class="paytable2">
                        <tbody>
                          <tr>
                            <th width="25%">Staff ID</th>
                            <td width="25%" id="staff_ids"></td>
                            <th width="25%">Name</th>
                            <td width="25%" id="staff_name"></td>
                          </tr>
                          <tr>
                            <th>Department</th>
                            <td id="departments"></td>
                            <th>Designation</th>
                            <td id="designations"></td>
                          </tr>
                        </tbody>
                      </table>
                      <br>
                      <table class="earntable table table-striped table-responsive" style="display:table;">
                        <tbody>
                          <tr>
                            <th width="19%">Earning</th>
                            <th width="16%" class="pttright reborder">Amount (Ã¢â€šÂ¹)</th>
                            <th width="20%" class="pttleft">Deduction</th>
                            <th width="16%" class="text-right">Amount (Ã¢â€šÂ¹)</th>
                          </tr>
                          <tr>
                            <td id="gross_salaries"> 10000</td>
                            <td class="pttright reborder">0.00</td>
                            <td class="pttleft" id="deductions"></td>
                            <td class="text-right">0.00 </td>
                          </tr>
                          <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                          </tr>
                          <tr>
                            <th>Total Earning</th>
                            <th class="pttright reborder">0.00</th>
                            <th class="pttleft">Total Deduction</th>
                            <th class="text-right">0.00</th>
                          </tr>
                        </tbody>
                      </table>
                      <table class="totaltable table table-striped table-responsive">
                        <tbody>
                          <tr>
                            <th width="25%">Payment Mode</th>
                            <td class="text-right">Transfer to Bank Account</td>
                          </tr>
                          <tr>
                            <th width="25%">Gross Salary (Ã¢â€šÂ¹)</th>
                            <td class="text-right" id="grossest_salary">10000.00</td>
                          </tr>
                          <tr>
                            <th width="25%">Net Salary (Ã¢â€šÂ¹)</th>
                            <td class="text-right" id="nets_salary">10000.00 </td>
                          </tr>
                          <tr>
                            <td align="center">
                              <div style="position: absolute;left:15px">
                                <p></p>
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <!--/.col (left) -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!--View Modal-->
    </section> 
    
    @elseif($plan->package === "Start-Up Plan")
    <a href="javascript:void(0);" class="ifstartup">
      <section class="main" style="">
        <!-- Begin Page Content -->
       
          <!-- DataTales Example -->
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" >
                <b style="font-size:18px;color:black;">Staff List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Payslip</th>
                      <th>Staff Name</th>
                      <th> Staff Id</th>
                      <th>Staff Address</th>
                      <th>D.O.B.</th>
                      <th>Joining Date</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($staffidcard as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled class="btn btn-info pay_slip" data-staff_id="{{$data->staff_id}}" data-id="{{$data->id}}" style="">Generate Payslip</a>
                      </td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->staff_id}}</td>
                      <td>{{$data->current_address}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->date_joining}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
       
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" >
                <b style="font-size:18px;color:black;">Generated Payslip</b>
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable4" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>View</th>
                      <th>Staff Name</th>
                      <th> Staff Id</th>
                      <th>Department</th>
                      <th>Designation</th>
                      <th>Month & Year</th>
                      <th>Gross Salary</th>
                      <th>Deduction</th>
                      <th>Net Salary</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($payslips as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled class="btn btn-success view_pay_slip" data-months="{{$data->month}}" data-years="{{$data->year}}" data-generation_date="{{$data->created_at}}" data-net_salary="{{$data->net_salary}}" data-deduction="{{$data->deduction}}" data-gross_salary="{{$data->gross_salary}}" data-designations="{{$data->designation}}" data-departments="{{$data->department}}" data-staff_name="{{$data->staff_name}}" data-staff_ids="{{$data->staff_id}}" data-id="{{$data->id}}" style="">View</a>
                      </td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->staff_id}}</td>
                      <td>{{$data->department}}</td>
                      <td>{{$data->designation}}</td>
                      <td>{{$data->month}} , {{$data->year}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->gross_salary}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->deduction}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->net_salary}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
        <!--Pay Modal-->
        <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                                         <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generate Pay Slip  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="POST" id="generate_slip"> @csrf <input type="hidden" name="id" id="id" value="" />
                <input type="hidden" name="staff_id" id="staff_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-6 form-group">
                      <label>Month</label>
                      <select class="form-control" name="month" id="months" aria-label="Default select example"></select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Year</label>
                      <select class="form-control" name="year" aria-label="Default select example">
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                      </select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Gross Salary</label>
                      <input class="form-control" type="number" name="gross_salary" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Deduction</label>
                      <input class="form-control" type="number" name="deduction" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Net Slalry</label>
                      <input class="form-control" type="number" name="net_salary" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Payment Mode</label>
                      <select class="form-control" name="payment_mode" aria-label="Default select example">
                        <option value="Cash">Cash</option>
                        <option value="Cheque">Cheque</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" id="remove">Submit</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Pay Modal-->
        <!--View Modal-->
        <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">

                                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generated Pay Slip &emsp; <button class="btn" onclick="generatePdf()" title="Print PDF" style="float: revert;
    margin: auto;"> <img width="20" height="20" src="https://img.icons8.com/ios/20/printer-door-open.png" alt="printer-door-open" /></button></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body" style="padding-top:0px !important;padding-bottom:0px !important">
                <div id="html-2-pdfwrapper">
                  <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                      <div class="">
                        <table width="100%">
                          <tbody>
                            <tr>
                              <td style="height: 100px;width:50%;">
                                <div>
                                  <img src="{{$adminlogin->logo}}" style="height: 40px;">
                                  <h3 class="mt-3">{{$adminlogin->business_name}}</h3>
                                </div>
                              </td>
                              <td align="right" style="height: 100px;width:50%;">
                                <div>
                                  <p style="font-weight:600;">Address: <span>{{$adminlogin->business_address ?? ''}}</span>
                                  </p>
                                  <p style="font-weight:600;">E-mail: <span>{{$adminlogin->email}}</span>
                                  </p>
                                  <p style="font-weight:600;">Phone no:{{$adminlogin->phone ?? '0000000000'}}</p>
                                </div>
                              </td>
                            </tr>
                            <h3 class="text-center" style="color: #ffff;background: #000000;margin: 10px 0 20px;">Payslip For The Period Of <span id="monthsslip">August</span>
                              <span id="years">2023</span>
                            </h3>
                          </tbody>
                        </table>
                        <table width="100%" class="paytable2">
                          <tbody>
                            <tr>
                              <th>Payslip # <span id="payslipid"></span>
                              </th>
                              <td></td>
                              <th class="text-right"></th>
                              <th class="text-right">Payment Date: <span id="generation_date"> 09/13/2023</span>
                              </th>
                            </tr>
                          </tbody>
                        </table>
                        <hr>
                        <table width="100%" class="paytable2">
                          <tbody>
                            <tr>
                              <th width="25%">Staff ID</th>
                              <td width="25%" id="staff_ids"></td>
                              <th width="25%">Name</th>
                              <td width="25%" id="staff_name"></td>
                            </tr>
                            <tr>
                              <th>Department</th>
                              <td id="departments"></td>
                              <th>Designation</th>
                              <td id="designations"></td>
                            </tr>
                          </tbody>
                        </table>
                        <br>
                        <table class="earntable table table-striped table-responsive" style="display:table;">
                          <tbody>
                            <tr>
                              <th width="19%">Earning</th>
                              <th width="16%" class="pttright reborder">Amount (Ã¢â€šÂ¹)</th>
                              <th width="20%" class="pttleft">Deduction</th>
                              <th width="16%" class="text-right">Amount (Ã¢â€šÂ¹)</th>
                            </tr>
                            <tr>
                              <td id="gross_salaries"> 10000</td>
                              <td class="pttright reborder">0.00</td>
                              <td class="pttleft" id="deductions"></td>
                              <td class="text-right">0.00 </td>
                            </tr>
                            <tr>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                            </tr>
                            <tr>
                              <th>Total Earning</th>
                              <th class="pttright reborder">0.00</th>
                              <th class="pttleft">Total Deduction</th>
                              <th class="text-right">0.00</th>
                            </tr>
                          </tbody>
                        </table>
                        <table class="totaltable table table-striped table-responsive">
                          <tbody>
                            <tr>
                              <th width="25%">Payment Mode</th>
                              <td class="text-right">Transfer to Bank Account</td>
                            </tr>
                            <tr>
                              <th width="25%">Gross Salary (Ã¢â€šÂ¹)</th>
                              <td class="text-right" id="grossest_salary">10000.00</td>
                            </tr>
                            <tr>
                              <th width="25%">Net Salary (Ã¢â€šÂ¹)</th>
                              <td class="text-right" id="nets_salary">10000.00 </td>
                            </tr>
                            <tr>
                              <td align="center">
                                <div style="position: absolute;left:15px">
                                  <p></p>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <!--/.col (left) -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--View Modal-->
      </section>
    </a>
    @else 
    <a href="javascript:void(0);" class="all_plan_modal">
      <section class="main" style="">
        <!-- Begin Page Content -->
      
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" >
                <b style="font-size:18px;">Staff List</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable2" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>Generate Payslip</th>
                      <th>Staff Name</th>
                      <th> Staff Id</th>
                      <th>Staff Address</th>
                      <th>D.O.B.</th>
                      <th>Joining Date</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($staffidcard as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled class="btn btn-info pay_slip" data-staff_id="{{$data->staff_id}}" data-id="{{$data->id}}" style="">Generate Payslip</a>
                      </td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->staff_id}}</td>
                      <td>{{$data->current_address}}</td>
                      <td>{{$data->dob}}</td>
                      <td>{{$data->date_joining}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
        
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" >
                <b style="font-size:18px;">Generated Payslip</b>
              </h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="myTable5" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Sr no.</th>
                      <th>View</th>
                      <th>Staff Name</th>
                      <th> Staff Id</th>
                      <th>Department</th>
                      <th>Designation</th>
                      <th>Month & Year</th>
                      <th>Gross Salary</th>
                      <th>Deduction</th>
                      <th>Net Salary</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($payslips as $key=>$data) <tr>
                      <td>{{$key+1}}</td>
                      <td class="d-flex" style="gap:5px;">
                        <a href="javascript:void(0);" disabled class="btn btn-success view_pay_slip" data-months="{{$data->month}}" data-years="{{$data->year}}" data-generation_date="{{$data->created_at}}" data-net_salary="{{$data->net_salary}}" data-deduction="{{$data->deduction}}" data-gross_salary="{{$data->gross_salary}}" data-designations="{{$data->designation}}" data-departments="{{$data->department}}" data-staff_name="{{$data->staff_name}}" data-staff_ids="{{$data->staff_id}}" data-id="{{$data->id}}" style="">View</a>
                      </td>
                      <td>{{$data->staff_name}}</td>
                      <td>{{$data->staff_id}}</td>
                      <td>{{$data->department}}</td>
                      <td>{{$data->designation}}</td>
                      <td>{{$data->month}} , {{$data->year}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->gross_salary}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->deduction}}</td>
                      <td>Ã¢â€šÂ¹ {{$data->net_salary}}</td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
       
        <!-- /.container-fluid -->
        <!--Pay Modal-->
        <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                                          <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generate Pay Slip  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <form method="POST" id="generate_slip"> @csrf <input type="hidden" name="id" id="id" value="" />
                <input type="hidden" name="staff_id" id="staff_id" value="" />
                <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}" />
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-6 form-group">
                      <label>Month</label>
                      <select class="form-control" name="month" id="months" aria-label="Default select example"></select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Year</label>
                      <select class="form-control" name="year" aria-label="Default select example">
                        <option value="2023">2023</option>
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                      </select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Gross Salary</label>
                      <input class="form-control" type="number" name="gross_salary" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Deduction</label>
                      <input class="form-control" type="number" name="deduction" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Net Slalry</label>
                      <input class="form-control" type="number" name="net_salary" />
                    </div>
                    <div class="col-md-6 form-group">
                      <label>Payment Mode</label>
                      <select class="form-control" name="payment_mode" aria-label="Default select example">
                        <option value="Cash">Cash</option>
                        <option value="Cheque">Cheque</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary" id="remove">Submit</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!--Pay Modal-->
        <!--View Modal-->
        <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
 
                                 <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Generated Pay Slip &emsp; <button class="btn" onclick="generatePdf()" title="Print PDF" style="float: revert;
    margin: auto;"> <img width="20" height="20" src="https://img.icons8.com/ios/20/printer-door-open.png" alt="printer-door-open" /></button></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
              <div class="modal-body" style="padding-top:0px !important;padding-bottom:0px !important">
                <div id="html-2-pdfwrapper">
                  <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                      <div class="">
                        <table width="100%">
                          <tbody>
                            <tr>
                              <td style="height: 100px;width:50%;">
                                <div>
                                  <img src="{{$adminlogin->logo}}" style="height: 40px;">
                                  <h3 class="mt-3">{{$adminlogin->business_name}}</h3>
                                </div>
                              </td>
                              <td align="right" style="height: 100px;width:50%;">
                                <div>
                                  <p style="font-weight:600;">Address: <span>{{$adminlogin->business_address ?? ''}}</span>
                                  </p>
                                  <p style="font-weight:600;">E-mail: <span>{{$adminlogin->email}}</span>
                                  </p>
                                  <p style="font-weight:600;">Phone no:{{$adminlogin->phone ?? '0000000000'}}</p>
                                </div>
                              </td>
                            </tr>
                            <h3 class="text-center" style="color: #ffff;background: #000000;margin: 10px 0 20px;">Payslip For The Period Of <span id="monthsslip">August</span>
                              <span id="years">2023</span>
                            </h3>
                          </tbody>
                        </table>
                        <table width="100%" class="paytable2">
                          <tbody>
                            <tr>
                              <th>Payslip # <span id="payslipid"></span>
                              </th>
                              <td></td>
                              <th class="text-right"></th>
                              <th class="text-right">Payment Date: <span id="generation_date"> 09/13/2023</span>
                              </th>
                            </tr>
                          </tbody>
                        </table>
                        <hr>
                        <table width="100%" class="paytable2">
                          <tbody>
                            <tr>
                              <th width="25%">Staff ID</th>
                              <td width="25%" id="staff_ids"></td>
                              <th width="25%">Name</th>
                              <td width="25%" id="staff_name"></td>
                            </tr>
                            <tr>
                              <th>Department</th>
                              <td id="departments"></td>
                              <th>Designation</th>
                              <td id="designations"></td>
                            </tr>
                          </tbody>
                        </table>
                        <br>
                        <table class="earntable table table-striped table-responsive" style="display:table;">
                          <tbody>
                            <tr>
                              <th width="19%">Earning</th>
                              <th width="16%" class="pttright reborder">Amount (Ã¢â€šÂ¹)</th>
                              <th width="20%" class="pttleft">Deduction</th>
                              <th width="16%" class="text-right">Amount (Ã¢â€šÂ¹)</th>
                            </tr>
                            <tr>
                              <td id="gross_salaries"> 10000</td>
                              <td class="pttright reborder">0.00</td>
                              <td class="pttleft" id="deductions"></td>
                              <td class="text-right">0.00 </td>
                            </tr>
                            <tr>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td></td>
                            </tr>
                            <tr>
                              <th>Total Earning</th>
                              <th class="pttright reborder">0.00</th>
                              <th class="pttleft">Total Deduction</th>
                              <th class="text-right">0.00</th>
                            </tr>
                          </tbody>
                        </table>
                        <table class="totaltable table table-striped table-responsive">
                          <tbody>
                            <tr>
                              <th width="25%">Payment Mode</th>
                              <td class="text-right">Transfer to Bank Account</td>
                            </tr>
                            <tr>
                              <th width="25%">Gross Salary (Ã¢â€šÂ¹)</th>
                              <td class="text-right" id="grossest_salary">10000.00</td>
                            </tr>
                            <tr>
                              <th width="25%">Net Salary (Ã¢â€šÂ¹)</th>
                              <td class="text-right" id="nets_salary">10000.00 </td>
                            </tr>
                            <tr>
                              <td align="center">
                                <div style="position: absolute;left:15px">
                                  <p></p>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <!--/.col (left) -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--View Modal-->
      </section>
    </a> 
    @endif
    @endif
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" integrity="sha512-BNaRQnYJYiPSqHHDb58B0yaPfCu+Wgds8Gp/gU33kqBtgNS4tSPHuGibyoeqMV/TJlSKda6FXzoEyYGjTe+vXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
      window.jsPDF = window.jspdf.jsPDF;

      function generatePdf() {
        let jsPdf = new jsPDF('l', 'pt', 'letter');
        var htmlElement = document.getElementById('html-2-pdfwrapper');
        // you need to load html2canvas (and dompurify if you pass a string to html)
        const opt = {
          callback: function(jsPdf) {
            jsPdf.save("payslip.pdf");
            // to open the generated PDF in browser window
            window.open(jsPdf.output('bloburl'));
          },
          margin: [72, 72, 72, 72],
          autoPaging: 'text',
          html2canvas: {
            allowTaint: true,
            dpi: 300,
            letterRendering: true,
            logging: false,
            scale: .8
          }
        };
        jsPdf.html(htmlElement, opt);
      }
    </script>
    <script>
      $('.pay_slip').on('click', function(e) {
        var id = $(this).attr("data-id");
        var staff_id = $(this).attr("data-staff_id");
        $('#id').val(id);
        $('#staff_id').val(staff_id);
        $('#payModal').modal('show');
      });
      // Delete Yes 
      $('#generate_slip').submit(function(e) {
        $("#remove").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('generate_payslip')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            if (data.success === "error") {
              swal("Pay slip already generated!", " ", "error");
            } else {
              $('#payModal').modal('hide');
              swal("Pay Slip Generated  Successfully", "", "success", {
                button: "OK",
              }).then((value) => {
                location.reload();
              });
            }
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Pay slip already generated!", " ", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
    
      // View Pay Slip
      $('.view_pay_slip').on('click', function(e) {
        var id = $(this).attr("data-id");
        var staff_name = $(this).attr("data-staff_name");
        var staff_ids = $(this).attr("data-staff_ids");
        var departments = $(this).attr("data-departments");
        var designations = $(this).attr("data-designations");
        var generation_date = $(this).attr("data-generation_date");
        var gross_salaries = $(this).attr("data-gross_salary");
        var deductions = $(this).attr("data-deduction");
        var years = $(this).attr("data-years");
        var monthsslip = $(this).attr("data-months");
        var net_salary = $(this).attr("data-net_salary");
        $("#payslipid").text(id);
        $("#staff_name").text(staff_name);
        $("#staff_ids").text(staff_ids);
        $("#departments").text(departments);
        $("#designations").text(designations);
        $("#generation_date").text(generation_date);
        $("#gross_salaries").text(gross_salaries);
        $("#deductions").text(deductions);
        $("#monthsslip").text(monthsslip);
        $("#years").text(years);
        $("#grossest_salary").text(gross_salaries);
        $("#nets_salary").text(net_salary);
        $('#viewModal').modal('show');
      });
    </script>
    <script>
      // Get a reference to the select element
      const selectElement = document.getElementById('months');
      // Array of month names
      const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
      // Get the current month (0-based index)
      const currentMonth = new Date().getMonth();
      // Populate the select element with month names
      for (let i = 0; i < monthNames.length; i++) {
        const option = document.createElement('option');
        option.value = monthNames[i]; // Month number (1-based)
        option.text = monthNames[i]; // Month name
        if (i === currentMonth) {
          option.selected = true; // Set the current month as selected
        }
        selectElement.appendChild(option);
      }
    </script>
    <script>
       $('.all_plan_modal').on('click', function(e) {
        $('#getpremiummodal').modal('show');
      });
         $('.ifstartup').on('click', function(e) {
        $('#getpremiummodal').modal('show');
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
window.location = "{{ url('staff/login')}}";
</script> @endif