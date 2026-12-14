@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)

@extends('Admin.student.master')

@section('title', 'Attempt Examination')

@section('testcontent')
@php
$student_details = DB::table('app_program_enquiries')
    ->where('is_admission', 1)
    ->where('admission_status', 1)
    ->where('id', $student_login->id)
    ->first();

$currentDateTime = \Carbon\Carbon::now();

$studentName = $student_details->name
    ?? $student_login->name
    ?? 'Student';

$studentId = $student_details->id
    ?? $student_login->id;

$affiliateId = $student_details->affiliate_id
    ?? $student_login->affiliate_id;

$examId = $exam_details->id ?? 0;
$examTitle = $exam_details->exam_title ?? 'Online Examination';
$durationHours = (int) ($exam_details->duration_hours ?? 0);
$durationMinutes = (int) ($exam_details->duration_minutes ?? 0);
@endphp

@push('styles')
<style>
.exam-attempt-page{
    --attempt-primary:var(--student-primary,#5f63f2);
    --attempt-primary-dark:var(--student-primary-dark,#484dcf);
    --attempt-primary-soft:var(--student-primary-soft,#eef0ff);
    --attempt-heading:#172033;
    --attempt-text:#526076;
    --attempt-muted:#8a94a6;
    --attempt-border:#e5eaf1;
    --attempt-success:#16a66a;
    --attempt-warning:#f59e0b;
    --attempt-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.exam-attempt-page *{
    box-sizing:border-box;
}

.exam-top-card{
    position:relative;
    padding:22px 24px;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    border-radius:22px;
    color:#fff;
    background:
        radial-gradient(circle at 12% 10%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--attempt-primary),var(--attempt-primary-dark));
    box-shadow:0 18px 46px color-mix(in srgb,var(--attempt-primary) 24%,transparent);
}

.exam-top-card::after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-110px;
    width:260px;
    height:260px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.exam-top-content,
.exam-timer-card{
    position:relative;
    z-index:1;
}

.exam-top-content{
    min-width:0;
}

.exam-top-badge{
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:6px 10px;
    border:1px solid rgba(255,255,255,.24);
    border-radius:999px;
    background:rgba(255,255,255,.12);
    font-size:10px;
    font-weight:800;
    letter-spacing:.07em;
    text-transform:uppercase;
}

.exam-top-content h1{
    margin:13px 0 0;
    color:#fff;
    font-size:clamp(25px,2.6vw,36px);
    line-height:1.12;
    letter-spacing:-.04em;
}

.exam-top-content p{
    margin:8px 0 0;
    color:rgba(255,255,255,.82);
    font-size:13px;
}

.exam-top-meta{
    margin-top:14px;
    display:flex;
    flex-wrap:wrap;
    gap:14px;
    color:rgba(255,255,255,.84);
    font-size:11px;
    font-weight:700;
}

.exam-top-meta span{
    display:inline-flex;
    align-items:center;
    gap:6px;
}

.exam-timer-card{
    min-width:200px;
    padding:14px 17px;
    border:1px solid rgba(255,255,255,.22);
    border-radius:16px;
    text-align:center;
    background:rgba(255,255,255,.12);
    backdrop-filter:blur(10px);
}

.exam-timer-card small{
    display:block;
    color:rgba(255,255,255,.76);
    font-size:10px;
    font-weight:800;
    letter-spacing:.08em;
    text-transform:uppercase;
}

.exam-timer-card strong{
    display:block;
    margin-top:6px;
    color:#fff;
    font-size:25px;
    font-variant-numeric:tabular-nums;
    letter-spacing:.04em;
}

.exam-timer-card.warning{
    background:rgba(245,158,11,.20);
}

.exam-timer-card.danger{
    background:rgba(226,74,99,.24);
}

.exam-progress-shell{
    padding:15px 17px;
    border:1px solid var(--attempt-border);
    border-radius:18px;
    background:#fff;
    box-shadow:0 12px 32px rgba(16,24,40,.055);
}

.exam-progress-meta{
    margin-bottom:10px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
}

.exam-progress-meta span{
    color:var(--attempt-muted);
    font-size:11px;
    font-weight:700;
}

.exam-progress-meta strong{
    color:var(--attempt-heading);
    font-size:12px;
}

.exam-progress{
    height:12px;
    overflow:hidden;
    border-radius:999px;
    background:#edf1f6;
}

.exam-progress-bar{
    width:0;
    height:100%;
    border-radius:999px;
    background:linear-gradient(90deg,var(--attempt-primary),var(--attempt-primary-dark));
    transition:width .25s ease;
}

.exam-workspace{
    display:grid;
    grid-template-columns:minmax(0,1fr) 280px;
    gap:18px;
    align-items:start;
}

.exam-question-shell,
.exam-palette-shell{
    border:1px solid var(--attempt-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.exam-question-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    border-bottom:1px solid var(--attempt-border);
}

.exam-question-header h2{
    margin:0;
    color:var(--attempt-heading);
    font-size:18px;
    font-weight:800;
}

.exam-question-header span{
    color:var(--attempt-muted);
    font-size:11px;
    font-weight:700;
}

.exam-question-body{
    padding:24px 20px 20px;
}

.exam-question-text{
    margin:0;
    color:var(--attempt-heading);
    font-size:20px;
    line-height:1.55;
    font-weight:700;
    user-select:none;
}

.exam-option-list{
    margin-top:22px;
    display:grid;
    gap:12px;
}

.exam-option{
    position:relative;
    width:100%;
    min-height:56px;
    padding:13px 15px;
    display:flex;
    align-items:center;
    gap:12px;
    border:1px solid var(--attempt-border);
    border-radius:15px;
    color:var(--attempt-text);
    background:#fff;
    cursor:pointer;
    transition:.18s ease;
}

.exam-option:hover{
    border-color:color-mix(in srgb,var(--attempt-primary) 30%,var(--attempt-border));
    background:var(--attempt-primary-soft);
    transform:translateY(-1px);
}

.exam-option.selected{
    color:var(--attempt-primary);
    border-color:var(--attempt-primary);
    background:var(--attempt-primary-soft);
    box-shadow:0 0 0 3px color-mix(in srgb,var(--attempt-primary) 10%,transparent);
}

.exam-option input{
    position:absolute;
    opacity:0;
    pointer-events:none;
}

.exam-option-marker{
    width:28px;
    height:28px;
    flex:0 0 28px;
    display:grid;
    place-items:center;
    border:2px solid #d7dde6;
    border-radius:50%;
    color:#fff;
    background:#fff;
    font-size:14px;
    font-weight:800;
    transition:.18s ease;
}

.exam-option.selected .exam-option-marker{
    border-color:var(--attempt-primary);
    background:var(--attempt-primary);
}

.exam-option-text{
    flex:1;
    min-width:0;
    font-size:13px;
    font-weight:600;
    overflow-wrap:anywhere;
    user-select:none;
}

.exam-question-footer{
    padding:15px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    border-top:1px solid var(--attempt-border);
    background:#fbfcfe;
}

.exam-question-footer .btn{
    min-height:42px;
    border-radius:11px;
    font-size:12px;
    font-weight:800;
}

.exam-question-footer .btn-primary{
    border-color:var(--attempt-primary);
    background:linear-gradient(135deg,var(--attempt-primary),var(--attempt-primary-dark));
}

.exam-palette-shell{
    position:sticky;
    top:96px;
    overflow:hidden;
}

.exam-palette-header{
    padding:17px 18px;
    border-bottom:1px solid var(--attempt-border);
}

.exam-palette-header h3{
    margin:0;
    color:var(--attempt-heading);
    font-size:16px;
    font-weight:800;
}

.exam-palette-header p{
    margin:4px 0 0;
    color:var(--attempt-muted);
    font-size:10px;
}

.exam-palette-body{
    padding:16px;
}

.question-palette{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    gap:8px;
}

.question-number{
    width:100%;
    aspect-ratio:1;
    border:1px solid var(--attempt-border);
    border-radius:10px;
    display:grid;
    place-items:center;
    color:var(--attempt-text);
    background:#fff;
    font-size:11px;
    font-weight:800;
    cursor:pointer;
    transition:.18s ease;
}

.question-number:hover{
    color:var(--attempt-primary);
    border-color:var(--attempt-primary);
}

.question-number.current{
    color:#fff;
    border-color:var(--attempt-primary);
    background:var(--attempt-primary);
}

.question-number.answered{
    color:#fff;
    border-color:var(--attempt-success);
    background:var(--attempt-success);
}

.question-number.current.answered{
    box-shadow:0 0 0 3px var(--attempt-primary-soft);
}

.exam-legend{
    margin-top:16px;
    display:grid;
    gap:8px;
}

.exam-legend-item{
    display:flex;
    align-items:center;
    gap:8px;
    color:var(--attempt-muted);
    font-size:10px;
    font-weight:700;
}

.exam-legend-dot{
    width:11px;
    height:11px;
    border-radius:4px;
    border:1px solid var(--attempt-border);
    background:#fff;
}

.exam-legend-dot.current{
    border-color:var(--attempt-primary);
    background:var(--attempt-primary);
}

.exam-legend-dot.answered{
    border-color:var(--attempt-success);
    background:var(--attempt-success);
}

.exam-submit-button{
    width:100%;
    margin-top:16px;
    min-height:42px;
    border:0;
    border-radius:11px;
    color:#fff;
    background:linear-gradient(135deg,var(--attempt-success),#108455);
    font-size:12px;
    font-weight:800;
}

.exam-loading{
    position:fixed;
    inset:0;
    z-index:2000;
    display:none;
    place-items:center;
    background:rgba(15,23,42,.45);
}

.exam-loading.show{
    display:grid;
}

.exam-loading-card{
    min-width:180px;
    padding:20px;
    border-radius:16px;
    text-align:center;
    background:#fff;
    box-shadow:0 24px 60px rgba(16,24,40,.22);
}

.exam-spinner{
    width:36px;
    height:36px;
    margin:0 auto;
    border:4px solid #e6eaf0;
    border-top-color:var(--attempt-primary);
    border-radius:50%;
    animation:examSpin .8s linear infinite;
}

.exam-loading-card span{
    display:block;
    margin-top:10px;
    color:var(--attempt-text);
    font-size:11px;
    font-weight:700;
}

@keyframes examSpin{
    to{transform:rotate(360deg)}
}

.submit-summary{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:10px;
}

.submit-summary-card{
    padding:13px;
    border:1px solid var(--attempt-border);
    border-radius:13px;
    text-align:center;
    background:#f8fafc;
}

.submit-summary-card small{
    display:block;
    color:var(--attempt-muted);
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
}

.submit-summary-card strong{
    display:block;
    margin-top:5px;
    color:var(--attempt-heading);
    font-size:18px;
}

@media(max-width:1050px){
    .exam-workspace{
        grid-template-columns:1fr;
    }

    .exam-palette-shell{
        position:static;
    }
}

@media(max-width:700px){
    .exam-top-card{
        align-items:flex-start;
        flex-direction:column;
        padding:21px 18px;
    }

    .exam-timer-card{
        width:100%;
        min-width:0;
        text-align:left;
    }

    .exam-timer-card strong{
        font-size:22px;
    }

    .exam-question-body{
        padding:20px 15px;
    }

    .exam-question-text{
        font-size:18px;
    }

    .exam-question-footer{
        padding:13px 15px;
    }

    .question-palette{
        grid-template-columns:repeat(6,minmax(0,1fr));
    }

    .submit-summary{
        grid-template-columns:1fr;
    }
}
</style>
@endpush

<div class="exam-attempt-page">
    <input type="hidden" id="affiliate_id" value="{{ $affiliateId }}">
    <input type="hidden" id="student_id" value="{{ $studentId }}">
    <input type="hidden" id="examination_id" value="{{ $examId }}">
    <input type="hidden" id="hour_time" value="{{ $durationHours }}">
    <input type="hidden" id="minute_time" value="{{ $durationMinutes }}">

    <section class="exam-top-card">
        <div class="exam-top-content">
            <span class="exam-top-badge">
                <i class="bx bx-edit-alt"></i>
                Live Examination
            </span>

            <h1>{{ $examTitle }}</h1>

            <p>
                Answer each question carefully. Your selected answer is saved
                before moving to another question.
            </p>

            <div class="exam-top-meta">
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

        <div class="exam-timer-card" id="examTimerCard">
            <small>Time Remaining</small>
            <strong id="timer">00:00:00</strong>
        </div>
    </section>

    <section class="exam-progress-shell">
        <div class="exam-progress-meta">
            <span>
                Answered:
                <strong id="answeredCount">0</strong>
                /
                <strong id="totalQuestionCount">0</strong>
            </span>

            <strong id="progressText">0%</strong>
        </div>

        <div class="exam-progress">
            <div class="exam-progress-bar" id="progressBar"></div>
        </div>
    </section>

    <section class="exam-workspace">
        <div class="exam-question-shell">
            <div class="exam-question-header">
                <h2 id="questionTitle">Question</h2>
                <span id="questionPosition">0 of 0</span>
            </div>

            <div class="exam-question-body">
                <p class="exam-question-text" id="questionText">
                    Loading question...
                </p>

                <div class="exam-option-list" id="optionList">
                    @for($option = 1; $option <= 4; $option++)
                        <label class="exam-option" data-option-index="{{ $option - 1 }}">
                            <input
                                type="radio"
                                name="quiz-option"
                                id="option{{ $option }}"
                            >

                            <span class="exam-option-marker">
                                {{ chr(64 + $option) }}
                            </span>

                            <span class="exam-option-text">
                                Option {{ $option }}
                            </span>
                        </label>
                    @endfor
                </div>
            </div>

            <div class="exam-question-footer">
                <button
                    type="button"
                    class="btn btn-light"
                    id="prevBtn"
                    disabled
                >
                    <i class="bx bx-left-arrow-alt"></i>
                    Previous
                </button>

                <button
                    type="button"
                    class="btn btn-primary"
                    id="nextBtn"
                >
                    Save & Next
                    <i class="bx bx-right-arrow-alt"></i>
                </button>
            </div>
        </div>

        <aside class="exam-palette-shell">
            <div class="exam-palette-header">
                <h3>Question Palette</h3>
                <p>Select a question to review it</p>
            </div>

            <div class="exam-palette-body">
                <div class="question-palette" id="questionPalette"></div>

                <div class="exam-legend">
                    <div class="exam-legend-item">
                        <span class="exam-legend-dot current"></span>
                        Current Question
                    </div>

                    <div class="exam-legend-item">
                        <span class="exam-legend-dot answered"></span>
                        Answered
                    </div>

                    <div class="exam-legend-item">
                        <span class="exam-legend-dot"></span>
                        Not Answered
                    </div>
                </div>

                <button
                    type="button"
                    class="exam-submit-button"
                    id="openSubmitModal"
                >
                    Submit Examination
                </button>
            </div>
        </aside>
    </section>
</div>

<div class="exam-loading" id="examLoading">
    <div class="exam-loading-card">
        <div class="exam-spinner"></div>
        <span id="loadingText">Loading examination...</span>
    </div>
</div>

<div
    class="modal fade"
    id="submitExamModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Submit Examination?</h5>
                    <small class="text-muted">
                        Review your progress before submitting.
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
                <div class="submit-summary">
                    <div class="submit-summary-card">
                        <small>Total</small>
                        <strong id="modalTotalCount">0</strong>
                    </div>

                    <div class="submit-summary-card">
                        <small>Answered</small>
                        <strong id="modalAnsweredCount">0</strong>
                    </div>

                    <div class="submit-summary-card">
                        <small>Remaining</small>
                        <strong id="modalRemainingCount">0</strong>
                    </div>
                </div>

                <div class="alert alert-warning mt-3 mb-0">
                    Once submitted, you cannot change your answers.
                </div>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal"
                >
                    Review Questions
                </button>

                <button
                    type="button"
                    class="btn btn-success"
                    id="confirmSubmitExam"
                >
                    Submit Exam
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const examinationId = document.getElementById('examination_id')?.value;
    const affiliateId = document.getElementById('affiliate_id')?.value;
    const studentId = document.getElementById('student_id')?.value;
    const durationHours = Number(document.getElementById('hour_time')?.value || 0);
    const durationMinutes = Number(document.getElementById('minute_time')?.value || 0);
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const storagePrefix = `exam_${examinationId}_${studentId}`;
    const startKey = `${storagePrefix}_start_time`;
    const answerKey = `${storagePrefix}_answers`;
    const currentKey = `${storagePrefix}_current_question`;

    let questions = [];
    let currentIndex = 0;
    let answers = {};
    let timerInterval = null;
    let isSaving = false;

    const loading = document.getElementById('examLoading');
    const loadingText = document.getElementById('loadingText');
    const timerElement = document.getElementById('timer');
    const timerCard = document.getElementById('examTimerCard');
    const questionTitle = document.getElementById('questionTitle');
    const questionPosition = document.getElementById('questionPosition');
    const questionText = document.getElementById('questionText');
    const optionLabels = Array.from(document.querySelectorAll('.exam-option'));
    const optionInputs = Array.from(
        document.querySelectorAll('input[name="quiz-option"]')
    );
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const palette = document.getElementById('questionPalette');
    const answeredCount = document.getElementById('answeredCount');
    const totalQuestionCount = document.getElementById('totalQuestionCount');
    const progressText = document.getElementById('progressText');
    const progressBar = document.getElementById('progressBar');

    function showLoading(message = 'Please wait...') {
        loadingText.textContent = message;
        loading.classList.add('show');
    }

    function hideLoading() {
        loading.classList.remove('show');
    }

    function getStoredAnswers() {
        try {
            return JSON.parse(localStorage.getItem(answerKey) || '{}');
        } catch (error) {
            return {};
        }
    }

    function saveLocalAnswers() {
        localStorage.setItem(answerKey, JSON.stringify(answers));
        localStorage.setItem(currentKey, String(currentIndex));
    }

    function initializeTimer() {
        const durationMs =
            (durationHours * 60 * 60 * 1000) +
            (durationMinutes * 60 * 1000);

        let startTime = Number(localStorage.getItem(startKey));

        if (!startTime) {
            startTime = Date.now();
            localStorage.setItem(startKey, String(startTime));
        }

        function updateTimer() {
            const elapsed = Date.now() - startTime;
            const remaining = Math.max(0, durationMs - elapsed);

            const hours = Math.floor(remaining / 3600000);
            const minutes = Math.floor((remaining % 3600000) / 60000);
            const seconds = Math.floor((remaining % 60000) / 1000);

            timerElement.textContent =
                `${String(hours).padStart(2, '0')}:` +
                `${String(minutes).padStart(2, '0')}:` +
                `${String(seconds).padStart(2, '0')}`;

            timerCard.classList.toggle('warning', remaining <= 10 * 60 * 1000);
            timerCard.classList.toggle('danger', remaining <= 5 * 60 * 1000);

            if (remaining <= 0) {
                clearInterval(timerInterval);
                submitExam(true);
            }
        }

        updateTimer();
        timerInterval = setInterval(updateTimer, 1000);
    }

    function updateProgress() {
        const total = questions.length;
        const answered = Object.keys(answers).filter(
            key => answers[key] !== null && answers[key] !== ''
        ).length;
        const percentage = total ? Math.round((answered / total) * 100) : 0;

        answeredCount.textContent = answered;
        totalQuestionCount.textContent = total;
        progressText.textContent = `${percentage}%`;
        progressBar.style.width = `${percentage}%`;

        document.getElementById('modalTotalCount').textContent = total;
        document.getElementById('modalAnsweredCount').textContent = answered;
        document.getElementById('modalRemainingCount').textContent =
            Math.max(0, total - answered);
    }

    function renderPalette() {
        palette.innerHTML = '';

        questions.forEach((question, index) => {
            const button = document.createElement('button');
            const hasAnswer = Boolean(answers[question.id]);

            button.type = 'button';
            button.className = 'question-number';
            button.textContent = index + 1;

            if (index === currentIndex) {
                button.classList.add('current');
            }

            if (hasAnswer) {
                button.classList.add('answered');
            }

            button.addEventListener('click', function () {
                currentIndex = index;
                saveLocalAnswers();
                renderQuestion();
            });

            palette.appendChild(button);
        });
    }

    function renderQuestion() {
        if (!questions.length) {
            questionText.textContent = 'No questions are available.';
            prevBtn.disabled = true;
            nextBtn.disabled = true;
            return;
        }

        const question = questions[currentIndex];
        const options = [
            question.option1,
            question.option2,
            question.option3,
            question.option4
        ];

        questionTitle.textContent = `Question ${currentIndex + 1}`;
        questionPosition.textContent =
            `${currentIndex + 1} of ${questions.length}`;
        questionText.textContent = question.question || 'Untitled question';

        options.forEach((optionText, index) => {
            const input = optionInputs[index];
            const label = optionLabels[index];
            const text = label.querySelector('.exam-option-text');

            input.value = optionText || '';
            input.checked = answers[question.id] === optionText;
            text.textContent = optionText || `Option ${index + 1}`;

            label.classList.toggle('selected', input.checked);
            label.style.display = optionText ? 'flex' : 'none';
        });

        prevBtn.disabled = currentIndex === 0;
        nextBtn.innerHTML =
            currentIndex === questions.length - 1
                ? 'Save & Review <i class="bx bx-check"></i>'
                : 'Save & Next <i class="bx bx-right-arrow-alt"></i>';

        renderPalette();
        updateProgress();
    }

    function fetchQuestions() {
        showLoading('Loading examination...');

        fetch(
            `{{ url('attempt_question/api') }}` +
            `?examination_id=${encodeURIComponent(examinationId)}`,
            {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
        )
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load questions.');
            }

            return response.json();
        })
        .then(response => {
            questions = Array.isArray(response.data) ? response.data : [];
            answers = getStoredAnswers();

            const storedIndex = Number(localStorage.getItem(currentKey) || 0);
            currentIndex = Math.min(
                Math.max(0, storedIndex),
                Math.max(0, questions.length - 1)
            );

            renderQuestion();
        })
        .catch(error => {
            console.error(error);
            questionText.textContent =
                'Unable to load examination questions. Please refresh the page.';

            if (typeof swal === 'function') {
                swal(
                    'Unable to load exam',
                    'Please refresh the page and try again.',
                    'error'
                );
            }
        })
        .finally(hideLoading);
    }

    function getSelectedAnswer() {
        return document
            .querySelector('input[name="quiz-option"]:checked')
            ?.value || '';
    }

    function saveCurrentAnswer() {
        if (isSaving || !questions.length) {
            return Promise.reject(new Error('Unable to save answer.'));
        }

        const selectedAnswer = getSelectedAnswer();

        if (!selectedAnswer) {
            if (typeof swal === 'function') {
                swal(
                    'Select an answer',
                    'Please choose one option before continuing.',
                    'warning'
                );
            }

            return Promise.reject(new Error('No answer selected.'));
        }

        const question = questions[currentIndex];
        isSaving = true;
        nextBtn.disabled = true;
        showLoading('Saving answer...');

        const formData = new FormData();
        formData.append('question_id', question.id);
        formData.append('selected_answer', selectedAnswer);
        formData.append('examination_id', examinationId);
        formData.append('affiliate_id', affiliateId);
        formData.append('student_id', studentId);

        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        return fetch(`{{ url('submit_answer/api') }}`, {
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
                throw new Error('Unable to save answer.');
            }

            return response.json();
        })
        .then(response => {
            answers[question.id] = selectedAnswer;
            saveLocalAnswers();
            updateProgress();
            renderPalette();

            return response;
        })
        .catch(error => {
            console.error(error);

            if (typeof swal === 'function') {
                swal(
                    'Answer not saved',
                    'Please check your connection and try again.',
                    'error'
                );
            }

            throw error;
        })
        .finally(() => {
            isSaving = false;
            nextBtn.disabled = false;
            hideLoading();
        });
    }

    function openSubmitModal() {
        updateProgress();

        bootstrap.Modal
            .getOrCreateInstance(document.getElementById('submitExamModal'))
            .show();
    }

    function clearExamStorage() {
        localStorage.removeItem(startKey);
        localStorage.removeItem(answerKey);
        localStorage.removeItem(currentKey);
    }

    function submitExam(autoSubmit = false) {
        const modalElement = document.getElementById('submitExamModal');
        const modal = bootstrap.Modal.getInstance(modalElement);

        modal?.hide();
        showLoading('Submitting examination...');

        clearInterval(timerInterval);
        clearExamStorage();

        if (autoSubmit && typeof swal === 'function') {
            swal(
                'Time is up',
                'Your examination has been submitted automatically.',
                'info'
            ).then(() => {
                window.location.href = '/student/all-quizs';
            });

            return;
        }

        if (typeof swal === 'function') {
            swal(
                'Examination submitted',
                'Your answers have been saved successfully.',
                'success'
            ).then(() => {
                window.location.href = '/student/all-quizs';
            });
        } else {
            window.location.href = '/student/all-quizs';
        }
    }

    optionLabels.forEach(label => {
        label.addEventListener('click', function () {
            const input = this.querySelector('input');

            optionLabels.forEach(item => item.classList.remove('selected'));
            optionInputs.forEach(item => {
                item.checked = false;
            });

            input.checked = true;
            this.classList.add('selected');
        });
    });

    prevBtn.addEventListener('click', function () {
        if (currentIndex <= 0) {
            return;
        }

        currentIndex--;
        saveLocalAnswers();
        renderQuestion();
    });

    nextBtn.addEventListener('click', function () {
        saveCurrentAnswer()
            .then(() => {
                if (currentIndex < questions.length - 1) {
                    currentIndex++;
                    saveLocalAnswers();
                    renderQuestion();
                } else {
                    openSubmitModal();
                }
            })
            .catch(() => {
                // Error message is already displayed.
            });
    });

    document
        .getElementById('openSubmitModal')
        .addEventListener('click', openSubmitModal);

    document
        .getElementById('confirmSubmitExam')
        .addEventListener('click', function () {
            submitExam(false);
        });

    window.addEventListener('beforeunload', function (event) {
        if (questions.length) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        initializeTimer();
        fetchQuestions();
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
