@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $studentlogin)

@extends('Admin.student.master')

@section('title', 'Leave Requests')

@section('testcontent')
@php
$currentDateTime = \Carbon\Carbon::now();

$studentDetails = DB::table('app_program_enquiries')
    ->where('id', $studentlogin->id)
    ->first();

$studentName = $studentDetails->name
    ?? $studentlogin->name
    ?? 'Student';

$affiliateId = $studentDetails->affiliate_id
    ?? $studentlogin->affiliate_id;

$studentId = $studentDetails->id
    ?? $studentlogin->id;

$allLeaves = DB::table('app_program_student_leave_request')
    ->where('student_id', $studentId)
    ->orderByDesc('id')
    ->get();

$totalLeaves = $allLeaves->count();
$pendingLeaves = $allLeaves->where('leave_status', 'Pending')->count();
$approvedLeaves = $allLeaves->where('leave_status', 'Approved')->count();
$rejectedLeaves = $allLeaves->filter(function ($leave) {
    return in_array($leave->leave_status, ['Disapproved', 'Rejected']);
})->count();
@endphp

@push('styles')
<style>
.student-leave-page{
    --leave-primary:var(--student-primary,#5f63f2);
    --leave-primary-dark:var(--student-primary-dark,#484dcf);
    --leave-primary-soft:var(--student-primary-soft,#eef0ff);
    --leave-heading:#172033;
    --leave-text:#526076;
    --leave-muted:#8a94a6;
    --leave-border:#e5eaf1;
    --leave-success:#16a66a;
    --leave-warning:#f59e0b;
    --leave-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.student-leave-page *{
    box-sizing:border-box;
}

.leave-hero{
    position:relative;
    min-height:176px;
    padding:24px 27px;
    overflow:hidden;
    display:grid;
    grid-template-columns:minmax(0,1fr) 225px;
    align-items:center;
    gap:22px;
    border-radius:24px;
    color:#fff;
    background:
        radial-gradient(circle at 12% 12%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--leave-primary),var(--leave-primary-dark));
    box-shadow:0 20px 48px color-mix(in srgb,var(--leave-primary) 24%,transparent);
}

.leave-hero::after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-105px;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.leave-hero-content,
.leave-hero-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.leave-hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:7px 11px;
    border:1px solid rgba(255,255,255,.24);
    border-radius:999px;
    background:rgba(255,255,255,.12);
    font-size:10px;
    font-weight:800;
    letter-spacing:.07em;
    text-transform:uppercase;
}

.leave-hero h1{
    margin:14px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,38px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.leave-hero p{
    max-width:650px;
    margin:9px 0 0;
    color:rgba(255,255,255,.84);
    font-size:13px;
    line-height:1.7;
}

.leave-hero-meta{
    margin-top:15px;
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    color:rgba(255,255,255,.84);
    font-size:11px;
    font-weight:700;
}

.leave-hero-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.leave-hero-visual{
    display:flex;
    justify-content:center;
}

.leave-hero-visual img{
    width:min(205px,100%);
    max-height:138px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.leave-summary-grid{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px;
}

.leave-summary-card{
    min-width:0;
    padding:17px;
    display:flex;
    align-items:center;
    gap:13px;
    border:1px solid var(--leave-border);
    border-radius:18px;
    background:#fff;
    box-shadow:0 12px 30px rgba(16,24,40,.055);
}

.leave-summary-icon{
    width:48px;
    height:48px;
    flex:0 0 48px;
    display:grid;
    place-items:center;
    border-radius:15px;
    color:var(--leave-primary);
    background:var(--leave-primary-soft);
    font-size:22px;
}

.leave-summary-icon.pending{
    color:var(--leave-warning);
    background:#fff6e6;
}

.leave-summary-icon.approved{
    color:var(--leave-success);
    background:#eaf9f3;
}

.leave-summary-icon.rejected{
    color:var(--leave-danger);
    background:#fff0f3;
}

.leave-summary-card small{
    display:block;
    color:var(--leave-muted);
    font-size:10px;
    font-weight:800;
    text-transform:uppercase;
}

.leave-summary-card strong{
    display:block;
    margin-top:4px;
    color:var(--leave-heading);
    font-size:24px;
    line-height:1;
}

.leave-list-card{
    overflow:hidden;
    border:1px solid var(--leave-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.leave-card-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--leave-border);
}

.leave-card-header h2{
    margin:0;
    color:var(--leave-heading);
    font-size:19px;
    font-weight:800;
    letter-spacing:-.025em;
}

.leave-card-header p{
    margin:4px 0 0;
    color:var(--leave-muted);
    font-size:11px;
}

.leave-card-header .btn-primary{
    border-color:var(--leave-primary);
    background:linear-gradient(135deg,var(--leave-primary),var(--leave-primary-dark));
}

.leave-toolbar{
    padding:16px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--leave-border);
}

.leave-search{
    position:relative;
    width:min(380px,100%);
}

.leave-search i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:var(--leave-muted);
    font-size:18px;
}

.leave-search input{
    width:100%;
    min-height:44px;
    padding:9px 14px 9px 42px;
    border:1px solid var(--leave-border);
    border-radius:12px;
    color:var(--leave-heading);
    background:#fff;
    outline:0;
}

.leave-search input:focus{
    border-color:var(--leave-primary);
    box-shadow:0 0 0 4px var(--leave-primary-soft);
}

.leave-filter{
    min-width:170px;
}

.leave-grid{
    padding:20px;
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
}

.leave-item{
    min-width:0;
    overflow:hidden;
    border:1px solid var(--leave-border);
    border-radius:18px;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
    transition:.18s ease;
}

.leave-item:hover{
    transform:translateY(-3px);
    border-color:color-mix(in srgb,var(--leave-primary) 24%,var(--leave-border));
    box-shadow:0 15px 30px rgba(16,24,40,.08);
}

.leave-item-head{
    padding:16px 17px;
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:12px;
    border-bottom:1px solid var(--leave-border);
}

.leave-item-head h3{
    margin:0;
    color:var(--leave-heading);
    font-size:15px;
    font-weight:800;
    line-height:1.4;
}

.leave-status{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:6px 9px;
    border-radius:999px;
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
    white-space:nowrap;
}

.leave-status.pending{
    color:#b56d00;
    background:#fff4d6;
}

.leave-status.approved{
    color:#087a4b;
    background:#e6f8ef;
}

.leave-status.rejected{
    color:#c83b52;
    background:#fff0f3;
}

.leave-item-body{
    padding:16px 17px;
}

.leave-meta-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:10px;
}

.leave-meta-box{
    min-width:0;
    padding:11px;
    border-radius:12px;
    background:#f8fafc;
}

.leave-meta-box small{
    display:block;
    color:var(--leave-muted);
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
}

.leave-meta-box strong{
    display:block;
    margin-top:4px;
    overflow:hidden;
    color:var(--leave-heading);
    font-size:11px;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.leave-reason{
    margin-top:13px;
    padding:12px;
    border-left:3px solid var(--leave-primary);
    border-radius:10px;
    color:var(--leave-text);
    background:var(--leave-primary-soft);
    font-size:11px;
    line-height:1.6;
}

.leave-empty{
    grid-column:1/-1;
    padding:50px 20px;
    border:1px dashed var(--leave-border);
    border-radius:18px;
    color:var(--leave-muted);
    text-align:center;
    background:#fbfcff;
}

.leave-empty i{
    display:block;
    margin-bottom:10px;
    color:var(--leave-primary);
    font-size:36px;
}

.leave-modal .modal-content{
    border-radius:20px;
}

.leave-modal .modal-header{
    padding:17px 19px;
}

.leave-modal .modal-body{
    padding:19px;
}

.leave-modal .modal-footer{
    padding:14px 19px;
}

.leave-form-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}

.leave-form-group.full{
    grid-column:1/-1;
}

.leave-form-group label{
    display:block;
    margin-bottom:6px;
    color:#344054;
    font-size:11px;
    font-weight:800;
}

.leave-form-group textarea{
    min-height:100px;
    resize:vertical;
}

.leave-submit-btn{
    border-color:var(--leave-primary);
    background:linear-gradient(135deg,var(--leave-primary),var(--leave-primary-dark));
}

@media(max-width:1000px){
    .leave-summary-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .leave-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:700px){
    .leave-hero{
        grid-template-columns:1fr;
    }

    .leave-hero-visual{
        display:none;
    }

    .leave-toolbar{
        align-items:flex-start;
        flex-direction:column;
    }

    .leave-search,
    .leave-filter{
        width:100%;
    }
}

@media(max-width:600px){
    .leave-hero{
        padding:21px 18px;
    }

    .leave-summary-grid{
        grid-template-columns:1fr;
    }

    .leave-card-header{
        align-items:flex-start;
        flex-direction:column;
    }

    .leave-grid{
        padding:15px;
    }

    .leave-meta-grid,
    .leave-form-grid{
        grid-template-columns:1fr;
    }

    .leave-form-group.full{
        grid-column:auto;
    }
}
</style>
@endpush

<div class="student-leave-page">
    <section class="leave-hero">
        <div class="leave-hero-content">
            <span class="leave-hero-badge">
                <i class="bx bx-calendar-x"></i>
                Leave Management
            </span>

            <h1>Leave Requests</h1>

            <p>
                Apply for leave, track approval status and review your leave
                history from one place.
            </p>

            <div class="leave-hero-meta">
                <span>
                    <i class="bx bx-user"></i>
                    {{ $studentName }}
                </span>

                <span>
                    <i class="bx bx-calendar"></i>
                    {{ $currentDateTime->format('l, d F Y') }}
                </span>
            </div>
        </div>

        <div class="leave-hero-visual">
            <img
                src="/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="Leave requests"
            >
        </div>
    </section>

    <section class="leave-summary-grid">
        <div class="leave-summary-card">
            <span class="leave-summary-icon">
                <i class="bx bx-list-ul"></i>
            </span>
            <span>
                <small>Total Requests</small>
                <strong>{{ $totalLeaves }}</strong>
            </span>
        </div>

        <div class="leave-summary-card">
            <span class="leave-summary-icon pending">
                <i class="bx bx-time-five"></i>
            </span>
            <span>
                <small>Pending</small>
                <strong>{{ $pendingLeaves }}</strong>
            </span>
        </div>

        <div class="leave-summary-card">
            <span class="leave-summary-icon approved">
                <i class="bx bx-check-circle"></i>
            </span>
            <span>
                <small>Approved</small>
                <strong>{{ $approvedLeaves }}</strong>
            </span>
        </div>

        <div class="leave-summary-card">
            <span class="leave-summary-icon rejected">
                <i class="bx bx-x-circle"></i>
            </span>
            <span>
                <small>Rejected</small>
                <strong>{{ $rejectedLeaves }}</strong>
            </span>
        </div>
    </section>

    <section class="leave-list-card">
        <div class="leave-card-header">
            <div>
                <h2>Leave History</h2>
                <p>All leave requests submitted from your student account</p>
            </div>

            <button
                type="button"
                class="btn btn-primary"
                id="openLeaveModal"
            >
                <i class="bx bx-plus"></i>
                Apply Leave
            </button>
        </div>

        <div class="leave-toolbar">
            <div class="leave-search">
                <i class="bx bx-search"></i>
                <input
                    type="search"
                    id="leaveSearch"
                    placeholder="Search by reason or date..."
                >
            </div>

            <select class="form-select leave-filter" id="leaveStatusFilter">
                <option value="">All Status</option>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Disapproved">Rejected</option>
            </select>
        </div>

        <div class="leave-grid" id="leaveGrid">
            @forelse($allLeaves as $leave)
                @php
                    $status = $leave->leave_status ?? 'Pending';
                    $statusClass = $status === 'Approved'
                        ? 'approved'
                        : (in_array($status, ['Disapproved', 'Rejected'])
                            ? 'rejected'
                            : 'pending');
                @endphp

                <article
                    class="leave-item"
                    data-status="{{ $status }}"
                    data-search="{{ strtolower(($leave->reason ?? '') . ' ' . ($leave->apply_date ?? '') . ' ' . ($leave->leave_from ?? '') . ' ' . ($leave->leave_to ?? '')) }}"
                >
                    <div class="leave-item-head">
                        <h3>{{ $leave->reason ?: 'Leave Request' }}</h3>

                        <span class="leave-status {{ $statusClass }}">
                            {{ $status === 'Disapproved' ? 'Rejected' : $status }}
                        </span>
                    </div>

                    <div class="leave-item-body">
                        <div class="leave-meta-grid">
                            <div class="leave-meta-box">
                                <small>Apply Date</small>
                                <strong>{{ $leave->apply_date ?: '-' }}</strong>
                            </div>

                            <div class="leave-meta-box">
                                <small>Leave From</small>
                                <strong>{{ $leave->leave_from ?: '-' }}</strong>
                            </div>

                            <div class="leave-meta-box">
                                <small>Leave To</small>
                                <strong>{{ $leave->leave_to ?: '-' }}</strong>
                            </div>
                        </div>

                        <div class="leave-reason">
                            {{ $leave->reason ?: 'No reason provided.' }}
                        </div>
                    </div>
                </article>
            @empty
                <div class="leave-empty">
                    <i class="bx bx-calendar-x"></i>
                    No leave requests have been submitted.
                </div>
            @endforelse
        </div>
    </section>
</div>

<div
    class="modal fade leave-modal"
    id="applyLeaveModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="addLeaveForm">
                @csrf

                <input
                    type="hidden"
                    name="student_id"
                    value="{{ $studentId }}"
                >

                <input
                    type="hidden"
                    name="affiliate_id"
                    value="{{ $affiliateId }}"
                >

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">Apply for Leave</h5>
                        <small class="text-muted">
                            Enter the leave period and reason.
                        </small>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body">
                    <div class="leave-form-grid">
                        <div class="leave-form-group full">
                            <label for="leaveReason">Reason</label>
                            <textarea
                                class="form-control"
                                id="leaveReason"
                                name="reason"
                                required
                                placeholder="Explain the reason for your leave..."
                            ></textarea>
                        </div>

                        <div class="leave-form-group">
                            <label for="applyDate">Apply Date</label>
                            <input
                                type="date"
                                class="form-control"
                                id="applyDate"
                                name="apply_date"
                                value="{{ now()->format('Y-m-d') }}"
                                required
                            >
                        </div>

                        <div class="leave-form-group">
                            <label for="leaveFrom">Leave From</label>
                            <input
                                type="date"
                                class="form-control"
                                id="leaveFrom"
                                name="leave_from"
                                required
                            >
                        </div>

                        <div class="leave-form-group">
                            <label for="leaveTo">Leave To</label>
                            <input
                                type="date"
                                class="form-control"
                                id="leaveTo"
                                name="leave_to"
                                required
                            >
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary leave-submit-btn"
                        id="submitLeaveButton"
                    >
                        <span
                            class="spinner-border spinner-border-sm d-none"
                            id="leaveSpinner"
                        ></span>
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const modalElement = document.getElementById('applyLeaveModal');
    const leaveModal = bootstrap.Modal.getOrCreateInstance(modalElement);

    const searchInput = document.getElementById('leaveSearch');
    const statusFilter = document.getElementById('leaveStatusFilter');
    const leaveItems = Array.from(
        document.querySelectorAll('.leave-item')
    );

    function filterLeaves() {
        const search = searchInput.value.trim().toLowerCase();
        const status = statusFilter.value;

        leaveItems.forEach(item => {
            const matchesSearch =
                !search || item.dataset.search.includes(search);
            const matchesStatus =
                !status || item.dataset.status === status;

            item.style.display =
                matchesSearch && matchesStatus ? '' : 'none';
        });
    }

    document
        .getElementById('openLeaveModal')
        .addEventListener('click', function () {
            leaveModal.show();
        });

    searchInput.addEventListener('input', filterLeaves);
    statusFilter.addEventListener('change', filterLeaves);

    document
        .getElementById('leaveFrom')
        .addEventListener('change', function () {
            document.getElementById('leaveTo').min = this.value;
        });

    document
        .getElementById('addLeaveForm')
        .addEventListener('submit', function (event) {
            event.preventDefault();

            const leaveFrom = document.getElementById('leaveFrom').value;
            const leaveTo = document.getElementById('leaveTo').value;

            if (leaveFrom && leaveTo && leaveFrom > leaveTo) {
                swal(
                    'Invalid leave period',
                    'Leave From cannot be greater than Leave To.',
                    'warning'
                );
                return;
            }

            const submitButton =
                document.getElementById('submitLeaveButton');
            const spinner = document.getElementById('leaveSpinner');

            submitButton.disabled = true;
            spinner.classList.remove('d-none');

            const formData = new FormData(this);

            fetch("{{ url('add_student_leave_request') }}", {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Unable to submit leave request.');
                }

                return response.json();
            })
            .then(() => {
                leaveModal.hide();

                return swal(
                    'Leave request submitted',
                    'Your leave request was submitted successfully.',
                    'success'
                );
            })
            .then(() => {
                window.location.reload();
            })
            .catch(error => {
                console.error(error);

                swal(
                    'Unable to submit request',
                    'Please check your details and try again.',
                    'error'
                );
            })
            .finally(() => {
                submitButton.disabled = false;
                spinner.classList.add('d-none');
            });
        });
})();
</script>
@endpush

@endforeach
@else
<script>
    window.location = "{{ url('student/login') }}";
</script>
@endif
