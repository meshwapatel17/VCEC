@if(Session::get('admin_login'))
@foreach(session()->get('admin_login') as $adminlogin)
@extends('Admin.layouts.testmaster') 
@section('testcontent')
@php
    $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F');
    $ongoingSeconds = $currentDateTime->format('s');

    $student_classes = DB::table('app_program_student_class')
        ->where('affiliate_id', $adminlogin->id)
        ->orderBy('class_name')
        ->get();

    $secCol = \Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section') 
        ? 'section' 
        : (\Illuminate\Support\Facades\Schema::hasColumn('app_program_student_section', 'section_name') ? 'section_name' : 'id');

    $student_sections = DB::table('app_program_student_secti`on')
        ->where('affiliate_id', $adminlogin->id)
        ->orderBy($secCol, 'asc')
        ->get();

    $teachers = DB::table('app_program_admin_teacher')
        ->where('affiliate_id', $adminlogin->id)
        ->orderBy('name')
        ->get();

    $staff_groups = [
        'Group 1 (3 to 5)' => 'Group 1 (3rd to 5th)',
        'Group 2 (6 to 8)' => 'Group 2 (6th to 8th)',
        'Group 3 (9th)' => 'Group 3 (9th Standard)',
        'Group 4 (10th)' => 'Group 4 (10th Standard)',
        'Group 5 (11, 12 Science)' => 'Group 5 (11th & 12th Science)',
        'Group 6 (11, 12 Board)' => 'Group 6 (11th & 12th Board)',
        'Group 7 (11, 12 JEE)' => 'Group 7 (11th & 12th JEE)',
        'Group 8 (11, 12 NEET)' => 'Group 8 (11th & 12th NEET)',
        'Group 9 (11, 12 Commerce)' => 'Group 9 (11th & 12th Commerce)'
    ];
@endphp

<div class="layout-page">
    <input type="hidden" id="affiliate_id" value="{{$adminlogin->id ?? ''}}" />

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Page Header Card -->
        <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #fff; border-radius: 16px;">
            <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 mb-2 rounded-pill" style="background: rgba(255,255,255,0.15); font-size: 13px; font-weight: 600;">
                        <i class="bx bx-calendar-event"></i> Calendar
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Calendar</h3>
                    <p class="mb-0 text-white-50" style="font-size: 14px;">Schedule and track Exams, Parents Meetings, Teacher Meetings, Functions, Holidays, and Events.</p>
                </div>
                <div>
                    <!-- The Add Button: Only 'Add' with icon as requested -->
                    <button class="btn btn-light btn-lg px-4 shadow-sm fw-bold d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addCalendarModal" style="color: #4338ca; border-radius: 10px;">
                        <i class="bx bx-plus-circle fs-4"></i> Add
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter & Navigation Bar -->
        <div class="card mb-4 border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body p-3">
                <div class="row g-2 align-items-center">
                    <!-- Month Navigation -->
                    <div class="col-lg-4 col-md-12 d-flex align-items-center justify-content-between gap-2">
                        <button id="prevMonth" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                            <i class="bx bx-chevron-left me-1"></i> Prev
                        </button>
                        <h5 id="currentMonthYear" class="mb-0 fw-bold text-primary text-center px-2" style="min-width: 170px;"></h5>
                        <button id="nextMonth" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                            Next <i class="bx bx-chevron-right ms-1"></i>
                            zzzzzz
                            
                            
                            
                            
                        </button>
                        <button id="todayBtn" class="btn btn-sm btn-label-secondary rounded-pill">Today</button>
                    </div>

                    <!-- Type Filter -->
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <select id="filterEventType" class="form-select form-select-sm shadow-none border-primary">
                            <option value="all">All Types</option>
                            <option value="Event">Events</option>
                            <option value="Exam">Exams</option>
                            <option value="Parents Meeting">Parents Meetings</option>
                            <option value="Teacher Meeting">Teacher Meetings</option>
                            <option value="Functions">Functions</option>
                            <option value="Holiday">Holidays</option>
                            <option value="Other">other     </option>
                        </select>
                    </div>

                    <!-- Class Filter -->
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <select id="filterClass" class="form-select form-select-sm shadow-none">
                            <option value="all">All Classes</option>
                            @foreach($student_classes as $cls)
                                <option value="{{$cls->id}}">{{$cls->class_name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Group Filter -->
                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <select id="filterGroup" class="form-select form-select-sm shadow-none">
                            <option value="all">All Groups (1 to 9)</option>
                            @foreach($staff_groups as $gKey => $gLabel)
                                <option value="{{$gKey}}">{{$gLabel}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area: Calendar Grid (Left) & Event List (Right) -->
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
                            <h5 id="listPanelTitle" class="mb-0 fw-bold text-dark">Monthly Schedule</h5>
                            <small id="listPanelSubtitle" class="text-muted">Showing all entries</small>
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

<!-- ========================================== -->
<!-- ADD ENTRY MODAL                             -->
<!-- ========================================== -->
<div class="modal fade" id="addCalendarModal" tabindex="-1" aria-labelledby="addCalendarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form id="addCalendarForm">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-white d-flex align-items-center gap-2" id="addCalendarModalLabel">
                        <i class="bx bx-calendar-plus fs-4"></i> Add Calendar Entry
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- 1. Entry Type Dropdown -->
                        <div class="col-md-6">
                            <label for="eventType" class="form-label fw-bold">Select Type <span class="text-danger">*</span></label>
                            <select class="form-select border-primary" id="eventType" name="event_type" required>
                                <option value="" disabled selected>-- Select Type --</option>
                                <option value="Event">Event</option>
                                <option value="Exam">Exam</option>
                                <option value="Parents Meeting">Parents Meeting</option>
                                <option value="Teacher Meeting">Teacher Meeting</option>
                                <option value="Functions">Functions</option>
                                <option value="Holiday">Holiday</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- 1.b Manual Other Input Field (shown only when 'Other' selected) -->
                        <div class="col-md-6" id="otherTypeContainer" style="display: none;">
                            <label for="otherTypeInput" class="form-label fw-bold">Specify Custom Type <span class="text-danger">*</span></label>
                            <input type="text" class="form-control border-warning" id="otherTypeInput" name="other_type" placeholder="e.g. Sports Day, Workshop, Science Fest">
                        </div>

                        <!-- 2. Subject / Title -->
                        <div class="col-md-12">
                            <label for="holidayName" class="form-label fw-bold">Title / Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="holidayName" name="holidayname" placeholder="e.g. Mathematics Mid-term Examination / Annual Parents Conference" required>
                        </div>

                        <!-- 3. Dates -->
                        <div class="col-md-6">
                            <label for="holidayDate" class="form-label fw-bold">Start Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="holidayDate" name="holidayDate" required>
                        </div>

                        <div class="col-md-6">
                            <label for="holidayEndDate" class="form-label fw-semibold">End Date <small class="text-muted">(Optional for multi-day)</small></label>
                            <input type="date" class="form-control" id="holidayEndDate" name="end_date">
                        </div>

                        <!-- Audience Targeting / Filters (Optional) -->
                        <div class="col-12 mt-3">
                            <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-bold" style="font-size: 13px;">
                                    <i class="bx bx-target-lock fs-5"></i> Optional Targeting (Class, Section, Teacher, Group)
                                </div>
                                <p class="text-muted mb-3" style="font-size: 12px;">Leave as "All" if this event applies to the entire institute.</p>

                                <div class="row g-2">
                                    <!-- Class (Optional) -->
                                    <div class="col-md-6 col-lg-3">
                                        <label for="targetClass" class="form-label small fw-semibold text-secondary">Class (Optional)</label>
                                        <select class="form-select form-select-sm" id="targetClass" name="class_id">
                                            <option value="">All Classes</option>
                                            @foreach($student_classes as $cls)
                                                <option value="{{$cls->id}}">{{$cls->class_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Section (Optional) -->
                                    <div class="col-md-6 col-lg-3">
                                        <label for="targetSection" class="form-label small fw-semibold text-secondary">Section (Optional)</label>
                                        <select class="form-select form-select-sm" id="targetSection" name="section_id">
                                            <option value="">All Sections</option>
                                            @foreach($student_sections as $sec)
                                                <option value="{{$sec->id}}">{{ $sec->section ?? $sec->section_name ?? $sec->category ?? $sec->name ?? ('Section ' . $sec->id) }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Teacher (Optional) -->
                                    <div class="col-md-6 col-lg-3">
                                        <label for="targetTeacher" class="form-label small fw-semibold text-secondary">Teacher (Optional)</label>
                                        <select class="form-select form-select-sm" id="targetTeacher" name="teacher_id">
                                            <option value="">All Teachers</option>
                                            @foreach($teachers as $tch)
                                                <option value="{{$tch->id}}">{{$tch->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Group (1 to 9) (Optional) -->
                                    <div class="col-md-6 col-lg-3">
                                        <label for="targetGroup" class="form-label small fw-semibold text-secondary">Group (1 to 9) (Optional)</label>
                                        <select class="form-select form-select-sm" id="targetGroup" name="group_name">
                                            <option value="">All Groups</option>
                                            @foreach($staff_groups as $gKey => $gLabel)
                                                <option value="{{$gKey}}">{{$gKey}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Description / Agenda -->
                        <div class="col-12">
                            <label for="holidayDescription" class="form-label fw-semibold">Description / Agenda / Instructions <small class="text-muted">(Optional)</small></label>
                            <textarea class="form-control" id="holidayDescription" name="description" rows="2" placeholder="Provide extra information, timing, venue, or syllabus..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="saveCalendarBtn" class="btn btn-success px-4 rounded-pill fw-bold">
                        <i class="bx bx-check-circle me-1"></i> Save Entry
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    /* Modern Aesthetic Calendar Styling */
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
        border-color: #6366f1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.12);
        z-index: 2;
    }

    .calendar-day.other-month {
        opacity: 0.35;
        background: #f8fafc;
        cursor: default;
    }

    .calendar-day.today {
        border: 2px solid #4f46e5 !important;
        background: #eef2ff;
    }

    .calendar-day.selected-day {
        background: #e0e7ff !important;
        border-color: #4338ca !important;
        box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.3);
    }

    .day-number {
        font-weight: 700;
        font-size: 14px;
        color: #334155;
        margin-bottom: 4px;
    }

    .calendar-day.today .day-number {
        color: #4f46e5;
    }

    /* Event Badges in Day Cells */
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

    /* Color Definitions */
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

    /* Event Cards in Right Panel */
    .event-card {
        padding: 12px 14px;
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #4f46e5;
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
        .calendar-day {
            min-height: 60px;
            padding: 4px 2px;
        }
        .day-number {
            font-size: 11px;
        }
        .event-chip {
            font-size: 8px;
            padding: 1px 3px;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const affiliateId = document.getElementById("affiliate_id") ? document.getElementById("affiliate_id").value : '';
    let allCalendarEntries = [];
    let selectedDateFilter = null; // null means entire month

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

    // Helper: getTypeColorClass & getTypeIcon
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

    // Toggle custom input when 'Other' selected in modal
    const eventTypeSelect = document.getElementById("eventType");
    const otherTypeContainer = document.getElementById("otherTypeContainer");
    const otherTypeInput = document.getElementById("otherTypeInput");

    eventTypeSelect.addEventListener("change", function () {
        if (this.value === "Other") {
            otherTypeContainer.style.display = "block";
            otherTypeInput.setAttribute("required", "required");
            otherTypeInput.focus();
        } else {
            otherTypeContainer.style.display = "none";
            otherTypeInput.removeAttribute("required");
            otherTypeInput.value = "";
        }
    });

    // Fetch calendar entries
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
                    section_name: h.section_name || h.section || null,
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
            calendarEl.innerHTML = `<div style="grid-column: 1 / -1; text-align: center; padding: 30px; color: #dc2626;">Error loading calendar data. Please refresh.</div>`;
        });
    }

    // Filtered entries based on top selectors
    function getFilteredEntries() {
        const typeFilter = document.getElementById("filterEventType").value;
        const classFilter = document.getElementById("filterClass").value;
        const groupFilter = document.getElementById("filterGroup").value;

        return allCalendarEntries.filter(entry => {
            if (typeFilter !== 'all' && (entry.event_type || 'Holiday') !== typeFilter) {
                return false;
            }
            if (classFilter !== 'all' && entry.class_id && String(entry.class_id) !== String(classFilter)) {
                return false;
            }
            if (groupFilter !== 'all' && entry.group_name && String(entry.group_name) !== String(groupFilter)) {
                return false;
            }
            return true;
        });
    }

    // Check if an entry falls on or spans a date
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

        // Previous month blanks
        for (let i = firstDayOfMonth - 1; i >= 0; i--) {
            const blank = document.createElement("div");
            blank.classList.add("calendar-day", "other-month");
            blank.innerHTML = `<span class="day-number text-muted">${daysInPrevMonth - i}</span>`;
            calendarEl.appendChild(blank);
        }

        const filteredEntries = getFilteredEntries();

        // Days of current month
        for (let date = 1; date <= daysInMonth; date++) {
            const dayCell = document.createElement("div");
            dayCell.classList.add("calendar-day");

            const formattedDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(date).padStart(2, '0')}`;
            dayCell.setAttribute("data-date", formattedDate);

            // Is Today?
            if (today.getDate() === date && today.getMonth() === month && today.getFullYear() === year) {
                dayCell.classList.add("today");
            }

            // Is currently selected day?
            if (selectedDateFilter === formattedDate) {
                dayCell.classList.add("selected-day");
            }

            const dayNumSpan = document.createElement("span");
            dayNumSpan.classList.add("day-number");
            dayNumSpan.textContent = date;
            dayCell.appendChild(dayNumSpan);

            // Find all entries for this date
            const dateEntries = filteredEntries.filter(e => entryFallsOnDate(e, formattedDate));

            const eventsWrap = document.createElement("div");
            eventsWrap.classList.add("day-events-wrap");

            // Render max 3 chips, show +X more if more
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

            // Click event on day cell
            dayCell.addEventListener("click", function () {
                if (selectedDateFilter === formattedDate) {
                    selectedDateFilter = null; // deselect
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
            listPanelSubtitle.textContent = `Filtered by clicked date`;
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
                    <span style="font-size: 13px;">Click '+ Add' to create an event, exam, meeting, or holiday.</span>
                </li>`;
            return;
        }

        displayedEntries.forEach(item => {
            const meta = getTypeMeta(item.event_type);
            const li = document.createElement("li");
            li.classList.add("event-card", meta.cardClass);
            li.setAttribute("data-id", item.id);

            // Optional target badges
            let targetBadgesHtml = '';
            if (item.class_name) {
                targetBadgesHtml += `<span class="badge bg-label-info me-1" style="font-size: 11px;"><i class="bx bx-book-bookmark me-1"></i>Class: ${item.class_name}</span>`;
            }
            if (item.section_name || item.section) {
                const secLabel = item.section_name || item.section;
                targetBadgesHtml += `<span class="badge bg-label-primary me-1" style="font-size: 11px;"><i class="bx bx-grid-alt me-1"></i>Sec: ${secLabel}</span>`;
            }
            if (item.teacher_name) {
                targetBadgesHtml += `<span class="badge bg-label-success me-1" style="font-size: 11px;"><i class="bx bx-user-pin me-1"></i>Teacher: ${item.teacher_name}</span>`;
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
                    <button type="button" class="btn btn-sm btn-outline-danger border-0 p-1 btn-delete-entry" title="Delete entry">
                        <i class="bx bx-trash fs-5"></i>
                    </button>
                </div>

                <div class="fw-bold text-dark fs-6 mt-1 mb-1">${item.name}</div>

                ${targetBadgesHtml ? `<div class="mt-2 mb-1 d-flex flex-wrap gap-1">${targetBadgesHtml}</div>` : ''}

                ${item.description ? `<p class="mb-0 text-muted small mt-2" style="font-size: 12px; line-height: 1.4;">${item.description}</p>` : ''}
            `;

            holidayList.appendChild(li);
        });
    }

    // Reset day filter
    btnResetDayFilter.addEventListener("click", function () {
        selectedDateFilter = null;
        renderCalendar(currentMonth, currentYear);
    });

    // Delete Event Handler
    holidayList.addEventListener('click', function(e) {
        const deleteBtn = e.target.closest('.btn-delete-entry');
        if (!deleteBtn) return;

        e.preventDefault();
        const li = deleteBtn.closest('li');
        const entryId = li.getAttribute('data-id');
        if (!entryId) return;

        Swal.fire({
            title: 'Delete this entry?',
            text: "This calendar entry will be removed permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/delete_holiday`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ id: entryId, affiliate_id: affiliateId })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        allCalendarEntries = allCalendarEntries.filter(h => String(h.id) !== String(entryId));
                        renderCalendar(currentMonth, currentYear);
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Calendar entry has been deleted successfully.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Error', data.message || 'Could not delete entry.', 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Something went wrong while deleting.', 'error');
                });
            }
        });
    });

    // Month Navigation Listeners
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

    // Filter Selects Listeners
    document.getElementById("filterEventType").addEventListener("change", () => renderCalendar(currentMonth, currentYear));
    document.getElementById("filterClass").addEventListener("change", () => renderCalendar(currentMonth, currentYear));
    document.getElementById("filterGroup").addEventListener("change", () => renderCalendar(currentMonth, currentYear));

    // Submit Add Entry Form
    document.getElementById("addCalendarForm").addEventListener("submit", function(e) {
        e.preventDefault();
        const saveBtn = document.getElementById("saveCalendarBtn");
        const originalBtnHtml = saveBtn.innerHTML;
        saveBtn.disabled = true;
        saveBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-1" role="status"></span> Saving...`;

        const typeValue = document.getElementById("eventType").value;
        const otherValue = document.getElementById("otherTypeInput").value;
        const finalType = (typeValue === "Other" && otherValue) ? otherValue.trim() : typeValue;

        const payload = {
            affiliate_id: affiliateId,
            event_type: finalType,
            holidayname: document.getElementById("holidayName").value,
            holidayDate: document.getElementById("holidayDate").value,
            end_date: document.getElementById("holidayEndDate").value || null,
            class_id: document.getElementById("targetClass").value || null,
            section_id: document.getElementById("targetSection").value || null,
            teacher_id: document.getElementById("targetTeacher").value || null,
            group_name: document.getElementById("targetGroup").value || null,
            description: document.getElementById("holidayDescription").value || null
        };

        fetch(`/add_holidays`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalBtnHtml;

            if (data.success) {
                allCalendarEntries.push({
                    id: data.id,
                    name: payload.holidayname,
                    date: payload.holidayDate,
                    end_date: payload.end_date,
                    event_type: payload.event_type,
                    class_id: payload.class_id,
                    class_name: data.class_name || null,
                    section_id: payload.section_id,
                    section_name: data.section_name || null,
                    teacher_id: payload.teacher_id,
                    teacher_name: data.teacher_name || null,
                    group_name: payload.group_name,
                    description: payload.description
                });

                renderCalendar(currentMonth, currentYear);
                document.getElementById("addCalendarForm").reset();
                otherTypeContainer.style.display = "none";

                // Close Modal cleanly
                const modalEl = document.getElementById('addCalendarModal');
                const modalInstance = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modalInstance.hide();

                setTimeout(() => {
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(b => b.remove());
                }, 200);

                Swal.fire({
                    icon: 'success',
                    title: 'Saved Successfully!',
                    text: `${payload.event_type} has been scheduled on the calendar.`,
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire('Error', data.message || 'Error adding entry.', 'error');
            }
        })
        .catch(err => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalBtnHtml;
            console.error("Error adding entry:", err);
            Swal.fire('Error', 'Unable to save calendar entry.', 'error');
        });
    });

    // Initialize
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
window.location = "{{ url('admin/login') }}";
</script>
@endif
