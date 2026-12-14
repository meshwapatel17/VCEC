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

$pageTitle = !empty($metaDetails->title_faq)
    ? $metaDetails->title_faq
    : 'FAQ | VCEC Computer Institute';

$pageDescription = !empty($metaDetails->description_faq)
    ? $metaDetails->description_faq
    : 'Frequently asked questions about VCEC computer courses, diploma validity, and admissions.';

$faqItems = collect($faq ?? [])->filter(function ($item) {
    return !is_null($item);
})->values();

if ($faqItems->isEmpty()) {
    $faqItems = collect([
        (object) [
            'id' => 'sample-1',
            'question' => 'Which computer course is best for beginners?',
            'answer' => 'For complete beginners, CCC (Course on Computer Concepts) or DCA (Diploma in Computer Applications) is ideal. They cover computer fundamentals, typing (Hindi & English), Windows OS, MS Office (Word, Excel, PowerPoint), and internet basics from scratch.',
        ],
        (object) [
            'id' => 'sample-2',
            'question' => 'Do you provide 1:1 practical lab training on computers?',
            'answer' => 'Yes, absolutely. Every student gets an individual computer workstation with high-speed internet in our modern, air-conditioned computer labs. We emphasize 100% hands-on learning.',
        ],
        (object) [
            'id' => 'sample-3',
            'question' => 'Are VCEC certificates recognized for government and private jobs?',
            'answer' => 'Yes! VCEC certificates and diplomas (including ADCA, DCA, Tally Prime, and CCC) are ISO certified and widely accepted for state and central government examinations, competitive job applications, and private corporate recruitments.',
        ],
        (object) [
            'id' => 'sample-4',
            'question' => 'What is included in the 1-Year ADCA Diploma?',
            'answer' => 'ADCA (Advanced Diploma in Computer Applications) is our flagship 12-month program. It covers Computer Basics, MS Office 365, Advanced Excel & MIS, Financial Accounting with Tally Prime & GST, Desktop Publishing (Photoshop, CorelDraw), HTML, and Cyber Security fundamentals.',
        ],
        (object) [
            'id' => 'sample-5',
            'question' => 'Do you offer practical GST and Tally Prime accounting training?',
            'answer' => 'Yes! Our Tally Prime course includes practical bookkeeping, GST computation, GSTR-1 & GSTR-3B return filing, E-Way bills, TDS deductions, payroll management, and real-company ledger auditing.',
        ],
        (object) [
            'id' => 'sample-6',
            'question' => 'Do you provide job placement and career guidance?',
            'answer' => 'Yes! VCEC provides dedicated career counseling, resume building, mock interviews, and placement assistance for IT, accounting, graphic design, and data entry roles across corporate firms.',
        ],
    ]);
}
@endphp

@section('canonical', url()->current())
@section('title', 'Frequently Asked Questions | VCEC - Vidhyarthi Career Education Center')
@section('description', $pageDescription)

@if(($metaDetails->indexing_faq ?? 0) == 1)
    @section('robots', 'index,follow')
@else
    @section('robots', 'noindex,nofollow')
@endif

@push('styles')
<style>
.faq-page{
    overflow:hidden;
    background:
        radial-gradient(circle at 10% 4%,color-mix(in srgb,var(--primary) 9%,transparent),transparent 24%),
        linear-gradient(180deg,#fff 0%,#f7f9fc 100%);
}
.faq-hero{
    position:relative;
    padding:68px 0 62px;
    overflow:hidden;
    background:
        radial-gradient(circle at 12% 14%,color-mix(in srgb,var(--primary) 18%,transparent),transparent 30%),
        linear-gradient(135deg,#fff 0%,#f5f7fb 100%);
}
.faq-hero:before{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    background-image:radial-gradient(rgba(23,32,51,.08) 1px,transparent 1px);
    background-size:28px 28px;
    mask-image:linear-gradient(to bottom,black,transparent 82%);
}
.faq-hero-grid{
    position:relative;
    display:grid;
    grid-template-columns:1.04fr .96fr;
    align-items:center;
    gap:54px;
}
.faq-kicker{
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
.faq-kicker:before{
    content:"";
    width:8px;
    height:8px;
    border-radius:50%;
    background:var(--primary);
    box-shadow:0 0 0 6px color-mix(in srgb,var(--primary) 12%,transparent);
}
.faq-hero-title{
    margin-top:22px;
    color:var(--heading);
    font-size:clamp(42px,5vw,68px);
    line-height:1.04;
    letter-spacing:-.055em;
}
.faq-hero-text{
    max-width:660px;
    margin-top:20px;
    color:var(--muted);
    font-size:17px;
    line-height:1.8;
}
.faq-hero-actions{
    margin-top:28px;
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}
.faq-points{
    margin-top:30px;
    display:flex;
    flex-wrap:wrap;
    gap:18px;
    color:#475467;
    font-size:13px;
    font-weight:600;
}
.faq-point{
    display:inline-flex;
    align-items:center;
    gap:8px;
}
.faq-point span{
    width:24px;
    height:24px;
    display:grid;
    place-items:center;
    border-radius:50%;
    color:#fff;
    background:var(--primary);
    font-size:12px;
}
.faq-hero-card{
    position:relative;
    min-height:390px;
    padding:34px;
    overflow:hidden;
    border-radius:30px;
    color:#fff;
    background:
        radial-gradient(circle at 90% 8%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 30px 80px color-mix(in srgb,var(--primary) 26%,transparent);
}
.faq-hero-card:after{
    content:"";
    position:absolute;
    right:-70px;
    bottom:-70px;
    width:240px;
    height:240px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}
.faq-hero-card h2{
    position:relative;
    z-index:1;
    color:#fff;
    font-size:31px;
    line-height:1.2;
}
.faq-hero-card p{
    position:relative;
    z-index:1;
    margin-top:13px;
    color:rgba(255,255,255,.82);
    font-size:14px;
    line-height:1.7;
}
.faq-hero-stats{
    position:relative;
    z-index:1;
    margin-top:30px;
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}
.faq-stat{
    padding:18px;
    border:1px solid rgba(255,255,255,.16);
    border-radius:18px;
    background:rgba(255,255,255,.10);
    backdrop-filter:blur(10px);
}
.faq-stat strong{
    display:block;
    color:#fff;
    font-size:24px;
}
.faq-stat span{
    display:block;
    margin-top:7px;
    color:rgba(255,255,255,.78);
    font-size:12px;
}
.faq-section{
    padding:82px 0 92px;
}
.faq-layout{
    display:grid;
    grid-template-columns:minmax(0,.72fr) minmax(0,1.28fr);
    align-items:start;
    gap:42px;
}
.faq-intro{
    position:sticky;
    top:110px;
    padding:32px;
    border:1px solid color-mix(in srgb,var(--primary) 12%,var(--border));
    border-radius:24px;
    background:
        radial-gradient(circle at 100% 0%,color-mix(in srgb,var(--primary) 12%,transparent),transparent 38%),
        #fff;
    box-shadow:0 16px 42px rgba(16,24,40,.08);
}
.section-kicker{
    display:inline-flex;
    align-items:center;
    gap:8px;
    color:var(--primary);
    font-size:12px;
    font-weight:700;
    letter-spacing:.14em;
    text-transform:uppercase;
}
.section-kicker:before{
    content:"";
    width:30px;
    height:3px;
    border-radius:999px;
    background:var(--primary);
}
.faq-intro h2{
    margin-top:14px;
    color:var(--heading);
    font-size:clamp(32px,4vw,46px);
    line-height:1.15;
    letter-spacing:-.045em;
}
.faq-intro p{
    margin-top:14px;
    color:var(--muted);
    font-size:14px;
    line-height:1.75;
}
.faq-support-box{
    margin-top:24px;
    padding:18px;
    border-radius:17px;
    color:#fff;
    background:linear-gradient(135deg,var(--primary),var(--primary-dark));
}
.faq-support-box strong{
    display:block;
    font-size:17px;
}
.faq-support-box span{
    display:block;
    margin-top:7px;
    color:rgba(255,255,255,.80);
    font-size:12px;
    line-height:1.6;
}
.faq-support-box .btn{
    margin-top:15px;
}
.faq-list{
    display:grid;
    gap:14px;
}
.faq-item{
    overflow:hidden;
    border:1px solid color-mix(in srgb,var(--primary) 11%,var(--border));
    border-radius:18px;
    background:
        radial-gradient(circle at 100% 0%,color-mix(in srgb,var(--primary) 8%,transparent),transparent 38%),
        #fff;
    box-shadow:0 10px 28px rgba(16,24,40,.06);
    transition:border-color .2s,box-shadow .2s;
}
.faq-item.active{
    border-color:color-mix(in srgb,var(--primary) 36%,var(--border));
    box-shadow:0 16px 38px rgba(16,24,40,.10);
}
.faq-question{
    width:100%;
    min-height:76px;
    padding:18px 20px;
    border:0;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    color:var(--heading);
    background:transparent;
    cursor:pointer;
    text-align:left;
    font-size:15px;
    font-weight:700;
}
.faq-question-text{
    display:flex;
    align-items:center;
    gap:13px;
}
.faq-number{
    width:36px;
    height:36px;
    flex:0 0 36px;
    display:grid;
    place-items:center;
    border-radius:12px;
    color:var(--primary);
    background:var(--primary-soft);
    font-size:12px;
    font-weight:800;
}
.faq-toggle{
    width:34px;
    height:34px;
    flex:0 0 34px;
    display:grid;
    place-items:center;
    border-radius:11px;
    color:var(--primary);
    background:var(--primary-soft);
    transition:transform .25s;
}
.faq-item.active .faq-toggle{
    transform:rotate(45deg);
}
.faq-answer{
    max-height:0;
    overflow:hidden;
    transition:max-height .3s ease;
}
.faq-answer-inner{
    padding:0 20px 21px 69px;
    color:var(--muted);
    font-size:14px;
    line-height:1.8;
}
.faq-cta-section{
    padding:0 0 36px;
}
.faq-cta-card{
    padding:44px;
    border-radius:28px;
    color:#fff;
    background:
        radial-gradient(circle at 90% 10%,rgba(255,255,255,.20),transparent 28%),
        linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 26px 70px color-mix(in srgb,var(--primary) 28%,transparent);
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:28px;
}
.faq-cta-card h2{
    color:#fff;
    font-size:clamp(28px,4vw,42px);
}
.faq-cta-card p{
    max-width:620px;
    margin-top:10px;
    color:rgba(255,255,255,.80);
}
@media(max-width:1050px){
    .faq-hero-grid,
    .faq-layout{
        grid-template-columns:1fr;
    }
    .faq-hero-card{
        max-width:760px;
        width:100%;
    }
    .faq-intro{
        position:static;
    }
}
@media(max-width:720px){
    .faq-hero{
        padding:52px 0 48px;
    }
    .faq-hero-card{
        min-height:350px;
        padding:26px;
    }
    .faq-section{
        padding:66px 0 74px;
    }
    .faq-question{
        padding:16px;
        font-size:14px;
    }
    .faq-answer-inner{
        padding:0 16px 18px 16px;
    }
    .faq-number{
        display:none;
    }
    .faq-cta-card{
        padding:34px 24px;
        align-items:flex-start;
        flex-direction:column;
    }
}
</style>
@endpush

@section('main-content')
<div class="faq-page">

<section class="faq-hero">
    <div class="site-container faq-hero-grid">
        <div>
            <span class="faq-kicker">Frequently Asked Questions</span>

            <h1 class="faq-hero-title">Quick answers to common student questions</h1>

            <p class="faq-hero-text">
                Find helpful information about courses, admissions, fees, class formats and student support at {{ $businessName }}.
            </p>

            <div class="faq-hero-actions">
                <a href="#faqList" class="btn btn-primary">Browse Questions</a>
                <button type="button" class="btn btn-secondary" data-open-enquiry>Ask Our Team</button>
            </div>

            <div class="faq-points">
                <span class="faq-point"><span>✓</span>Admission Help</span>
                <span class="faq-point"><span>✓</span>Course Guidance</span>
                <span class="faq-point"><span>✓</span>Student Support</span>
            </div>
        </div>

        <div class="faq-hero-card">
            <h2>Need a quick answer?</h2>
            <p>Explore frequently asked questions or connect directly with our team for personalised assistance.</p>

            <div class="faq-hero-stats">
                <div class="faq-stat">
                    <strong>{{ $faqItems->count() }}</strong>
                    <span>Helpful answers</span>
                </div>
                <div class="faq-stat">
                    <strong>1:1</strong>
                    <span>Admission guidance</span>
                </div>
                <div class="faq-stat">
                    <strong>Online</strong>
                    <span>Enquiry support</span>
                </div>
                <div class="faq-stat">
                    <strong>Fast</strong>
                    <span>Response assistance</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="faq-section" id="faqList">
    <div class="site-container faq-layout">
        <aside class="faq-intro">
            <span class="section-kicker">Asked Questions</span>
            <h2>Everything you need to know</h2>
            <p>
                Browse the questions below to understand our admission process, learning options, fees and student services.
            </p>

            <div class="faq-support-box">
                <strong>Still have a question?</strong>
                <span>Send an enquiry and our team will help you with the right information.</span>
                <button type="button" class="btn btn-secondary" data-open-enquiry>Contact Support</button>
            </div>
        </aside>

        <div class="faq-list">
            @foreach($faqItems as $index => $data)
                <article class="faq-item {{ $index === 0 ? 'active' : '' }}">
                    <button
                        type="button"
                        class="faq-question"
                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                    >
                        <span class="faq-question-text">
                            <span class="faq-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $data->question ?? 'Frequently asked question' }}</span>
                        </span>

                        <span class="faq-toggle">+</span>
                    </button>

                    <div class="faq-answer">
                        <div class="faq-answer-inner">
                            {{ $data->answer ?? 'Our team will provide complete information and guidance regarding this question.' }}
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="faq-cta-section">
    <div class="site-container">
        <div class="faq-cta-card">
            <div>
                <h2>Couldn’t find the answer you need?</h2>
                <p>Connect with our team for personalised course, fee and admission guidance.</p>
            </div>

            <button type="button" class="btn btn-secondary" data-open-enquiry>
                Send Your Question
            </button>
        </div>
    </div>
</section>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const faqItems = Array.from(document.querySelectorAll('.faq-item'));

    function closeItem(item) {
        const button = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');

        item.classList.remove('active');
        button.setAttribute('aria-expanded', 'false');
        answer.style.maxHeight = null;
    }

    function openItem(item) {
        const button = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');

        item.classList.add('active');
        button.setAttribute('aria-expanded', 'true');
        answer.style.maxHeight = answer.scrollHeight + 'px';
    }

    faqItems.forEach(function (item, index) {
        const button = item.querySelector('.faq-question');

        if (index === 0) {
            requestAnimationFrame(function () {
                openItem(item);
            });
        }

        button.addEventListener('click', function () {
            const isOpen = item.classList.contains('active');

            faqItems.forEach(function (faqItem) {
                closeItem(faqItem);
            });

            if (!isOpen) {
                openItem(item);
            }
        });
    });

    window.addEventListener('resize', function () {
        const activeItem = document.querySelector('.faq-item.active');

        if (activeItem) {
            const answer = activeItem.querySelector('.faq-answer');
            answer.style.maxHeight = answer.scrollHeight + 'px';
        }
    });
});
</script>
@endpush
