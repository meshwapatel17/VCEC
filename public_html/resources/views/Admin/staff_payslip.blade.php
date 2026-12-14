<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Payslip - {{ $staff->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
      <link rel="icon" type="image/png" href="https://ascentinstitute.co.in/storage/logo/6a8ee86290ba5.jpeg?v=a1e28a9e01323bc0d5cc0f845640b665">
      <link rel="shortcut icon" href="https://ascentinstitute.co.in/storage/logo/6a8ee86290ba5.jpeg?v=a1e28a9e01323bc0d5cc0f845640b665">
      <link rel="apple-touch-icon" href="https://ascentinstitute.co.in/storage/logo/6a8ee86290ba5.jpeg?v=a1e28a9e01323bc0d5cc0f845640b665">
    <style>
        body { background-color: #eef2f5; font-family: 'Inter', sans-serif; color: #333; }
        .payslip-box { max-width: 800px; margin: 30px auto; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border: 1px solid #dcdcdc; }
        .company-header { border-bottom: 2px solid #1e293b; padding-bottom: 20px; margin-bottom: 25px; }
        .payslip-title { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #475569; background: #f1f5f9; padding: 6px 12px; border-radius: 4px; display: inline-block; margin-bottom: 20px; }
        
        .info-table th { background-color: #f8fafc !important; color: #475569; font-size: 13px; font-weight: 600; width: 25%; }
        .info-table td { font-size: 14px; color: #1e293b; width: 25%; }
        
        .earnings-table th { background-color: #1e293b !important; color: #fff !important; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        .earnings-table td { font-size: 14px; padding: 12px; }
        
        .net-pay-box { background-color: #f0fdf4; border: 1px solid #bbf7d0; padding: 15px 20px; border-radius: 6px; margin-top: 20px; }
        
        @media print {
            body { background-color: #fff; }
            .payslip-box { box-shadow: none; border: none; margin: 0; max-width: 100%; padding: 10px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="payslip-box">
    
    <!-- Action Button -->
    <div class="d-flex justify-content-end mb-3 no-print">
        <button onclick="window.print()" class="btn btn-dark btn-sm px-4 fw-semibold">Print Payslip</button>
    </div>

    <!-- Header Section -->
    <div class="company-header d-flex justify-content-between align-items-center">
        <div>
            @if(!empty($school->logo))
                <img src="{{ $school->logo }}" style="max-height: 60px;" alt="Logo" class="mb-2">
            @endif
            <h3 class="fw-bold text-uppercase m-0" style="color: #1e293b; font-size: 22px;">{{ $school->business_name ?? 'Institute Name' }}</h3>
        </div>
        <div class="text-end">
            <span class="payslip-title">Salary Statement</span>
            <p class="mb-0 text-muted small fw-semibold">For the Period: <strong>{{ DateTime::createFromFormat('!m', $month)->format('F') }} {{ $year }}</strong></p>
        </div>
    </div>

    <!-- Employee Information Grid -->
    <table class="table table-bordered info-table mb-4">
        <tr>
            <th>Employee Name</th>
            <td class="fw-bold">{{ $staff->name }}</td>
            <th>Employee ID</th>
            <td>EMP-{{ str_pad($staff->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <th>Designation</th>
            <td>{{ $staff->role }}</td>
            <th>Employment Type</th>
            <td><span class="badge bg-secondary">{{ $staff->employment_type }}</span></td>
        </tr>
        <tr>
            <th>Email Address</th>
            <td>{{ $staff->email }}</td>
            <th>Contact Number</th>
            <td>{{ $staff->phone }}</td>
        </tr>
    </table>

    <!-- Earnings Breakdown Table -->
    <table class="table table-bordered earnings-table mb-4">
        <thead>
            <tr>
                <th width="50%">Earnings / Particulars</th>
                <th width="25%" class="text-center">Calculation Basis</th>
                <th width="25%" class="text-end">Amount (INR)</th>
            </tr>
        </thead>
        <tbody>
            @if($staff->employment_type === 'Full Time')
                <tr>
                    <td>
                        <span class="fw-semibold">Basic Monthly Salary</span>
                        <div class="text-muted small">Standard full-time wage structure</div>
                    </td>
                    <td class="text-center align-middle">Monthly Basis</td>
                    <td class="text-end align-middle">₹ {{ number_format($staff->full_time_salary, 2) }}</td>
                </tr>
                <tr>
                    <td>
                        <span class="fw-semibold">Attendance Factor</span>
                        <div class="text-muted small">Present: {{ $presentDays }} out of {{ $daysInMonth }} days</div>
                    </td>
                    <td class="text-center align-middle">{{ $presentDays }} / {{ $daysInMonth }} Days</td>
                    <td class="text-end align-middle text-success fw-semibold">Calculated Pro-rata</td>
                </tr>
            @else
                <tr>
                    <td>
                        <span class="fw-semibold">Lecture Remuneration</span>
                        <div class="text-muted small">Paid per lecture conducted</div>
                    </td>
                    <td class="text-center align-middle">{{ $presentDays }} Lectures</td>
                    <td class="text-end align-middle">₹ {{ number_format($staff->lecture_salary, 2) }} / lec</td>
                </tr>
            @endif
        </tbody>
    </table>

    <!-- Net Pay Summary Box -->
    <div class="net-pay-box d-flex justify-content-between align-items-center">
        <div>
            <h6 class="text-success fw-bold mb-1 text-uppercase" style="font-size: 13px; letter-spacing: 0.5px;">Net Payable Salary</h6>
            <span class="text-muted small">Computed automatically based on verified staff attendance logs.</span>
        </div>
        <div class="text-end">
            <h3 class="text-success fw-bold m-0">₹ {{ number_format($calculatedSalary, 2) }}</h3>
        </div>
    </div>

    <!-- Signatures Section -->
    <div class="row mt-5 pt-4">
        <div class="col-6 text-center">
            <div style="border-top: 1px dashed #94a3b8; width: 60%; margin: 0 auto 8px;"></div>
            <p class="fw-semibold text-secondary small mb-0">Employee Signature</p>
        </div>
        <div class="col-6 text-center">
            <div style="border-top: 1px dashed #94a3b8; width: 60%; margin: 0 auto 8px;"></div>
            <p class="fw-semibold text-secondary small mb-0">Authorized Signatory</p>
        </div>
    </div>

    <div class="text-center mt-4 pt-3 border-top">
        <p class="text-muted" style="font-size: 11px;">This is a system-generated document verified via Digital ERP and requires no manual sign-off.</p>
    </div>

</div>

</body>
</html>