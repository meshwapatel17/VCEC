@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 
$marksheet_design = DB::table('app_program_marksheet_design')->where('affiliate_id',$adminlogin->id)->first(); 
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
                  <h2 class="mt-2 main_heading"  style="font-size: 22px;
    font-weight: 300;
    color: #000000;">{{$formattedDateTime}} </h2>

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
      <section class="main" style="">
        <!-- Begin Page Content -->
    
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Marksheet Design Details</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="modal-body p-3">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="id" value="{{$marksheet_design->id ?? ''}}">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Title</label>
                        <input class="form-control" type="text" name="title" value="{{$marksheet_design->title ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Exam Name</label>
                        <input class="form-control" type="text" name="exam_name" value="{{$marksheet_design->exam_name ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">School Name</label>
                        <input class="form-control" type="text" name="school_name" value="{{$marksheet_design->school_name ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Exam Center</label>
                        <input class="form-control" type="text" name="exam_center" value="{{$marksheet_design->exam_center ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Footer Text</label>
                        <input class="form-control" type="text" name="footer_text" value="{{$marksheet_design->footer_text ?? ''}}" style="height:80px;" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Left Logo</label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->left_logo ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="left_logo" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Right Logo</label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->right_logo ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="right_logo" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Middle Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Left Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->left_sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="left_sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Right Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->right_sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="right_sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
   
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <!--Add Modal -->
        <!--Edit Modal-->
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
    <section class="main" style="">
      <!-- Begin Page Content -->
     
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Marksheet Design Details</b>
            </h3>
          </div>
          <div class="modal-body p-3">
            <div class="contact-cotant">
              <div class="contact_form">
                <form method="post" id="add_form"> @csrf <input type="hidden" name="id" value="{{$marksheet_design->id ?? ''}}">
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Title</label>
                      <input class="form-control" type="text" name="title" value="{{$marksheet_design->title ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Exam Name</label>
                      <input class="form-control" type="text" name="exam_name" value="{{$marksheet_design->exam_name ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">School Name</label>
                      <input class="form-control" type="text" name="school_name" value="{{$marksheet_design->school_name ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Exam Center</label>
                      <input class="form-control" type="text" name="exam_center" value="{{$marksheet_design->exam_center ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-12">
                      <label class="form-label">Footer Text</label>
                      <input class="form-control" type="text" name="footer_text" value="{{$marksheet_design->footer_text ?? ''}}" style="height:80px;" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Left Logo</label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->left_logo ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="left_logo" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Right Logo</label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->right_logo ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="right_logo" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Middle Sign </label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->sign ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="sign" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Left Sign </label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->left_sign ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="left_sign" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Right Sign </label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->right_sign ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="right_sign" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 contact-btn pl-3">
                      <button type="submit" class="btn btn-primary" id="btn_contact" >Submit </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
   
      <!-- /.container-fluid -->
      <!--Add Modal-->
      <!--Add Modal -->
      <!--Edit Modal-->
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
    <section class="main" style="">
      <!-- Begin Page Content -->
  
        <!-- DataTales Example -->
        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
              <b style="font-size:18px;">Marksheet Design Details</b>
            </h3>
          </div>
          <div class="modal-body p-3">
            <div class="contact-cotant">
              <div class="contact_form">
                <form method="post" id="add_form"> @csrf <input type="hidden" name="id" value="{{$marksheet_design->id ?? ''}}">
                  <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                  <div class="row">
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Title</label>
                      <input class="form-control" type="text" name="title" value="{{$marksheet_design->title ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Exam Name</label>
                      <input class="form-control" type="text" name="exam_name" value="{{$marksheet_design->exam_name ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">School Name</label>
                      <input class="form-control" type="text" name="school_name" value="{{$marksheet_design->school_name ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Exam Center</label>
                      <input class="form-control" type="text" name="exam_center" value="{{$marksheet_design->exam_center ?? ''}}" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-12">
                      <label class="form-label">Footer Text</label>
                      <input class="form-control" type="text" name="footer_text" value="{{$marksheet_design->footer_text ?? ''}}" style="height:80px;" title="letters only" required placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Left Logo</label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->left_logo ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="left_logo" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-6">
                      <label class="form-label">Right Logo</label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->right_logo ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="right_logo" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Middle Sign </label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->sign ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="sign" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Left Sign </label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->left_sign ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="left_sign" title="letters only" placeholder=" " />
                      <span class="Error"></span>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                      <label class="form-label">Right Sign </label>
                      <br>
                      <img class="mb-3" src="{{$marksheet_design->right_sign ?? ''}}" width="70" />
                      <input class="form-control" type="file" accept="image/*" name="right_sign" title="letters only" placeholder=" " />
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
  
      <!-- /.container-fluid -->
      <!--Add Modal-->
      <!--Add Modal -->
      <!--Edit Modal-->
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
      <section class="main" style="">
        <!-- Begin Page Content -->
   
          <!-- DataTales Example -->
          <div class="card shadow mb-4 ifstartup">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;">
                <b style="font-size:18px;color:black;">Marksheet Design Details</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="modal-body p-3">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="id" value="{{$marksheet_design->id ?? ''}}">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Title</label>
                        <input class="form-control" type="text" name="title" value="{{$marksheet_design->title ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Exam Name</label>
                        <input class="form-control" type="text" name="exam_name" value="{{$marksheet_design->exam_name ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">School Name</label>
                        <input class="form-control" type="text" name="school_name" value="{{$marksheet_design->school_name ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Exam Center</label>
                        <input class="form-control" type="text" name="exam_center" value="{{$marksheet_design->exam_center ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Footer Text</label>
                        <input class="form-control" type="text" name="footer_text" value="{{$marksheet_design->footer_text ?? ''}}" style="height:80px;" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Left Logo</label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->left_logo ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="left_logo" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Right Logo</label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->right_logo ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="right_logo" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Middle Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Left Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->left_sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="left_sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Right Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->right_sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="right_sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit </button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
     
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <!--Add Modal -->
        <!--Edit Modal-->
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
      <section class="main" style="">
        <!-- Begin Page Content -->
    
          <!-- DataTales Example -->
          <div class="card shadow mb-4 all_plan_modal">
            <div class="card-header py-3">
              <h3 class="mt-2" style="margin-top: 10px;margin-left: 10px;">
                <b style="font-size:18px;">Marksheet Design Details</b>
                <img src="https://img.icons8.com/color/50/000000/lock--v1.png" / style=" height:30px;width:30px;margin-top: 3px;">
              </h3>
            </div>
            <div class="modal-body">
              <div class="contact-cotant">
                <div class="contact_form">
                  <form method="post" id="add_form"> @csrf <input type="hidden" name="id" value="{{$marksheet_design->id ?? ''}}">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row">
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Title</label>
                        <input class="form-control" type="text" name="title" value="{{$marksheet_design->title ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Exam Name</label>
                        <input class="form-control" type="text" name="exam_name" value="{{$marksheet_design->exam_name ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">School Name</label>
                        <input class="form-control" type="text" name="school_name" value="{{$marksheet_design->school_name ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Exam Center</label>
                        <input class="form-control" type="text" name="exam_center" value="{{$marksheet_design->exam_center ?? ''}}" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-12">
                        <label class="form-label">Footer Text</label>
                        <input class="form-control" type="text" name="footer_text" value="{{$marksheet_design->footer_text ?? ''}}" style="height:80px;" title="letters only" required placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Left Logo</label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->left_logo ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="left_logo" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-6">
                        <label class="form-label">Right Logo</label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->right_logo ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="right_logo" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Middle Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Left Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->left_sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="left_sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 col-md-4">
                        <label class="form-label">Right Sign </label>
                        <br>
                        <img class="mb-3" src="{{$marksheet_design->right_sign ?? ''}}" width="70" />
                        <input class="form-control" type="file" accept="image/*" name="right_sign" title="letters only" placeholder=" " />
                        <span class="Error"></span>
                      </div>
                      <div class="form-group mb-2 contact-btn pl-3">
                        <button type="submit" class="btn btn-primary" id="btn_contact" disabled >Submit Now</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
      
        <!-- /.container-fluid -->
        <!--Add Modal-->
        <!--Add Modal -->
        <!--Edit Modal-->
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
      $('.add_complain').on('click', function(e) {
        $('#add_modal').modal('show');
      });
      $('#add_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('add-marksheet-design')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#add_modal').modal('hide');
            swal("Design Updated Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "error");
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
          url: "{{url('delete-exam-schedule')}}",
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
      // Update Call Logs
      $('.edit').on('click', function(e) {
        var id = $(this).attr("data-id");
        var subject = $(this).attr("data-subject");
        var date = $(this).attr("data-date");
        var start_time = $(this).attr("data-start_time");
        var duration = $(this).attr("data-duration");
        var room_no = $(this).attr("data-room_no");
        var min_marks = $(this).attr("data-min_marks");
        var max_marks = $(this).attr("data-max_marks");
        $('#id').val(id);
        $('#subject').val(subject);
        $('#date').val(date);
        $('#start_time').val(start_time);
        $('#duration').val(duration);
        $('#room_no').val(room_no);
        $('#min_marks').val(min_marks);
        $('#max_marks').val(max_marks);
        $('#edit_modal').modal('show');
      });
      $('#edit_form').submit(function(e) {
        $("#btn_contact").prop('disabled', true);
        $(".spinner-border-sm").css("display", "inline-block");
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
          type: "POST",
          url: "{{url('edit-exam-schedule')}}",
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          encode: true,
          success: function(data) {
            $('#edit_modal').modal('hide');
            swal("Details  Updated  Successfully", "", "success", {
              button: "OK",
            }).then((value) => {
              location.reload();
            });
            $("#btn_contact").prop('disabled', false);
          },
          error: function(errResponse) {
            swal("Somthing Went Wrong!", "Call Log not Submited", "error");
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