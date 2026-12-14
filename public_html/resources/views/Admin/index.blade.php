@if(Session::get('admin_login'))
@php $adminlogin = session()->get('admin_login')[0] ?? null; @endphp

@extends('Admin.layouts.testmaster')

@section('testcontent')
@php
$currentDateTime = \Carbon\Carbon::now();
$currentMonth = $currentDateTime->month;

/*
|--------------------------------------------------------------------------
| DASHBOARD COUNTS
|--------------------------------------------------------------------------
*/

$enquiry_count = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where('delete_status', 0)
    ->where('direct_admission', 0)
    ->count();

$admissionQuery = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where(function ($q) {
        $q->where('is_admission', 1)->orWhere('direct_admission', 1)->orWhere('admission_status', 1);
    })
    ->where(function ($q) {
        $q->where('delete_status', 0)->orWhereNull('delete_status');
    })
    ->where(function ($q) {
        $q->where('upgrade_status', 0)->orWhereNull('upgrade_status');
    })
    ->where(function ($q) {
        $q->where('course_status', 0)->orWhereNull('course_status');
    });

$admission_count = (clone $admissionQuery)->count();
$total_fee = (clone $admissionQuery)->sum('total_fee');

$total_staff = DB::table('app_program_admin_teacher')
    ->where('affiliate_id', $adminlogin->id)
    ->count();

$total_visitors = DB::table('affiliate_visitors')
    ->where('affiliate_id', $adminlogin->id)
    ->count();

/*
|--------------------------------------------------------------------------
| ATTENDANCE
|--------------------------------------------------------------------------
*/

$studentAttendance = DB::table('app_program_present_student')
    ->selectRaw("
        SUM(CASE WHEN attendance_value = 'Present' THEN 1 ELSE 0 END) as present_student,
        SUM(CASE WHEN attendance_value = 'Absent' THEN 1 ELSE 0 END) as absent_student,
        SUM(CASE WHEN attendance_value = 'Late' THEN 1 ELSE 0 END) as late_student,
        SUM(CASE WHEN attendance_value = 'Half Day' THEN 1 ELSE 0 END) as halfday_student
    ")
    ->where('affiliate_id', $adminlogin->id)
    ->whereDate('attendance_date', $currentDateTime)
    ->first();

$present_student = $studentAttendance->present_student ?? 0;
$absent_student = $studentAttendance->absent_student ?? 0;
$late_student = $studentAttendance->late_student ?? 0;
$halfday_student = $studentAttendance->halfday_student ?? 0;

$present_emp = DB::table('app_program_present_employee')
    ->where('affiliate_id', $adminlogin->id)
    ->where('attendance_value', 'Present')
    ->whereDate('attendance_date', $currentDateTime)
    ->count();

/*
|--------------------------------------------------------------------------
| FEES
|--------------------------------------------------------------------------
*/

$total_sbmited_fee = DB::table('app_program_affiliate_fee')
    ->join(
        'app_program_enquiries',
        'app_program_enquiries.id',
        '=',
        'app_program_affiliate_fee.student_id'
    )
    ->where('app_program_affiliate_fee.affiliate_id', $adminlogin->id)
    ->where('app_program_affiliate_fee.paid_status', 'Paid')
    ->where(function ($q) {
        $q->where('app_program_enquiries.is_admission', 1)->orWhere('app_program_enquiries.direct_admission', 1)->orWhere('app_program_enquiries.admission_status', 1);
    })
    ->where(function ($q) {
        $q->where('app_program_enquiries.delete_status', 0)->orWhereNull('app_program_enquiries.delete_status');
    })
    ->where(function ($q) {
        $q->where('app_program_enquiries.upgrade_status', 0)->orWhereNull('app_program_enquiries.upgrade_status');
    })
    ->where(function ($q) {
        $q->where('app_program_enquiries.course_status', 0)->orWhereNull('app_program_enquiries.course_status');
    })
    ->sum('app_program_affiliate_fee.submited_fee');

$today_sbmited_fee = DB::table('app_program_affiliate_fee')
    ->join(
        'app_program_enquiries',
        'app_program_enquiries.id',
        '=',
        'app_program_affiliate_fee.student_id'
    )
    ->where('app_program_affiliate_fee.affiliate_id', $adminlogin->id)
    ->where('app_program_affiliate_fee.paid_status', 'Paid')
    ->where(function ($q) {
        $q->where('app_program_enquiries.is_admission', 1)->orWhere('app_program_enquiries.direct_admission', 1)->orWhere('app_program_enquiries.admission_status', 1);
    })
    ->where(function ($q) {
        $q->where('app_program_enquiries.delete_status', 0)->orWhereNull('app_program_enquiries.delete_status');
    })
    ->where(function ($q) {
        $q->where('app_program_enquiries.upgrade_status', 0)->orWhereNull('app_program_enquiries.upgrade_status');
    })
    ->where(function ($q) {
        $q->where('app_program_enquiries.course_status', 0)->orWhereNull('app_program_enquiries.course_status');
    })
    ->whereDate('app_program_affiliate_fee.created_at', today())
    ->sum('app_program_affiliate_fee.submited_fee');

$display_total_fee = max(0, (float) $total_fee);
$display_collected_fee = max(0, (float) $total_sbmited_fee);
$fee_due = max(0, $display_total_fee - $display_collected_fee);

/*
|--------------------------------------------------------------------------
| TODAY DUE FEES
|--------------------------------------------------------------------------
*/

$today_due_fee = DB::table('app_program_enquiries')
    ->leftJoin(
        'app_program_affiliate_fee',
        'app_program_affiliate_fee.student_id',
        '=',
        'app_program_enquiries.id'
    )
    ->where('app_program_enquiries.affiliate_id', $adminlogin->id)
    ->whereDate('app_program_enquiries.next_due_date', $currentDateTime)
    ->where('app_program_enquiries.status', 'DONE')
    ->where('app_program_enquiries.delete_status', 0)
    ->where('app_program_enquiries.upgrade_status', 0)
    ->groupBy(
        'app_program_enquiries.id',
        'app_program_enquiries.name',
        'app_program_enquiries.standard',
        'app_program_enquiries.section',
        'app_program_enquiries.photo',
        'app_program_enquiries.total_fee'
    )
    ->select(
        'app_program_enquiries.id',
        'app_program_enquiries.name',
        'app_program_enquiries.standard',
        'app_program_enquiries.section',
        'app_program_enquiries.photo',
        'app_program_enquiries.total_fee',
        DB::raw('COALESCE(SUM(app_program_affiliate_fee.submited_fee),0) as total_collected_fee'),
        DB::raw('(app_program_enquiries.total_fee - COALESCE(SUM(app_program_affiliate_fee.submited_fee),0)) as due_fee')
    )
    ->havingRaw('(app_program_enquiries.total_fee - COALESCE(SUM(app_program_affiliate_fee.submited_fee),0)) > 0')
    ->limit(10)
    ->get();

/*
|--------------------------------------------------------------------------
| UPCOMING BIRTHDAYS
|--------------------------------------------------------------------------
*/

$student_birthday = DB::table('app_program_enquiries')
    ->where('affiliate_id', $adminlogin->id)
    ->where('delete_status', 0)
    ->where('upgrade_status', 0)
    ->whereNotNull('dob')
    ->whereMonth('dob', $currentMonth)
    ->whereDay('dob', '>=', $currentDateTime->day)
    ->orderByRaw('DAY(dob) ASC')
    ->limit(5)
    ->get();

$employee_birthday = DB::table('app_program_affiliate_employee')
    ->where('affiliate_id', $adminlogin->id)
    ->whereNotNull('dob')
    ->whereMonth('dob', $currentMonth)
    ->whereDay('dob', '>=', $currentDateTime->day)
    ->orderByRaw('DAY(dob) ASC')
    ->limit(5)
    ->get();

/*
|--------------------------------------------------------------------------
| SETTINGS
|--------------------------------------------------------------------------
*/

$plan = DB::table('app_program_premuim')
    ->where('affiliate_id', $adminlogin->id)
    ->first();

$menubar = DB::table('app_program_sidebar')
    ->where('affiliate_id', $adminlogin->id)
    ->first();

$url_slug = $adminlogin->url_slug ?? '';
$websiteEnabled = empty($menubar) || ($menubar->Website_Builder ?? 0) == 1;
$attendanceEnabled = empty($menubar) || ($menubar->Attendance ?? 0) == 1;
$certificateEnabled = empty($menubar) || !isset($menubar->Certificates) || ($menubar->Certificates != '0');
$examEnabled = empty($menubar) || ($menubar->examination ?? 0) == 1;

$dashboardName = $adminlogin->business_name ?? 'Institute';
$planName = $plan->package ?? 'No active plan';
$planExpiry = (!empty($plan) && !empty($plan->expiry))
    ? \Carbon\Carbon::parse($plan->expiry)->format('d M Y')
    : 'Not available';
@endphp

@push('styles')
<style>
.dashboard-page{
    --dash-primary:var(--admin-primary,#5f63f2);
    --dash-primary-dark:var(--admin-primary-dark,#484dcf);
    --dash-primary-soft:var(--admin-primary-soft,#eef0ff);
    --dash-orange:color-mix(in srgb,var(--dash-primary) 78%,#f28c38);
    --dash-orange-soft:color-mix(in srgb,var(--dash-primary) 10%,#ffffff);
    --dash-green:color-mix(in srgb,var(--dash-primary) 58%,#16a66a);
    --dash-green-soft:color-mix(in srgb,var(--dash-primary) 9%,#ffffff);
    --dash-cyan:color-mix(in srgb,var(--dash-primary) 62%,#1f9dc9);
    --dash-cyan-soft:color-mix(in srgb,var(--dash-primary) 9%,#ffffff);
    --dash-pink:color-mix(in srgb,var(--dash-primary) 55%,#e85d8f);
    --dash-pink-soft:color-mix(in srgb,var(--dash-primary) 9%,#ffffff);
    --dash-heading:#172033;
    --dash-text:#4d5b71;
    --dash-muted:#8e9aaf;
    --dash-border:#e5eaf1;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:20px;
    overflow-x:hidden;
}

.dashboard-plan svg,
.dashboard-plan-meta svg,
.dashboard-stat-icon svg,
.quick-action-icon svg,
.chart-summary-icon svg{
    width:24px;
    height:24px;
    display:block;
    flex:0 0 auto;
}

/* Never resize ApexCharts SVG elements */
.dashboard-page .apexcharts-canvas svg,
.dashboard-page .apexcharts-svg{
    width:auto !important;
    height:auto !important;
    max-width:none !important;
    display:block !important;
}

.dashboard-hero{
    position:relative;
    width:100%;
    min-width:0;
    min-height:190px;
    padding:24px 28px;
    overflow:hidden;
    display:grid;
    grid-template-columns:minmax(0,1fr) 260px;
    align-items:center;
    gap:30px;
    border:1px solid color-mix(in srgb,var(--dash-primary) 16%,transparent);
    border-radius:26px;
    background:
        radial-gradient(circle at 12% 10%,rgba(255,255,255,.25),transparent 28%),
        radial-gradient(circle at 88% 12%,rgba(255,255,255,.18),transparent 24%),
        linear-gradient(
            135deg,
            var(--dash-primary) 0%,
            color-mix(in srgb,var(--dash-primary) 88%,#2634a8) 55%,
            var(--dash-primary-dark) 100%
        );
    box-shadow:0 22px 55px color-mix(in srgb,var(--dash-primary) 25%,transparent);
}

.dashboard-hero:after{
    content:"";
    position:absolute;
    right:-80px;
    bottom:-110px;
    width:310px;
    height:310px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.dashboard-hero > div{
    position:relative;
    z-index:1;
    min-width:0;
}

.dashboard-plan{
    display:inline-flex;
    align-items:center;
    gap:9px;
    padding:8px 13px;
    border:1px solid rgba(255,255,255,.24);
    border-radius:999px;
    color:#fff;
    background:rgba(255,255,255,.13);
    backdrop-filter:blur(8px);
    font-size:11px;
    font-weight:800;
    letter-spacing:.07em;
    text-transform:uppercase;
}

.dashboard-plan svg{
    width:17px;
    height:17px;
}

.dashboard-hero h1{
    margin:14px 0 0;
    color:#fff;
    font-size:clamp(28px,2.8vw,38px);
    line-height:1.08;
    letter-spacing:-.05em;
}

.dashboard-hero p{
    max-width:680px;
    margin:10px 0 0;
    color:rgba(255,255,255,.82);
    font-size:14px;
    line-height:1.75;
}

.dashboard-plan-meta{
    margin-top:16px;
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    color:rgba(255,255,255,.82);
    font-size:12px;
    font-weight:700;
}

.dashboard-plan-meta span{
    display:inline-flex;
    align-items:center;
    gap:8px;
}

.dashboard-plan-meta svg{
    width:17px;
    height:17px;
}

.dashboard-hero-visual{
    display:flex;
    justify-content:center;
}

.dashboard-hero-visual img{
    width:min(230px,100%);
    max-height:155px;
    object-fit:contain;
    filter:drop-shadow(0 22px 35px rgba(18,22,90,.25));
}

.dashboard-section{
    width:100%;
    min-width:0;
    overflow:hidden;
    border:1px solid var(--dash-border);
    border-radius:24px;
    background:#fff;
    box-shadow:0 15px 42px rgba(16,24,40,.07);
}

.dashboard-section-header{
    padding:20px 22px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--dash-border);
    background:linear-gradient(180deg,#fff 0%,#fcfdff 100%);
}

.dashboard-section-header h2{
    margin:0;
    color:var(--dash-heading);
    font-size:20px;
    font-weight:800;
    letter-spacing:-.03em;
}

.dashboard-section-header p{
    margin:4px 0 0;
    color:var(--dash-muted);
    font-size:11px;
}

.dashboard-section-body{
    min-width:0;
    padding:20px;
}

.dashboard-stat-grid{
    width:100%;
    min-width:0;
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:16px;
}

.dashboard-stat{
    position:relative;
    min-width:0;
    min-height:142px;
    padding:20px;
    overflow:hidden;
    display:flex;
    align-items:center;
    gap:16px;
    border:1px solid var(--dash-border);
    border-radius:20px;
    color:inherit;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
    transition:.2s ease;
}

.dashboard-stat:after{
    content:"";
    position:absolute;
    right:-34px;
    bottom:-42px;
    width:125px;
    height:125px;
    border-radius:50%;
    background:color-mix(in srgb,var(--dash-primary) 4.5%,transparent);
}

.dashboard-stat:hover{
    transform:translateY(-4px);
    border-color:color-mix(in srgb,var(--dash-primary) 24%,transparent);
    box-shadow:0 18px 38px color-mix(in srgb,var(--dash-primary) 10%,rgba(16,24,40,.08));
}

.dashboard-stat-icon{
    position:relative;
    z-index:1;
    width:58px;
    height:58px;
    flex:0 0 58px;
    display:grid;
    place-items:center;
    border-radius:18px;
    color:var(--dash-primary);
    background:var(--dash-primary-soft);
    box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--dash-primary) 8%,transparent);
}

.dashboard-stat-icon.success{
    color:var(--dash-green);
    background:var(--dash-green-soft);
}

.dashboard-stat-icon.warning{
    color:var(--dash-orange);
    background:var(--dash-orange-soft);
}

.dashboard-stat-icon.danger{
    color:var(--dash-pink);
    background:var(--dash-pink-soft);
}

.dashboard-stat small{
    display:block;
    color:var(--dash-muted);
    font-size:11px;
    font-weight:800;
}

.dashboard-stat strong{
    display:block;
    margin-top:7px;
    color:var(--dash-heading);
    font-size:28px;
    line-height:1;
    letter-spacing:-.04em;
}

.dashboard-layout{
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    grid-template-columns:minmax(0,1.55fr) minmax(320px,.75fr);
    gap:20px;
}

.dashboard-finance-grid{
    width:100%;
    min-width:0;
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:16px;
}

.finance-card{
    position:relative;
    min-width:0;
    padding:20px;
    overflow:hidden;
    border:1px solid var(--dash-border);
    border-radius:20px;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
}

.finance-card:after{
    content:"";
    position:absolute;
    right:-44px;
    top:-44px;
    width:110px;
    height:110px;
    border-radius:50%;
    background:color-mix(in srgb,var(--dash-primary) 4.5%,transparent);
}

.finance-card-head{
    position:relative;
    z-index:1;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
}

.finance-card small{
    color:var(--dash-muted);
    font-size:11px;
    font-weight:800;
}

.finance-card strong{
    position:relative;
    z-index:1;
    display:block;
    width:100%;
    min-width:0;
    margin-top:12px;
    overflow:hidden;
    color:var(--dash-heading);
    font-size:clamp(20px,1.8vw,28px);
    line-height:1.18;
    letter-spacing:-.04em;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.finance-card a{
    position:relative;
    z-index:1;
    color:var(--dash-primary);
    font-size:11px;
    font-weight:800;
}

.quick-actions{
    width:100%;
    min-width:0;
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}

.quick-action{
    position:relative;
    min-width:0;
    min-height:170px;
    padding:22px 16px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:14px;
    overflow:hidden;
    border:1px solid var(--dash-border);
    border-radius:20px;
    color:var(--dash-heading);
    text-align:center;
    text-decoration:none !important;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
    transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease;
}

.quick-action::after{
    content:"";
    position:absolute;
    right:-42px;
    bottom:-48px;
    width:120px;
    height:120px;
    border-radius:50%;
    background:color-mix(in srgb,var(--dash-primary) 4.5%,transparent);
    pointer-events:none;
}

.quick-action:hover{
    color:var(--dash-primary);
    transform:translateY(-4px);
    border-color:color-mix(in srgb,var(--dash-primary) 25%,transparent);
    box-shadow:0 16px 34px rgba(16,24,40,.09);
}

.quick-action-icon{
    position:relative;
    z-index:1;
    width:68px;
    height:68px;
    flex:0 0 68px;
    margin:0 auto;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:22px;
    color:var(--dash-primary);
    background:var(--dash-primary-soft);
    box-shadow:inset 0 0 0 1px color-mix(in srgb,var(--dash-primary) 8%,transparent);
}

.quick-action-icon svg{
    width:31px;
    height:31px;
    display:block;
    margin:0;
}

.quick-action:nth-child(2n) .quick-action-icon{
    color:var(--dash-green);
    background:var(--dash-green-soft);
}

.quick-action:nth-child(3n) .quick-action-icon{
    color:var(--dash-orange);
    background:var(--dash-orange-soft);
}

.quick-action:nth-child(4n) .quick-action-icon{
    color:var(--dash-cyan);
    background:var(--dash-cyan-soft);
}

.quick-action > span:last-child{
    position:relative;
    z-index:1;
    width:100%;
    min-width:0;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    margin:0;
}

.quick-action strong{
    display:block;
    margin:0;
    color:var(--dash-heading);
    font-size:14px;
    font-weight:800;
    line-height:1.35;
    text-align:center;
}

.quick-action > span:last-child > span{
    display:block;
    margin-top:5px;
    color:var(--dash-muted);
    font-size:10px;
    line-height:1.45;
    text-align:center;
}

@media(max-width:575px){
    .quick-action{
        min-height:150px;
        padding:18px 12px;
        gap:11px;
    }

    .quick-action-icon{
        width:60px;
        height:60px;
        flex-basis:60px;
        border-radius:19px;
    }

    .quick-action-icon svg{
        width:28px;
        height:28px;
    }
}

.birthday-list,
.due-list{
    display:grid;
    gap:11px;
}

.birthday-group-title{
    margin:5px 0 1px;
    color:var(--dash-muted);
    font-size:10px;
    font-weight:800;
    letter-spacing:.09em;
    text-transform:uppercase;
}

.birthday-item,
.due-item{
    padding:11px;
    display:flex;
    align-items:center;
    gap:12px;
    border:1px solid var(--dash-border);
    border-radius:15px;
    background:#fff;
    transition:.18s ease;
}

.birthday-item:hover,
.due-item:hover{
    transform:translateY(-2px);
    border-color:color-mix(in srgb,var(--dash-primary) 22%,transparent);
    box-shadow:0 12px 24px rgba(16,24,40,.07);
}

.birthday-item img,
.due-item img{
    width:46px;
    height:46px;
    flex:0 0 46px;
    border-radius:14px;
    object-fit:cover;
}

.birthday-item strong,
.due-item-info strong{
    display:block;
    color:var(--dash-heading);
    font-size:12px;
}

.birthday-item span,
.due-item-info span{
    display:block;
    margin-top:3px;
    color:var(--dash-muted);
    font-size:10px;
}

.due-item-info{
    min-width:0;
    flex:1;
}

.due-item-info strong{
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.due-amount{
    color:var(--dash-pink);
    font-size:12px;
    font-weight:800;
}

.empty-state{
    padding:24px 12px;
    color:var(--dash-muted);
    text-align:center;
    font-size:12px;
}

.dashboard-side-tabs{
    padding:14px 18px 8px;
}

.dashboard-tabs{
    width:100%;
    min-width:0;
    padding:6px;
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:6px;
    border-radius:14px;
    background:#f2f4f8;
}

.dashboard-tabs button{
    min-height:40px;
    padding:8px 12px;
    border:0;
    border-radius:11px;
    color:#667085;
    background:transparent;
    font-size:12px;
    font-weight:800;
}

.dashboard-tabs button.active{
    color:#fff;
    background:linear-gradient(135deg,var(--dash-primary),var(--dash-primary-dark));
    box-shadow:0 8px 18px color-mix(in srgb,var(--dash-primary) 24%,transparent);
}

.chart-summary{
    padding:17px 20px 0;
    display:flex;
    align-items:center;
    gap:12px;
}

.chart-summary-icon{
    width:44px;
    height:44px;
    display:grid;
    place-items:center;
    border-radius:14px;
    color:var(--dash-primary);
    background:var(--dash-primary-soft);
}

.chart-summary small{
    display:block;
    color:var(--dash-muted);
    font-size:10px;
}

.chart-summary strong{
    display:block;
    margin-top:3px;
    color:var(--dash-heading);
    font-size:19px;
}

#fee_chart,
#income_chart,
#expense_chart,
#profit_loss_chart{
    position:relative;
    width:100%;
    max-width:100%;
    min-width:0;
    min-height:290px;
    overflow:visible;
}

.chart-loading{
    min-height:290px;
    display:grid;
    place-items:center;
    color:var(--dash-muted);
    font-size:12px;
    font-weight:700;
}

.chart-loading:before{
    content:"";
    width:26px;
    height:26px;
    margin-right:9px;
    display:inline-block;
    border:3px solid #e5e8f6;
    border-top-color:var(--dash-primary);
    border-radius:50%;
    vertical-align:middle;
    animation:dashboardSpin .8s linear infinite;
}

@keyframes dashboardSpin{
    to{transform:rotate(360deg)}
}

.chart-error{
    min-height:220px;
    padding:24px;
    display:grid;
    place-items:center;
    color:#c24156;
    text-align:center;
    font-size:12px;
    font-weight:700;
}

.dashboard-page .apexcharts-canvas{
    width:100% !important;
    max-width:100% !important;
    margin:0 auto;
}

.dashboard-page .apexcharts-svg{
    max-width:none !important;
}

.dashboard-page .tab-content,
.dashboard-page .tab-pane{
    width:100%;
    min-width:0;
}

@media(max-width:1300px){
    .dashboard-layout{
        grid-template-columns:minmax(0,1.3fr) minmax(300px,.7fr);
    }

    .dashboard-finance-grid{
        grid-template-columns:1fr;
    }

    .finance-card strong{
        white-space:normal;
        overflow-wrap:anywhere;
    }
}

@media(max-width:1100px){
    .dashboard-hero{
        grid-template-columns:1fr;
    }

    .dashboard-hero-visual{
        display:none;
    }

    .dashboard-layout{
        grid-template-columns:1fr;
    }
}

@media(max-width:850px){
    .dashboard-stat-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }

    .dashboard-finance-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:575px){
    .dashboard-hero{
        padding:24px 20px;
    }

    .dashboard-stat-grid,
    .dashboard-finance-grid,
    .quick-actions{
        grid-template-columns:1fr;
    }

    .dashboard-section-header{
        align-items:flex-start;
        flex-direction:column;
    }
}
</style>
@endpush

<div class="dashboard-page">
    <input type="hidden" id="affiliate_id" value="{{ $adminlogin->id }}">

    <section class="dashboard-hero">
        <div>
            <span class="dashboard-plan">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m3 7 4 4 5-7 5 7 4-4-2 11H5L3 7Z"/><path d="M6 21h12"/></svg>
                {{ str_replace('_', ' ', $planName) }}
            </span>

            <h1>Welcome back, {{ $dashboardName }}</h1>

            <p>
                Here is a clear overview of your institute’s admissions, fees,
                attendance and daily activity.
            </p>

            <div class="dashboard-plan-meta">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    Plan expires {{ $planExpiry }}
                </span>

                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    {{ $currentDateTime->format('l, d F Y') }}
                </span>
            </div>
        </div>

        <div class="dashboard-hero-visual">
            <img
                src="https://ik.imagekit.io/2wtn9m5bl/man-with-laptop-light.png"
                alt="Dashboard illustration"
            >
        </div>
    </section>

    <section class="dashboard-section">
        <div class="dashboard-section-header">
            <div>
                <h2>Overview</h2>
                <p>Key institute statistics at a glance</p>
            </div>
        </div>

        <div class="dashboard-section-body">
            <div class="dashboard-stat-grid">
                <a href="{{ url('digitalclass/viewenquiry') }}" class="dashboard-stat">
                    <span class="dashboard-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 5h16v11H8l-4 4V5Z"/><path d="M8 9h8M8 13h5"/></svg>
                    </span>
                    <span>
                        <small>Total enquiries</small>
                        <strong>{{ number_format($enquiry_count) }}</strong>
                    </span>
                </a>

                <a href="{{ url('student/admission') }}" class="dashboard-stat">
                    <span class="dashboard-stat-icon success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a6 6 0 0 1 6-6h2"/><path d="m16 17 2 2 4-4"/></svg>
                    </span>
                    <span>
                        <small>Total admissions</small>
                        <strong>{{ number_format($admission_count) }}</strong>
                    </span>
                </a>

                <div class="dashboard-stat">
                    <span class="dashboard-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
                    </span>
                    <span>
                        <small>Website visitors</small>
                        <strong>{{ number_format($total_visitors) }}</strong>
                    </span>
                </div>

                <a href="{{ url('collect/fee') }}" class="dashboard-stat">
                    <span class="dashboard-stat-icon warning">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 7h14a2 2 0 0 1 2 2v10H4a2 2 0 0 1-2-2V7a3 3 0 0 1 3-3h11"/><path d="M16 12h4v4h-4a2 2 0 1 1 0-4Z"/></svg>
                    </span>
                    <span>
                        <small>Today’s collection</small>
                        <strong>₹{{ number_format($today_sbmited_fee, 2) }}</strong>
                    </span>
                </a>

                @if($attendanceEnabled)
                <a href="{{ url('student-attendance') }}" class="dashboard-stat">
                    <span class="dashboard-stat-icon success">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/><path d="M18 6h3M19.5 4.5v3"/></svg>
                    </span>
                    <span>
                        <small>Present students</small>
                        <strong>{{ number_format($present_student) }}</strong>
                    </span>
                </a>
                @endif

                <a href="{{ url('teacher/management') }}" class="dashboard-stat">
                    <span class="dashboard-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><circle cx="18" cy="9" r="3"/><path d="M17 14a6 6 0 0 1 5 6"/></svg>
                    </span>
                    <span>
                        <small>Present employees</small>
                        <strong>{{ number_format($present_emp) }}</strong>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <div class="dashboard-layout">
        <div class="dashboard-page">
            @if($adminlogin->id != '2667')
            <section class="dashboard-section">
                <div class="dashboard-section-header">
                    <div>
                        <h2>Financial summary</h2>
                        <p>Total fee, collected amount and outstanding balance</p>
                    </div>
                </div>

                <div class="dashboard-section-body">
                    <div class="dashboard-finance-grid">
                        <div class="finance-card">
                            <div class="finance-card-head">
                                <small>Total fee</small>
                                <a href="{{ url('collect/fee') }}">View</a>
                            </div>
                            <strong>₹{{ number_format($display_total_fee, 2) }}</strong>
                        </div>

                        <div class="finance-card">
                            <div class="finance-card-head">
                                <small>Collected fee</small>
                                <a href="{{ url('collect/fee') }}">View</a>
                            </div>
                            <strong>₹{{ number_format($display_collected_fee, 2) }}</strong>
                        </div>

                        <div class="finance-card">
                            <div class="finance-card-head">
                                <small>Outstanding fee</small>
                                <a href="{{ url('due/fee') }}">View</a>
                            </div>
                            <strong>₹{{ number_format($fee_due, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </section>
            @endif

            <section class="dashboard-section">
                <div class="dashboard-section-header">
                    <div>
                        <h2>Quick actions</h2>
                        <p>Frequently used modules</p>
                    </div>
                </div>

                <div class="dashboard-section-body">
                    <div class="quick-actions">
                        <a href="{{ url('digitalclass/viewenquiry') }}" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 5h16v11H8l-4 4V5Z"/><path d="M12 8v5M9.5 10.5h5"/></svg></span>
                            <span>
                                <strong>Admission enquiries</strong>
                                <span>View and manage leads</span>
                            </span>
                        </a>

                        <a href="{{ url('student/admission') }}" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a6 6 0 0 1 6-6h2"/><path d="M18 8v6M15 11h6"/></svg></span>
                            <span>
                                <strong>Student admission</strong>
                                <span>Manage admitted students</span>
                            </span>
                        </a>

                        <a href="{{ url('collect/fee') }}" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M7 4h10M7 8h10M7 4c4 0 6 2 6 5s-2 5-6 5l7 6"/></svg></span>
                            <span>
                                <strong>Fee collection</strong>
                                <span>Collect and review fees</span>
                            </span>
                        </a>

                        <a href="{{ url('teacher/management') }}" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5.5 16a3 3 0 0 1 5 0M13 10h5M13 14h4"/></svg></span>
                            <span>
                                <strong>Staff management</strong>
                                <span>Manage staff accounts</span>
                            </span>
                        </a>

                        @if($websiteEnabled)
                        <a href="{{ url('/') }}" target="_blank" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg></span>
                            <span>
                                <strong>Open website</strong>
                                <span>View your public website</span>
                            </span>
                        </a>

                        <a href="{{ route('managehome') }}" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11"/></svg></span>
                            <span>
                                <strong>Manage website</strong>
                                <span>Edit website pages</span>
                            </span>
                        </a>
                        @endif

                        @if($examEnabled)
                        <a href="{{ url('online/exam/setup') }}" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 20h4l11-11-4-4L4 16v4Z"/><path d="m13 7 4 4"/></svg></span>
                            <span>
                                <strong>Examinations</strong>
                                <span>Manage online exams</span>
                            </span>
                        </a>
                        @endif

                        @if($certificateEnabled)
                        <a href="{{ url('add-student-certificate') }}" class="quick-action">
                            <span class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="8" r="5"/><path d="m9 13-2 8 5-3 5 3-2-8"/></svg></span>
                            <span>
                                <strong>Certificates</strong>
                                <span>Create student certificates</span>
                            </span>
                        </a>
                        @endif
                    </div>
                </div>
            </section>

            <section class="dashboard-section">
                <div class="dashboard-section-header">
                    <div>
                        <h2>Collected fees by month</h2>
                        <p>Monthly fee collection trend</p>
                    </div>
                </div>

                <div class="chart-summary">
                    <span class="chart-summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 7h14a2 2 0 0 1 2 2v10H4a2 2 0 0 1-2-2V7a3 3 0 0 1 3-3h11"/><path d="M16 12h4v4h-4a2 2 0 1 1 0-4Z"/></svg></span>
                    <span>
                        <small>Total collected</small>
                        <strong id="fee_total">₹0</strong>
                    </span>
                </div>

                <div id="fee_chart"><div class="chart-loading">Loading fee chart...</div></div>
            </section>
        </div>

        <aside class="dashboard-page">
            <section class="dashboard-section">
                <div class="dashboard-section-header">
                    <div>
                        <h2>Upcoming birthdays</h2>
                        <p>Students and employees this month</p>
                    </div>
                </div>

                <div class="dashboard-section-body">
                    <div class="birthday-list">
                        <div class="birthday-group-title">Students</div>

                        @forelse($student_birthday as $data)
                        <div class="birthday-item">
                            <img
                                src="{{ $data->photo ?: 'https://placehold.co/80x80?text=S' }}"
                                alt="{{ $data->name }}"
                            >
                            <div>
                                <strong>{{ ucwords($data->name) }}</strong>
                                <span>{{ \Carbon\Carbon::parse($data->dob)->format('d M') }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">No upcoming student birthdays.</div>
                        @endforelse

                        <div class="birthday-group-title">Employees</div>

                        @forelse($employee_birthday as $data)
                        <div class="birthday-item">
                            <img
                                src="{{ $data->photo ?: 'https://placehold.co/80x80?text=E' }}"
                                alt="{{ trim(($data->first_name ?? '') . ' ' . ($data->last_name ?? '')) }}"
                            >
                            <div>
                                <strong>
                                    {{ ucwords(trim(($data->first_name ?? '') . ' ' . ($data->last_name ?? ''))) }}
                                </strong>
                                <span>{{ \Carbon\Carbon::parse($data->dob)->format('d M') }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">No upcoming employee birthdays.</div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section class="dashboard-section">
                <div class="dashboard-section-header">
                    <div>
                        <h2>Income and expenses</h2>
                        <p>Monthly financial performance</p>
                    </div>
                </div>

                <div class="dashboard-side-tabs">
                    <div class="dashboard-tabs" role="tablist">
                        <button class="active" data-bs-toggle="tab" data-bs-target="#dashboardIncome" type="button">
                            Income
                        </button>
                        <button data-bs-toggle="tab" data-bs-target="#dashboardExpense" type="button">
                            Expenses
                        </button>
                        <button data-bs-toggle="tab" data-bs-target="#dashboardProfit" type="button">
                            Profit
                        </button>
                    </div>
                </div>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="dashboardIncome">
                        <div class="chart-summary">
                            <span class="chart-summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m3 17 6-6 4 4 7-8"/><path d="M15 7h5v5"/></svg></span>
                            <span>
                                <small>Total income</small>
                                <strong id="income_total">₹0</strong>
                            </span>
                        </div>
                        <div id="income_chart"><div class="chart-loading">Loading income chart...</div></div>
                    </div>

                    <div class="tab-pane fade" id="dashboardExpense">
                        <div class="chart-summary">
                            <span class="chart-summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="m3 7 6 6 4-4 7 8"/><path d="M15 17h5v-5"/></svg></span>
                            <span>
                                <small>Total expenses</small>
                                <strong id="expense_total">₹0</strong>
                            </span>
                        </div>
                        <div id="expense_chart"><div class="chart-loading">Loading expense chart...</div></div>
                    </div>

                    <div class="tab-pane fade" id="dashboardProfit">
                        <div class="chart-summary">
                            <span class="chart-summary-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 19V5M4 19h16"/><path d="m7 15 4-4 3 3 5-6"/></svg></span>
                            <span>
                                <small>Total profit or loss</small>
                                <strong id="total_profit_loss">₹0</strong>
                            </span>
                        </div>
                        <div id="profit_loss_chart"><div class="chart-loading">Loading profit chart...</div></div>
                    </div>
                </div>
            </section>

            <section class="dashboard-section">
                <div class="dashboard-section-header">
                    <div>
                        <h2>Today’s due fees</h2>
                        <p>Students with a payment due today</p>
                    </div>
                </div>

                <div class="dashboard-section-body">
                    <div class="due-list">
                        @forelse($today_due_fee as $data)
                        <a
                            href="{{ url('digitalclass/' . $data->id . '/student-details') }}"
                            class="due-item"
                        >
                            <img
                                src="{{ $data->photo ?: 'https://placehold.co/80x80?text=S' }}"
                                alt="{{ $data->name }}"
                            >

                            <span class="due-item-info">
                                <strong>{{ $data->name }}</strong>
                                <span>{{ $data->standard ?: 'Student' }}</span>
                            </span>

                            <span class="due-amount">
                                ₹{{ number_format($data->due_fee, 2) }}
                            </span>
                        </a>
                        @empty
                        <div class="empty-state">No fee is due today.</div>
                        @endforelse
                    </div>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    function startDashboardCharts() {
        const affiliateId = document.getElementById('affiliate_id')?.value;

        if (!affiliateId) {
            return;
        }

        if (typeof window.ApexCharts === 'undefined') {
            document.querySelectorAll(
                '#fee_chart, #income_chart, #expense_chart, #profit_loss_chart'
            ).forEach(function (element) {
                element.innerHTML =
                    '<div class="chart-error">Chart library could not be loaded. Please refresh the page.</div>';
            });
            return;
        }

        const formData = new FormData();
        formData.append('affiliate_id', affiliateId);
        formData.append('_token', '{{ csrf_token() }}');

        const chartInstances = [];

        function currency(value) {
            return '₹' + Number(value || 0).toLocaleString('en-IN', {
                maximumFractionDigits: 0
            });
        }

        function totalOf(dataObject) {
            return Object.values(dataObject || {}).reduce(function (sum, value) {
                return sum + Number(value || 0);
            }, 0);
        }

        function renderChart(selector, seriesName, dataObject, color) {
            const target = document.querySelector(selector);

            if (!target) {
                return;
            }

            const categories = Object.keys(dataObject || {});
            const values = Object.values(dataObject || {}).map(function (value) {
                return Number(value || 0);
            });

            target.innerHTML = '';

            if (!categories.length) {
                target.innerHTML =
                    '<div class="chart-error">No chart data is available yet.</div>';
                return;
            }

            const chart = new ApexCharts(target, {
                series: [{
                    name: seriesName,
                    data: values
                }],
                chart: {
                    type: 'bar',
                    height: 290,
                    width: '100%',
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 500
                    },
                    fontFamily: 'Inter, sans-serif',
                    parentHeightOffset: 0
                },
                colors: [color],
                plotOptions: {
                    bar: {
                        borderRadius: 7,
                        columnWidth: '46%',
                        distributed: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: false
                },
                grid: {
                    borderColor: '#edf0f5',
                    strokeDashArray: 4,
                    padding: {
                        left: 8,
                        right: 10,
                        top: 4,
                        bottom: 0
                    }
                },
                xaxis: {
                    categories: categories,
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        rotate: -35,
                        trim: true,
                        style: {
                            colors: '#8a94a6',
                            fontSize: '10px'
                        }
                    }
                },
                yaxis: {
                    forceNiceScale: true,
                    labels: {
                        formatter: currency,
                        style: {
                            colors: '#8a94a6',
                            fontSize: '10px'
                        }
                    }
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: currency
                    }
                },
                noData: {
                    text: 'No data available'
                },
                responsive: [{
                    breakpoint: 576,
                    options: {
                        chart: {
                            height: 250
                        },
                        plotOptions: {
                            bar: {
                                columnWidth: '58%'
                            }
                        },
                        xaxis: {
                            labels: {
                                rotate: -45
                            }
                        }
                    }
                }]
            });

            chart.render().then(function () {
                window.setTimeout(function () {
                    chart.updateOptions({
                        chart: {
                            width: target.clientWidth || '100%'
                        }
                    }, false, false);
                }, 50);
            });

            chartInstances.push(chart);
        }

        fetch('{{ url('income/chart') }}', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Unable to load chart data.');
            }

            return response.json();
        })
        .then(function (data) {
            const incomeData = data.income_data || {};
            const expenseData = data.expense_data || {};
            const feeData = data.fee_data || {};
            const profitData = data.profit_loss_data || {};

            document.getElementById('income_total').textContent = currency(totalOf(incomeData));
            document.getElementById('expense_total').textContent = currency(totalOf(expenseData));
            document.getElementById('fee_total').textContent = currency(totalOf(feeData));
            document.getElementById('total_profit_loss').textContent = currency(totalOf(profitData));

            requestAnimationFrame(function () {
                const dashboardStyles = getComputedStyle(document.querySelector('.dashboard-page'));
                const primaryColor = dashboardStyles.getPropertyValue('--dash-primary').trim() || '#5f63f2';
                const successColor = dashboardStyles.getPropertyValue('--dash-green').trim() || '#16a66a';
                const dangerColor = dashboardStyles.getPropertyValue('--dash-pink').trim() || '#e24a63';
                const warningColor = dashboardStyles.getPropertyValue('--dash-orange').trim() || '#f59e0b';

                renderChart('#fee_chart', 'Collected Fee', feeData, successColor);
                renderChart('#income_chart', 'Income', incomeData, primaryColor);
                renderChart('#expense_chart', 'Expenses', expenseData, dangerColor);
                renderChart('#profit_loss_chart', 'Profit / Loss', profitData, warningColor);
            });
        })
        .catch(function (error) {
            console.error('Dashboard chart error:', error);

            document.querySelectorAll(
                '#fee_chart, #income_chart, #expense_chart, #profit_loss_chart'
            ).forEach(function (element) {
                element.innerHTML =
                    '<div class="chart-error">Unable to load chart data. Please try again.</div>';
            });
        });

        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (button) {
            button.addEventListener('shown.bs.tab', function () {
                window.setTimeout(function () {
                    chartInstances.forEach(function (chart) {
                        chart.windowResizeHandler?.();
                    });
                    window.dispatchEvent(new Event('resize'));
                }, 80);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            window.setTimeout(startDashboardCharts, 120);
        });
    } else {
        window.setTimeout(startDashboardCharts, 120);
    }
})();
</script>
@endpush


@endif
