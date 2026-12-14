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

$pageTitle = !empty($metaDetails->title_course) ? $metaDetails->title_course : 'Computer Courses | VCEC';
$pageDescription = !empty($metaDetails->description_course)
    ? $metaDetails->description_course
    : 'Explore professional computer courses at VCEC: ADCA, DCA, Tally Prime with GST, Web Development, Python, Graphic Design, CCC.';

$allCourses = collect($course ?? []);

$sampleCourses = collect([
    (object) [
        'course_name' => 'ADCA (Advanced Diploma in Computer Applications)',
        'description' => 'Comprehensive 1-year diploma covering Computer Fundamentals, MS Office, Advanced Excel & MIS, Tally Prime with GST, DTP (Photoshop, CorelDraw), HTML & Internet.',
        'thumbnail' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'both',
        'chapters' => 48,
        'price' => 12000,
        'course_slug' => 'adca-advanced-diploma-computer-applications',
    ],
    (object) [
        'course_name' => 'DCA (Diploma in Computer Applications)',
        'description' => '6-month job-oriented diploma in Windows OS, MS Word, Excel, PowerPoint, Database Basics, and Financial Accounting with Tally.',
        'thumbnail' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 28,
        'price' => 7500,
        'course_slug' => 'dca-diploma-in-computer-applications',
    ],
    (object) [
        'course_name' => 'Tally Prime with GST & E-Way Bill (Professional Accounting)',
        'description' => 'Practical accounting course with GST return filing, TDS, E-Way bills, payroll management, balance sheets, and real-company ledger auditing.',
        'thumbnail' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'both',
        'chapters' => 24,
        'price' => 5500,
        'course_slug' => 'tally-prime-with-gst-accounting',
    ],
    (object) [
        'course_name' => 'Full Stack Web Development (PHP, MySQL & React)',
        'description' => 'Master modern frontend & backend technologies: HTML5, CSS3, JavaScript (ES6+), Bootstrap, PHP, MySQL, React.js, and live website hosting.',
        'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'online',
        'chapters' => 56,
        'price' => 18000,
        'course_slug' => 'full-stack-web-development',
    ],
    (object) [
        'course_name' => 'Python Programming & Data Analytics',
        'description' => 'Learn Python programming from scratch to advanced data handling with Pandas, NumPy, Matplotlib, SQL queries, and real-world data visualization.',
        'thumbnail' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'both',
        'chapters' => 36,
        'price' => 10500,
        'course_slug' => 'python-programming-data-analytics',
    ],
    (object) [
        'course_name' => 'Graphic Design Masterclass (Photoshop, Illustrator, CorelDraw)',
        'description' => 'Creative design training for logos, social media banners, marketing brochures, vector graphics, print media, and professional client portfolios.',
        'thumbnail' => 'https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 32,
        'price' => 8500,
        'course_slug' => 'graphic-design-photoshop-illustrator',
    ],
    (object) [
        'course_name' => 'CCC (Course on Computer Concepts) & Basic Computer',
        'description' => 'Government-recognized basic computer certification covering typing speed (Hindi & English), operating systems, email, digital banking, and MS Office.',
        'thumbnail' => 'https://images.unsplash.com/photo-1587614382346-4ec70e388b28?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 16,
        'price' => 3500,
        'course_slug' => 'ccc-course-on-computer-concepts',
    ],
    (object) [
        'course_name' => 'Computer Hardware & Networking / IT Support',
        'description' => 'Hands-on training on computer assembly, OS installation, motherboard diagnostics, LAN cabling, router setup, and IT troubleshooting.',
        'thumbnail' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 30,
        'price' => 9000,
        'course_slug' => 'computer-hardware-networking',
    ],
]);

if ($allCourses->isEmpty()) {
    $allCourses = $sampleCourses;
}
@endphp

@section('canonical', url()->current())
@section('title', 'Courses | VCEC - Vidhyarthi Career Education Center')
@section('description', 'Explore courses at VCEC (Vidhyarthi Career Education Center) designed for conceptual clarity, board exams, and career excellence.')

@if(($metaDetails->indexing_course ?? 0) == 1)
    @section('robots', 'index,follow')
@else
    @section('robots', 'noindex,nofollow')
@endif

@push('styles')
<style>
.course-page{
    overflow:hidden;
    background:
        radial-gradient(circle at 8% 4%,color-mix(in srgb,var(--primary) 10%,transparent),transparent 24%),
        linear-gradient(180deg,#fff 0%,#f7f9fc 100%);
}
.course-hero{
    position:relative;
    padding:78px 0 70px;
    overflow:hidden;
    background:
        radial-gradient(circle at 12% 16%,color-mix(in srgb,var(--primary) 18%,transparent),transparent 30%),
        linear-gradient(135deg,#fff 0%,#f5f7fb 100%);
}
.course-hero:before{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    background-image:radial-gradient(rgba(23,32,51,.08) 1px,transparent 1px);
    background-size:28px 28px;
    mask-image:linear-gradient(to bottom,black,transparent 78%);
}
.course-hero-grid{
    position:relative;
    display:grid;
    grid-template-columns:1.05fr .95fr;
    align-items:center;
    gap:54px;
}
.course-kicker{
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
.course-kicker-dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:var(--primary);
    box-shadow:0 0 0 6px color-mix(in srgb,var(--primary) 12%,transparent);
}
.course-hero-title{
    margin-top:22px;
    color:var(--heading);
    font-size:clamp(42px,5vw,68px);
    line-height:1.03;
    letter-spacing:-.055em;
}
.course-hero-text{
    max-width:650px;
    margin-top:20px;
    color:var(--muted);
    font-size:17px;
    line-height:1.8;
}
.course-hero-actions,.course-hero-points{
    margin-top:28px;
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}
.course-hero-points{gap:18px;color:#475467;font-size:13px;font-weight:600}
.course-hero-point{display:inline-flex;align-items:center;gap:8px}
.course-hero-point span{
    width:24px;height:24px;display:grid;place-items:center;border-radius:50%;
    color:#fff;background:var(--primary);font-size:12px;
}
.course-hero-card{
    position:relative;
    min-height:390px;
    padding:34px;
    border:1px solid color-mix(in srgb,var(--primary) 16%,var(--border));
    border-radius:30px;
    color:#fff;
    background:
        radial-gradient(circle at 90% 8%,rgba(255,255,255,.18),transparent 28%),
        linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 30px 80px color-mix(in srgb,var(--primary) 26%,transparent);
    overflow:hidden;
}
.course-hero-card:after{
    content:"";position:absolute;right:-70px;bottom:-70px;width:240px;height:240px;
    border-radius:50%;background:rgba(255,255,255,.08);
}
.course-hero-card h2{position:relative;z-index:1;color:#fff;font-size:32px}
.course-hero-card p{position:relative;z-index:1;max-width:430px;margin-top:14px;color:rgba(255,255,255,.82);font-size:14px}
.course-hero-stats{position:relative;z-index:1;margin-top:34px;display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.course-hero-stat{
    padding:18px;border:1px solid rgba(255,255,255,.16);border-radius:18px;
    background:rgba(255,255,255,.10);backdrop-filter:blur(10px);
}
.course-hero-stat strong{display:block;font-size:24px}
.course-hero-stat span{display:block;margin-top:7px;font-size:12px;color:rgba(255,255,255,.78)}
.courses-section{padding:88px 0}
.course-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));align-items:stretch;gap:24px}
.course-card{
    min-height:100%;overflow:hidden;display:flex;flex-direction:column;
    border:1px solid color-mix(in srgb,var(--primary) 12%,var(--border));
    border-radius:22px;
    background:
        radial-gradient(circle at 100% 0%,color-mix(in srgb,var(--primary) 12%,transparent),transparent 36%),
        linear-gradient(145deg,#fff 0%,color-mix(in srgb,var(--primary) 4%,#fff) 100%);
    box-shadow:0 14px 38px rgba(16,24,40,.08);
    transition:.25s;
}
.course-card:hover{transform:translateY(-7px);box-shadow:0 24px 54px rgba(16,24,40,.13)}
.course-image-wrap{position:relative;height:230px;overflow:hidden;background:#edf0f7}
.course-image{width:100%;height:100%;object-fit:cover;transition:.45s}
.course-card:hover .course-image{transform:scale(1.05)}
.course-badge{
    position:absolute;left:16px;top:16px;padding:7px 11px;border-radius:999px;
    color:#fff;background:rgba(15,23,42,.82);backdrop-filter:blur(8px);
    font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;
}
.course-content{flex:1;padding:22px;display:flex;flex-direction:column}
.course-meta{display:flex;justify-content:space-between;gap:12px;color:var(--muted);font-size:12px;font-weight:600}
.course-title{margin-top:12px;color:var(--heading);font-size:21px;line-height:1.3}
.course-description{min-height:70px;margin-top:10px;color:var(--muted);font-size:14px;line-height:1.7}
.course-footer{
    margin-top:auto;padding-top:18px;border-top:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;gap:14px;
}
.course-price{color:var(--heading);font-size:20px;font-weight:700;white-space:nowrap}
.course-link{
    padding:0;border:0;display:inline-flex;align-items:center;gap:7px;color:var(--primary);
    background:transparent;cursor:pointer;font-size:13px;font-weight:700;
}
.newsletter-section{padding:0 0 36px}
.newsletter-card{
    padding:44px;border-radius:28px;color:#fff;
    background:
        radial-gradient(circle at 90% 10%,rgba(255,255,255,.20),transparent 28%),
        linear-gradient(135deg,var(--primary),var(--primary-dark));
    box-shadow:0 26px 70px color-mix(in srgb,var(--primary) 28%,transparent);
    display:grid;grid-template-columns:1fr minmax(360px,.8fr);align-items:center;gap:30px;
}
.newsletter-card h2{color:#fff;font-size:clamp(28px,4vw,40px)}
.newsletter-card p{margin-top:10px;color:rgba(255,255,255,.80);font-size:14px}
.newsletter-form{display:grid;grid-template-columns:1fr auto;gap:10px}
.newsletter-input{
    min-height:50px;padding:0 15px;border:1px solid rgba(255,255,255,.24);
    border-radius:13px;outline:none;color:var(--heading);background:#fff;
}
.newsletter-btn{
    min-height:50px;padding:0 20px;border:0;border-radius:13px;color:var(--heading);
    background:#fff;cursor:pointer;font-size:14px;font-weight:700;
}
.newsletter-btn:disabled{opacity:.7;cursor:not-allowed}
@media(max-width:1050px){
    .course-hero-grid{grid-template-columns:1fr}
    .course-hero-card{max-width:760px}
    .course-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
    .newsletter-card{grid-template-columns:1fr}
}
@media(max-width:720px){
    .course-hero{padding:56px 0 50px}
    .course-hero-card{min-height:340px;padding:26px}
    .courses-section{padding:68px 0}
    .course-grid{grid-template-columns:1fr}
    .newsletter-card{padding:32px 22px}
    .newsletter-form{grid-template-columns:1fr}
}
</style>
@endpush

@section('main-content')
<div class="course-page">
<section class="course-hero">
<div class="site-container course-hero-grid">
<div>
<div class="course-kicker"><span class="course-kicker-dot"></span>Explore Our Programs</div>
<h1 class="course-hero-title">Courses built for practical learning and career growth</h1>
<p class="course-hero-text">Choose from our comprehensive programs designed to help students build useful skills, gain confidence and prepare for better opportunities.</p>
<div class="course-hero-actions">
<button type="button" class="btn btn-primary" data-open-enquiry>Talk to an Advisor</button>
<a href="#courseListing" class="btn btn-secondary">View Courses</a>
</div>
<div class="course-hero-points">
<div class="course-hero-point"><span>✓</span>Expert Faculty</div>
<div class="course-hero-point"><span>✓</span>Practical Training</div>
<div class="course-hero-point"><span>✓</span>Flexible Learning</div>
</div>
</div>
<div class="course-hero-card">
<h2>Shape your future</h2>
<p>Empower your career with professional courses tailored to current industry standards and requirements.</p>
<div class="course-hero-stats">
<div class="course-hero-stat"><strong>{{ $allCourses->count() }}</strong><span>Total courses</span></div>
<div class="course-hero-stat"><strong>100%</strong><span>Practical learning focus</span></div>
<div class="course-hero-stat"><strong>1:1</strong><span>Admission guidance</span></div>
<div class="course-hero-stat"><strong>24/7</strong><span>Student support</span></div>
</div>
</div>
</div>
</section>

<section class="courses-section" id="courseListing">
<div class="site-container">
<div class="course-grid">
@foreach($allCourses as $data)
@php
$badgeText = ucfirst($data->course_type ?? 'Professional');
if (strtolower($data->course_type ?? '') === 'both') {
    $badgeText = 'Online & Offline';
}
@endphp
<article class="course-card">
<div class="course-image-wrap">
<img class="course-image" src="{{ !empty($data->thumbnail) ? $data->thumbnail : 'https://partner.digitalclassworld.com/public/course-copy.png' }}" alt="{{ $data->course_name ?? 'Course' }}">
</div>
<div class="course-content">
<div class="course-meta"><span>{{ $data->chapters ?? 0 }} Lessons</span><span>Skill Based</span></div>
<h2 class="course-title">{{ \Illuminate\Support\Str::limit($data->course_name ?? 'Professional Course', 48) }}</h2>
<p class="course-description">{{ \Illuminate\Support\Str::limit(strip_tags($data->description ?? 'Learn practical skills with expert guidance and flexible access.'), 115) }}</p>
<div class="course-footer">
@if(!empty($data->course_slug))
<a href="{{ url($data->course_slug . '/courseview') }}" class="course-link">View Course →</a>
@else
<button type="button" class="course-link" data-open-enquiry>Enquire Now →</button>
@endif
@if(!empty($data->price))
<span class="course-price">₹{{ number_format((float)$data->price) }}</span>
@endif
</div>
</div>
</article>
@endforeach
</div>
</div>
</section>

<section class="newsletter-section">
<div class="site-container">
<div class="newsletter-card">
<div>
<h2>Get course updates and admission news</h2>
<p>Subscribe to receive new course announcements, offers and institute updates.</p>
</div>
<form class="newsletter-form" id="newsletterForm">
@csrf
<input type="hidden" name="affiliate_id" value="{{ $affiliateId }}">
<input type="email" class="newsletter-input" name="email" id="newsletterEmail" placeholder="Enter your email address" required>
<button type="submit" class="newsletter-btn" id="newsletterButton">Subscribe Now</button>
</form>
</div>
</div>
</section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('newsletterForm');
    const button = document.getElementById('newsletterButton');
    const email = document.getElementById('newsletterEmail');

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (!email.value.trim()) {
            email.focus();
            return;
        }

        button.disabled = true;
        button.textContent = 'Subscribing...';

        try {
            const response = await fetch('{{ url('newsletter') }}', {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Subscription failed.');
            }

            form.reset();
            alert('Successfully subscribed.');
        } catch (error) {
            alert('Something went wrong. Please try again.');
        } finally {
            button.disabled = false;
            button.textContent = 'Subscribe Now';
        }
    });
});
</script>
@endpush