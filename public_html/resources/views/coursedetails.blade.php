@extends('layouts.master')

@php
    use Illuminate\Support\Str;

    /*
    |--------------------------------------------------------------------------
    | COURSE DATA
    |--------------------------------------------------------------------------
    */

    $courseData = collect($course_preview ?? [])->first();

    $sellerData = $selller_data ?? null;

    $courseTitle = $courseData->course_name ?? 'Course Details';

    $courseDescription = $courseData->description
        ?? 'Explore this course and start your learning journey with us.';

    $courseImage = $courseData->thumbnail ?? '';

    /*
    |--------------------------------------------------------------------------
    | PRICE
    |--------------------------------------------------------------------------
    */

    $fullAmount = $courseData->price ?? null;
    $discount = $courseData->discount ?? 0;

    $sellPrice = $fullAmount;

    if (!empty($fullAmount) && !empty($discount)) {
        $sellPrice = $fullAmount - (($fullAmount * $discount) / 100);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATED COURSES
    |--------------------------------------------------------------------------
    */

    $relatedCourses = collect($courseall ?? [])
        ->filter(function ($item) use ($courseData) {
            if (!$courseData) {
                return true;
            }

            return (int) ($item->id ?? 0) !== (int) ($courseData->id ?? 0);
        })
        ->take(12)
        ->values();

@endphp


@section('title', ucwords($courseTitle))

@section('description', Str::limit(strip_tags($courseDescription), 155))

@section('robots', 'index, follow')


@section('main-content')

<style>

/* ==========================================================================
   MAIN PAGE
   ========================================================================== */

.course-detail-page {
    background: #f5f7fb;
    min-height: 100vh;
    color: #172033;
}

.course-detail-page * {
    box-sizing: border-box;
}

.detail-container {
    width: calc(100% - 40px);
    max-width: 1200px;
    margin: auto;
}


/* ==========================================================================
   HERO
   ========================================================================== */

.course-hero {
    position: relative;
    overflow: hidden;
    padding: 75px 0 145px;
    background:
        radial-gradient(
            circle at 85% 20%,
            rgba(59,130,246,.25),
            transparent 30%
        ),
        linear-gradient(
            135deg,
            #07152f 0%,
            #0d2852 100%
        );
}

.course-hero::before {
    content: "";
    position: absolute;
    width: 430px;
    height: 430px;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 50%;
    right: -180px;
    top: -220px;
}

.course-hero::after {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    border: 1px solid rgba(255,255,255,.06);
    border-radius: 50%;
    left: -200px;
    bottom: -230px;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.breadcrumb-area {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 25px;
    color: rgba(255,255,255,.55);
    font-size: 13px;
}

.breadcrumb-area a {
    color: rgba(255,255,255,.72);
    text-decoration: none;
}

.breadcrumb-area a:hover {
    color: #fff;
}

.breadcrumb-area i {
    font-size: 9px;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    margin-bottom: 20px;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 50px;
    background: rgba(255,255,255,.08);
    color: #dbeafe;
    font-size: 11px;
    font-weight: 700;
}

.hero-badge span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #60a5fa;
}

.hero-content h1 {
    max-width: 850px;
    margin: 0 0 18px;
    color: #fff;
    font-size: clamp(34px, 5vw, 54px);
    line-height: 1.12;
    font-weight: 800;
    letter-spacing: -1px;
}

.hero-content p {
    max-width: 760px;
    margin: 0;
    color: rgba(255,255,255,.72);
    font-size: 15px;
    line-height: 1.8;
}


/* ==========================================================================
   MAIN AREA
   ========================================================================== */

.course-main {
    position: relative;
    z-index: 5;
    margin-top: -90px;
    padding-bottom: 70px;
}

.course-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 360px;
    gap: 28px;
    align-items: start;
}


/* ==========================================================================
   CONTENT
   ========================================================================== */

.course-content-card,
.course-sidebar-card {
    background: #fff;
    border: 1px solid #e7ebf2;
    border-radius: 20px;
    box-shadow: 0 15px 45px rgba(15,23,42,.07);
}

.course-content-card {
    padding: 38px;
}

.section-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 9px;
    color: #2563eb;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.course-content-card h2 {
    margin: 0 0 22px;
    color: #101828;
    font-size: 30px;
    line-height: 1.3;
    font-weight: 800;
}

.course-description {
    color: #667085;
    font-size: 15px;
    line-height: 1.9;
}

.course-description img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
}

.course-description p {
    margin-bottom: 15px;
}

.course-description ul,
.course-description ol {
    padding-left: 22px;
}

.course-description li {
    margin-bottom: 7px;
}

.course-divider {
    height: 1px;
    margin: 34px 0;
    background: #edf0f5;
}

.benefits-title {
    margin: 0 0 20px;
    color: #101828;
    font-size: 21px;
    font-weight: 800;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.benefit-item {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 17px;
    border: 1px solid #edf0f5;
    border-radius: 14px;
    background: #fafbfc;
    transition: .25s;
}

.benefit-item:hover {
    transform: translateY(-3px);
    border-color: #dbeafe;
    box-shadow: 0 8px 22px rgba(37,99,235,.07);
}

.benefit-icon {
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #eff6ff;
    color: #2563eb;
}

.benefit-text strong {
    display: block;
    margin-bottom: 4px;
    color: #344054;
    font-size: 14px;
}

.benefit-text span {
    color: #98a2b3;
    font-size: 12px;
    line-height: 1.5;
}


/* ==========================================================================
   SIDEBAR
   ========================================================================== */

.course-sidebar {
    position: sticky;
    top: 25px;
}

.course-sidebar-card {
    overflow: hidden;
}

.course-image {
    width: 100%;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #eef2f7;
}

.course-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.course-image-placeholder {
    width: 100%;
    height: 100%;
    min-height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #2563eb;
    font-size: 45px;
}

.sidebar-body {
    padding: 27px;
}

.sidebar-body h3 {
    margin: 0 0 17px;
    color: #101828;
    font-size: 20px;
    line-height: 1.45;
    font-weight: 800;
}


/* ==========================================================================
   PRICE
   ========================================================================== */

.price-row {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 22px;
}

.sell-price {
    color: #101828;
    font-size: 30px;
    font-weight: 800;
}

.full-price {
    color: #98a2b3;
    font-size: 14px;
    text-decoration: line-through;
}

.discount {
    padding: 4px 8px;
    border-radius: 6px;
    background: #ecfdf3;
    color: #16a34a;
    font-size: 11px;
    font-weight: 700;
}


/* ==========================================================================
   BUTTONS
   ========================================================================== */

.detail-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.detail-btn {
    width: 100%;
    min-height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 0;
    border-radius: 11px;
    background: #2563eb;
    color: #fff !important;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none !important;
    cursor: pointer;
    transition: .25s;
}

.detail-btn:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
}

.detail-btn-outline {
    background: #101828;
}

.detail-btn-outline:hover {
    background: #1d2939;
}

.verified-text {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 17px;
    color: #667085;
    font-size: 11px;
}

.verified-text i {
    color: #16a34a;
}


/* ==========================================================================
   COURSE INFO
   ========================================================================== */

.course-info {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 20px;
}

.info-item {
    padding: 13px;
    border: 1px solid #edf0f5;
    border-radius: 11px;
    background: #fafbfc;
}

.info-item small {
    display: block;
    margin-bottom: 4px;
    color: #98a2b3;
    font-size: 10px;
}

.info-item strong {
    color: #344054;
    font-size: 13px;
}


/* ==========================================================================
   RELATED COURSES / SLIDER
   ========================================================================== */

.related-section {
    margin-top: 65px;
}

.section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.section-heading span {
    color: #2563eb;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.section-heading h2 {
    margin: 5px 0 0;
    color: #101828;
    font-size: 30px;
    font-weight: 800;
}

.section-heading p {
    margin: 5px 0 0;
    color: #667085;
    font-size: 14px;
}


/* SLIDER */

.course-slider-wrapper {
    position: relative;
}

.course-slider {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    scroll-behavior: smooth;
    scroll-snap-type: x mandatory;
    padding: 5px 3px 20px;
    scrollbar-width: none;
}

.course-slider::-webkit-scrollbar {
    display: none;
}

.course-slide {
    flex: 0 0 calc((100% - 40px) / 3);
    min-width: 0;
    scroll-snap-align: start;
}

.related-card {
    height: 100%;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(15,23,42,.05);
    transition: .25s;
}

.related-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(15,23,42,.09);
}

.related-card-image {
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #eef2f7;
}

.related-card-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.related-card-body {
    padding: 20px;
}

.related-card-body h4 {
    min-height: 48px;
    margin: 0 0 15px;
    color: #172033;
    font-size: 16px;
    line-height: 1.5;
    font-weight: 700;
}

.view-course {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #2563eb !important;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none !important;
}

.view-course:hover {
    color: #1d4ed8 !important;
}

.slider-buttons {
    display: flex;
    gap: 8px;
}

.slider-btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e4e7ec;
    border-radius: 10px;
    background: #fff;
    color: #344054;
    cursor: pointer;
    transition: .2s;
}

.slider-btn:hover {
    border-color: #2563eb;
    background: #2563eb;
    color: #fff;
}


/* ==========================================================================
   CUSTOM MODAL
   ========================================================================== */

body.course-modal-open {
    overflow: hidden !important;
}

.course-custom-modal {
    display: none;
    position: fixed !important;
    inset: 0 !important;
    z-index: 999999 !important;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.course-custom-modal.open {
    display: flex !important;
}

.course-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(2,8,23,.75);
    backdrop-filter: blur(5px);
}

.course-modal-dialog {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 600px;
    max-height: calc(100vh - 40px);
    overflow-y: auto;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 30px 80px rgba(0,0,0,.28);
    animation: modalShow .2s ease-out;
}

@keyframes modalShow {
    from {
        opacity: 0;
        transform: translateY(20px) scale(.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.course-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 25px;
    border-bottom: 1px solid #edf0f5;
}

.course-modal-header small {
    display: block;
    margin-bottom: 4px;
    color: #2563eb;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .7px;
}

.course-modal-header h3 {
    margin: 0;
    color: #101828;
    font-size: 23px;
    font-weight: 800;
}

.course-modal-close {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 10px;
    background: #f2f4f7;
    color: #344054;
    font-size: 25px;
    line-height: 1;
    cursor: pointer;
}

.course-modal-body {
    padding: 25px;
}


/* ==========================================================================
   FORM
   ========================================================================== */

.form-group {
    margin-bottom: 17px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #344054;
    font-size: 13px;
    font-weight: 650;
}

.form-control-custom {
    width: 100%;
    min-height: 48px;
    padding: 11px 13px;
    border: 1px solid #d0d5dd;
    border-radius: 10px;
    outline: none;
    background: #fff;
    color: #172033;
    font-size: 14px;
}

.form-control-custom:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.10);
}

textarea.form-control-custom {
    min-height: 110px;
    resize: vertical;
}

.submit-enquiry {
    width: 100%;
    min-height: 50px;
    border: 0;
    border-radius: 11px;
    background: #2563eb;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

.submit-enquiry:hover {
    background: #1d4ed8;
}


/* ==========================================================================
   PAYMENT
   ========================================================================== */

.payment-content {
    text-align: center;
}

.payment-content h4 {
    margin: 0 0 6px;
    color: #101828;
    font-size: 20px;
    font-weight: 800;
}

.payment-content p {
    margin-bottom: 20px;
    color: #667085;
    font-size: 13px;
}

.payment-qr {
    width: 220px;
    height: 220px;
    max-width: 100%;
    display: block;
    margin: 0 auto 20px;
    padding: 8px;
    object-fit: contain;
    border: 1px solid #eaecf0;
    border-radius: 14px;
}

.upi-box {
    padding: 14px;
    border: 1px solid #dbeafe;
    border-radius: 12px;
    background: #eff6ff;
}

.upi-box small {
    display: block;
    margin-bottom: 4px;
    color: #667085;
    font-size: 10px;
}

.upi-box strong {
    color: #1d4ed8;
    font-size: 14px;
    word-break: break-all;
}


/* ==========================================================================
   RESPONSIVE
   ========================================================================== */

@media(max-width: 991px) {

    .course-layout {
        grid-template-columns: 1fr;
    }

    .course-sidebar {
        position: static;
        order: -1;
    }

    .course-sidebar-card {
        max-width: 650px;
        margin: auto;
    }

    .course-slide {
        flex: 0 0 calc((100% - 20px) / 2);
    }
}


@media(max-width: 767px) {

    .detail-container {
        width: calc(100% - 28px);
    }

    .course-hero {
        padding: 50px 0 125px;
    }

    .hero-content h1 {
        font-size: 34px;
    }

    .hero-content p {
        font-size: 14px;
    }

    .course-main {
        margin-top: -85px;
    }

    .course-content-card {
        padding: 25px 20px;
    }

    .course-content-card h2 {
        font-size: 25px;
    }

    .benefits-grid {
        grid-template-columns: 1fr;
    }

    .section-heading {
        display: block;
    }

    .section-heading h2 {
        font-size: 26px;
    }

    .slider-buttons {
        margin-top: 15px;
    }

    .course-slide {
        flex: 0 0 88%;
    }

    .course-custom-modal {
        align-items: flex-end;
        padding: 10px;
    }

    .course-modal-dialog {
        max-height: calc(100vh - 20px);
        border-radius: 20px 20px 12px 12px;
    }

    .course-modal-header {
        padding: 19px 20px;
    }

    .course-modal-body {
        padding: 20px;
    }

}

</style>


<div class="course-detail-page">


    {{-- =====================================================================
         HERO
    ====================================================================== --}}

    <section class="course-hero">

        <div class="detail-container">

            <div class="hero-content">

                <div class="breadcrumb-area">

                    <a href="{{ url('/') }}">
                        Home
                    </a>

                    <i class="fa fa-chevron-right"></i>

                    <span>Course</span>

                    <i class="fa fa-chevron-right"></i>

                    <span>
                        {{ $courseTitle }}
                    </span>

                </div>


                <div class="hero-badge">

                    <span></span>

                    Offline Learning Program

                </div>


                <h1>
                    {{ $courseTitle }}
                </h1>


                <p>
                    {{ Str::limit(strip_tags($courseDescription), 180) }}
                </p>

            </div>

        </div>

    </section>


    {{-- =====================================================================
         MAIN CONTENT
    ====================================================================== --}}

    <section class="course-main">

        <div class="detail-container">

            <div class="course-layout">


                {{-- LEFT CONTENT --}}

                <div class="course-content-card">

                    <div class="section-label">

                        <i class="fa fa-book-open"></i>

                        Course Overview

                    </div>


                    <h2>
                        {{ $courseTitle }}
                    </h2>


                    <div class="course-description">
                        @php
                            $cleanDesc = strip_tags($courseDescription);
                            $points = preg_split('/\d+\.\s+/', $cleanDesc, -1, PREG_SPLIT_NO_EMPTY);
                        @endphp

                        @if(count($points) > 1)
                            <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 12px; margin: 0;">
                                @foreach($points as $index => $point)
                                    <li style="display: flex; align-items: flex-start; gap: 12px; background: #fafbfc; padding: 14px 16px; border: 1px solid #edf0f5; border-radius: 12px;">
                                        <span style="background: #eff6ff; color: #2563eb; font-weight: 700; width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 12px; flex-shrink: 0;">
                                            {{ $index + 1 }}
                                        </span>
                                        <span style="color: #475569; font-size: 14px; line-height: 1.6; padding-top: 2px;">
                                            {{ trim($point) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            {!! $courseDescription !!}
                        @endif
                    </div>


                    <div class="course-divider"></div>


                    <h3 class="benefits-title">
                        Key Program Benefits
                    </h3>


                    <div class="benefits-grid">


                        <div class="benefit-item">

                            <div class="benefit-icon">
                                <i class="fa fa-play"></i>
                            </div>

                            <div class="benefit-text">
                                <strong>
                                    Quality Learning
                                </strong>

                                <span>
                                    Structured learning content
                                </span>
                            </div>

                        </div>


                        <div class="benefit-item">

                            <div class="benefit-icon">
                                <i class="fa fa-book"></i>
                            </div>

                            <div class="benefit-text">
                                <strong>
                                    Complete Curriculum
                                </strong>

                                <span>
                                    Carefully organized course material
                                </span>
                            </div>

                        </div>


                        <div class="benefit-item">

                            <div class="benefit-icon">
                                <i class="fa fa-clock"></i>
                            </div>

                            <div class="benefit-text">
                                <strong>
                                    Flexible Learning
                                </strong>

                                <span>
                                    Learn according to your schedule
                                </span>
                            </div>

                        </div>


                        <!--<div class="benefit-item">-->

                        <!--    <div class="benefit-icon">-->
                        <!--        <i class="fa fa-certificate"></i>-->
                        <!--    </div>-->

                        <!--    <div class="benefit-text">-->
                        <!--        <strong>-->
                        <!--            Certificate-->
                        <!--        </strong>-->

                        <!--        <span>-->
                        <!--            {{ $courseData->certificate ?? 'Certificate available' }}-->
                        <!--        </span>-->
                        <!--    </div>-->

                        <!--</div>-->


                    </div>

                </div>


                {{-- RIGHT SIDEBAR --}}

                <aside class="course-sidebar">

                    <div class="course-sidebar-card">


                        {{-- COURSE IMAGE --}}

                        <div class="course-image">

                            @if(!empty($courseImage))

                                <img
                                    src="{{ $courseImage }}"
                                    alt="{{ $courseTitle }}"
                                    onerror="this.src='https://partner.digitalclassworld.com/public/course-copy.png'"
                                >

                            @else

                                <div class="course-image-placeholder">

                                    <i class="fa fa-graduation-cap"></i>

                                </div>

                            @endif

                        </div>


                        <div class="sidebar-body">


                            <h3>
                                {{ $courseTitle }}
                            </h3>


                            {{-- PRICE --}}

                            <div class="price-row">

                                @if(!empty($fullAmount))

                                    <span class="sell-price">
                                        ₹{{ number_format($sellPrice, 0) }}
                                    </span>


                                    @if($sellPrice < $fullAmount)

                                        <span class="full-price">
                                            ₹{{ number_format($fullAmount, 0) }}
                                        </span>

                                    @endif


                                    @if(!empty($discount))

                                        <span class="discount">
                                            {{ $discount }}% Off
                                        </span>

                                    @endif

                                @else

                                    <span class="sell-price">
                                        Contact Us
                                    </span>

                                @endif

                            </div>


                            {{-- BUTTONS --}}

                            <div class="detail-actions">

                                <button
                                    type="button"
                                    class="detail-btn"
                                    id="openEnquiryModal"
                                >

                                    <i class="fa fa-paper-plane"></i>

                                    Register / Enquire Now

                                </button>


                                @if(
                                    !empty($courseData->payment_qr) ||
                                    !empty($courseData->upi_id)
                                )

                                    <button
                                        type="button"
                                        class="detail-btn detail-btn-outline"
                                        id="openPaymentModal"
                                    >

                                        <i class="fa fa-credit-card"></i>

                                        Buy Now / Payment Details

                                    </button>

                                @endif

                            </div>


                            <div class="verified-text">

                                <i class="fa fa-check-circle"></i>

                                Secure & trusted learning program

                            </div>


                            {{-- COURSE INFORMATION --}}

                            <div class="course-info">


                                @if(!empty($courseData->duration))

                                    <div class="info-item">

                                        <small>
                                            Duration
                                        </small>

                                        <strong>
                                            {{ $courseData->duration }}
                                        </strong>

                                    </div>

                                @endif


                                @if(!empty($courseData->hour))

                                    <div class="info-item">

                                        <small>
                                            Hours
                                        </small>

                                        <strong>
                                            {{ $courseData->hour }}
                                        </strong>

                                    </div>

                                @endif


                                @if(!empty($courseData->lectures))

                                    <div class="info-item">

                                        <small>
                                            Lectures
                                        </small>

                                        <strong>
                                            {{ $courseData->lectures }}
                                        </strong>

                                    </div>

                                @endif


                                @if(!empty($courseData->chapters))

                                    <div class="info-item">

                                        <small>
                                            Chapters
                                        </small>

                                        <strong>
                                            {{ $courseData->chapters }}
                                        </strong>

                                    </div>

                                @endif


                                <!--@if(!empty($courseData->certificate))-->

                                <!--    <div class="info-item">-->

                                <!--        <small>-->
                                <!--            Certificate-->
                                <!--        </small>-->

                                <!--        <strong>-->
                                <!--            {{ $courseData->certificate }}-->
                                <!--        </strong>-->

                                <!--    </div>-->

                                <!--@endif-->


                            </div>

                        </div>

                    </div>

                </aside>

            </div>


            {{-- =================================================================
                 RELATED COURSE SLIDER
            ================================================================== --}}

            @if($relatedCourses->count() > 0)

                <section class="related-section">

                    <div class="section-heading">

                        <div>

                            <span>
                                Continue Learning
                            </span>

                            <h2>
                                Explore More Courses
                            </h2>

                            <p>
                                Explore more courses from our institute.
                            </p>

                        </div>


                        @if($relatedCourses->count() > 3)

                            <div class="slider-buttons">

                                <button
                                    type="button"
                                    class="slider-btn"
                                    id="courseSliderPrev"
                                    aria-label="Previous courses"
                                >
                                    <i class="fa fa-chevron-left"></i>
                                </button>


                                <button
                                    type="button"
                                    class="slider-btn"
                                    id="courseSliderNext"
                                    aria-label="Next courses"
                                >
                                    <i class="fa fa-chevron-right"></i>
                                </button>

                            </div>

                        @endif

                    </div>


                    <div class="course-slider-wrapper">

                        <div
                            class="course-slider"
                            id="courseSlider"
                        >

                            @foreach($relatedCourses as $data)

                                <div class="course-slide">

                                    <div class="related-card">


                                        <div class="related-card-image">

                                            @if(!empty($data->thumbnail))

                                                <img
                                                    src="{{ $data->thumbnail }}"
                                                    alt="{{ $data->course_name ?? 'Course' }}"
                                                    loading="lazy"
                                                    onerror="this.src='https://partner.digitalclassworld.com/public/course-copy.png'"
                                                >

                                            @else

                                                <img
                                                    src="https://partner.digitalclassworld.com/public/course-copy.png"
                                                    alt="Course"
                                                    loading="lazy"
                                                >

                                            @endif

                                        </div>


                                        <div class="related-card-body">

                                            <h4>

                                                {{ Str::limit(
                                                    $data->course_name ?? 'Course Name',
                                                    55
                                                ) }}

                                            </h4>


                                            <a
                                                href="{{ url('/' . ($data->course_slug ?? '') . '/courseview') }}"
                                                class="view-course"
                                            >

                                                View Course

                                                <i class="fa fa-arrow-right"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                </section>

            @endif

        </div>

    </section>

</div>


{{-- ========================================================================
     ENQUIRY MODAL
========================================================================= --}}

<div
    class="course-custom-modal"
    id="courseEnquiryModal"
    aria-hidden="true"
>

    <div class="course-modal-backdrop"></div>


    <div
        class="course-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="enquiryModalTitle"
    >

        <div class="course-modal-header">

            <div>

                <small>
                    Get in Touch
                </small>

                <h3 id="enquiryModalTitle">
                    Register Here
                </h3>

            </div>


            <button
                type="button"
                class="course-modal-close"
                id="closeEnquiryModal"
                aria-label="Close"
            >

                &times;

            </button>

        </div>


        <div class="course-modal-body">

            <form
                method="POST"
                id="enquiry_form"
            >

                @csrf


                <input
                    type="hidden"
                    name="affiliate_id"
                    value="{{ $sellerData->id ?? '' }}"
                >


                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Name *
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control-custom"
                                placeholder="Enter your name"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control-custom"
                                placeholder="Enter your email"
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Phone *
                            </label>

                            <input
                                type="tel"
                                name="phone"
                                class="form-control-custom"
                                placeholder="Enter your phone number"
                                required
                            >

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Course
                            </label>

                            <input
                                type="text"
                                name="subject"
                                class="form-control-custom"
                                value="{{ $courseTitle }}"
                                readonly
                            >

                        </div>

                    </div>


                    <div class="col-12">

                        <div class="form-group">

                            <label>
                                Message
                            </label>

                            <textarea
                                name="message"
                                class="form-control-custom"
                                placeholder="Write your message..."
                            ></textarea>

                        </div>

                    </div>


                    <div class="col-12">

                        <button
                            type="submit"
                            class="submit-enquiry"
                            id="btn_contact"
                        >

                            <i class="fa fa-paper-plane"></i>

                            Submit Enquiry

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- ========================================================================
     PAYMENT MODAL
========================================================================= --}}

@if(
    !empty($courseData->payment_qr) ||
    !empty($courseData->upi_id)
)

<div
    class="course-custom-modal"
    id="coursePaymentModal"
    aria-hidden="true"
>

    <div class="course-modal-backdrop"></div>


    <div
        class="course-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="paymentModalTitle"
    >

        <div class="course-modal-header">

            <div>

                <small>
                    Course Payment
                </small>

                <h3 id="paymentModalTitle">
                    Make Payment
                </h3>

            </div>


            <button
                type="button"
                class="course-modal-close"
                id="closePaymentModal"
                aria-label="Close"
            >

                &times;

            </button>

        </div>


        <div class="course-modal-body">

            <div class="payment-content">

                <h4>
                    {{ $courseTitle }}
                </h4>

                <p>
                    Scan the QR code or use the UPI ID below to make payment.
                </p>


                @if(!empty($courseData->payment_qr))

                    <img
                        src="{{ $courseData->payment_qr }}"
                        alt="Payment QR Code"
                        class="payment-qr"
                    >

                @endif


                @if(!empty($courseData->upi_id))

                    <div class="upi-box">

                        <small>
                            UPI ID
                        </small>

                        <strong>
                            {{ $courseData->upi_id }}
                        </strong>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endif


<script>

document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================================
       MODALS
    ====================================================================== */

    const enquiryModal = document.getElementById('courseEnquiryModal');
    const paymentModal = document.getElementById('coursePaymentModal');

    const openEnquiry = document.getElementById('openEnquiryModal');
    const closeEnquiry = document.getElementById('closeEnquiryModal');

    const openPayment = document.getElementById('openPaymentModal');
    const closePayment = document.getElementById('closePaymentModal');


    function openModal(modal) {

        if (!modal) {
            return;
        }

        modal.classList.add('open');

        modal.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.classList.add(
            'course-modal-open'
        );

    }


    function closeModal(modal) {

        if (!modal) {
            return;
        }

        modal.classList.remove('open');

        modal.setAttribute(
            'aria-hidden',
            'true'
        );

        /*
         * Only remove body lock if no other modal is open.
         */

        if (
            !document.querySelector(
                '.course-custom-modal.open'
            )
        ) {

            document.body.classList.remove(
                'course-modal-open'
            );

        }

    }


    /* OPEN ENQUIRY */

    if (openEnquiry) {

        openEnquiry.addEventListener(
            'click',
            function (event) {

                event.preventDefault();

                openModal(enquiryModal);

            }
        );

    }


    /* CLOSE ENQUIRY */

    if (closeEnquiry) {

        closeEnquiry.addEventListener(
            'click',
            function () {

                closeModal(enquiryModal);

            }
        );

    }


    /* ENQUIRY BACKDROP */

    if (enquiryModal) {

        const backdrop =
            enquiryModal.querySelector(
                '.course-modal-backdrop'
            );

        if (backdrop) {

            backdrop.addEventListener(
                'click',
                function () {

                    closeModal(enquiryModal);

                }
            );

        }

    }


    /* OPEN PAYMENT */

    if (openPayment && paymentModal) {

        openPayment.addEventListener(
            'click',
            function (event) {

                event.preventDefault();

                openModal(paymentModal);

            }
        );

    }


    /* CLOSE PAYMENT */

    if (closePayment) {

        closePayment.addEventListener(
            'click',
            function () {

                closeModal(paymentModal);

            }
        );

    }


    /* PAYMENT BACKDROP */

    if (paymentModal) {

        const backdrop =
            paymentModal.querySelector(
                '.course-modal-backdrop'
            );

        if (backdrop) {

            backdrop.addEventListener(
                'click',
                function () {

                    closeModal(paymentModal);

                }
            );

        }

    }


    /* ESCAPE */

    document.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Escape') {

                closeModal(enquiryModal);

                closeModal(paymentModal);

            }

        }
    );


    /* =====================================================================
       RELATED COURSE SLIDER
    ====================================================================== */

    const slider =
        document.getElementById('courseSlider');

    const previous =
        document.getElementById('courseSliderPrev');

    const next =
        document.getElementById('courseSliderNext');


    if (slider) {

        function getScrollAmount() {

            const slide =
                slider.querySelector(
                    '.course-slide'
                );

            if (!slide) {
                return 300;
            }

            const style =
                window.getComputedStyle(
                    slider
                );

            const gap =
                parseInt(
                    style.columnGap ||
                    style.gap ||
                    20
                );

            return slide.offsetWidth + gap;

        }


        if (previous) {

            previous.addEventListener(
                'click',
                function () {

                    slider.scrollBy({

                        left:
                            -getScrollAmount(),

                        behavior: 'smooth'

                    });

                }
            );

        }


        if (next) {

            next.addEventListener(
                'click',
                function () {

                    slider.scrollBy({

                        left:
                            getScrollAmount(),

                        behavior: 'smooth'

                    });

                }
            );

        }


        /*
         * Mouse wheel horizontal scrolling
         */

        slider.addEventListener(
            'wheel',
            function (event) {

                if (
                    Math.abs(event.deltaY) >
                    Math.abs(event.deltaX)
                ) {

                    event.preventDefault();

                    slider.scrollLeft +=
                        event.deltaY;

                }

            },
            {
                passive: false
            }
        );

    }

});

</script>


@endsection