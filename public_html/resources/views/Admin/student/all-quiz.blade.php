@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)

@extends('Admin.student.master')

@section('title', 'Online Examination')

@section('testcontent')
@php
$student_details = DB::table('app_program_enquiries')
    ->where('is_admission', 1)
    ->where('admission_status', 1)
    ->where('id', $student_login->id)
    ->first();

$currentDateTime = \Carbon\Carbon::now();

$exam = DB::table('app_program_quiz_response')
    ->join(
        'app_program_enquiries',
        'app_program_quiz_response.student_id',
        '=',
        'app_program_enquiries.id'
    )
    ->join(
        'app_program_quiz_question',
        'app_program_quiz_response.question_id',
        '=',
        'app_program_quiz_question.id'
    )
    ->join(
        'app_program_online_exam',
        'app_program_quiz_response.examination_id',
        '=',
        'app_program_online_exam.id'
    )
    ->select(
        'app_program_quiz_response.examination_id',
        'app_program_quiz_response.student_id',
        'app_program_online_exam.from_date',
        'app_program_online_exam.timing',
        'app_program_online_exam.result_publish_date',
        'app_program_online_exam.duration_hours',
        'app_program_online_exam.duration_minutes',
        'app_program_online_exam.attempt_no',
        'app_program_online_exam.passing_percentage',
        'app_program_online_exam.exam_title'
    )
    ->where('app_program_quiz_response.student_id', $student_login->id)
    ->groupBy(
        'app_program_quiz_response.examination_id',
        'app_program_quiz_response.student_id',
        'app_program_online_exam.from_date',
        'app_program_online_exam.timing',
        'app_program_online_exam.result_publish_date',
        'app_program_online_exam.duration_hours',
        'app_program_online_exam.duration_minutes',
        'app_program_online_exam.attempt_no',
        'app_program_online_exam.passing_percentage',
        'app_program_online_exam.exam_title'
    )
    ->get();

$studentName = $student_details->name ?? $student_login->name ?? 'Student';
@endphp

@push('styles')
<style>
.exam-page{
    --exam-primary:var(--student-primary,#5f63f2);
    --exam-primary-dark:var(--student-primary-dark,#484dcf);
    --exam-primary-soft:var(--student-primary-soft,#eef0ff);
    --exam-heading:#172033;
    --exam-text:#526076;
    --exam-muted:#8a94a6;
    --exam-border:#e5eaf1;
    --exam-success:#16a66a;
    --exam-warning:#f59e0b;
    --exam-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.exam-page *{
    box-sizing:border-box;
}

.exam-hero{
    position:relative;
    min-height:180px;
    padding:25px 28px;
    overflow:hidden;
    display:grid;
    grid-template-columns:minmax(0,1fr) 235px;
    align-items:center;
    gap:22px;
    border-radius:24px;
    color:#fff;
    background:
        radial-gradient(circle at 10% 10%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--exam-primary),var(--exam-primary-dark));
    box-shadow:0 20px 48px color-mix(in srgb,var(--exam-primary) 24%,transparent);
}

.exam-hero::after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-105px;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.exam-hero-content,
.exam-hero-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.exam-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:7px 11px;
    border:1px solid rgba(255,255,255,.24);
    border-radius:999px;
    background:rgba(255,255,255,.12);
    font-size:11px;
    font-weight:800;
    letter-spacing:.07em;
    text-transform:uppercase;
}

.exam-hero h1{
    margin:15px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,39px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.exam-hero p{
    max-width:650px;
    margin:10px 0 0;
    color:rgba(255,255,255,.84);
    font-size:14px;
    line-height:1.7;
}

.exam-hero-meta{
    margin-top:16px;
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    color:rgba(255,255,255,.84);
    font-size:12px;
    font-weight:700;
}

.exam-hero-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.exam-hero-meta i{
    font-size:17px;
}

.exam-hero-visual{
    display:flex;
    justify-content:center;
}

.exam-hero-visual img{
    width:min(210px,100%);
    max-height:140px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.exam-shell{
    overflow:hidden;
    border:1px solid var(--exam-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.exam-tabs{
    padding:7px;
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:7px;
    background:#f2f4f8;
}

.exam-tabs .nav-link{
    min-height:46px;
    border:0;
    border-radius:12px;
    color:#667085;
    background:transparent;
    font-size:12px;
    font-weight:800;
}

.exam-tabs .nav-link.active{
    color:#fff;
    background:linear-gradient(135deg,var(--exam-primary),var(--exam-primary-dark));
    box-shadow:0 8px 18px color-mix(in srgb,var(--exam-primary) 24%,transparent);
}

.exam-tab-content{
    padding:20px;
}

.exam-toolbar{
    margin-bottom:18px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
}

.exam-toolbar-title h2{
    margin:0;
    color:var(--exam-heading);
    font-size:19px;
    font-weight:800;
    letter-spacing:-.025em;
}

.exam-toolbar-title p{
    margin:4px 0 0;
    color:var(--exam-muted);
    font-size:11px;
}

.exam-count{
    color:var(--exam-primary);
    font-weight:800;
}

.exam-search{
    position:relative;
    width:min(360px,100%);
}

.exam-search i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:var(--exam-muted);
    font-size:18px;
}

.exam-search input{
    width:100%;
    min-height:44px;
    padding:9px 14px 9px 42px;
    border:1px solid var(--exam-border);
    border-radius:12px;
    color:var(--exam-heading);
    background:#fff;
    outline:0;
}

.exam-search input:focus{
    border-color:var(--exam-primary);
    box-shadow:0 0 0 4px var(--exam-primary-soft);
}

.exam-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:16px;
}

.exam-card{
    position:relative;
    min-width:0;
    overflow:hidden;
    border:1px solid var(--exam-border);
    border-radius:19px;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
    transition:.2s ease;
}

.exam-card:hover{
    transform:translateY(-3px);
    border-color:color-mix(in srgb,var(--exam-primary) 24%,var(--exam-border));
    box-shadow:0 16px 34px rgba(16,24,40,.09);
}

.exam-card-head{
    padding:18px 18px 15px;
    border-bottom:1px solid var(--exam-border);
    background:linear-gradient(
        135deg,
        var(--exam-primary-soft),
        color-mix(in srgb,var(--exam-primary) 4%,#fff)
    );
}

.exam-card-state{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:5px 8px;
    border-radius:999px;
    color:var(--exam-primary);
    background:#fff;
    font-size:9px;
    font-weight:800;
    letter-spacing:.05em;
    text-transform:uppercase;
}

.exam-card-state.completed{
    color:var(--exam-danger);
    background:#fff1f3;
}

.exam-card-title{
    margin:11px 0 0;
    color:var(--exam-heading);
    font-size:16px;
    font-weight:800;
    line-height:1.35;
}

.exam-attempt{
    position:absolute;
    top:13px;
    right:13px;
    padding:6px 9px;
    border-radius:9px;
    color:#fff;
    background:var(--exam-primary);
    font-size:9px;
    font-weight:800;
}

.exam-card-body{
    padding:16px 18px 18px;
}

.exam-meta-list{
    display:grid;
    gap:10px;
}

.exam-meta-item{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
}

.exam-meta-item span{
    color:var(--exam-muted);
    font-size:11px;
    font-weight:700;
}

.exam-meta-item strong{
    color:var(--exam-heading);
    font-size:11px;
    text-align:right;
}

.exam-action{
    margin-top:16px;
}

.exam-action .btn{
    width:100%;
    min-height:42px;
    border-radius:11px;
    font-size:12px;
    font-weight:800;
}

.exam-action .btn-primary{
    border-color:var(--exam-primary);
    background:linear-gradient(135deg,var(--exam-primary),var(--exam-primary-dark));
}

.exam-countdown{
    font-variant-numeric:tabular-nums;
}

.exam-empty{
    grid-column:1/-1;
    padding:42px 18px;
    border:1px dashed var(--exam-border);
    border-radius:18px;
    color:var(--exam-muted);
    text-align:center;
    background:#fbfcff;
}

.exam-empty i{
    display:block;
    margin-bottom:10px;
    color:var(--exam-primary);
    font-size:34px;
}

.exam-pagination{
    margin-top:18px;
}

.exam-pagination .pagination{
    margin:0;
    justify-content:center;
    gap:5px;
}

.exam-pagination .page-link{
    min-width:36px;
    height:36px;
    border:1px solid var(--exam-border);
    border-radius:9px !important;
    display:grid;
    place-items:center;
    color:var(--exam-text);
    background:#fff;
    font-size:11px;
    font-weight:700;
}

.exam-pagination .active .page-link{
    border-color:var(--exam-primary);
    color:#fff;
    background:var(--exam-primary);
}

.result-card{
    overflow:hidden;
    border:1px solid var(--exam-border);
    border-radius:18px;
    background:#fff;
}

.result-card-head{
    padding:17px 18px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--exam-border);
}

.result-card-head h2{
    margin:0;
    color:var(--exam-heading);
    font-size:18px;
    font-weight:800;
}

.result-card-head .exam-search{
    max-width:300px;
}

.exam-page .table-responsive{
    border:0;
    border-radius:0;
}

.exam-page .table{
    margin:0;
}

.exam-page .table thead th{
    padding:13px 12px;
    color:#667085;
    background:#f8fafc;
    border-bottom:1px solid var(--exam-border);
    font-size:10px;
    font-weight:800;
    letter-spacing:.04em;
    text-transform:uppercase;
    white-space:nowrap;
}

.exam-page .table tbody td{
    padding:13px 12px;
    border-color:#edf0f4;
    color:#475467;
    font-size:12px;
    vertical-align:middle;
}

.exam-page .table tbody tr:hover{
    background:#fbfcff;
}

.result-summary-grid{
    display:grid;
    grid-template-columns:repeat(6,minmax(0,1fr));
    gap:10px;
    margin-bottom:18px;
}

.result-summary-card{
    min-width:0;
    padding:13px;
    border:1px solid var(--exam-border);
    border-radius:14px;
    background:#f8fafc;
}

.result-summary-card label{
    display:block;
    margin-bottom:6px;
    color:var(--exam-muted);
    font-size:9px;
    font-weight:800;
    letter-spacing:.04em;
    text-transform:uppercase;
}

.result-summary-card input{
    width:100%;
    border:0;
    color:var(--exam-heading);
    background:transparent;
    font-size:18px;
    font-weight:800;
    outline:0;
}

.result-status{
    min-height:42px;
    display:flex;
    align-items:center;
}

.result-status .btn{
    width:100%;
    min-height:42px;
    border-radius:10px;
    font-weight:800;
}

.answer-options{
    display:flex;
    flex-wrap:wrap;
    gap:6px;
}

.answer-option{
    padding:6px 8px;
    border-radius:8px;
    color:#475467;
    background:#f2f4f7;
    font-size:10px;
    white-space:nowrap;
}

#paperModal .modal-content{
    border-radius:20px;
}

#paperModal .modal-body{
    padding:20px;
}

@media(max-width:1150px){
    .exam-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .result-summary-grid{
        grid-template-columns:repeat(3,minmax(0,1fr));
    }
}

@media(max-width:700px){
    .exam-hero{
        grid-template-columns:1fr;
        padding:22px 18px;
    }

    .exam-hero-visual{
        display:none;
    }

    .exam-tabs{
        display:flex;
        overflow-x:auto;
    }

    .exam-tabs .nav-item{
        min-width:145px;
        flex:1 0 auto;
    }

    .exam-tab-content{
        padding:14px;
    }

    .exam-toolbar,
    .result-card-head{
        align-items:flex-start;
        flex-direction:column;
    }

    .exam-search,
    .result-card-head .exam-search{
        width:100%;
        max-width:none;
    }

    .exam-grid{
        grid-template-columns:1fr;
    }

    .result-summary-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}
</style>
@endpush

<div class="exam-page">
    <input
        type="hidden"
        id="affiliate_id"
        value="{{ $student_details->affiliate_id ?? $student_login->affiliate_id }}"
    >
    <input
        type="hidden"
        id="student_id"
        value="{{ $student_details->id ?? $student_login->id }}"
    >

    @if(isset($message))
        <div class="alert alert-danger mb-0">
            {{ $message }}
        </div>
    @endif

    <section class="exam-hero">
        <div class="exam-hero-content">
            <span class="exam-badge">
                <i class="bx bx-edit-alt"></i>
                Online Examination
            </span>

            <h1>Hello, {{ $studentName }}</h1>

            <p>
                View upcoming examinations, track completed papers and review
                your published results from one place.
            </p>

            <div class="exam-hero-meta">
                <span>
                    <i class="bx bx-calendar"></i>
                    {{ $currentDateTime->format('l, d F Y') }}
                </span>

                <span>
                    <i class="bx bx-time-five"></i>
                    {{ $currentDateTime->format('h:i A') }}
                </span>
            </div>
        </div>

        <div class="exam-hero-visual">
            <img
                src="/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="Online examination"
            >
        </div>
    </section>

    <section class="exam-shell">
        <ul class="nav exam-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    type="button"
                    class="nav-link active"
                    data-bs-toggle="tab"
                    data-bs-target="#ongoingExamTab"
                    role="tab"
                >
                    Ongoing Exams
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button
                    type="button"
                    class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#completedExamTab"
                    role="tab"
                >
                    Completed Exams
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button
                    type="button"
                    class="nav-link"
                    data-bs-toggle="tab"
                    data-bs-target="#resultExamTab"
                    role="tab"
                >
                    Results
                </button>
            </li>
        </ul>

        <div class="tab-content exam-tab-content">
            <div
                class="tab-pane fade show active"
                id="ongoingExamTab"
                role="tabpanel"
            >
                <div class="exam-toolbar">
                    <div class="exam-toolbar-title">
                        <h2>
                            Ongoing Exams
                            <span class="exam-count">
                                (<span id="ongoingExamCount">0</span>)
                            </span>
                        </h2>
                        <p>Examinations that are upcoming or currently live</p>
                    </div>

                    <div class="exam-search">
                        <i class="bx bx-search"></i>
                        <input
                            type="search"
                            id="ongoingExamSearch"
                            placeholder="Search exam title..."
                        >
                    </div>
                </div>

                <div class="exam-grid" id="ongoingExamGrid">
                    <div class="exam-empty">
                        <i class="bx bx-loader-alt bx-spin"></i>
                        Loading examinations...
                    </div>
                </div>

                <div
                    class="exam-pagination"
                    id="ongoingExamPagination"
                ></div>
            </div>

            <div
                class="tab-pane fade"
                id="completedExamTab"
                role="tabpanel"
            >
                <div class="exam-toolbar">
                    <div class="exam-toolbar-title">
                        <h2>
                            Completed Exams
                            <span class="exam-count">
                                (<span id="completedExamCount">0</span>)
                            </span>
                        </h2>
                        <p>Examinations whose scheduled duration has ended</p>
                    </div>

                    <div class="exam-search">
                        <i class="bx bx-search"></i>
                        <input
                            type="search"
                            id="completedExamSearch"
                            placeholder="Search completed exam..."
                        >
                    </div>
                </div>

                <div class="exam-grid" id="completedExamGrid">
                    <div class="exam-empty">
                        <i class="bx bx-loader-alt bx-spin"></i>
                        Loading completed examinations...
                    </div>
                </div>

                <div
                    class="exam-pagination"
                    id="completedExamPagination"
                ></div>
            </div>

            <div
                class="tab-pane fade"
                id="resultExamTab"
                role="tabpanel"
            >
                <div class="result-card">
                    <div class="result-card-head">
                        <h2>Published Result Details</h2>

                        <div class="exam-search">
                            <i class="bx bx-search"></i>
                            <input
                                type="search"
                                id="resultSearch"
                                placeholder="Search results..."
                            >
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table" id="resultTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Exam Title</th>
                                    <th>Result</th>
                                    <th>Exam Date</th>
                                    <th>Time</th>
                                    <th>Publish Date</th>
                                    <th>Duration</th>
                                    <th>Attempts</th>
                                    <th>Passing</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($exam as $key => $data)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $data->exam_title }}</td>

                                        <td>
                                            @if(now()->greaterThanOrEqualTo($data->result_publish_date))
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-primary viewResultPaper"
                                                    data-passing-percentage="{{ $data->passing_percentage }}"
                                                    data-examination-id="{{ $data->examination_id }}"
                                                    data-student-id="{{ $data->student_id }}"
                                                >
                                                    View Result
                                                </button>
                                            @else
                                                <span class="badge text-bg-light">
                                                    Publishing Soon
                                                </span>
                                            @endif
                                        </td>

                                        <td>{{ $data->from_date }}</td>
                                        <td>{{ $data->timing }}</td>
                                        <td>{{ $data->result_publish_date }}</td>
                                        <td>
                                            {{ $data->duration_hours }}h
                                            {{ $data->duration_minutes }}m
                                        </td>
                                        <td>{{ $data->attempt_no }}</td>
                                        <td>{{ $data->passing_percentage }}%</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            No result records are available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div
    class="modal fade"
    id="paperModal"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    tabindex="-1" style="z-index:9999;"
    aria-hidden="true"
>
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">
                        Result & Question Review
                    </h5>
                    <small class="text-muted">
                        Total questions:
                        <span class="total-question-text">0</span>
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
                <div class="result-summary-grid">
                    <div class="result-summary-card">
                        <label>Total Questions</label>
                        <input id="total_question" readonly>
                    </div>

                    <div class="result-summary-card">
                        <label>Attempted</label>
                        <input id="attempt_question" readonly>
                    </div>

                    <div class="result-summary-card">
                        <label>Correct</label>
                        <input id="correct_answer" readonly>
                    </div>

                    <div class="result-summary-card">
                        <label>Incorrect</label>
                        <input id="false_answer" readonly>
                    </div>

                    <div class="result-summary-card">
                        <label>Percentage</label>
                        <input id="got_percentge" readonly>
                    </div>

                    <div class="result-summary-card">
                        <label>Final Result</label>
                        <div
                            class="result-status"
                            id="result_status_button"
                        ></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table" id="resultPaperTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Options</th>
                                <th>Correct Answer</th>
                                <th>Selected Answer</th>
                            </tr>
                        </thead>

                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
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

    const countdownIntervals = new Map();
    let ongoingSearchTimer = null;
    let completedSearchTimer = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function parseExamDate(dateValue, timeValue) {
        const dateParts = String(dateValue || '').split('-').map(Number);
        const timeParts = String(timeValue || '00:00:00').split(':').map(Number);

        if (dateParts.length !== 3 || dateParts.some(Number.isNaN)) {
            return null;
        }

        return new Date(
            dateParts[0],
            dateParts[1] - 1,
            dateParts[2],
            timeParts[0] || 0,
            timeParts[1] || 0,
            timeParts[2] || 0
        );
    }

    function getExamEndTime(exam) {
        const startTime = parseExamDate(exam.from_date, exam.timing);

        if (!startTime) {
            return null;
        }

        const endTime = new Date(startTime);
        endTime.setHours(
            endTime.getHours() + (parseInt(exam.duration_hours, 10) || 0)
        );
        endTime.setMinutes(
            endTime.getMinutes() + (parseInt(exam.duration_minutes, 10) || 0)
        );

        return endTime;
    }

    function emptyState(message, icon = 'bx-calendar-x') {
        return `
            <div class="exam-empty">
                <i class="bx ${icon}"></i>
                ${escapeHtml(message)}
            </div>
        `;
    }

    function examCard(exam, type, index) {
        const startTime = parseExamDate(exam.from_date, exam.timing);
        const now = new Date();
        const attemptLeft = Math.max(
            0,
            Number(exam.attempt_no || 0) - Number(exam.total_attempt_count || 0)
        );

        const uniqueId = `${type}-${exam.exam_id || exam.id}-${index}`;

        let stateText = type === 'completed'
            ? 'Completed'
            : (startTime && now < startTime ? 'Upcoming' : 'Live Now');

        let actionHtml = '';

        if (type === 'completed') {
            actionHtml = `
                <button type="button" class="btn btn-danger" disabled>
                    Exam Ended
                </button>
            `;
        } else if (startTime && now < startTime) {
            actionHtml = `
                <button type="button" class="btn btn-success" disabled>
                    Starts in:
                    <span
                        class="exam-countdown"
                        id="countdown-${uniqueId}"
                    ></span>
                </button>
            `;
        } else {
            actionHtml = `
                <a
                    href="/student/attempt-quiz/${encodeURIComponent(exam.exam_id)}"
                    class="btn btn-primary"
                >
                    Attempt Exam
                </a>
            `;
        }

        const resultDate = String(exam.result_publish_date || '').split(' ')[0];

        return `
            <article class="exam-card">
                <span class="exam-attempt">
                    ${attemptLeft} attempt${attemptLeft === 1 ? '' : 's'} left
                </span>

                <div class="exam-card-head">
                    <span class="exam-card-state ${type === 'completed' ? 'completed' : ''}">
                        <i class="bx ${type === 'completed' ? 'bx-check-circle' : 'bx-time-five'}"></i>
                        ${stateText}
                    </span>

                    <h3 class="exam-card-title">
                        ${escapeHtml(exam.exam_title || 'Untitled Exam')}
                    </h3>
                </div>

                <div class="exam-card-body">
                    <div class="exam-meta-list">
                        <div class="exam-meta-item">
                            <span>Exam Date</span>
                            <strong>${escapeHtml(exam.from_date || '-')}</strong>
                        </div>

                        <div class="exam-meta-item">
                            <span>Start Time</span>
                            <strong>${escapeHtml(exam.timing || '-')}</strong>
                        </div>

                        <div class="exam-meta-item">
                            <span>Duration</span>
                            <strong>
                                ${Number(exam.duration_hours || 0)}h
                                ${Number(exam.duration_minutes || 0)}m
                            </strong>
                        </div>

                        <div class="exam-meta-item">
                            <span>Passing Marks</span>
                            <strong>${Number(exam.passing_percentage || 0)}%</strong>
                        </div>

                        <div class="exam-meta-item">
                            <span>Result Date</span>
                            <strong>${escapeHtml(resultDate || '-')}</strong>
                        </div>

                        <div class="exam-meta-item">
                            <span>Total Attempts</span>
                            <strong>${Number(exam.attempt_no || 0)}</strong>
                        </div>
                    </div>

                    <div class="exam-action">
                        ${actionHtml}
                    </div>
                </div>
            </article>
        `;
    }

    function startCountdown(exam, type, index) {
        const startTime = parseExamDate(exam.from_date, exam.timing);

        if (!startTime || new Date() >= startTime) {
            return;
        }

        const uniqueId = `${type}-${exam.exam_id || exam.id}-${index}`;
        const element = document.getElementById(`countdown-${uniqueId}`);

        if (!element) {
            return;
        }

        function update() {
            const distance = startTime.getTime() - Date.now();

            if (distance <= 0) {
                clearInterval(countdownIntervals.get(uniqueId));
                countdownIntervals.delete(uniqueId);

                const action = element.closest('.exam-action');

                if (action) {
                    action.innerHTML = `
                        <a
                            href="/student/attempt-quiz/${encodeURIComponent(exam.exam_id)}"
                            class="btn btn-primary"
                        >
                            Attempt Exam
                        </a>
                    `;
                }

                return;
            }

            const days = Math.floor(distance / 86400000);
            const hours = Math.floor((distance % 86400000) / 3600000);
            const minutes = Math.floor((distance % 3600000) / 60000);
            const seconds = Math.floor((distance % 60000) / 1000);

            element.textContent =
                `${days}d ${hours}h ${minutes}m ${seconds}s`;
        }

        update();

        const interval = setInterval(update, 1000);
        countdownIntervals.set(uniqueId, interval);
    }

    function clearCountdowns() {
        countdownIntervals.forEach(interval => clearInterval(interval));
        countdownIntervals.clear();
    }

    function fetchExams(type, page = 1, search = '') {
        const grid = document.getElementById(
            type === 'ongoing' ? 'ongoingExamGrid' : 'completedExamGrid'
        );
        const count = document.getElementById(
            type === 'ongoing' ? 'ongoingExamCount' : 'completedExamCount'
        );
        const pagination = document.getElementById(
            type === 'ongoing'
                ? 'ongoingExamPagination'
                : 'completedExamPagination'
        );

        if (!grid) {
            return;
        }

        grid.innerHTML = emptyState('Loading examinations...', 'bx-loader-alt bx-spin');

        fetch('/get/all/exam', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? {'X-CSRF-TOKEN': csrfToken} : {})
            },
            body: JSON.stringify({
                page: page,
                search: search,
                affiliate_id: affiliateId,
                student_id: studentId
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load exams.');
            }

            return response.json();
        })
        .then(response => {
            if (type === 'ongoing') {
                clearCountdowns();
            }

            const exams = Array.isArray(response.data) ? response.data : [];
            const filtered = exams.filter(exam => {
                const endTime = getExamEndTime(exam);

                if (!endTime) {
                    return false;
                }

                return type === 'ongoing'
                    ? new Date() < endTime
                    : new Date() >= endTime;
            });

            count.textContent = filtered.length;

            if (!filtered.length) {
                grid.innerHTML = emptyState(
                    type === 'ongoing'
                        ? 'No ongoing examinations are available.'
                        : 'No completed examinations are available.'
                );
            } else {
                grid.innerHTML = filtered
                    .map((exam, index) => examCard(exam, type, index))
                    .join('');

                if (type === 'ongoing') {
                    filtered.forEach((exam, index) => {
                        startCountdown(exam, type, index);
                    });
                }
            }

            pagination.innerHTML = response.links || '';

            pagination
                .querySelectorAll('.pagination a')
                .forEach(link => {
                    link.addEventListener('click', event => {
                        event.preventDefault();

                        const requestedPage =
                            link.dataset.page ||
                            new URL(link.href).searchParams.get('page') ||
                            1;

                        fetchExams(type, requestedPage, search);
                    });
                });
        })
        .catch(error => {
            console.error(error);
            grid.innerHTML = emptyState(
                'Unable to load examinations. Please try again.'
            );
            count.textContent = '0';
            pagination.innerHTML = '';
        });
    }

    function debounceSearch(input, callback, timerName) {
        input?.addEventListener('input', function () {
            if (timerName === 'ongoing') {
                clearTimeout(ongoingSearchTimer);
                ongoingSearchTimer = setTimeout(
                    () => callback(this.value.trim()),
                    350
                );
            } else {
                clearTimeout(completedSearchTimer);
                completedSearchTimer = setTimeout(
                    () => callback(this.value.trim()),
                    350
                );
            }
        });
    }

    function filterResultTable(value) {
        const query = value.toLowerCase();

        document
            .querySelectorAll('#resultTable tbody tr')
            .forEach(row => {
                row.style.display = row.textContent
                    .toLowerCase()
                    .includes(query)
                    ? ''
                    : 'none';
            });
    }

    function showPaper(examinationId, selectedStudentId, passingPercentage) {
        const formData = new FormData();
        formData.append('student_id', selectedStudentId);
        formData.append('examination_id', examinationId);

        fetch("{{ url('view/student/details_result') }}", {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? {'X-CSRF-TOKEN': csrfToken} : {})
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load result details.');
            }

            return response.json();
        })
        .then(response => {
            const result = Array.isArray(response.data)
                ? response.data
                : [];

            const tbody = document.querySelector('#resultPaperTable tbody');
            const totalQuestions = result.length;
            let correctAnswers = 0;
            let attemptedQuestions = 0;

            tbody.innerHTML = '';

            result.forEach((item, index) => {
                const selectedAnswer = item.selected_answer || '';
                const isCorrect =
                    item.correct_answer_text == selectedAnswer;

                if (selectedAnswer) {
                    attemptedQuestions++;
                }

                if (isCorrect) {
                    correctAnswers++;
                }

                const selectedBadge = isCorrect
                    ? `<span class="badge text-bg-success">
                           ${escapeHtml(selectedAnswer || 'Not answered')}
                       </span>`
                    : `<span class="badge text-bg-danger">
                           ${escapeHtml(selectedAnswer || 'Not answered')}
                       </span>`;

                tbody.insertAdjacentHTML('beforeend', `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${escapeHtml(item.question || '-')}</td>
                        <td>
                            <div class="answer-options">
                                <span class="answer-option">${escapeHtml(item.option1 || '-')}</span>
                                <span class="answer-option">${escapeHtml(item.option2 || '-')}</span>
                                <span class="answer-option">${escapeHtml(item.option3 || '-')}</span>
                                <span class="answer-option">${escapeHtml(item.option4 || '-')}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge text-bg-success">
                                ${escapeHtml(item.correct_answer_text || '-')}
                            </span>
                        </td>
                        <td>${selectedBadge}</td>
                    </tr>
                `);
            });

            const incorrectAnswers = Math.max(
                0,
                attemptedQuestions - correctAnswers
            );
            const percentage = totalQuestions
                ? ((correctAnswers / totalQuestions) * 100).toFixed(2)
                : '0.00';
            const passed =
                Number(percentage) >= Number(passingPercentage || 0);

            document.querySelector('.total-question-text').textContent =
                totalQuestions;
            document.getElementById('total_question').value =
                totalQuestions;
            document.getElementById('attempt_question').value =
                attemptedQuestions;
            document.getElementById('correct_answer').value =
                correctAnswers;
            document.getElementById('false_answer').value =
                incorrectAnswers;
            document.getElementById('got_percentge').value =
                `${percentage}%`;

            document.getElementById('result_status_button').innerHTML = `
                <span class="btn ${passed ? 'btn-success' : 'btn-danger'}">
                    ${passed ? 'Passed' : 'Failed'}
                </span>
            `;

            bootstrap.Modal
                .getOrCreateInstance(document.getElementById('paperModal'))
                .show();
        })
        .catch(error => {
            console.error(error);

            if (typeof swal === 'function') {
                swal(
                    'Unable to load result',
                    'Please try again.',
                    'error'
                );
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        fetchExams('ongoing');
        fetchExams('completed');

        debounceSearch(
            document.getElementById('ongoingExamSearch'),
            value => fetchExams('ongoing', 1, value),
            'ongoing'
        );

        debounceSearch(
            document.getElementById('completedExamSearch'),
            value => fetchExams('completed', 1, value),
            'completed'
        );

        document
            .getElementById('resultSearch')
            ?.addEventListener('input', function () {
                filterResultTable(this.value.trim());
            });

        document.addEventListener('click', function (event) {
            const button = event.target.closest('.viewResultPaper');

            if (!button) {
                return;
            }

            showPaper(
                button.dataset.examinationId,
                button.dataset.studentId,
                button.dataset.passingPercentage
            );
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
