@extends('Branch.layouts.master')

@section('title', 'Student Admission')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h4 class="fw-bold py-1 mb-1"><span class="text-muted fw-light">Operations /</span> Student Admission</h4>
            <p class="text-muted mb-0">Admit new students into <strong>{{ $branch->branch_name }}</strong>. All student data is isolated to this branch.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAdmissionModal">
                <i class="bx bx-plus me-1"></i> New Student Admission
            </button>
        </div>
    </div>

    <!-- Students List Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center bg-white">
            <h5 class="card-title mb-0 fw-bold">Branch Enrolled Students ({{ count($students) }})</h5>
            <span class="badge bg-label-info">{{ $branch->branch_name }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Adm No</th>
                        <th>Student Name</th>
                        <th>Phone / Email</th>
                        <th>Course / Class</th>
                        <th>Guardian</th>
                        <th>Fee Plan</th>
                        <th>Admission Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $stu)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-label-primary font-monospace">{{ $stu->admission_no }}</span></td>
                            <td>
                                <div class="fw-bold text-dark">{{ $stu->name }} {{ $stu->l_name }}</div>
                                <small class="text-muted">Roll: {{ $stu->roll_no ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <div><i class="bx bx-phone text-muted me-1"></i> {{ $stu->phone }}</div>
                                <small class="text-muted">{{ $stu->email ?? 'No email' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-label-info">{{ $stu->standard ?? 'General' }}</span>
                                @if(!empty($stu->section))
                                    <span class="badge bg-label-secondary">{{ $stu->section }}</span>
                                @endif
                            </td>
                            <td>{{ $stu->father_name ?? 'N/A' }}</td>
                            <td>
                                <div class="fw-semibold text-success">₹{{ number_format($stu->total_fee ?? 0, 2) }}</div>
                            </td>
                            <td>{{ $stu->admission_date ?? date('d M Y', strtotime($stu->created_at)) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bx bx-user-x display-4 mb-3 d-block text-secondary"></i>
                                <h5>No Students Admitted Yet in this Branch</h5>
                                <p>Click the button below to admit the first student.</p>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAdmissionModal">
                                    <i class="bx bx-plus me-1"></i> Admit New Student
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- New Admission Modal -->
<div class="modal fade" id="newAdmissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ url('branch/admission/store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold"><i class="bx bx-user-plus text-primary me-1"></i> Admit New Student ({{ $branch->branch_name }})</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Student First Name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text" name="l_name" class="form-control" placeholder="Student Last Name">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="10-digit mobile" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="student@example.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Course / Class <span class="text-danger">*</span></label>
                            <select name="standard" class="form-select" required>
                                <option value="">-- Select Course --</option>
                                @foreach($courses as $c)
                                    <option value="{{ $c->course_name }}">{{ $c->course_name }}</option>
                                @endforeach
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->class_name }}">{{ $cls->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Roll Number</label>
                            <input type="text" name="roll_no" class="form-control" placeholder="Roll Number">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Father's Name</label>
                            <input type="text" name="father_name" class="form-control" placeholder="Father Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Father's Phone</label>
                            <input type="text" name="father_phone" class="form-control" placeholder="Guardian Phone">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Total Course Fee (₹)</label>
                            <input type="number" name="total_fee" class="form-control" placeholder="e.g. 7500" value="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Admission Date</label>
                            <input type="date" name="admission_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Student Address</label>
                            <textarea name="address" rows="2" class="form-control" placeholder="Full residential address"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-check me-1"></i> Submit Admission</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
