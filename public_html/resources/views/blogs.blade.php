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

$pageTitle = !empty($metaDetails->title_blog)
    ? $metaDetails->title_blog
    : 'Computer Education & Career Blog | VCEC';

$pageDescription = !empty($metaDetails->description_blog)
    ? $metaDetails->description_blog
    : 'Read latest articles on ADCA diploma, Tally Prime accounting jobs, web development careers, and typing speed tips.';

$blogCollection = collect($blogs ?? [])->filter(function ($item) {
    return !is_null($item);
})->values();

if ($blogCollection->isEmpty()) {
    $blogCollection = collect([
        (object) [
            'heading' => 'Why ADCA is the Most Demanded Computer Diploma in 2026',
            'blog_slug' => '',
            'banner' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80',
            'short_description' => 'Discover how the 1-Year Advanced Diploma in Computer Applications opens high-paying career doors in IT, management, and corporate offices.',
            'created_at' => now()->subDays(2),
            'is_sample' => true,
        ],
        (object) [
            'heading' => 'How Learning Tally Prime with GST Can Launch Your Accounting Career',
            'blog_slug' => '',
            'banner' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=600&q=80',
            'short_description' => 'Practical GST returns, e-way bills, and computerized ledger management are essential accounting skills demanded by businesses.',
            'created_at' => now()->subDays(5),
            'is_sample' => true,
        ],
        (object) [
            'heading' => 'Top Computer & Coding Skills Students Must Learn Today',
            'blog_slug' => '',
            'banner' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=600&q=80',
            'short_description' => 'From Python and Full Stack Web Development to Data Analytics, explore the most rewarding career pathways in tech.',
            'created_at' => now()->subDays(8),
            'is_sample' => true,
        ],
        (object) [
            'heading' => 'Why Typing Speed and CCC Certification Are Crucial for Government Jobs',
            'blog_slug' => '',
            'banner' => 'https://images.unsplash.com/photo-1587614382346-4ec70e388b28?auto=format&fit=crop&w=600&q=80',
            'short_description' => 'Learn why bilingual typing certification and government-recognized computer diplomas give you a decisive edge in competitive exams.',
            'created_at' => now()->subDays(12),
            'is_sample' => true,
        ],
    ]);
}

$featuredBlog = $blogCollection->first();
$remainingBlogs = $blogCollection->skip(1)->values();
@endphp

@section('canonical', url()->current())
@section('title', ucwords($pageTitle))
@section('description', $pageDescription)

@if(($metaDetails->indexing_blog ?? 0) == 1)
    @section('robots', 'index,follow')
@else
    @section('robots', 'noindex,nofollow')
@endif

@push('styles')
<style>
    .blog-page {
        overflow: hidden;
        background:
            radial-gradient(circle at 10% 4%, color-mix(in srgb, var(--primary) 9%, transparent), transparent 24%),
            linear-gradient(180deg, #ffffff 0%, #f7f9fc 100%);
    }

    .blog-hero {
        position: relative;
        padding: 78px 0 70px;
        overflow: hidden;
        background:
            radial-gradient(circle at 12% 14%, color-mix(in srgb, var(--primary) 18%, transparent), transparent 30%),
            linear-gradient(135deg, #ffffff 0%, #f5f7fb 100%);
    }

    .blog-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background-image: radial-gradient(rgba(23,32,51,.08) 1px, transparent 1px);
        background-size: 28px 28px;
        mask-image: linear-gradient(to bottom, black, transparent 78%);
    }

    .blog-hero-grid {
        position: relative;
        display: grid;
        grid-template-columns: 1.02fr .98fr;
        align-items: center;
        gap: 58px;
    }

    .blog-kicker {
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

    .blog-kicker-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary);
        box-shadow: 0 0 0 6px color-mix(in srgb, var(--primary) 12%, transparent);
    }

    .blog-hero-title {
        margin-top: 22px;
        color: var(--heading);
        font-size: clamp(42px, 5vw, 68px);
        line-height: 1.04;
        letter-spacing: -.055em;
    }

    .blog-hero-text {
        max-width: 650px;
        margin-top: 20px;
        color: var(--muted);
        font-size: 17px;
        line-height: 1.8;
    }

    .blog-hero-actions {
        margin-top: 28px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .blog-hero-points {
        margin-top: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        color: #475467;
        font-size: 13px;
        font-weight: 600;
    }

    .blog-hero-point {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .blog-hero-point span {
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        color: #ffffff;
        background: var(--primary);
        font-size: 12px;
    }

    .featured-card {
        position: relative;
        min-height: 440px;
        overflow: hidden;
        border-radius: 30px;
        box-shadow: 0 30px 80px rgba(16,24,40,.18);
        background: #172033;
    }

    .featured-card img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .featured-card::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background:
            linear-gradient(180deg, rgba(9,17,31,.08), rgba(9,17,31,.82)),
            linear-gradient(135deg, color-mix(in srgb, var(--primary) 24%, transparent), transparent 50%);
    }

    .featured-content {
        position: absolute;
        left: 30px;
        right: 30px;
        bottom: 30px;
        z-index: 2;
        color: #ffffff;
    }

    .featured-label {
        display: inline-flex;
        padding: 7px 11px;
        border: 1px solid rgba(255,255,255,.20);
        border-radius: 999px;
        background: rgba(255,255,255,.10);
        backdrop-filter: blur(8px);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .featured-title {
        margin-top: 15px;
        color: #ffffff;
        font-size: 31px;
        line-height: 1.24;
        letter-spacing: -.03em;
    }

    .featured-meta {
        margin-top: 14px;
        color: rgba(255,255,255,.78);
        font-size: 12px;
        font-weight: 600;
    }

    .blogs-section {
        padding: 88px 0;
    }

    .section-heading {
        max-width: 760px;
        margin: 0 auto 44px;
        text-align: center;
    }

    .section-kicker {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: var(--primary);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .section-kicker::before,
    .section-kicker::after {
        content: "";
        width: 26px;
        height: 3px;
        border-radius: 999px;
        background: var(--primary);
    }

    .section-title {
        margin-top: 14px;
        color: var(--heading);
        font-size: clamp(34px, 4vw, 52px);
        line-height: 1.12;
        letter-spacing: -.045em;
    }

    .section-description {
        margin-top: 14px;
        color: var(--muted);
        font-size: 15px;
        line-height: 1.8;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: 24px;
    }

    .blog-card {
        min-height: 100%;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        border: 1px solid color-mix(in srgb, var(--primary) 12%, var(--border));
        border-radius: 22px;
        background:
            radial-gradient(circle at 100% 0%, color-mix(in srgb, var(--primary) 12%, transparent), transparent 36%),
            linear-gradient(145deg, #ffffff 0%, color-mix(in srgb, var(--primary) 4%, #ffffff) 100%);
        box-shadow: 0 14px 38px rgba(16,24,40,.08);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .blog-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 24px 54px rgba(16,24,40,.13);
    }

    .blog-image-wrap {
        position: relative;
        height: 230px;
        overflow: hidden;
        background: #edf0f7;
    }

    .blog-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .45s ease;
    }

    .blog-card:hover .blog-image {
        transform: scale(1.05);
    }

    .blog-category {
        position: absolute;
        left: 16px;
        top: 16px;
        padding: 7px 11px;
        border-radius: 999px;
        color: #ffffff;
        background: rgba(15,23,42,.82);
        backdrop-filter: blur(8px);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .blog-content {
        flex: 1;
        padding: 22px;
        display: flex;
        flex-direction: column;
    }

    .blog-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 600;
    }

    .blog-title {
        margin-top: 12px;
        color: var(--heading);
        font-size: 21px;
        line-height: 1.35;
    }

    .blog-excerpt {
        min-height: 72px;
        margin-top: 11px;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.75;
    }

    .blog-footer {
        margin-top: auto;
        padding-top: 18px;
        border-top: 1px solid var(--border);
    }

    .blog-link {
        padding: 0;
        border: 0;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--primary);
        background: transparent;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
    }

    .blog-cta-section {
        padding: 0 0 36px;
    }

    .blog-cta-card {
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

    .blog-cta-card h2 {
        color: #ffffff;
        font-size: clamp(28px, 4vw, 42px);
    }

    .blog-cta-card p {
        max-width: 620px;
        margin-top: 10px;
        color: rgba(255,255,255,.80);
    }

    @media (max-width: 1050px) {
        .blog-hero-grid {
            grid-template-columns: 1fr;
        }

        .featured-card {
            max-width: 760px;
            width: 100%;
        }

        .blog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 720px) {
        .blog-hero {
            padding: 56px 0 52px;
        }

        .featured-card {
            min-height: 390px;
        }

        .featured-title {
            font-size: 25px;
        }

        .blogs-section {
            padding: 68px 0;
        }

        .blog-grid {
            grid-template-columns: 1fr;
        }

        .blog-cta-card {
            padding: 34px 24px;
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('main-content')
<div class="blog-page">

    <section class="blog-hero">
        <div class="site-container blog-hero-grid">
            <div>
                <div class="blog-kicker">
                    <span class="blog-kicker-dot"></span>
                    Institute Insights
                </div>

                <h1 class="blog-hero-title">Ideas, guidance and updates for better learning</h1>

                <p class="blog-hero-text">
                    Explore student guidance, learning tips, career advice, institute updates and practical educational insights from {{ $businessName }}.
                </p>

                <div class="blog-hero-actions">
                    <a href="#latestBlogs" class="btn btn-primary">Read Latest Articles</a>
                    <button type="button" class="btn btn-secondary" data-open-enquiry>Ask a Question</button>
                </div>

                <div class="blog-hero-points">
                    <div class="blog-hero-point">
                        <span>✓</span>
                        Student Guidance
                    </div>
                    <div class="blog-hero-point">
                        <span>✓</span>
                        Career Tips
                    </div>
                    <div class="blog-hero-point">
                        <span>✓</span>
                        Institute Updates
                    </div>
                </div>
            </div>

            @if($featuredBlog)
                <article class="featured-card">
                    <img
                        src="{{ !empty($featuredBlog->banner) ? $featuredBlog->banner : 'https://partner.digitalclassworld.com/storage/blogs/6479be6108f54.png' }}"
                        alt="{{ $featuredBlog->heading ?? 'Featured article' }}"
                    >

                    <div class="featured-content">
                        <span class="featured-label">Featured Article</span>

                        <h2 class="featured-title">
                            {{ \Illuminate\Support\Str::limit($featuredBlog->heading ?? 'Latest institute update', 82) }}
                        </h2>

                        <div class="featured-meta">
                            {{ !empty($featuredBlog->created_at)
                                ? \Carbon\Carbon::parse($featuredBlog->created_at)->format('d M Y')
                                : now()->format('d M Y') }}
                        </div>
                    </div>

                    @if(!empty($featuredBlog->blog_slug))
                        <a
                            href="{{ url('blog-view/' . $featuredBlog->blog_slug) }}"
                            aria-label="{{ $featuredBlog->heading ?? 'Read featured article' }}"
                            style="position:absolute;inset:0;z-index:3;"
                        ></a>
                    @endif
                </article>
            @endif
        </div>
    </section>

    <section class="blogs-section" id="latestBlogs">
        <div class="site-container">
            <div class="section-heading">
                <span class="section-kicker">Latest Articles</span>
                <h2 class="section-title">Explore our latest stories and learning resources</h2>
                <p class="section-description">
                    Helpful content created for students, parents and learners who want to make better academic and career decisions.
                </p>
            </div>

            <div class="blog-grid">
                @foreach($remainingBlogs->isNotEmpty() ? $remainingBlogs : $blogCollection as $data)
                    @php
                        $blogDate = !empty($data->created_at)
                            ? \Carbon\Carbon::parse($data->created_at)->format('d M Y')
                            : now()->format('d M Y');

                        $blogExcerpt = $data->short_description
                            ?? $data->description
                            ?? $data->short_desc
                            ?? 'Read useful guidance, practical ideas and institute updates designed for students and learners.';
                    @endphp

                    <article class="blog-card">
                        <div class="blog-image-wrap">
                            <img
                                class="blog-image"
                                src="{{ !empty($data->banner) ? $data->banner : 'https://partner.digitalclassworld.com/storage/blogs/6479be6108f54.png' }}"
                                alt="{{ $data->heading ?? 'Blog article' }}"
                            >

                            <span class="blog-category">Education</span>
                        </div>

                        <div class="blog-content">
                            <div class="blog-meta">
                                <span>{{ $blogDate }}</span>
                                <span>5 min read</span>
                            </div>

                            <h2 class="blog-title">
                                {{ \Illuminate\Support\Str::limit($data->heading ?? 'Institute Blog Article', 68) }}
                            </h2>

                            <p class="blog-excerpt">
                                {{ \Illuminate\Support\Str::limit(strip_tags($blogExcerpt), 125) }}
                            </p>

                            <div class="blog-footer">
                                @if(!empty($data->blog_slug))
                                    <a href="{{ url('blog-view/' . $data->blog_slug) }}" class="blog-link">
                                        Read Article →
                                    </a>
                                @else
                                    <button type="button" class="blog-link" data-open-enquiry>
                                        Learn More →
                                    </button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="blog-cta-section">
        <div class="site-container">
            <div class="blog-cta-card">
                <div>
                    <h2>Need guidance choosing the right course?</h2>
                    <p>Connect with our team and get personalised support for your learning goals.</p>
                </div>

                <button type="button" class="btn btn-secondary" data-open-enquiry>
                    Talk to Our Team
                </button>
            </div>
        </div>
    </section>

</div>
@endsection
