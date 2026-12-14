@extends('Admin.layouts.testmaster')

@section('testcontent')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h4 class="fw-bold py-1 mb-1"><span class="text-muted fw-light">Management /</span> Branch Management</h4>
            <p class="text-muted mb-0">Create and manage branches, configure login credentials, and grant granular module access.</p>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <a href="{{ url('branch/login') }}" target="_blank" class="btn btn-outline-primary me-2">
                <i class="bx bx-log-in-circle me-1"></i> Branch Login Portal
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBranchModal">
                <i class="bx bx-plus me-1"></i> Add New Branch
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Branches Table Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">All Institute Branches ({{ count($branches) }})</h5>
            <span class="badge bg-label-info">Strict Data Isolation Enabled</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Branch Details</th>
                        <th>Contact Person</th>
                        <th>Login Credentials</th>
                        <th>Location</th>
                        <th>Allowed Modules</th>
                        <th>Branch Stats</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $index => $branch)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark fs-6">{{ $branch->branch_name }}</div>
                                <span class="badge bg-label-primary font-monospace">{{ $branch->branch_code ?? 'VCEC-B' . $branch->id }}</span>
                            </td>
                            <td>
                                <div><i class="bx bx-user text-muted me-1"></i> {{ $branch->contact_person ?? 'N/A' }}</div>
                                <small class="text-muted"><i class="bx bx-phone text-muted me-1"></i> {{ $branch->phone ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <div><i class="bx bx-envelope text-muted me-1"></i> <span class="fw-semibold">{{ $branch->email }}</span></div>
                                <small class="text-muted"><i class="bx bx-key text-muted me-1"></i> Password: <code class="bg-light px-2 py-0 rounded text-dark">{{ $branch->password }}</code></small>
                            </td>
                            <td>
                                <div>{{ $branch->city ?? '-' }}</div>
                                <small class="text-muted">{{ $branch->state ?? '' }}</small>
                            </td>
                            <td>
                                @php
                                    $modNames = [
                                        'front_office'       => 'Front Office',
                                        'student_admission'  => 'Admission',
                                        'fee_collection'     => 'Fees',
                                        'attendance'         => 'Attendance',
                                        'certificates'       => 'Certificates'
                                    ];
                                @endphp
                                @if(!empty($branch->permissions_array))
                                    <div class="d-flex flex-wrap gap-1" style="max-width: 240px;">
                                        @foreach($branch->permissions_array as $p)
                                            <span class="badge" style="background-color: #f1f5f9; color: #000000 !important; font-weight: 700; border: 1px solid #cbd5e1; font-size: 11px; padding: 4px 8px;">
                                                <i class="bx bx-check text-success me-1"></i>{{ $modNames[$p] ?? ucfirst(str_replace('_', ' ', $p)) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="badge" style="background-color: #fee2e2; color: #991b1b !important; font-weight: 700; border: 1px solid #fca5a5;">No modules allowed</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <span class="text-primary fw-semibold">{{ $branch->student_count }}</span> Students<br>
                                    <span class="text-warning fw-semibold">{{ $branch->enquiry_count }}</span> Enquiries<br>
                                    <span class="text-success fw-semibold">₹{{ number_format($branch->total_fee, 2) }}</span>
                                </div>
                            </td>
                            <td>
                                @if($branch->status == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ url('admin/branch/analytics/' . $branch->id) }}" class="btn btn-sm btn-primary" title="Branch Analytics & All Data" style="white-space: nowrap;">
                                        <i class="bx bx-bar-chart-alt-2 me-1"></i> Analytics
                                    </a>
                                    <a href="{{ url('admin/branch/direct-login/' . $branch->id) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Login as this Branch">
                                        <i class="bx bx-log-in"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-primary edit-branch-btn" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editBranchModal"
                                        data-id="{{ $branch->id }}"
                                        data-name="{{ $branch->branch_name }}"
                                        data-code="{{ $branch->branch_code }}"
                                        data-person="{{ $branch->contact_person }}"
                                        data-phone="{{ $branch->phone }}"
                                        data-email="{{ $branch->email }}"
                                        data-password="{{ $branch->password }}"
                                        data-address="{{ $branch->address }}"
                                        data-city="{{ $branch->city }}"
                                        data-state="{{ $branch->state }}"
                                        data-status="{{ $branch->status }}"
                                        data-permissions="{{ json_encode($branch->permissions_array) }}"
                                        title="Edit Branch">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-branch-btn"
                                        data-id="{{ $branch->id }}"
                                        data-name="{{ $branch->branch_name }}"
                                        title="Delete Branch">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bx bx-buildings display-4 mb-3 d-block text-secondary"></i>
                                    <h5>No Branches Added Yet</h5>
                                    <p class="mb-3">Create your first institute branch to begin delegating operations with full data isolation.</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBranchModal">
                                        <i class="bx bx-plus me-1"></i> Add Branch Now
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

<!-- Add Branch Modal -->
<div class="modal fade" id="addBranchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ url('admin/branch/store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Create Institute Branch</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Branch Name <span class="text-danger">*</span></label>
                            <input type="text" name="branch_name" class="form-control" placeholder="e.g. VCEC City Center Branch" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Branch Code</label>
                            <input type="text" name="branch_code" class="form-control" placeholder="e.g. VCEC-B01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Person / Branch Head</label>
                            <input type="text" name="contact_person" class="form-control" placeholder="Branch Manager Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="Mobile / Landline">
                        </div>

                        <div class="col-12"><hr class="my-2"></div>
                        <h6 class="fw-bold mb-0 text-primary"><i class="bx bx-lock-alt me-1"></i> Branch Portal Login Credentials</h6>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Login Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="branch@vcec.co.in" required>
                            <small class="text-muted">Used to log in at /branch/login</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Login Password <span class="text-danger">*</span></label>
                            <input type="text" name="password" class="form-control" placeholder="Set a secure password" required>
                        </div>

                        <div class="col-12"><hr class="my-2"></div>
                        <h6 class="fw-bold mb-0 text-primary"><i class="bx bx-map-pin me-1"></i> Branch Address</h6>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" placeholder="City">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">State</label>
                            <input type="text" name="state" class="form-control" placeholder="State">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Full Address</label>
                            <textarea name="address" rows="2" class="form-control" placeholder="Premises, Street, Landmark"></textarea>
                        </div>

                        <div class="col-12"><hr class="my-2"></div>
                        <h6 class="fw-bold mb-2 text-primary"><i class="bx bx-shield-quarter me-1"></i> Authorized Module Permissions</h6>
                        <p class="text-muted small mb-3">Select which modules this branch is permitted to view and manage. Data created will remain strictly inside this branch.</p>

                        <div class="col-12">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="front_office" id="p_front_office" checked>
                                        <label class="form-check-label fw-semibold" for="p_front_office">Front Office & Enquiries</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="student_admission" id="p_student_admission" checked>
                                        <label class="form-check-label fw-semibold" for="p_student_admission">Student Admission</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="fee_collection" id="p_fee_collection" checked>
                                        <label class="form-check-label fw-semibold" for="p_fee_collection">Fee Collection</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="attendance" id="p_attendance" checked>
                                        <label class="form-check-label fw-semibold" for="p_attendance">Student Attendance</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="permissions[]" value="certificates" id="p_certificates" checked>
                                        <label class="form-check-label fw-semibold" for="p_certificates">Certificates</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="status" value="1" id="branch_status" checked>
                                <label class="form-check-label fw-semibold text-success" for="branch_status">
                                    Active (Branch can log in and manage data)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Save Branch</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Branch Modal -->
<div class="modal fade" id="editBranchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ url('admin/branch/update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold"><i class="bx bx-edit text-primary me-1"></i> Edit Branch Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Branch Name <span class="text-danger">*</span></label>
                            <input type="text" name="branch_name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Branch Code</label>
                            <input type="text" name="branch_code" id="edit_code" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Person</label>
                            <input type="text" name="contact_person" id="edit_person" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" id="edit_phone" class="form-control">
                        </div>

                        <div class="col-12"><hr class="my-2"></div>
                        <h6 class="fw-bold mb-0 text-primary"><i class="bx bx-lock-alt me-1"></i> Login Credentials</h6>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Login Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Login Password <span class="text-danger">*</span></label>
                            <input type="text" name="password" id="edit_password" class="form-control" required>
                        </div>

                        <div class="col-12"><hr class="my-2"></div>
                        <h6 class="fw-bold mb-0 text-primary"><i class="bx bx-map-pin me-1"></i> Address</h6>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" id="edit_city" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">State</label>
                            <input type="text" name="state" id="edit_state" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Full Address</label>
                            <textarea name="address" id="edit_address" rows="2" class="form-control"></textarea>
                        </div>

                        <div class="col-12"><hr class="my-2"></div>
                        <h6 class="fw-bold mb-2 text-primary"><i class="bx bx-shield-quarter me-1"></i> Module Permissions</h6>

                        <div class="col-12">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input edit-perm" type="checkbox" name="permissions[]" value="front_office" id="edit_p_front_office">
                                        <label class="form-check-label fw-semibold" for="edit_p_front_office">Front Office</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input edit-perm" type="checkbox" name="permissions[]" value="student_admission" id="edit_p_student_admission">
                                        <label class="form-check-label fw-semibold" for="edit_p_student_admission">Student Admission</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input edit-perm" type="checkbox" name="permissions[]" value="fee_collection" id="edit_p_fee_collection">
                                        <label class="form-check-label fw-semibold" for="edit_p_fee_collection">Fee Collection</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input edit-perm" type="checkbox" name="permissions[]" value="attendance" id="edit_p_attendance">
                                        <label class="form-check-label fw-semibold" for="edit_p_attendance">Attendance</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input edit-perm" type="checkbox" name="permissions[]" value="certificates" id="edit_p_certificates">
                                        <label class="form-check-label fw-semibold" for="edit_p_certificates">Certificates</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="status" value="1" id="edit_status">
                                <label class="form-check-label fw-semibold text-success" for="edit_status">
                                    Active Status
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-check me-1"></i> Update Branch</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Form (Hidden) -->
<form id="deleteBranchForm" action="{{ url('admin/branch/delete') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="id" id="delete_id">
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit button click handler
    document.querySelectorAll('.edit-branch-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_code').value = this.dataset.code || '';
            document.getElementById('edit_person').value = this.dataset.person || '';
            document.getElementById('edit_phone').value = this.dataset.phone || '';
            document.getElementById('edit_email').value = this.dataset.email;
            document.getElementById('edit_password').value = this.dataset.password;
            document.getElementById('edit_address').value = this.dataset.address || '';
            document.getElementById('edit_city').value = this.dataset.city || '';
            document.getElementById('edit_state').value = this.dataset.state || '';
            document.getElementById('edit_status').checked = (this.dataset.status == '1');

            // Permissions
            var perms = [];
            try {
                perms = JSON.parse(this.dataset.permissions) || [];
            } catch (e) {
                perms = [];
            }

            document.querySelectorAll('.edit-perm').forEach(function(chk) {
                chk.checked = perms.includes(chk.value);
            });
        });
    });

    // Delete confirmation
    document.querySelectorAll('.delete-branch-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var branchName = this.dataset.name;
            var branchId = this.dataset.id;
            if (confirm('Are you sure you want to delete branch: ' + branchName + '? All branch records will be removed.')) {
                document.getElementById('delete_id').value = branchId;
                document.getElementById('deleteBranchForm').submit();
            }
        });
    });
});
</script>
@endsection

