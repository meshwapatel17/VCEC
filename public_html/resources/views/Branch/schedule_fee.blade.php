@extends('Branch.layouts.master')

@section('title', 'Fee Collection')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h4 class="fw-bold py-1 mb-1"><span class="text-muted fw-light">Operations /</span> Fee Collection</h4>
            <p class="text-muted mb-0">Record and monitor fee collections for students enrolled at <strong>{{ $branch->branch_name }}</strong>.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#collectFeeModal">
                <i class="bx bx-plus me-1"></i> Collect Student Fee
            </button>
        </div>
    </div>

    <!-- Fee Collection History Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center bg-white">
            <h5 class="card-title mb-0 fw-bold">Fee Transaction History ({{ count($feeRecords) }})</h5>
            <span class="badge bg-label-success">Total: ₹{{ number_format($feeRecords->sum('submited_fee'), 2) }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Receipt No</th>
                        <th>Student Details</th>
                        <th>Course / Class</th>
                        <th>Amount Paid</th>
                        <th>Payment Mode</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feeRecords as $index => $fee)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-label-primary font-monospace">REC-{{ str_pad($fee->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <div class="fw-bold text-dark">{{ $fee->student_name }}</div>
                                <small class="text-muted font-monospace">Adm: {{ $fee->admission_no }}</small>
                            </td>
                            <td><span class="badge bg-label-info">{{ $fee->standard ?? 'General' }}</span></td>
                            <td>
                                <span class="fw-bold text-success fs-6">₹{{ number_format($fee->submited_fee, 2) }}</span>
                            </td>
                            <td><span class="badge bg-label-secondary">{{ $fee->payment_mode ?? 'Cash' }}</span></td>
                            <td>{{ $fee->date ?? date('d M Y', strtotime($fee->created_at)) }}</td>
                            <td><span class="badge bg-success">{{ $fee->paid_status ?? 'Paid' }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bx bx-receipt display-4 mb-3 d-block text-secondary"></i>
                                <h5>No Fee Payments Recorded Yet</h5>
                                <p>Click below to record the first fee payment for a student of this branch.</p>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#collectFeeModal">
                                    <i class="bx bx-plus me-1"></i> Collect Fee Now
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Collect Fee Modal -->
<div class="modal fade" id="collectFeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ url('branch/fee/store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold"><i class="bx bx-credit-card text-success me-1"></i> Collect Student Fee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Branch Student <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select" required>
                            <option value="">-- Choose Student --</option>
                            @foreach($students as $s)
                                <option value="{{ $s->id }}">{{ $s->name }} {{ $s->l_name }} ({{ $s->admission_no }} - {{ $s->standard }})</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Only students admitted under {{ $branch->branch_name }} are listed.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount to Collect (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="submited_fee" class="form-control" placeholder="e.g. 2500" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Payment Date</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Payment Mode</label>
                            <select name="payment_mode" class="form-select">
                                <option value="Cash">Cash</option>
                                <option value="UPI / Online">UPI / Online</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="bx bx-check me-1"></i> Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
