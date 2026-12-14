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

$pageTitle = !empty($metaDetails->title_about)
    ? $metaDetails->title_about
    : 'About Us | VCEC Computer Institute';

$pageDescription = !empty($metaDetails->description_about)
    ? $metaDetails->description_about
    : 'Learn more about VCEC (Vidhyarthi Career Education Center), our ISO certified computer training institute, modern labs, and experienced faculty.';

$sample = function ($value, $fallback) {
    if (is_null($value)) {
        return $fallback;
    }

    if (is_string($value) && trim($value) === '') {
        return $fallback;
    }

    return $value;
};

$aboutHeading = 'Empowering Students with Practical Computer & IT Skills';
$aboutShortDescription = 'Vidhyarthi Career Education Center (VCEC) is an ISO certified computer institute offering job-oriented diplomas, practical lab training, and professional technical education.';
$aboutLongDescription = 'At VCEC, we bridge the gap between classroom theory and industry requirements. Our computer training programs range from essential digital literacy and office automation to specialized courses like ADCA, DCA, Tally Prime with GST, Full Stack Web Development, Python Programming, and Graphic Design. With dedicated 1:1 computer workstations, experienced faculty, and rigorous project evaluations, we equip students to excel in professional careers.';
$aboutHighlight = 'Learn Skills Today. Lead the Digital Future Tomorrow.';
$aboutImage = 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1000&q=80';

$studentCount = '2500+';
$branchCount = '1';
$courseCount = '12+';

$sec2Tag = 'Who We Are';
$sec2Heading = 'VCEC Computer Institute - Center of Technical Excellence & Digital Skills';
$sec2Desc = 'We believe in practical, hands-on learning. Every student at VCEC gets an individual computer with high-speed internet, real-world assignments, and continuous mentor guidance. Our certificates are widely recognized across corporate offices, IT companies, and government job applications.';
$sec2Quote = 'Empowering digital careers through quality computer education.';
$sec2Image = 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1000&q=80';

$point1 = '1:1 Computer workstation for every student in modern AC labs';
$point2 = 'Practical accounting on Tally Prime with real GST data';
$point3 = 'Full stack web development & modern Python coding labs';
$point4 = 'ISO certified diploma & 100% placement assistance';

$teachers = collect($teacher ?? [])->filter(function ($item) {
    return !is_null($item);
})->values();

if ($teachers->isEmpty()) {
    $teachers = collect([
        (object) [
            'name' => 'Aarav Sharma',
            'subject' => 'Computer Applications',
            'overview' => 'Experienced trainer focused on practical computer education.',
            'picture' => 'https://partner.digitalclassworld.com/storage/teacher/64620f13a5c75.png',
        ],
        (object) [
            'name' => 'Neha Verma',
            'subject' => 'Digital Marketing',
            'overview' => 'Industry-focused mentor with expertise in digital strategy.',
            'picture' => 'https://partner.digitalclassworld.com/storage/teacher/64620f13a5c75.png',
        ],
        (object) [
            'name' => 'Rohan Mehta',
            'subject' => 'Graphic Design',
            'overview' => 'Creative professional helping students build strong design portfolios.',
            'picture' => 'https://partner.digitalclassworld.com/storage/teacher/64620f13a5c75.png',
        ],
        (object) [
            'name' => 'Sara Khan',
            'subject' => 'English Communication',
            'overview' => 'Communication trainer focused on confidence and professional skills.',
            'picture' => 'https://partner.digitalclassworld.com/storage/teacher/64620f13a5c75.png',
        ],
    ]);
}
@endphp

@section('canonical', url()->current())
@section('title', 'About Us | VCEC - Vidhyarthi Career Education Center')
@section('description', 'Learn more about VCEC (Vidhyarthi Career Education Center), our mission, values, expert faculties, and commitment to student career excellence.')

@if(($metaDetails->indexing_about ?? 0) == 1)
    @section('robots', 'index,follow')
@else
    @section('robots', 'noindex,nofollow')
@endif

@push('styles')
<style>
    .about-page {
        overflow: hidden;
        background:
            radial-gradient(circle at 10% 4%, color-mix(in srgb, var(--primary) 9%, transparent), transparent 24%),
            linear-gradient(180deg, #ffffff 0%, #f7f9fc 100%);
    }

    .about-hero {
        position: relative;
        padding: 78px 0 72px;
        overflow: hidden;
        background:
            radial-gradient(circle at 12% 10%, color-mix(in srgb, var(--primary) 18%, transparent), transparent 30%),
            linear-gradient(135deg, #ffffff 0%, #f5f7fb 100%);
    }

    .about-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background-image: radial-gradient(rgba(23,32,51,.08) 1px, transparent 1px);
        background-size: 28px 28px;
        mask-image: linear-gradient(to bottom, black, transparent 78%);
    }

    .about-hero-grid {
        position: relative;
        display: grid;
        grid-template-columns: 1.04fr .96fr;
        align-items: center;
        gap: 60px;
    }

    .about-kicker {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 8px 13px;
        border: 1px solid color-mix(in srgb, var(--primary) 24%, #ffffff);
        border-radius: 999px;
        color: var(--primary);
        background: var(--primary-soft);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .about-kicker-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary);
        box-shadow: 0 0 0 6px color-mix(in srgb, var(--primary) 12%, transparent);
    }

    .about-hero-title {
        margin-top: 22px;
        color: var(--heading);
        font-size: clamp(42px, 5vw, 68px);
        line-height: 1.04;
        letter-spacing: -.055em;
    }

    .about-hero-text {
        max-width: 650px;
        margin-top: 20px;
        color: var(--muted);
        font-size: 17px;
        line-height: 1.8;
    }

    .about-actions {
        margin-top: 28px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .about-trust-list {
        margin-top: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        color: #475467;
        font-size: 13px;
        font-weight: 600;
    }

    .about-trust-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .about-trust-item span {
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #ffffff;
        background: var(--primary);
        font-size: 12px;
    }

    .about-visual {
        position: relative;
        min-height: 520px;
    }

    .about-main-image {
        position: absolute;
        inset: 0 30px 0 0;
        width: calc(100% - 30px);
        height: 100%;
        object-fit: cover;
        border-radius: 30px;
        box-shadow: 0 30px 80px rgba(16,24,40,.16);
    }

    .about-highlight-card {
        position: absolute;
        right: 0;
        bottom: 34px;
        width: 240px;
        padding: 22px;
        border-radius: 22px;
        color: #ffffff;
        background:
            radial-gradient(circle at 90% 10%, rgba(255,255,255,.18), transparent 28%),
            linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow: 0 20px 50px color-mix(in srgb, var(--primary) 28%, transparent);
    }

    .about-highlight-card strong {
        display: block;
        font-size: 22px;
        line-height: 1.25;
    }

    .about-highlight-card span {
        display: block;
        margin-top: 8px;
        color: rgba(255,255,255,.82);
        font-size: 12px;
    }

    .about-content-section {
        padding: 92px 0;
    }

    .about-content-grid {
        display: grid;
        grid-template-columns: .94fr 1.06fr;
        align-items: center;
        gap: 66px;
    }

    .about-content-image {
        width: 100%;
        min-height: 520px;
        object-fit: cover;
        border-radius: 30px;
        box-shadow: var(--shadow-md);
    }

    .section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--primary);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .section-kicker::before {
        content: "";
        width: 30px;
        height: 3px;
        border-radius: 999px;
        background: var(--primary);
    }

    .section-title {
        margin-top: 15px;
        color: var(--heading);
        font-size: clamp(34px, 4vw, 52px);
        line-height: 1.12;
        letter-spacing: -.045em;
    }

    .section-description {
        margin-top: 20px;
        color: var(--muted);
        font-size: 16px;
        line-height: 1.85;
    }

    .about-quote {
        margin-top: 24px;
        padding: 20px 22px;
        border-left: 4px solid var(--primary);
        border-radius: 0 16px 16px 0;
        color: var(--heading);
        background: var(--primary-soft);
        font-size: 16px;
        font-weight: 700;
    }

    .about-points {
        margin-top: 28px;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .about-point {
        min-height: 64px;
        padding: 14px;
        display: flex;
        align-items: center;
        gap: 11px;
        border: 1px solid color-mix(in srgb, var(--primary) 12%, var(--border));
        border-radius: 16px;
        background:
            radial-gradient(circle at 100% 0%, color-mix(in srgb, var(--primary) 10%, transparent), transparent 38%),
            linear-gradient(145deg, #ffffff, color-mix(in srgb, var(--primary) 3%, #ffffff));
        box-shadow: var(--shadow-sm);
        color: #344054;
        font-size: 13px;
        font-weight: 600;
    }

    .about-point-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        color: #ffffff;
        background: var(--primary);
    }

    .stats-section {
        padding: 0 0 92px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .stat-card {
        position: relative;
        min-height: 190px;
        padding: 28px;
        overflow: hidden;
        border: 1px solid color-mix(in srgb, var(--primary) 12%, var(--border));
        border-radius: 22px;
        background:
            radial-gradient(circle at 100% 0%, color-mix(in srgb, var(--primary) 14%, transparent), transparent 42%),
            linear-gradient(145deg, #ffffff, color-mix(in srgb, var(--primary) 4%, #ffffff));
        box-shadow: 0 14px 38px rgba(16,24,40,.08);
    }

    .stat-icon {
        width: 54px;
        height: 54px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        color: #ffffff;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow: 0 12px 26px color-mix(in srgb, var(--primary) 24%, transparent);
    }

    .stat-icon svg {
        width: 25px;
        height: 25px;
    }

    .stat-value {
        margin-top: 22px;
        color: var(--heading);
        font-size: 38px;
        font-weight: 700;
        line-height: 1;
    }

    .stat-label {
        margin-top: 9px;
        color: var(--muted);
        font-size: 14px;
        font-weight: 600;
    }

    .teachers-section {
        padding: 92px 0;
        background:
            linear-gradient(
                135deg,
                color-mix(in srgb, var(--primary) 5%, #ffffff),
                #ffffff 50%,
                color-mix(in srgb, var(--primary) 4%, #f7f8fb)
            );
    }

    .section-heading {
        max-width: 720px;
        margin: 0 auto 44px;
        text-align: center;
    }

    .section-heading .section-kicker {
        justify-content: center;
    }

    .section-heading .section-kicker::before,
    .section-heading .section-kicker::after {
        content: "";
        width: 26px;
        height: 3px;
        border-radius: 999px;
        background: var(--primary);
    }

    .section-heading .section-title {
        margin-top: 14px;
    }

    .section-heading p {
        margin-top: 14px;
        color: var(--muted);
        font-size: 15px;
    }

    .teacher-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        align-items: stretch;
        gap: 22px;
    }

    .teacher-card {
        min-height: 100%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        border: 1px solid color-mix(in srgb, var(--primary) 12%, var(--border));
        border-radius: 22px;
        background:
            radial-gradient(circle at 100% 0%, color-mix(in srgb, var(--primary) 12%, transparent), transparent 38%),
            linear-gradient(145deg, #ffffff, color-mix(in srgb, var(--primary) 4%, #ffffff));
        box-shadow: 0 14px 38px rgba(16,24,40,.08);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .teacher-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 24px 54px rgba(16,24,40,.13);
    }

    .teacher-image-wrap {
        position: relative;
        height: 440px;
        overflow: hidden;
        background: #eef1f6;
    }

    .teacher-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .45s ease;
    }

    .teacher-card:hover .teacher-image {
        transform: scale(1.04);
    }

    .teacher-content {
        flex: 1;
        padding: 22px;
    }

    .teacher-name {
        color: var(--heading);
        font-size: 20px;
    }

    .teacher-subject {
        display: inline-flex;
        margin-top: 8px;
        padding: 6px 10px;
        border-radius: 999px;
        color: var(--primary);
        background: var(--primary-soft);
        font-size: 11px;
        font-weight: 700;
    }

    .teacher-overview {
        margin-top: 13px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .about-cta-section {
        padding: 0 0 36px;
    }

    .about-cta-card {
        padding: 46px;
        border-radius: 28px;
        color: #ffffff;
        background:
            radial-gradient(circle at 90% 10%, rgba(255,255,255,.20), transparent 28%),
            linear-gradient(135deg, var(--primary), var(--primary-dark));
        box-shadow: 0 26px 70px color-mix(in srgb, var(--primary) 28%, transparent);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
    }

    .about-cta-card h2 {
        color: #ffffff;
        font-size: clamp(28px, 4vw, 42px);
    }

    .about-cta-card p {
        max-width: 620px;
        margin-top: 10px;
        color: rgba(255,255,255,.80);
    }

    @media (max-width: 1050px) {
        .about-hero-grid,
        .about-content-grid {
            grid-template-columns: 1fr;
        }

        .about-visual {
            max-width: 760px;
            width: 100%;
        }

        .teacher-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .about-hero {
            padding: 56px 0 52px;
        }

        .about-visual {
            min-height: 410px;
        }

        .about-main-image {
            inset: 0;
            width: 100%;
        }

        .about-highlight-card {
            right: 12px;
            bottom: 12px;
            width: 210px;
        }

        .about-content-section,
        .teachers-section {
            padding: 68px 0;
        }

        .about-content-image {
            min-height: 390px;
        }

        .about-points {
            grid-template-columns: 1fr;
        }

        .stats-grid,
        .teacher-grid {
            grid-template-columns: 1fr;
        }

        .about-cta-card {
            padding: 34px 24px;
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('main-content')
<div class="about-page">

    <section class="about-hero">
        <div class="site-container about-hero-grid">
            <div>
                <!-- DEBUG INFO -->
                <div style="background:#fff; border:2px solid red; padding:10px; margin-bottom:20px; font-size:12px;">
                    <strong>DEBUG INFO:</strong><br>
                    Affiliate ID: {{ $about->affiliate_id ?? 'NULL' }}<br>
                    Heading: {{ $about->sec2_heading ?? 'NULL' }}
                </div>
                <div class="about-kicker">
                    <span class="about-kicker-dot"></span>
                    About Our Institute
                </div>

                <h1 class="about-hero-title">{{ $aboutHeading }}</h1>

                <p class="about-hero-text">{{ $aboutShortDescription }}</p>

                <div class="about-actions">
                    <button type="button" class="btn btn-primary" data-open-enquiry>
                        Talk to Our Team
                    </button>
                    <a href="{{ url('course') }}" class="btn btn-secondary">
                        Explore Courses
                    </a>
                </div>

                <div class="about-trust-list">
                    <div class="about-trust-item">
                        <span>✓</span>
                        Experienced Faculty
                    </div>
                    <div class="about-trust-item">
                        <span>✓</span>
                        Practical Education
                    </div>
                    <div class="about-trust-item">
                        <span>✓</span>
                        Student Support
                    </div>
                </div>
            </div>

            <div class="about-visual">
                <img class="about-main-image" src="{{ $aboutImage }}" alt="About our institute">

                <div class="about-highlight-card">
                    <strong>{{ $aboutHighlight }}</strong>
                    <span>Supporting students with practical learning and meaningful guidance.</span>
                </div>
            </div>
        </div>
    </section>

    <section class="about-content-section">
        <div class="site-container about-content-grid">
            <div>
                <img class="about-content-image" src="{{ $sec2Image }}" alt="{{ $sec2Heading }}">
            </div>

            <div>
                <span class="section-kicker">{{ $sec2Tag }}</span>
                <h2 class="section-title">{{ $sec2Heading }}</h2>

                <p class="section-description">{{ $sec2Desc }}</p>

                @if(!empty($sec2Quote))
                <div class="about-quote">{{ $sec2Quote }}</div>
                @endif

                <div class="about-points">
                    @if(!empty($point1))
                    <div class="about-point">
                        <span class="about-point-icon">✓</span>
                        {{ $point1 }}
                    </div>
                    @endif
                    @if(!empty($point2))
                    <div class="about-point">
                        <span class="about-point-icon">✓</span>
                        {{ $point2 }}
                    </div>
                    @endif
                    @if(!empty($point3))
                    <div class="about-point">
                        <span class="about-point-icon">✓</span>
                        {{ $point3 }}
                    </div>
                    @endif
                    @if(!empty($point4))
                    <div class="about-point">
                        <span class="about-point-icon">✓</span>
                        {{ $point4 }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="site-container stats-grid">
            <article class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m3 10 9-5 9 5-9 5-9-5z"/>
                        <path d="M7 12v5c3 2 7 2 10 0v-5"/>
                    </svg>
                </div>
                <div class="stat-value">{{ $studentCount }}+</div>
                <div class="stat-label">Students trained</div>
            </article>

            <a href="{{ url('course') }}" class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5z"/>
                        <path d="M4 5.5v16"/>
                    </svg>
                </div>
                <div class="stat-value">{{ $courseCount }}</div>
                <div class="stat-label">Professional courses</div>
            </a>

            <article class="stat-card">
                <div class="stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 21h18"/>
                        <path d="M5 21V8l7-4 7 4v13"/>
                        <path d="M9 21v-6h6v6"/>
                    </svg>
                </div>
                <div class="stat-value">{{ $branchCount }}+</div>
                <div class="stat-label">Institute branches</div>
            </article>
        </div>
    </section>

    <section class="teachers-section">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Our Faculty</span>
                <h2 class="section-title">Meet the mentors behind student success</h2>
                <p>Learn from experienced teachers who combine subject knowledge with practical guidance.</p>
            </div>

            <div class="teacher-grid">
                @foreach($teachers as $data)
                    <article class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img
                                class="teacher-image"
                                src="{{ !empty($data->picture) ? $data->picture : 'https://partner.digitalclassworld.com/storage/teacher/64620f13a5c75.png' }}"
                                alt="{{ $data->name ?? 'Institute teacher' }}"
                            >
                        </div>

                        <div class="teacher-content">
                            <h3 class="teacher-name">{{ $data->name ?? 'Teacher Name' }}</h3>

                            <span class="teacher-subject">
                                {{ $data->subject ?? 'Professional Faculty' }}
                            </span>

                            <p class="teacher-overview">
                                {{ \Illuminate\Support\Str::limit(
                                    strip_tags($data->overview ?? 'Experienced mentor focused on practical and student-friendly learning.'),
                                    1500
                                ) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="about-cta-section">
        <div class="site-container">
            <div class="about-cta-card">
                <div>
                    <h2>Ready to begin your learning journey?</h2>
                    <p>Connect with our team and discover the right course for your goals.</p>
                </div>

                <button type="button" class="btn btn-secondary" data-open-enquiry>
                    Send Enquiry
                </button>
            </div>
        </div>
    </section>

</div>
@endsection
