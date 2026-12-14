@if(Session::get('teacher_login'))
@foreach(session()->get('teacher_login') as $teacherlogin)
@extends('Admin.teacher.master') 
@section('testcontent')
@php
    $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));
@endphp

<div class="layout-page">
    <input type="hidden" id="affiliate_id" value="{{$teacherlogin->affiliate_id}}"/>
    <input type="hidden" id="teacher_id" value="{{$teacherlogin->id}}"/>

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Page Header Card -->
        <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: #fff; border-radius: 16px;">
            <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-2 rounded-pill" style="background: rgba(255,255,255,0.15); font-size: 13px; font-weight: 600;">
                        <i class="bx bx-calendar-event"></i> Staff Portal
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Calendar</h3>
                    <p class="mb-0 text-white-50" style="font-size: 14px;">View scheduled exams, staff & parents meetings, academic events, and holidays.</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary px-3 py-2 rounded-pill fs-6"><i class="bx bx-user me-1"></i> {{$teacherlogin->name}}</span>
                </div>
            </div>
        </div>

        <!-- Filter & Navigation Bar -->
        <div class="card mb-4 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center justify-content-between">
                    <div class="col-md-6 d-flex align-items-center gap-2">
                        <button id="prevMonth" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                            <i class="bx bx-chevron-left me-1"></i> Prev
                        </button>
                        <h5 id="currentMonthYear" class="mb-0 fw-bold text-primary text-center px-2" style="min-width: 170px;"></h5>
                        <button id="nextMonth" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                            Next <i class="bx bx-chevron-right ms-1"></i>
                        </button>
                        <button id="todayBtn" class="btn btn-sm btn-label-secondary rounded-pill">Today</button>
                    </div>

                    <!-- Type Filter -->
                    <div class="col-md-4 col-lg-3">
                        <select id="filterEventType" class="form-select form-select-sm shadow-none border-primary">
                            <option value="all">All Types</option>
                            <option value="Event">Events</option>
                            <option value="Exam">Exams</option>
                            <option value="Parents Meeting">Parents Meetings</option>
                            <option value="Teacher Meeting">Teacher Meetings</option>
                            <option value="Functions">Functions</option>
                            <option value="Holiday">Holidays</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Calendar & List Grid -->
        <div class="row g-4">
            <!-- Calendar Card -->
            <div class="col-lg-7 col-xl-8">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                    <div class="card-body p-3 p-md-4">
                        <!-- Legend -->
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3 pb-2 border-bottom text-muted" style="font-size: 11px;">
                            <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot bg-danger"></span> Exam</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot bg-purple"></span> Parents Meeting</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot bg-primary"></span> Teacher Meeting</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot bg-pink"></span> Functions</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot bg-warning"></span> Holiday</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot bg-info"></span> Event</span>
                            <span class="d-inline-flex align-items-center gap-1"><span class="legend-dot bg-secondary"></span> Other</span>
                        </div>

                        <!-- Days Grid -->
                        <div id="calendar" class="calendar-grid"></div>
                    </div>
                </div>
            </div>

            <!-- Event Details Card -->
            <div class="col-lg-5 col-xl-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                    <div class="card-header bg-transparent border-bottom d-flex align-items-center justify-content-between p-3">
                        <div>
                            <h5 id="listPanelTitle" class="mb-0 fw-bold text-dark">Schedule</h5>
                            <small id="listPanelSubtitle" class="text-muted">Showing all entries for month</small>
                        </div>
                        <span id="eventsTotalCount" class="badge rounded-pill bg-primary px-3 py-2">0 Entries</span>
                    </div>

                    <div class="card-body p-3" style="max-height: 620px; overflow-y: auto;">
                        <div id="selectedDayResetWrap" class="mb-3 d-none">
                            <button id="btnResetDayFilter" class="btn btn-sm btn-outline-secondary w-100 rounded-pill">
                                <i class="bx bx-arrow-back me-1"></i> Show All For Month
                            </button>
                        </div>
                        <ul id="holidayList" class="list-unstyled mb-0 d-flex flex-column gap-3"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
    }

    .calendar-header {
        font-weight: 700;
        font-size: 13px;
        text-align: center;
        padding: 10px 4px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .calendar-day {
        min-height: 86px;
        padding: 8px 6px;
        border-radius: 12px;
        cursor: pointer;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease-in-out;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        position: relative;
        overflow: hidden;
    }

    .calendar-day:hover {
        background: #f8fafc;
        border-color: #3b82f6;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.12);
        z-index: 2;
    }

    .calendar-day.other-month {
        opacity: 0.35;
        background: #f8fafc;
        cursor: default;
    }

    .calendar-day.today {
        border: 2px solid #2563eb !important;
        background: #eff6ff;
    }

    .calendar-day.selected-day {
        background: #dbeafe !important;
        border-color: #1d4ed8 !important;
    }

    .day-number {
        font-weight: 700;
        font-size: 14px;
        color: #334155;
        margin-bottom: 4px;
    }

    .calendar-day.today .day-number {
        color: #2563eb;
    }

    .day-events-wrap {
        display: flex;
        flex-direction: column;
        gap: 3px;
        width: 100%;
        overflow: hidden;
    }

    .event-chip {
        font-size: 10px;
        font-weight: 600;
        padding: 2px 5px;
        border-radius: 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: flex;
        align-items: center;
        gap: 4px;
        color: #fff;
        line-height: 1.2;
    }

    .bg-purple { background-color: #7c3aed !important; }
    .bg-pink { background-color: #db2777 !important; }
    .bg-indigo { background-color: #4f46e5 !important; }
    .bg-teal { background-color: #0d9488 !important; }

    .chip-exam { background: #ef4444; color: #fff; }
    .chip-parents-meeting { background: #7c3aed; color: #fff; }
    .chip-teacher-meeting { background: #2563eb; color: #fff; }
    .chip-functions { background: #db2777; color: #fff; }
    .chip-holiday { background: #f59e0b; color: #fff; }
    .chip-event { background: #0d9488; color: #fff; }
    .chip-other { background: #475569; color: #fff; }

    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .event-card {
        padding: 12px 14px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #2563eb;
        transition: all 0.2s ease;
    }

    .event-card:hover {
        transform: translateX(3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .event-card.card-exam { border-left-color: #ef4444; }
    .event-card.card-parents-meeting { border-left-color: #7c3aed; }
    .event-card.card-teacher-meeting { border-left-color: #2563eb; }
    .event-card.card-functions { border-left-color: #db2777; }
    .event-card.card-holiday { border-left-color: #f59e0b; }
    .event-card.card-event { border-left-color: #0d9488; }
    .event-card.card-other { border-left-color: #475569; }

    @media (max-width: 768px) {
        .calendar-day { min-height: 60px; padding: 4px 2px; }
        .day-number { font-size: 11px; }
        .event-chip { font-size: 8px; padding: 1px 3px; }
    }
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const affiliateId = document.getElementById("affiliate_id") ? document.getElementById("affiliate_id").value : '';
    let allCalendarEntries = [];
    let selectedDateFilter = null;

    const calendarEl = document.getElementById("calendar");
    const holidayList = document.getElementById("holidayList");
    const currentMonthYear = document.getElementById("currentMonthYear");
    const eventsTotalCount = document.getElementById("eventsTotalCount");
    const listPanelTitle = document.getElementById("listPanelTitle");
    const listPanelSubtitle = document.getElementById("listPanelSubtitle");
    const selectedDayResetWrap = document.getElementById("selectedDayResetWrap");
    const btnResetDayFilter = document.getElementById("btnResetDayFilter");

    const today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();

    const monthNames = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];

    function getTypeMeta(type) {
        const t = (type || 'Holiday').toLowerCase().trim();
        if (t.includes('exam')) {
            return { chipClass: 'chip-exam', cardClass: 'card-exam', badgeClass: 'bg-danger text-white', icon: 'bx-edit-alt' };
        } else if (t.includes('parents')) {
            return { chipClass: 'chip-parents-meeting', cardClass: 'card-parents-meeting', badgeClass: 'bg-purple text-white', icon: 'bx-group' };
        } else if (t.includes('teacher')) {
            return { chipClass: 'chip-teacher-meeting', cardClass: 'card-teacher-meeting', badgeClass: 'bg-primary text-white', icon: 'bx-briefcase' };
        } else if (t.includes('function')) {
            return { chipClass: 'chip-functions', cardClass: 'card-functions', badgeClass: 'bg-pink text-white', icon: 'bx-party' };
        } else if (t.includes('holiday')) {
            return { chipClass: 'chip-holiday', cardClass: 'card-holiday', badgeClass: 'bg-warning text-dark', icon: 'bx-sun' };
        } else if (t.includes('event')) {
            return { chipClass: 'chip-event', cardClass: 'card-event', badgeClass: 'bg-teal text-white', icon: 'bx-calendar-star' };
        } else {
            return { chipClass: 'chip-other', cardClass: 'card-other', badgeClass: 'bg-secondary text-white', icon: 'bx-bookmark' };
        }
    }

    function fetchCalendarEntries() {
        calendarEl.innerHTML = `
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                <div class="spinner-border text-primary" role="status"></div>
                <div class="mt-2 text-muted fw-semibold">Loading calendar...</div>
            </div>`;

        fetch(`/get-holidays`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ affiliate_id: affiliateId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                allCalendarEntries = data.data.map(h => ({
                    id: h.id,
                    name: h.holidayname,
                    date: h.holidayDate,
                    end_date: h.end_date || null,
                    event_type: h.event_type || 'Holiday',
                    class_id: h.class_id || null,
                    class_name: h.class_name || null,
                    section_id: h.section_id || null,
                    section_name: h.section_name || null,
                    teacher_id: h.teacher_id || null,
                    teacher_name: h.teacher_name || null,
                    group_name: h.group_name || null,
                    description: h.description || null
                }));
                renderCalendar(currentMonth, currentYear);
            }
        })
        .catch(err => {
            console.error("Error fetching calendar:", err);
            calendarEl.innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: 30px; color: #dc2626;">Error loading calendar data.</div>`;
        });
    }

    function getFilteredEntries() {
        const typeFilter = document.getElementById("filterEventType").value;
        const teacherId = document.getElementById("teacher_id") ? document.getElementById("teacher_id").value : '';
        return allCalendarEntries.filter(entry => {
            // Show: entries for all (no teacher_id), or entries specifically for this teacher
            if (entry.teacher_id && String(entry.teacher_id) !== String(teacherId)) return false;
            if (typeFilter !== 'all' && (entry.event_type || 'Holiday') !== typeFilter) return false;
            return true;
        });
    }

    function entryFallsOnDate(entry, dateStr) {
        if (!entry.date) return false;
        if (entry.date === dateStr) return true;
        if (entry.end_date && entry.end_date >= entry.date) {
            return dateStr >= entry.date && dateStr <= entry.end_date;
        }
        return false;
    }

    function renderCalendar(month, year) {
        calendarEl.innerHTML = "";
        currentMonthYear.textContent = `${monthNames[month]} ${year}`;

        const dayHeaders = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
        dayHeaders.forEach(day => {
            const headerDiv = document.createElement("div");
            headerDiv.classList.add("calendar-header");
            headerDiv.textContent = day;
            calendarEl.appendChild(headerDiv);
        });

        const firstDayOfMonth = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        for (let i = firstDayOfMonth - 1; i >= 0; i--) {
            const blank = document.createElement("div");
            blank.classList.add("calendar-day", "other-month");
            blank.innerHTML = `<span class="day-number text-muted">${daysInPrevMonth - i}</span>`;
            calendarEl.appendChild(blank);
        }

        const filteredEntries = getFilteredEntries();

        for (let date = 1; date <= daysInMonth; date++) {
            const dayCell = document.createElement("div");
            dayCell.classList.add("calendar-day");

            const formattedDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(date).padStart(2, '0')}`;
            dayCell.setAttribute("data-date", formattedDate);

            if (today.getDate() === date && today.getMonth() === month && today.getFullYear() === year) {
                dayCell.classList.add("today");
            }

            if (selectedDateFilter === formattedDate) {
                dayCell.classList.add("selected-day");
            }

            const dayNumSpan = document.createElement("span");
            dayNumSpan.classList.add("day-number");
            dayNumSpan.textContent = date;
            dayCell.appendChild(dayNumSpan);

            const dateEntries = filteredEntries.filter(e => entryFallsOnDate(e, formattedDate));

            const eventsWrap = document.createElement("div");
            eventsWrap.classList.add("day-events-wrap");

            const displayChips = dateEntries.slice(0, 3);
            displayChips.forEach(item => {
                const meta = getTypeMeta(item.event_type);
                const chip = document.createElement("div");
                chip.classList.add("event-chip", meta.chipClass);
                chip.title = `${item.event_type}: ${item.name}`;
                chip.innerHTML = `<i class="bx ${meta.icon}"></i> <span>${item.name}</span>`;
                eventsWrap.appendChild(chip);
            });

            if (dateEntries.length > 3) {
                const moreCount = dateEntries.length - 3;
                const moreChip = document.createElement("div");
                moreChip.classList.add("event-chip");
                moreChip.style.background = "#64748b";
                moreChip.textContent = `+${moreCount} more`;
                eventsWrap.appendChild(moreChip);
            }

            dayCell.appendChild(eventsWrap);

            dayCell.addEventListener("click", function () {
                if (selectedDateFilter === formattedDate) {
                    selectedDateFilter = null;
                } else {
                    selectedDateFilter = formattedDate;
                }
                renderCalendar(currentMonth, currentYear);
            });

            calendarEl.appendChild(dayCell);
        }

        renderEventList();
    }

    function renderEventList() {
        holidayList.innerHTML = "";
        const filteredEntries = getFilteredEntries();
        const currentMonthStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}`;

        let displayedEntries = [];

        if (selectedDateFilter) {
            displayedEntries = filteredEntries.filter(e => entryFallsOnDate(e, selectedDateFilter));
            listPanelTitle.textContent = `Schedule: ${selectedDateFilter}`;
            listPanelSubtitle.textContent = `Filtered by selected date`;
            selectedDayResetWrap.classList.remove("d-none");
        } else {
            displayedEntries = filteredEntries.filter(e => {
                const inStartMonth = e.date && e.date.startsWith(currentMonthStr);
                const inEndMonth = e.end_date && e.end_date.startsWith(currentMonthStr);
                return inStartMonth || inEndMonth;
            });
            listPanelTitle.textContent = `${monthNames[currentMonth]} ${currentYear} Schedule`;
            listPanelSubtitle.textContent = `Showing all entries for the month`;
            selectedDayResetWrap.classList.add("d-none");
        }

        eventsTotalCount.textContent = `${displayedEntries.length} Entries`;

        if (displayedEntries.length === 0) {
            holidayList.innerHTML = `
                <li class="p-4 text-center text-muted" style="background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1;">
                    <i class="bx bx-calendar-x fs-1 text-secondary mb-2 d-block"></i>
                    <strong class="d-block text-dark">No entries scheduled</strong>
                    <span style="font-size: 13px;">No events or meetings scheduled for this period.</span>
                </li>`;
            return;
        }

        displayedEntries.forEach(item => {
            const meta = getTypeMeta(item.event_type);
            const li = document.createElement("li");
            li.classList.add("event-card", meta.cardClass);

            let targetBadgesHtml = '';
            if (item.class_name) {
                targetBadgesHtml += `<span class="badge bg-label-info me-1" style="font-size: 11px;"><i class="bx bx-book-bookmark me-1"></i>Class: ${item.class_name}</span>`;
            }
            if (item.section_name) {
                targetBadgesHtml += `<span class="badge bg-label-primary me-1" style="font-size: 11px;"><i class="bx bx-grid-alt me-1"></i>Sec: ${item.section_name}</span>`;
            }
            if (item.group_name) {
                targetBadgesHtml += `<span class="badge bg-label-warning me-1" style="font-size: 11px;"><i class="bx bx-layer me-1"></i>${item.group_name}</span>`;
            }

            const dateDisplay = item.end_date && item.end_date !== item.date
                ? `${item.date} &rarr; ${item.end_date}`
                : item.date;

            li.innerHTML = `
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                        <span class="badge ${meta.badgeClass} d-inline-flex align-items-center gap-1" style="font-size: 11px; padding: 4px 8px;">
                            <i class="bx ${meta.icon}"></i> ${item.event_type}
                        </span>
                        <small class="text-muted fw-semibold ms-1"><i class="bx bx-time-five me-1"></i>${dateDisplay}</small>
                    </div>
                </div>

                <div class="fw-bold text-dark fs-6 mt-1 mb-1">${item.name}</div>

                ${targetBadgesHtml ? `<div class="mt-2 mb-1 d-flex flex-wrap gap-1">${targetBadgesHtml}</div>` : ''}

                ${item.description ? `<p class="mb-0 text-muted small mt-2" style="font-size: 12px; line-height: 1.4;">${item.description}</p>` : ''}
            `;

            holidayList.appendChild(li);
        });
    }

    btnResetDayFilter.addEventListener("click", function () {
        selectedDateFilter = null;
        renderCalendar(currentMonth, currentYear);
    });

    document.getElementById("prevMonth").addEventListener("click", () => {
        selectedDateFilter = null;
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar(currentMonth, currentYear);
    });

    document.getElementById("nextMonth").addEventListener("click", () => {
        selectedDateFilter = null;
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar(currentMonth, currentYear);
    });

    document.getElementById("todayBtn").addEventListener("click", () => {
        selectedDateFilter = null;
        currentMonth = today.getMonth();
        currentYear = today.getFullYear();
        renderCalendar(currentMonth, currentYear);
    });

    document.getElementById("filterEventType").addEventListener("change", () => renderCalendar(currentMonth, currentYear));

    fetchCalendarEntries();
});
</script>

@endsection
@endforeach
@elseif(Session::get('student_login'))
<script>
window.location = "{{ url('student/holiday-calendar') }}";
</script>
@else
<script>
window.location = "{{ url('staff/login') }}";
</script>
@endif