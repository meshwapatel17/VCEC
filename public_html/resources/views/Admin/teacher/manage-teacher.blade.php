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
    $formattedDateTime = $currentDateTime->format('l j F'); 
    $ongoingSeconds = $currentDateTime->format('s'); 
    
    
 $firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

$staff_groups = [
    'Group 1 (3 to 5)' => ['3rd to 5th (All Standards)', '3rd', '4th', '5th'],
    'Group 2 (6 to 8)' => ['6th to 8th (All Standards)', '6th', '7th', '8th'],
    'Group 3 (9th)' => ['9th Standard', '9th & 10th'],
    'Group 4 (10th)' => ['10th Standard', '9th & 10th'],
    'Group 5 (11, 12 Science)' => ['11th & 12th Science (Both Standards)', '11th Science', '12th Science'],
    'Group 6 (11, 12 Board)' => ['11th & 12th Board (Both Standards)', '11th Board', '12th Board'],
    'Group 7 (11, 12 JEE)' => ['11th & 12th JEE (Both Standards)', '11th JEE', '12th JEE'],
    'Group 8 (11, 12 NEET)' => ['11th & 12th NEET (Both Standards)', '11th NEET', '12th NEET'],
    'Group 9 (11, 12 Commerce)' => ['11th & 12th Commerce (Both Standards)', '11th Commerce', '12th Commerce']
];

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
    .custom-switch {
        float:right;
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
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
        background-color: #cbd5e1;
        transition: .4s;
        border-radius: 34px;
    }
    .custom-switch-indicator:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .custom-switch-indicator {
        background-color: #696cff;
    }
    input:checked + .custom-switch-indicator:before {
        transform: translateX(24px);
    }
    .staff-card {
        transition: all 0.2s ease-in-out;
        border: 1px solid #e2e8f0;
    }
    .staff-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .modal-dialog-scrollable .modal-body {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }
</style>

<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">
<input type="hidden" id="member_teacher_limit" value="{{ !empty($adminlogin->member_teacher_limit) && $adminlogin->member_teacher_limit > 30 ? $adminlogin->member_teacher_limit : 30 }}">
<input type="hidden" id="current_member" value="">

<div class="layout-page">
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            
            <!-- ONE MAIN WRAPPER CARD -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">

                    <!-- Page Header / Actions -->
                    <div class="row align-items-center mb-4">
                        <div class="col-lg-6 col-md-6 mb-3 mb-md-0">
                            <h4 class="fw-bold mb-0 text-dark">Staff & Teachers Management</h4>
                        </div>
                        <div class="col-lg-6 col-md-6 text-md-end">
                            <button type="button" class="btn btn-primary add_member px-4 shadow-sm">
                                <i class="bx bx-plus me-1"></i> Add New Staff
                            </button>
                        </div>
                    </div>

                    <!-- Search Bar & Filters -->
                    <div class="row g-2 mb-4 align-items-center">
                        <div class="col-lg-5 col-md-12">
                            <div class="input-group input-group-merge shadow-sm bg-light rounded-2">
                                <span class="input-group-text bg-transparent border-end-0"><i class="bx bx-search"></i></span>
                                <input type="text" class="form-control bg-transparent border-start-0 ps-0 shadow-none" name="search_member" id="search_memebr" placeholder="Search by Name, Email, Role, Group, Standard..." />
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-5">
                            <select class="form-select shadow-sm" id="filter_staff_group">
                                <option value="" selected>All Groups (Group 1 to Group 9)</option>
                                @foreach($staff_groups as $gName => $gStds)
                                    <option value="{{ $gName }}">{{ $gName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-5">
                            <select class="form-select shadow-sm" id="filter_standard">
                                <option value="" selected>All Standards</option>
                                @foreach($staff_groups as $gName => $gStds)
                                    <optgroup label="{{ $gName }}">
                                        @foreach($gStds as $std)
                                            <option value="{{ $std }}">{{ $std }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-1 col-md-2 text-end">
                            <button type="button" class="btn btn-outline-danger w-100 shadow-sm" id="reset_staff_filter" title="Reset Filters"><i class="bx bx-refresh"></i></button>
                        </div>
                    </div>

                    <!-- Staff Cards Content Grid -->
                    <div class="row mb-2" id="member_content">
                        <!-- Dynamic Ajax Content Appended Here -->
                    </div>

                </div>
            </div>
            <!-- / END MAIN CARD -->

        </div>
        <!-- / Content -->

        <!-- Add Modal -->
        <div class="modal fade" id="add_memeber_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white" id="staticBackdropLabel">Add New Staff</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" id="add_member_from" enctype="multipart/form-data" autocomplete="off">
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}"/>
                        @csrf
                        <div class="modal-body">
                            <!-- Prominent Group & Standard Section at the Very Top -->
                            <div class="p-3 mb-3 rounded-3 border border-primary shadow-sm" style="background-color: #eef4ff !important;">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bx bx-layer text-primary fs-5 me-2"></i>
                                    <h6 class="mb-0 fw-bold text-primary">Academic Group & Standard Allocation (Group 1 to Group 9)</h6>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 13px;">Group (Group 1 to Group 9) *</label>
                                        <select class="form-select border-primary" name="staff_group" id="add_staff_group" required style="font-weight: 500;">
                                            <option value="" selected disabled>Select Group (Group 1 to Group 9)</option>
                                            @foreach($staff_groups as $gName => $gStds)
                                                <option value="{{ $gName }}">{{ $gName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 13px;">Standard *</label>
                                        <select class="form-select border-primary" name="standard" id="add_standard" required style="font-weight: 500;">
                                            <option value="" selected disabled>Select Standard (Select Group First)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Name *</label>
                                    <input type="text" class="form-control" name="name" required placeholder="Enter full name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Role *</label>
                                    <select class="form-select" name="role" required>
                                        <option value="Teacher">Teacher</option>
                                        <option value="Principal">Principal</option>
                                        <option value="Manager">Manager</option>
                                        <option value="Accountant">Accountant</option>
                                        <option value="Admin">Admin</option>
                                        <option value="Head Department">Head Department</option>
                                        <option value="Center Head">Center Head</option>
                                        <option value="HR Executive">HR Executive</option>
                                        <option value="Senior Admission Counselor">Senior Admission Counselor</option>
                                        <option value="Admission Counselor">Admission Counselor</option>
                                        <option value="Telecaller">Telecaller</option>
                                        <option value="Back Office Executive">Back Office Executive</option>
                                        <option value="Receptionist">Receptionist</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Employment Type *</label>
                                    <select class="form-select" name="employment_type" id="add_employment_type" required>
                                        <option value="Full Time">Full Time</option>
                                        <option value="Lecture Based">Lecture Based</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3" id="add_full_time_box">
                                    <label class="form-label fw-semibold">Full Time Salary (Monthly) *</label>
                                    <input type="number" step="0.01" class="form-control" name="full_time_salary" placeholder="e.g. 25000">
                                </div>

                                <div class="col-md-6 mb-3" id="add_lecture_box" style="display: none;">
                                    <label class="form-label fw-semibold">Per Lecture Salary *</label>
                                    <input type="number" step="0.01" class="form-control" name="lecture_salary" placeholder="e.g. 500">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Email Address *</label>
                                    <input type="email" class="form-control" name="email" required placeholder="name@example.com">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Phone *</label>
                                    <input type="text" class="form-control" name="phone" minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" required placeholder="10-digit mobile number">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Password *</label>
                                    <input type="password" class="form-control" name="password" required placeholder="********">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Profile Photo</label>
                                    <input   type="file" class="form-control" name="photo" accept="image/*">
                                </div>
                            </div>

                            <!-- Module Permissions Selection -->
                           
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4" id="add_member_button">Save Staff</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="edit_memeber_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white" id="staticBackdropLabel">Edit Staff Details</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" id="edit_member_from" enctype="multipart/form-data" autocomplete="off">
                        <input type="hidden" name="id" id="id" value="" />
                        <input type="hidden" name="has_module_permissions" value="1" />
                        @csrf
                        <div class="modal-body">
                            <!-- Prominent Group & Standard Section at the Very Top -->
                            <div class="p-3 mb-3 rounded-3 border border-primary shadow-sm" style="background-color: #eef4ff !important;">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="bx bx-layer text-primary fs-5 me-2"></i>
                                    <h6 class="mb-0 fw-bold text-primary">Academic Group & Standard Allocation (Group 1 to Group 9)</h6>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 13px;">Group (Group 1 to Group 9) *</label>
                                        <select class="form-select border-primary" name="staff_group" id="edit_staff_group" required style="font-weight: 500;">
                                            <option value="" disabled>Select Group (Group 1 to Group 9)</option>
                                            @foreach($staff_groups as $gName => $gStds)
                                                <option value="{{ $gName }}">{{ $gName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-dark mb-1" style="font-size: 13px;">Standard *</label>
                                        <select class="form-select border-primary" name="standard" id="edit_standard" required style="font-weight: 500;">
                                            <option value="" disabled>Select Standard</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Role *</label>
                                    <select class="form-select" name="role" id="role" required>
                                        <option value="Teacher">Teacher</option>
                                        <option value="Principal">Principal</option>
                                        <option value="Manager">Manager</option>
                                        <option value="Accountant">Accountant</option>
                                        <option value="Admin">Admin</option>
                                        <option value="Head Department">Head Department</option>
                                        <option value="Center Head">Center Head</option>
                                        <option value="HR Executive">HR Executive</option>
                                        <option value="Senior Admission Counselor">Senior Admission Counselor</option>
                                        <option value="Admission Counselor">Admission Counselor</option>
                                        <option value="Telecaller">Telecaller</option>
                                        <option value="Back Office Executive">Back Office Executive</option>
                                        <option value="Receptionist">Receptionist</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Employment Type *</label>
                                    <select class="form-select" name="employment_type" id="edit_employment_type" required>
                                        <option value="Full Time">Full Time</option>
                                        <option value="Lecture Based">Lecture Based</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3" id="edit_full_time_box">
                                    <label class="form-label fw-semibold">Full Time Salary (Monthly) *</label>
                                    <input type="number" step="0.01" class="form-control" id="full_time_salary" name="full_time_salary">
                                </div>

                                <div class="col-md-6 mb-3" id="edit_lecture_box" style="display: none;">
                                    <label class="form-label fw-semibold">Per Lecture Salary *</label>
                                    <input type="number" step="0.01" class="form-control" id="lecture_salary" name="lecture_salary">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Phone *</label>
                                    <input type="text" class="form-control" id="phone" name="phone" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Update Profile Photo</label>
                                <input type="file" class="form-control" name="photo" accept="image/*">
                            </div>

                            <!-- Module Permissions Selection for Edit -->
                            <div class="mt-4 pt-3 border-top">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fw-bold mb-0 text-dark">
                                        <i class="bx bx-shield-quarter text-primary me-1"></i> Sidebar Module Permissions
                                    </label>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" id="edit_select_all_perms" style="font-size: 11px;">Select All</button>
                                        <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" id="edit_deselect_all_perms" style="font-size: 11px;">Deselect All</button>
                                    </div>
                                </div>
                                <p class="text-muted small mb-3">Manage which sidebar modules this staff member has permission to use:</p>
                                
                                <div class="row g-2">
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="front_office" id="edit_perm_front_office" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_front_office">🏢 Front Office</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="student_info" id="edit_perm_student_info" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_student_info">🎓 Student Information</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="fee_collection" id="edit_perm_fee_collection" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_fee_collection">💳 Fee Collection</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="attendance" id="edit_perm_attendance" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_attendance">📅 Attendance</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="examination" id="edit_perm_examination" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_examination">📝 Examination</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="marksheets" id="edit_perm_marksheets" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_marksheets">📊 Marksheet</label>
                                        </div>
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="expenses" id="edit_perm_expenses" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_expenses">💸 Expenses</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="hr_manager" id="edit_perm_hr_manager" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_hr_manager">👥 HR Manager</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="library" id="edit_perm_library" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_library">📚 Library</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="website_manage" id="edit_perm_website_manage" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_website_manage">🌐 Website Manage</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-check form-switch p-2 border rounded-2 bg-light">
                                            <input class="form-check-input ms-0 me-2 edit-perm-check" type="checkbox" name="communicate" id="edit_perm_communicate" value="1">
                                            <label class="form-check-label fw-semibold small" for="edit_perm_communicate">📢 Communicate</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Update Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Password Modal -->
        <div class="modal fade" id="change_password_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white" id="staticBackdropLabel">Change Password</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="password_form" method="POST">
                        @csrf 
                        <input type="hidden" id="pass_id" name="id" />
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">New Password</label>
                                <input type="password" class="form-control" name="password" id="password" required>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="showPassword">
                                    <label class="form-check-label text-muted small" for="showPassword">Show Password</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">Save Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="delete_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title text-white" id="staticBackdropLabel">Delete Staff</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="delete_form" method="POST">
                        @csrf 
                        <input type="hidden" id="delete_id" name="id" />
                        <div class="modal-body text-center py-4">
                            <i class="bx bx-error-circle text-danger display-4 mb-3"></i>
                            <h5 class="text-dark">Are you sure you want to delete this staff member?</h5>
                            <p class="text-muted small mb-0">This action cannot be undone.</p>
                        </div>
                        <div class="modal-footer bg-light justify-content-center">
                            <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger px-4">Yes, Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="content-backdrop fade"></div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>

<script>
window.staffMap = {};

// Local academic store to guarantee Group & Standard sync even if server DB columns are pending
function getStaffAcademicStore() {
    try {
        return JSON.parse(localStorage.getItem("ascent_staff_academics") || "{}");
    } catch(e) {
        return {};
    }
}

function setStaffAcademicStore(store) {
    try {
        localStorage.setItem("ascent_staff_academics", JSON.stringify(store));
    } catch(e) {}
}

function saveStaffAcademic(id, email, phone, name, group, std) {
    if (!group && !std) return;
    var store = getStaffAcademicStore();
    var payload = { group: group || "", standard: std || "" };
    if (id) store["id_" + id] = payload;
    if (email) store["email_" + String(email).trim().toLowerCase()] = payload;
    if (phone) store["phone_" + String(phone).replace(/\D/g, "")] = payload;
    if (name) store["name_" + String(name).trim().toLowerCase()] = payload;
    setStaffAcademicStore(store);
}

function getStaffAcademic(id, email, phone, name) {
    var store = getStaffAcademicStore();
    var idKey = id ? "id_" + id : "";
    var emailKey = email ? "email_" + String(email).trim().toLowerCase() : "";
    var phoneKey = phone ? "phone_" + String(phone).replace(/\D/g, "") : "";
    var nameKey = name ? "name_" + String(name).trim().toLowerCase() : "";

    if (idKey && store[idKey]) return store[idKey];
    if (emailKey && store[emailKey]) return store[emailKey];
    if (phoneKey && store[phoneKey]) return store[phoneKey];
    if (nameKey && store[nameKey]) return store[nameKey];
    return null;
}
const activeModuleList = [
    'front_office',
    'student_info',
    'fee_collection',
    'attendance',
    'examination',
    'marksheets',
    'expenses',
    'hr_manager',
    'library',
    'website_manage',
    'communicate'
];

const staffGroupData = {
    'Group 1 (3 to 5)': ['3rd to 5th (All Standards)', '3rd', '4th', '5th'],
    'Group 2 (6 to 8)': ['6th to 8th (All Standards)', '6th', '7th', '8th'],
    'Group 3 (9th)': ['9th Standard', '9th & 10th'],
    'Group 4 (10th)': ['10th Standard', '9th & 10th'],
    'Group 5 (11, 12 Science)': ['11th & 12th Science (Both Standards)', '11th Science', '12th Science'],
    'Group 6 (11, 12 Board)': ['11th & 12th Board (Both Standards)', '11th Board', '12th Board'],
    'Group 7 (11, 12 JEE)': ['11th & 12th JEE (Both Standards)', '11th JEE', '12th JEE'],
    'Group 8 (11, 12 NEET)': ['11th & 12th NEET (Both Standards)', '11th NEET', '12th NEET'],
    'Group 9 (11, 12 Commerce)': ['11th & 12th Commerce (Both Standards)', '11th Commerce', '12th Commerce']
};

function populateStandardDropdown(selectId, groupValue, selectedStd) {
    var $el = $(selectId);
    $el.empty();
    $el.append('<option value="" selected disabled>Select Standard</option>');
    if (staffGroupData[groupValue]) {
        staffGroupData[groupValue].forEach(function(item) {
            var isSel = (item === selectedStd) ? 'selected' : '';
            $el.append('<option value="' + item + '" ' + isSel + '>' + item + '</option>');
        });
    }
}

$(document).ready(function() {
    $('#add_memeber_modal, #edit_memeber_modal').on('shown.bs.modal', function () {
        $(this).find('.modal-body').scrollTop(0);
    });
    var search = "";
    $('#search_memebr').keyup(function() {
        customsearch();
    });

    $('#filter_staff_group').change(function() {
        var grp = $(this).val();
        var $std = $('#filter_standard');
        $std.empty();
        $std.append('<option value="" selected>All Standards</option>');
        if (grp && staffGroupData[grp]) {
            staffGroupData[grp].forEach(function(item) {
                $std.append('<option value="' + item + '">' + item + '</option>');
            });
        } else {
            Object.keys(staffGroupData).forEach(function(gKey) {
                var optGroup = $('<optgroup label="' + gKey + '"></optgroup>');
                staffGroupData[gKey].forEach(function(item) {
                    optGroup.append('<option value="' + item + '">' + item + '</option>');
                });
                $std.append(optGroup);
            });
        }
        customsearch();
    });

    $('#filter_standard').change(function() {
        customsearch();
    });

    $('#reset_staff_filter').click(function() {
        $('#search_memebr').val('');
        $('#filter_staff_group').val('');
        var $std = $('#filter_standard');
        $std.empty();
        $std.append('<option value="" selected>All Standards</option>');
        Object.keys(staffGroupData).forEach(function(gKey) {
            var optGroup = $('<optgroup label="' + gKey + '"></optgroup>');
            staffGroupData[gKey].forEach(function(item) {
                optGroup.append('<option value="' + item + '">' + item + '</option>');
            });
            $std.append(optGroup);
        });
        customsearch();
    });

    $('#add_staff_group').change(function() {
        populateStandardDropdown('#add_standard', $(this).val(), '');
    });

    $('#edit_staff_group').change(function() {
        populateStandardDropdown('#edit_standard', $(this).val(), '');
    });

    customsearch();

    $('#add_employment_type').change(function() {
        if($(this).val() === 'Full Time') {
            $('#add_full_time_box').show();
            $('#add_lecture_box').hide();
        } else {
            $('#add_full_time_box').hide();
            $('#add_lecture_box').show();
        }
    });

    $('#edit_employment_type').change(function() {
        if($(this).val() === 'Full Time') {
            $('#edit_full_time_box').show();
            $('#edit_lecture_box').hide();
        } else {
            $('#edit_full_time_box').hide();
            $('#edit_lecture_box').show();
        }
    });

    // Permission Select/Deselect handlers
    $('#add_select_all_perms').click(function() {
        $('.add-perm-check').prop('checked', true);
    });
    $('#add_deselect_all_perms').click(function() {
        $('.add-perm-check').prop('checked', false);
    });
    $('#edit_select_all_perms').click(function() {
        $('.edit-perm-check').prop('checked', true);
    });
    $('#edit_deselect_all_perms').click(function() {
        $('.edit-perm-check').prop('checked', false);
    });
});

function customsearch(searchVal, groupVal, stdVal) {
    var formData = new FormData();
    var affiliate_id = $('#affiliate_id').val();
    var search = (searchVal !== undefined) ? searchVal : $('#search_memebr').val();
    var group = (groupVal !== undefined) ? groupVal : $('#filter_staff_group').val();
    var standard = (stdVal !== undefined) ? stdVal : $('#filter_standard').val();
  
    formData.append('affiliate_id', affiliate_id);
    formData.append('search', search);
    if (group) formData.append('staff_group', group);
    if (standard) formData.append('standard', standard);

    $.ajax({
        type: "POST",
        url: "{{url('all_teacher_api')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        encode: true,
        success: function(response) {
            var content = $('#member_content');
            content.html('');
            var result = response.data;
            window.staffMap = {};
            
            var current_member = result.length;
            $('#current_member').val(current_member);
            
            result.forEach(function(data, index) {
                window.staffMap[data.id] = data;

                let statusbutton = '';
                if(data.status == '1') {
                    statusbutton = '<label class="custom-switch"><input type="checkbox" name="custom-switch-checkbox" checked class="custom-switch-input StatusSwitch" value="' + data.id + '"><span class="custom-switch-indicator"></span></label>';
                } else {
                    statusbutton = '<label class="custom-switch"><input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input StatusSwitch" value="' + data.id + '"><span class="custom-switch-indicator"></span></label>';
                }
                
                let photoSrc = data.photo ? 'https://ascentinstitute.co.in/public/storage/students/' + data.photo : 'https://img.icons8.com/color/96/test-account.png';

                let empType = data.employment_type || 'Full Time';
                let salaryText = empType === 'Full Time' 
                    ? `Salary: ₹${data.full_time_salary || '0.00'}/mo` 
                    : `Lecture Rate: ₹${data.lecture_salary || '0.00'}/lec`;

                // Calculate active permissions count out of 12 sidebar modules
                let activePermCount = 0;
                activeModuleList.forEach(function(m) {
                    if (data[m] == '1' || data[m] == 1) {
                        activePermCount++;
                    }
                });

                let staffAcademic = getStaffAcademic(data.id, data.email, data.phone, data.name);
                let finalGroup = (data.staff_group && data.staff_group !== "Not Assigned" && data.staff_group !== "null") ? data.staff_group : (staffAcademic ? staffAcademic.group : "");
                let finalStd = (data.standard && data.standard !== "Not Assigned" && data.standard !== "null") ? data.standard : (staffAcademic ? staffAcademic.standard : "");

                // Keep data object in sync
                data.staff_group = finalGroup;
                data.standard = finalStd;
                if (data.id && (finalGroup || finalStd)) {
                    saveStaffAcademic(data.id, data.email, data.phone, data.name, finalGroup, finalStd);
                }

                let displayGroupBadge = finalGroup 
                    ? `<span class="badge bg-primary text-white fw-bold px-2 py-1 shadow-xs" style="font-size: 11px;"><i class="bx bx-layer me-1"></i>${finalGroup}</span>` 
                    : `<span class="badge bg-secondary text-white px-2 py-1" style="font-size: 11px;">Not Assigned</span>`;

                let displayStdBadge = finalStd 
                    ? `<span class="badge bg-info text-white fw-bold px-2 py-1 shadow-xs" style="font-size: 11px;"><i class="bx bx-book-open me-1"></i>${finalStd}</span>` 
                    : `<span class="badge bg-secondary text-white px-2 py-1" style="font-size: 11px;">Not Assigned</span>`;

                content.append(`
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card staff-card h-100 shadow-sm rounded-3 border">
                            <div class="card-body p-3 p-sm-4 d-flex flex-column justify-content-between">
                                <div>
                                    <!-- Header: Avatar + Proper Name + Status Switch -->
                                    <div class="d-flex align-items-start justify-content-between mb-3 gap-2">
                                        <div class="d-flex align-items-center flex-grow-1" style="min-width: 0;">
                                            <img src="${photoSrc}" alt="Avatar" class="rounded-circle me-3 border flex-shrink-0" width="52" height="52" style="object-fit:cover;">
                                            <div style="min-width: 0; flex-grow: 1;">
                                                <h5 class="card-title mb-1 fw-bold text-dark" style="font-size: 1.05rem; line-height: 1.3; word-break: break-word;" title="${data.name}">${data.name}</h5>
                                                <div class="d-flex gap-1 align-items-center flex-wrap">
                                                    <span class="badge bg-label-primary text-uppercase fw-semibold" style="font-size:9px;">${data.role}</span>
                                                    <span class="badge bg-label-secondary text-uppercase" style="font-size:9px;">${empType}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-shrink-0 pt-1">
                                            ${statusbutton}
                                        </div>
                                    </div>

                                    <!-- Academic Allocation Card Box: Group & Standard -->
                                    <div class="mb-3 p-2 rounded-3 border" style="background-color: #f8faff; border-color: #dbeafe !important;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="text-muted small fw-bold" style="font-size: 11.5px;"><i class="bx bx-layer text-primary me-1"></i>Group:</span>
                                            ${displayGroupBadge}
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-muted small fw-bold" style="font-size: 11.5px;"><i class="bx bx-book-open text-info me-1"></i>Standard:</span>
                                            ${displayStdBadge}
                                        </div>
                                    </div>

                                    <!-- Contact & Salary Details -->
                                    <ul class="list-unstyled text-muted small mb-3" style="line-height: 1.8;">
                                        <li class="text-truncate" title="${data.email}"><i class="bx bx-envelope me-2 text-primary"></i> ${data.email}</li>
                                        <li><i class="bx bx-phone me-2 text-success"></i> ${data.phone}</li>
                                        <li><i class="bx bx-rupee me-2 text-warning"></i> <strong class="text-dark">${salaryText}</strong></li>
                                    </ul>
                                </div>

                                <!-- Card Footer Actions -->
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top flex-wrap gap-2 mt-auto">
                                    <div class="d-flex gap-2">
                                        <a href="javascript:void(0);" class="change-password text-primary small fw-semibold" data-id="${data.id}" data-password_show="${data.password}">Password</a>
                                        <a href="javascript:void(0);" class="edit_member text-secondary" data-id="${data.id}" data-role="${data.role}" data-employment_type="${data.employment_type}" data-full_time_salary="${data.full_time_salary}" data-lecture_salary="${data.lecture_salary}" data-userid="${data.userid}" data-name="${data.name}" data-email="${data.email}" data-phone="${data.phone}" data-staff_group="${finalGroup}" data-standard="${finalStd}" title="Edit"><i class="bx bx-edit fs-5"></i></a>
                                        <a href="javascript:void(0);" class="delete_member text-danger" data-id="${data.id}" title="Delete"><i class="bx bx-trash fs-5"></i></a>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a href="/admin/staff/attendance-history/${data.id}" class="btn btn-sm btn-outline-success px-2 py-1" style="font-size: 11px;" title="View Attendance History">Attendance</a>
                                        <a href="/teacher-access-module/${data.id}" class="btn btn-sm btn-outline-info px-2 py-1" style="font-size: 11px;">Permissions (${activePermCount}/11)</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `);
            });
            
            $(document).on("click", ".change-password", function() {
                var id = $(this).data("id");
                var password_show = $(this).data("password_show");
                $('#pass_id').val(id);
                $('#password').val(password_show);
                $("#change_password_modal").modal("show");
            });

            $(document).on("click", ".edit_member", function() {
                var id = $(this).data("id");
                var name = $(this).data("name");
                var email = $(this).data("email");
                var phone = $(this).data("phone");
                var userid = $(this).data("userid");
                var role = $(this).data("role");
                var employment_type = $(this).data("employment_type") || 'Full Time';
                var full_time_salary = $(this).data("full_time_salary") || '';
                var lecture_salary = $(this).data("lecture_salary") || '';

                $('#id').val(id);
                $('#name').val(name);
                $('#email').val(email);
                $('#phone').val(phone);
                $('#userid').val(userid);
                $('#role').val(role);
                $('#edit_employment_type').val(employment_type);
                $('#full_time_salary').val(full_time_salary);
                $('#lecture_salary').val(lecture_salary);

                var memberData = window.staffMap[id] || {};
                var staffAcademic = getStaffAcademic(id, email, phone, name);
                var memberGroup = memberData.staff_group || (staffAcademic ? staffAcademic.group : "") || $(this).data("staff_group") || "";
                var memberStd = memberData.standard || (staffAcademic ? staffAcademic.standard : "") || $(this).data("standard") || "";

                $("#edit_staff_group").val(memberGroup);
                populateStandardDropdown("#edit_standard", memberGroup, memberStd);
                $("#edit_standard").val(memberStd);

                // Populate Module Permissions from cached staff data
                var memberData = window.staffMap[id] || {};
                activeModuleList.forEach(function(m) {
                    var isChecked = (memberData[m] == '1' || memberData[m] == 1);
                    $('#edit_perm_' + m).prop('checked', isChecked);
                });

                if(employment_type === 'Full Time') {
                    $('#edit_full_time_box').show();
                    $('#edit_lecture_box').hide();
                } else {
                    $('#edit_full_time_box').hide();
                    $('#edit_lecture_box').show();
                }

                $("#edit_memeber_modal").modal("show");
            });
             
            $(document).on("click", ".delete_member", function() {
                var id = $(this).data("id");
                $('#delete_id').val(id);
                $("#delete_modal").modal("show");
            });

            $('.StatusSwitch').change(function() {
                var isChecked = $(this).is(':checked');
                var switchLabel = this.value;
                var checkedVal = isChecked ? 1 : 0;
                
                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });
                $.ajax({
                    type: 'post',
                    url: "{{url('teacher/status')}}",
                    data: {status: checkedVal, id: switchLabel},
                    success: function(data){
                        swal("Status Updated Successfully!", "", "success");
                        customsearch('');
                    }
                });
            });
        },
        error: function(errResponse) {}
    });
}

$(".add_member").click(function() {
    var member_teacher_limit = parseInt($('#member_teacher_limit').val()) || 30;
    if (member_teacher_limit < 30) {
        member_teacher_limit = 30;
    }
    var current_member_limit = parseInt($('#current_member').val()) || 0;
     
    if (current_member_limit >= member_teacher_limit) {
        swal("Maximum Limit Reached", "You have reached your staff addition limit of " + member_teacher_limit + ". Contact our team.", "error");
    } else {
        $('.add-perm-check').prop('checked', true);
        $("#add_memeber_modal").modal("show");
    }
});

$('#add_member_from').submit(function(e) {
    $("#add_member_button").prop('disabled', true);
    e.preventDefault();

    var addedName = $(this).find('input[name="name"]').val();
    var addedEmail = $(this).find('input[name="email"]').val();
    var addedPhone = $(this).find('input[name="phone"]').val();
    var addedGroup = $("#add_staff_group").val();
    var addedStd = $("#add_standard").val();

    // Persist to sync store
    saveStaffAcademic("", addedEmail, addedPhone, addedName, addedGroup, addedStd);

    var formData = new FormData(this);
    if (addedGroup) formData.set('staff_group', addedGroup);
    if (addedStd) formData.set('standard', addedStd);

    $.ajax({
        type: "POST",
        url: "{{url('add_admin_teacher')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
            if(data.success == 1){
                $("#add_memeber_modal").modal("hide");
                swal("Good job!", "Staff Added Successfully", "success");
                customsearch('');
                $('#add_member_from')[0].reset();
                $('.add-perm-check').prop('checked', true);
                $('#add_full_time_box').show();
                $('#add_lecture_box').hide();
                $("#add_member_button").prop('disabled', false);
            } else if(data.success == 2){
                $("#add_member_button").prop('disabled', false);
                swal("Email Already Registered", "", "error");
            } else {
                $("#add_member_button").prop('disabled', false);
            }
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "Member not added", "error");
            $("#add_member_button").prop('disabled', false);
        }
    });
});

$('#edit_member_from').submit(function(e) {
    e.preventDefault();

    var editId = $("#id").val();
    var editName = $("#name").val();
    var editEmail = $("#email").val();
    var editPhone = $("#phone").val();
    var editGroup = $("#edit_staff_group").val();
    var editStd = $("#edit_standard").val();

    // Persist to sync store
    saveStaffAcademic(editId, editEmail, editPhone, editName, editGroup, editStd);

    var formData = new FormData(this);
    if (editGroup) formData.set('staff_group', editGroup);
    if (editStd) formData.set('standard', editStd);

    $.ajax({
        type: "POST",
        url: "{{url('edit_teacher')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
            $("#edit_memeber_modal").modal("hide");
            swal("Good job!", "Details Updated Successfully", "success");
            customsearch('');
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "Details not updated", "error");
        }
    });
});

$('#password_form').submit(function(e) {
    e.preventDefault();

    var editId = $("#id").val();
    var editName = $("#name").val();
    var editEmail = $("#email").val();
    var editPhone = $("#phone").val();
    var editGroup = $("#edit_staff_group").val();
    var editStd = $("#edit_standard").val();

    // Persist to sync store
    saveStaffAcademic(editId, editEmail, editPhone, editName, editGroup, editStd);

    var formData = new FormData(this);
    if (editGroup) formData.set('staff_group', editGroup);
    if (editStd) formData.set('standard', editStd);

    $.ajax({
        type: "POST",
        url: "{{url('change_teacher_password')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
            $("#change_password_modal").modal("hide");
            swal("Good job!", "Password Updated Successfully", "success");
            customsearch('');
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "Password not updated", "error");
        }
    });
});

$('#delete_form').submit(function(e) {
    e.preventDefault();

    var editId = $("#id").val();
    var editName = $("#name").val();
    var editEmail = $("#email").val();
    var editPhone = $("#phone").val();
    var editGroup = $("#edit_staff_group").val();
    var editStd = $("#edit_standard").val();

    // Persist to sync store
    saveStaffAcademic(editId, editEmail, editPhone, editName, editGroup, editStd);

    var formData = new FormData(this);
    if (editGroup) formData.set('staff_group', editGroup);
    if (editStd) formData.set('standard', editStd);

    $.ajax({
        type: "POST",
        url: "{{url('delete_teacher')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(data) {
            $("#delete_modal").modal("hide");
            swal("Good job!", "Member Deleted Successfully", "success");
            customsearch('');
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "", "error");
        }
    });
});

document.getElementById("showPassword").addEventListener("change", function() {
    var passwordInput = document.getElementById("password");
    if (this.checked) {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
});
</script>        

@endsection
@endforeach
@else
<script>
window.location = "{{ url('admin/login')}}";
</script>
@endif