@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)

@extends('Admin.student.master')

@section('title', 'Holiday Calendar')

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
@endphp

@push('styles')
<style>
.student-holiday-page{
    --holiday-primary:var(--student-primary,#5f63f2);
    --holiday-primary-dark:var(--student-primary-dark,#484dcf);
    --holiday-primary-soft:var(--student-primary-soft,#eef0ff);
    --holiday-heading:#172033;
    --holiday-text:#526076;
    --holiday-muted:#8a94a6;
    --holiday-border:#e5eaf1;
    --holiday-success:#16a66a;
    --holiday-warning:#f59e0b;
    --holiday-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.student-holiday-page *{
    box-sizing:border-box;
}

.holiday-hero{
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
        linear-gradient(135deg,var(--holiday-primary),var(--holiday-primary-dark));
    box-shadow:0 20px 48px color-mix(in srgb,var(--holiday-primary) 24%,transparent);
}

.holiday-hero::after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-105px;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.holiday-hero-content,
.holiday-hero-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.holiday-hero-badge{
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

.holiday-hero h1{
    margin:14px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,38px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.holiday-hero p{
    max-width:650px;
    margin:9px 0 0;
    color:rgba(255,255,255,.84);
    font-size:13px;
    line-height:1.7;
}

.holiday-hero-meta{
    margin-top:15px;
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    color:rgba(255,255,255,.84);
    font-size:11px;
    font-weight:700;
}

.holiday-hero-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.holiday-hero-visual{
    display:flex;
    justify-content:center;
}

.holiday-hero-visual img{
    width:min(205px,100%);
    max-height:138px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.holiday-layout{
    display:grid;
    grid-template-columns:minmax(0,1.35fr) minmax(300px,.65fr);
    gap:18px;
    align-items:start;
}

.holiday-calendar-card,
.holiday-list-card{
    overflow:hidden;
    border:1px solid var(--holiday-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.holiday-card-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--holiday-border);
}

.holiday-card-header h2{
    margin:0;
    color:var(--holiday-heading);
    font-size:19px;
    font-weight:800;
    letter-spacing:-.025em;
}

.holiday-card-header p{
    margin:4px 0 0;
    color:var(--holiday-muted);
    font-size:11px;
}

.month-navigation{
    display:flex;
    align-items:center;
    gap:10px;
}

.month-navigation button{
    width:40px;
    height:40px;
    padding:0;
    border:1px solid var(--holiday-border);
    border-radius:11px;
    display:grid;
    place-items:center;
    color:var(--holiday-text);
    background:#fff;
}

.month-navigation button:hover{
    color:var(--holiday-primary);
    border-color:var(--holiday-primary);
    background:var(--holiday-primary-soft);
}

.month-title{
    min-width:160px;
    color:var(--holiday-heading);
    text-align:center;
    font-size:15px;
    font-weight:800;
}

.calendar-wrap{
    padding:20px;
}

.calendar-grid{
    display:grid;
    grid-template-columns:repeat(7,minmax(0,1fr));
    gap:8px;
}

.calendar-weekday{
    min-height:38px;
    display:grid;
    place-items:center;
    border-radius:10px;
    color:#667085;
    background:#f2f4f7;
    font-size:10px;
    font-weight:800;
    text-transform:uppercase;
}

.calendar-day{
    position:relative;
    min-height:74px;
    padding:9px;
    border:1px solid var(--holiday-border);
    border-radius:13px;
    color:var(--holiday-heading);
    background:#fff;
    cursor:default;
    transition:.18s ease;
}

.calendar-day:hover{
    transform:translateY(-1px);
    border-color:color-mix(in srgb,var(--holiday-primary) 25%,var(--holiday-border));
    box-shadow:0 10px 20px rgba(16,24,40,.06);
}

.calendar-day.empty{
    border-color:transparent;
    background:transparent;
    box-shadow:none;
}

.calendar-day-number{
    font-size:12px;
    font-weight:800;
}

.calendar-day.today{
    border-color:var(--holiday-primary);
    background:var(--holiday-primary-soft);
}

.calendar-day.today .calendar-day-number{
    color:var(--holiday-primary);
}

.calendar-day.holiday{
    border-color:color-mix(in srgb,var(--holiday-danger) 35%,var(--holiday-border));
    background:#fff4f6;
}

.calendar-day.holiday .calendar-day-number{
    color:var(--holiday-danger);
}

.calendar-holiday-name{
    margin-top:8px;
    overflow:hidden;
    color:var(--holiday-danger);
    font-size:9px;
    font-weight:800;
    line-height:1.35;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.calendar-day-dot{
    position:absolute;
    right:8px;
    bottom:8px;
    width:7px;
    height:7px;
    border-radius:50%;
    background:var(--holiday-danger);
}

.holiday-list-body{
    padding:18px;
}

.holiday-summary{
    margin-bottom:14px;
    padding:14px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    border-radius:14px;
    background:var(--holiday-primary-soft);
}

.holiday-summary span{
    color:var(--holiday-text);
    font-size:11px;
    font-weight:700;
}

.holiday-summary strong{
    color:var(--holiday-primary);
    font-size:22px;
}

.holiday-list{
    display:grid;
    gap:10px;
}

.holiday-list-item{
    padding:13px;
    display:flex;
    align-items:center;
    gap:12px;
    border:1px solid var(--holiday-border);
    border-radius:15px;
    background:#fff;
}

.holiday-list-icon{
    width:42px;
    height:42px;
    flex:0 0 42px;
    display:grid;
    place-items:center;
    border-radius:13px;
    color:var(--holiday-danger);
    background:#fff0f3;
    font-size:20px;
}

.holiday-list-content{
    min-width:0;
    flex:1;
}

.holiday-list-content strong{
    display:block;
    overflow:hidden;
    color:var(--holiday-heading);
    font-size:12px;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.holiday-list-content span{
    display:block;
    margin-top:3px;
    color:var(--holiday-muted);
    font-size:10px;
}

.holiday-empty{
    padding:32px 14px;
    border:1px dashed var(--holiday-border);
    border-radius:15px;
    color:var(--holiday-muted);
    text-align:center;
    background:#fbfcff;
}

.holiday-empty i{
    display:block;
    margin-bottom:9px;
    color:var(--holiday-primary);
    font-size:32px;
}

.holiday-loading{
    padding:40px 16px;
    color:var(--holiday-muted);
    text-align:center;
}

.holiday-spinner{
    width:34px;
    height:34px;
    margin:0 auto 10px;
    border:4px solid #e7ebf2;
    border-top-color:var(--holiday-primary);
    border-radius:50%;
    animation:holidaySpin .8s linear infinite;
}

@keyframes holidaySpin{
    to{transform:rotate(360deg)}
}

@media(max-width:1050px){
    .holiday-layout{
        grid-template-columns:1fr;
    }
}

@media(max-width:800px){
    .holiday-hero{
        grid-template-columns:1fr;
    }

    .holiday-hero-visual{
        display:none;
    }
}

@media(max-width:700px){
    .holiday-card-header{
        align-items:flex-start;
        flex-direction:column;
    }

    .month-navigation{
        width:100%;
        justify-content:space-between;
    }

    .month-title{
        min-width:0;
    }

    .calendar-wrap{
        padding:14px;
        overflow-x:auto;
    }

    .calendar-grid{
        min-width:620px;
    }
}

@media(max-width:600px){
    .holiday-hero{
        padding:21px 18px;
    }
}
.chip-exam { background: #ef4444 !important; color: #fff !important; }
.chip-parents-meeting { background: #7c3aed !important; color: #fff !important; }
.chip-teacher-meeting { background: #2563eb !important; color: #fff !important; }
.chip-functions { background: #db2777 !important; color: #fff !important; }
.chip-holiday { background: #f59e0b !important; color: #fff !important; }
.chip-event { background: #0d9488 !important; color: #fff !important; }
.chip-other { background: #475569 !important; color: #fff !important; }

.student-event-chip {
    padding: 2px 4px;
    border-radius: 4px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.2;
    display: flex;
    align-items: center;
    gap: 3px;
    margin-top: 2px;
}
.event-type-pill {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
}
</style>
@endpush

<div class="student-holiday-page">
    <input type="hidden" id="affiliate_id" value="{{ $affiliateId }}">

    <section class="holiday-hero">
        <div class="holiday-hero-content">
            <span class="holiday-hero-badge">
                <i class="bx bx-calendar-event"></i>
                Academic Calendar
            </span>

            <h1>Holiday Calendar</h1>

            <p>
                View institute events, exams, meetings, functions and holidays for
                the selected month.
            </p>

            <div class="holiday-hero-meta">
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

        <div class="holiday-hero-visual">
            <img
                src="/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="Holiday calendar"
            >
        </div>
    </section>

    <section class="holiday-layout">
        <div class="holiday-calendar-card">
            <div class="holiday-card-header">
                <div>
                    <h2>Monthly Calendar</h2>
                    <p>Holiday dates are highlighted in red</p>
                </div>

                <div class="month-navigation">
                    <button
                        type="button"
                        id="prevMonth"
                        aria-label="Previous month"
                    >
                        <i class="bx bx-chevron-left"></i>
                    </button>

                    <div class="month-title" id="currentMonthYear">
                        Loading...
                    </div>

                    <button
                        type="button"
                        id="nextMonth"
                        aria-label="Next month"
                    >
                        <i class="bx bx-chevron-right"></i>
                    </button>
                </div>
            </div>

                        <div class="calendar-student-legend" style="display:flex; flex-wrap:wrap; gap:12px; padding:10px 18px; background:#f8fafc; border-bottom:1px solid var(--holiday-border); font-size:11px; font-weight:600;">
                <span style="display:inline-flex; align-items:center; gap:5px;"><span style="width:8px; height:8px; border-radius:50%; background:#ef4444;"></span> Exam</span>
                <span style="display:inline-flex; align-items:center; gap:5px;"><span style="width:8px; height:8px; border-radius:50%; background:#7c3aed;"></span> Parents Meeting</span>
                <span style="display:inline-flex; align-items:center; gap:5px;"><span style="width:8px; height:8px; border-radius:50%; background:#db2777;"></span> Functions</span>
                <span style="display:inline-flex; align-items:center; gap:5px;"><span style="width:8px; height:8px; border-radius:50%; background:#f59e0b;"></span> Holiday</span>
                <span style="display:inline-flex; align-items:center; gap:5px;"><span style="width:8px; height:8px; border-radius:50%; background:#0d9488;"></span> Event</span>
                <span style="display:inline-flex; align-items:center; gap:5px;"><span style="width:8px; height:8px; border-radius:50%; background:#475569;"></span> Other</span>
            </div>
            <div class="calendar-wrap">
                <div class="calendar-grid" id="calendar">
                    <div class="holiday-loading" style="grid-column:1/-1;">
                        <div class="holiday-spinner"></div>
                        Loading calendar...
                    </div>
                </div>
            </div>
        </div>

        <aside class="holiday-list-card">
            <div class="holiday-card-header">
                <div>
                    <h2>Schedule</h2>
                    <p>Events &amp; holidays in the selected month</p>
                </div>
            </div>

            <div class="holiday-list-body">
                <div class="holiday-summary">
                    <span>Total entries this month</span>
                    <strong id="holidayCount">0</strong>
                </div>

                <div class="holiday-list" id="holidayList">
                    <div class="holiday-loading">
                        <div class="holiday-spinner"></div>
                        Loading holidays...
                    </div>
                </div>
            </div>
        </aside>
    </section>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const affiliateId = document.getElementById('affiliate_id')?.value;
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const calendar = document.getElementById('calendar');
    const holidayList = document.getElementById('holidayList');
    const holidayCount = document.getElementById('holidayCount');
    const monthTitle = document.getElementById('currentMonthYear');

    const today = new Date();

    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let holidays = [];

    const monthNames = [
        'January', 'February', 'March', 'April',
        'May', 'June', 'July', 'August',
        'September', 'October', 'November', 'December'
    ];

    const dayNames = [
        'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'
    ];

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function formatDisplayDate(dateValue) {
        const date = new Date(`${dateValue}T00:00:00`);

        if (Number.isNaN(date.getTime())) {
            return dateValue || '-';
        }

        return date.toLocaleDateString('en-IN', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    function renderCalendar() {
        calendar.innerHTML = '';

        dayNames.forEach(day => {
            const header = document.createElement('div');
            header.className = 'calendar-weekday';
            header.textContent = day;
            calendar.appendChild(header);
        });

        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(
            currentYear,
            currentMonth + 1,
            0
        ).getDate();

        for (let blank = 0; blank < firstDay; blank++) {
            const empty = document.createElement('div');
            empty.className = 'calendar-day empty';
            calendar.appendChild(empty);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dateValue =
                `${currentYear}-` +
                `${String(currentMonth + 1).padStart(2, '0')}-` +
                `${String(day).padStart(2, '0')}`;

            const dayEntries = holidays.filter(item => {
                if (!item.date) return false;
                if (item.date === dateValue) return true;
                if (item.end_date && item.end_date >= item.date) {
                    return dateValue >= item.date && dateValue <= item.end_date;
                }
                return false;
            });

            const cell = document.createElement('div');
            cell.className = 'calendar-day';

            const isToday =
                day === today.getDate() &&
                currentMonth === today.getMonth() &&
                currentYear === today.getFullYear();

            if (isToday) { cell.classList.add('today'); }

            const getChipBg = (type) => {
                const t = (type||'Holiday').toLowerCase();
                if (t.includes('exam'))    return '#ef4444';
                if (t.includes('parents')) return '#7c3aed';
                if (t.includes('teacher')) return '#2563eb';
                if (t.includes('function')) return '#db2777';
                if (t.includes('holiday')) return '#f59e0b';
                if (t.includes('event'))   return '#0d9488';
                return '#475569';
            };

            const chips = dayEntries.slice(0, 2).map(e =>
                `<div class="student-event-chip" style="background:${getChipBg(e.event_type)};color:#fff;">${escapeHtml(e.name)}</div>`
            ).join('');
            const more = dayEntries.length > 2
                ? `<div class="student-event-chip" style="background:#475569;color:#fff;">+${dayEntries.length - 2} more</div>`
                : '';

            cell.innerHTML = `<div class="calendar-day-number">${day}</div>${chips}${more}`;
            calendar.appendChild(cell);
        }

        monthTitle.textContent =
            `${monthNames[currentMonth]} ${currentYear}`;

        renderHolidayList();
    }

    function renderHolidayList() {
        const monthPrefix = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}`;
        const monthEntries = holidays
            .filter(h => (h.date && h.date.startsWith(monthPrefix)) || (h.end_date && h.end_date.startsWith(monthPrefix)))
            .sort((a, b) => a.date.localeCompare(b.date));

        holidayCount.textContent = monthEntries.length;

        if (!monthEntries.length) {
            holidayList.innerHTML = `
                <div class="holiday-empty">
                    <i class="bx bx-calendar-x"></i>
                    No entries scheduled for this month.
                </div>`;
            return;
        }

        const getBg = (type) => {
            const t = (type||'Holiday').toLowerCase();
            if (t.includes('exam'))    return '#ef4444';
            if (t.includes('parents')) return '#7c3aed';
            if (t.includes('teacher')) return '#2563eb';
            if (t.includes('function')) return '#db2777';
            if (t.includes('holiday')) return '#f59e0b';
            if (t.includes('event'))   return '#0d9488';
            return '#475569';
        };

        holidayList.innerHTML = monthEntries.map(item => {
            const dateTxt = (item.end_date && item.end_date !== item.date)
                ? `${escapeHtml(formatDisplayDate(item.date))} &rarr; ${escapeHtml(formatDisplayDate(item.end_date))}`
                : escapeHtml(formatDisplayDate(item.date));
            const bg = getBg(item.event_type);
            const badges = [
                item.class_name   ? `<span style="font-size:10px;padding:2px 6px;border-radius:999px;background:#e0f2fe;color:#0369a1;font-weight:700;">Class: ${escapeHtml(item.class_name)}</span>` : '',
                item.section_name ? `<span style="font-size:10px;padding:2px 6px;border-radius:999px;background:#f0fdf4;color:#166534;font-weight:700;">Sec: ${escapeHtml(item.section_name)}</span>` : '',
                item.group_name   ? `<span style="font-size:10px;padding:2px 6px;border-radius:999px;background:#fef9c3;color:#854d0e;font-weight:700;">${escapeHtml(item.group_name)}</span>` : ''
            ].filter(Boolean).join(' ');
            return `<article class="holiday-list-item" style="flex-direction:column;align-items:flex-start;gap:6px;">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                    <span style="display:inline-block;padding:2px 9px;border-radius:999px;font-size:10px;font-weight:700;background:${bg};color:#fff;">${escapeHtml(item.event_type)}</span>
                    <small style="color:var(--holiday-muted);font-size:10px;">${dateTxt}</small>
                </div>
                <div class="holiday-list-content" style="width:100%;">
                    <strong>${escapeHtml(item.name)}</strong>
                    ${badges ? `<div style="margin-top:4px;display:flex;flex-wrap:wrap;gap:4px;">${badges}</div>` : ''}
                    ${item.description ? `<span style="font-size:10px;color:var(--holiday-muted);margin-top:3px;display:block;">${escapeHtml(item.description)}</span>` : ''}
                </div>
            </article>`;
        }).join('');
    }

    function loadHolidays() {
        const formData = new FormData();
        formData.append('affiliate_id', affiliateId || '');

        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        fetch("{{ url('get-holidays') }}", {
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
                throw new Error('Unable to load holidays.');
            }

            return response.json();
        })
        .then(response => {
            holidays = Array.isArray(response.data)
                ? response.data.map(h => ({
                    id: h.id,
                    name: h.holidayname || 'Entry',
                    date: h.holidayDate,
                    end_date: h.end_date || null,
                    event_type: h.event_type || 'Holiday',
                    class_name: h.class_name || null,
                    section_name: h.section_name || null,
                    teacher_name: h.teacher_name || null,
                    group_name: h.group_name || null,
                    description: h.description || null
                }))
                : [];

            renderCalendar();
        })
        .catch(error => {
            console.error(error);

            calendar.innerHTML = `
                <div class="holiday-empty" style="grid-column:1/-1;">
                    <i class="bx bx-error-circle"></i>
                    Unable to load the holiday calendar.
                </div>
            `;

            holidayList.innerHTML = `
                <div class="holiday-empty">
                    <i class="bx bx-error-circle"></i>
                    Unable to load holidays.
                </div>
            `;

            holidayCount.textContent = '0';

            if (typeof swal === 'function') {
                swal(
                    'Unable to load holidays',
                    'Please refresh the page and try again.',
                    'error'
                );
            }
        });
    }

    document
        .getElementById('prevMonth')
        .addEventListener('click', function () {
            currentMonth--;

            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }

            renderCalendar();
        });

    document
        .getElementById('nextMonth')
        .addEventListener('click', function () {
            currentMonth++;

            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }

            renderCalendar();
        });

    document.addEventListener('DOMContentLoaded', function () {
        loadHolidays();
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
