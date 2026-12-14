@if(Session::get('admin_login'))
 @php $adminlogin = session()->get('admin_login')[0] ?? null; @endphp
@extends('Admin.layouts.testmaster') 
@section('testcontent')

@php
$affiliate_id = $adminlogin->id ?? 0;
$results = collect();
try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_results')) {
        $results = DB::table('app_program_affiliate_results')
            ->where('affiliate_id', $affiliate_id)
            ->orderBy('id', 'desc')
            ->get();
    }
} catch (\Exception $e) {
    $results = collect();
}

$totalStudents = $results->count();
$uniqueClasses = $results->pluck('class')->filter()->unique()->count();
$uniqueSessions = $results->pluck('session')->filter()->unique()->count();
@endphp

<style>
    .result-photo-thumb {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
    }
    .badge-marks {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 13px;
        letter-spacing: 0.02em;
        display: inline-block;
    }
    .badge-class {
        background: #eef2ff;
        color: #4338ca;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12.5px;
        border: 1px solid #c7d2fe;
    }
    .badge-session {
        background: #fef3c7;
        color: #b45309;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
        border: 1px solid #fde68a;
    }
    .stat-card-custom {
        border-radius: 12px;
        padding: 18px 22px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .stat-card-custom .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    .photo-preview-box {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        border: 2px dashed #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 8px;
        background: #f8fafc;
    }
    .photo-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Modal Vertical Scroller & Styling */
    .modal-dialog-scrollable .modal-content {
        max-height: 90vh !important;
        border-radius: 16px;
        overflow: hidden;
    }

    .modal-dialog-scrollable .modal-body {
        max-height: calc(90vh - 135px) !important;
        overflow-y: auto !important;
        padding: 24px 28px !important;
        scrollbar-width: thin;
        scrollbar-color: #94a3b8 #f1f5f9;
    }

    .modal-dialog-scrollable .modal-body::-webkit-scrollbar {
        width: 7px;
    }

    .modal-dialog-scrollable .modal-body::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 99px;
    }

    .modal-dialog-scrollable .modal-body::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 99px;
    }

    .modal-dialog-scrollable .modal-body::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }
</style>

<div class="layout-page">
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <!-- Success Alert Notification -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <i class="bx bx-check-circle me-1"></i> <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h4 class="fw-bold mb-1" style="color: #1e293b;">
                        <i class="bx bx-trophy text-warning me-2"></i> Our Results & Academic Achievers
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 14px;">
                        Manage student results, marks, photos, standard/class, sections, and academic sessions.
                    </p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#add_result_modal" style="font-weight: 600; padding: 10px 20px;">
                        <i class="bx bx-plus-circle me-1"></i> Add New Result
                    </button>
                    <a href="{{ url('our-results') }}" target="_blank" class="btn btn-outline-secondary ms-2" style="font-weight: 600; padding: 10px 16px;">
                        <i class="bx bx-show me-1"></i> View on Website
                    </a>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card-custom">
                        <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;">
                            <i class="bx bx-user-check"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size: 13px; font-weight: 500;">Total Achievers</div>
                            <h4 class="mb-0 fw-bold" style="color: #0f172a;">{{ $totalStudents }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card-custom">
                        <div class="stat-icon" style="background: #fdf2f8; color: #ec4899;">
                            <i class="bx bx-book-bookmark"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size: 13px; font-weight: 500;">Classes Active</div>
                            <h4 class="mb-0 fw-bold" style="color: #0f172a;">{{ $uniqueClasses }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="stat-card-custom">
                        <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;">
                            <i class="bx bx-calendar"></i>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size: 13px; font-weight: 500;">Sessions Recorded</div>
                            <h4 class="mb-0 fw-bold" style="color: #0f172a;">{{ $uniqueSessions }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0 fw-bold" style="font-size: 16px; color: #334155;">
                        <i class="bx bx-list-ul me-1 text-primary"></i> All Student Results
                    </h5>
                    <div class="d-flex gap-2">
                        <input type="text" id="resultSearchInput" class="form-control form-control-sm" placeholder="Search student name, class, marks..." style="width: 260px;">
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="resultsTable">
                            <thead style="background: #f8fafc;">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Student Photo</th>
                                    <th>Student Name</th>
                                    <th>Class & Section</th>
                                    <th>Session</th>
                                    <th>Marks / Score</th>
                                    <th>Rank / Position</th>
                                    <th>Status</th>
                                    <th style="width: 140px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($results as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if(!empty($item->photo))
                                                <img src="{{ asset($item->photo) }}" alt="{{ $item->student_name }}" class="result-photo-thumb" onerror="this.src='https://placehold.co/100x100?text=Student'">
                                            @else
                                                <div class="result-photo-thumb d-flex align-items-center justify-content-center bg-light text-secondary fw-bold">
                                                    {{ strtoupper(substr($item->student_name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark" style="font-size: 14.5px;">{{ $item->student_name }}</div>
                                            @if(!empty($item->exam_name))
                                                <small class="text-muted"><i class="bx bx-check-circle text-success"></i> {{ $item->exam_name }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge-class">
                                                {{ $item->class ?? 'Class N/A' }}
                                                @if(!empty($item->section)) - Sec {{ $item->section }} @endif
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-session">
                                                <i class="bx bx-time-five me-1"></i>{{ $item->session ?? '2024-2025' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-marks">
                                                {{ $item->marks ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(!empty($item->rank))
                                                <span class="badge bg-warning text-dark fw-bold">
                                                    <i class="bx bx-medal me-1"></i>{{ $item->rank }}
                                                </span>
                                            @else
                                                <span class="text-muted" style="font-size: 13px;">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ ($item->status ?? 'Active') == 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $item->status ?? 'Active' }}
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1 edit-result-btn" 
                                                data-id="{{ $item->id }}"
                                                data-name="{{ $item->student_name }}"
                                                data-class="{{ $item->class }}"
                                                data-section="{{ $item->section }}"
                                                data-session="{{ $item->session }}"
                                                data-marks="{{ $item->marks }}"
                                                data-rank="{{ $item->rank }}"
                                                data-exam="{{ $item->exam_name }}"
                                                data-status="{{ $item->status }}"
                                                data-photo="{{ asset($item->photo) }}"
                                                title="Edit Result">
                                                <i class="bx bx-edit-alt"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-result-btn" 
                                                data-id="{{ $item->id }}"
                                                data-name="{{ $item->student_name }}"
                                                title="Delete Result">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="py-4">
                                                <i class="bx bx-trophy text-muted" style="font-size: 54px;"></i>
                                                <h5 class="mt-3 text-secondary">No Results Added Yet</h5>
                                                <p class="text-muted mb-3" style="max-width: 420px; margin: 0 auto; font-size: 13.5px;">
                                                    Click the "Add New Result" button above to publish student scores, photos, classes, and sessions to the website!
                                                </p>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_result_modal">
                                                    <i class="bx bx-plus-circle me-1"></i> Add First Result
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- ADD NEW RESULT POPUP MODAL (WITH SCROLLER)-->
<!-- ========================================== -->
<div class="modal fade" id="add_result_modal" tabindex="-1" aria-labelledby="addResultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <h5 class="modal-title fw-bold" id="addResultModalLabel" style="color: #0f172a;">
                    <i class="bx bx-plus-circle text-primary me-1"></i> Add Student Result
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="add_result_form" action="{{ url('digitalclass/manage/add_result') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{ $affiliate_id }}">

                <div class="modal-body">
                    <div class="row g-3">
                        
                        <!-- Student Photo & Preview -->
                        <div class="col-md-12 text-center pb-2">
                            <div class="d-flex flex-column align-items-center">
                                <div class="photo-preview-box" id="addPhotoPreviewBox">
                                    <i class="bx bx-user text-muted" style="font-size: 40px;" id="addPhotoPlaceholderIcon"></i>
                                    <img id="addPhotoPreviewImg" src="" alt="Preview" style="display: none;">
                                </div>
                                <label for="add_photo_input" class="btn btn-sm btn-outline-primary" style="cursor: pointer;">
                                    <i class="bx bx-upload me-1"></i> Upload Student Photo
                                </label>
                                <input type="file" name="photo" id="add_photo_input" accept="image/*" style="display: none;" onchange="previewImage(this, 'addPhotoPreviewImg', 'addPhotoPlaceholderIcon')">
                                <small class="text-muted mt-1">Recommended: square JPG, PNG or WEBP (Max 2MB)</small>
                            </div>
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_student_name">
                                Student Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" name="student_name" id="add_student_name" placeholder="e.g. Aayush Sharma" required>
                        </div>

                        <!-- Class / Standard Select -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_class_select">
                                Class / Standard <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="class" id="add_class_select" required onchange="handleClassChange(this, 'add_custom_class_wrapper')">
                                <option value="" disabled selected>-- Select Class / Std --</option>
                                <option value="Class 10th">Class 10th</option>
                                <option value="Class 12th">Class 12th</option>
                                <option value="Class 11th">Class 11th</option>
                                <option value="Class 9th">Class 9th</option>
                                <option value="Class 8th">Class 8th</option>
                                <option value="Class 7th">Class 7th</option>
                                <option value="Class 6th">Class 6th</option>
                                <option value="Class 12th (Science)">Class 12th (Science)</option>
                                <option value="Class 12th (Commerce)">Class 12th (Commerce)</option>
                                <option value="Class 12th (Arts)">Class 12th (Arts)</option>
                                <option value="Class 11th (Science)">Class 11th (Science)</option>
                                <option value="Class 11th (Commerce)">Class 11th (Commerce)</option>
                                <option value="Class 11th (Arts)">Class 11th (Arts)</option>
                                <option value="JEE Main / Advanced">JEE Main / Advanced</option>
                                <option value="NEET Medical">NEET Medical</option>
                                <option value="Foundation Batch">Foundation Batch</option>
                                <option value="__CUSTOM__">+ Enter Custom Class...</option>
                            </select>
                        </div>

                        <!-- Custom Class input if chosen -->
                        <div class="col-md-6" id="add_custom_class_wrapper" style="display: none;">
                            <label class="form-label fw-bold" for="add_custom_class_input">
                                Specify Custom Class Name
                            </label>
                            <input type="text" class="form-control" id="add_custom_class_input" placeholder="e.g. Class 5th or Diploma Batch">
                        </div>

                        <!-- Section -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_section">
                                Section (Optional)
                            </label>
                            <input type="text" class="form-control" name="section" id="add_section" placeholder="e.g. A, B, Science, Alpha">
                        </div>

                        <!-- Session Field (Selectable manually) -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_session_select">
                                Academic Session <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="session" id="add_session_select" required onchange="handleSessionChange(this, 'add_custom_session_wrapper')">
                                <option value="2025-2026">2025-2026</option>
                                <option value="2024-2025" selected>2024-2025</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2022-2023">2022-2023</option>
                                <option value="2021-2022">2021-2022</option>
                                <option value="__CUSTOM__">+ Enter Custom Session...</option>
                            </select>
                        </div>

                        <!-- Custom Session input if chosen -->
                        <div class="col-md-6" id="add_custom_session_wrapper" style="display: none;">
                            <label class="form-label fw-bold" for="add_custom_session_input">
                                Specify Custom Session
                            </label>
                            <input type="text" class="form-control" id="add_custom_session_input" placeholder="e.g. 2026-2027">
                        </div>

                        <!-- Marks / Percentage -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_marks">
                                Marks / Percentage <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" name="marks" id="add_marks" placeholder="e.g. 98.6% or 492/500 or 9.8 CGPA" required>
                        </div>

                        <!-- Rank / Honors -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_rank">
                                Rank / Achievement (Optional)
                            </label>
                            <input type="text" class="form-control" name="rank" id="add_rank" placeholder="e.g. 1st Rank, School Topper, 100/100 in Maths">
                        </div>

                        <!-- Exam / Board Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_exam_name">
                                Exam / Board (Optional)
                            </label>
                            <input type="text" class="form-control" name="exam_name" id="add_exam_name" placeholder="e.g. CBSE Board, State Board, Annual Exam">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="add_status">Status</label>
                            <select class="form-select" name="status" id="add_status">
                                <option value="Active" selected>Active (Show on website)</option>
                                <option value="Inactive">Inactive (Hidden)</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="add_result_submit_btn">
                        <span class="normal-text"><i class="bx bx-check-circle me-1"></i> Publish Result</span>
                        <span class="loading-text d-none"><i class="bx bx-loader-alt bx-spin me-1"></i> Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- EDIT RESULT POPUP MODAL (WITH SCROLLER)   -->
<!-- ========================================== -->
<div class="modal fade" id="edit_result_modal" tabindex="-1" aria-labelledby="editResultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                <h5 class="modal-title fw-bold" id="editResultModalLabel" style="color: #0f172a;">
                    <i class="bx bx-edit text-primary me-1"></i> Edit Student Result
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="edit_result_form" action="{{ url('digitalclass/manage/edit_result') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="edit_result_id">
                <input type="hidden" name="affiliate_id" value="{{ $affiliate_id }}">

                <div class="modal-body">
                    <div class="row g-3">
                        
                        <!-- Current Photo & Upload New -->
                        <div class="col-md-12 text-center pb-2">
                            <div class="d-flex flex-column align-items-center">
                                <div class="photo-preview-box" id="editPhotoPreviewBox">
                                    <img id="editPhotoPreviewImg" src="" alt="Preview">
                                </div>
                                <label for="edit_photo_input" class="btn btn-sm btn-outline-primary" style="cursor: pointer;">
                                    <i class="bx bx-upload me-1"></i> Change Photo
                                </label>
                                <input type="file" name="photo" id="edit_photo_input" accept="image/*" style="display: none;" onchange="previewImage(this, 'editPhotoPreviewImg', null)">
                                <small class="text-muted mt-1">Leave empty to keep existing photo</small>
                            </div>
                        </div>

                        <!-- Student Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_student_name">
                                Student Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" name="student_name" id="edit_student_name" required>
                        </div>

                        <!-- Class / Standard -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_class_select">
                                Class / Standard <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="class" id="edit_class_select" required onchange="handleClassChange(this, 'edit_custom_class_wrapper')">
                                <option value="Class 10th">Class 10th</option>
                                <option value="Class 12th">Class 12th</option>
                                <option value="Class 11th">Class 11th</option>
                                <option value="Class 9th">Class 9th</option>
                                <option value="Class 8th">Class 8th</option>
                                <option value="Class 7th">Class 7th</option>
                                <option value="Class 6th">Class 6th</option>
                                <option value="Class 12th (Science)">Class 12th (Science)</option>
                                <option value="Class 12th (Commerce)">Class 12th (Commerce)</option>
                                <option value="Class 12th (Arts)">Class 12th (Arts)</option>
                                <option value="Class 11th (Science)">Class 11th (Science)</option>
                                <option value="Class 11th (Commerce)">Class 11th (Commerce)</option>
                                <option value="Class 11th (Arts)">Class 11th (Arts)</option>
                                <option value="JEE Main / Advanced">JEE Main / Advanced</option>
                                <option value="NEET Medical">NEET Medical</option>
                                <option value="Foundation Batch">Foundation Batch</option>
                                <option value="__CUSTOM__">+ Enter Custom Class...</option>
                            </select>
                        </div>

                        <!-- Custom Class input if chosen -->
                        <div class="col-md-6" id="edit_custom_class_wrapper" style="display: none;">
                            <label class="form-label fw-bold" for="edit_custom_class_input">
                                Specify Custom Class Name
                            </label>
                            <input type="text" class="form-control" id="edit_custom_class_input" placeholder="e.g. Class 5th or Diploma Batch">
                        </div>

                        <!-- Section -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_section">
                                Section (Optional)
                            </label>
                            <input type="text" class="form-control" name="section" id="edit_section">
                        </div>

                        <!-- Session -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_session_select">
                                Academic Session <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" name="session" id="edit_session_select" required onchange="handleSessionChange(this, 'edit_custom_session_wrapper')">
                                <option value="2025-2026">2025-2026</option>
                                <option value="2024-2025">2024-2025</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2022-2023">2022-2023</option>
                                <option value="2021-2022">2021-2022</option>
                                <option value="__CUSTOM__">+ Enter Custom Session...</option>
                            </select>
                        </div>

                        <!-- Custom Session input if chosen -->
                        <div class="col-md-6" id="edit_custom_session_wrapper" style="display: none;">
                            <label class="form-label fw-bold" for="edit_custom_session_input">
                                Specify Custom Session
                            </label>
                            <input type="text" class="form-control" id="edit_custom_session_input">
                        </div>

                        <!-- Marks / Percentage -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_marks">
                                Marks / Percentage <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" name="marks" id="edit_marks" required>
                        </div>

                        <!-- Rank / Honors -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_rank">
                                Rank / Achievement (Optional)
                            </label>
                            <input type="text" class="form-control" name="rank" id="edit_rank">
                        </div>

                        <!-- Exam / Board Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_exam_name">
                                Exam / Board (Optional)
                            </label>
                            <input type="text" class="form-control" name="exam_name" id="edit_exam_name">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold" for="edit_status">Status</label>
                            <select class="form-select" name="status" id="edit_status">
                                <option value="Active">Active (Show on website)</option>
                                <option value="Inactive">Inactive (Hidden)</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="edit_result_submit_btn">
                        <span class="normal-text"><i class="bx bx-check-circle me-1"></i> Update Result</span>
                        <span class="loading-text d-none"><i class="bx bx-loader-alt bx-spin me-1"></i> Saving...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- DELETE MODAL                              -->
<!-- ========================================== -->
<div class="modal fade" id="delete_result_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bx bx-trash me-1"></i> Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_result_form" action="{{ url('digitalclass/manage/delete_result') }}" method="POST">
                @csrf
                <input type="hidden" name="deleted_id" id="delete_result_id">
                <input type="hidden" name="affiliate_id" value="{{ $affiliate_id }}">

                <div class="modal-body p-4 text-center">
                    <i class="bx bx-error-circle text-danger mb-3" style="font-size: 50px;"></i>
                    <h6 class="fw-bold mb-2">Are you sure you want to remove this result?</h6>
                    <p class="text-muted mb-0" id="delete_student_label" style="font-size: 14px;"></p>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="delete_result_confirm_btn">Delete Permanently</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert@2.1.2/dist/sweetalert.min.js"></script>
<script>
    // Live image preview helper
    function previewImage(input, previewImgId, placeholderIconId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.getElementById(previewImgId);
                img.src = e.target.result;
                img.style.display = 'block';
                if (placeholderIconId) {
                    var icon = document.getElementById(placeholderIconId);
                    if (icon) icon.style.display = 'none';
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Dynamic custom class handler
    function handleClassChange(selectElem, customWrapperId) {
        var wrapper = document.getElementById(customWrapperId);
        if (selectElem.value === '__CUSTOM__') {
            wrapper.style.display = 'block';
            wrapper.querySelector('input').focus();
        } else {
            wrapper.style.display = 'none';
        }
    }

    // Dynamic custom session handler
    function handleSessionChange(selectElem, customWrapperId) {
        var wrapper = document.getElementById(customWrapperId);
        if (selectElem.value === '__CUSTOM__') {
            wrapper.style.display = 'block';
            wrapper.querySelector('input').focus();
        } else {
            wrapper.style.display = 'none';
        }
    }

    function showModalSafe(modalId) {
        var el = document.getElementById(modalId);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        } else if (window.jQuery && $(el).modal) {
            $(el).modal('show');
        }
    }

    function hideModalSafe(modalId) {
        var el = document.getElementById(modalId);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            var inst = bootstrap.Modal.getInstance(el);
            if (inst) inst.hide();
        } else if (window.jQuery && $(el).modal) {
            $(el).modal('hide');
        }
    }

    function initResultsPage() {
        // Table search filter
        var searchInput = document.getElementById('resultSearchInput');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                var val = this.value.toLowerCase();
                var rows = document.querySelectorAll('#resultsTable tbody tr');
                rows.forEach(function(row) {
                    var text = row.textContent.toLowerCase();
                    row.style.display = text.indexOf(val) > -1 ? '' : 'none';
                });
            });
        }

        // Add Result submit via AJAX with fallback
        var addForm = document.getElementById('add_result_form');
        if (addForm) {
            addForm.addEventListener('submit', function(e) {
                // If custom class entered, set class field
                var classSelect = document.getElementById('add_class_select');
                var customClassInput = document.getElementById('add_custom_class_input');
                if (classSelect.value === '__CUSTOM__' && customClassInput.value.trim()) {
                    var opt = document.createElement('option');
                    opt.value = customClassInput.value.trim();
                    opt.text = customClassInput.value.trim();
                    classSelect.appendChild(opt);
                    classSelect.value = customClassInput.value.trim();
                }

                // If custom session entered, set session field
                var sessionSelect = document.getElementById('add_session_select');
                var customSessionInput = document.getElementById('add_custom_session_input');
                if (sessionSelect.value === '__CUSTOM__' && customSessionInput.value.trim()) {
                    var opt2 = document.createElement('option');
                    opt2.value = customSessionInput.value.trim();
                    opt2.text = customSessionInput.value.trim();
                    sessionSelect.appendChild(opt2);
                    sessionSelect.value = customSessionInput.value.trim();
                }

                if (window.fetch) {
                    e.preventDefault();
                    var btn = document.getElementById('add_result_submit_btn');
                    if (btn) {
                        btn.querySelector('.normal-text')?.classList.add('d-none');
                        btn.querySelector('.loading-text')?.classList.remove('d-none');
                        btn.disabled = true;
                    }

                    var formData = new FormData(addForm);
                    fetch('{{ url("digitalclass/manage/add_result") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        hideModalSafe('add_result_modal');
                        if (window.swal) {
                            swal("Success!", "Student result added successfully!", "success").then(() => {
                                window.location.href = "{{ route('ourresults') }}";
                            });
                        } else {
                            alert("Student result added successfully!");
                            window.location.href = "{{ route('ourresults') }}";
                        }
                    })
                    .catch(err => {
                        if (btn) {
                            btn.querySelector('.normal-text')?.classList.remove('d-none');
                            btn.querySelector('.loading-text')?.classList.add('d-none');
                            btn.disabled = false;
                        }
                        // If network/json error, fallback to standard submit
                        addForm.submit();
                    });
                }
            });
        }

        // Edit Result Buttons
        var editBtns = document.querySelectorAll('.edit-result-btn');
        editBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = this.getAttribute('data-id');
                var name = this.getAttribute('data-name');
                var cls = this.getAttribute('data-class');
                var section = this.getAttribute('data-section');
                var session = this.getAttribute('data-session');
                var marks = this.getAttribute('data-marks');
                var rank = this.getAttribute('data-rank');
                var exam = this.getAttribute('data-exam');
                var status = this.getAttribute('data-status') || 'Active';
                var photo = this.getAttribute('data-photo');

                document.getElementById('edit_result_id').value = id;
                document.getElementById('edit_student_name').value = name;
                document.getElementById('edit_section').value = section || '';
                document.getElementById('edit_marks').value = marks;
                document.getElementById('edit_rank').value = rank || '';
                document.getElementById('edit_exam_name').value = exam || '';
                document.getElementById('edit_status').value = status;

                if (photo) {
                    var editImg = document.getElementById('editPhotoPreviewImg');
                    editImg.src = photo;
                    editImg.style.display = 'block';
                }

                // Class selection
                var classSelect = document.getElementById('edit_class_select');
                var classExists = Array.from(classSelect.options).some(opt => opt.value === cls);
                if (classExists) {
                    classSelect.value = cls;
                    document.getElementById('edit_custom_class_wrapper').style.display = 'none';
                } else if (cls) {
                    classSelect.value = '__CUSTOM__';
                    document.getElementById('edit_custom_class_input').value = cls;
                    document.getElementById('edit_custom_class_wrapper').style.display = 'block';
                }

                // Session selection
                var sessionSelect = document.getElementById('edit_session_select');
                var sessionExists = Array.from(sessionSelect.options).some(opt => opt.value === session);
                if (sessionExists) {
                    sessionSelect.value = session;
                    document.getElementById('edit_custom_session_wrapper').style.display = 'none';
                } else if (session) {
                    sessionSelect.value = '__CUSTOM__';
                    document.getElementById('edit_custom_session_input').value = session;
                    document.getElementById('edit_custom_session_wrapper').style.display = 'block';
                }

                showModalSafe('edit_result_modal');
            });
        });

        // Edit Result Submit
        var editForm = document.getElementById('edit_result_form');
        if (editForm) {
            editForm.addEventListener('submit', function(e) {
                var classSelect = document.getElementById('edit_class_select');
                var customClassInput = document.getElementById('edit_custom_class_input');
                if (classSelect.value === '__CUSTOM__' && customClassInput.value.trim()) {
                    var opt = document.createElement('option');
                    opt.value = customClassInput.value.trim();
                    opt.text = customClassInput.value.trim();
                    classSelect.appendChild(opt);
                    classSelect.value = customClassInput.value.trim();
                }

                var sessionSelect = document.getElementById('edit_session_select');
                var customSessionInput = document.getElementById('edit_custom_session_input');
                if (sessionSelect.value === '__CUSTOM__' && customSessionInput.value.trim()) {
                    var opt2 = document.createElement('option');
                    opt2.value = customSessionInput.value.trim();
                    opt2.text = customSessionInput.value.trim();
                    sessionSelect.appendChild(opt2);
                    sessionSelect.value = customSessionInput.value.trim();
                }

                if (window.fetch) {
                    e.preventDefault();
                    var btn = document.getElementById('edit_result_submit_btn');
                    if (btn) {
                        btn.querySelector('.normal-text')?.classList.add('d-none');
                        btn.querySelector('.loading-text')?.classList.remove('d-none');
                        btn.disabled = true;
                    }

                    var formData = new FormData(editForm);
                    fetch('{{ url("digitalclass/manage/edit_result") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        hideModalSafe('edit_result_modal');
                        if (window.swal) {
                            swal("Success!", "Student result updated successfully!", "success").then(() => {
                                window.location.href = "{{ route('ourresults') }}";
                            });
                        } else {
                            alert("Student result updated successfully!");
                            window.location.href = "{{ route('ourresults') }}";
                        }
                    })
                    .catch(err => {
                        editForm.submit();
                    });
                }
            });
        }

        // Delete Result Buttons
        var deleteBtns = document.querySelectorAll('.delete-result-btn');
        deleteBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                var id = this.getAttribute('data-id');
                var name = this.getAttribute('data-name');
                document.getElementById('delete_result_id').value = id;
                document.getElementById('delete_student_label').textContent = 'Student: ' + name;
                showModalSafe('delete_result_modal');
            });
        });

        // Delete Form Submit
        var deleteForm = document.getElementById('delete_result_form');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                if (window.fetch) {
                    e.preventDefault();
                    var formData = new FormData(deleteForm);
                    fetch('{{ url("digitalclass/manage/delete_result") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        hideModalSafe('delete_result_modal');
                        if (window.swal) {
                            swal("Deleted!", "Result record has been removed.", "success").then(() => {
                                window.location.href = "{{ route('ourresults') }}";
                            });
                        } else {
                            window.location.href = "{{ route('ourresults') }}";
                        }
                    })
                    .catch(err => {
                        deleteForm.submit();
                    });
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initResultsPage);
    } else {
        initResultsPage();
    }
</script>

@endsection
@endif
