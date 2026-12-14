

<?php $__env->startSection('canonical', url()->current()); ?>

<?php
$account_Detils = $account ?? null;
$affiliateId = $affiliateId ?? ($account_Detils->id ?? 0);

try {
    $meta_details = DB::table('app_program_meta_settings')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $homebanner = DB::table('app_program_home_banner')
        ->where('affiliate_id', $affiliateId)
        ->first();
} catch (\Exception $e) {
    $meta_details = null;
    $homebanner = null;
}

$sample = function ($value, $fallback) {
    if (is_null($value)) {
        return $fallback;
    }

    if (is_string($value) && trim($value) === '') {
        return $fallback;
    }

    return $value;
};

$pageTitle = 'VCEC | Vidhyarthi Career Education Center - Computer Institute';
$pageDescription = 'VCEC (Vidhyarthi Career Education Center) is an ISO certified premier computer training institute offering job-oriented diplomas in ADCA, DCA, Tally Prime with GST, Full Stack Web Development, Python Programming, Graphic Design, and CCC with 100% hands-on lab training.';

$heroTitle = 'Build Your Career & Technical Excellence with VCEC Computer Institute';
$heroDescription = 'Vidhyarthi Career Education Center (VCEC) is an ISO certified premier computer training institute offering practical, job-oriented diplomas in ADCA, DCA, Tally Prime with GST, Full Stack Web Development, Python Programming, Graphic Design, and CCC with 100% hands-on lab training.';

$heroImages = collect([
    'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
]);

$promoBanners = collect([
    [
        'image' => $homebanner->banner1 ?? null,
        'url'   => $homebanner->url1 ?? null,
    ],
    [
        'image' => $homebanner->banner2 ?? null,
        'url'   => $homebanner->url2 ?? null,
    ],
    [
        'image' => $homebanner->banner3 ?? null,
        'url'   => $homebanner->url3 ?? null,
    ],
])->filter(function ($item) {
    return !empty($item['image']);
})->values();

$whyChooseItems = [
    [
        'image' => $sample(
            $home_chooseus->image1 ?? null,
            'https://partner.digitalclassworld.com/storage/homepage/chooseusimage/6461e4fbbd8ee.png'
        ),
        'heading' => $sample(
            $home_chooseus->heading1 ?? null,
            'Industry Expert Faculty'
        ),
        'description' => $sample(
            $home_chooseus->description1 ?? null,
            'Learn from experienced trainers with practical industry knowledge and real-world guidance.'
        ),
    ],
    [
        'image' => $sample(
            $home_chooseus->image2 ?? null,
            'https://partner.digitalclassworld.com/storage/homepage/chooseusimage/6461e4fbbe5e9.jpg'
        ),
        'heading' => $sample(
            $home_chooseus->heading2 ?? null,
            'Practical Training'
        ),
        'description' => $sample(
            $home_chooseus->description2 ?? null,
            'Build real-world skills through hands-on classes, assignments and guided practice.'
        ),
    ],
    [
        'image' => $sample(
            $home_chooseus->image3 ?? null,
            'https://partner.digitalclassworld.com/storage/homepage/chooseusimage/6461e6bce399d.png'
        ),
        'heading' => $sample(
            $home_chooseus->heading3 ?? null,
            'Career-Focused Learning'
        ),
        'description' => $sample(
            $home_chooseus->description3 ?? null,
            'Prepare for better opportunities with job-ready skills, confidence and career support.'
        ),
    ],
];

$counters = [
    [
        'heading' => $sample($data_counter->heading1 ?? null, 'Students Trained'),
        'value' => $sample($data_counter->counter1 ?? null, '1500+'),
        'description' => $sample($data_counter->description1 ?? null, 'Students coached for academic & competitive success'),
    ],
    [
        'heading' => $sample($data_counter->heading2 ?? null, 'Active Batches'),
        'value' => $sample($data_counter->counter2 ?? null, '40+'),
        'description' => $sample($data_counter->description2 ?? null, 'Specialized batches across foundation & career programs'),
    ],
    [
        'heading' => $sample($data_counter->heading3 ?? null, 'Exam Success Rate'),
        'value' => $sample($data_counter->counter3 ?? null, '98%'),
        'description' => $sample($data_counter->description3 ?? null, 'Consistent top ranks in board & competitive examinations'),
    ],
    [
        'heading' => $sample($data_counter->heading4 ?? null, 'Student Rating'),
        'value' => $sample($data_counter->counter4 ?? null, '4.9/5'),
        'description' => $sample($data_counter->description4 ?? null, 'Rated by our student community'),
    ],
];

$missionDescription = 'Our mission at VCEC is to provide high-quality, practical computer education with personalized mentoring, modern lab facilities, and government-recognized certifications that empower every student to achieve professional career success.';

    $teacher=DB::table('app_program_affiliate_teacher')

    ->join('app_program_affiliate_account','app_program_affiliate_account.id','app_program_affiliate_teacher.affiliate_id')
    ->select('app_program_affiliate_teacher.*','app_program_affiliate_account.url_slug')
    ->get();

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

$sampleCourses = collect([
    (object) [
        'course_name' => 'ADCA (Advanced Diploma in Computer Applications)',
        'description' => 'Comprehensive 1-year diploma covering Computer Fundamentals, MS Office, Advanced Excel & MIS, Tally Prime with GST, DTP (Photoshop, CorelDraw), HTML & Internet.',
        'thumbnail' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'both',
        'chapters' => 48,
        'price' => 12000,
        'course_slug' => 'adca-advanced-diploma-computer-applications',
        'is_sample' => true,
    ],
    (object) [
        'course_name' => 'DCA (Diploma in Computer Applications)',
        'description' => '6-month job-oriented diploma in Windows OS, MS Word, Excel, PowerPoint, Database Basics, and Financial Accounting with Tally.',
        'thumbnail' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 28,
        'price' => 7500,
        'course_slug' => 'dca-diploma-in-computer-applications',
        'is_sample' => true,
    ],
    (object) [
        'course_name' => 'Tally Prime with GST & E-Way Bill (Professional Accounting)',
        'description' => 'Practical accounting course with GST return filing, TDS, E-Way bills, payroll management, balance sheets, and real-company ledger auditing.',
        'thumbnail' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'both',
        'chapters' => 24,
        'price' => 5500,
        'course_slug' => 'tally-prime-with-gst-accounting',
        'is_sample' => true,
    ],
    (object) [
        'course_name' => 'Full Stack Web Development (PHP, MySQL & React)',
        'description' => 'Master modern frontend & backend technologies: HTML5, CSS3, JavaScript (ES6+), Bootstrap, PHP, MySQL, React.js, and live website hosting.',
        'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'online',
        'chapters' => 56,
        'price' => 18000,
        'course_slug' => 'full-stack-web-development',
        'is_sample' => true,
    ],
    (object) [
        'course_name' => 'Python Programming & Data Analytics',
        'description' => 'Learn Python programming from scratch to advanced data handling with Pandas, NumPy, Matplotlib, SQL queries, and real-world data visualization.',
        'thumbnail' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'both',
        'chapters' => 36,
        'price' => 10500,
        'course_slug' => 'python-programming-data-analytics',
        'is_sample' => true,
    ],
    (object) [
        'course_name' => 'Graphic Design Masterclass (Photoshop, Illustrator, CorelDraw)',
        'description' => 'Creative design training for logos, social media banners, marketing brochures, vector graphics, print media, and professional client portfolios.',
        'thumbnail' => 'https://images.unsplash.com/photo-1626785774573-4b799315345d?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 32,
        'price' => 8500,
        'course_slug' => 'graphic-design-photoshop-illustrator',
        'is_sample' => true,
    ],
    (object) [
        'course_name' => 'CCC (Course on Computer Concepts) & Basic Computer',
        'description' => 'Government-recognized basic computer certification covering typing speed (Hindi & English), operating systems, email, digital banking, and MS Office.',
        'thumbnail' => 'https://images.unsplash.com/photo-1587614382346-4ec70e388b28?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 16,
        'price' => 3500,
        'course_slug' => 'ccc-course-on-computer-concepts',
        'is_sample' => true,
    ],
    (object) [
        'course_name' => 'Computer Hardware & Networking / IT Support',
        'description' => 'Hands-on training on computer assembly, OS installation, motherboard diagnostics, LAN cabling, router setup, and IT troubleshooting.',
        'thumbnail' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=600&q=80',
        'course_type' => 'offline',
        'chapters' => 30,
        'price' => 9000,
        'course_slug' => 'computer-hardware-networking',
        'is_sample' => true,
    ],
]);


$displayCourses = ($course ?? collect())->filter(function ($item) {
    return !is_null($item);
})->values();

if ($displayCourses->isEmpty()) {
    $displayCourses = $sampleCourses;
}

$sampleBlogs = collect([
    (object) [
        'heading' => 'Exam Strategies',
        'desceription' => 'How to maintain consistency and balance school boards with competitive entrance exams.',
        'banner' => 'https://placehold.co/640x420?text=Exam+Strategies',
        'blog_slug' => '',
        'is_sample' => true,
    ],
    (object) [
        'heading' => 'Concept Clarity',
        'desceription' => 'Why foundational thinking in 8th and 9th grade gives you an edge in 11th and 12th.',
        'banner' => 'https://placehold.co/640x420?text=Concept+Clarity',
        'blog_slug' => '',
        'is_sample' => true,
    ],
    (object) [
        'heading' => 'Study Techniques',
        'desceription' => 'Top time management and revision cycles recommended by senior subject faculties.',
        'banner' => 'https://placehold.co/640x420?text=Study+Techniques',
        'blog_slug' => '',
        'is_sample' => true,
    ],
    (object) [
        'heading' => 'Institute News',
        'desceription' => 'Upcoming scholarship tests, batch schedules, and student achievement milestones.',
        'banner' => 'https://placehold.co/640x420?text=Institute+News',
        'blog_slug' => '',
        'is_sample' => true,
    ],
]);

$displayBlogs = ($blogs ?? collect())->filter(function ($item) {
    return !is_null($item);
})->take(4)->values();

if ($displayBlogs->isEmpty()) {
    $displayBlogs = $sampleBlogs;
}

$homeResults = collect();
try {
    if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_results')) {
        $homeResults = DB::table('app_program_affiliate_results')
            ->where('status', 'Active')
            ->where(function($q) use ($affiliateId) {
                if ($affiliateId) {
                    $q->where('affiliate_id', $affiliateId)->orWhereNull('affiliate_id');
                }
            })
            ->orderBy('id', 'desc')
            ->take(4)
            ->get();
    }
} catch (\Exception $e) {
    $homeResults = collect();
}

if ($homeResults->isEmpty()) {
    $homeResults = collect([
        (object)[
            'student_name' => 'Aayush Sharma',
            'class' => 'Class 10th',
            'section' => 'A',
            'session' => '2024-2025',
            'marks' => '98.6%',
            'rank' => '1st Rank',
            'photo' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=400&q=80',
        ],
        (object)[
            'student_name' => 'Priya Patel',
            'class' => 'Class 12th',
            'section' => 'Science',
            'session' => '2024-2025',
            'marks' => '97.8%',
            'rank' => 'Topper',
            'photo' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=400&q=80',
        ],
        (object)[
            'student_name' => 'Rohan Deshmukh',
            'class' => 'Class 12th',
            'section' => 'Commerce',
            'session' => '2024-2025',
            'marks' => '96.5%',
            'rank' => 'Commerce 1st',
            'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
        ],
        (object)[
            'student_name' => 'Ananya Verma',
            'class' => 'Class 10th',
            'section' => 'B',
            'session' => '2024-2025',
            'marks' => '96.2%',
            'rank' => 'Distinction',
            'photo' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80',
        ],
    ]);
}

$aboutHeading = 'Empowering Students with Industry-Standard Computer & IT Skills';
$aboutDescription = 'VCEC (Vidhyarthi Career Education Center) is dedicated to delivering excellence in modern computer training. From foundational computer literacy to professional accounting (Tally Prime), graphic designing, and advanced programming, we prepare students for thriving careers in technology and corporate sectors with 100% hands-on practical lab experience.';

$aboutImage = $sample(
    $home_aboutus->banner ?? null,
    'https://partner.digitalclassworld.com/storage/homepage/homeabout/64747b3d7ac11.png'
);

$watchHeading = $sample(
    $home_watchus->heading ?? null,
    'Experience Quality Education at VCEC Campus'
);
?>

<?php $__env->startSection('title', 'VCEC | Vidhyarthi Career Education Center'); ?>
<?php $__env->startSection('description', 'Welcome to VCEC - Vidhyarthi Career Education Center. Comprehensive coaching for academic and career excellence.'); ?>

<?php if(($meta_details->indexing_home ?? 0) == 1): ?>
    <?php $__env->startSection('robots', 'index,follow'); ?>
<?php else: ?>
    <?php $__env->startSection('robots', 'noindex,nofollow'); ?>
<?php endif; ?>

<?php $__env->startPush('styles'); ?>
<style>
    .home-page {
        background-color: #ffffff;
    }

    .home-section {
        padding: 84px 0;
        position: relative;
    }

    .home-section-soft {
        background: var(--surface-soft);
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
    }

    /* Section Headings */
    .section-heading {
        max-width: 650px;
        margin: 0 auto 48px;
        text-align: center;
    }

    .section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: var(--primary);
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
    }

    .section-kicker::before,
    .section-kicker::after {
        content: "";
        width: 16px;
        height: 2px;
        background: var(--primary);
        border-radius: 99px;
    }

    .section-title {
        color: var(--heading);
        font-size: clamp(28px, 3.5vw, 40px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.025em;
    }

    .section-text {
        margin-top: 12px;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.6;
    }

    /* Hero Section */
    .hero-section {
        padding: 64px 0 74px;
        position: relative;
        background:
            radial-gradient(circle at 10% 20%, color-mix(in srgb, var(--primary) 6%, transparent), transparent 40%),
            radial-gradient(circle at 90% 80%, color-mix(in srgb, var(--primary) 4%, transparent), transparent 40%),
            #ffffff;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        align-items: start;
        gap: 56px;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: var(--radius-pill);
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 12px;
        font-weight: 700;
        border: 1px solid color-mix(in srgb, var(--primary) 18%, transparent);
    }

    .hero-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--primary);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 20%, transparent);
    }

    .hero-title {
        margin-top: 20px;
        color: var(--heading);
        font-size: clamp(34px, 4.2vw, 54px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .hero-description {
        margin-top: 18px;
        color: var(--muted);
        font-size: 16px;
        line-height: 1.7;
        max-width: 560px;
    }

    .hero-actions {
        margin-top: 28px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hero-trust {
        margin-top: 36px;
        padding-top: 24px;
        border-top: 1px solid var(--border);
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        color: var(--text);
        font-size: 13.5px;
        font-weight: 600;
    }

    .hero-trust-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .hero-trust-icon {
        width: 20px;
        height: 20px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #ffffff;
        background: var(--primary);
        font-size: 11px;
    }

    /* Hero Visual & Slider */
    .hero-visual {
        position: relative;
        min-height: 590px;
        align-self: start;
    }

    .hero-slider {
        position: absolute;
        inset: 0 0 0 16px;
        border-radius: var(--radius-lg);
        overflow: hidden;
        background: #000;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border);
    }

    .hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transform: scale(1.03);
        transition: opacity 0.6s ease, transform 0.8s ease;
    }

    .hero-slide.active {
        opacity: 1;
        transform: scale(1);
    }

    .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-slide::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.4), transparent 50%);
    }

    .hero-stat-card {
        position: absolute;
        left: 0;
        bottom: 24px;
        z-index: 3;
        padding: 16px 20px;
        border-radius: var(--radius-md);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
    }

    .hero-stat-value {
        color: var(--heading);
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
    }

    .hero-stat-label {
        margin-top: 4px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
    }

    .hero-floating-card {
        position: absolute;
        right: -10px;
        top: 0;
        z-index: 3;
        padding: 14px 18px;
        border-radius: var(--radius-md);
        color: #ffffff;
        background: var(--heading);
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }

    .hero-floating-card strong {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
    }

    .slider-dots {
        position: absolute;
        right: 18px;
        bottom: 18px;
        z-index: 4;
        display: flex;
        gap: 6px;
    }

    .slider-dot {
        width: 8px;
        height: 8px;
        border: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .slider-dot.active {
        width: 22px;
        border-radius: var(--radius-pill);
        background: #ffffff;
    }

    /* Promo Banners */
    .promo-section {
        padding: 10px 0 30px;
    }

    .promo-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .promo-card {
        position: relative;
        min-height: 170px;
        overflow: hidden;
        border-radius: var(--radius-md);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-xs);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .promo-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .promo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Mission, Vision & Core Principles Section Styling */
    .pillars-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        margin-top: 10px;
    }

    .pillar-card {
        padding: 32px 28px;
        border-radius: var(--radius-lg);
        background: #ffffff;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-xs);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .pillar-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: color-mix(in srgb, var(--primary) 30%, var(--border));
    }

    .pillar-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--primary-dark));
    }

    .pillar-icon-wrap {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-md);
        background: var(--primary-soft);
        color: var(--primary);
        display: grid;
        place-items: center;
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .pillar-title {
        color: var(--heading);
        font-size: 20px;
        font-weight: 800;
        margin-bottom: 12px;
        letter-spacing: -0.01em;
    }

    .pillar-desc {
        color: var(--muted);
        font-size: 14.5px;
        line-height: 1.7;
        margin: 0;
    }

    /* Mentors / Faculty Section from About Us */
    .teachers-section {
        padding: 84px 0;
        background:
            linear-gradient(
                135deg,
                color-mix(in srgb, var(--primary) 5%, #ffffff),
                #ffffff 50%,
                color-mix(in srgb, var(--primary) 4%, #f7f8fb)
            );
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

    /* Courses Section */
    .course-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .course-card {
        overflow: hidden;
        display: flex;
        flex-direction: column;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: #ffffff;
        box-shadow: var(--shadow-xs);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .course-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .course-image-wrap {
        position: relative;
        height: 200px;
        background: var(--surface-soft);
    }

    .course-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .course-badge {
        position: absolute;
        left: 12px;
        top: 12px;
        padding: 4px 10px;
        border-radius: var(--radius-pill);
        color: #ffffff;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(6px);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .course-body {
        flex: 1;
        padding: 20px;
        display: flex;
        flex-direction: column;
    }

    .course-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
    }

    .course-title {
        margin-top: 10px;
        color: var(--heading);
        font-size: 17px;
        font-weight: 700;
        line-height: 1.35;
    }

    .course-description {
        margin-top: 8px;
        color: var(--muted);
        font-size: 13.5px;
        line-height: 1.5;
    }

    .course-footer {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .course-price {
        color: var(--heading);
        font-size: 18px;
        font-weight: 800;
    }

    .text-link-button {
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
        color: var(--primary);
        font-size: 13.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .text-link {
        color: var(--primary);
        font-size: 13.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .text-link:hover,
    .text-link-button:hover {
        color: var(--primary-dark);
    }

    /* Features / Why Choose Us */
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .feature-card {
        padding: 28px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: #ffffff;
        box-shadow: var(--shadow-xs);
        transition: transform 0.2s ease;
    }

    .feature-card:hover {
        transform: translateY(-2px);
    }

    .feature-icon-wrap {
        width: 56px;
        height: 56px;
        border-radius: var(--radius-sm);
        background: var(--primary-soft);
        display: grid;
        place-items: center;
        overflow: hidden;
    }

    .feature-icon-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .feature-title {
        margin-top: 18px;
        color: var(--heading);
        font-size: 17px;
        font-weight: 700;
    }

    .feature-description {
        margin-top: 8px;
        color: var(--muted);
        font-size: 13.5px;
        line-height: 1.6;
    }

    /* About Section */
    .about-grid {
        display: grid;
        grid-template-columns: 0.95fr 1.05fr;
        align-items: center;
        gap: 56px;
    }

    .about-image-wrap {
        position: relative;
    }

    .about-image {
        width: 100%;
        min-height: 460px;
        object-fit: cover;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
    }

    .about-experience {
        position: absolute;
        right: -16px;
        bottom: 24px;
        padding: 18px 22px;
        border-radius: var(--radius-md);
        color: #ffffff;
        background: var(--heading);
        box-shadow: var(--shadow-lg);
    }

    .about-experience strong {
        display: block;
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
    }

    .about-experience span {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: 12px;
    }

    .about-copy .section-kicker {
        justify-content: flex-start;
    }

    .about-copy .section-kicker::before {
        display: none;
    }

    .about-description {
        margin-top: 16px;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.7;
    }

    .about-points {
        margin-top: 22px;
        display: grid;
        gap: 12px;
        list-style: none;
        padding: 0;
    }

    .about-point {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text);
        font-size: 14px;
        font-weight: 600;
    }

    .about-check {
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #ffffff;
        background: var(--primary);
        font-size: 11px;
    }

    /* Counter Section */
    .counter-section-modern {
        padding: 60px 0;
        color: #ffffff;
        background: var(--footer);
    }

    .counter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .counter-card {
        padding: 24px;
        border-radius: var(--radius-md);
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.07);
    }

    .counter-value {
        font-size: 34px;
        font-weight: 800;
        line-height: 1;
        color: #ffffff;
    }

    .counter-heading {
        margin-top: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #f1f5f9;
    }

    .counter-description {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 12px;
    }

    /* Mission Section */
    .mission-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 56px;
    }

    .mission-image {
        width: 100%;
        min-height: 480px;
        object-fit: cover;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-md);
    }

    .mission-content .section-kicker {
        justify-content: flex-start;
    }

    .mission-content .section-kicker::before {
        display: none;
    }

    .mission-description {
        margin-top: 14px;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.7;
    }

    .mission-steps {
        margin-top: 24px;
        display: grid;
        gap: 14px;
    }

    .mission-step {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 16px 20px;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: #ffffff;
        box-shadow: var(--shadow-xs);
    }

    .mission-number {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: var(--radius-sm);
        color: #ffffff;
        background: var(--primary);
        font-weight: 800;
        font-size: 15px;
    }

    .mission-step h3 {
        color: var(--heading);
        font-size: 15.5px;
        font-weight: 700;
    }

    .mission-step p {
        margin-top: 3px;
        color: var(--muted);
        font-size: 13px;
    }

    /* Video Section */
    .video-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        align-items: stretch;
    }

    .video-card {
        position: relative;
        overflow: hidden;
        border-radius: var(--radius-lg);
        background: #ffffff;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .video-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .video-card-media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #0f172a;
        overflow: hidden;
    }

    .video-card-media iframe {
        width: 100%;
        height: 100%;
        min-height: unset;
        display: block;
        border: 0;
    }

    .video-card-body {
        padding: 18px 20px 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
        background: #ffffff;
    }

    .video-card-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 8px;
    }

    .video-card-title {
        font-size: 16px;
        font-weight: 700;
        color: var(--heading);
        line-height: 1.4;
        margin: 0 0 8px;
    }

    .video-card-desc {
        font-size: 13.5px;
        color: var(--muted);
        line-height: 1.6;
        margin: 0;
    }

    .video-placeholder {
        min-height: 320px;
        display: grid;
        place-items: center;
        padding: 30px;
        color: #ffffff;
        text-align: center;
        background: var(--heading);
        border-radius: var(--radius-lg);
    }

    .video-placeholder-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: var(--primary);
        font-size: 22px;
    }

    /* Blog Cards */
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .blog-card {
        overflow: hidden;
        display: flex;
        flex-direction: column;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        background: #ffffff;
        box-shadow: var(--shadow-xs);
        transition: transform 0.2s ease;
    }

    .blog-card:hover {
        transform: translateY(-2px);
    }

    .blog-image {
        width: 100%;
        height: 160px;
        object-fit: cover;
        background: var(--surface-soft);
    }

    .blog-body {
        flex: 1;
        padding: 18px;
        display: flex;
        flex-direction: column;
    }

    .blog-heading {
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .blog-title {
        margin-top: 8px;
        color: var(--heading);
        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;
    }

    .blog-link,
    .blog-link-button {
        display: inline-flex;
        margin-top: auto;
        padding-top: 14px;
        color: var(--primary);
        font-size: 13px;
        font-weight: 700;
        border: 0;
        background: transparent;
        cursor: pointer;
        padding-left: 0;
    }

    /* Bottom CTA Card */
    .cta-section {
        padding: 0 0 40px;
    }

    .cta-card {
        padding: 44px;
        border-radius: var(--radius-lg);
        color: #ffffff;
        background: linear-gradient(135deg, var(--heading) 0%, #1e293b 100%);
        box-shadow: var(--shadow-md);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        border: 1px solid var(--border);
    }

    .cta-card h2 {
        color: #ffffff;
        font-size: clamp(24px, 3.2vw, 34px);
        font-weight: 800;
    }

    .cta-card p {
        margin-top: 8px;
        color: #94a3b8;
        font-size: 14.5px;
    }

    .cta-card .btn-primary {
        background: var(--primary);
        flex-shrink: 0;
    }

    /* Responsive Queries */
    @media (max-width: 1050px) {
        .hero-grid,
        .about-grid,
        .mission-grid,
        .pillars-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .hero-visual {
            min-height: 440px;
            max-width: 600px;
            margin: 0 auto;
            width: 100%;
        }

        .course-grid,
        .feature-grid,
        .blog-grid,
        .counter-grid,
        .teacher-grid,
        .video-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 680px) {
        .home-section {
            padding: 56px 0;
        }

        .hero-section {
            padding: 40px 0 50px;
        }

        .hero-visual {
            min-height: 360px;
        }

        .hero-slider {
            inset: 12px 0 0 0;
        }

        .hero-stat-card {
            left: 8px;
            bottom: 8px;
        }

        .hero-floating-card {
            right: 8px;
            top: -6px;
        }

        .promo-grid,
        .course-grid,
        .feature-grid,
        .blog-grid,
        .counter-grid,
        .pillars-grid,
        .teacher-grid,
        .video-grid {
            grid-template-columns: 1fr;
        }

        .about-image,
        .mission-image {
            min-height: 320px;
        }

        .about-experience {
            right: 8px;
            bottom: 8px;
        }

        .video-placeholder {
            min-height: 260px;
        }

        .cta-card {
            padding: 30px 24px;
            flex-direction: column;
            align-items: flex-start;
        }
    }
    

.hero-description {
    color: #5b6f86;
    font-weight: bold;
    font-size: 18px;
    line-height: 1.7;
}

.hero-description br {
    display: block;
    content: "";
    margin-bottom: 12px;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('main-content'); ?>
<div class="home-page">

    <section class="hero-section">
        <div class="site-container hero-grid">
            <div>
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Admissions Open
                </div>

                <h1 class="hero-title">
                    <?php echo e($heroTitle); ?>

                </h1>

<div class="hero-description">
    <?php echo nl2br(e($heroDescription)); ?>

</div>
                <div class="hero-actions">
                    <a href="<?php echo e(url('course')); ?>" class="btn btn-primary">Explore Courses</a>
                    <button type="button" class="btn btn-secondary" data-open-enquiry>Talk to an Advisor</button>
                </div>

                <div class="hero-trust">
                    <div class="hero-trust-item">
                        <span class="hero-trust-icon">✓</span>
                        1:1 Computer Lab Practical
                    </div>
                    <div class="hero-trust-item">
                        <span class="hero-trust-icon">✓</span>
                        ISO & Govt. Recognized Certificate
                    </div>
                    <div class="hero-trust-item">
                        <span class="hero-trust-icon">✓</span>
                        Job Placement Assistance
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-floating-card">
                    <strong>ISO Certified Computer Institute</strong>
                </div>

                <div class="hero-slider" id="heroSlider">
                    <?php $__currentLoopData = $heroImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="hero-slide <?php echo e($index === 0 ? 'active' : ''); ?>">
                            <img src="<?php echo e(Str::startsWith($image, 'http') ? $image : (Str::startsWith($image, '/') ? $image : '/' . $image)); ?>" alt="VCEC Computer Training Lab">
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="slider-dots">
                        <?php $__currentLoopData = $heroImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button class="slider-dot <?php echo e($index === 0 ? 'active' : ''); ?>"
                                    type="button"
                                    data-slide="<?php echo e($index); ?>"
                                    aria-label="Slide <?php echo e($index + 1); ?>"></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="hero-stat-card">
                    <div class="hero-stat-value">2500+</div>
                    <div class="hero-stat-label">Students Certified</div>
                </div>
            </div>
        </div>
    </section>

    <?php if($promoBanners->count() > 0): ?>
        <section class="promo-section">
            <div class="site-container promo-grid">
                <?php $__currentLoopData = $promoBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="promo-card"
                       href="<?php echo e($banner['url'] ?: 'javascript:void(0)'); ?>"
                       <?php echo e(!empty($banner['url']) ? 'target=_blank rel=noopener' : ''); ?>>
                        <img src="<?php echo e($banner['image']); ?>" alt="Institute offer banner">
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Mission, Vision & Core Principles Section -->
    <section class="home-section home-section-soft">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Our Core Pillars</span>
                <h2 class="section-title">Mission, Vision & Core Principles</h2>
                <p class="section-text">The foundational values and objectives that guide everything we do to shape student success.</p>
            </div>

            <div class="pillars-grid">
                <article class="pillar-card">
                    <div class="pillar-icon-wrap">🎯</div>
                    <h3 class="pillar-title">Our Mission</h3>
                    <p class="pillar-desc"><?php echo e($missionDescription); ?></p>
                </article>

                <article class="pillar-card">
                    <div class="pillar-icon-wrap">👁️</div>
                    <h3 class="pillar-title">Our Vision</h3>
                    <p class="pillar-desc">To establish a benchmark in accessible, high-quality, and concept-driven education, empowering every learner to excel in their academic and professional pursuits.</p>
                </article>

                <article class="pillar-card">
                    <div class="pillar-icon-wrap">⭐</div>
                    <h3 class="pillar-title">Core Principles</h3>
                    <p class="pillar-desc">Integrity in teaching, individual student focus, practical clarity, and continuous mentorship to foster long-term confidence and discipline.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Meet the Mentors / Faculty Section (Placed right after Mission & Vision) -->
     <section class="teachers-section">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Our Faculty</span>
                <h2 class="section-title">Meet the mentors behind student success</h2>
                <p>Learn from experienced teachers who combine subject knowledge with practical guidance.</p>
            </div>

            <div class="teacher-grid">
                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="teacher-card">
                        <div class="teacher-image-wrap">
                            <img
                                class="teacher-image"
                                src="<?php echo e(!empty($data->picture) ? $data->picture : 'https://partner.digitalclassworld.com/storage/teacher/64620f13a5c75.png'); ?>"
                                alt="<?php echo e($data->name ?? 'Institute teacher'); ?>"
                            >
                        </div>

                        <div class="teacher-content">
                            <h3 class="teacher-name"><?php echo e($data->name ?? 'Teacher Name'); ?></h3>

                            <span class="teacher-subject">
                                <?php echo e($data->subject ?? 'Professional Faculty'); ?>

                            </span>

                            <p class="teacher-overview">
                                <?php echo e(\Illuminate\Support\Str::limit(
                                    strip_tags($data->overview ?? 'Experienced mentor focused on practical and student-friendly learning.'),
                                    1500
                                )); ?>

                            </p>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Courses Offered</span>
                <h2 class="section-title">Choose the right path for your success</h2>
                <p class="section-text">Explore structured foundational and competitive entrance coaching programs.</p>
            </div>

            <div class="course-grid">
                <?php $__currentLoopData = $displayCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="course-card">
                        <div class="course-image-wrap">
                            <img class="course-image"
                                   src="<?php echo e($sample($data->thumbnail ?? null, 'https://partner.digitalclassworld.com/public/course-copy.png')); ?>"
                                   alt="<?php echo e($data->course_name); ?>">

                            <span class="course-badge">
                              
                                    Offline
                                
                            </span>
                        </div>

                        <div class="course-body">
                            <div class="course-meta">
                                <span><?php echo e($data->chapters ?? 0); ?> Lessons</span>
                                <span>Batch Prep</span>
                            </div>

                            <h3 class="course-title">
                                <?php echo e(\Illuminate\Support\Str::limit($data->course_name ?? 'Academic Program', 44)); ?>

                            </h3>

                            <p class="course-description">
                                <?php echo e(\Illuminate\Support\Str::limit(strip_tags($data->description ?? 'Learn concepts in depth with continuous mentorship.'), 90)); ?>

                            </p>

                            <div class="course-footer">
                                <?php if(!empty($data->course_slug)): ?>
                                    <a href="<?php echo e(url($data->course_slug . '/courseview')); ?>" class="text-link">
                                        View Details →
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="text-link-button" data-open-enquiry>
                                        Enquire Now →
                                    </button>
                                <?php endif; ?>

                                <?php if(!empty($data->price)): ?>
                                    <span class="course-price">₹<?php echo e(number_format((float) $data->price)); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <!-- Our Results / Academic Achievers Showcase Section -->
    <section class="home-section" style="background: #ffffff;">
        <div class="site-container">
            <div class="section-heading" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px;">
                <div>
                    <span class="section-kicker">Academic Excellence</span>
                    <h2 class="section-title">Our Star Performers & Results</h2>
                    <p class="section-text">Celebrating students who set benchmarks in board & competitive examinations.</p>
                </div>
                <div>
                    <a href="<?php echo e(url('our-results')); ?>" class="btn btn-outline" style="display: inline-flex; align-items: center; gap: 8px; font-weight: 700; border: 2px solid var(--primary); color: var(--primary); padding: 10px 22px; border-radius: 99px;">
                        View All Results →
                    </a>
                </div>
            </div>

            <div class="results-preview-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px; margin-top: 36px;">
                <?php $__currentLoopData = $homeResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 18px; padding: 26px 20px; text-align: center; position: relative; transition: all 0.25s ease; box-shadow: 0 4px 12px rgba(15,23,42,0.03);">
                        <div style="width: 86px; height: 86px; margin: 0 auto 14px; border-radius: 50%; overflow: hidden; border: 3px solid #ffffff; box-shadow: 0 4px 14px rgba(15,23,42,0.12);">
                            <img src="<?php echo e(!empty($res->photo) ? asset($res->photo) : 'https://placehold.co/100x100?text=Student'); ?>" alt="<?php echo e($res->student_name); ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.onerror=null;this.src='https://placehold.co/100x100?text=Student';">
                        </div>
                        <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 6px;"><?php echo e($res->student_name); ?></h3>
                        <div style="display: inline-block; background: #eef2ff; color: #4338ca; padding: 4px 12px; border-radius: 99px; font-size: 12px; font-weight: 700; margin-bottom: 14px; border: 1px solid #c7d2fe;">
                            <?php echo e($res->class); ?> <?php if(!empty($res->section)): ?> • Sec <?php echo e($res->section); ?><?php endif; ?>
                        </div>
                        <div style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 12px; font-size: 22px; font-weight: 900; letter-spacing: -0.02em;">
                            <?php echo e($res->marks); ?>

                        </div>
                        <?php if(!empty($res->session)): ?>
                            <small style="display: block; margin-top: 10px; color: #64748b; font-size: 12px; font-weight: 600;">
                                Session <?php echo e($res->session); ?>

                            </small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="home-section home-section-soft">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Why Choose Us</span>
                <h2 class="section-title">Academic excellence centered on the student</h2>
                <p class="section-text">A modern learning environment combining expert teaching with disciplined practice.</p>
            </div>

            <div class="feature-grid">
                <?php $__currentLoopData = $whyChooseItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="feature-card">
                        <div class="feature-icon-wrap">
                            <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['heading']); ?>">
                        </div>
                        <h3 class="feature-title"><?php echo e($item['heading']); ?></h3>
                        <p class="feature-description"><?php echo e($item['description']); ?></p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="site-container about-grid">
            <div class="about-image-wrap">
                <img class="about-image"
                       src="<?php echo e($aboutImage); ?>"
                       alt="About our institute">

                <div class="about-experience">
                    <strong><?php echo e($sample($data_counter->counter1 ?? null, '1500+')); ?></strong>
                    <span>Students coached for academic & competitive success</span>
                </div>
            </div>

            <div class="about-copy">
                <span class="section-kicker">About Our Academy</span>

                <h2 class="section-title">
                    <?php echo e($aboutHeading); ?>

                </h2>

                <p class="about-description">
                    <?php echo e($aboutDescription); ?>

                </p>

                <ul class="about-points">
                    <li class="about-point">
                        <span class="about-check">✓</span>
                        <?php echo e($sample($home_aboutus->point1 ?? null, 'Concept-driven interactive classroom sessions')); ?>

                    </li>
                    <li class="about-point">
                        <span class="about-check">✓</span>
                        <?php echo e($sample($home_aboutus->point2 ?? null, 'Personalized doubt clearing & weekly test series')); ?>

                    </li>
                    <li class="about-point">
                        <span class="about-check">✓</span>
                        <?php echo e($sample($home_aboutus->point3 ?? null, 'Detailed performance analytics & parent-teacher guidance')); ?>

                    </li>
                </ul>

                <div class="hero-actions">
                    <a href="<?php echo e(url('about-us')); ?>" class="btn btn-primary">Know More About Us</a>
                </div>
            </div>
        </div>
    </section>

    <section class="counter-section-modern">
        <div class="site-container counter-grid">
            <?php $__currentLoopData = $counters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $counter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="counter-card">
                    <div class="counter-value">
                        <?php echo e($counter['value']); ?>

                    </div>
                    <div class="counter-heading"><?php echo e($counter['heading']); ?></div>
                    <div class="counter-description"><?php echo e($counter['description']); ?></div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section class="home-section">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Watch Us In Action</span>
                <h2 class="section-title">
                    <?php echo e($watchHeading); ?>

                </h2>
                <p class="section-text">Explore our modern classrooms, teaching methods, and student learning environment.</p>
            </div>

            <?php
                $videoItems = [];
                if (!empty($home_watchus->video_url)) {
                    $videoItems[] = [
                        'url' => $home_watchus->video_url,
                        'tag' => 'Campus & Classroom',
                        'title' => 'Interactive Learning Environment',
                        'desc' => 'Discover our state-of-the-art facilities, supportive atmosphere, and dedicated classroom experience.'
                    ];
                }
                if (!empty($home_watchus->video_url2)) {
                    $videoItems[] = [
                        'url' => $home_watchus->video_url2,
                        'tag' => 'Expert Lectures',
                        'title' => 'Focused Concept Clarity',
                        'desc' => 'Watch our experienced faculty simplify core subjects with clear explanations and personalized mentoring.'
                    ];
                }
                if (!empty($home_watchus->video_url3)) {
                    $videoItems[] = [
                        'url' => $home_watchus->video_url3,
                        'tag' => 'Student Growth',
                        'title' => 'Guidance & Practical Sessions',
                        'desc' => 'Explore hands-on doubt solving, interactive discussions, and continuous academic achievement.'
                    ];
                }
                $vCount = count($videoItems);
            ?>

            <?php if($vCount > 0): ?>
                <div class="video-grid" style="<?php echo e($vCount == 1 ? 'grid-template-columns: 1fr; max-width: 760px; margin: 0 auto;' : ($vCount == 2 ? 'grid-template-columns: repeat(2, minmax(0, 1fr)); max-width: 900px; margin: 0 auto;' : '')); ?>">
                    <?php $__currentLoopData = $videoItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="video-card">
                            <div class="video-card-media">
                                <iframe src="<?php echo e($item['url']); ?>"
                                        title="<?php echo e($item['title']); ?>"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen></iframe>
                            </div>
                            <div class="video-card-body">
                                <span class="video-card-tag">
                                    <span style="font-size:10px; color:var(--primary);">&#9658;</span> <?php echo e($item['tag']); ?>

                                </span>
                                <h3 class="video-card-title"><?php echo e($item['title']); ?></h3>
                                <p class="video-card-desc"><?php echo e($item['desc']); ?></p>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="video-card" style="max-width: 760px; margin: 0 auto;">
                    <div class="video-placeholder">
                        <div>
                            <div class="video-placeholder-icon">▶</div>
                            <h3>Institute video will appear here</h3>
                            <p>Embed YouTube video URLs from the admin dashboard.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="home-section home-section-soft">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Latest Articles</span>
                <h2 class="section-title">News, insights & educational updates</h2>
                <p class="section-text">Stay informed with recent tips, strategies, and announcements.</p>
            </div>

            <div class="blog-grid">
                <?php $__currentLoopData = $displayBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="blog-card">
                        <img class="blog-image"
                               src="<?php echo e($sample($data->banner ?? null, 'https://placehold.co/640x420')); ?>"
                               alt="<?php echo e($data->heading ?? 'Update'); ?>">

                        <div class="blog-body">
                            <div class="blog-heading">
                                <?php echo e(\Illuminate\Support\Str::limit($data->heading ?? 'Update', 34)); ?>

                            </div>

                            <h3 class="blog-title">
                                <?php echo e(\Illuminate\Support\Str::limit(strip_tags($data->desceription ?? 'Read the latest post from our institute.'), 80)); ?>

                            </h3>

                            <?php if(!empty($data->blog_slug)): ?>
                                <a class="blog-link" href="<?php echo e(url('blog-view/' . $data->blog_slug)); ?>">
                                    Read Article →
                                </a>
                            <?php else: ?>
                                <button type="button" class="blog-link-button" data-open-enquiry>
                                    Learn More →
                                </button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="site-container">
            <div class="cta-card">
                <div>
                    <h2>Ready to start your preparation?</h2>
                    <p>Connect with our expert faculty to discuss courses, schedules, and scholarship batches.</p>
                </div>

                <button type="button" class="btn btn-primary" data-open-enquiry>
                    Enquiry Now
                </button>
            </div>
        </div>
    </section>

    <input type="hidden" id="affiliate_id" value="<?php echo e($affiliateId); ?>">
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = Array.from(document.querySelectorAll('.hero-slide'));
    const dots = Array.from(document.querySelectorAll('.slider-dot'));
    let currentSlide = 0;
    let sliderTimer = null;

    function showSlide(index) {
        if (!slides.length) return;

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach(function (slide, slideIndex) {
            slide.classList.toggle('active', slideIndex === currentSlide);
        });

        dots.forEach(function (dot, dotIndex) {
            dot.classList.toggle('active', dotIndex === currentSlide);
        });
    }

    function startSlider() {
        if (slides.length <= 1) return;

        sliderTimer = window.setInterval(function () {
            showSlide(currentSlide + 1);
        }, 4500);
    }

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            window.clearInterval(sliderTimer);
            showSlide(Number(dot.dataset.slide));
            startSlider();
        });
    });

    showSlide(0);
    startSlider();

    function randomString(length) {
        const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let result = '';

        for (let index = 0; index < length; index++) {
            result += characters.charAt(Math.floor(Math.random() * characters.length));
        }

        return result;
    }

    function getVisitorSession() {
        const key = 'instituteVisitorSession';
        const stored = localStorage.getItem(key);

        if (stored) {
            try {
                const parsed = JSON.parse(stored);

                if (parsed.expires > Date.now()) {
                    return parsed.value;
                }
            } catch (error) {
                localStorage.removeItem(key);
            }
        }

        const session = {
            value: randomString(12),
            expires: Date.now() + (15 * 60 * 1000)
        };

        localStorage.setItem(key, JSON.stringify(session));

        return session.value;
    }

    const affiliateId = document.getElementById('affiliate_id')?.value;

    if (affiliateId) {
        const visitorData = new FormData();
        visitorData.append('_token', '<?php echo e(csrf_token()); ?>');
        visitorData.append('session_name', getVisitorSession());
        visitorData.append('affiliate_id', affiliateId);

        fetch('<?php echo e(url('visitors_count')); ?>', {
            method: 'POST',
            body: visitorData,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).catch(function () {
            // Silently complete visitor tracking
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\meshw\Downloads\VCEC\public_html\resources\views/welcome.blade.php ENDPATH**/ ?>