@extends('Admin.layouts.testmaster')
@section('title', 'Branch Analytics - ' . $branch->branch_name)

@section('testcontent')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Breadcrumb & Actions -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light"><a href="{{ url('admin/branches') }}" class="text-muted">Branches</a> /</span> 
                {{ $branch->branch_name }} Analytics
            </h4>
            <div class="text-muted small">
                Branch Code: <span class="badge bg-label-dark me-2">{{ $branch->branch_code ?? 'N/A' }}</span>
                Contact: <strong class="text-dark">{{ $branch->contact_person ?? 'N/A' }}</strong> ({{ $branch->phone ?? 'N/A' }})
                @if($branch->status == 1)
                    <span class="badge bg-success ms-2">Active</span>
                @else
                    <span class="badge bg-danger ms-2">Inactive</span>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('admin/branch/direct-login/' . $branch->id) }}" target="_blank" class="btn btn-outline-info">
                <i class="bx bx-log-in me-1"></i> Open Branch Portal
            </a>
            <a href="{{ url('admin/branches') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Back to Branches
            </a>
        </div>
    </div>

    <!-- Overview Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #696cff !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold d-block mb-1 text-muted">Total Students</span>
                            <h3 class="card-title mb-0 text-primary fw-bold">{{ count($students) }}</h3>
                            <small class="text-muted">Enrolled in this branch</small>
                        </div>
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-primary p-2">
                                <i class="bx bx-user fs-3"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #ffab00 !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold d-block mb-1 text-muted">Enquiries</span>
                            <h3 class="card-title mb-0 text-warning fw-bold">{{ count($enquiries) }}</h3>
                            <small class="text-muted">Front office leads</small>
                        </div>
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-warning p-2">
                                <i class="bx bx-help-circle fs-3"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #71dd37 !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold d-block mb-1 text-muted">Fees Collected</span>
                            <h3 class="card-title mb-0 text-success fw-bold">₹{{ number_format($total_fee_collected, 2) }}</h3>
                            <small class="text-muted">Recorded fee receipts</small>
                        </div>
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-success p-2">
                                <i class="bx bx-wallet fs-3"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0" style="border-left: 4px solid #03c3ec !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="fw-semibold d-block mb-1 text-muted">Today Attendance</span>
                            <h3 class="card-title mb-0 text-info fw-bold">{{ $today_attendance_count }}</h3>
                            <small class="text-muted">Students present today</small>
                        </div>
                        <div class="avatar flex-shrink-0">
                            <span class="avatar-initial rounded bg-label-info p-2">
                                <i class="bx bx-calendar-check fs-3"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tabs -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom p-0">
            <ul class="nav nav-tabs card-header-tabs m-0 px-3" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active py-3 fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-students" role="tab">
                        <i class="bx bx-user me-1"></i> Students ({{ count($students) }})
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link py-3 fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-fees" role="tab">
                        <i class="bx bx-dollar-circle me-1"></i> Fee Collections ({{ count($fees) }})
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link py-3 fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-enquiries" role="tab">
                        <i class="bx bx-phone-call me-1"></i> Enquiries ({{ count($enquiries) }})
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content p-4">
                <!-- Students Tab -->
                <div class="tab-pane fade show active" id="tab-students" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="branchStudentsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Admission No</th>
                                    <th>Roll No</th>
                                    <th>Student Name</th>
                                    <th>Phone</th>
                                    <th>Class / Course</th>
                                    <th>Section</th>
                                    <th>Total Fee</th>
                                    <th>Admission Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $idx => $st)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><span class="badge bg-label-primary">{{ $st->admission_no ?? '-' }}</span></td>
                                        <td><strong>{{ $st->roll_no ?? '-' }}</strong></td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $st->name }} {{ $st->l_name }}</div>
                                            <small class="text-muted">{{ $st->email }}</small>
                                        </td>
                                        <td>{{ $st->phone }}</td>
                                        <td><span class="badge bg-label-info">{{ $st->standard ?? '-' }}</span></td>
                                        <td>{{ $st->section ?? '-' }}</td>
                                        <td class="text-success fw-bold">₹{{ number_format($st->total_fee ?? 0, 2) }}</td>
                                        <td>{{ $st->admission_date ? date('d M Y', strtotime($st->admission_date)) : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">
                                            <i class="bx bx-user-x fs-2 d-block mb-1"></i>
                                            No students enrolled under this branch yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Fees Tab -->
                <div class="tab-pane fade" id="tab-fees" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="branchFeesTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Receipt ID</th>
                                    <th>Student Name</th>
                                    <th>Roll No</th>
                                    <th>Amount Paid</th>
                                    <th>Payment Mode</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fees as $idx => $fee)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td><span class="badge bg-label-dark">#{{ $fee->id }}</span></td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $fee->student_name ?? 'Student #' . $fee->student_id }}</div>
                                            <small class="text-muted">{{ $fee->phone ?? '' }}</small>
                                        </td>
                                        <td>{{ $fee->roll_no ?? '-' }}</td>
                                        <td class="text-success fw-bold">₹{{ number_format($fee->submited_fee ?? 0, 2) }}</td>
                                        <td><span class="badge bg-label-info">{{ $fee->payment_mode ?? 'Cash' }}</span></td>
                                        <td>{{ $fee->date ? date('d M Y', strtotime($fee->date)) : date('d M Y', strtotime($fee->created_at)) }}</td>
                                        <td><span class="badge bg-success">{{ $fee->paid_status ?? 'Paid' }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="bx bx-wallet-alt fs-2 d-block mb-1"></i>
                                            No fee payments recorded for this branch yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Enquiries Tab -->
                <div class="tab-pane fade" id="tab-enquiries" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="branchEnquiriesTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Class / Course</th>
                                    <th>Source</th>
                                    <th>Date</th>
                                    <th>Message / Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($enquiries as $idx => $enq)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $enq->name }}</td>
                                        <td>{{ $enq->phone }}</td>
                                        <td>{{ $enq->email ?? '-' }}</td>
                                        <td><span class="badge bg-label-info">{{ $enq->standard ?? '-' }}</span></td>
                                        <td><span class="badge bg-label-secondary">{{ $enq->source ?? '-' }}</span></td>
                                        <td>{{ $enq->enquiry_date ? date('d M Y', strtotime($enq->enquiry_date)) : '-' }}</td>
                                        <td><small class="text-muted">{{ $enq->message ?? '-' }}</small></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="bx bx-phone-incoming fs-2 d-block mb-1"></i>
                                            No enquiries recorded for this branch yet.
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
@endsection

