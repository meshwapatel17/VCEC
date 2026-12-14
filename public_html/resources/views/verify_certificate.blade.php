@extends('layouts.master')

@php
try {
    $accountDetails = $account ?? DB::table('app_program_affiliate_account')
        ->orderBy('id', 'asc')
        ->first();
    $affiliateId = $affiliateId ?? ($accountDetails->id ?? 0);
    $metaDetails = DB::table('app_program_meta_settings')
        ->where('affiliate_id', $affiliateId)
        ->first();
} catch (\Exception $e) {
    $accountDetails = null;
    $affiliateId = 0;
    $metaDetails = null;
}
$businessName = 'VCEC';
@endphp

@section('canonical', url()->current())
@section('title', 'Verify Certificate | VCEC - Vidhyarthi Career Education Center')
@section('description', 'Verify student certificates issued by VCEC (Vidhyarthi Career Education Center).')
@section('robots', 'index,follow')

@push('styles')
<style>
.verify-page{
    overflow:hidden;
    background:
        radial-gradient(circle at 10% 4%,color-mix(in srgb,var(--primary) 9%,transparent),transparent 24%),
        linear-gradient(180deg,#fff 0%,#f7f9fc 100%);
}
.verify-hero{
    position:relative;
    padding:70px 0 64px;
    overflow:hidden;
    background:
        radial-gradient(circle at 12% 14%,color-mix(in srgb,var(--primary) 18%,transparent),transparent 30%),
        linear-gradient(135deg,#fff 0%,#f5f7fb 100%);
}
.verify-hero:before{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    background-image:radial-gradient(rgba(23,32,51,.08) 1px,transparent 1px);
    background-size:28px 28px;
    mask-image:linear-gradient(to bottom,black,transparent 82%);
}
.verify-hero-grid{
    position:relative;
    display:grid;
    grid-template-columns:1.04fr .96fr;
    align-items:center;
    gap:54px;
}
.verify-kicker{
    display:inline-flex;
    align-items:center;
    gap:9px;
    padding:8px 13px;
    border:1px solid color-mix(in srgb,var(--primary) 24%,#fff);
    border-radius:999px;
    color:var(--primary);
    background:var(--primary-soft);
    font-size:12px;
    font-weight:700;
    letter-spacing:.12em;
    text-transform:uppercase;
}
.verify-kicker:before{
    content:"";
    width:8px;
    height:8px;
    border-radius:50%;
    background:var(--primary);
    box-shadow:0 0 0 6px color-mix(in srgb,var(--primary) 12%,transparent);
}
.verify-title{
    margin-top:22px;
    color:var(--heading);
    font-size:clamp(42px,5vw,68px);
    line-height:1.04;
    letter-spacing:-.055em;
}
.verify-text{
    max-width:660px;
    margin-top:20px;
    color:var(--muted);
    font-size:17px;
    line-height:1.8;
}
.verify-points{
    margin-top:30px;
    display:flex;
    flex-wrap:wrap;
    gap:18px;
    color:#475467;
    font-size:13px;
    font-weight:600;
}
.verify-point{
    display:inline-flex;
    align-items:center;
    gap:8px;
}
.verify-point span{
    width:24px;
    height:24px;
    display:grid;
    place-items:center;
    border-radius:50%;
    color:#fff;
    background:var(--primary);
    font-size:12px;
}
.verify-info-card{
    position:relative;
    min-height:380px;
    padding:34px;
    overflow:hidden;
    border-radius:30px;
    color:#fff;
    background:
        radial-gradient(circle at 90% 8%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 30px 80px color-mix(in srgb,var(--primary) 26%,transparent);
}
.verify-info-card:after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-70px;
    width:240px;
    height:240px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}
.verify-info-card h2{
    position:relative;
    z-index:1;
    color:#fff;
    font-size:31px;
}
.verify-info-card p{
    position:relative;
    z-index:1;
    margin-top:13px;
    color:rgba(255,255,255,.82);
    font-size:14px;
    line-height:1.7;
}
.verify-steps{
    position:relative;
    z-index:1;
    margin-top:28px;
    display:grid;
    gap:13px;
}
.verify-step{
    padding:15px 16px;
    display:flex;
    align-items:center;
    gap:13px;
    border:1px solid rgba(255,255,255,.16);
    border-radius:16px;
    background:rgba(255,255,255,.10);
    backdrop-filter:blur(8px);
}
.verify-step-number{
    width:38px;
    height:38px;
    flex:0 0 38px;
    display:grid;
    place-items:center;
    border-radius:12px;
    color:#fff;
    background:rgba(255,255,255,.14);
    font-weight:800;
}
.verify-step strong{
    display:block;
    color:#fff;
    font-size:13px;
}
.verify-step > div > span{
    display:block;
    margin-top:3px;
    color:rgba(255,255,255,.76);
    font-size:12px;
    line-height:1.5;
}

.verify-step-number{
    margin:0 !important;
    display:flex !important;
    align-items:center;
    justify-content:center;
    text-align:center;
    line-height:1;
}
.verify-section{
    padding:82px 0 92px;
}
.verify-card{
    max-width:760px;
    margin:0 auto;
    padding:38px;
    border:1px solid color-mix(in srgb,var(--primary) 12%,var(--border));
    border-radius:28px;
    background:
        radial-gradient(circle at 100% 0%,color-mix(in srgb,var(--primary) 11%,transparent),transparent 35%),
        #fff;
    box-shadow:0 18px 48px rgba(16,24,40,.10);
}
.form-kicker{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:var(--primary);
    font-size:12px;
    font-weight:700;
    letter-spacing:.14em;
    text-transform:uppercase;
}
.form-kicker:before{
    content:"";
    width:30px;
    height:3px;
    border-radius:999px;
    background:var(--primary);
}
.verify-card h2{
    margin-top:14px;
    color:var(--heading);
    font-size:clamp(32px,4vw,46px);
    line-height:1.15;
    letter-spacing:-.045em;
}
.verify-card>p{
    margin-top:12px;
    color:var(--muted);
    font-size:14px;
    line-height:1.75;
}
.verify-form{
    margin-top:28px;
}
.form-label{
    display:block;
    margin-bottom:8px;
    color:#344054;
    font-size:13px;
    font-weight:700;
}
.certificate-input-wrap{
    position:relative;
}
.certificate-input-icon{
    position:absolute;
    left:15px;
    top:50%;
    width:22px;
    height:22px;
    transform:translateY(-50%);
    color:var(--primary);
}
.certificate-input{
    width:100%;
    min-height:56px;
    padding:0 16px 0 48px;
    border:1px solid var(--border);
    border-radius:15px;
    outline:none;
    color:var(--heading);
    background:#fff;
    font:inherit;
    font-size:15px;
    transition:.2s;
}
.certificate-input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px var(--primary-soft);
}
.verify-button{
    width:100%;
    min-height:52px;
    margin-top:15px;
    border:0;
    border-radius:14px;
    color:#fff;
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 12px 26px color-mix(in srgb,var(--primary) 25%,transparent);
    cursor:pointer;
    font-size:14px;
    font-weight:800;
}
.verify-button:disabled{
    opacity:.7;
    cursor:not-allowed;
}
.verify-message{
    display:none;
    margin-top:15px;
    padding:13px 14px;
    border-radius:12px;
    font-size:13px;
    font-weight:700;
}
.verify-message.error{
    display:block;
    color:#a52a2a;
    background:#fff0f0;
    border:1px solid #f3c8c8;
}

/* Result modal */
.certificate-modal{
    position:fixed;
    inset:0;
    z-index:1500;
    display:none;
    align-items:center;
    justify-content:center;
    padding:24px;
    background:rgba(8,14,25,.76);
    backdrop-filter:blur(8px);
}
.certificate-modal.show{
    display:flex;
}
.certificate-dialog{
    width:min(540px,100%);
    overflow:hidden;
    border-radius:24px;
    background:#fff;
    box-shadow:0 32px 100px rgba(0,0,0,.35);
}
.certificate-modal-header{
    padding:18px 20px;
    display:flex;
    align-items:center;
    justify-content:flex-end;
    border-bottom:1px solid var(--border);
}
.certificate-close{
    width:40px;
    height:40px;
    border:0;
    border-radius:12px;
    color:var(--heading);
    background:#f2f4f7;
    cursor:pointer;
    font-size:22px;
}
.certificate-success{
    padding:30px 28px 22px;
    text-align:center;
}
.certificate-success-icon{
    width:80px;
    height:80px;
    margin:0 auto;
    display:grid;
    place-items:center;
    border-radius:50%;
    color:#fff;
    background:linear-gradient(135deg,#16a66a,#0f7f52);
    box-shadow:0 16px 34px rgba(22,166,106,.25);
}
.certificate-success-icon svg{
    width:38px;
    height:38px;
}
.certificate-success h2{
    margin-top:18px;
    color:var(--heading);
    font-size:24px;
}
.certificate-success p{
    margin-top:7px;
    color:var(--muted);
    font-size:13px;
}
.certificate-details{
    padding:0 28px 28px;
}
.certificate-row{
    padding:15px 0;
    display:grid;
    grid-template-columns:140px 1fr;
    gap:18px;
    border-top:1px solid var(--border);
}
.certificate-row span{
    color:var(--muted);
    font-size:13px;
    font-weight:600;
}
.certificate-row strong{
    color:var(--heading);
    font-size:14px;
    overflow-wrap:anywhere;
}
@media(max-width:1050px){
    .verify-hero-grid{
        grid-template-columns:1fr;
    }
    .verify-info-card{
        max-width:760px;
        width:100%;
    }
}
@media(max-width:720px){
    .verify-hero{
        padding:52px 0 48px;
    }
    .verify-info-card{
        min-height:350px;
        padding:26px;
    }
    .verify-section{
        padding:66px 0 74px;
    }
    .verify-card{
        padding:28px 20px;
    }
    .certificate-row{
        grid-template-columns:1fr;
        gap:5px;
    }
}
</style>
@endpush

@section('main-content')
<div class="verify-page">

<section class="verify-hero">
    <div class="site-container verify-hero-grid">
        <div>
            <span class="verify-kicker">Certificate Verification</span>

            <h1 class="verify-title">Verify certificate authenticity in seconds</h1>

            <p class="verify-text">
                Enter the certificate number issued by {{ $businessName }} to confirm the student name, course and issue date.
            </p>

            <div class="verify-points">
                <span class="verify-point"><span>✓</span>Quick Verification</span>
                <span class="verify-point"><span>✓</span>Secure Record Check</span>
                <span class="verify-point"><span>✓</span>Instant Result</span>
            </div>
        </div>

        <div class="verify-info-card">
            <h2>How verification works</h2>
            <p>Use the certificate number printed on the document to check its authenticity.</p>

            <div class="verify-steps">
                <div class="verify-step">
                    <span class="verify-step-number">1</span>
                    <div>
                        <strong>Enter certificate number</strong>
                        <span>Type the exact number shown on the certificate.</span>
                    </div>
                </div>

                <div class="verify-step">
                    <span class="verify-step-number">2</span>
                    <div>
                        <strong>Submit for verification</strong>
                        <span>The system checks the institute certificate records.</span>
                    </div>
                </div>

                <div class="verify-step">
                    <span class="verify-step-number">3</span>
                    <div>
                        <strong>View verified details</strong>
                        <span>Student, course and issue date are displayed instantly.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="verify-section">
    <div class="site-container">
        <div class="verify-card">
            <span class="form-kicker">Verify Now</span>
            <h2>Enter certificate number</h2>
            <p>Please enter the complete certificate number exactly as printed on the certificate.</p>

            <form class="verify-form" id="certificateForm">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{ $affiliateId }}">

                <label class="form-label" for="certificateNumber">Certificate number</label>

                <div class="certificate-input-wrap">
                    <svg class="certificate-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 3h14v18H5z"/>
                        <path d="M8 7h8M8 11h8M8 15h5"/>
                    </svg>

                    <input
                        type="text"
                        class="certificate-input"
                        id="certificateNumber"
                        name="certificate_no"
                        placeholder="Example: CERT-2026-001"
                        autocomplete="off"
                        required
                    >
                </div>

                <button type="submit" class="verify-button" id="verifyCertificateButton">
                    Verify Certificate
                </button>

                <div class="verify-message" id="verifyMessage"></div>
            </form>
        </div>
    </div>
</section>

</div>

<div class="certificate-modal" id="certificateModal" aria-hidden="true">
    <div class="certificate-dialog" role="dialog" aria-modal="true" aria-label="Certificate verification result">
        <div class="certificate-modal-header">
            <button type="button" class="certificate-close" id="certificateModalClose" aria-label="Close">×</button>
        </div>

        <div class="certificate-success">
            <div class="certificate-success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            </div>

            <h2>Certificate verified successfully</h2>
            <p>The certificate record was found in the institute database.</p>
        </div>

        <div class="certificate-details">
            <div class="certificate-row">
                <span>Student Name</span>
                <strong id="verifiedStudentName">—</strong>
            </div>

            <div class="certificate-row">
                <span>Course Name</span>
                <strong id="verifiedCourseName">—</strong>
            </div>

            <div class="certificate-row">
                <span>Issue Date</span>
                <strong id="verifiedIssueDate">—</strong>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('certificateForm');
    const button = document.getElementById('verifyCertificateButton');
    const messageBox = document.getElementById('verifyMessage');
    const modal = document.getElementById('certificateModal');
    const modalClose = document.getElementById('certificateModalClose');

    function openModal() {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    modalClose?.addEventListener('click', closeModal);

    modal?.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();

        button.disabled = true;
        button.textContent = 'Verifying...';
        messageBox.className = 'verify-message';
        messageBox.textContent = '';

        try {
            const response = await fetch('{{ url('digitalclass/manage/verify_certificate') }}', {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json().catch(function () {
                return {};
            });

            if (!response.ok || !data.student_name) {
                throw new Error(data.message || 'Certificate record not found.');
            }

            let issueDate = '—';

            if (data.issue_date) {
                const parsedDate = new Date(data.issue_date);

                if (!Number.isNaN(parsedDate.getTime())) {
                    issueDate = parsedDate.toLocaleDateString('en-GB').replace(/\//g, '-');
                } else {
                    issueDate = data.issue_date;
                }
            }

            document.getElementById('verifiedStudentName').textContent = data.student_name || '—';
            document.getElementById('verifiedCourseName').textContent = data.subject || '—';
            document.getElementById('verifiedIssueDate').textContent = issueDate;

            openModal();
        } catch (error) {
            messageBox.className = 'verify-message error';
            messageBox.textContent = error.message || 'Certificate record not found.';
        } finally {
            button.disabled = false;
            button.textContent = 'Verify Certificate';
        }
    });
});
</script>
@endpush
