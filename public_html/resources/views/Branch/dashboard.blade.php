@extends('Branch.layouts.master')

@section('title', 'Branch Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Welcome Header -->
    <div class="card shadow-sm border-0 mb-4" style="background: linear-gradient(135deg, #3b1d28 0%, #522737 100%); color: #ffffff;">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-light text-dark mb-2 px-3 py-1 font-monospace">BRANCH CODE: {{ $branch->branch_code ?? 'VCEC-B' . $branch->id }}</span>
                    <h3 class="fw-bold mb-1">{{ $branch->branch_name }}</h3>
                    <p class="mb-0 opacity-75">
                        <i class="bx bx-user me-1"></i> Head: {{ $branch->contact_person ?? 'Branch Head' }} &nbsp;|&nbsp; 
                        <i class="bx bx-map-pin me-1"></i> {{ $branch->address ?? ($branch->city . ', ' . $branch->state) }} &nbsp;|&nbsp; 
                        <i class="bx bx-phone me-1"></i> {{ $branch->phone ?? 'N/A' }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-success px-3 py-2 fs-6">
                        <i class="bx bx-check-shield me-1"></i> Active Branch
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 Stats Cards (STRICTLY THIS BRANCH DATA) -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                        <i class="bx bx-user-pin fs-2"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Branch Students</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ $totalStudents }}</h3>
                        <small class="text-success"><i class="bx bx-check me-1"></i>Enrolled in this branch</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                        <i class="bx bx-chat fs-2"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Branch Enquiries</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ $totalEnquiries }}</h3>
                        <small class="text-muted">Total leads captured</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info">
                        <i class="bx bx-calendar-check fs-2"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Today's Attendance</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ $todayAttendance }}</h3>
                        <small class="text-muted">Present today</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                        <i class="bx bx-rupee fs-2"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Fees Collected</div>
                        <h3 class="fw-bold mb-0 text-dark">₹{{ number_format($totalFees, 2) }}</h3>
                        <small class="text-muted">Total branch revenue</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions by Permitted Modules -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header border-bottom py-3 bg-white">
            <h5 class="card-title mb-0 fw-bold"><i class="bx bx-grid-alt text-primary me-2"></i>Your Authorized Branch Modules</h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                @if(in_array('student_admission', $permissions))
                <div class="col-md-3">
                    <a href="{{ url('branch/admission') }}" class="card text-decoration-none border h-100 p-3 hover-shadow transition">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded bg-primary text-white"><i class="bx bx-user-plus fs-3"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1 text-dark">New Admission</h6>
                                <small class="text-muted">Admit student to this branch</small>
                            </div>
                        </div>
                    </a>
                </div>
                @endif

                @if(in_array('fee_collection', $permissions))
                <div class="col-md-3">
                    <a href="{{ url('branch/fee') }}" class="card text-decoration-none border h-100 p-3 hover-shadow transition">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded bg-success text-white"><i class="bx bx-credit-card fs-3"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1 text-dark">Collect Fees</h6>
                                <small class="text-muted">Record student fee payment</small>
                            </div>
                        </div>
                    </a>
                </div>
                @endif

                @if(in_array('attendance', $permissions))
                <div class="col-md-3">
                    <a href="{{ url('branch/attendance') }}" class="card text-decoration-none border h-100 p-3 hover-shadow transition">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded bg-info text-white"><i class="bx bx-calendar-check fs-3"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1 text-dark">Mark Attendance</h6>
                                <small class="text-muted">Take today's student attendance</small>
                            </div>
                        </div>
                    </a>
                </div>
                @endif

                @if(in_array('front_office', $permissions))
                <div class="col-md-3">
                    <a href="{{ url('branch/enquiry') }}" class="card text-decoration-none border h-100 p-3 hover-shadow transition">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded bg-warning text-white"><i class="bx bx-chat fs-3"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1 text-dark">New Enquiry</h6>
                                <small class="text-muted">Log admission enquiry</small>
                            </div>
                        </div>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Admissions in this Branch -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center bg-white">
            <h5 class="card-title mb-0 fw-bold"><i class="bx bx-time text-primary me-2"></i>Recent Admissions in {{ $branch->branch_name }}</h5>
            @if(in_array('student_admission', $permissions))
            <a href="{{ url('branch/admission') }}" class="btn btn-sm btn-primary">
                <i class="bx bx-plus me-1"></i> Add Admission
            </a>
            @endif
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Adm No</th>
                        <th>Student Name</th>
                        <th>Phone</th>
                        <th>Course / Class</th>
                        <th>Total Fee</th>
                        <th>Admission Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAdmissions as $adm)
                        <tr>
                            <td><span class="badge bg-label-primary font-monospace">{{ $adm->admission_no }}</span></td>
                            <td class="fw-bold text-dark">{{ $adm->name }} {{ $adm->l_name }}</td>
                            <td>{{ $adm->phone }}</td>
                            <td>{{ $adm->standard ?? 'General' }}</td>
                            <td class="text-success fw-semibold">₹{{ number_format($adm->total_fee ?? 0, 2) }}</td>
                            <td>{{ $adm->admission_date ?? date('d M Y', strtotime($adm->created_at)) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bx bx-folder-open fs-3 d-block mb-1"></i>
                                No student admissions recorded yet in this branch.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
