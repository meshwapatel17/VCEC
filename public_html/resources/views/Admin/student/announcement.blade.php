@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)

@extends('Admin.student.master')

@section('title', 'Announcements')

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

$announcements = DB::table('affiliate_announcement')
    ->where('affiliate_id', $affiliateId)
    ->whereIn('dashboard', ['All Dashboard', 'Student'])
    ->orderByDesc('id')
    ->get();

$totalAnnouncements = $announcements->count();
$latestAnnouncement = $announcements->first();
@endphp

@push('styles')
<style>
.student-announcement-page{
    --announcement-primary:var(--student-primary,#5f63f2);
    --announcement-primary-dark:var(--student-primary-dark,#484dcf);
    --announcement-primary-soft:var(--student-primary-soft,#eef0ff);
    --announcement-heading:#172033;
    --announcement-text:#526076;
    --announcement-muted:#8a94a6;
    --announcement-border:#e5eaf1;
    --announcement-warning:#f59e0b;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.student-announcement-page *{
    box-sizing:border-box;
}

.announcement-hero{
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
        linear-gradient(
            135deg,
            var(--announcement-primary),
            var(--announcement-primary-dark)
        );
    box-shadow:0 20px 48px color-mix(
        in srgb,
        var(--announcement-primary) 24%,
        transparent
    );
}

.announcement-hero::after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-105px;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.announcement-hero-content,
.announcement-hero-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.announcement-hero-badge{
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

.announcement-hero h1{
    margin:14px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,38px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.announcement-hero p{
    max-width:650px;
    margin:9px 0 0;
    color:rgba(255,255,255,.84);
    font-size:13px;
    line-height:1.7;
}

.announcement-hero-meta{
    margin-top:15px;
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    color:rgba(255,255,255,.84);
    font-size:11px;
    font-weight:700;
}

.announcement-hero-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.announcement-hero-visual{
    display:flex;
    justify-content:center;
}

.announcement-hero-visual img{
    width:min(205px,100%);
    max-height:138px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.announcement-summary-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}

.announcement-summary-card{
    min-width:0;
    padding:17px;
    display:flex;
    align-items:center;
    gap:13px;
    border:1px solid var(--announcement-border);
    border-radius:18px;
    background:#fff;
    box-shadow:0 12px 30px rgba(16,24,40,.055);
}

.announcement-summary-icon{
    width:48px;
    height:48px;
    flex:0 0 48px;
    display:grid;
    place-items:center;
    border-radius:15px;
    color:var(--announcement-primary);
    background:var(--announcement-primary-soft);
    font-size:22px;
}

.announcement-summary-icon.latest{
    color:var(--announcement-warning);
    background:#fff6e6;
}

.announcement-summary-card small{
    display:block;
    color:var(--announcement-muted);
    font-size:10px;
    font-weight:800;
    text-transform:uppercase;
}

.announcement-summary-card strong{
    display:block;
    margin-top:4px;
    overflow:hidden;
    color:var(--announcement-heading);
    font-size:20px;
    line-height:1.2;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.announcement-list-card{
    overflow:hidden;
    border:1px solid var(--announcement-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.announcement-card-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--announcement-border);
}

.announcement-card-header h2{
    margin:0;
    color:var(--announcement-heading);
    font-size:19px;
    font-weight:800;
    letter-spacing:-.025em;
}

.announcement-card-header p{
    margin:4px 0 0;
    color:var(--announcement-muted);
    font-size:11px;
}

.announcement-toolbar{
    padding:16px 20px;
    border-bottom:1px solid var(--announcement-border);
}

.announcement-search{
    position:relative;
    width:min(430px,100%);
}

.announcement-search i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:var(--announcement-muted);
    font-size:18px;
}

.announcement-search input{
    width:100%;
    min-height:44px;
    padding:9px 14px 9px 42px;
    border:1px solid var(--announcement-border);
    border-radius:12px;
    color:var(--announcement-heading);
    background:#fff;
    outline:0;
}

.announcement-search input:focus{
    border-color:var(--announcement-primary);
    box-shadow:0 0 0 4px var(--announcement-primary-soft);
}

.announcement-grid{
    padding:20px;
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
}

.announcement-item{
    min-width:0;
    overflow:hidden;
    border:1px solid var(--announcement-border);
    border-radius:18px;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
    transition:.18s ease;
}

.announcement-item:hover{
    transform:translateY(-3px);
    border-color:color-mix(
        in srgb,
        var(--announcement-primary) 24%,
        var(--announcement-border)
    );
    box-shadow:0 15px 30px rgba(16,24,40,.08);
}

.announcement-item-head{
    padding:15px 16px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    border-bottom:1px solid var(--announcement-border);
}

.announcement-item-head-left{
    min-width:0;
    display:flex;
    align-items:center;
    gap:11px;
}

.announcement-icon{
    width:44px;
    height:44px;
    flex:0 0 44px;
    display:grid;
    place-items:center;
    border-radius:14px;
    color:var(--announcement-primary);
    background:var(--announcement-primary-soft);
    font-size:21px;
}

.announcement-item-date{
    display:block;
    color:var(--announcement-muted);
    font-size:10px;
    font-weight:700;
}

.announcement-item-title{
    margin-top:3px;
    overflow:hidden;
    color:var(--announcement-heading);
    font-size:13px;
    font-weight:800;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.announcement-view-btn{
    width:38px;
    height:38px;
    flex:0 0 38px;
    border:1px solid var(--announcement-border);
    border-radius:11px;
    display:grid;
    place-items:center;
    color:var(--announcement-primary);
    background:#fff;
    cursor:pointer;
    transition:.18s ease;
}

.announcement-view-btn:hover{
    color:#fff;
    border-color:var(--announcement-primary);
    background:var(--announcement-primary);
}

.announcement-item-body{
    padding:16px;
}

.announcement-text{
    margin:0;
    overflow:hidden;
    color:var(--announcement-text);
    font-size:12px;
    line-height:1.7;
    display:-webkit-box;
    -webkit-line-clamp:4;
    -webkit-box-orient:vertical;
}

.announcement-empty{
    grid-column:1/-1;
    padding:50px 20px;
    border:1px dashed var(--announcement-border);
    border-radius:18px;
    color:var(--announcement-muted);
    text-align:center;
    background:#fbfcff;
}

.announcement-empty i{
    display:block;
    margin-bottom:10px;
    color:var(--announcement-primary);
    font-size:36px;
}

.announcement-modal .modal-content{
    border-radius:20px;
}

.announcement-modal .modal-header{
    padding:17px 19px;
}

.announcement-modal .modal-body{
    padding:20px;
}

.announcement-modal-date{
    display:inline-flex;
    align-items:center;
    gap:6px;
    margin-bottom:14px;
    padding:6px 9px;
    border-radius:999px;
    color:var(--announcement-primary);
    background:var(--announcement-primary-soft);
    font-size:10px;
    font-weight:800;
}

.announcement-modal-text{
    margin:0;
    color:var(--announcement-text);
    font-size:13px;
    line-height:1.85;
    white-space:pre-wrap;
    overflow-wrap:anywhere;
}

@media(max-width:1000px){
    .announcement-grid{
        grid-template-columns:1fr;
    }
}

@media(max-width:800px){
    .announcement-hero{
        grid-template-columns:1fr;
    }

    .announcement-hero-visual{
        display:none;
    }
}

@media(max-width:600px){
    .announcement-hero{
        padding:21px 18px;
    }

    .announcement-summary-grid{
        grid-template-columns:1fr;
    }

    .announcement-card-header{
        align-items:flex-start;
        flex-direction:column;
    }

    .announcement-toolbar{
        padding:15px;
    }

    .announcement-grid{
        padding:15px;
    }
}
</style>
@endpush

<div class="student-announcement-page">
    <section class="announcement-hero">
        <div class="announcement-hero-content">
            <span class="announcement-hero-badge">
                <i class="bx bx-bell"></i>
                Notice Board
            </span>

            <h1>Announcements</h1>

            <p>
                Stay informed about important institute notices, academic
                updates, and student announcements.
            </p>

            <div class="announcement-hero-meta">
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

        <div class="announcement-hero-visual">
            <img
                src="/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="Announcements"
            >
        </div>
    </section>

    <section class="announcement-summary-grid">
        <div class="announcement-summary-card">
            <span class="announcement-summary-icon">
                <i class="bx bx-bell"></i>
            </span>

            <span>
                <small>Total Announcements</small>
                <strong>{{ $totalAnnouncements }}</strong>
            </span>
        </div>

        <div class="announcement-summary-card">
            <span class="announcement-summary-icon latest">
                <i class="bx bx-time-five"></i>
            </span>

            <span>
                <small>Latest Announcement</small>
                <strong>
                    {{ $latestAnnouncement->announcement_date ?? 'No announcement' }}
                </strong>
            </span>
        </div>
    </section>

    <section class="announcement-list-card">
        <div class="announcement-card-header">
            <div>
                <h2>Announcement List</h2>
                <p>All notices shared with students</p>
            </div>
        </div>

        <div class="announcement-toolbar">
            <div class="announcement-search">
                <i class="bx bx-search"></i>
                <input
                    type="search"
                    id="announcementSearch"
                    placeholder="Search announcements..."
                >
            </div>
        </div>

        <div class="announcement-grid" id="announcementGrid">
            @forelse($announcements as $announcement)
                @php
                    $announcementText = trim(
                        $announcement->announcement_text ?? ''
                    );

                    $announcementTitle = \Illuminate\Support\Str::limit(
                        $announcementText ?: 'Announcement',
                        55
                    );
                @endphp

                <article
                    class="announcement-item"
                    data-search="{{ strtolower(
                        ($announcement->announcement_date ?? '') . ' ' .
                        $announcementText
                    ) }}"
                >
                    <div class="announcement-item-head">
                        <div class="announcement-item-head-left">
                            <span class="announcement-icon">
                                <i class="bx bx-megaphone"></i>
                            </span>

                            <div style="min-width:0;">
                                <span class="announcement-item-date">
                                    {{ $announcement->announcement_date ?: '-' }}
                                </span>

                                <div class="announcement-item-title">
                                    {{ $announcementTitle }}
                                </div>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="announcement-view-btn viewAnnouncement"
                            data-date="{{ $announcement->announcement_date }}"
                            data-text="{{ e($announcementText) }}"
                            aria-label="View announcement"
                        >
                            <i class="bx bx-show"></i>
                        </button>
                    </div>

                    <div class="announcement-item-body">
                        <p class="announcement-text">
                            {{ $announcementText ?: 'No announcement text available.' }}
                        </p>
                    </div>
                </article>
            @empty
                <div class="announcement-empty">
                    <i class="bx bx-bell-off"></i>
                    No announcements are available.
                </div>
            @endforelse
        </div>
    </section>
</div>

<div
    class="modal fade announcement-modal"
    id="announcementModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">Announcement Details</h5>
                    <small class="text-muted">
                        Full announcement information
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
                <div class="announcement-modal-date">
                    <i class="bx bx-calendar"></i>
                    <span id="announcementModalDate">-</span>
                </div>

                <p
                    class="announcement-modal-text"
                    id="announcementModalText"
                ></p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const searchInput = document.getElementById('announcementSearch');
    const announcementItems = Array.from(
        document.querySelectorAll('.announcement-item')
    );

    const modalElement = document.getElementById('announcementModal');
    const announcementModal =
        bootstrap.Modal.getOrCreateInstance(modalElement);

    const modalDate = document.getElementById('announcementModalDate');
    const modalText = document.getElementById('announcementModalText');

    function filterAnnouncements() {
        const query = searchInput.value.trim().toLowerCase();

        announcementItems.forEach(item => {
            item.style.display =
                !query || item.dataset.search.includes(query)
                    ? ''
                    : 'none';
        });
    }

    searchInput.addEventListener('input', filterAnnouncements);

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.viewAnnouncement');

        if (!button) {
            return;
        }

        modalDate.textContent = button.dataset.date || '-';
        modalText.textContent =
            button.dataset.text || 'No announcement text available.';

        announcementModal.show();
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
