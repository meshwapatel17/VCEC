@extends('Branch.layouts.master')

@section('title', 'Admission Enquiries')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h4 class="fw-bold py-1 mb-1"><span class="text-muted fw-light">Front Office /</span> Admission Enquiries</h4>
            <p class="text-muted mb-0">Record and follow up on admission enquiries at <strong>{{ $branch->branch_name }}</strong>.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newEnquiryModal">
                <i class="bx bx-plus me-1"></i> Add New Enquiry
            </button>
        </div>
    </div>

    <!-- Enquiries Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center bg-white">
            <h5 class="card-title mb-0 fw-bold">Branch Enquiries ({{ count($enquiries) }})</h5>
            <span class="badge bg-label-info">{{ $branch->branch_name }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Prospect Name</th>
                        <th>Phone Number</th>
                        <th>Email</th>
                        <th>Course / Class</th>
                        <th>Source</th>
                        <th>Enquiry Date</th>
                        <th>Remarks / Message</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enquiries as $index => $enq)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $enq->name }}</td>
                            <td><i class="bx bx-phone text-muted me-1"></i> {{ $enq->phone }}</td>
                            <td>{{ $enq->email ?? '-' }}</td>
                            <td><span class="badge bg-label-info">{{ $enq->standard ?? 'General' }}</span></td>
                            <td><span class="badge bg-label-secondary">{{ $enq->source ?? 'Walk-In' }}</span></td>
                            <td>{{ $enq->enquiry_date ?? date('d M Y', strtotime($enq->created_at)) }}</td>
                            <td><small class="text-muted text-truncate d-inline-block" style="max-width: 250px;">{{ $enq->message ?? '-' }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bx bx-chat display-4 mb-2 d-block text-secondary"></i>
                                <h5>No Enquiries Logged Yet</h5>
                                <p>Record potential student inquiries for this branch.</p>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newEnquiryModal">
                                    <i class="bx bx-plus me-1"></i> Add Enquiry Now
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Enquiry Modal -->
<div class="modal fade" id="newEnquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ url('branch/enquiry/store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Record Admission Enquiry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Prospect / Student Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="10-digit mobile" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Course Interested In</label>
                            <input type="text" name="standard" class="form-control" placeholder="e.g. ADCA, Tally">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Enquiry Source</label>
                            <select name="source" class="form-select">
                                <option value="Walk-In">Walk-In</option>
                                <option value="Online / Website">Online / Website</option>
                                <option value="Phone Call">Phone Call</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Reference">Reference</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Enquiry Date</label>
                        <input type="date" name="enquiry_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">Notes / Remarks</label>
                        <textarea name="message" rows="2" class="form-control" placeholder="Notes about student requirements"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-check me-1"></i> Save Enquiry</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
