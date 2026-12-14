@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php 

$plan = DB::table('app_program_premuim')->where('affiliate_id',$adminlogin->id)->first();

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');
$firstLetter = strtoupper(substr($adminlogin->business_name, 0, 1));

// Classes and Sections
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

// Batches from Batch Management (student_batches and app_program_batches)
$batchNames = collect();

if (\Illuminate\Support\Facades\Schema::hasTable('student_batches')) {
    try {
        $sbQuery = DB::table('student_batches');
        if (\Illuminate\Support\Facades\Schema::hasColumn('student_batches', 'affiliate_id')) {
            $sbQuery->where(function($q) use ($adminlogin) {
                $q->where('affiliate_id', $adminlogin->id)
                  ->orWhere('affiliate_id', (string)$adminlogin->id)
                  ->orWhereNull('affiliate_id');
            });
        }
        $sbNames = $sbQuery->whereNotNull('batch_name')
            ->where('batch_name', '!=', '')
            ->pluck('batch_name');
        $batchNames = $batchNames->merge($sbNames);
    } catch (\Exception $e) {}

    if ($batchNames->isEmpty()) {
        try {
            $allSb = DB::table('student_batches')
                ->whereNotNull('batch_name')
                ->where('batch_name', '!=', '')
                ->pluck('batch_name');
            $batchNames = $batchNames->merge($allSb);
        } catch (\Exception $e) {}
    }
}

if (\Illuminate\Support\Facades\Schema::hasTable('app_program_batches')) {
    try {
        $apbQuery = DB::table('app_program_batches');
        if (\Illuminate\Support\Facades\Schema::hasColumn('app_program_batches', 'affiliate_id')) {
            $apbQuery->where(function($q) use ($adminlogin) {
                $q->where('affiliate_id', $adminlogin->id)
                  ->orWhere('affiliate_id', (string)$adminlogin->id)
                  ->orWhereNull('affiliate_id');
            });
        }
        $apbNames = $apbQuery->whereNotNull('batch_name')
            ->where('batch_name', '!=', '')
            ->pluck('batch_name');
        $batchNames = $batchNames->merge($apbNames);
    } catch (\Exception $e) {}

    try {
        $allApb = DB::table('app_program_batches')
            ->whereNotNull('batch_name')
            ->where('batch_name', '!=', '')
            ->pluck('batch_name');
        $batchNames = $batchNames->merge($allApb);
    } catch (\Exception $e) {}
}

if (\Illuminate\Support\Facades\Schema::hasTable('batches')) {
    try {
        $bCol = \Illuminate\Support\Facades\Schema::hasColumn('batches', 'batch_name') 
            ? 'batch_name' 
            : (\Illuminate\Support\Facades\Schema::hasColumn('batches', 'name') ? 'name' : null);
        if ($bCol) {
            $bNames = DB::table('batches')->whereNotNull($bCol)->where($bCol, '!=', '')->pluck($bCol);
            $batchNames = $batchNames->merge($bNames);
        }
    } catch (\Exception $e) {}
}

$batches = $batchNames->filter(function($val) {
    return !empty($val) && trim($val) !== '';
})->unique()->sort()->values()->map(function($name) {
    return (object)['batch_name' => trim($name)];
});

// Students list for quick lookup & dropdown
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
.badge-time {
    background-color: #e0f2fe;
    color: #0369a1;
    font-weight: 600;
    padding: 4px 8px;
    border-radius: 6px;
    display: inline-block;
}
#libraryTable td.class-text-black,
#libraryTable td.section-text-black,
.class-text-black,
.section-text-black {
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
                            <!-- Class Filter -->
                            <div class="col-lg-2 col-md-4">
                                <label class="form-label fw-semibold">Class</label>
                                <select class="form-select shadow-none" id="filter_class">
                                    <option value="">All Classes</option>
                                    @foreach($student_classes as $cls)
                                        <option value="{{$cls->class_name}}">{{$cls->class_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Section Filter -->
                            <div class="col-lg-2 col-md-4">
                                <label class="form-label fw-semibold">Section</label>
                                <select class="form-select shadow-none" id="filter_section">
                                    <option value="">All Sections</option>
                                    @foreach($student_sections as $sec)
                                        @php $secVal = $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? ('Section ' . $sec->id); @endphp
                                        <option value="{{$secVal}}">{{$secVal}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Batch Filter -->
                            <div class="col-lg-2 col-md-4">
                                <label class="form-label fw-semibold">Batch</label>
                                <select class="form-select shadow-none" id="filter_batch">
                                    <option value="">All Batches</option>
                                    @foreach($batches as $b)
                                        <option value="{{$b->batch_name}}">{{$b->batch_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- From Date -->
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold">From Date</label>
                                <input type="date" class="form-control shadow-none" id="filter_from_date" />
                            </div>

                            <!-- To Date -->
                            <div class="col-lg-3 col-md-6">
                                <label class="form-label fw-semibold">To Date</label>
                                <input type="date" class="form-control shadow-none" id="filter_to_date" />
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
                            <b style="font-size:18px;">Library (<span id="total_inq">0</span>)</b>
                        </h3>
                        <div>
                            @if(!empty($plan))
                                @if(($plan->package) == 'Premium' || ($plan->package) == 'Free Trial')
                                    <a href="javascript:void(0);" class="btn btn-primary btn-sm add_library_btn">
                                        <i class="bx bx-plus-circle me-1"></i> Add Library Entry
                                    </a> 
                                @else
                                    <a href="javascript:void(0);" class="btn btn-primary btn-sm all_plan_modal">
                                        <i class="bx bx-plus-circle me-1"></i> Add Library Entry
                                    </a>
                                @endif
                            @else
                                <a href="javascript:void(0);" class="btn btn-primary btn-sm all_plan_modal">
                                    <i class="bx bx-plus-circle me-1"></i> Add Library Entry
                                </a> 
                            @endif
                        </div>
                    </div>

                    <!-- Table & Export -->
                    <div class="card-body">
                        <div class="row d-flex align-items-center mb-3">
                            <div class="col-lg-8">
                                <input type="text" class="form-control search_data" placeholder="Search by student, class, section, batch, remarks..." />  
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
                            <table class="table table-bordered table-hover align-middle" id="libraryTable" style="width:100%;" cellspacing="0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="white-space: pre !important;">Sr no.</th>
                                        <th>Action</th>
                                        <th style="white-space: pre !important; color: #000000 !important;">Class</th>
                                        <th style="white-space: pre !important; color: #000000 !important;">Section</th>
                                        <th style="white-space: pre !important;">Batch</th>
                                        <th style="white-space: pre !important;">Student Name</th>
                                        <th style="white-space: pre !important;">Date</th>
                                        <th style="white-space: pre !important;">In Time</th>
                                        <th style="white-space: pre !important;">Out Time</th>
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

<!-- Add Library Entry Modal -->
<div class="modal fade" id="addLibraryModal" tabindex="-1" aria-labelledby="addLibraryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="addLibraryModalLabel"><i class="bx bx-book-reader me-2"></i>Add Library Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addLibraryForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Class -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Class</label>
                            <select class="form-select" name="class" id="add_class">
                                <option value="">Select Class</option>
                                @foreach($student_classes as $cls)
                                    <option value="{{$cls->class_name}}" data-id="{{$cls->id}}">{{$cls->class_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Section -->
                        <div class="col-md-3">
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
                            <small class="text-muted">Shows students matching selected Class & Section</small>
                        </div>

                        <!-- Batch -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Batch</label>
                            <select class="form-select" name="batch" id="add_batch">
                                <option value="">Select Batch</option>
                                @foreach($batches as $b)
                                    <option value="{{$b->batch_name}}">{{$b->batch_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" class="form-control" name="date" id="add_date" value="{{ date('Y-m-d') }}" />
                        </div>

                            <!-- In Time -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">In Time</label>
                                <input type="time" class="form-control" name="intime" id="add_intime" value="{{ date('H:i') }}" />
                            </div>

                        <!-- Out Time -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Out Time</label>
                            <input type="time" class="form-control" name="outtime" id="add_outtime" />
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea class="form-control" name="remarks" id="add_remarks" rows="2" placeholder="Enter remarks or books referenced..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4" id="submitAddLibrary">
                        <i class="bx bx-check me-1"></i> Save Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Library Entry Modal -->
<div class="modal fade" id="editLibraryModal" tabindex="-1" aria-labelledby="editLibraryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="editLibraryModalLabel"><i class="bx bx-edit me-2"></i>Edit Library Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editLibraryForm">
                @csrf
                <input type="hidden" name="id" id="edit_id" />
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Class -->
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Class</label>
                            <select class="form-select" name="class" id="edit_class">
                                <option value="">Select Class</option>
                                @foreach($student_classes as $cls)
                                    <option value="{{$cls->class_name}}" data-id="{{$cls->id}}">{{$cls->class_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Section -->
                        <div class="col-md-3">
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

                        <!-- Batch -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Batch</label>
                            <select class="form-select" name="batch" id="edit_batch">
                                <option value="">Select Batch</option>
                                @foreach($batches as $b)
                                    <option value="{{$b->batch_name}}">{{$b->batch_name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" class="form-control" name="date" id="edit_date" />
                        </div>

                        <!-- In Time -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">In Time</label>
                            <input type="time" class="form-control" name="intime" id="edit_intime" />
                        </div>

                        <!-- Out Time -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Out Time</label>
                            <input type="time" class="form-control" name="outtime" id="edit_outtime" />
                        </div>

                        <!-- Remarks -->
                        <div class="col-12">
                            <label class="form-label fw-semibold">Remarks</label>
                            <textarea class="form-control" name="remarks" id="edit_remarks" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning px-4" id="submitEditLibrary">
                        <i class="bx bx-check me-1"></i> Update Entry
                    </button>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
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
            if (inst) { inst.hide(); return; }
        }
    } catch (e) {}

    try {
        if (typeof $ !== 'undefined' && $.fn && typeof $.fn.modal === 'function') {
            $('#' + modalId).modal('hide');
            return;
        }
    } catch (e) {}

    modalEl.classList.remove('show');
    modalEl.style.display = 'none';
    modalEl.setAttribute('aria-modal', 'true');
    modalEl.removeAttribute('aria-modal');
    var backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(function(b) { b.remove(); });
    document.body.classList.remove('modal-open');
}

function showNotify(type, title, message) {
    if (typeof Swal !== 'undefined' && Swal.fire) {
        Swal.fire({
            icon: type,
            title: title || '',
            text: message || '',
            timer: (type === 'success' ? 1800 : undefined),
            showConfirmButton: (type !== 'success')
        });
    } else if (typeof swal !== 'undefined') {
        swal(title || '', message || '', type);
    } else {
        alert((title ? title + ': ' : '') + (message || ''));
    }
}

window.libraryRecords = window.libraryRecords || {};

$(document).ready(function() {
    var currentPage = 1;
    var searchKeyword = '';
    var fromDate = '';
    var toDate = '';
    var filterClass = '';
    var filterSection = '';
    var filterBatch = '';

    // Search Box Trigger
    $('.search_data').on('keyup', function() {
        searchKeyword = $(this).val();
        loadLibraryData(1, searchKeyword, fromDate, toDate, filterClass, filterSection, filterBatch);
    });

    // Search Button Trigger
    $('#searchButton').on('click', function() {
        searchKeyword = $('.search_data').val();
        fromDate = $('#filter_from_date').val();
        toDate = $('#filter_to_date').val();
        filterClass = $('#filter_class').val();
        filterSection = $('#filter_section').val();
        filterBatch = $('#filter_batch').val();
        loadLibraryData(1, searchKeyword, fromDate, toDate, filterClass, filterSection, filterBatch);
    });

    // Reset Button Trigger
    $('#resetButton').on('click', function() {
        $('#filter_class').val('');
        $('#filter_section').val('');
        $('#filter_batch').val('');
        $('#filter_from_date').val('');
        $('#filter_to_date').val('');
        $('.search_data').val('');

        searchKeyword = '';
        fromDate = '';
        toDate = '';
        filterClass = '';
        filterSection = '';
        filterBatch = '';

        loadLibraryData(1);
    });

    // Initial Load
    loadLibraryData();

    var classesList = @json($student_classes);
    var sectionsList = @json($student_sections);
    var allStudents = @json($students_list);

    function populateStudentDropdown(selectSelector, selectedClass, selectedSection, currentVal) {
        var $select = $(selectSelector);
        $select.empty();
        $select.append('<option value="">Select Student</option>');

        // Resolve matching class identifiers (id and class_name)
        var classMatches = [];
        if (selectedClass && String(selectedClass).trim() !== '') {
            var selClassNorm = String(selectedClass).trim().toLowerCase();
            classMatches.push(selClassNorm);
            $.each(classesList, function(i, c) {
                if (String(c.class_name).trim().toLowerCase() === selClassNorm || String(c.id) === selClassNorm) {
                    classMatches.push(String(c.id));
                    classMatches.push(String(c.class_name).trim().toLowerCase());
                }
            });
        }

        // Resolve matching section identifiers (id and section name)
        var sectionMatches = [];
        if (selectedSection && String(selectedSection).trim() !== '') {
            var selSecNorm = String(selectedSection).trim().toLowerCase();
            sectionMatches.push(selSecNorm);
            $.each(sectionsList, function(i, s) {
                var sName = (s.section || s.section_name || s.category || s.name || '').trim().toLowerCase();
                if (sName === selSecNorm || String(s.id) === selSecNorm) {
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
                    .attr('data-section', st.section || '');

                if (isSelected) {
                    opt.prop('selected', true);
                }
                $select.append(opt);
            }
        });

        // Ensure currentVal is preserved if editing a record
        if (currentVal && !hasCurrentVal && String(currentVal).trim() !== '') {
            $select.append($('<option selected></option>').val(currentVal).text(currentVal));
        }
    }

    // Class / Section change in Add Modal updates student dropdown
    $('#add_class, #add_section').on('change', function() {
        var cls = $('#add_class').val();
        var sec = $('#add_section').val();
        var currentStudent = $('#add_student_name').val();
        populateStudentDropdown('#add_student_name', cls, sec, currentStudent);
    });

    // When selecting a student in Add Modal, auto-select Class & Section if empty
    $('#add_student_name').on('change', function() {
        var studentName = $(this).val();
        if (!studentName) return;
        var found = allStudents.find(function(s) { 
            return String(s.name).trim().toLowerCase() === String(studentName).trim().toLowerCase(); 
        });
        if (found) {
            if (!$('#add_class').val() && found.standard) {
                var matchedCls = classesList.find(function(c) {
                    return String(c.id) === String(found.standard) || String(c.class_name).trim().toLowerCase() === String(found.standard).trim().toLowerCase();
                });
                if (matchedCls) {
                    $('#add_class').val(matchedCls.class_name);
                } else {
                    $('#add_class').val(found.standard);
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

    // Class / Section change in Edit Modal updates student dropdown
    $('#edit_class, #edit_section').on('change', function() {
        var cls = $('#edit_class').val();
        var sec = $('#edit_section').val();
        var currentStudent = $('#edit_student_name').val();
        populateStudentDropdown('#edit_student_name', cls, sec, currentStudent);
    });

    // When selecting a student in Edit Modal, auto-select Class & Section if empty
    $('#edit_student_name').on('change', function() {
        var studentName = $(this).val();
        if (!studentName) return;
        var found = allStudents.find(function(s) { 
            return String(s.name).trim().toLowerCase() === String(studentName).trim().toLowerCase(); 
        });
        if (found) {
            if (!$('#edit_class').val() && found.standard) {
                var matchedCls = classesList.find(function(c) {
                    return String(c.id) === String(found.standard) || String(c.class_name).trim().toLowerCase() === String(found.standard).trim().toLowerCase();
                });
                if (matchedCls) {
                    $('#edit_class').val(matchedCls.class_name);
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
    $('.add_library_btn').on('click', function(e) {
        e.preventDefault();
        $('#addLibraryForm')[0].reset();
        $('#add_date').val(new Date().toISOString().slice(0, 10));
        var now = new Date();
        var hours = String(now.getHours()).padStart(2, '0');
        var minutes = String(now.getMinutes()).padStart(2, '0');
        $('#add_intime').val(hours + ':' + minutes);
        populateStudentDropdown('#add_student_name', '', '', '');
        openModalSafe('addLibraryModal');
    });

    // Submit Add Entry
    $('#addLibraryForm').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#submitAddLibrary');
        $btn.prop('disabled', true);

        var formData = $form.serializeArray();
        var affVal = $('#affiliate_id').val();
        if (affVal) {
            formData.push({ name: 'affiliate_id', value: affVal });
        }

        $.ajax({
            url: "{{ url('add_library_log') }}",
            type: "POST",
            data: formData,
            dataType: 'json',
            success: function(res) {
                $btn.prop('disabled', false);
                if (res.success == 'success') {
                    closeModalSafe('addLibraryModal');
                    showNotify('success', 'Success!', res.message || 'Library entry recorded.');
                    loadLibraryData(currentPage, searchKeyword, fromDate, toDate, filterClass, filterSection, filterBatch);
                } else {
                    showNotify('error', 'Error', res.message || 'Error occurred while saving.');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false);
                var errMsg = 'Server connection failed';
                try {
                    var r = JSON.parse(xhr.responseText);
                    if (r && r.message) errMsg = r.message;
                } catch(e) {}
                showNotify('error', 'Error', errMsg);
            }
        });
    });

    // Submit Edit Entry
    $('#editLibraryForm').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#submitEditLibrary');
        $btn.prop('disabled', true);

        var formData = $form.serializeArray();
        var affVal = $('#affiliate_id').val();
        if (affVal) {
            formData.push({ name: 'affiliate_id', value: affVal });
        }

        $.ajax({
            url: "{{ url('edit_library_log') }}",
            type: "POST",
            data: formData,
            dataType: 'json',
            success: function(res) {
                $btn.prop('disabled', false);
                if (res.success == 'success') {
                    closeModalSafe('editLibraryModal');
                    showNotify('success', 'Updated!', res.message || 'Library entry updated successfully.');
                    loadLibraryData(currentPage, searchKeyword, fromDate, toDate, filterClass, filterSection, filterBatch);
                } else {
                    showNotify('error', 'Update Failed', res.message || 'Update failed');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false);
                var errMsg = 'Server connection failed';
                try {
                    var r = JSON.parse(xhr.responseText);
                    if (r && r.message) errMsg = r.message;
                } catch(e) {}
                showNotify('error', 'Error', errMsg);
            }
        });
    });

    // Bind Edit Click Event
    $(document).on('click', '.edit_btn', function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var d = (window.libraryRecords && window.libraryRecords[id]) ? window.libraryRecords[id] : {};

        var recordId = d.id || id;
        var cls = (d.class !== undefined && d.class !== null) ? d.class : ($(this).attr('data-class') || '');
        var sec = (d.section !== undefined && d.section !== null) ? d.section : ($(this).attr('data-section') || '');
        var batch = (d.batch !== undefined && d.batch !== null) ? d.batch : ($(this).attr('data-batch') || '');
        var studentName = (d.student_name !== undefined && d.student_name !== null) ? d.student_name : ($(this).attr('data-student_name') || '');
        var dateVal = (d.date !== undefined && d.date !== null) ? d.date : ($(this).attr('data-date') || '');
        var inTime = (d.intime !== undefined && d.intime !== null) ? d.intime : ($(this).attr('data-intime') || '');
        var outTime = (d.outtime !== undefined && d.outtime !== null) ? d.outtime : ($(this).attr('data-outtime') || '');
        var remarks = (d.remarks !== undefined && d.remarks !== null) ? d.remarks : ($(this).attr('data-remarks') || '');

        $('#edit_id').val(recordId);
        $('#edit_class').val(cls);
        $('#edit_section').val(sec);

        if (batch) {
            if ($('#edit_batch option[value="' + batch + '"]').length === 0) {
                $('#edit_batch').append($('<option selected></option>').val(batch).text(batch));
            }
            $('#edit_batch').val(batch);
        } else {
            $('#edit_batch').val('');
        }

        $('#edit_date').val(dateVal);
        $('#edit_intime').val(inTime);
        $('#edit_outtime').val(outTime);
        $('#edit_remarks').val(remarks);

        populateStudentDropdown('#edit_student_name', cls, sec, studentName);
        if (studentName) {
            $('#edit_student_name').val(studentName);
        }

        openModalSafe('editLibraryModal');
    });

    // Bind Delete Click Event
    $(document).on('click', '.delete_btn', function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        if (!id) return;

        var doDelete = function() {
            $.ajax({
                url: "{{ url('delete_library_log') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id
                },
                dataType: 'json',
                success: function(delRes) {
                    if (delRes.success == 'success') {
                        showNotify('success', 'Deleted!', delRes.message || 'Entry has been deleted.');
                        loadLibraryData(currentPage, searchKeyword, fromDate, toDate, filterClass, filterSection, filterBatch);
                    } else {
                        showNotify('error', 'Error', delRes.message || 'Failed to delete.');
                    }
                },
                error: function() {
                    showNotify('error', 'Error', 'Failed to delete entry.');
                }
            });
        };

        if (typeof Swal !== 'undefined' && Swal.fire) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This library entry will be deleted permanently.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then(function(result) {
                if (result.isConfirmed) {
                    doDelete();
                }
            });
        } else if (typeof swal !== 'undefined') {
            swal({
                title: 'Are you sure?',
                text: 'This library entry will be deleted permanently.',
                icon: 'warning',
                buttons: ['Cancel', 'Yes, delete it!'],
                dangerMode: true,
            }).then(function(willDelete) {
                if (willDelete) {
                    doDelete();
                }
            });
        } else {
            if (confirm('Are you sure you want to delete this library entry?')) {
                doDelete();
            }
        }
    });

    // Export Excel
    $('#exportButtonExcel').on('click', function() {
        var params = $.param({
            affiliate_id: $('#affiliate_id').val(),
            class: filterClass,
            section: filterSection,
            batch: filterBatch,
            from_date: fromDate,
            to_date: toDate,
            search: searchKeyword
        });
        window.location.href = "{{ url('export_library_logs_excel') }}?" + params;
    });

    // Export PDF (Print table)
    $('#exportButtonPdf').on('click', function() {
        window.print();
    });
});

// Load Library Data via AJAX
function loadLibraryData(page = 1, search = '', fromD = '', toD = '', cls = '', sec = '', bat = '') {
    var aff_id = $('#affiliate_id').val();
    $.ajax({
        url: "{{ url('partner/view_library_logs_api') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            affiliate_id: aff_id,
            page: page,
            search: search,
            from_date: fromD,
            to_date: toD,
            class: cls,
            section: sec,
            batch: bat
        },
        dataType: 'json',
        success: function(res) {
            var tbody = $('#libraryTable tbody');
            tbody.empty();
            window.libraryRecords = {};

            if (res.success == 'success' && res.data && res.data.length > 0) {
                $('#total_inq').text(res.total || res.data.length);

                $.each(res.data, function(index, item) {
                    window.libraryRecords[item.id] = item;
                    var sr = (res.current_page - 1) * res.per_page + (index + 1);

                    var intimeBadge = item.intime ? `<span class="badge-time"><i class="bx bx-time me-1"></i>${item.intime}</span>` : '-';
                    var outtimeBadge = item.outtime ? `<span class="badge-time text-danger" style="background-color:#fee2e2; color:#b91c1c;"><i class="bx bx-time me-1"></i>${item.outtime}</span>` : '<span class="text-muted small">In Library</span>';

                    var safeClass = (item.class || '').replace(/"/g, '&quot;');
                    var safeSec = (item.section || '').replace(/"/g, '&quot;');
                    var safeBatch = (item.batch || '').replace(/"/g, '&quot;');
                    var safeStudent = (item.student_name || '').replace(/"/g, '&quot;');
                    var safeDate = (item.date || '').replace(/"/g, '&quot;');
                    var safeIn = (item.intime || '').replace(/"/g, '&quot;');
                    var safeOut = (item.outtime || '').replace(/"/g, '&quot;');
                    var safeRemarks = (item.remarks || '').replace(/"/g, '&quot;');

                    var row = `
                        <tr>
                            <td>${sr}</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item edit_btn" href="javascript:void(0);"
                                                data-id="${item.id}"
                                                data-class="${safeClass}"
                                                data-section="${safeSec}"
                                                data-batch="${safeBatch}"
                                                data-student_name="${safeStudent}"
                                                data-date="${safeDate}"
                                                data-intime="${safeIn}"
                                                data-outtime="${safeOut}"
                                                data-remarks="${safeRemarks}">
                                                <i class="bx bx-edit text-warning me-1"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item delete_btn text-danger" href="javascript:void(0);" data-id="${item.id}">
                                                <i class="bx bx-trash me-1"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="class-text-black" style="color: #000000 !important; font-weight: 600;">${item.class || '-'}</td>
                            <td class="section-text-black" style="color: #000000 !important; font-weight: 600;">${item.section || '-'}</td>
                            <td>${item.batch || '-'}</td>
                            <td class="fw-bold">${item.student_name || '-'}</td>
                            <td>${item.date || '-'}</td>
                            <td>${intimeBadge}</td>
                            <td>${outtimeBadge}</td>
                            <td>${item.remarks || '-'}</td>
                        </tr>
                    `;
                    tbody.append(row);
                });

                // Render Pagination
                renderLibraryPagination(res.current_page, res.last_page, search, fromD, toD, cls, sec, bat);
            } else {
                $('#total_inq').text('0');
                tbody.append('<tr><td colspan="10" class="text-center py-4 text-muted"><i class="bx bx-info-circle fs-3 d-block mb-2"></i>No library records found.</td></tr>');
                $('#pagination').empty();
            }
        },
        error: function() {
            $('#libraryTable tbody').html('<tr><td colspan="10" class="text-center py-4 text-danger">Failed to load library data.</td></tr>');
        }
    });
}

// Pagination builder
function renderLibraryPagination(currentPage, totalPages, search, fromD, toD, cls, sec, bat) {
    var pagination = $('#pagination');
    pagination.empty();

    if (totalPages <= 1) return;

    // Previous Button
    var prevDisabled = currentPage === 1 ? 'disabled' : '';
    pagination.append(`
        <li class="page-item ${prevDisabled}">
            <a class="page-link" href="javascript:void(0);" onclick="loadLibraryData(${currentPage - 1}, '${search}', '${fromD}', '${toD}', '${cls}', '${sec}', '${bat}')">&laquo;</a>
        </li>
    `);

    // Page Numbers
    for (var i = 1; i <= totalPages; i++) {
        var activeClass = i === currentPage ? 'active' : '';
        pagination.append(`
            <li class="page-item ${activeClass}">
                <a class="page-link" href="javascript:void(0);" onclick="loadLibraryData(${i}, '${search}', '${fromD}', '${toD}', '${cls}', '${sec}', '${bat}')">${i}</a>
            </li>
        `);
    }

    // Next Button
    var nextDisabled = currentPage === totalPages ? 'disabled' : '';
    pagination.append(`
        <li class="page-item ${nextDisabled}">
            <a class="page-link" href="javascript:void(0);" onclick="loadLibraryData(${currentPage + 1}, '${search}', '${fromD}', '${toD}', '${cls}', '${sec}', '${bat}')">&raquo;</a>
        </li>
    `);
}
</script>

@endsection
@endforeach
@endif
