@php
$rawTeacherSession = session()->get('teacher_login');
$teacherlogin = null;
if ($rawTeacherSession) {
    if (is_array($rawTeacherSession)) {
        $teacherlogin = $rawTeacherSession[0] ?? null;
    } elseif ($rawTeacherSession instanceof \Illuminate\Support\Collection) {
        $teacherlogin = $rawTeacherSession->first();
    } else {
        $teacherlogin = $rawTeacherSession;
    }
}
@endphp

@if($teacherlogin)

@extends('Admin.teacher.master')

@section('testcontent')

@php
/*
|--------------------------------------------------------------------------
| BASIC DETAILS
|--------------------------------------------------------------------------
*/

$status_details = DB::table('app_program_admin_teacher')
    ->where('id', $teacherlogin->id)
    ->first();

$affiliate_details = DB::table('app_program_affiliate_account')
    ->where('id', $teacherlogin->affiliate_id)
    ->first();

$currentDateTime = \Carbon\Carbon::now();

/*
|--------------------------------------------------------------------------
| COUNTS
|--------------------------------------------------------------------------
*/

$course_count = DB::table('app_program_affliliate_course_listing')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->count();

$enquiry_count = DB::table('app_program_enquiries')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->where(function ($query) {
        $query->where('delete_status', 0)
            ->orWhereNull('delete_status');
    })
    ->count();

$total_visitors = DB::table('affiliate_visitors')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->count();

$total_admission = DB::table('app_program_enquiries')
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->where('is_admission', 1)
    ->where('status', 'DONE')
    ->where(function ($query) {
        $query->where('delete_status', 0)
            ->orWhereNull('delete_status');
    })
    ->get();

$admission_count = $total_admission->count();

$total_fee = $total_admission->sum(function ($student) {
    return is_numeric($student->total_fee)
        ? (float) $student->total_fee
        : 0;
});

$total_submitted_fee = DB::table('app_program_affiliate_fee')
    ->join(
        'app_program_enquiries',
        'app_program_enquiries.id',
        '=',
        'app_program_affiliate_fee.student_id'
    )
    ->where('app_program_affiliate_fee.affiliate_id', $teacherlogin->affiliate_id)
    ->where('app_program_enquiries.status', 'DONE')
    ->where(function ($query) {
        $query->where('app_program_enquiries.delete_status', 0)
            ->orWhereNull('app_program_enquiries.delete_status');
    })
    ->sum('app_program_affiliate_fee.submited_fee');

$total_submitted_fee = is_numeric($total_submitted_fee)
    ? (float) $total_submitted_fee
    : 0;

$fee_due = max(0, $total_fee - $total_submitted_fee);

/*
|--------------------------------------------------------------------------
| ATTENDANCE
|--------------------------------------------------------------------------
*/

$attendanceSummary = DB::table('app_program_present_student')
    ->selectRaw("
        SUM(CASE WHEN attendance_value = 'Present' THEN 1 ELSE 0 END) as present_count,
        SUM(CASE WHEN attendance_value = 'Absent' THEN 1 ELSE 0 END) as absent_count,
        SUM(CASE WHEN attendance_value = 'Late' THEN 1 ELSE 0 END) as late_count,
        SUM(CASE WHEN attendance_value = 'Half Day' THEN 1 ELSE 0 END) as half_day_count
    ")
    ->where('affiliate_id', $teacherlogin->affiliate_id)
    ->whereDate('attendance_date', $currentDateTime)
    ->first();

$present_student = $attendanceSummary->present_count ?? 0;
$absent_student = $attendanceSummary->absent_count ?? 0;
$late_student = $attendanceSummary->late_count ?? 0;
$halfday_student = $attendanceSummary->half_day_count ?? 0;

$staffName = $teacherlogin->name ?? 'Staff Member';
$instituteName = $affiliate_details->business_name ?? 'Institute';
@endphp

@push('styles')
<style>
.staff-dashboard{
    --sd-primary:var(--staff-primary,#5f63f2);
    --sd-primary-dark:var(--staff-primary-dark,#484dcf);
    --sd-primary-soft:var(--staff-primary-soft,#eef0ff);
    --sd-heading:#172033;
    --sd-text:#526076;
    --sd-muted:#8a94a6;
    --sd-border:#e5eaf1;
    --sd-success:#16a66a;
    --sd-warning:#f59e0b;
    --sd-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.staff-dashboard svg{
    width:24px;
    height:24px;
    display:block;
}

.staff-welcome{
    position:relative;
    min-height:198px;
    padding:26px 28px;
    overflow:hidden;
    display:grid;
    grid-template-columns:minmax(0,1fr) 250px;
    align-items:center;
    gap:24px;
    border-radius:24px;
    color:#fff;
    background:
        radial-gradient(circle at 12% 12%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--sd-primary),var(--sd-primary-dark));
    box-shadow:0 20px 48px color-mix(in srgb,var(--sd-primary) 24%,transparent);
}

.staff-welcome:after{
    content:"";
    position:absolute;
    right:-80px;
    bottom:-110px;
    width:290px;
    height:290px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.staff-welcome-content,
.staff-welcome-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.staff-welcome-badge{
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

.staff-welcome h1{
    margin:16px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,40px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.staff-welcome p{
    max-width:650px;
    margin:11px 0 0;
    color:rgba(255,255,255,.83);
    font-size:14px;
    line-height:1.7;
}

.staff-welcome-meta{
    margin-top:18px;
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    color:rgba(255,255,255,.83);
    font-size:12px;
    font-weight:700;
}

.staff-welcome-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.staff-welcome-meta svg{
    width:17px;
    height:17px;
}

.staff-welcome-visual{
    display:flex;
    justify-content:center;
}

.staff-welcome-visual img{
    width:min(220px,100%);
    max-height:150px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.staff-panel{
    overflow:hidden;
    border:1px solid var(--sd-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.staff-panel-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    border-bottom:1px solid var(--sd-border);
}

.staff-panel-header h2{
    margin:0;
    color:var(--sd-heading);
    font-size:19px;
    font-weight:800;
    letter-spacing:-.025em;
}

.staff-panel-header p{
    margin:4px 0 0;
    color:var(--sd-muted);
    font-size:11px;
}

.staff-panel-body{
    padding:18px;
}

.staff-stat-grid{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:14px;
}

.staff-stat-card{
    min-width:0;
    text-decoration:none !important;
    min-height:128px;
    padding:18px;
    display:flex;
    align-items:center;
    gap:14px;
    border:1px solid var(--sd-border);
    border-radius:18px;
    color:inherit;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
    transition:.18s ease;
}

.staff-stat-card:hover{
    transform:translateY(-3px);
    border-color:color-mix(in srgb,var(--sd-primary) 22%,var(--sd-border));
    box-shadow:0 15px 30px rgba(16,24,40,.08);
}

.staff-stat-icon{
    width:52px;
    height:52px;
    flex:0 0 52px;
    display:grid;
    place-items:center;
    border-radius:16px;
    color:var(--sd-primary);
    background:var(--sd-primary-soft);
}

.staff-stat-icon.success{
    color:var(--sd-success);
    background:#eaf9f3;
}

.staff-stat-icon.warning{
    color:var(--sd-warning);
    background:#fff6e6;
}

.staff-stat-icon.danger{
    color:var(--sd-danger);
    background:#fff0f3;
}

.staff-stat-card small{
    display:block;
    color:var(--sd-muted);
    font-size:11px;
    font-weight:800;
}

.staff-stat-card strong{
    display:block;
    margin-top:6px;
    color:var(--sd-heading);
    font-size:25px;
    line-height:1;
    letter-spacing:-.035em;
}

.staff-dashboard-layout{
    display:grid;
    grid-template-columns:minmax(0,1.45fr) minmax(310px,.75fr);
    gap:18px;
}

.staff-dashboard-column{
    min-width:0;
    display:grid;
    align-content:start;
    gap:18px;
}

.staff-finance-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:14px;
}

.staff-finance-card{
    min-width:0;
    padding:18px;
    border:1px solid var(--sd-border);
    border-radius:18px;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
}

.staff-finance-card small{
    display:block;
    color:var(--sd-muted);
    font-size:11px;
    font-weight:800;
}

.staff-finance-card strong{
    display:block;
    margin-top:9px;
    overflow:hidden;
    color:var(--sd-heading);
    font-size:clamp(18px,1.7vw,25px);
    line-height:1.2;
    letter-spacing:-.035em;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.staff-quick-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}

.staff-quick-card{
    min-width:0;
    text-decoration:none !important;
    min-height:96px;
    padding:15px;
    display:flex;
    align-items:center;
    gap:13px;
    border:1px solid var(--sd-border);
    border-radius:17px;
    color:var(--sd-heading);
    background:#fff;
    transition:.18s ease;
}

.staff-quick-card:hover{
    color:var(--sd-primary);
    transform:translateY(-3px);
    border-color:color-mix(in srgb,var(--sd-primary) 24%,var(--sd-border));
    box-shadow:0 14px 28px rgba(16,24,40,.075);
}

.staff-quick-card,
.staff-quick-card:hover,
.staff-quick-card:focus,
.staff-quick-card:active,
.staff-stat-card,
.staff-stat-card:hover,
.staff-stat-card:focus,
.staff-stat-card:active{
    text-decoration:none !important;
}

.staff-quick-card strong,
.staff-quick-card span,
.staff-stat-card strong,
.staff-stat-card small{
    text-decoration:none !important;
}

.staff-quick-icon{
    width:48px;
    height:48px;
    flex:0 0 48px;
    display:grid;
    place-items:center;
    border-radius:15px;
    color:var(--sd-primary);
    background:var(--sd-primary-soft);
}

.staff-quick-card:nth-child(2n) .staff-quick-icon{
    color:var(--sd-success);
    background:#eaf9f3;
}

.staff-quick-card:nth-child(3n) .staff-quick-icon{
    color:var(--sd-warning);
    background:#fff6e6;
}

.staff-quick-card strong{
    display:block;
    font-size:12px;
}

.staff-quick-card span{
    display:block;
    margin-top:3px;
    color:var(--sd-muted);
    font-size:10px;
}

.staff-attendance-list{
    display:grid;
    gap:11px;
}

.staff-attendance-item{
    min-width:0;
    padding:13px 14px;
    display:flex;
    align-items:center;
    gap:14px;
    border:1px solid var(--sd-border);
    border-radius:16px;
    background:#fff;
}

.staff-attendance-dot{
    width:12px !important;
    min-width:12px !important;
    max-width:12px !important;
    height:12px !important;
    min-height:12px !important;
    max-height:12px !important;
    flex:0 0 12px !important;
    border-radius:50%;
    background:var(--sd-primary);
    box-shadow:0 0 0 7px var(--sd-primary-soft);
}

.staff-attendance-dot.success{
    background:var(--sd-success);
    box-shadow:0 0 0 7px #eaf9f3;
}

.staff-attendance-dot.warning{
    background:var(--sd-warning);
    box-shadow:0 0 0 7px #fff6e6;
}

.staff-attendance-dot.danger{
    background:var(--sd-danger);
    box-shadow:0 0 0 7px #fff0f3;
}

.staff-attendance-item > span:not(.staff-attendance-dot){
    min-width:0;
    flex:1;
    color:var(--sd-text);
    font-size:12px;
    font-weight:700;
}

.staff-attendance-item strong{
    flex:0 0 auto;
    max-width:55%;
    overflow:hidden;
    color:var(--sd-heading);
    font-size:16px;
    text-align:right;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.staff-detail-value{
    max-width:58% !important;
    font-size:12px !important;
    line-height:1.35;
}

.staff-dashboard-layout > aside .staff-panel-body{
    padding:16px;
}

.staff-dashboard-layout > aside .staff-attendance-list{
    gap:10px;
}

@media(max-width:1180px){
    .staff-dashboard-layout{
        grid-template-columns:1fr;
    }

    .staff-stat-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:850px){
    .staff-finance-grid{
        grid-template-columns:1fr;
    }

    .staff-finance-card strong{
        white-space:normal;
        overflow-wrap:anywhere;
    }
}


.staff-content{
    scroll-margin-top:78px;
}

.staff-dashboard a{
    text-decoration:none;
}

.staff-panel,
.staff-stat-card,
.staff-quick-card,
.staff-attendance-item,
.staff-finance-card{
    box-sizing:border-box;
}

@media(max-width:600px){
    .staff-attendance-item strong{
        max-width:50%;
    }

    .staff-detail-value{
        max-width:52% !important;
    }
}

@media(max-width:600px){
    .staff-welcome{
        grid-template-columns:1fr;
        padding:22px 18px;
    }

    .staff-welcome-visual{
        display:none;
    }

    .staff-stat-grid,
    .staff-quick-grid{
        grid-template-columns:1fr;
    }

    .staff-panel-header{
        align-items:flex-start;
        flex-direction:column;
    }
}
</style>
@endpush

<div class="staff-dashboard">
    <section class="staff-welcome">
        <div class="staff-welcome-content">
            <span class="staff-welcome-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                    <path d="M12 3 4 7l8 4 8-4-8-4Z"/>
                    <path d="m4 12 8 4 8-4M4 17l8 4 8-4"/>
                </svg>
                Staff Dashboard
            </span>

            <h1>Welcome back, {{ $staffName }}</h1>

            @if(!empty($status_details->staff_group))
            <div class="d-flex align-items-center gap-2 flex-wrap my-2">
                <span class="badge bg-white text-primary fw-bold px-3 py-2 shadow-sm rounded-pill" style="font-size:12px;">
                    <i class="bx bx-layer me-1"></i> Group: {{ $status_details->staff_group }}
                </span>
                @if(!empty($status_details->standard))
                <span class="badge bg-white text-info fw-bold px-3 py-2 shadow-sm rounded-pill" style="font-size:12px;">
                    <i class="bx bx-book-open me-1"></i> Standard: {{ $status_details->standard }}
                </span>
                @endif
            </div>
            @endif

            <p id="staffDailyQuote">
                Rise up, start fresh, and make today productive.
            </p>

            <div class="staff-welcome-meta">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18"/>
                    </svg>
                    {{ $currentDateTime->format('l, d F Y') }}
                </span>

                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                    {{ $currentDateTime->format('h:i A') }}
                </span>
            </div>
        </div>

        <div class="staff-welcome-visual">
            <img
                src="https://partner.digitalclassworld.com/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="Staff dashboard illustration"
            >
        </div>
    </section>

    <!--<section class="staff-panel">-->
    <!--    <div class="staff-panel-header">-->
    <!--        <div>-->
    <!--            <h2>Overview</h2>-->
    <!--            <p>Important institute activity at a glance</p>-->
    <!--        </div>-->
    <!--    </div>-->

    <!--    <div class="staff-panel-body">-->
    <!--        <div class="staff-stat-grid">-->
    <!--            @if(($status_details->front_office ?? 0) == 1)-->
    <!--            <a href="{{ url('staff/viewenquiry') }}" class="staff-stat-card">-->
    <!--                <span class="staff-stat-icon">-->
    <!--                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">-->
    <!--                        <path d="M4 5h16v11H8l-4 4V5Z"/>-->
    <!--                        <path d="M8 9h8M8 13h5"/>-->
    <!--                    </svg>-->
    <!--                </span>-->
    <!--                <span>-->
    <!--                    <small>Total enquiries</small>-->
    <!--                    <strong>{{ number_format($enquiry_count) }}</strong>-->
    <!--                </span>-->
    <!--            </a>-->
    <!--            @endif-->

    <!--            @if(($status_details->student_info ?? 0) == 1)-->
    <!--            <a href="{{ url('staff/student/admission') }}" class="staff-stat-card">-->
    <!--                <span class="staff-stat-icon success">-->
    <!--                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">-->
    <!--                        <circle cx="9" cy="7" r="4"/>-->
    <!--                        <path d="M3 21v-2a6 6 0 0 1 6-6h2"/>-->
    <!--                        <path d="m16 17 2 2 4-4"/>-->
    <!--                    </svg>-->
    <!--                </span>-->
    <!--                <span>-->
    <!--                    <small>Total admissions</small>-->
    <!--                    <strong>{{ number_format($admission_count) }}</strong>-->
    <!--                </span>-->
    <!--            </a>-->
    <!--            @endif-->

    <!--            <div class="staff-stat-card">-->
    <!--                <span class="staff-stat-icon warning">-->
    <!--                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">-->
    <!--                        <circle cx="12" cy="12" r="9"/>-->
    <!--                        <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>-->
    <!--                    </svg>-->
    <!--                </span>-->
    <!--                <span>-->
    <!--                    <small>Website visitors</small>-->
    <!--                    <strong>{{ number_format($total_visitors) }}</strong>-->
    <!--                </span>-->
    <!--            </div>-->

    <!--            <div class="staff-stat-card">-->
    <!--                <span class="staff-stat-icon">-->
    <!--                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9">-->
    <!--                        <path d="M4 5h16v14H4z"/>-->
    <!--                        <path d="M8 9h8M8 13h5"/>-->
    <!--                    </svg>-->
    <!--                </span>-->
    <!--                <span>-->
    <!--                    <small>Published courses</small>-->
    <!--                    <strong>{{ number_format($course_count) }}</strong>-->
    <!--                </span>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->

    <div class="staff-dashboard-layout">
        <div class="staff-dashboard-column">
            @if(($status_details->fee_collection ?? 0) == 1)
            <!--<section class="staff-panel">-->
            <!--    <div class="staff-panel-header">-->
            <!--        <div>-->
            <!--            <h2>Financial summary</h2>-->
            <!--            <p>Total fee, collected amount, and outstanding balance</p>-->
            <!--        </div>-->
            <!--    </div>-->

            <!--    <div class="staff-panel-body">-->
            <!--        <div class="staff-finance-grid">-->
            <!--            <div class="staff-finance-card">-->
            <!--                <small>Total fee</small>-->
            <!--                <strong>₹{{ number_format(max(0, $total_fee), 2) }}</strong>-->
            <!--            </div>-->

            <!--            <div class="staff-finance-card">-->
            <!--                <small>Collected fee</small>-->
            <!--                <strong>₹{{ number_format(max(0, $total_submitted_fee), 2) }}</strong>-->
            <!--            </div>-->

            <!--            <div class="staff-finance-card">-->
            <!--                <small>Outstanding fee</small>-->
            <!--                <strong>₹{{ number_format($fee_due, 2) }}</strong>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</section>-->
            @endif

        </div>

        <aside class="staff-dashboard-column">
            @if(($status_details->attendance ?? 0) == 1)
            <section class="staff-panel">
                <div class="staff-panel-header">
                    <div>
                        <h2>Today’s attendance</h2>
                        <p>Student attendance summary</p>
                    </div>
                </div>

                <div class="staff-panel-body">
                    <div class="staff-attendance-list">
                        <div class="staff-attendance-item">
                            <span class="staff-attendance-dot success"></span>
                            <span>Present</span>
                            <strong>{{ number_format($present_student) }}</strong>
                        </div>

                        <div class="staff-attendance-item">
                            <span class="staff-attendance-dot danger"></span>
                            <span>Absent</span>
                            <strong>{{ number_format($absent_student) }}</strong>
                        </div>

                        <div class="staff-attendance-item">
                            <span class="staff-attendance-dot warning"></span>
                            <span>Late</span>
                            <strong>{{ number_format($late_student) }}</strong>
                        </div>

                        <div class="staff-attendance-item">
                            <span class="staff-attendance-dot"></span>
                            <span>Half day</span>
                            <strong>{{ number_format($halfday_student) }}</strong>
                        </div>
                    </div>
                </div>
            </section>
            @endif

        </aside>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const quotes = [
        'Rise up, start fresh, and make today productive.',
        'Small progress every day creates meaningful results.',
        'A focused morning builds a successful day.',
        'Great teaching begins with patience and purpose.',
        'Today is another opportunity to help someone grow.',
        'Consistency turns ordinary effort into achievement.',
        'Start with confidence and finish with satisfaction.'
    ];

    const quoteElement = document.getElementById('staffDailyQuote');

    if (quoteElement) {
        const quoteIndex = new Date().getDate() % quotes.length;
        quoteElement.textContent = quotes[quoteIndex];
    }
});
</script>
@endpush

@else
<script>
    window.location.href = "{{ url('staff/login') }}";
</script>
@endif
