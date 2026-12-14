@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php 

$sources = DB::table('app_program_enquiry_source')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('created_at', 'desc')
    ->get();

$enquiry_reason = DB::table('app_program_enquiry_reason')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('created_at', 'desc')
    ->get();
    
$enquiry = DB::table('app_program_enquiries')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->where('is_admission','=','0')
    ->orderBy('id', 'desc')
    ->get();

$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

// Classes and Sections for Absent Calling
$student_classes = DB::table('app_program_student_class')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->orderBy('class_name', 'asc')
    ->get();

$secCol = \Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section')
    ? 'section'
    : (\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section_name') ? 'section_name' : 'id');

$student_sections = DB::table('app_program_student_section')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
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
    ->where('affiliate_id', $teacherlogin->affiliate_id)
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
</style>

<input type="hidden" name="paln" id="plan" value="{{$plan->package ?? ''}}">
<input type="hidden" name="affiliate_id" id="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">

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
                                        <th style="white-space: pre !important;">Standard</th>
                                        <th style="white-space: pre !important;">Section</th>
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
                    <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id ?? ''}}">
                    <div class="row g-3">
                        <!-- Standard -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Standard</label>
                            <select class="form-select" name="standard" id="add_standard">
                                <option value="">Select Standard</option>
                                @foreach($student_classes as $cls)
                                    <option value="{{$cls->class_name}}" data-id="{{$cls->id}}">{{$cls->class_name}}</option>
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
                                    <option value="{{$secVal}}" data-id="{{$sec->id ?? ''}}">{{$secVal}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Student Name</label>
                            <select class="form-select" name="student_name" id="add_student_name">
                                <option value="">Select Student</option>
                            </select>
                            <small class="text-muted">Filtered by selected Standard & Section</small>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" class="form-control" name="phone" id="add_phone" placeholder="Phone Number">
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" class="form-control" name="date" id="add_date" value="{{ date('Y-m-d') }}">
                        </div>

                        <!-- Call From -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Call From</label>
                            <input type="text" class="form-control" name="call_from" id="add_call_from" placeholder="e.g. Class Teacher, Principal, Admin">
                        </div>

                        <!-- Talk With -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Talk With</label>
                            <input type="text" class="form-control" name="talk_with" id="add_talk_with" placeholder="e.g. Father, Mother, Guardian, Student">
                        </div>

                        <!-- Duration -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Duration</label>
                            <input type="text" class="form-control" name="duration" id="add_duration" placeholder="e.g. 2 mins, 45 secs">
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea class="form-control" name="remarks" id="add_remarks" rows="3" placeholder="Enter reason for absence, discussion notes, etc."></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="btn_contact">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true" style="display:none;"></span>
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
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="editCallsModalLabel">
                    <i class="bx bx-edit"></i> Edit Absent Calling
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="post" id="edit_calls_form">
                    @csrf
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-3">
                        <!-- Standard -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Standard</label>
                            <select class="form-select" name="standard" id="edit_standard">
                                <option value="">Select Standard</option>
                                @foreach($student_classes as $cls)
                                    <option value="{{$cls->class_name}}" data-id="{{$cls->id}}">{{$cls->class_name}}</option>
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
                                    <option value="{{$secVal}}" data-id="{{$sec->id ?? ''}}">{{$secVal}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Student Name</label>
                            <select class="form-select" name="student_name" id="edit_student_name">
                                <option value="">Select Student</option>
                            </select>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" class="form-control" name="phone" id="edit_phone" placeholder="Phone Number">
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" class="form-control" name="date" id="edit_date">
                        </div>

                        <!-- Call From -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Call From</label>
                            <input type="text" class="form-control" name="call_from" id="edit_call_from" placeholder="e.g. Class Teacher, Principal, Admin">
                        </div>

                        <!-- Talk With -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Talk With</label>
                            <input type="text" class="form-control" name="talk_with" id="edit_talk_with" placeholder="e.g. Father, Mother, Guardian, Student">
                        </div>

                        <!-- Duration -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Duration</label>
                            <input type="text" class="form-control" name="duration" id="edit_duration" placeholder="e.g. 2 mins, 45 secs">
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea class="form-control" name="remarks" id="edit_remarks" rows="3" placeholder="Enter reason for absence, discussion notes, etc."></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="btn_edit_contact">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true" style="display:none;"></span>
                            Update Absent Calling
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- DELETE CONFIRMATION MODAL                  -->
<!-- ========================================== -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger" id="exampleModalLabel">
                    <i class="bx bx-trash me-1"></i> Delete Absent Calling Record
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bx bx-error-circle text-danger" style="font-size: 4rem;"></i>
                <h5 class="mt-3">Are you sure you want to delete this calling record?</h5>
                <p class="text-muted mb-0">This action cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0 justify-content-center">
                <form method="post" id="delete_yes">
                    @csrf
                    <input type="hidden" name="id" id="delete_id">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4" id="remove">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<script>
let currentPage = 1;
let searchKeyword = '';
let fromDate = '';
let toDate = '';
let filterStandard = '';
let filterSection = '';

// Students autofill dataset
const studentsMap = {
    @foreach($students_list as $st)
        "{{ addslashes($st->name) }}": {
            phone: "{{ $st->phone ?? $st->contact_no ?? $st->father_mobile ?? '' }}",
            standard: "{{ $st->standard ?? '' }}",
            section: "{{ $st->section ?? '' }}"
        },
    @endforeach
};

// Autofill phone, standard, and section on student selection in Add Modal
$('#add_student_name').on('input change', function() {
    let val = $(this).val();
    if (studentsMap[val]) {
        if (studentsMap[val].phone && !$('#add_phone').val()) {
            $('#add_phone').val(studentsMap[val].phone);
        }
        if (studentsMap[val].standard && !$('#add_standard').val()) {
            $('#add_standard').val(studentsMap[val].standard);
        }
        if (studentsMap[val].section && !$('#add_section').val()) {
            $('#add_section').val(studentsMap[val].section);
        }
    }
});

// Autofill for Edit Modal
$('#edit_student_name').on('input change', function() {
    let val = $(this).val();
    if (studentsMap[val]) {
        if (studentsMap[val].phone && !$('#edit_phone').val()) {
            $('#edit_phone').val(studentsMap[val].phone);
        }
        if (studentsMap[val].standard && !$('#edit_standard').val()) {
            $('#edit_standard').val(studentsMap[val].standard);
        }
        if (studentsMap[val].section && !$('#edit_section').val()) {
            $('#edit_section').val(studentsMap[val].section);
        }
    }
});

// Search input debounce
$('.search_data').on('keyup', function() {
    searchKeyword = $(this).val();
    currentPage = 1;
    if (searchKeyword.length >= 2 || searchKeyword.length === 0) {
        view_generalcalls_api(currentPage, searchKeyword, fromDate, toDate, filterStandard, filterSection);
    }
});

// Criteria search button
$('#searchButton').on('click', function() {
    fromDate = $('#enquiryFromDate').val();
    toDate = $('#enquiryToDate').val();
    filterStandard = $('#filter_standard').val() || '';
    filterSection = $('#filter_section').val() || '';
    currentPage = 1;
    view_generalcalls_api(currentPage, searchKeyword, fromDate, toDate, filterStandard, filterSection);
});

// Criteria reset button
$('#resetButton').on('click', function() {
    $('#filter_standard').val('');
    $('#filter_section').val('');
    $('#enquiryFromDate').val('');
    $('#enquiryToDate').val('');
    $('.search_data').val('');
    fromDate = '';
    toDate = '';
    filterStandard = '';
    filterSection = '';
    searchKeyword = '';
    currentPage = 1;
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

    // Open Add Modal
    $('.add_calls').click(function() {
        $('#calls_form')[0].reset();
        $('#add_date').val(new Date().toISOString().slice(0, 10));
        populateCallStudentDropdown('#add_student_name', '', '', '');
        $('#calls_modal').modal('show');
    });

    // Initial load
    $(document).ready(function() {
        view_generalcalls_api();
    });

// Fetch Absent Calling data via AJAX
function view_generalcalls_api(page = 1, search = '', fromD = '', toD = '', std = '', sec = '') {
    let affiliate_id = $('#affiliate_id').val();
    currentPage = page;

    $.ajax({
        url: "{{ url('partner/view_generalcalls_api') }}",
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            affiliate_id: affiliate_id,
            page: page,
            search: search,
            fromDate: fromD,
            toDate: toD,
            standard: std,
            section: sec
        },
        dataType: 'json',
        success: function(response) {
            let data = response.data;
            let rows = '';
            let startIndex = (response.current_page - 1) * response.per_page;

            $('#total_inq').text(response.total || 0);

            if (data && data.length > 0) {
                $.each(data, function(index, item) {
                    let studentName = item.student_name || item.name || '-';
                    let standard = item.standard || '-';
                    let section = item.section || '-';
                    let date = item.date || '-';
                    let callFrom = item.call_from || '-';
                    let talkWith = item.talk_with || '-';
                    let phone = item.phone || '-';
                    let duration = item.duration || '-';
                    let remarks = item.remarks || item.description || item.note || '-';

                    rows += `<tr>
                        <td>${startIndex + index + 1}</td>
                        <td class="text-nowrap">
                            <a href="javascript:void(0);" 
                               class="btn btn-sm btn-outline-primary edit_calls_btn me-1" 
                               title="Edit"
                               data-id="${item.id}"
                               data-standard="${item.standard || ''}"
                               data-section="${item.section || ''}"
                               data-student_name="${studentName !== '-' ? studentName : ''}"
                               data-phone="${item.phone || ''}"
                               data-date="${item.date || ''}"
                               data-call_from="${item.call_from || ''}"
                               data-talk_with="${item.talk_with || ''}"
                               data-duration="${item.duration || ''}"
                               data-remarks="${(item.remarks || item.description || item.note || '').replace(/"/g, '&quot;')}">
                                <i class="bx bx-edit-alt"></i>
                            </a>
                            <a href="javascript:void(0);" 
                               class="btn btn-sm btn-outline-danger delete_calls_btn" 
                               title="Delete"
                               data-id="${item.id}">
                                <i class="bx bx-trash"></i>
                            </a>
                        </td>
                        <td><span class="badge bg-label-info">${date}</span></td>
                        <td><strong>${standard}</strong></td>
                        <td>${section}</td>
                        <td><span class="fw-semibold text-primary">${studentName}</span></td>
                        <td><a href="tel:${phone}" class="text-decoration-none">${phone}</a></td>
                        <td>${callFrom}</td>
                        <td>${talkWith}</td>
                        <td>${duration}</td>
                        <td style="max-width:250px; white-space:normal;">${remarks}</td>
                    </tr>`;
                });
            } else {
                rows = `<tr><td colspan="11" class="text-center py-4 text-muted">
                    <i class="bx bx-info-circle fs-3 d-block mb-1"></i> No Absent Calling records found.
                </td></tr>`;
            }

            $('#myTable_enq tbody').html(rows);

            // Pagination
            let paginationHtml = '';
            let totalPages = response.last_page;
            if (totalPages > 1) {
                let prevDisabled = (response.current_page === 1) ? 'disabled' : '';
                let nextDisabled = (response.current_page === totalPages) ? 'disabled' : '';

                paginationHtml += `<li class="page-item ${prevDisabled}">
                    <a class="page-link" href="javascript:void(0);" onclick="view_generalcalls_api(${response.current_page - 1}, '${search}', '${fromD}', '${toD}', '${std}', '${sec}')">Previous</a>
                </li>`;

                for (let i = 1; i <= totalPages; i++) {
                    if (i === 1 || i === totalPages || (i >= response.current_page - 2 && i <= response.current_page + 2)) {
                        let active = (response.current_page === i) ? 'active' : '';
                        paginationHtml += `<li class="page-item ${active}">
                            <a class="page-link" href="javascript:void(0);" onclick="view_generalcalls_api(${i}, '${search}', '${fromD}', '${toD}', '${std}', '${sec}')">${i}</a>
                        </li>`;
                    } else if (i === response.current_page - 3 || i === response.current_page + 3) {
                        paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    }
                }

                paginationHtml += `<li class="page-item ${nextDisabled}">
                    <a class="page-link" href="javascript:void(0);" onclick="view_generalcalls_api(${response.current_page + 1}, '${search}', '${fromD}', '${toD}', '${std}', '${sec}')">Next</a>
                </li>`;
            }
            $('#pagination').html(paginationHtml);
        },
        error: function(err) {
            console.error("Error loading absent calls:", err);
            $('#myTable_enq tbody').html('<tr><td colspan="11" class="text-center text-danger py-4">Failed to load data.</td></tr>');
        }
    });
}

// Edit Button Handler
$(document).on('click', '.edit_calls_btn', function() {
    let btn = $(this);
    $('#edit_id').val(btn.data('id'));
    $('#edit_standard').val(btn.data('standard'));
    $('#edit_section').val(btn.data('section'));
    $('#edit_student_name').val(btn.data('student_name'));
    $('#edit_phone').val(btn.data('phone'));
    $('#edit_date').val(btn.data('date'));
    $('#edit_call_from').val(btn.data('call_from'));
    $('#edit_talk_with').val(btn.data('talk_with'));
    $('#edit_duration').val(btn.data('duration'));
    $('#edit_remarks').val(btn.data('remarks'));
    populateCallStudentDropdown('#edit_student_name', btn.data('standard'), btn.data('section'), btn.data('student_name'));
    $('#edit_calls_modal').modal('show');
});

// Delete Button Handler
$(document).on('click', '.delete_calls_btn', function() {
    let id = $(this).data('id');
    $('#delete_id').val(id);
    $('#deleteModal').modal('show');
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
            $('#calls_modal').modal('hide');
            swal("Absent Calling Added Successfully!", "", "success");
            $('#calls_form')[0].reset();
            view_generalcalls_api();
            $("#btn_contact").prop('disabled', false);
            $("#btn_contact .spinner-border").hide();
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "Record could not be saved.", "error");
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
            $('#edit_calls_modal').modal('hide');
            swal("Absent Calling Updated Successfully!", "", "success");
            view_generalcalls_api();
            $("#btn_edit_contact").prop('disabled', false);
            $("#btn_edit_contact .spinner-border").hide();
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "Record could not be updated.", "error");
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
            $('#deleteModal').modal('hide');
            swal("Data Deleted Successfully!", "", "success");
            $("#remove").prop('disabled', false);
            view_generalcalls_api();
        },
        error: function(errResponse) {
            swal("Something Went Wrong!", "Data could not be deleted.", "error");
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
window.location = "{{ url('staff/login')}}";
</script>
@endif