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

$pageTitle = !empty($metaDetails->title_gallery) ? $metaDetails->title_gallery : 'Campus & Computer Lab Gallery | VCEC';
$pageDescription = !empty($metaDetails->description_gallery) ? $metaDetails->description_gallery : 'Explore memorable moments, student practical classes, computer labs, classrooms, and achievements at VCEC.';

$galleryItems = collect($gallary ?? [])->filter(function ($item) {
    return !is_null($item) && !empty($item->picture);
})->values();

if ($galleryItems->isEmpty()) {
    $galleryItems = collect([
        (object) ['picture' => 'https://partner.digitalclassworld.com/storage/blogs/6479be6108f54.png', 'title' => 'Student Activity'],
        (object) ['picture' => 'https://partner.digitalclassworld.com/storage/homepage/aboutpage/6462191d752fc.jpg', 'title' => 'Classroom Learning'],
        (object) ['picture' => 'https://partner.digitalclassworld.com/storage/blogs/6479be6108f54.png', 'title' => 'Institute Event'],
        (object) ['picture' => 'https://partner.digitalclassworld.com/storage/homepage/aboutpage/6462191d752fc.jpg', 'title' => 'Practical Session'],
        (object) ['picture' => 'https://partner.digitalclassworld.com/storage/blogs/6479be6108f54.png', 'title' => 'Student Achievement'],
        (object) ['picture' => 'https://partner.digitalclassworld.com/storage/homepage/aboutpage/6462191d752fc.jpg', 'title' => 'Learning Environment'],
    ]);
}
@endphp

@section('canonical', url()->current())
@section('title', 'Gallery | VCEC - Vidhyarthi Career Education Center')
@section('description', $pageDescription)
@section('robots', 'index,follow')

@push('styles')
<style>
.gallery-page{
    overflow:hidden;
    background:
        radial-gradient(circle at 10% 4%,color-mix(in srgb,var(--primary) 9%,transparent),transparent 24%),
        linear-gradient(180deg,#fff 0%,#f7f9fc 100%);
}
.gallery-hero{
    position:relative;
    padding:78px 0 70px;
    overflow:hidden;
    background:
        radial-gradient(circle at 12% 14%,color-mix(in srgb,var(--primary) 18%,transparent),transparent 30%),
        linear-gradient(135deg,#fff 0%,#f5f7fb 100%);
}
.gallery-hero:before{
    content:"";
    position:absolute;
    inset:0;
    pointer-events:none;
    background-image:radial-gradient(rgba(23,32,51,.08) 1px,transparent 1px);
    background-size:28px 28px;
    mask-image:linear-gradient(to bottom,black,transparent 78%);
}
.gallery-hero-grid{
    position:relative;
    display:grid;
    grid-template-columns:1.05fr .95fr;
    align-items:center;
    gap:58px;
}
.gallery-kicker{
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
.gallery-kicker-dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:var(--primary);
    box-shadow:0 0 0 6px color-mix(in srgb,var(--primary) 12%,transparent);
}
.gallery-hero-title{
    margin-top:22px;
    color:var(--heading);
    font-size:clamp(42px,5vw,68px);
    line-height:1.04;
    letter-spacing:-.055em;
}
.gallery-hero-text{
    max-width:650px;
    margin-top:20px;
    color:var(--muted);
    font-size:17px;
    line-height:1.8;
}
.gallery-hero-actions{
    margin-top:28px;
    display:flex;
    flex-wrap:wrap;
    gap:12px;
}
.gallery-points{
    margin-top:30px;
    display:flex;
    flex-wrap:wrap;
    gap:18px;
    color:#475467;
    font-size:13px;
    font-weight:600;
}
.gallery-point{
    display:inline-flex;
    align-items:center;
    gap:8px;
}
.gallery-point span{
    width:24px;
    height:24px;
    display:grid;
    place-items:center;
    border-radius:50%;
    color:#fff;
    background:var(--primary);
    font-size:12px;
}
.gallery-hero-card{
    position:relative;
    min-height:410px;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 30px 80px rgba(16,24,40,.18);
    background:#172033;
}
.gallery-hero-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    position:absolute;
    inset:0;
}
.gallery-hero-card:before{
    content:"";
    position:absolute;
    inset:0;
    z-index:1;
    background:
        linear-gradient(180deg,rgba(9,17,31,.06),rgba(9,17,31,.74)),
        linear-gradient(135deg,color-mix(in srgb,var(--primary) 22%,transparent),transparent 50%);
}
.gallery-hero-overlay{
    position:absolute;
    left:30px;
    right:30px;
    bottom:30px;
    z-index:2;
    color:#fff;
}
.gallery-hero-overlay span{
    display:inline-flex;
    padding:7px 11px;
    border:1px solid rgba(255,255,255,.2);
    border-radius:999px;
    background:rgba(255,255,255,.1);
    backdrop-filter:blur(8px);
    font-size:11px;
    font-weight:700;
    letter-spacing:.1em;
    text-transform:uppercase;
}
.gallery-hero-overlay h2{
    margin-top:14px;
    color:#fff;
    font-size:30px;
    line-height:1.24;
}
.gallery-section{
    padding:88px 0;
}
.section-heading{
    max-width:760px;
    margin:0 auto 44px;
    text-align:center;
}
.section-kicker{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    color:var(--primary);
    font-size:12px;
    font-weight:700;
    letter-spacing:.14em;
    text-transform:uppercase;
}
.section-kicker:before,
.section-kicker:after{
    content:"";
    width:26px;
    height:3px;
    border-radius:999px;
    background:var(--primary);
}
.section-title{
    margin-top:14px;
    color:var(--heading);
    font-size:clamp(34px,4vw,52px);
    line-height:1.12;
    letter-spacing:-.045em;
}
.section-description{
    margin-top:14px;
    color:var(--muted);
    font-size:15px;
    line-height:1.8;
}
.gallery-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:22px;
}
.gallery-card{
    position:relative;
    min-height:300px;
    overflow:hidden;
    border-radius:22px;
    cursor:pointer;
    background:#edf0f7;
    box-shadow:0 14px 38px rgba(16,24,40,.08);
    transition:transform .25s ease,box-shadow .25s ease;
}
.gallery-card:hover{
    transform:translateY(-7px);
    box-shadow:0 24px 54px rgba(16,24,40,.14);
}
.gallery-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:transform .45s ease;
}
.gallery-card:hover img{
    transform:scale(1.06);
}
.gallery-card:before{
    content:"";
    position:absolute;
    inset:0;
    z-index:1;
    background:linear-gradient(180deg,transparent 42%,rgba(10,18,32,.78));
}
.gallery-card-content{
    position:absolute;
    left:20px;
    right:20px;
    bottom:20px;
    z-index:2;
    color:#fff;
}
.gallery-card-content h3{
    color:#fff;
    font-size:20px;
}
.gallery-card-content span{
    display:block;
    margin-top:5px;
    color:rgba(255,255,255,.76);
    font-size:12px;
}
.gallery-view-icon{
    position:absolute;
    right:16px;
    top:16px;
    z-index:2;
    width:42px;
    height:42px;
    display:grid;
    place-items:center;
    border:1px solid rgba(255,255,255,.18);
    border-radius:13px;
    color:#fff;
    background:rgba(15,23,42,.56);
    backdrop-filter:blur(8px);
}
.gallery-view-icon svg{
    width:20px;
    height:20px;
}
.gallery-cta-section{
    padding:0 0 36px;
}
.gallery-cta-card{
    padding:46px;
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
.gallery-cta-card h2{
    color:#fff;
    font-size:clamp(28px,4vw,42px);
}
.gallery-cta-card p{
    max-width:620px;
    margin-top:10px;
    color:rgba(255,255,255,.80);
}
.image-lightbox{
    position:fixed;
    inset:0;
    z-index:1400;
    display:none;
    align-items:center;
    justify-content:center;
    padding:24px;
    background:rgba(8,14,25,.82);
    backdrop-filter:blur(8px);
}
.image-lightbox.show{
    display:flex;
}
.lightbox-dialog{
    position:relative;
    width:min(1100px,100%);
    max-height:90vh;
    border-radius:22px;
    overflow:hidden;
    background:#111827;
    box-shadow:0 30px 100px rgba(0,0,0,.4);
}
.lightbox-image{
    display:block;
    width:100%;
    max-height:90vh;
    object-fit:contain;
    background:#111827;
}
.lightbox-close,
.lightbox-nav{
    position:absolute;
    z-index:2;
    border:1px solid rgba(255,255,255,.18);
    color:#fff;
    background:rgba(15,23,42,.62);
    backdrop-filter:blur(8px);
    cursor:pointer;
}
.lightbox-close{
    right:16px;
    top:16px;
    width:44px;
    height:44px;
    border-radius:13px;
    font-size:24px;
}
.lightbox-nav{
    top:50%;
    width:46px;
    height:56px;
    border-radius:14px;
    transform:translateY(-50%);
    font-size:26px;
}
.lightbox-prev{left:16px}
.lightbox-next{right:16px}
@media(max-width:1050px){
    .gallery-hero-grid{grid-template-columns:1fr}
    .gallery-hero-card{max-width:760px;width:100%}
    .gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:720px){
    .gallery-hero{padding:56px 0 52px}
    .gallery-hero-card{min-height:360px}
    .gallery-section{padding:68px 0}
    .gallery-grid{grid-template-columns:1fr}
    .gallery-card{min-height:280px}
    .gallery-cta-card{
        padding:34px 24px;
        align-items:flex-start;
        flex-direction:column;
    }
}
</style>
@endpush

@section('main-content')
<div class="gallery-page">

<section class="gallery-hero">
    <div class="site-container gallery-hero-grid">
        <div>
            <div class="gallery-kicker">
                <span class="gallery-kicker-dot"></span>
                Institute Gallery
            </div>

            <h1 class="gallery-hero-title">Moments that reflect learning, growth and achievement</h1>

            <p class="gallery-hero-text">
                Explore classroom activities, student events, practical sessions, celebrations and memorable moments from {{ $businessName }}.
            </p>

            <div class="gallery-hero-actions">
                <a href="#galleryListing" class="btn btn-primary">Explore Gallery</a>
                <button type="button" class="btn btn-secondary" data-open-enquiry>Visit Our Institute</button>
            </div>

            <div class="gallery-points">
                <div class="gallery-point"><span>✓</span>Student Activities</div>
                <div class="gallery-point"><span>✓</span>Events & Celebrations</div>
                <div class="gallery-point"><span>✓</span>Practical Learning</div>
            </div>
        </div>

        <div class="gallery-hero-card">
            <img src="{{ $galleryItems->first()->picture }}" alt="Featured gallery image">
            <div class="gallery-hero-overlay">
                <span>Featured Moment</span>
                <h2>Discover life and learning inside our institute</h2>
            </div>
        </div>
    </div>
</section>

<section class="gallery-section" id="galleryListing">
    <div class="site-container">
        <div class="section-heading">
            <span class="section-kicker">Our Gallery</span>
            <h2 class="section-title">A glimpse into our institute community</h2>
            <p class="section-description">
                Browse through memorable moments from classrooms, events, workshops and student achievements.
            </p>
        </div>

        <div class="gallery-grid">
            @foreach($galleryItems as $index => $data)
                <article
                    class="gallery-card"
                    data-gallery-index="{{ $index }}"
                    data-gallery-image="{{ $data->picture }}"
                    tabindex="0"
                    role="button"
                    aria-label="Open gallery image {{ $index + 1 }}"
                >
                    <img
                        src="{{ $data->picture }}"
                        alt="{{ $data->title ?? ('Gallery image ' . ($index + 1)) }}"
                        loading="lazy"
                    >

                    <span class="gallery-view-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                            <path d="M11 8v6M8 11h6"></path>
                        </svg>
                    </span>

                    <div class="gallery-card-content">
                        <h3>{{ $data->title ?? 'Institute Moment' }}</h3>
                        <span>Click to view image</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="gallery-cta-section">
    <div class="site-container">
        <div class="gallery-cta-card">
            <div>
                <h2>Want to experience our institute in person?</h2>
                <p>Connect with our team to schedule a visit or learn more about admissions and courses.</p>
            </div>

            <button type="button" class="btn btn-secondary" data-open-enquiry>
                Contact Our Team
            </button>
        </div>
    </div>
</section>

</div>

<div class="image-lightbox" id="imageLightbox" aria-hidden="true">
    <div class="lightbox-dialog" role="dialog" aria-modal="true" aria-label="Gallery image preview">
        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close">×</button>
        <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous image">‹</button>
        <img class="lightbox-image" id="lightboxImage" src="" alt="Gallery preview">
        <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next image">›</button>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const galleryCards = Array.from(document.querySelectorAll('[data-gallery-image]'));
    const lightbox = document.getElementById('imageLightbox');
    const lightboxImage = document.getElementById('lightboxImage');
    const closeButton = document.getElementById('lightboxClose');
    const previousButton = document.getElementById('lightboxPrev');
    const nextButton = document.getElementById('lightboxNext');

    let currentIndex = 0;

    function openLightbox(index) {
        if (!galleryCards.length) return;

        currentIndex = index;
        lightboxImage.src = galleryCards[currentIndex].dataset.galleryImage;
        lightbox.classList.add('show');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('show');
        lightbox.setAttribute('aria-hidden', 'true');
        lightboxImage.src = '';
        document.body.style.overflow = '';
    }

    function showPrevious() {
        currentIndex = (currentIndex - 1 + galleryCards.length) % galleryCards.length;
        lightboxImage.src = galleryCards[currentIndex].dataset.galleryImage;
    }

    function showNext() {
        currentIndex = (currentIndex + 1) % galleryCards.length;
        lightboxImage.src = galleryCards[currentIndex].dataset.galleryImage;
    }

    galleryCards.forEach(function (card, index) {
        card.addEventListener('click', function () {
            openLightbox(index);
        });

        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openLightbox(index);
            }
        });
    });

    closeButton?.addEventListener('click', closeLightbox);
    previousButton?.addEventListener('click', showPrevious);
    nextButton?.addEventListener('click', showNext);

    lightbox?.addEventListener('click', function (event) {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (!lightbox?.classList.contains('show')) return;

        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowLeft') showPrevious();
        if (event.key === 'ArrowRight') showNext();
    });
});
</script>
@endpush
