@if(Session::get('admin_login'))
 @foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')

<div class="layout-page">
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap">
          <h4 class="m-0 fw-bold text-dark">Staff Attendance & Payroll Calculation</h4>
          
          <!-- Month & Year Filter Form -->
          <form method="GET" action="{{ route('admin.payroll') }}" class="d-flex gap-2 mt-2 mt-md-0">
            <select name="month" class="form-control form-control-sm">
              @for ($m = 1; $m <= 12; $m++)
                <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
                  {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                </option>
              @endfor
            </select>

            <select name="year" class="form-control form-control-sm">
              @for ($y = date('Y'); $y >= date('Y') - 3; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
              @endfor
            </select>

            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
          </form>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Staff Name</th>
                  <th>Role</th>
                  <th>Employment Type</th>
                  <th>Base Rate / Salary</th>
                  <th>Days Present</th>
                  <th>Net Payable Payout</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($payrollData as $key => $row)
                  <tr>
                    <td>{{ $key + 1 }}</td>
                    <td class="fw-bold">{{ $row['name'] }}</td>
                    <td><span class="badge bg-label-primary">{{ $row['role'] }}</span></td>
                    <td>{{ $row['employment_type'] }}</td>
                    <td>₹ {{ number_format($row['base_salary'], 2) }}</td>
                    <td><span class="badge bg-success">{{ $row['present_days'] }} Days</span></td>
                    <td class="fw-bold text-success">₹ {{ number_format($row['total_payout'], 2) }}</td>
                    <td>
                      <a href="{{ route('admin.payroll.payslip', ['id' => $row['id'], 'month' => $month, 'year' => $year]) }}" target="_blank" class="btn btn-sm btn-info text-white">
                        <i class="bx bx-receipt me-1"></i> Payslip
                      </a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="text-center py-4 text-muted">No staff attendance records found for this period.</td>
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