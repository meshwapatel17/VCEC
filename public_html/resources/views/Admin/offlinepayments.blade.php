@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$fee_details=DB::table('app_program_affiliate_fee') 
->join('app_program_enquiries','app_program_enquiries.id','app_program_affiliate_fee.student_id') 
->select('app_program_affiliate_fee.*','app_program_enquiries.name','app_program_enquiries.roll_no','app_program_enquiries.admission_no')
->where('app_program_affiliate_fee.payment_mode','=','Offline') 
->where('app_program_affiliate_fee.affiliate_id',$adminlogin->id)
->orderBy('id', 'desc')->get();


$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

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
                      <a class="dropdown-item" href="/digitalclass/manage/profile">
                        <i class="bx bx-user me-2"></i>
                        <span class="align-middle">My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/digitalclass/sitesettings">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="/digitalclass/purchase">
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
   @if($plan === null) 
   <a href="javascript:void(0);" class="all_plan_modal">
      <section>
      
          <div class="card shadow mb-4  all_plan_modal">
            <div class="card-header py-3">
              <div class="card-body">
                <div class="table-responsive">
                  <h3>
                    <b style="font-size:18px;">Offline Fee Collection</b>
                    <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
                  </h3>
                  <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                    <thead>
                      <tr>
                        <th>#</th>
                        <!--<th>Action</th>-->
                        <th>Roll No</th>
                        <th>Received Date</th>
                        <th>Student Name</th>
                        <th>Fees Amount</th>
                        <th>Admission No.</th>
                        <th>Receipt</th>
                      </tr>
                    </thead>
                    <tbody> @foreach($fee_details as $key=>$data) <tr>
                        <td>{{$key +1}}</td>
                        <!--         <td class="d-flex" style="gap:5px;">-->
                        <!--<a href="javascript:void(0);" data-payment_mode="{{$data->payment_mode}}" data-id="{{$data->id}}" data-transaction_id="{{$data->transaction_id}}" data-receipet_no="{{$data->receipet_no}}" data-course_name="{{$data->course_name}}" data-email="{{$data->email}}" data-phone="{{$data->phone}}" data-roll_no="{{$data->roll_no}}" data-date="{{$data->date}}" data-student_name="{{$data->student_name}}" data-fee_amount="{{$data->fee_amount}}"-->
                        <!--data-admission_no="{{$data->admission_no}}"class="btn btn-info edit">Edit</a>-->
                        <!--<a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>-->
                        <!--</td>-->
                        <td>{{$data->roll_no}}</td>
                        <td>{{$data->date}}</td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->fee_amount}}</td>
                        <td>{{$data->admission_no}}</td>
                        <td class="text-center">
                          <form action="{{url('invoice')}}" method="GET" target="_blank">
                            <input type="hidden" name="trans_id" value="{{$data->transaction_id}}" />
                            <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                            <button type="submit"   class="btn btn-info btn-sm receipet" id="receipet" data-id="{{$data->transaction_id}}" style="">Download Receipt</button>
                          </form>
                        </td>
                      </tr> @endforeach </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
    
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h3> Edit Fee Details</h3>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>
              </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                      <fieldset>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Student Name</label>
                              <input class="form-control form-control-sm" name="student_name" id="student_name" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Course Name</label>
                              <input class="form-control form-control-sm" name="course_name" id="course_name" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Email </label>
                              <input class="form-control form-control-sm" name="email" id="email" type="text">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Phone</label>
                              <input class="form-control form-control-sm" name="phone" id="phone" type="text" minlength="10" maxlength="10">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Roll No.</label>
                              <input class="form-control form-control-sm" name="roll_no" id="roll_no" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Received Date</label>
                              <input class="form-control form-control-sm" name="date" id="date" type="date">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Reciept No. </label>
                              <input class="form-control form-control-sm" name="receipet_no" id="receipet_no" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Transaction Id</label>
                              <input class="form-control form-control-sm" name="transaction_id" id="transaction_id" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Admission No.</label>
                              <input class="form-control form-control-sm" name="admission_no" id="admission_no" type="text" style="">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-6">
                            <div class="mb-3">
                              <label for=""> Fee Amount</label>
                              <input class="form-control form-control-sm" name="fee_amount" id="fee_amount" type="text" style="">
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="mb-3">
                              <label for=""> Payment Mode</label>
                              <select class="form-control" name="payment_mode" id="payment_mode" aria-label="Default select example">
                                <option value="Online">Online</option>
                                <option value="Offline">Offline</option>
                              </select>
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
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                  <span aria-hidden="true">&times;</span>
                </button>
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
      </section>
    </a>
    @else 
    @if($plan->package === "Premium") 
    <section>
     
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <div class="card-body">
              <div class="table-responsive">
                <h3>
                  <b style="font-size:18px;">Offline Fee Collection</b>
                </h3>
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <a style="float: right;" class="mobile_excel" href="{{ url('digitalclass/export_to_excel', ['param1' => 'offline_fee']) }}">
                    <img width="30" height="30" src="https://img.icons8.com/color/30/microsoft-excel-2019--v1.png" alt="microsoft-excel-2019--v1" /></a>
                    <thead>
                      <tr>
                        <th>#</th>
                        <!--<th>Action</th>-->
                        <th>Roll No</th>
                        <th>Received Date</th>
                        <th>Student Name</th>
                        <th>Fees Amount</th>
                        <th>Admission No.</th>
                        <th>Receipt</th>
                      </tr>
                    </thead>
                    <tbody> @foreach($fee_details as $key=>$data) <tr>
                        <td>{{$key +1}}</td>
                        <!--         <td class="d-flex" style="gap:5px;">-->
                        <!--<a href="javascript:void(0);" data-payment_mode="{{$data->payment_mode}}" data-id="{{$data->id}}" data-transaction_id="{{$data->transaction_id}}" data-receipet_no="{{$data->receipet_no}}" data-course_name="{{$data->course_name}}" data-email="{{$data->email}}" data-phone="{{$data->phone}}" data-roll_no="{{$data->roll_no}}" data-date="{{$data->date}}" data-student_name="{{$data->student_name}}" data-fee_amount="{{$data->fee_amount}}"-->
                        <!--data-admission_no="{{$data->admission_no}}"class="btn btn-info edit">Edit</a>-->
                        <!--<a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>-->
                        <!--</td>-->
                        <td>{{$data->roll_no}}</td>
                        <td>{{$data->date}}</td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->fee_amount}}</td>
                        <td>{{$data->admission_no}}</td>
                        <td class="text-center">
                          <form action="{{url('invoice')}}" method="GET" target="_blank">
                            <input type="hidden" name="trans_id" value="{{$data->transaction_id}}" />
                            <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                            <button type="submit" class="btn btn-info btn-sm receipet" id="receipet" data-id="{{$data->transaction_id}}" style="">Download Receipt</button>
                          </form>
                        </td>
                      </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
    
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h3> Edit Fee Details</h3>
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>
            </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                    <fieldset>
                      <div class="row">
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Student Name</label>
                            <input class="form-control form-control-sm" name="student_name" id="student_name" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Course Name</label>
                            <input class="form-control form-control-sm" name="course_name" id="course_name" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Email </label>
                            <input class="form-control form-control-sm" name="email" id="email" type="text">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Phone</label>
                            <input class="form-control form-control-sm" name="phone" id="phone" type="text" minlength="10" maxlength="10">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Roll No.</label>
                            <input class="form-control form-control-sm" name="roll_no" id="roll_no" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Received Date</label>
                            <input class="form-control form-control-sm" name="date" id="date" type="date">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Reciept No. </label>
                            <input class="form-control form-control-sm" name="receipet_no" id="receipet_no" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Transaction Id</label>
                            <input class="form-control form-control-sm" name="transaction_id" id="transaction_id" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Admission No.</label>
                            <input class="form-control form-control-sm" name="admission_no" id="admission_no" type="text" style="">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="mb-3">
                            <label for=""> Fee Amount</label>
                            <input class="form-control form-control-sm" name="fee_amount" id="fee_amount" type="text" style="">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="mb-3">
                            <label for=""> Payment Mode</label>
                            <select class="form-control" name="payment_mode" id="payment_mode" aria-label="Default select example">
                              <option value="Online">Online</option>
                              <option value="Offline">Offline</option>
                            </select>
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
      <!--Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                <span aria-hidden="true">&times;</span>
              </button>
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
    </section> 
    @elseif($plan->package === "Free Trial") 
    <section>
    
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <div class="card-body">
              <div class="table-responsive">
                <h3>
                  <b style="font-size:18px;">Offline Fee Collection</b>
                </h3>
                <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>#</th>
                      <!--<th>Action</th>-->
                      <th>Roll No</th>
                      <th>Received Date</th>
                      <th>Student Name</th>
                      <th>Fees Amount</th>
                      <th>Admission No.</th>
                      <th>Receipt</th>
                    </tr>
                  </thead>
                  <tbody> @foreach($fee_details as $key=>$data) <tr>
                      <td>{{$key +1}}</td>
                      <!--         <td class="d-flex" style="gap:5px;">-->
                      <!--<a href="javascript:void(0);" data-payment_mode="{{$data->payment_mode}}" data-id="{{$data->id}}" data-transaction_id="{{$data->transaction_id}}" data-receipet_no="{{$data->receipet_no}}" data-course_name="{{$data->course_name}}" data-email="{{$data->email}}" data-phone="{{$data->phone}}" data-roll_no="{{$data->roll_no}}" data-date="{{$data->date}}" data-student_name="{{$data->student_name}}" data-fee_amount="{{$data->fee_amount}}"-->
                      <!--data-admission_no="{{$data->admission_no}}"class="btn btn-info edit">Edit</a>-->
                      <!--<a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>-->
                      <!--</td>-->
                      <td>{{$data->roll_no}}</td>
                      <td>{{$data->date}}</td>
                      <td>{{$data->name}}</td>
                      <td>{{$data->fee_amount}}</td>
                      <td>{{$data->admission_no}}</td>
                      <td class="text-center">
                        <form action="{{url('invoice')}}" method="GET" target="_blank">
                          <input type="hidden" name="trans_id" value="{{$data->transaction_id}}" />
                          <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                          <button type="submit" class="btn btn-info btn-sm receipet" id="receipet" data-id="{{$data->transaction_id}}" style="">Download Receipt</button>
                        </form>
                      </td>
                    </tr> @endforeach </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
   
      <!--Edit Modal-->
      <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h3> Edit Fee Details</h3>
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>
            </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                    <fieldset>
                      <div class="row">
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Student Name</label>
                            <input class="form-control form-control-sm" name="student_name" id="student_name" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Course Name</label>
                            <input class="form-control form-control-sm" name="course_name" id="course_name" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Email </label>
                            <input class="form-control form-control-sm" name="email" id="email" type="text">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Phone</label>
                            <input class="form-control form-control-sm" name="phone" id="phone" type="text" minlength="10" maxlength="10">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Roll No.</label>
                            <input class="form-control form-control-sm" name="roll_no" id="roll_no" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Received Date</label>
                            <input class="form-control form-control-sm" name="date" id="date" type="date">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for="">Reciept No. </label>
                            <input class="form-control form-control-sm" name="receipet_no" id="receipet_no" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Transaction Id</label>
                            <input class="form-control form-control-sm" name="transaction_id" id="transaction_id" type="text">
                          </div>
                        </div>
                        <div class="col-sm-4">
                          <div class="mb-3">
                            <label for=""> Admission No.</label>
                            <input class="form-control form-control-sm" name="admission_no" id="admission_no" type="text" style="">
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="mb-3">
                            <label for=""> Fee Amount</label>
                            <input class="form-control form-control-sm" name="fee_amount" id="fee_amount" type="text" style="">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="mb-3">
                            <label for=""> Payment Mode</label>
                            <select class="form-control" name="payment_mode" id="payment_mode" aria-label="Default select example">
                              <option value="Online">Online</option>
                              <option value="Offline">Offline</option>
                            </select>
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
      <!--Delete Modal-->
      <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                <span aria-hidden="true">&times;</span>
              </button>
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
    </section>
    @elseif($plan->package === "Start-Up Plan") 
    <a href="javascript:void(0);" class="ifstartup">
      <section>
   
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <div class="card-body">
                <div class="table-responsive">
                  <h3>
                    <b style="font-size:18px;">Offline Fee Collection</b>
                    <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
                  </h3>
                  <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                    <thead>
                      <tr>
                        <th>#</th>
                        <!--<th>Action</th>-->
                        <th>Roll No</th>
                        <th>Received Date</th>
                        <th>Student Name</th>
                        <th>Fees Amount</th>
                        <th>Admission No.</th>
                        <th>Receipt</th>
                      </tr>
                    </thead>
                    <tbody> @foreach($fee_details as $key=>$data) <tr>
                        <td>{{$key +1}}</td>
                        <!--         <td class="d-flex" style="gap:5px;">-->
                        <!--<a href="javascript:void(0);" data-payment_mode="{{$data->payment_mode}}" data-id="{{$data->id}}" data-transaction_id="{{$data->transaction_id}}" data-receipet_no="{{$data->receipet_no}}" data-course_name="{{$data->course_name}}" data-email="{{$data->email}}" data-phone="{{$data->phone}}" data-roll_no="{{$data->roll_no}}" data-date="{{$data->date}}" data-student_name="{{$data->student_name}}" data-fee_amount="{{$data->fee_amount}}"-->
                        <!--data-admission_no="{{$data->admission_no}}"class="btn btn-info edit">Edit</a>-->
                        <!--<a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>-->
                        <!--</td>-->
                        <td>{{$data->roll_no}}</td>
                        <td>{{$data->date}}</td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->fee_amount}}</td>
                        <td>{{$data->admission_no}}</td>
                        <td class="text-center">
                          <form action="{{url('invoice')}}" method="GET" target="_blank">
                            <input type="hidden" name="trans_id" value="{{$data->transaction_id}}" />
                            <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                            <button type="submit" class="btn btn-info btn-sm receipet" id="receipet" data-id="{{$data->transaction_id}}" style="">Download Receipt</button>
                          </form>
                        </td>
                      </tr> @endforeach </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
     
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h3> Edit Fee Details</h3>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>
              </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                      <fieldset>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Student Name</label>
                              <input class="form-control form-control-sm" name="student_name" id="student_name" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Course Name</label>
                              <input class="form-control form-control-sm" name="course_name" id="course_name" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Email </label>
                              <input class="form-control form-control-sm" name="email" id="email" type="text">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Phone</label>
                              <input class="form-control form-control-sm" name="phone" id="phone" type="text" minlength="10" maxlength="10">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Roll No.</label>
                              <input class="form-control form-control-sm" name="roll_no" id="roll_no" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Received Date</label>
                              <input class="form-control form-control-sm" name="date" id="date" type="date">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Reciept No. </label>
                              <input class="form-control form-control-sm" name="receipet_no" id="receipet_no" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Transaction Id</label>
                              <input class="form-control form-control-sm" name="transaction_id" id="transaction_id" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Admission No.</label>
                              <input class="form-control form-control-sm" name="admission_no" id="admission_no" type="text" style="">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-6">
                            <div class="mb-3">
                              <label for=""> Fee Amount</label>
                              <input class="form-control form-control-sm" name="fee_amount" id="fee_amount" type="text" style="">
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="mb-3">
                              <label for=""> Payment Mode</label>
                              <select class="form-control" name="payment_mode" id="payment_mode" aria-label="Default select example">
                                <option value="Online">Online</option>
                                <option value="Offline">Offline</option>
                              </select>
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
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                  <span aria-hidden="true">&times;</span>
                </button>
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
      </section>
    </a> 
    @else 
    <a href="javascript:void(0);" class="all_plan_modal">
      <section>
      
          <div class="card shadow mb-4  all_plan_modal">
            <div class="card-header py-3">
              <div class="card-body">
                <div class="table-responsive">
                  <h3>
                    <b style="font-size:18px;">Offline Fee Collection</b>
                    <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
                  </h3>
                  <table class="table table-bordered" id="myTable3" width="100%" cellspacing="0">
                    <thead>
                      <tr>
                        <th>#</th>
                        <!--<th>Action</th>-->
                        <th>Roll No</th>
                        <th>Received Date</th>
                        <th>Student Name</th>
                        <th>Fees Amount</th>
                        <th>Admission No.</th>
                        <th>Receipt</th>
                      </tr>
                    </thead>
                    <tbody> @foreach($fee_details as $key=>$data) <tr>
                        <td>{{$key +1}}</td>
                        <!--         <td class="d-flex" style="gap:5px;">-->
                        <!--<a href="javascript:void(0);" data-payment_mode="{{$data->payment_mode}}" data-id="{{$data->id}}" data-transaction_id="{{$data->transaction_id}}" data-receipet_no="{{$data->receipet_no}}" data-course_name="{{$data->course_name}}" data-email="{{$data->email}}" data-phone="{{$data->phone}}" data-roll_no="{{$data->roll_no}}" data-date="{{$data->date}}" data-student_name="{{$data->student_name}}" data-fee_amount="{{$data->fee_amount}}"-->
                        <!--data-admission_no="{{$data->admission_no}}"class="btn btn-info edit">Edit</a>-->
                        <!--<a href="javascript:void(0);" data-id="{{$data->id}}" class="btn btn-danger delete">Delete</a>-->
                        <!--</td>-->
                        <td>{{$data->roll_no}}</td>
                        <td>{{$data->date}}</td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->fee_amount}}</td>
                        <td>{{$data->admission_no}}</td>
                        <td class="text-center">
                          <form action="{{url('invoice')}}" method="GET" target="_blank">
                            <input type="hidden" name="trans_id" value="{{$data->transaction_id}}" />
                            <input type="hidden" name="affiliate_id" value="{{$data->affiliate_id}}" />
                            <button type="submit" class="btn btn-info btn-sm receipet" id="receipet" data-id="{{$data->transaction_id}}" style="">Download Receipt</button>
                          </form>
                        </td>
                      </tr> @endforeach </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
    
        <!--Edit Modal-->
        <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h3> Edit Fee Details</h3>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="background: transparent;">&#x2716;</button>
              </div>
              <div class="modal-body">
                <div class="contact-cotant">
                  <div class="contact_form">
                    <form method="post" id="edit_form"> @csrf <input type="hidden" name="id" id="id" value="">
                      <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
                      <fieldset>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Student Name</label>
                              <input class="form-control form-control-sm" name="student_name" id="student_name" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Course Name</label>
                              <input class="form-control form-control-sm" name="course_name" id="course_name" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Email </label>
                              <input class="form-control form-control-sm" name="email" id="email" type="text">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Phone</label>
                              <input class="form-control form-control-sm" name="phone" id="phone" type="text" minlength="10" maxlength="10">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Roll No.</label>
                              <input class="form-control form-control-sm" name="roll_no" id="roll_no" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Received Date</label>
                              <input class="form-control form-control-sm" name="date" id="date" type="date">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for="">Reciept No. </label>
                              <input class="form-control form-control-sm" name="receipet_no" id="receipet_no" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Transaction Id</label>
                              <input class="form-control form-control-sm" name="transaction_id" id="transaction_id" type="text">
                            </div>
                          </div>
                          <div class="col-sm-4">
                            <div class="mb-3">
                              <label for=""> Admission No.</label>
                              <input class="form-control form-control-sm" name="admission_no" id="admission_no" type="text" style="">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-6">
                            <div class="mb-3">
                              <label for=""> Fee Amount</label>
                              <input class="form-control form-control-sm" name="fee_amount" id="fee_amount" type="text" style="">
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="mb-3">
                              <label for=""> Payment Mode</label>
                              <select class="form-control" name="payment_mode" id="payment_mode" aria-label="Default select example">
                                <option value="Online">Online</option>
                                <option value="Offline">Offline</option>
                              </select>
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
        <!--Delete Modal-->
        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="cancelModalTitle">Delete Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn_cancel1">
                  <span aria-hidden="true">&times;</span>
                </button>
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
      </section>
    </a>
    @endif
    @endif
    <script src="{{asset('assets/admin/vendor/jquery/jquery.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script>
      // ADD Fee
      $('#fee_form').submit(function(e) {
        $("#btn_fee").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('digitalclass/manage/addfeedeatils')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            swal("Good job!", "Fee Added Successfully", "success");
            $("#btn_fee").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Fee not Submited", "error");
            $("#btn_fee").prop('disabled', false);
          }
        });
      });
      // Update Call Logs
      $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
        var roll_no = $(this).attr("data-roll_no");
        var date = $(this).attr("data-date");
        var student_name = $(this).attr("data-student_name");
        var fee_amount = $(this).attr("data-fee_amount");
        var admission_no = $(this).attr("data-admission_no");
        var course_name = $(this).attr("data-course_name");
        var email = $(this).attr("data-email");
        var phone = $(this).attr("data-phone");
        var payment_mode = $(this).attr("data-payment_mode");
        var receipet_no = $(this).attr("data-receipet_no");
        var transaction_id = $(this).attr("data-transaction_id");
        $('#id').val(id);
        $('#roll_no').val(roll_no);
        $('#date').val(date);
        $('#student_name').val(student_name);
        $('#fee_amount').val(fee_amount);
        $('#admission_no').val(admission_no);
        $('#course_name').val(course_name);
        $('#email').val(email);
        $('#phone').val(phone);
        $('#payment_mode').val(payment_mode);
        $('#receipet_no').val(receipet_no);
        $('#transaction_id').val(transaction_id);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit_feedetails')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Fee Details  Updated  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "", "error");
            $("#btn_contact").prop('disabled', false);
          }
        });
      });
      $('.delete').on('click', function(e) {
        var id = $(this).attr("data-id");
        $('#deleted_id').val(id);
        $('#deleteModal').modal('show');
      });
      // Delete Yes 
      $('#delete_yes').submit(function(e) {
        $("#remove").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('delete_feedetails')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#deleteModal').modal('hide');
            swal("Data Deleted  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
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
</script> @endif