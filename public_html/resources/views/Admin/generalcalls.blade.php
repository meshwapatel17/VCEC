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

// Classes and Sections for Absent Calling
$student_classes = DB::table('app_program_student_class')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy('class_name', 'asc')
    ->get();

$secCol = \Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section')
    ? 'section'
    : (\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section_name') ? 'section_name' : 'id');

$student_sections = DB::table('app_program_student_section')
    ->where('affiliate_id', $adminlogin->id)
    ->orderBy($secCol, 'asc')
    ->get();

// Students list for quick lookup & autofill
$studentCols = ['id', 'name'];
if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_enquiries', 'phone')) {
    $studentCols[] = 'phone';
}
if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_enquiries', 'standard')) {
    $studentCols[] = 'standard';
}
if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_enquiries', 'section')) {
    $studentCols[] = 'section';
}

$students_list = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where(function($q) {
        $q->where('is_admission', 1)->orWhere('is_admission', '1');
    })
    ->where(function($q) {
        $q->where('delete_status', 0)->orWhereNull('delete_status');
    })
    ->select($studentCols)
    ->orderBy('name', 'asc')
    ->get();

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
.criteria-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
}
.class-text-black,
.section-text-black,
#myTable_enq td.class-text-black,
#myTable_enq td.section-text-black,
#myTable_enq th.class-text-black,
#myTable_enq th.section-text-black {
    color: #000000 !important;
    font-weight: 600 !important;
}
</style>

<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$adminlogin->id ?? ''}}">

<div class="layout-page">
    <div class="content-wrapper">
        <div class="container flex-grow-1 container-p-y">
            <section class="main">
                <div class="card shadow mb-4">
                    <!-- Select Criteria Card -->
                    <div class="col-lg-12 p-4 mb-0" style="border-bottom:1px solid #ebebeb;">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-bold mb-0 text-primary d-flex align-items-center gap-2">
                                <i class="bx bx-filter-alt fs-4"></i> Select Criteria
                            </h5>
                        </div>
                        <div class="row g-3">
                            <!-- Standard Filter -->
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold">Standard</label>
                                <select class="form-select shadow-none" id="filter_standard">
                                    <option value="">All Standards</option>
                                    @foreach($student_classes as $cls)
                                        <option value="{{$cls->class_name}}">{{$cls->class_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Section Filter -->
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold">Section</label>
                                <select class="form-select shadow-none" id="filter_section">
                                    <option value="">All Sections</option>
                                    @foreach($student_sections as $sec)
                                        @php $secVal = $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? ('Section ' . $sec->id); @endphp
                                        <option value="{{$secVal}}">{{$secVal}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- From Date -->
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold">From Date</label>
                                <input type="date" class="form-control shadow-none" id="enquiryFromDate" />
                            </div>

                            <!-- To Date -->
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold">To Date</label>
                                <input type="date" class="form-control shadow-none" id="enquiryToDate" />
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2 mt-2">
                                    <button class="btn btn-primary px-4" id="searchButton">
                                        <i class="bx bx-search me-1"></i> Search
                                    </button>
                                    <button class="btn btn-outline-danger px-4" id="resetButton">
                                        <i class="bx bx-reset me-1"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Header & Add Button -->
                    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <h3 class="mb-0">
                            <b style="font-size:18px;">Absent Calling (<span id="total_inq">0</span>)</b>
                        </h3>
                        <div>
                            @if(!empty($plan))
                                @if(($plan->package) == 'Premium' || ($plan->package) == 'Free Trial')
                                    <a href="javascript:void(0);" class="btn btn-primary btn-sm add_calls">
                                        <i class="bx bx-plus-circle me-1"></i> Add Absent Calling
                                    </a> 
                                @else
                                    <a href="javascript:void(0);" class="btn btn-primary btn-sm all_plan_modal">
                                        <i class="bx bx-plus-circle me-1"></i> Add Absent Calling
                                    </a>
                                @endif
                            @else
                                <a href="javascript:void(0);" class="btn btn-primary btn-sm all_plan_modal">
                                    <i class="bx bx-plus-circle me-1"></i> Add Absent Calling
                                </a> 
                            @endif
                        </div>
                    </div>

                    <!-- Table & Export -->
                    <div class="card-body">
                        <div class="row d-flex align-items-center mb-3">
                            <div class="col-lg-8">
                                <input type="text" class="form-control search_data" placeholder="Search by student, phone, call from, remarks..." />  
                            </div>
                            <div class="col-lg-4 text-lg-end text-start mt-2 mt-lg-0">
                                <a href="javascript:void(0);" class="me-2" id="exportButtonExcel" title="Export to Excel">
                                    <img width="32" height="32" src="https://img.icons8.com/color/32/export-excel.png" alt="ms-excel"/>
                                </a>
                                <a href="javascript:void(0);" id="exportButtonPdf" title="Export to PDF">
                                    <img width="32" height="32" src="https://img.icons8.com/color/32/export-pdf.png" alt="pdf"/>
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle" id="myTable_enq" style="width:100%;" cellspacing="0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                        <th>Action</th>
                                        <th style="white-space: pre !important;">Date</th>
                                        <th class="class-text-black" style="white-space: pre !important; color: #000000 !important; font-weight: 600;">Standard</th>
                                        <th class="section-text-black" style="white-space: pre !important; color: #000000 !important; font-weight: 600;">Section</th>
                                        <th style="white-space: pre !important;">Student Name</th>
                                        <th style="white-space: pre !important;">Phone Number</th>
                                        <th style="white-space: pre !important;">Call From</th>
                                        <th style="white-space: pre !important;">Talk With</th>
                                        <th>Duration</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dynamic rows loaded via AJAX -->
                                </tbody>
                            </table>
                            
                            <nav class="mt-3">
                                <ul id="pagination" class="pagination justify-content-center">
                                    <!-- Pagination links populated via AJAX -->
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- ADD ABSENT CALLING MODAL                   -->
<!-- ========================================== -->
<div class="modal fade" id="calls_modal" tabindex="-1" aria-labelledby="callsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2" id="callsModalLabel">
                    <i class="bx bx-phone-call"></i> Add Absent Calling
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="post" id="calls_form">
                    @csrf
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row g-3">
                        <!-- Standard -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Standard</label>
                            <select class="form-select" name="standard" id="add_standard">
                                <option value="">Select Standard</option>
                                @foreach($student_classes as $cls)
                                    <option value="{{$cls->class_name}}">{{$cls->class_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Section -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Section</label>
                            <select class="form-select" name="section" id="add_section">
                                <option value="">Select Section</option>
                                @foreach($student_sections as $sec)
                                    @php $secVal = $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? ('Section ' . $sec->id); @endphp
                                    <option value="{{$secVal}}">{{$secVal}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date</label>
                            <input class="form-control" type="date" name="date" id="add_date" value="{{ date('Y-m-d') }}" />
                        </div>

                        <!-- Call From -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Call From</label>
                            <input class="form-control" type="text" name="call_from" id="add_call_from" placeholder="e.g. Teacher / Admin Name" value="{{ $adminlogin->business_name ?? $adminlogin->name ?? '' }}" />
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Student Name</label>
                            <select class="form-select" name="student_name" id="add_student_name">
                                <option value="">Select Student</option>
                            </select>
                            <small class="text-muted">Filtered by selected Standard & Section</small>
                        </div>

                        <!-- Talk With -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Talk With</label>
                            <select class="form-select" name="talk_with" id="add_talk_with">
                                <option value="Father">Father</option>
                                <option value="Mother">Mother</option>
                                <option value="Guardian">Guardian</option>
                                <option value="Student">Student</option>
                                <option value="Relative">Relative</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input class="form-control" type="text" name="phone" id="add_phone" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" placeholder="Phone Number" />
                        </div>

                        <!-- Duration -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Duration</label>
                            <input class="form-control" type="text" name="duration" id="add_duration" placeholder="e.g. 1 min 20 sec" />
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea name="remarks" id="add_remarks" class="form-control" rows="3" placeholder="Reason for absence, parent discussion notes..."></textarea>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4" id="btn_contact">
                            <span class="spinner-border spinner-border-sm me-1" style="display:none;" role="status" aria-hidden="true"></span>
                            Save Absent Calling
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- EDIT ABSENT CALLING MODAL                  -->
<!-- ========================================== -->
<div class="modal fade" id="edit_calls_modal" tabindex="-1" aria-labelledby="editCallsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white fw-bold d-flex align-items-center gap-2" id="editCallsModalLabel">
                    <i class="bx bx-edit"></i> Edit Absent Calling
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="post" id="edit_calls_form">
                    @csrf
                    <input type="hidden" name="id" id="edit_id" value="">
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id ?? ''}}">
                    <div class="row g-3">
                        <!-- Standard -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Standard</label>
                            <select class="form-select" name="standard" id="edit_standard">
                                <option value="">Select Standard</option>
                                @foreach($student_classes as $cls)
                                    <option value="{{$cls->class_name}}">{{$cls->class_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Section -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Section</label>
                            <select class="form-select" name="section" id="edit_section">
                                <option value="">Select Section</option>
                                @foreach($student_sections as $sec)
                                    @php $secVal = $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? ('Section ' . $sec->id); @endphp
                                    <option value="{{$secVal}}">{{$secVal}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date</label>
                            <input class="form-control" type="date" name="date" id="edit_date" />
                        </div>

                        <!-- Call From -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Call From</label>
                            <input class="form-control" type="text" name="call_from" id="edit_call_from" placeholder="e.g. Teacher / Admin Name" />
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Student Name</label>
                            <select class="form-select" name="student_name" id="edit_student_name">
                                <option value="">Select Student</option>
                            </select>
                        </div>

                        <!-- Talk With -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Talk With</label>
                            <select class="form-select" name="talk_with" id="edit_talk_with">
                                <option value="Father">Father</option>
                                <option value="Mother">Mother</option>
                                <option value="Guardian">Guardian</option>
                                <option value="Student">Student</option>
                                <option value="Relative">Relative</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input class="form-control" type="text" name="phone" id="edit_phone" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength="10" placeholder="Phone Number" />
                        </div>

                        <!-- Duration -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Duration</label>
                            <input class="form-control" type="text" name="duration" id="edit_duration" placeholder="e.g. 1 min 20 sec" />
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea name="remarks" id="edit_remarks" class="form-control" rows="3" placeholder="Reason for absence, parent discussion notes..."></textarea>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4" id="btn_edit_contact">
                            <span class="spinner-border spinner-border-sm me-1" style="display:none;" role="status" aria-hidden="true"></span>
                            Update Absent Calling
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- DELETE MODAL                               -->
<!-- ========================================== -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="cancelModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="deleteModalLabel">Delete Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="delete_yes">
                <div class="modal-body text-center p-4">
                    @csrf
                    <input type="hidden" name="deleted_id" id="deleted_id" value="" />
                    <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}" />
                    <i class="bx bx-trash text-danger" style="font-size: 48px;"></i>
                    <p class="mt-3 mb-0" style="color:black;font-weight:500;font-size:16px;">Are you sure you want to delete this record?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4" id="remove">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
if (typeof jQuery === 'undefined') {
    document.write('<script src="https://code.jquery.com/jquery-3.6.0.min.js"><\/script>');
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" integrity="sha512-r22gChDnGvBylk90+2e/ycr3RVrDi8DIOkIGNhJlKfuyQM4tIRAI062MaV8sfjQKYVGjOBaZBOA87z+IhZE9DA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>

<script>
window.absentCallingRecords = window.absentCallingRecords || {};

function openModalSafe(modalId) {
    var modalEl = document.getElementById(modalId);
    if (!modalEl) return;
    try {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var inst = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
            inst.show();
            return;
        }
    } catch (e) {}

    try {
        if (typeof $ !== 'undefined' && $.fn && typeof $.fn.modal === 'function') {
            $('#' + modalId).modal('show');
            return;
        }
    } catch (e) {}

    modalEl.classList.add('show');
    modalEl.style.display = 'block';
    modalEl.setAttribute('aria-modal', 'true');
    modalEl.removeAttribute('aria-hidden');
    if (!document.querySelector('.modal-backdrop')) {
        var backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        document.body.appendChild(backdrop);
    }
}

function closeModalSafe(modalId) {
    var modalEl = document.getElementById(modalId);
    if (!modalEl) return;
    try {
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            var inst = bootstrap.Modal.getInstance(modalEl);
            if (inst) inst.hide();
        }
    } catch (e) {}

    try {
        if (typeof $ !== 'undefined' && $.fn && typeof $.fn.modal === 'function') {
            $('#' + modalId).modal('hide');
        }
    } catch (e) {}

    modalEl.classList.remove('show');
    modalEl.style.display = 'none';
    modalEl.setAttribute('aria-hidden', 'true');
    modalEl.removeAttribute('aria-modal');
    var backdrop = document.querySelector('.modal-backdrop');
    if (backdrop) backdrop.remove();
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('padding-right');
    document.body.style.removeProperty('overflow');
}

function showNotify(title, text, icon) {
    if (typeof Swal !== 'undefined' && typeof Swal.fire === 'function') {
        Swal.fire({ title: title, text: text, icon: icon });
    } else if (typeof swal === 'function') {
        swal(title, text || '', icon || 'info');
    } else {
        alert(title + (text ? "\n" + text : ''));
    }
}
let plan = $('#plan').val();
const { jsPDF } = window.jspdf;
let currentPage = 1;
let fromDate = '';
let toDate = '';
let filterStandard = '';
let filterSection = '';
let searchKeyword = '';

function escapeHtml(text) {
    if (!text) return '';
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

$(document).ready(function() {
    // Search input typing
    $('.search_data').on('keyup', function() {
        searchKeyword = $(this).val();
        currentPage = 1;
        view_generalcalls_api(currentPage, searchKeyword, fromDate, toDate, filterStandard, filterSection);
    });

    // Search button
    $('#searchButton').on('click', function() {
        filterStandard = $('#filter_standard').val() || '';
        filterSection = $('#filter_section').val() || '';
        fromDate = $('#enquiryFromDate').val() || '';
        toDate = $('#enquiryToDate').val() || '';
        searchKeyword = $('.search_data').val() || '';
        currentPage = 1;

        view_generalcalls_api(currentPage, searchKeyword, fromDate, toDate, filterStandard, filterSection);
    });
    
    // Reset button
    $('#resetButton').on('click', function() {
        $('#filter_standard').val('');
        $('#filter_section').val('');
        $('#enquiryFromDate').val('');
        $('#enquiryToDate').val('');
        $('.search_data').val('');

        filterStandard = '';
        filterSection = '';
        fromDate = '';
        toDate = '';
        searchKeyword = '';

        view_generalcalls_api(1);
    });

    var classesList = @json($student_classes);
    var sectionsList = @json($student_sections);
    var allStudents = @json($students_list);

    function populateCallStudentDropdown(selectSelector, selectedStd, selectedSec, currentVal) {
        var $select = $(selectSelector);
        $select.empty();
        $select.append('<option value="">Select Student</option>');

        var classMatches = [];
        if (selectedStd && String(selectedStd).trim() !== '') {
            var selNorm = String(selectedStd).trim().toLowerCase();
            classMatches.push(selNorm);
            $.each(classesList, function(i, c) {
                if (String(c.class_name).trim().toLowerCase() === selNorm || String(c.id) === selNorm) {
                    classMatches.push(String(c.id));
                    classMatches.push(String(c.class_name).trim().toLowerCase());
                }
            });
        }

        var sectionMatches = [];
        if (selectedSec && String(selectedSec).trim() !== '') {
            var secNorm = String(selectedSec).trim().toLowerCase();
            sectionMatches.push(secNorm);
            $.each(sectionsList, function(i, s) {
                var sName = (s.section || s.section_name || s.category || s.name || '').trim().toLowerCase();
                if (sName === secNorm || String(s.id) === secNorm) {
                    sectionMatches.push(String(s.id));
                    if (sName) sectionMatches.push(sName);
                }
            });
        }

        var hasCurrentVal = false;

        $.each(allStudents, function(i, st) {
            var matchClass = true;
            if (classMatches.length > 0) {
                var stStdNorm = st.standard ? String(st.standard).trim().toLowerCase() : '';
                var stStdRaw = st.standard ? String(st.standard).trim() : '';
                matchClass = (classMatches.indexOf(stStdNorm) !== -1 || classMatches.indexOf(stStdRaw) !== -1);
            }

            var matchSec = true;
            if (sectionMatches.length > 0) {
                var stSecNorm = st.section ? String(st.section).trim().toLowerCase() : '';
                var stSecRaw = st.section ? String(st.section).trim() : '';
                matchSec = (sectionMatches.indexOf(stSecNorm) !== -1 || sectionMatches.indexOf(stSecRaw) !== -1);
            }

            if (matchClass && matchSec) {
                var isSelected = (currentVal && String(currentVal).trim().toLowerCase() === String(st.name).trim().toLowerCase());
                if (isSelected) hasCurrentVal = true;

                var extra = '';
                if (st.standard || st.section) {
                    extra = ' (' + (st.standard || '') + (st.standard && st.section ? ' - ' : '') + (st.section || '') + ')';
                }

                var opt = $('<option></option>')
                    .val(st.name)
                    .text(st.name + extra)
                    .attr('data-standard', st.standard || '')
                    .attr('data-section', st.section || '')
                    .attr('data-phone', st.phone || '');

                if (isSelected) {
                    opt.prop('selected', true);
                }
                $select.append(opt);
            }
        });

        if (currentVal && !hasCurrentVal && String(currentVal).trim() !== '') {
            $select.append($('<option selected></option>').val(currentVal).text(currentVal));
        }
    }

    // Standard / Section change in Add Modal updates student dropdown
    $('#add_standard, #add_section').on('change', function() {
        var std = $('#add_standard').val();
        var sec = $('#add_section').val();
        var currentStudent = $('#add_student_name').val();
        populateCallStudentDropdown('#add_student_name', std, sec, currentStudent);
    });

    // Selecting student in Add Modal autofills phone, and standard/section if empty
    $('#add_student_name').on('change', function() {
        var studentName = $(this).val();
        if (!studentName) return;
        var found = allStudents.find(function(s) { 
            return String(s.name).trim().toLowerCase() === String(studentName).trim().toLowerCase(); 
        });
        if (found) {
            if (found.phone) $('#add_phone').val(found.phone);
            if (!$('#add_standard').val() && found.standard) {
                var matchedCls = classesList.find(function(c) {
                    return String(c.id) === String(found.standard) || String(c.class_name).trim().toLowerCase() === String(found.standard).trim().toLowerCase();
                });
                if (matchedCls) {
                    $('#add_standard').val(matchedCls.class_name);
                } else {
                    $('#add_standard').val(found.standard);
                }
            }
            if (!$('#add_section').val() && found.section) {
                var matchedSec = sectionsList.find(function(s) {
                    var sName = s.section || s.section_name || s.category || s.name || '';
                    return String(s.id) === String(found.section) || String(sName).trim().toLowerCase() === String(found.section).trim().toLowerCase();
                });
                if (matchedSec) {
                    var secVal = matchedSec.section || matchedSec.section_name || matchedSec.category || matchedSec.name;
                    $('#add_section').val(secVal);
                } else {
                    $('#add_section').val(found.section);
                }
            }
        }
    });

    // Standard / Section change in Edit Modal updates student dropdown
    $('#edit_standard, #edit_section').on('change', function() {
        var std = $('#edit_standard').val();
        var sec = $('#edit_section').val();
        var currentStudent = $('#edit_student_name').val();
        populateCallStudentDropdown('#edit_student_name', std, sec, currentStudent);
    });

    // Selecting student in Edit Modal autofills phone, and standard/section if empty
    $('#edit_student_name').on('change', function() {
        var studentName = $(this).val();
        if (!studentName) return;
        var found = allStudents.find(function(s) { 
            return String(s.name).trim().toLowerCase() === String(studentName).trim().toLowerCase(); 
        });
        if (found) {
            if (found.phone) $('#edit_phone').val(found.phone);
            if (!$('#edit_standard').val() && found.standard) {
                var matchedCls = classesList.find(function(c) {
                    return String(c.id) === String(found.standard) || String(c.class_name).trim().toLowerCase() === String(found.standard).trim().toLowerCase();
                });
                if (matchedCls) {
                    $('#edit_standard').val(matchedCls.class_name);
                }
            }
            if (!$('#edit_section').val() && found.section) {
                var matchedSec = sectionsList.find(function(s) {
                    var sName = s.section || s.section_name || s.category || s.name || '';
                    return String(s.id) === String(found.section) || String(sName).trim().toLowerCase() === String(found.section).trim().toLowerCase();
                });
                if (matchedSec) {
                    var secVal = matchedSec.section || matchedSec.section_name || matchedSec.category || matchedSec.name;
                    $('#edit_section').val(secVal);
                }
            }
        }
    });

    // When Add Modal opens, initialize student dropdown
    $('[data-bs-target="#calls_modal"]').on('click', function() {
        populateCallStudentDropdown('#add_student_name', '', '', '');
    });

    // Initial load
    view_generalcalls_api();
});

function view_generalcalls_api(page = 1, search = '', fromD = '', toD = '', std = '', sec = '') {
    let affiliate_id = $("#affiliate_id").val();
    let search_data = search || $(".search_data").val() || '';

    $.ajax({
        url: "{{ url('partner/view_generalcalls_api') }}",
        type: 'POST',
        data: {
            affiliate_id: affiliate_id,
            search: search_data,
            page: page,
            from_date: fromD || fromDate,
            to_date: toD || toDate,
            standard: std || filterStandard,
            section: sec || filterSection
        },
        success: function(response) {
            let tbody = $('#myTable_enq tbody');
            let pagination = $('#pagination');
            let result = response.data || [];
            
            $('#total_inq').text(response.total || 0);
            tbody.empty();
            pagination.empty();

            if (result.length === 0) {
                tbody.append(`
                    <tr>
                        <td colspan="11" class="text-center py-4 text-muted">
                            <i class="bx bx-info-circle me-1"></i> No absent calling records found.
                        </td>
                    </tr>
                `);
                return;
            }

            result.forEach(function(data, index) {
                window.absentCallingRecords[data.id] = data;

                let studentName = data.student_name || data.name || '-';
                let standardVal = data.standard || '-';
                let sectionVal = data.section || '-';
                let callFromVal = data.call_from || '-';
                let talkWithVal = data.talk_with || '-';
                let durationVal = data.duration || '-';
                let remarksVal = data.remarks || data.description || data.note || '-';
                let dateVal = data.date || '-';
                let phoneVal = data.phone || '-';

                tbody.append(`
                    <tr>
                        <td>${index + 1 + (response.current_page - 1) * response.per_page}</td>
                        <td class="d-flex align-items-center" style="gap:6px;">
                            <a href="javascript:void(0);" 
                                data-id="${data.id}" 
                                data-student_name="${escapeHtml(studentName !== '-' ? studentName : '')}" 
                                data-phone="${escapeHtml(data.phone || '')}" 
                                data-date="${escapeHtml(data.date || '')}"
                                data-standard="${escapeHtml(data.standard || '')}"
                                data-section="${escapeHtml(data.section || '')}"
                                data-call_from="${escapeHtml(data.call_from || '')}"
                                data-talk_with="${escapeHtml(data.talk_with || '')}"
                                data-duration="${escapeHtml(data.duration || '')}"
                                data-remarks="${escapeHtml(remarksVal !== '-' ? remarksVal : '')}" 
                                class="edit btn btn-sm btn-icon btn-label-primary" title="Edit">
                                <img width="18" height="18" src="https://img.icons8.com/ios-glyphs/20/edit--v1.png" alt="edit"/>
                            </a>
                            <a href="javascript:void(0);" data-id="${data.id}" class="delete btn btn-sm btn-icon btn-label-danger" title="Delete">
                                <img width="18" height="18" src="https://img.icons8.com/fluency-systems-regular/20/filled-trash.png" alt="delete"/>
                            </a>
                        </td>
                        <td style="white-space: pre !important;">${dateVal}</td>
                        <td class="class-text-black" style="white-space: pre !important; color: #000000 !important; font-weight: 600;">${standardVal}</td>
                        <td class="section-text-black" style="white-space: pre !important; color: #000000 !important; font-weight: 600;">${sectionVal}</td>
                        <td style="white-space: pre !important; font-weight: 600; color: #334155;">${studentName}</td>
                        <td style="white-space: pre !important;"><a href="tel:${phoneVal}" class="text-primary fw-semibold"><i class="bx bx-phone me-1"></i>${phoneVal}</a></td>
                        <td style="white-space: pre !important;">${callFromVal}</td>
                        <td style="white-space: pre !important;"><span class="badge bg-label-primary">${talkWithVal}</span></td>
                        <td style="white-space: pre !important;">${durationVal}</td>
                        <td style="max-width: 250px; white-space: normal;">${remarksVal}</td>
                    </tr>
                `);
            });

            // Pagination links
            if (response.last_page > 1) {
                for (let i = 1; i <= response.last_page; i++) {
                    pagination.append(`
                        <li class="page-item ${i === response.current_page ? 'active' : ''}">
                            <a class="page-link" href="javascript:void(0);" onclick="view_generalcalls_api(${i}, '${search_data}', '${fromD}', '${toD}', '${std}', '${sec}')">${i}</a>
                        </li>
                    `);
                }
            }
            
            // Edit Click Handler
            $('.edit').off('click').on('click', function(e) {
                let id = $(this).attr("data-id");
                let rec = window.absentCallingRecords[id] || {};

                let student_name = rec.student_name || rec.name || $(this).attr("data-student_name") || '';
                let phone = rec.phone || $(this).attr("data-phone") || '';
                let date = rec.date || $(this).attr("data-date") || '';
                let standard = rec.standard || $(this).attr("data-standard") || '';
                let section = rec.section || $(this).attr("data-section") || '';
                let call_from = rec.call_from || $(this).attr("data-call_from") || '';
                let talk_with = rec.talk_with || $(this).attr("data-talk_with") || 'Father';
                let duration = rec.duration || $(this).attr("data-duration") || '';
                let remarks = rec.remarks || rec.description || rec.note || $(this).attr("data-remarks") || '';

                $('#edit_id').val(id);
                $('#edit_phone').val(phone);
                $('#edit_date').val(date);
                $('#edit_standard').val(standard);
                $('#edit_section').val(section);
                $('#edit_call_from').val(call_from);
                $('#edit_talk_with').val(talk_with);
                $('#edit_duration').val(duration);
                $('#edit_remarks').val(remarks);

                if (typeof populateCallStudentDropdown === 'function') {
                    populateCallStudentDropdown('#edit_student_name', standard, section, student_name);
                }
                $('#edit_student_name').val(student_name);
                
                openModalSafe('edit_calls_modal');
            });

            // Delete Click Handler
            $('.delete').off('click').on('click', function(e) {
                let id = $(this).attr("data-id");
                $('#deleted_id').val(id);
                openModalSafe('deleteModal');
            });
        }
    });
}
    
$('.add_calls').on('click', function(e) {
    $('#calls_form')[0].reset();
    $('#add_date').val(new Date().toISOString().split('T')[0]);
    if (typeof populateCallStudentDropdown === 'function') {
        populateCallStudentDropdown('#add_student_name', '', '', '');
    }
    openModalSafe('calls_modal');
});

// Submit Add Form
$('#calls_form').submit(function(e) {
    e.preventDefault(); 
    $("#btn_contact").prop('disabled', true);
    $("#btn_contact .spinner-border").show();

    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{url('add_calls')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        success: function(data) {
            if (data.success === 'success' || data.success === '1' || data.data) {
                closeModalSafe('calls_modal');
                showNotify("Absent Calling Saved Successfully!", "", "success");
                $('#calls_form')[0].reset();
                view_generalcalls_api();
            } else {
                showNotify("Something Went Wrong!", data.message || "Record could not be saved.", "error");
            }
            $("#btn_contact").prop('disabled', false);
            $("#btn_contact .spinner-border").hide();
        },
        error: function(errResponse) {
            let msg = "Record could not be saved.";
            if (errResponse.responseJSON && errResponse.responseJSON.message) {
                msg = errResponse.responseJSON.message;
            }
            showNotify("Something Went Wrong!", msg, "error");
            $("#btn_contact").prop('disabled', false);
            $("#btn_contact .spinner-border").hide();
        }
    });
}); 

// Submit Edit Form
$('#edit_calls_form').submit(function(e) {
    e.preventDefault(); 
    $("#btn_edit_contact").prop('disabled', true);
    $("#btn_edit_contact .spinner-border").show();

    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{url('edit_calls')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        success: function(data) {
            if (data.success === 'success' || data.success === '1' || data.data) {
                closeModalSafe('edit_calls_modal');
                showNotify("Absent Calling Updated Successfully!", "", "success");
                view_generalcalls_api();
            } else {
                showNotify("Something Went Wrong!", data.message || "Record could not be updated.", "error");
            }
            $("#btn_edit_contact").prop('disabled', false);
            $("#btn_edit_contact .spinner-border").hide();
        },
        error: function(errResponse) {
            let msg = "Record could not be updated.";
            if (errResponse.responseJSON && errResponse.responseJSON.message) {
                msg = errResponse.responseJSON.message;
            }
            showNotify("Something Went Wrong!", msg, "error");
            $("#btn_edit_contact").prop('disabled', false);
            $("#btn_edit_contact .spinner-border").hide();
        }
    });
}); 

// Submit Delete Form
$('#delete_yes').submit(function(e) {
    e.preventDefault(); 
    $("#remove").prop('disabled', true);
    let formData = new FormData(this);

    $.ajax({
        type: "POST",
        url: "{{url('delete_calls')}}",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json', 
        success: function(data) {
            closeModalSafe('deleteModal');
            showNotify("Data Deleted Successfully!", "", "success");
            $("#remove").prop('disabled', false);
            view_generalcalls_api();
        },
        error: function(errResponse) {
            showNotify("Something Went Wrong!", "Data could not be deleted.", "error");
            $("#remove").prop('disabled', false);
        }
    });
});  

$('.all_plan_modal').on('click', function(e) {
    $('#getpremiummodal').modal('show');
});

// Excel Export
$('#exportButtonExcel').on('click', function() {
    let affiliate_id = $('#affiliate_id').val();

    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
            affiliate_id: affiliate_id,
            data_name: "general_calls",
            from_date: fromDate,
            to_date: toDate
        },
        success: function(result) {
            if (result.data) {
                let workbook = XLSX.utils.book_new();
                let cleanedData = result.data.map(function(row) {
                    let cleanedRow = Object.assign({}, row);
                    for (let key in cleanedRow) {
                        if (cleanedRow.hasOwnProperty(key) && typeof cleanedRow[key] === 'string') {
                            cleanedRow[key] = cleanedRow[key].replace(/<a\b[^>]*>(.*?)<\/a>/g, '');
                        }
                    }
                    return cleanedRow;
                });

                let worksheet = XLSX.utils.json_to_sheet(cleanedData);
                XLSX.utils.book_append_sheet(workbook, worksheet, 'Absent Calling');
                let excelData = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
                let blob = new Blob([excelData], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });

                saveAs(blob, 'absent_calling.xlsx');
            }
        }
    });
});

// PDF Export
$('#exportButtonPdf').on('click', function() {
    let affiliate_id = $('#affiliate_id').val();
    
    $.ajax({
        url: "{{url('partner/export_to_excel')}}",
        type: 'GET',
        dataType: 'json',
        data: {
            affiliate_id: affiliate_id,
            data_name: "general_calls",
            from_date: fromDate,
            to_date: toDate
        },
        success: function(result) {
            if (result.data && result.data.length > 0) {
                let doc = new jsPDF('landscape');
                doc.text("Absent Calling Report", 14, 15);
                
                let headers = [["Date", "Standard", "Section", "Student Name", "Phone Number", "Call From", "Talk With", "Duration", "Remarks"]];
                let body = result.data.map(function(row) {
                    return [
                        row.Date || '',
                        row.Standard || '',
                        row.Section || '',
                        row['Student Name'] || '',
                        row['Phone Number'] || row.Phone || '',
                        row['Call From'] || '',
                        row['Talk With'] || '',
                        row.Duration || '',
                        row.Remarks || ''
                    ];
                });

                doc.autoTable({
                    head: headers,
                    body: body,
                    startY: 20,
                    styles: { fontSize: 8 },
                    headStyles: { fillColor: [79, 70, 229] }
                });

                doc.save('absent_calling.pdf');
            } else {
                swal("No data available to export", "", "info");
            }
        }
    });
});
</script>
@endsection
 @endforeach
@else
<script>
window.location = "{{ url('admin/login')}}";
</script>
@endif