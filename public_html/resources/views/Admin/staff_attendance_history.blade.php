@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')

<div class="layout-page">
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <div>
            <h4 class="m-0 fw-bold text-dark">Attendance History: {{ $staff->name }}</h4>
            <span class="badge bg-primary mt-1">{{ $staff->role }}</span> | <span class="text-muted small">EMP-{{ str_pad($staff->id, 4, '0', STR_PAD_LEFT) }}</span>
          </div>
          <div>
            <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary">Back</a>
          </div>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle" width="100%" cellspacing="0">
              <thead>
                <tr class="table-secondary">
                  <th>#</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Punch In</th>
                  <th>Punch Out</th>
                </tr>
              </thead>
              <tbody>
                @forelse($attendanceLogs as $key => $log)
                  <tr>
                    <td>{{ $key + 1 }}</td>
                    <td class="fw-semibold">{{ \Carbon\Carbon::parse($log->attendance_date)->format('d M Y (l)') }}</td>
                    <td>
                      @if($log->attendance_value == 'Present')
                        <span class="badge bg-success">Present</span>
                      @elseif($log->attendance_value == 'Absent')
                        <span class="badge bg-danger">Absent</span>
                      @elseif($log->attendance_value == 'Half Day')
                        <span class="badge bg-warning text-dark">Half Day</span>
                      @else
                        <span class="badge bg-info">On Leave</span>
                      @endif
                    </td>
                    <td>{{ $log->punch_in ?? '-' }}</td>
                    <td>{{ $log->punch_out ?? '-' }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No attendance history records found for this staff member.</td>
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
@endforeach
@else
 <script>window.location = "{{ url('admin/login')}}";</script> 
@endif