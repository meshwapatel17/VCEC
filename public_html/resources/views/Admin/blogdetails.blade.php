@extends('layouts.master')

@section('url_slug', $url_slug)

@php
    /*
    |--------------------------------------------------------------------------
    | Site Settings
    |--------------------------------------------------------------------------
    */

    $cleanUrl = str_replace('-', ' ', ucwords($url_slug));

    $sitesettings = DB::table('app_program_affiliate_sitesettings')
        ->join(
            'app_program_affiliate_account',
            'app_program_affiliate_account.id',
            '=',
            'app_program_affiliate_sitesettings.affiliate_id'
        )
        ->select(
            'app_program_affiliate_sitesettings.*',
            'app_program_affiliate_account.url_slug'
        )
        ->where('app_program_affiliate_account.url_slug', $url_slug)
        ->first();

    $websiteAccount = DB::table('app_program_affiliate_account')
        ->where('url_slug', $url_slug)
        ->first();

    $websiteStatus = $websiteAccount->website_status ?? 0;

    /*
    |--------------------------------------------------------------------------
    | Blog Data
    |--------------------------------------------------------------------------
    */

    $blogTitle       = $blog_preview->heading ?? 'Blog Details';
    $blogDescription = $blog_preview->desceription ?? '';
    $blogParagraph   = $blog_preview->paragraph ?? '';
    $blogBanner      = $blog_preview->banner ?? '';

    $themeColor = $sitesettings->color ?? '#ff6620';
@endphp


@section('title', ucwords($blogTitle) . ' | ' . ucwords($cleanUrl))

@section('description', $blogDescription)

@section('robots', $websiteStatus == '1' ? 'index' : 'noindex')


@section('main-content')

<style>
    :root {
        --blog-primary: {{ $themeColor }};
        --blog-dark: #101828;
        --blog-text: #475467;
        --blog-muted: #667085;
        --blog-light: #f7f8fa;
        --blog-border: #eaecf0;
        --blog-white: #ffffff;
    }

    * {
        box-sizing: border-box;
    }

    /* =========================================================
       HERO
    ========================================================= */

    .blog-hero {
        position: relative;
        min-height: 390px;
        display: flex;
        align-items: center;
        overflow: hidden;
        background:
            linear-gradient(
                135deg,
                #101828 0%,
                #18263e 55%,
                #233553 100%
            );
    }

    .blog-hero::before {
        content: "";
        position: absolute;
        width: 500px;
        height: 500px;
        right: -180px;
        top: -180px;
        border-radius: 50%;
        background: var(--blog-primary);
        opacity: .10;
        filter: blur(2px);
    }

    .blog-hero::after {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        left: -180px;
        bottom: -180px;
        border-radius: 50%;
        border: 70px solid rgba(255,255,255,.035);
    }

    .blog-hero-inner {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1100px;
        margin: auto;
        padding: 80px 20px 125px;
    }

    .blog-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 28px;
        color: rgba(255,255,255,.65);
        font-size: 14px;
    }

    .blog-breadcrumb a {
        color: rgba(255,255,255,.72);
        text-decoration: none;
        transition: .2s;
    }

    .blog-breadcrumb a:hover {
        color: var(--blog-primary);
    }

    .blog-breadcrumb .separator {
        opacity: .5;
    }

    .blog-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 7px 13px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 30px;
        color: #fff;
        background: rgba(255,255,255,.07);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        backdrop-filter: blur(10px);
    }

    .blog-label span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--blog-primary);
        box-shadow: 0 0 0 5px rgba(255,255,255,.05);
    }

    .blog-hero-title {
        max-width: 850px;
        margin: 0;
        color: #fff;
        font-size: 48px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -.8px;
    }

    .blog-hero-description {
        max-width: 760px;
        margin: 20px 0 0;
        color: rgba(255,255,255,.72);
        font-size: 17px;
        line-height: 1.75;
    }


    /* =========================================================
       MAIN AREA
    ========================================================= */

    .blog-main {
        position: relative;
        z-index: 5;
        margin-top: -75px;
        padding-bottom: 80px;
        background: var(--blog-light);
    }

    .blog-main-container {
        max-width: 1100px;
        margin: auto;
        padding: 0 20px;
    }

    .blog-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 28px;
        align-items: start;
    }


    /* =========================================================
       ARTICLE
    ========================================================= */

    .blog-article {
        overflow: hidden;
        border-radius: 20px;
        background: #fff;
        border: 1px solid var(--blog-border);
        box-shadow: 0 20px 60px rgba(16,24,40,.10);
    }

    .blog-featured-image {
        position: relative;
        height: 430px;
        overflow: hidden;
        background: #eef1f5;
    }

    .blog-featured-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform .6s ease;
    }

    .blog-article:hover .blog-featured-image img {
        transform: scale(1.025);
    }

    .blog-image-overlay {
        position: absolute;
        inset: auto 0 0;
        height: 35%;
        background: linear-gradient(
            to top,
            rgba(0,0,0,.35),
            transparent
        );
        pointer-events: none;
    }


    /* =========================================================
       ARTICLE BODY
    ========================================================= */

    .blog-body {
        padding: 42px 48px 48px;
    }

    .blog-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .blog-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--blog-muted);
        font-size: 13px;
        font-weight: 600;
    }

    .blog-meta-item i {
        color: var(--blog-primary);
    }

    .blog-meta-divider {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #d0d5dd;
    }

    .blog-title {
        margin: 0 0 22px;
        color: var(--blog-dark);
        font-size: 36px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .blog-intro {
        margin: 0 0 30px;
        padding: 20px 22px;
        border-left: 4px solid var(--blog-primary);
        border-radius: 0 10px 10px 0;
        background: #f8f9fb;
        color: #344054;
        font-size: 17px;
        line-height: 1.75;
        font-weight: 600;
    }

    .blog-content-divider {
        width: 60px;
        height: 4px;
        margin-bottom: 30px;
        border-radius: 10px;
        background: var(--blog-primary);
    }

    .blog-content {
        color: var(--blog-text);
        font-size: 17px;
        line-height: 1.95;
    }

    .blog-content p {
        margin: 0 0 22px;
    }

    .blog-content p:last-child {
        margin-bottom: 0;
    }


    /* =========================================================
       SHARE
    ========================================================= */

    .blog-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-top: 42px;
        padding-top: 25px;
        border-top: 1px solid var(--blog-border);
    }

    .blog-share-title {
        color: var(--blog-dark);
        font-size: 14px;
        font-weight: 700;
    }

    .blog-share-buttons {
        display: flex;
        gap: 10px;
    }

    .blog-share-btn {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: #475467;
        background: #f2f4f7;
        text-decoration: none;
        transition: .25s;
    }

    .blog-share-btn svg {
        width: 18px;
        height: 18px;
        fill: currentColor;
    }

    .blog-share-btn:hover {
        color: #fff;
        background: var(--blog-primary);
        transform: translateY(-2px);
    }


    /* =========================================================
       SIDEBAR
    ========================================================= */

    .blog-sidebar {
        position: sticky;
        top: 25px;
    }

    .sidebar-card {
        padding: 25px;
        margin-bottom: 20px;
        border: 1px solid var(--blog-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 10px 35px rgba(16,24,40,.06);
    }

    .sidebar-heading {
        position: relative;
        margin: 0 0 20px;
        padding-bottom: 13px;
        color: var(--blog-dark);
        font-size: 19px;
        font-weight: 800;
    }

    .sidebar-heading::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        width: 42px;
        height: 3px;
        border-radius: 10px;
        background: var(--blog-primary);
    }

    .about-sidebar {
        color: var(--blog-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .back-home {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 18px;
        border-radius: 9px;
        color: #fff;
        background: var(--blog-primary);
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: .25s;
    }

    .back-home:hover {
        color: #fff;
        opacity: .9;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,.12);
    }


    /* =========================================================
       MOBILE
    ========================================================= */

    @media (max-width: 991px) {

        .blog-layout {
            grid-template-columns: 1fr;
        }

        .blog-sidebar {
            position: static;
        }

        .blog-hero-title {
            font-size: 40px;
        }
    }

    @media (max-width: 767px) {

        .blog-hero {
            min-height: 330px;
        }

        .blog-hero-inner {
            padding: 55px 18px 105px;
        }

        .blog-breadcrumb {
            margin-bottom: 20px;
        }

        .blog-hero-title {
            font-size: 30px;
            line-height: 1.2;
            letter-spacing: -.4px;
        }

        .blog-hero-description {
            font-size: 15px;
            line-height: 1.65;
        }

        .blog-main {
            margin-top: -55px;
            padding-bottom: 50px;
        }

        .blog-main-container {
            padding: 0 14px;
        }

        .blog-layout {
            gap: 18px;
        }

        .blog-article {
            border-radius: 14px;
        }

        .blog-featured-image {
            height: 250px;
        }

        .blog-body {
            padding: 27px 20px 30px;
        }

        .blog-title {
            font-size: 27px;
            line-height: 1.3;
        }

        .blog-intro {
            padding: 16px;
            font-size: 15px;
            line-height: 1.7;
        }

        .blog-content {
            font-size: 15.5px;
            line-height: 1.85;
        }

        .blog-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .blog-sidebar {
            margin-top: 0;
        }
    }

    @media (max-width: 480px) {

        .blog-hero {
            min-height: 300px;
        }

        .blog-hero-inner {
            padding: 45px 15px 95px;
        }

        .blog-label {
            font-size: 10px;
        }

        .blog-hero-title {
            font-size: 25px;
        }

        .blog-hero-description {
            font-size: 14px;
        }

        .blog-featured-image {
            height: 210px;
        }

        .blog-body {
            padding: 23px 17px 26px;
        }

        .blog-title {
            font-size: 23px;
        }

        .blog-meta {
            gap: 8px;
        }

        .blog-meta-item {
            font-size: 12px;
        }
    }
</style>


{{-- =========================================================
     HERO
========================================================= --}}

<section class="blog-hero">

    <div class="blog-hero-inner">

        <div class="blog-breadcrumb">

            <a href="{{ url('/' . $url_slug) }}">
                Home
            </a>

            <span class="separator">
                /
            </span>

            <span>
                Blog
            </span>

            <span class="separator">
                /
            </span>

            <span style="color: {{ $themeColor }};">
                Details
            </span>

        </div>


        <div class="blog-label">
            <span></span>
            Latest Article
        </div>


        <h1 class="blog-hero-title">
            {{ $blogTitle }}
        </h1>


        @if(!empty($blogDescription))

            <p class="blog-hero-description">
                {{ $blogDescription }}
            </p>

        @endif

    </div>

</section>


{{-- =========================================================
     MAIN BLOG
========================================================= --}}

<section class="blog-main">

    <div class="blog-main-container">

        <div class="blog-layout">


            {{-- =================================================
                 ARTICLE
            ================================================== --}}

            <article class="blog-article">

                @if(!empty($blogBanner))

                    <div class="blog-featured-image">

                        <img
                            src="{{ $blogBanner }}"
                            alt="{{ $blogTitle }}"
                            loading="lazy"
                        >

                        <div class="blog-image-overlay"></div>

                    </div>

                @endif


                <div class="blog-body">

                    {{-- META --}}
                    <div class="blog-meta">

                        <div class="blog-meta-item">
                            <i class="fa fa-book"></i>
                            Blog Article
                        </div>

                        <span class="blog-meta-divider"></span>

                        <div class="blog-meta-item">
                            <i class="fa fa-graduation-cap"></i>
                            {{ ucwords($cleanUrl) }}
                        </div>

                    </div>


                    {{-- TITLE --}}
                    <h2 class="blog-title">
                        {{ $blogTitle }}
                    </h2>


                    {{-- DESCRIPTION --}}
                    @if(!empty($blogDescription))

                        <div class="blog-intro">
                            {{ $blogDescription }}
                        </div>

                    @endif


                    <div class="blog-content-divider"></div>


                    {{-- CONTENT --}}
                    @if(!empty($blogParagraph))

                        <div class="blog-content">
                            {!! nl2br(e($blogParagraph)) !!}
                        </div>

                    @else

                        <div class="blog-content">
                            <p>
                                No blog content available.
                            </p>
                        </div>

                    @endif


                    {{-- SHARE --}}
                    <div class="blog-bottom">

                        <div class="blog-share-title">
                            Share this article
                        </div>

                        <div class="blog-share-buttons">

                            {{-- Facebook --}}
                            <a
                                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank"
                                rel="noopener"
                                class="blog-share-btn"
                                aria-label="Share on Facebook"
                            >
                                <svg viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>

                            {{-- Twitter / X --}}
                            <a
                                href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($blogTitle) }}"
                                target="_blank"
                                rel="noopener"
                                class="blog-share-btn"
                                aria-label="Share on Twitter"
                            >
                                <svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            </a>

                            {{-- WhatsApp --}}
                            <a
                                href="https://api.whatsapp.com/send?text={{ urlencode($blogTitle . ' ' . url()->current()) }}"
                                target="_blank"
                                rel="noopener"
                                class="blog-share-btn"
                                aria-label="Share on WhatsApp"
                            >
                                <svg viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                            </a>

                        </div>

                    </div>

                </div>

            </article>


            {{-- =================================================
                 SIDEBAR
            ================================================== --}}

            <aside class="blog-sidebar">

                {{-- ABOUT --}}
                <div class="sidebar-card">

                    <h3 class="sidebar-heading">
                        About Us
                    </h3>

                    <div class="about-sidebar">

                        Discover useful educational content,
                        learning resources, updates and information
                        from {{ ucwords($cleanUrl) }}.

                    </div>

                </div>


                {{-- BACK HOME --}}
                <div class="sidebar-card">

                    <h3 class="sidebar-heading">
                        Explore More
                    </h3>

                    <p class="about-sidebar">
                        Continue exploring our website for more
                        courses, educational resources and latest
                        updates.
                    </p>

                    <a
                        href="{{ url('/blog') }}"
                        class="back-home"
                    >
                        <i class="fa fa-arrow-left"></i>
                        Back to Home
                    </a>

                </div>

            </aside>

        </div>

    </div>

</section>


@endsection