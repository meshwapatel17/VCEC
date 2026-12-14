@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $student_login)

@extends('Admin.student.master')

@section('title', 'PDF Documents')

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

$studentStandard = $studentDetails->standard
    ?? $student_login->standard
    ?? '';

$studentSection = $studentDetails->section
    ?? $student_login->section
    ?? '';
@endphp

@push('styles')
<style>
.student-pdf-page{
    --pdf-primary:var(--student-primary,#5f63f2);
    --pdf-primary-dark:var(--student-primary-dark,#484dcf);
    --pdf-primary-soft:var(--student-primary-soft,#eef0ff);
    --pdf-heading:#172033;
    --pdf-text:#526076;
    --pdf-muted:#8a94a6;
    --pdf-border:#e5eaf1;
    --pdf-success:#16a66a;
    --pdf-danger:#e24a63;
    width:100%;
    max-width:100%;
    min-width:0;
    display:grid;
    gap:18px;
}

.student-pdf-page *{
    box-sizing:border-box;
}

.pdf-hero{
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
        linear-gradient(135deg,var(--pdf-primary),var(--pdf-primary-dark));
    box-shadow:0 20px 48px color-mix(in srgb,var(--pdf-primary) 24%,transparent);
}

.pdf-hero::after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-105px;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.pdf-hero-content,
.pdf-hero-visual{
    position:relative;
    z-index:1;
    min-width:0;
}

.pdf-hero-badge{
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

.pdf-hero h1{
    margin:14px 0 0;
    color:#fff;
    font-size:clamp(28px,3vw,38px);
    line-height:1.08;
    letter-spacing:-.045em;
}

.pdf-hero p{
    max-width:650px;
    margin:9px 0 0;
    color:rgba(255,255,255,.84);
    font-size:13px;
    line-height:1.7;
}

.pdf-hero-meta{
    margin-top:15px;
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    color:rgba(255,255,255,.84);
    font-size:11px;
    font-weight:700;
}

.pdf-hero-meta span{
    display:inline-flex;
    align-items:center;
    gap:7px;
}

.pdf-hero-visual{
    display:flex;
    justify-content:center;
}

.pdf-hero-visual img{
    width:min(205px,100%);
    max-height:138px;
    object-fit:contain;
    filter:drop-shadow(0 18px 30px rgba(18,22,90,.25));
}

.pdf-list-card{
    overflow:hidden;
    border:1px solid var(--pdf-border);
    border-radius:22px;
    background:#fff;
    box-shadow:0 14px 38px rgba(16,24,40,.065);
}

.pdf-card-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    border-bottom:1px solid var(--pdf-border);
}

.pdf-card-header h2{
    margin:0;
    color:var(--pdf-heading);
    font-size:19px;
    font-weight:800;
    letter-spacing:-.025em;
}

.pdf-card-header p{
    margin:4px 0 0;
    color:var(--pdf-muted);
    font-size:11px;
}

.pdf-count-badge{
    min-width:96px;
    padding:9px 12px;
    border-radius:12px;
    color:var(--pdf-primary);
    background:var(--pdf-primary-soft);
    text-align:center;
}

.pdf-count-badge small{
    display:block;
    color:var(--pdf-muted);
    font-size:9px;
    font-weight:800;
    text-transform:uppercase;
}

.pdf-count-badge strong{
    display:block;
    margin-top:3px;
    color:var(--pdf-heading);
    font-size:17px;
}

.pdf-card-body{
    padding:18px 20px;
}

.pdf-toolbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
}

.pdf-search{
    position:relative;
    width:min(420px,100%);
}

.pdf-search i{
    position:absolute;
    left:14px;
    top:50%;
    transform:translateY(-50%);
    color:var(--pdf-muted);
    font-size:18px;
}

.pdf-search input{
    width:100%;
    min-height:44px;
    padding:9px 14px 9px 42px;
    border:1px solid var(--pdf-border);
    border-radius:12px;
    color:var(--pdf-heading);
    background:#fff;
    outline:0;
}

.pdf-search input:focus{
    border-color:var(--pdf-primary);
    box-shadow:0 0 0 4px var(--pdf-primary-soft);
}

.pdf-grid{
    padding:0 20px 20px;
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:15px;
}

.pdf-document-card{
    min-width:0;
    overflow:hidden;
    border:1px solid var(--pdf-border);
    border-radius:18px;
    background:linear-gradient(180deg,#fff 0%,#fbfcff 100%);
    transition:.18s ease;
}

.pdf-document-card:hover{
    transform:translateY(-3px);
    border-color:color-mix(in srgb,var(--pdf-primary) 24%,var(--pdf-border));
    box-shadow:0 15px 30px rgba(16,24,40,.08);
}

.pdf-document-head{
    padding:16px;
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:12px;
    border-bottom:1px solid var(--pdf-border);
}

.pdf-icon{
    width:48px;
    height:48px;
    flex:0 0 48px;
    display:grid;
    place-items:center;
    border-radius:15px;
    color:var(--pdf-danger);
    background:#fff0f3;
    font-size:23px;
}

.pdf-date{
    color:var(--pdf-muted);
    font-size:10px;
    font-weight:700;
    white-space:nowrap;
}

.pdf-document-body{
    padding:16px;
}

.pdf-description{
    min-height:44px;
    margin:0;
    overflow:hidden;
    color:var(--pdf-heading);
    font-size:13px;
    font-weight:700;
    line-height:1.55;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
}

.pdf-actions{
    margin-top:15px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:9px;
}

.pdf-actions .btn{
    min-height:40px;
    border-radius:10px;
    font-size:11px;
    font-weight:800;
}

.pdf-actions .btn-primary{
    border-color:var(--pdf-primary);
    background:linear-gradient(135deg,var(--pdf-primary),var(--pdf-primary-dark));
}

.pdf-actions .btn-light{
    border:1px solid var(--pdf-border);
    color:var(--pdf-text);
    background:#fff;
}

.pdf-actions .btn-light:hover{
    color:var(--pdf-primary);
    background:var(--pdf-primary-soft);
}

.pdf-empty{
    grid-column:1/-1;
    padding:48px 20px;
    border:1px dashed var(--pdf-border);
    border-radius:18px;
    color:var(--pdf-muted);
    text-align:center;
    background:#fbfcff;
}

.pdf-empty i{
    display:block;
    margin-bottom:10px;
    color:var(--pdf-primary);
    font-size:36px;
}

.pdf-loading{
    grid-column:1/-1;
    padding:48px 20px;
    color:var(--pdf-muted);
    text-align:center;
}

.pdf-spinner{
    width:34px;
    height:34px;
    margin:0 auto 10px;
    border:4px solid #e7ebf2;
    border-top-color:var(--pdf-primary);
    border-radius:50%;
    animation:pdfSpin .8s linear infinite;
}

@keyframes pdfSpin{
    to{transform:rotate(360deg)}
}

.pdf-footer{
    padding:15px 18px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    border-top:1px solid var(--pdf-border);
}

.pdf-footer-info{
    color:var(--pdf-muted);
    font-size:11px;
    font-weight:700;
}

.pdf-pagination{
    margin:0;
    display:flex;
    flex-wrap:wrap;
    gap:5px;
    list-style:none;
}

.pdf-pagination .page-link{
    min-width:36px;
    height:36px;
    padding:0 10px;
    border:1px solid var(--pdf-border);
    border-radius:9px !important;
    display:grid;
    place-items:center;
    color:var(--pdf-text);
    background:#fff;
    font-size:11px;
    font-weight:700;
}

.pdf-pagination .page-item.active .page-link{
    color:#fff;
    border-color:var(--pdf-primary);
    background:var(--pdf-primary);
}

.pdf-pagination .page-link:hover{
    color:var(--pdf-primary);
    background:var(--pdf-primary-soft);
}

@media(max-width:1100px){
    .pdf-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:800px){
    .pdf-hero{
        grid-template-columns:1fr;
    }

    .pdf-hero-visual{
        display:none;
    }

    .pdf-toolbar{
        align-items:flex-start;
        flex-direction:column;
    }

    .pdf-search{
        width:100%;
    }
}

@media(max-width:600px){
    .pdf-hero{
        padding:21px 18px;
    }

    .pdf-card-header{
        align-items:flex-start;
        flex-direction:column;
    }

    .pdf-card-body{
        padding:15px;
    }

    .pdf-grid{
        padding:0 15px 15px;
        grid-template-columns:1fr;
    }

    .pdf-footer{
        align-items:flex-start;
        flex-direction:column;
    }
}
</style>
@endpush

<div class="student-pdf-page">
    <input type="hidden" id="affiliate_id" value="{{ $affiliateId }}">
    <input type="hidden" id="standard" value="{{ $studentStandard }}">
    <input type="hidden" id="section" value="{{ $studentSection }}">

    <section class="pdf-hero">
        <div class="pdf-hero-content">
            <span class="pdf-hero-badge">
                <i class="bx bx-file"></i>
                Study Documents
            </span>

            <h1>PDF Documents</h1>

            <p>
                Access notes, assignments, reference material, and academic
                documents shared for your class.
            </p>

            <div class="pdf-hero-meta">
                <span>
                    <i class="bx bx-user"></i>
                    {{ $studentName }}
                </span>

                <span>
                    <i class="bx bx-book"></i>
                    {{ $studentStandard ?: 'Class not assigned' }}
                    @if($studentSection)
                        · {{ $studentSection }}
                    @endif
                </span>

                <span>
                    <i class="bx bx-calendar"></i>
                    {{ $currentDateTime->format('l, d F Y') }}
                </span>
            </div>
        </div>

        <div class="pdf-hero-visual">
            <img
                src="/public/assets/admin/img/illustrations/man-with-laptop-light.png"
                alt="PDF documents"
            >
        </div>
    </section>

    <section class="pdf-list-card">
        <div class="pdf-card-header">
            <div>
                <h2>Available Documents</h2>
                <p>Open or download documents assigned to your class</p>
            </div>

            <div class="pdf-count-badge">
                <small>Total Documents</small>
                <strong id="totalPdfRecords">0</strong>
            </div>
        </div>

        <div class="pdf-card-body">
            <div class="pdf-toolbar">
                <div class="pdf-search">
                    <i class="bx bx-search"></i>
                    <input
                        type="search"
                        id="pdfSearch"
                        placeholder="Search document description..."
                    >
                </div>
            </div>
        </div>

        <div class="pdf-grid" id="pdfGrid">
            <div class="pdf-loading">
                <div class="pdf-spinner"></div>
                Loading documents...
            </div>
        </div>

        <div class="pdf-footer">
            <div class="pdf-footer-info" id="pdfFooterInfo">
                Showing 0 documents
            </div>

            <ul class="pdf-pagination" id="pagination"></ul>
        </div>
    </section>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const affiliateId = document.getElementById('affiliate_id')?.value;
    const standard = document.getElementById('standard')?.value;
    const section = document.getElementById('section')?.value;
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const pdfGrid = document.getElementById('pdfGrid');
    const pagination = document.getElementById('pagination');
    const totalRecords = document.getElementById('totalPdfRecords');
    const footerInfo = document.getElementById('pdfFooterInfo');
    const searchInput = document.getElementById('pdfSearch');

    let currentPage = 1;
    let currentSearch = '';
    let searchTimer = null;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function normalizeUrl(url) {
        if (!url) {
            return '#';
        }

        return String(url);
    }

    function loadingState() {
        pdfGrid.innerHTML = `
            <div class="pdf-loading">
                <div class="pdf-spinner"></div>
                Loading documents...
            </div>
        `;
    }

    function emptyState() {
        pdfGrid.innerHTML = `
            <div class="pdf-empty">
                <i class="bx bx-file-blank"></i>
                No PDF documents were found.
            </div>
        `;
    }

    function renderDocuments(rows) {
        const documents = Array.isArray(rows) ? rows : [];

        if (!documents.length) {
            emptyState();
            return;
        }

        pdfGrid.innerHTML = documents.map(document => {
            const pdfUrl = normalizeUrl(document.pdf_doc);
            const description = document.description || 'PDF Document';
            const date = document.doc_date || '-';

            return `
                <article class="pdf-document-card">
                    <div class="pdf-document-head">
                        <span class="pdf-icon">
                            <i class="bx bxs-file-pdf"></i>
                        </span>

                        <span class="pdf-date">
                            ${escapeHtml(date)}
                        </span>
                    </div>

                    <div class="pdf-document-body">
                        <p
                            class="pdf-description"
                            title="${escapeHtml(description)}"
                        >
                            ${escapeHtml(description)}
                        </p>

                        <div class="pdf-actions">
                            <a
                                href="${escapeHtml(pdfUrl)}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary"
                            >
                                <i class="bx bx-show"></i>
                                Open
                            </a>

                            <a
                                href="${escapeHtml(pdfUrl)}"
                                download
                                class="btn btn-light"
                            >
                                <i class="bx bx-download"></i>
                                Download
                            </a>
                        </div>
                    </div>
                </article>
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

        function createPage(label, page, active = false, disabled = false) {
            const item = document.createElement('li');
            item.className =
                `page-item${active ? ' active' : ''}${disabled ? ' disabled' : ''}`;

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'page-link';
            button.textContent = label;
            button.disabled = disabled;

            button.addEventListener('click', function () {
                if (!disabled && !active) {
                    loadDocuments(page);
                }
            });

            item.appendChild(button);
            pagination.appendChild(item);
        }

        createPage('‹', activePage - 1, false, activePage <= 1);

        const startPage = Math.max(1, activePage - 2);
        const endPage = Math.min(lastPage, activePage + 2);

        for (let page = startPage; page <= endPage; page++) {
            createPage(String(page), page, page === activePage);
        }

        createPage('›', activePage + 1, false, activePage >= lastPage);
    }

    function updateSummary(response) {
        const total = Number(response.total || 0);
        const from = Number(response.from || 0);
        const to = Number(response.to || 0);

        totalRecords.textContent = total.toLocaleString('en-IN');

        footerInfo.textContent = total
            ? `Showing ${from} to ${to} of ${total} documents`
            : 'Showing 0 documents';
    }

    function loadDocuments(page = 1) {
        currentPage = page;
        loadingState();

        const formData = new FormData();
        formData.append('affiliate_id', affiliateId || '');
        formData.append('search', currentSearch);
        formData.append('page', currentPage);
        formData.append('class_type', standard || '');
        formData.append('section', section || '');

        if (csrfToken) {
            formData.append('_token', csrfToken);
        }

        fetch("{{ url('partner/view_pdf_api_student') }}", {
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
                throw new Error('Unable to load PDF documents.');
            }

            return response.json();
        })
        .then(response => {
            renderDocuments(response.data || []);
            renderPagination(response);
            updateSummary(response);
        })
        .catch(error => {
            console.error(error);

            emptyState();
            pagination.innerHTML = '';
            totalRecords.textContent = '0';
            footerInfo.textContent = 'Unable to load documents';

            if (typeof swal === 'function') {
                swal(
                    'Unable to load documents',
                    'Please refresh the page and try again.',
                    'error'
                );
            }
        });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            currentSearch = this.value.trim();
            loadDocuments(1);
        }, 350);
    });

    document.addEventListener('DOMContentLoaded', function () {
        loadDocuments(1);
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
