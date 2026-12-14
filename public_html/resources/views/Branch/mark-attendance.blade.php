@extends('Branch.layouts.master')

@section('title', 'Mark Attendance')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h4 class="fw-bold py-1 mb-1"><span class="text-muted fw-light">Operations /</span> Student Attendance</h4>
            <p class="text-muted mb-0">Record daily attendance for students of <strong>{{ $branch->branch_name }}</strong>.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <form method="GET" action="{{ url('branch/attendance') }}" class="d-inline-flex gap-2">
                <input type="date" name="date" class="form-control" value="{{ $date }}" onchange="this.form.submit()">
                <button type="submit" class="btn btn-outline-primary">Load</button>
            </form>
        </div>
    </div>

    <!-- Attendance Form Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center bg-white">
            <h5 class="card-title mb-0 fw-bold">Attendance Sheet for {{ date('d F Y', strtotime($date)) }}</h5>
            <span class="badge bg-label-info">{{ count($students) }} Enrolled Students</span>
        </div>
        <form action="{{ url('branch/attendance/store') }}" method="POST">
            @csrf
            <input type="hidden" name="attendance_date" value="{{ $date }}">
            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Adm No</th>
                            <th>Student Name</th>
                            <th>Course</th>
                            <th class="text-center" style="width: 320px;">Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $stu)
                            @php
                                $val = $existing[$stu->id] ?? 'Present';
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge bg-label-primary font-monospace">{{ $stu->admission_no }}</span></td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $stu->name }} {{ $stu->l_name }}</div>
                                    <small class="text-muted">Roll: {{ $stu->roll_no ?? 'N/A' }}</small>
                                </td>
                                <td><span class="badge bg-label-info">{{ $stu->standard ?? 'General' }}</span></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group" aria-label="Attendance">
                                        <input type="radio" class="btn-check" name="attendance[{{ $stu->id }}]" id="p_{{ $stu->id }}" value="Present" {{ $val === 'Present' ? 'checked' : '' }}>
                                        <label class="btn btn-sm btn-outline-success" for="p_{{ $stu->id }}">Present</label>

                                        <input type="radio" class="btn-check" name="attendance[{{ $stu->id }}]" id="a_{{ $stu->id }}" value="Absent" {{ $val === 'Absent' ? 'checked' : '' }}>
                                        <label class="btn btn-sm btn-outline-danger" for="a_{{ $stu->id }}">Absent</label>

                                        <input type="radio" class="btn-check" name="attendance[{{ $stu->id }}]" id="l_{{ $stu->id }}" value="Late" {{ $val === 'Late' ? 'checked' : '' }}>
                                        <label class="btn btn-sm btn-outline-warning" for="l_{{ $stu->id }}">Late</label>

                                        <input type="radio" class="btn-check" name="attendance[{{ $stu->id }}]" id="h_{{ $stu->id }}" value="Half Day" {{ $val === 'Half Day' ? 'checked' : '' }}>
                                        <label class="btn btn-sm btn-outline-secondary" for="h_{{ $stu->id }}">Half Day</label>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bx bx-calendar-x display-4 mb-2 d-block text-secondary"></i>
                                    <h5>No Students Found in this Branch</h5>
                                    <p>Admit students to this branch before taking attendance.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(count($students) > 0)
            <div class="card-footer border-top bg-light text-end py-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i> Save Attendance for {{ date('d M Y', strtotime($date)) }}
                </button>
            </div>
            @endif
        </form>
    </div>
</div>
@endsection
