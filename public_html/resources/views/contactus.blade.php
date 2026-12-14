@extends('layouts.master')

@php
try {
    $accountDetails = $account ?? DB::table('app_program_affiliate_account')
        ->orderBy('id', 'asc')
        ->first();
    $affiliateId = $affiliateId ?? ($accountDetails->id ?? 0);
    $socialLinks = DB::table('app_program_affiliate_sitesettings')
        ->where('affiliate_id', $affiliateId)
        ->first();
    $metaDetails = DB::table('app_program_meta_settings')
        ->where('affiliate_id', $affiliateId)
        ->first();
} catch (\Exception $e) {
    $accountDetails = null;
    $affiliateId = 0;
    $socialLinks = null;
    $metaDetails = null;
}
$businessName = 'VCEC';
$contactNumber = $accountDetails->contact ?? '';
$contactEmail = $accountDetails->email ?? '';
$businessAddress = $accountDetails->business_address ?? '';

$pageDescription = !empty($metaDetails->description_contact ?? $metaDetails->description_home ?? null)
    ? ($metaDetails->description_contact ?? $metaDetails->description_home)
    : 'Contact VCEC (Vidhyarthi Career Education Center) for computer course admissions, fees and modern lab training.';
@endphp

@section('canonical', url()->current())
@section('title', 'Contact Us | VCEC - Vidhyarthi Career Education Center')
@section('description', $pageDescription)

@if(($metaDetails->indexing_home ?? 0) == 1)
    @section('robots', 'index,follow')
@else
    @section('robots', 'noindex,nofollow')
@endif

@push('styles')
<style>
.contact-page{
    overflow:hidden;
    background:#f8fafc;
}

/* Hero */
.contact-hero{
    position:relative;
    padding:54px 0;
    border-bottom:1px solid #edf0f5;
    background:
        radial-gradient(circle at 8% 8%,color-mix(in srgb,var(--primary) 10%,transparent),transparent 27%),
        linear-gradient(135deg,#fff 0%,#f8f9fc 100%);
}
.contact-hero:before{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    opacity:.5;
    background-image:radial-gradient(rgba(24,34,53,.08) 1px,transparent 1px);
    background-size:28px 28px;
    mask-image:linear-gradient(to bottom,#000,transparent 88%);
}
.contact-hero-grid{
    position:relative;
    display:grid;
    grid-template-columns:minmax(0,1.05fr) minmax(420px,.95fr);
    align-items:center;
    gap:40px;
}
.contact-kicker{
    display:inline-flex;
    align-items:center;
    gap:9px;
    padding:8px 13px;
    border:1px solid color-mix(in srgb,var(--primary) 22%,#fff);
    border-radius:999px;
    color:var(--primary);
    background:var(--primary-soft);
    font-size:12px;
    font-weight:800;
    letter-spacing:.12em;
    text-transform:uppercase;
}
.contact-kicker:before{
    content:"";
    width:8px;
    height:8px;
    border-radius:50%;
    background:var(--primary);
    box-shadow:0 0 0 6px color-mix(in srgb,var(--primary) 12%,transparent);
}
.contact-hero h1{
    max-width:760px;
    margin:20px 0 0;
    color:var(--heading);
    font-size:clamp(44px,5vw,70px);
    line-height:1.03;
    letter-spacing:-.055em;
}
.contact-hero-text{
    max-width:760px;
    margin:20px 0 0;
    color:var(--muted);
    font-size:16px;
    line-height:1.75;
}
.contact-hero-actions{
    margin-top:26px;
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}
.contact-points{
    margin-top:25px;
    display:flex;
    flex-wrap:wrap;
    gap:18px;
}
.contact-point{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:#344054;
    font-size:13px;
    font-weight:700;
}
.contact-point i{
    width:26px;
    height:26px;
    display:grid;
    place-items:center;
    border-radius:50%;
    color:#fff;
    background:var(--primary);
    font-style:normal;
}

/* Hero contact card */
.contact-summary{
    position:relative;
    padding:28px;
    border-radius:26px;
    color:#fff;
    overflow:hidden;
    background:
        radial-gradient(circle at 100% 100%,rgba(255,255,255,.12),transparent 35%),
        linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 24px 56px color-mix(in srgb,var(--primary) 22%,transparent);
}
.contact-summary h2{
    margin:0;
    color:#fff;
    font-size:30px;
    line-height:1.2;
}
.contact-summary>p{
    margin:10px 0 0;
    color:rgba(255,255,255,.82);
    font-size:14px;
    line-height:1.65;
}
.summary-list{
    margin-top:24px;
    display:grid;
    gap:12px;
}
.summary-item{
    min-height:74px;
    padding:14px 16px;
    display:flex;
    align-items:center;
    gap:14px;
    border:1px solid rgba(255,255,255,.18);
    border-radius:16px;
    background:rgba(255,255,255,.10);
    backdrop-filter:blur(8px);
}
.summary-icon{
    width:44px;
    height:44px;
    flex:0 0 44px;
    display:grid;
    place-items:center;
    border-radius:14px;
    background:rgba(255,255,255,.14);
}
.summary-icon svg{
    width:21px;
    height:21px;
}
.summary-copy{
    min-width:0;
}
.summary-copy strong{
    display:block;
    color:#fff;
    font-size:13px;
}
.summary-copy span,
.summary-copy a{
    display:block;
    margin-top:4px;
    color:rgba(255,255,255,.83);
    font-size:12px;
    line-height:1.55;
    overflow-wrap:anywhere;
}

/* Contact cards */
.contact-info-section{
    padding:58px 0 20px;
}
.contact-info-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:20px;
}
.contact-info-card{
    min-height:196px;
    padding:26px;
    border:1px solid color-mix(in srgb,var(--primary) 12%,var(--border));
    border-radius:22px;
    background:
        radial-gradient(circle at 100% 0%,color-mix(in srgb,var(--primary) 11%,transparent),transparent 38%),
        #fff;
    box-shadow:0 12px 32px rgba(16,24,40,.07);
}
.contact-info-icon{
    width:52px;
    height:52px;
    display:grid;
    place-items:center;
    border-radius:16px;
    color:#fff;
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 10px 22px color-mix(in srgb,var(--primary) 22%,transparent);
}
.contact-info-icon svg{
    width:24px;
    height:24px;
}
.contact-info-card h3{
    margin:20px 0 0;
    color:var(--heading);
    font-size:21px;
}
.contact-info-card p,
.contact-info-card a{
    display:block;
    margin:8px 0 0;
    color:var(--muted);
    font-size:14px;
    line-height:1.65;
    overflow-wrap:anywhere;
}

/* Social Media Section */
.social-media-section {
    padding: 30px 0 30px;
}
.social-media-header {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 30px;
}
.social-media-header h2 {
    color: var(--heading);
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 8px;
}
.social-media-header p {
    color: var(--muted);
    font-size: 14px;
}
.social-media-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}
.social-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    border-radius: 18px;
    border: 1px solid var(--border);
    background: #fff;
    box-shadow: 0 10px 25px rgba(16,24,40,.05);
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.social-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 36px rgba(16,24,40,.09);
}
.social-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    color: #fff;
    font-size: 18px;
}
.social-icon.facebook { background: #1877f2; }
.social-icon.instagram { background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); }
.social-icon.twitter { background: #1da1f2; }
.social-icon.youtube { background: #ff0000; }
.social-icon.linkedin { background: #0a66c2; }
.social-icon.whatsapp { background: #25d366; }

.social-copy strong {
    display: block;
    color: var(--heading);
    font-size: 15px;
}
.social-copy span {
    display: block;
    margin-top: 2px;
    color: var(--muted);
    font-size: 12px;
}

/* Form area */
.contact-form-section{
    padding:20px 0 76px;
}
.contact-form-grid{
    display:grid;
    grid-template-columns:minmax(330px,.82fr) minmax(0,1.18fr);
    gap:28px;
    align-items:stretch;
}
.contact-photo{
    position:relative;
    min-height:590px;
    overflow:hidden;
    border-radius:26px;
    background:#dfe5ec;
    box-shadow:0 18px 44px rgba(16,24,40,.11);
}
.contact-photo img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.contact-photo:after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,transparent 38%,rgba(8,15,27,.80));
}
.contact-photo-copy{
    position:absolute;
    left:28px;
    right:28px;
    bottom:28px;
    z-index:2;
    color:#fff;
}
.contact-photo-copy small{
    display:inline-flex;
    padding:7px 11px;
    border:1px solid rgba(255,255,255,.20);
    border-radius:999px;
    background:rgba(255,255,255,.10);
    backdrop-filter:blur(8px);
    font-weight:800;
    letter-spacing:.1em;
    text-transform:uppercase;
}
.contact-photo-copy h2{
    margin:14px 0 0;
    color:#fff;
    font-size:31px;
    line-height:1.2;
}
.contact-photo-copy p{
    margin:10px 0 0;
    color:rgba(255,255,255,.82);
    font-size:14px;
    line-height:1.7;
}
.contact-form-card{
    padding:34px;
    border:1px solid color-mix(in srgb,var(--primary) 11%,var(--border));
    border-radius:26px;
    background:#fff;
    box-shadow:0 16px 42px rgba(16,24,40,.08);
}
.form-kicker{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:var(--primary);
    font-size:12px;
    font-weight:800;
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
.contact-form-card h2{
    margin:14px 0 0;
    color:var(--heading);
    font-size:clamp(34px,4vw,48px);
    line-height:1.12;
    letter-spacing:-.045em;
}
.contact-form-card>p{
    margin:10px 0 0;
    color:var(--muted);
    font-size:14px;
    line-height:1.7;
}
.contact-form{
    margin-top:24px;
}
.form-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:15px;
}
.form-group{
    display:flex;
    flex-direction:column;
    gap:7px;
}
.form-group.full{
    grid-column:1/-1;
}
.form-group label{
    color:#344054;
    font-size:13px;
    font-weight:700;
}
.contact-input{
    width:100%;
    min-height:50px;
    padding:0 14px;
    border:1px solid var(--border);
    border-radius:13px;
    outline:none;
    color:var(--heading);
    background:#fff;
    font:inherit;
    font-size:14px;
    transition:.2s;
}
textarea.contact-input{
    min-height:126px;
    padding-top:13px;
    resize:vertical;
}
.contact-input:focus{
    border-color:var(--primary);
    box-shadow:0 0 0 4px var(--primary-soft);
}
.form-actions{
    margin-top:18px;
    display:flex;
    flex-wrap:wrap;
    gap:11px;
}
.contact-submit,
.contact-reset{
    min-height:48px;
    padding:0 21px;
    border-radius:13px;
    font-size:14px;
    font-weight:800;
    cursor:pointer;
}
.contact-submit{
    border:0;
    color:#fff;
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 11px 23px color-mix(in srgb,var(--primary) 24%,transparent);
}
.contact-reset{
    border:1px solid var(--border);
    color:var(--heading);
    background:#fff;
}
.contact-submit:disabled{
    opacity:.7;
    cursor:not-allowed;
}
.contact-message{
    display:none;
    margin-top:14px;
    padding:12px 14px;
    border-radius:12px;
    font-size:13px;
    font-weight:700;
}
.contact-message.success{
    display:block;
    color:#126a45;
    background:#e9f8f1;
    border:1px solid #bdebd5;
}
.contact-message.error{
    display:block;
    color:#a52a2a;
    background:#fff0f0;
    border:1px solid #f3c8c8;
}

@media(max-width:1100px){
    .contact-hero-grid,
    .contact-form-grid{
        grid-template-columns:1fr;
    }
    .contact-summary,
    .contact-photo{
        max-width:760px;
        width:100%;
    }
    .contact-photo{
        min-height:470px;
    }
    .social-media-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media(max-width:800px){
    .contact-info-grid{
        grid-template-columns:1fr;
    }
}
@media(max-width:680px){
    .contact-hero{
        padding:42px 0;
    }
    .contact-hero h1{
        font-size:42px;
    }
    .contact-summary{
        padding:23px;
    }
    .contact-info-section{
        padding-top:42px;
    }
    .contact-form-section{
        padding-bottom:58px;
    }
    .contact-photo{
        min-height:390px;
    }
    .contact-form-card{
        padding:26px 20px;
    }
    .form-grid{
        grid-template-columns:1fr;
    }
    .social-media-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

@section('main-content')
<div class="contact-page">

<section class="contact-hero">
    <div class="site-container contact-hero-grid">
        <div>
            <span class="contact-kicker">Contact Our Institute</span>

            <h1>Let’s help you choose the right learning path</h1>

            <p class="contact-hero-text">
                Contact {{ $businessName }} for course details, admission guidance, fees,
                class schedules and complete student support.
            </p>

            <div class="contact-hero-actions">
                <a href="#enquiryFormSection" class="btn btn-primary">Send an Enquiry</a>

                @if(!empty($contactNumber))
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactNumber) }}" class="btn btn-secondary">
                        Call Our Team
                    </a>
                @endif
            </div>

            <div class="contact-points">
                <span class="contact-point"><i>✓</i>Admission Guidance</span>
                <span class="contact-point"><i>✓</i>Course Information</span>
                <span class="contact-point"><i>✓</i>Student Support</span>
            </div>
        </div>

        <aside class="contact-summary">
            <h2>We are ready to assist you</h2>
            <p>Reach our team by phone, email or visit the institute for personalised guidance.</p>

            <div class="summary-list">
                <div class="summary-item">
                    <span class="summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/>
                        </svg>
                    </span>
                    <div class="summary-copy">
                        <strong>Phone</strong>
                        @if($contactNumber)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactNumber) }}">{{ $contactNumber }}</a>
                        @else
                            <span>Contact number will be updated soon.</span>
                        @endif
                    </div>
                </div>

                <div class="summary-item">
                    <span class="summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </span>
                    <div class="summary-copy">
                        <strong>Email</strong>
                        @if($contactEmail)
                            <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                        @else
                            <span>Email address will be updated soon.</span>
                        @endif
                    </div>
                </div>

                <div class="summary-item">
                    <span class="summary-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                    <div class="summary-copy">
                        <strong>Institute Address</strong>
                        <span>{{ $businessAddress ?: 'Institute address will be updated soon.' }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</section>

<section class="contact-info-section">
    <div class="site-container contact-info-grid">
        <article class="contact-info-card">
            <div class="contact-info-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/>
                </svg>
            </div>
            <h3>Call Us</h3>
            @if($contactNumber)
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactNumber) }}">{{ $contactNumber }}</a>
            @else
                <p>Contact number will be updated soon.</p>
            @endif
        </article>

        <article class="contact-info-card">
            <div class="contact-info-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="m3 7 9 6 9-6"/>
                </svg>
            </div>
            <h3>Email Us</h3>
            @if($contactEmail)
                <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
            @else
                <p>Email address will be updated soon.</p>
            @endif
        </article>

        <article class="contact-info-card">
            <div class="contact-info-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <h3>Visit Us</h3>
            <p>{{ $businessAddress ?: 'Institute address will be updated soon.' }}</p>
        </article>
    </div>
</section>

<!-- Social Media Section Added Here -->
<section class="social-media-section">
    <div class="site-container">
        <div class="social-media-header">
            <h2>Connect with us online</h2>
            <p>Follow our social media channels for daily updates, announcements, and student activities.</p>
        </div>

        <div class="social-media-grid">
            @if(!empty($socialLinks->facebook_link))
                <a href="{{ $socialLinks->facebook_link }}" target="_blank" rel="noopener" class="social-card">
                    <div class="social-icon facebook">f</div>
                    <div class="social-copy">
                        <strong>Facebook</strong>
                        <span>Like our page</span>
                    </div>
                </a>
            @else
                <div class="social-card" style="opacity: 0.6; cursor: default;">
                    <div class="social-icon facebook">f</div>
                    <div class="social-copy">
                        <strong>Facebook</strong>
                        <span>Coming soon</span>
                    </div>
                </div>
            @endif

            @if(!empty($socialLinks->insta_link))
                <a href="{{ $socialLinks->insta_link }}" target="_blank" rel="noopener" class="social-card">
                    <div class="social-icon instagram">in</div>
                    <div class="social-copy">
                        <strong>Instagram</strong>
                        <span>Follow our stories</span>
                    </div>
                </a>
            @else
                <div class="social-card" style="opacity: 0.6; cursor: default;">
                    <div class="social-icon instagram">in</div>
                    <div class="social-copy">
                        <strong>Instagram</strong>
                        <span>Coming soon</span>
                    </div>
                </div>
            @endif

            @if(!empty($socialLinks->youtube_link))
                <a href="{{ $socialLinks->youtube_link }}" target="_blank" rel="noopener" class="social-card">
                    <div class="social-icon youtube">yt</div>
                    <div class="social-copy">
                        <strong>YouTube</strong>
                        <span>Watch tutorials</span>
                    </div>
                </a>
            @else
                <div class="social-card" style="opacity: 0.6; cursor: default;">
                    <div class="social-icon youtube">yt</div>
                    <div class="social-copy">
                        <strong>YouTube</strong>
                        <span>Coming soon</span>
                    </div>
                </div>
            @endif

        
        </div>
    </div>
</section>

<section class="contact-form-section" id="enquiryFormSection">
    <div class="site-container contact-form-grid">
        <div class="contact-photo">
            <img
                src="{{ asset('assets/images/Contact_image.png') }}"
                alt="Contact {{ $businessName }}"
            >

            <div class="contact-photo-copy">
                <small>We Are Here to Help</small>
                <h2>Have a question about courses or admissions?</h2>
                <p>Send your enquiry and our team will contact you with the information you need.</p>
            </div>
        </div>

        <div class="contact-form-card">
            <span class="form-kicker">Get in Touch</span>
            <h2>Send us your enquiry</h2>
            <p>Complete the form and our team will respond as soon as possible.</p>

            <form class="contact-form" id="enquiryForm">
                @csrf
                <input type="hidden" name="affiliate_id" value="{{ $affiliateId }}">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="enquiryName">Full name</label>
                        <input class="contact-input" id="enquiryName" type="text" name="name" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="enquiryEmail">Email address</label>
                        <input class="contact-input" id="enquiryEmail" type="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="enquiryPhone">Phone number</label>
                        <input class="contact-input" id="enquiryPhone" type="tel" name="phone" maxlength="15" inputmode="numeric" placeholder="Enter phone number" required>
                    </div>

                    <div class="form-group">
                        <label for="enquirySubject">Subject</label>
                        <input class="contact-input" id="enquirySubject" type="text" name="subject" placeholder="How can we help?" required>
                    </div>

                    <div class="form-group full">
                        <label for="enquiryMessage">Message</label>
                        <textarea class="contact-input" id="enquiryMessage" name="message" placeholder="Write your message"></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="contact-submit" id="contactSubmitButton">
                        Submit Enquiry
                    </button>
                    <button type="reset" class="contact-reset">Reset</button>
                </div>

                <div class="contact-message" id="contactMessageBox"></div>
            </form>
        </div>
    </div>
</section>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('enquiryForm');
    const submitButton = document.getElementById('contactSubmitButton');
    const messageBox = document.getElementById('contactMessageBox');
    const phoneInput = document.getElementById('enquiryPhone');

    phoneInput?.addEventListener('input', function () {
        phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 15);
    });

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();

        submitButton.disabled = true;
        submitButton.textContent = 'Submitting...';
        messageBox.className = 'contact-message';
        messageBox.textContent = '';

        try {
            const response = await fetch('{{ url('digitalclass/manage/sendnqury') }}', {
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

            if (!response.ok) {
                throw new Error(data.message || 'Unable to submit enquiry.');
            }

            messageBox.className = 'contact-message success';
            messageBox.textContent = data.message || 'Your enquiry has been submitted successfully.';
            form.reset();
        } catch (error) {
            messageBox.className = 'contact-message error';
            messageBox.textContent = error.message || 'Something went wrong. Please try again.';
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Submit Enquiry';
        }
    });
});
</script>
@endpush