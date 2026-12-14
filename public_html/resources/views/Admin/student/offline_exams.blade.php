@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)

@extends('Admin.student.master')

@section('title', 'Mark List')

@section('testcontent')
@php
$currentDateTime = \Carbon\Carbon::now();

$studentDetails = DB::table('app_program_enquiries')
    ->where('id', $student_login->id)
    ->first();

$studentName = $studentDetails->name
    ?? $student_login->name
    ?? 'Student';

$affiliateId = $studentDetails->affiliate_id
    ?? $student_login->affiliate_id;

$studentId = $studentDetails->id
    ?? $student_login->id;
@endphp

@push('styles')
<style>
.student-marks-page{
    --marks-primary:var(--student-primary,#5f63f2);
    --marks-primary-dark:var(--student-primary-dark,#484dcf);
    --marks-primary-soft:var(--student-primary-soft,#eef0ff);
    --marks-heading:#172033;
    --marks-text:#526076;
    --marks-muted:#8a94a6;
    --marks-border:#e5eaf1;
    --marks-success:#16a66a;
    --marks-warning:#f59e0b;
    --marks-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.student-marks-page *{
    box-sizing:border-box;
}

.marks-hero{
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
        linear-gradient(135deg,var(--marks-primary),var(--marks-primary-dark));
    box-shadow:0 20px 48px color-mix(in srgb,var(--marks-primary) 24%,transparent);
}

.marks-hero::after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-105px;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.marks-hero-content,
.marks-hero-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.marks-hero-badge{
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

.marks-hero h1{
    margin:14px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,38px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.marks-hero p{
    max-width:650px;
    margin:9px 0 0;
    color:rgba(255,255,255,.84);
    font-size:13px;
    line-height:1.7;
}

.marks-hero-meta{
    margin-top:15px;
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    color:rgba(255,255,255,.84);
    font-size:11px;
    font-weight:700;
}

.marks-hero-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.marks-hero-visual{
    display:flex;
    justify-content:center;
}

.marks-hero-visual img{
    width:min(205px,100%);
    max-height:138px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.marks-filter-card,
.marks-table-card{
    overflow:hidden;
    border:1px solid var(--marks-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.marks-card-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--marks-border);
}

.marks-card-header h2{
    margin:0;
    color:var(--marks-heading);
    font-size:19px;
    font-weight:800;
    letter-spacing:-.025em;
}

.marks-card-header p{
    margin:4px 0 0;
    color:var(--marks-muted);
    font-size:11px;
}

.marks-card-body{
    padding:18px 20px;
}

.marks-filter-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}

.marks-field label{
    display:block;
    margin-bottom:6px;
    color:#344054;
    font-size:11px;
    font-weight:800;
}

.marks-field .form-control{
    min-height:44px;
}

.marks-filter-actions{
    margin-top:14px;
    display:flex;
    justify-content:flex-end;
    gap:10px;
}

.marks-filter-actions .btn{
    min-width:105px;
}

.marks-filter-actions .btn-primary{
    border-color:var(--marks-primary);
    background:linear-gradient(135deg,var(--marks-primary),var(--marks-primary-dark));
}

.marks-toolbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
}

.marks-search{
    position:relative;
    width:min(380px,100%);
}

.marks-search i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:var(--marks-muted);
    font-size:18px;
}

.marks-search input{
    width:100%;
    min-height:44px;
    padding:9px 14px 9px 42px;
    border:1px solid var(--marks-border);
    border-radius:12px;
    color:var(--marks-heading);
    background:#fff;
    outline:0;
}

.marks-search input:focus{
    border-color:var(--marks-primary);
    box-shadow:0 0 0 4px var(--marks-primary-soft);
}

.marks-summary{
    display:flex;
    align-items:center;
    gap:10px;
}

.marks-summary-badge{
    min-width:92px;
    padding:9px 12px;
    border-radius:12px;
    color:var(--marks-primary);
    background:var(--marks-primary-soft);
    text-align:center;
}

.marks-summary-badge small{
    display:block;
    color:var(--marks-muted);
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
}

.marks-summary-badge strong{
    display:block;
    margin-top:3px;
    color:var(--marks-heading);
    font-size:17px;
}

.marks-export-btn{
    width:44px;
    height:44px;
    border:1px solid var(--marks-border);
    border-radius:12px;
    display:grid;
    place-items:center;
    color:var(--marks-success);
    background:#fff;
    cursor:pointer;
    transition:.18s ease;
}

.marks-export-btn:hover{
    color:#fff;
    border-color:var(--marks-success);
    background:var(--marks-success);
}

.marks-table-wrap{
    overflow:auto;
}

.marks-table{
    width:100%;
    margin:0;
    border-collapse:separate;
    border-spacing:0;
}

.marks-table thead th{
    padding:13px 12px;
    color:#667085;
    background:#f8fafc;
    border-bottom:1px solid var(--marks-border);
    font-size:10px;
    font-weight:800;
    letter-spacing:.04em;
    text-transform:uppercase;
    white-space:nowrap;
}

.marks-table tbody td{
    padding:14px 12px;
    border-bottom:1px solid #edf0f4;
    color:#475467;
    font-size:12px;
    vertical-align:middle;
}

.marks-table tbody tr:hover{
    background:#fbfcff;
}

.marks-table tbody tr:last-child td{
    border-bottom:0;
}

.marks-name{
    color:var(--marks-heading);
    font-weight:800;
}

.marks-score{
    display:inline-flex;
    align-items:center;
    gap:5px;
    font-weight:800;
}

.marks-score.good{
    color:var(--marks-success);
}

.marks-score.average{
    color:var(--marks-warning);
}

.marks-score.low{
    color:var(--marks-danger);
}

.marks-empty{
    padding:46px 20px !important;
    color:var(--marks-muted) !important;
    text-align:center;
}

.marks-empty i{
    display:block;
    margin-bottom:10px;
    color:var(--marks-primary);
    font-size:34px;
}

.marks-loading{
    padding:46px 20px !important;
    color:var(--marks-muted) !important;
    text-align:center;
}

.marks-spinner{
    width:34px;
    height:34px;
    margin:0 auto 10px;
    border:4px solid #e7ebf2;
    border-top-color:var(--marks-primary);
    border-radius:50%;
    animation:marksSpin .8s linear infinite;
}

@keyframes marksSpin{
    to{transform:rotate(360deg)}
}

.marks-footer{
    padding:15px 18px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    border-top:1px solid var(--marks-border);
}

.marks-footer-info{
    color:var(--marks-muted);
    font-size:11px;
    font-weight:700;
}

.marks-pagination{
    margin:0;
    display:flex;
    flex-wrap:wrap;
    gap:5px;
    list-style:none;
}

.marks-pagination .page-item{
    margin:0;
}

.marks-pagination .page-link{
    min-width:36px;
    height:36px;
    padding:0 10px;
    border:1px solid var(--marks-border);
    border-radius:9px !important;
    display:grid;
    place-items:center;
    color:var(--marks-text);
    background:#fff;
    font-size:11px;
    font-weight:700;
}

.marks-pagination .page-item.active .page-link{
    color:#fff;
    border-color:var(--marks-primary);
    background:var(--marks-primary);
}

.marks-pagination .page-link:hover{
    color:var(--marks-primary);
    background:var(--marks-primary-soft);
}

@media(max-width:800px){
    .marks-hero{
        grid-template-columns:1fr;
    }

    .marks-hero-visual{
        display:none;
    }

    .marks-toolbar{
        align-items:flex-start;
        flex-direction:column;
    }

    .marks-search{
        width:100%;
    }

    .marks-summary{
        width:100%;
        justify-content:space-between;
    }
}

@media(max-width:600px){
    .marks-hero{
        padding:21px 18px;
    }

    .marks-filter-grid{
        grid-template-columns:1fr;
    }

    .marks-filter-actions{
        display:grid;
        grid-template-columns:1fr 1fr;
    }

    .marks-filter-actions .btn{
        min-width:0;
    }

    .marks-card-body{
        padding:15px;
    }

    .marks-card-header{
        align-items:flex-start;
        flex-direction:column;
    }

    .marks-footer{
        align-items:flex-start;
        flex-direction:column;
    }
}
</style>
@endpush

<div class="student-marks-page">
    <input type="hidden" id="affiliate_id" value="{{ $affiliateId }}">
    <input type="hidden" id="student_id" value="{{ $studentId }}">

    <section class="marks-hero">
        <div class="marks-hero-content">
            <span class="marks-hero-badge">
                <i class="bx bx-bar-chart-alt-2"></i>
                Academic Performance
            </span>

            <h1>Mark List</h1>

            <p>
                View your offline examination marks, subject performance and
                assessment history.
            </p>

            <div class="marks-hero-meta">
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

        <div class="marks-hero-visual">
            <img
                src="/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="Student marks"
            >
        </div>
    </section>

    <section class="marks-filter-card">
        <div class="marks-card-header">
            <div>
                <h2>Filter Records</h2>
                <p>Filter your marks by examination date</p>
            </div>
        </div>

        <div class="marks-card-body">
            <div class="marks-filter-grid">
                <div class="marks-field">
                    <label for="enquiryFromDate">From Date</label>
                    <input
                        type="date"
                        class="form-control"
                        id="enquiryFromDate"
                    >
                </div>

                <div class="marks-field">
                    <label for="enquiryToDate">To Date</label>
                    <input
                        type="date"
                        class="form-control"
                        id="enquiryToDate"
                    >
                </div>
            </div>

            <div class="marks-filter-actions">
                <button
                    type="button"
                    class="btn btn-light"
                    id="resetButton"
                >
                    <i class="bx bx-reset"></i>
                    Reset
                </button>

                <button
                    type="button"
                    class="btn btn-primary"
                    id="searchButton"
                >
                    <i class="bx bx-search"></i>
                    Search
                </button>
            </div>
        </div>
    </section>

    <section class="marks-table-card">
        <div class="marks-card-header">
            <div>
                <h2>Examination Marks</h2>
                <p>All published offline examination records</p>
            </div>

            <div class="marks-summary">
                <div class="marks-summary-badge">
                    <small>Total Records</small>
                    <strong id="totalMarksRecords">0</strong>
                </div>

                <button
                    type="button"
                    class="marks-export-btn"
                    id="exportMarksButton"
                    title="Export to CSV"
                >
                    <i class="bx bx-download"></i>
                </button>
            </div>
        </div>

        <div class="marks-card-body">
            <div class="marks-toolbar">
                <div class="marks-search">
                    <i class="bx bx-search"></i>
                    <input
                        type="search"
                        id="marksSearch"
                        placeholder="Search name, class or subject..."
                    >
                </div>
            </div>
        </div>

        <div class="marks-table-wrap">
            <table class="marks-table" id="marksTable">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Exam Date</th>
                        <th>Maximum Marks</th>
                        <th>Obtained Marks</th>
                        <th>Percentage</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="8" class="marks-loading">
                            <div class="marks-spinner"></div>
                            Loading marks...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="marks-footer">
            <div class="marks-footer-info" id="marksFooterInfo">
                Showing 0 records
            </div>

            <ul class="marks-pagination" id="pagination"></ul>
        </div>
    </section>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const affiliateId = document.getElementById('affiliate_id')?.value;
    const studentId = document.getElementById('student_id')?.value;
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const tableBody = document.querySelector('#marksTable tbody');
    const pagination = document.getElementById('pagination');
    const footerInfo = document.getElementById('marksFooterInfo');
    const totalRecords = document.getElementById('totalMarksRecords');
    const searchInput = document.getElementById('marksSearch');

    let currentPage = 1;
    let currentSearch = '';
    let currentFromDate = '';
    let currentToDate = '';
    let searchTimer = null;
    let currentRows = [];

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function scoreClass(maximum, obtained) {
        const max = Number(maximum || 0);
        const score = Number(obtained || 0);
        const percentage = max > 0 ? (score / max) * 100 : 0;

        if (percentage >= 60) return 'good';
        if (percentage >= 40) return 'average';
        return 'low';
    }

    function scorePercentage(maximum, obtained) {
        const max = Number(maximum || 0);
        const score = Number(obtained || 0);

        if (max <= 0) return '0.00';

        return ((score / max) * 100).toFixed(2);
    }

    function loadingState() {
        tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="marks-loading">
                    <div class="marks-spinner"></div>
                    Loading marks...
                </td>
            </tr>
        `;
    }

    function emptyState() {
        tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="marks-empty">
                    <i class="bx bx-file-blank"></i>
                    No mark records were found.
                </td>
            </tr>
        `;
    }

    function renderRows(rows, response) {
        currentRows = Array.isArray(rows) ? rows : [];

        if (!currentRows.length) {
            emptyState();
            return;
        }

        const offset =
            ((Number(response.current_page || 1) - 1) *
                Number(response.per_page || currentRows.length));

        tableBody.innerHTML = currentRows.map((row, index) => {
            const percentage = scorePercentage(
                row.maximum_marks,
                row.obtained_marks
            );
            const className = scoreClass(
                row.maximum_marks,
                row.obtained_marks
            );

            return `
                <tr>
                    <td>${offset + index + 1}</td>
                    <td>
                        <span class="marks-name">
                            ${escapeHtml(row.name || '-')}
                        </span>
                    </td>
                    <td>${escapeHtml(row.standard || '-')}</td>
                    <td>${escapeHtml(row.subject || '-')}</td>
                    <td>${escapeHtml(row.date_of_exam || '-')}</td>
                    <td>${escapeHtml(row.maximum_marks || '0')}</td>
                    <td>${escapeHtml(row.obtained_marks || '0')}</td>
                    <td>
                        <span class="marks-score ${className}">
                            ${percentage}%
                        </span>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderPagination(response) {
        pagination.innerHTML = '';

        const lastPage = Number(response.last_page || 1);
        const activePage = Number(response.current_page || 1);

        if (lastPage <= 1) {
            return;
        }

        const createItem = (label, page, active = false, disabled = false) => {
            const item = document.createElement('li');
            item.className =
                `page-item${active ? ' active' : ''}${disabled ? ' disabled' : ''}`;

            const link = document.createElement('button');
            link.type = 'button';
            link.className = 'page-link';
            link.textContent = label;
            link.disabled = disabled;

            link.addEventListener('click', function () {
                if (disabled || active) return;
                loadMarks(page);
            });

            item.appendChild(link);
            pagination.appendChild(item);
        };

        createItem('‹', activePage - 1, false, activePage <= 1);

        const startPage = Math.max(1, activePage - 2);
        const endPage = Math.min(lastPage, activePage + 2);

        for (let page = startPage; page <= endPage; page++) {
            createItem(String(page), page, page === activePage);
        }

        createItem('›', activePage + 1, false, activePage >= lastPage);
    }

    function updateSummary(response) {
        const total = Number(response.total || 0);
        const from = Number(response.from || 0);
        const to = Number(response.to || 0);

        totalRecords.textContent = total.toLocaleString('en-IN');

        footerInfo.textContent = total
            ? `Showing ${from} to ${to} of ${total} records`
            : 'Showing 0 records';
    }

    function loadMarks(page = 1) {
        currentPage = page;
        loadingState();

        const formData = new FormData();
        formData.append('affiliate_id', affiliateId || '');
        formData.append('student_id', studentId || '');
        formData.append('search', currentSearch);
        formData.append('page', currentPage);
        formData.append('from_date', currentFromDate);
        formData.append('to_date', currentToDate);

        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        fetch("{{ url('partner/view_offline_marks_api') }}", {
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
                throw new Error('Unable to load marks.');
            }

            return response.json();
        })
        .then(response => {
            renderRows(response.data || [], response);
            renderPagination(response);
            updateSummary(response);
        })
        .catch(error => {
            console.error(error);
            emptyState();
            pagination.innerHTML = '';
            footerInfo.textContent = 'Unable to load records';
            totalRecords.textContent = '0';

            if (typeof swal === 'function') {
                swal(
                    'Unable to load marks',
                    'Please refresh the page and try again.',
                    'error'
                );
            }
        });
    }

    function exportCurrentRows() {
        if (!currentRows.length) {
            if (typeof swal === 'function') {
                swal(
                    'No data',
                    'There are no mark records to export.',
                    'warning'
                );
            }

            return;
        }

        const headers = [
            'Sr. No.',
            'Name',
            'Class',
            'Subject',
            'Exam Date',
            'Maximum Marks',
            'Obtained Marks',
            'Percentage'
        ];

        const csvRows = [
            headers,
            ...currentRows.map((row, index) => [
                index + 1,
                row.name || '',
                row.standard || '',
                row.subject || '',
                row.date_of_exam || '',
                row.maximum_marks || 0,
                row.obtained_marks || 0,
                `${scorePercentage(row.maximum_marks, row.obtained_marks)}%`
            ])
        ];

        const csvContent = csvRows
            .map(row => row
                .map(value => `"${String(value).replace(/"/g, '""')}"`)
                .join(',')
            )
            .join('\n');

        const blob = new Blob([csvContent], {
            type: 'text/csv;charset=utf-8;'
        });

        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);

        link.href = url;
        link.download = 'student-mark-list.csv';

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            currentSearch = this.value.trim();
            loadMarks(1);
        }, 350);
    });

    document
        .getElementById('searchButton')
        .addEventListener('click', function () {
            currentFromDate =
                document.getElementById('enquiryFromDate').value;
            currentToDate =
                document.getElementById('enquiryToDate').value;
            currentSearch = searchInput.value.trim();

            if (
                currentFromDate &&
                currentToDate &&
                currentFromDate > currentToDate
            ) {
                if (typeof swal === 'function') {
                    swal(
                        'Invalid date range',
                        'From Date cannot be greater than To Date.',
                        'warning'
                    );
                }

                return;
            }

            loadMarks(1);
        });

    document
        .getElementById('resetButton')
        .addEventListener('click', function () {
            document.getElementById('enquiryFromDate').value = '';
            document.getElementById('enquiryToDate').value = '';
            searchInput.value = '';

            currentSearch = '';
            currentFromDate = '';
            currentToDate = '';

            loadMarks(1);
        });

    document
        .getElementById('exportMarksButton')
        .addEventListener('click', exportCurrentRows);

    document.addEventListener('DOMContentLoaded', function () {
        loadMarks(1);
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
