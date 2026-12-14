@php
$rawTeacherSession = session()->get('teacher_login');
$teacherlogin = null;
if ($rawTeacherSession) {
    if (is_array($rawTeacherSession)) {
        $teacherlogin = $rawTeacherSession[0] ?? null;
    } elseif ($rawTeacherSession instanceof \Illuminate\Support\Collection) {
        $teacherlogin = $rawTeacherSession->first();
    } else {
        $teacherlogin = $rawTeacherSession;
    }
}
@endphp

@if($teacherlogin)
@php

$affiliate_details = DB::table('app_program_affiliate_account')->where('id',$teacherlogin->affiliate_id)->first();
$status_details = DB::table('app_program_admin_teacher')->where('id',$teacherlogin->id)->first();

$url_slug=$affiliate_details->url_slug;

$courses = DB::table('app_program_affliliate_course_listing')->where('affiliate_id',$teacherlogin->affiliate_id)->get();
$sitesetting= DB::table('app_program_affiliate_account')->where('url_slug',$url_slug)->first();
 $socialmedia=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$sitesetting->id)->first();  

   $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
$plan = DB::table('app_program_premuim')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$font_color=$socialmedia->font_color ?? '#000000';
  $firstLetter = strtoupper(substr($teacherlogin->name, 0, 1));

$hashtags = explode('#', $font_color);
$hashtags = array_filter($hashtags);
$iconcolor=$hashtags[1];
$menubar = DB::table('app_program_sidebar')->where('affiliate_id',$teacherlogin->affiliate_id)->first();
$trial_plan=DB::table('app_program_trails')->where('affiliate_id',$teacherlogin->affiliate_id)->first();

$rawLogo = trim($affiliate_details->logo ?? '');

if (!empty($rawLogo)) {
    $staffLogoUrl = preg_match('/^https?:\/\//i', $rawLogo)
        ? $rawLogo
        : asset(ltrim($rawLogo, '/'));
} else {
    $staffLogoUrl = asset('storage/logo/63e21949381d5.png');
}

$rawFavicon = trim($affiliate_details->favicon ?? '');

if (!empty($rawFavicon)) {
    $staffFaviconUrl = preg_match('/^https?:\/\//i', $rawFavicon)
        ? $rawFavicon
        : asset(ltrim($rawFavicon, '/'));
} else {
    $staffFaviconUrl = $staffLogoUrl;
}

@endphp
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />
<meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Staff | Dashboard</title>

    <meta name="description" content="" />

    <link rel="icon" type="image/png" href="{{ $staffFaviconUrl }}?v={{ md5($staffFaviconUrl) }}">
    <link rel="shortcut icon" href="{{ $staffFaviconUrl }}?v={{ md5($staffFaviconUrl) }}">
    <link rel="apple-touch-icon" href="{{ $staffFaviconUrl }}?v={{ md5($staffFaviconUrl) }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
   <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  
  
  
<style>
:root{
    --staff-primary: {{ $socialmedia->color ?? '#5f63f2' }};
    --staff-primary-dark: color-mix(in srgb,var(--staff-primary) 76%,#172033);
    --staff-primary-soft: color-mix(in srgb,var(--staff-primary) 10%,#ffffff);
    --staff-bg:#f5f7fb;
    --staff-surface:#ffffff;
    --staff-heading:#172033;
    --staff-text:#526076;
    --staff-muted:#8a94a6;
    --staff-border:#e5eaf1;
    --staff-danger:#dc4c64;
    --staff-sidebar-width:278px;
    --staff-radius:18px;
    --staff-shadow:0 14px 40px rgba(16,24,40,.08);
}

html,
body{
    min-height:100%;
}

body{
    margin:0;
    color:var(--staff-text);
    background:var(--staff-bg) !important;
    font-family:'Inter',sans-serif !important;
    font-size:14px;
    -webkit-font-smoothing:antialiased;
}

body.sidebar-open{
    overflow:hidden;
}

.layout-wrapper,
.layout-container{
    min-height:100vh;
}

.layout-container{
    display:flex;
}

/* White staff sidebar */
#layout-menu{
    position:fixed !important;
    inset:0 auto 0 0;
    z-index:1060;
    width:var(--staff-sidebar-width) !important;
    height:100vh;
    overflow:hidden;
    color:#344054;
    background:#fff !important;
    border-right:1px solid var(--staff-border);
    box-shadow:12px 0 35px rgba(16,24,40,.06);
    transition:transform .25s ease,visibility .25s ease;
}

.app-brand{
    height:86px !important;
    padding:14px 18px !important;
    display:flex;
    align-items:center;
    justify-content:space-between;
    background:#fff;
    border-bottom:1px solid var(--staff-border);
}

.app-brand-link{
    min-width:0;
    flex:1;
    display:flex;
    align-items:center;
    justify-content:center;
}

.app-brand-link img{
    max-width:185px;
    max-height:115px !important;
    object-fit:contain;
}

.app-brand .layout-menu-toggle{
    width:38px;
    height:38px;
    flex:0 0 38px;
    display:grid !important;
    place-items:center;
    border-radius:12px;
    color:#667085 !important;
    background:#f2f4f7 !important;
}

.menu-inner{
    height:calc(100vh - 86px);
    margin:0;
    padding:15px 13px 28px !important;
    overflow-y:auto;
    list-style:none;
    scrollbar-width:thin;
    scrollbar-color:#d0d5dd transparent;
}

.menu-inner::-webkit-scrollbar{width:5px}
.menu-inner::-webkit-scrollbar-thumb{
    border-radius:10px;
    background:#d0d5dd;
}

.menu-header{
    margin:22px 11px 8px !important;
    padding:0 !important;
    color:#98a2b3 !important;
    font-size:10px !important;
    font-weight:800 !important;
    letter-spacing:.13em;
}

.menu-item{
    margin:4px 0;
    list-style:none;
}

.menu-link{
    min-height:46px;
    padding:10px 12px !important;
    display:flex !important;
    align-items:center;
    gap:11px;
    border-radius:13px !important;
    color:#344054 !important;
    font-size:13px;
    font-weight:600;
    transition:.2s ease;
}

.menu-link:hover{
    color:var(--staff-primary) !important;
    background:var(--staff-primary-soft) !important;
    transform:translateX(2px);
}

.menu-item.active > .menu-link,
.menu-link.is-active{
    color:#fff !important;
    background:linear-gradient(135deg,var(--staff-primary),var(--staff-primary-dark)) !important;
    box-shadow:0 10px 24px color-mix(in srgb,var(--staff-primary) 24%,transparent);
}

.menu-icon{
    width:20px !important;
    height:20px !important;
    flex:0 0 20px;
    object-fit:contain;
    filter:none !important;
    opacity:.78;
}

i.menu-icon{
    display:grid;
    place-items:center;
    color:#667085;
    font-size:19px;
}

.menu-link:hover i.menu-icon{
    color:var(--staff-primary);
}

.menu-item.active > .menu-link i.menu-icon,
.menu-link.is-active i.menu-icon{
    color:#fff;
}

.menu-item.active > .menu-link img.menu-icon,
.menu-link.is-active img.menu-icon{
    filter:brightness(0) invert(1) !important;
    opacity:1;
}

.menu-toggle{
    position:relative;
    padding-right:38px !important;
}

.menu-toggle:after{
    content:'\ea4a';
    position:absolute;
    right:13px;
    top:50%;
    transform:translateY(-50%);
    color:#98a2b3;
    font-family:'boxicons';
    font-size:18px;
    transition:transform .22s ease;
}

.menu-item.open > .menu-toggle:after{
    transform:translateY(-50%) rotate(90deg);
}

.menu-item.open > .menu-toggle{
    color:var(--staff-primary) !important;
    background:var(--staff-primary-soft) !important;
}

.menu-sub{
    display:none;
    margin:6px 0 8px;
    padding:4px 0 4px 19px !important;
    border-left:1px solid #eaecf0;
    list-style:none;
}

.menu-item.open > .menu-sub{
    display:block;
}

.menu-sub .menu-link{
    min-height:39px;
    padding:8px 11px 8px 25px !important;
    color:#667085 !important;
    font-size:12px;
    font-weight:500;
}

.menu-sub .menu-link:before{
    content:'';
    width:6px;
    height:6px;
    margin-left:-15px;
    border-radius:50%;
    background:currentColor;
    opacity:.5;
}

.menu-sub .menu-item.active > .menu-link,
.menu-sub .menu-link.is-active{
    color:var(--staff-primary) !important;
    background:var(--staff-primary-soft) !important;
    box-shadow:none;
}

/* Main staff shell */
.staff-main{
    width:calc(100% - var(--staff-sidebar-width));
    min-height:100vh;
    margin-left:var(--staff-sidebar-width);
    background:var(--staff-bg);
    transition:margin-left .25s ease,width .25s ease;
}

.staff-topbar{
    position:sticky;
    top:0;
    z-index:1020;
    height:78px;
    padding:0 26px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    border-bottom:1px solid rgba(229,234,241,.95);
    background:rgba(255,255,255,.94);
    backdrop-filter:blur(16px);
    box-shadow:0 5px 22px rgba(16,24,40,.035);
}

.staff-topbar-left,
.staff-topbar-right{
    min-width:0;
    display:flex;
    align-items:center;
    gap:12px;
}

.staff-sidebar-trigger,
.staff-topbar-icon{
    width:44px;
    height:44px;
    flex:0 0 44px;
    border:1px solid var(--staff-border);
    border-radius:14px;
    display:grid;
    place-items:center;
    color:var(--staff-heading);
    background:#fff;
    cursor:pointer;
    transition:.2s ease;
}

.staff-sidebar-trigger:hover,
.staff-topbar-icon:hover{
    color:var(--staff-primary);
    border-color:color-mix(in srgb,var(--staff-primary) 30%,var(--staff-border));
    background:var(--staff-primary-soft);
}

.staff-sidebar-trigger i,
.staff-topbar-icon i{
    font-size:21px;
}

.staff-topbar-title{
    min-width:0;
}

.staff-topbar-title small{
    display:block;
    color:var(--staff-muted);
    font-size:10px;
    font-weight:800;
    letter-spacing:.11em;
}

.staff-topbar-title strong{
    display:block;
    max-width:320px;
    margin-top:3px;
    overflow:hidden;
    color:var(--staff-heading);
    font-size:17px;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.staff-topbar-date{
    color:var(--staff-muted);
    font-size:12px;
    font-weight:600;
}

.staff-content{
    min-height:calc(100vh - 78px);
    padding:22px 24px 30px;
}

/* Profile dropdown */
.staff-profile-dropdown{
    position:relative;
}

.staff-profile{
    min-width:220px;
    padding:6px 10px 6px 7px;
    border:1px solid var(--staff-border);
    border-radius:15px;
    display:flex;
    align-items:center;
    gap:9px;
    color:inherit;
    background:#fff;
    cursor:pointer;
    box-shadow:0 5px 16px rgba(16,24,40,.04);
}

.staff-avatar,
.staff-profile-menu-avatar{
    display:grid;
    place-items:center;
    color:#fff;
    background:linear-gradient(135deg,var(--staff-primary),var(--staff-primary-dark));
    font-weight:800;
}

.staff-avatar{
    width:38px;
    height:38px;
    flex:0 0 38px;
    border-radius:12px;
}

.staff-profile-text{
    min-width:0;
    text-align:left;
}

.staff-profile-text strong{
    display:block;
    max-width:145px;
    overflow:hidden;
    color:var(--staff-heading);
    font-size:12px;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.staff-profile-text span{
    display:block;
    margin-top:2px;
    color:var(--staff-muted);
    font-size:10px;
}

.staff-profile-chevron{
    margin-left:auto;
    color:var(--staff-muted);
    font-size:18px;
    transition:transform .2s ease;
}

.staff-profile[aria-expanded="true"] .staff-profile-chevron{
    transform:rotate(180deg);
}

.staff-profile-menu{
    position:absolute;
    top:calc(100% + 12px);
    right:0;
    z-index:1100;
    width:310px;
    padding:10px;
    border:1px solid var(--staff-border);
    border-radius:18px;
    background:#fff;
    box-shadow:0 24px 60px rgba(16,24,40,.18);
    opacity:0;
    visibility:hidden;
    transform:translateY(-8px) scale(.98);
    transform-origin:top right;
    transition:.18s ease;
}

.staff-profile-menu.show{
    opacity:1;
    visibility:visible;
    transform:translateY(0) scale(1);
}

.staff-profile-menu-head{
    padding:10px;
    display:flex;
    align-items:center;
    gap:12px;
}

.staff-profile-menu-avatar{
    width:46px;
    height:46px;
    flex:0 0 46px;
    border-radius:14px;
}

.staff-profile-menu-head strong,
.staff-profile-menu-head span{
    display:block;
    max-width:210px;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.staff-profile-menu-head strong{
    color:var(--staff-heading);
    font-size:13px;
}

.staff-profile-menu-head span{
    margin-top:3px;
    color:var(--staff-muted);
    font-size:11px;
}

.staff-profile-menu-divider{
    height:1px;
    margin:7px 4px;
    background:var(--staff-border);
}

.staff-profile-menu-item{
    padding:10px;
    display:flex;
    align-items:center;
    gap:11px;
    border-radius:12px;
    color:var(--staff-text);
    transition:.18s ease;
}

.staff-profile-menu-item:hover{
    color:var(--staff-primary);
    background:var(--staff-primary-soft);
    transform:translateX(2px);
}

.staff-profile-menu-icon{
    width:38px;
    height:38px;
    flex:0 0 38px;
    display:grid;
    place-items:center;
    border-radius:11px;
    color:var(--staff-primary);
    background:var(--staff-primary-soft);
    font-size:19px;
}

.staff-profile-menu-item strong{
    display:block;
    color:inherit;
    font-size:12px;
}

.staff-profile-menu-item small{
    display:block;
    margin-top:2px;
    color:var(--staff-muted);
    font-size:10px;
}

.staff-profile-menu-item.logout-item{
    color:var(--staff-danger);
}

.staff-profile-menu-item.logout-item:hover{
    background:#fff0f2;
}

.staff-profile-menu-item.logout-item .staff-profile-menu-icon{
    color:var(--staff-danger);
    background:#fff0f2;
}

/* Scoped shared components */
.staff-content .card{
    border:1px solid var(--staff-border);
    border-radius:var(--staff-radius);
    box-shadow:var(--staff-shadow);
}

.staff-content .btn-primary,
.modal .btn-primary{
    border-color:var(--staff-primary);
    background:linear-gradient(135deg,var(--staff-primary),var(--staff-primary-dark));
}

.staff-content .form-control:focus,
.staff-content .form-select:focus,
.modal .form-control:focus,
.modal .form-select:focus{
    border-color:var(--staff-primary);
    box-shadow:0 0 0 4px var(--staff-primary-soft) !important;
}

.layout-overlay{
    position:fixed;
    inset:0;
    z-index:1055;
    display:block;
    width:auto !important;
    height:auto !important;
    border-radius:0 !important;
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    background:rgba(15,23,42,.48) !important;
    backdrop-filter:none !important;
    transition:opacity .22s ease,visibility .22s ease;
}

@media(min-width:1200px){
    .staff-sidebar-trigger{
        display:none;
    }

    .app-brand .layout-menu-toggle{
        display:none !important;
    }
}

@media(max-width:1199px){
    #layout-menu{
        visibility:hidden;
        pointer-events:none;
        transform:translate3d(-100%,0,0);
    }

    body.staff-sidebar-open #layout-menu{
        visibility:visible;
        pointer-events:auto;
        transform:translate3d(0,0,0);
    }

    body.staff-sidebar-open .layout-overlay{
        opacity:1;
        visibility:visible;
        pointer-events:auto;
    }

    body.staff-sidebar-open{
        overflow:hidden;
    }

    .staff-main{
        width:100%;
        margin-left:0;
    }
}

@media(max-width:767px){
    .staff-topbar{
        height:70px;
        padding:0 12px;
    }

    .staff-topbar-date,
    .staff-profile-text,
    .staff-profile-chevron{
        display:none;
    }

    .staff-topbar-title strong{
        max-width:145px;
        font-size:14px;
    }

    .staff-profile{
        min-width:0;
        width:44px;
        height:44px;
        padding:3px;
        justify-content:center;
    }

    .staff-profile-menu{
        position:fixed;
        top:72px;
        right:10px;
        left:10px;
        width:auto;
    }

    .staff-content{
        padding:14px;
    }
}

@media print{
    #layout-menu,
    .staff-topbar,
    .layout-overlay{
        display:none !important;
    }

    .staff-main{
        width:100% !important;
        margin:0 !important;
    }

    .staff-content{
        padding:0 !important;
    }
}
</style>

<style>
/* =========================================================
   STAFF MASTER FINAL SIDEBAR / LAYOUT FIX
   ========================================================= */

html,
body{
    width:100%;
    max-width:100%;
    overflow-x:hidden !important;
}

.layout-wrapper,
.layout-container{
    width:100%;
    max-width:100%;
    overflow-x:hidden !important;
}

/* Lock sidebar dimensions and remove old theme conflicts */
#layout-menu{
    width:278px !important;
    min-width:278px !important;
    max-width:278px !important;
    overflow:hidden !important;
}

#layout-menu .app-brand{
    width:100% !important;
    min-width:0 !important;
}

#layout-menu .app-brand-link{
    width:calc(100% - 48px) !important;
    min-width:0 !important;
    overflow:hidden !important;
}

#layout-menu .app-brand-link img{
    max-width:170px !important;
    width:auto !important;
    height:auto !important;
}

/* Remove horizontal scrollbar and old Perfect Scrollbar line */
#layout-menu .menu-inner{
    width:100% !important;
    max-width:100% !important;
    overflow-x:hidden !important;
    overflow-y:auto !important;
    white-space:normal !important;
}

#layout-menu .menu-inner-shadow,
#layout-menu .ps__rail-x,
#layout-menu .ps__thumb-x,
#layout-menu .ps__rail-y{
    display:none !important;
}

#layout-menu .menu-item,
#layout-menu .menu-sub{
    width:100% !important;
    max-width:100% !important;
    min-width:0 !important;
    overflow:hidden !important;
}

#layout-menu .menu-link{
    width:100% !important;
    max-width:100% !important;
    min-width:0 !important;
    overflow:hidden !important;
    text-decoration:none !important;
}

#layout-menu .menu-link > div{
    min-width:0 !important;
    max-width:100% !important;
    overflow:hidden !important;
    text-overflow:ellipsis !important;
    white-space:nowrap !important;
    text-decoration:none !important;
}

#layout-menu .menu-sub{
    padding-left:16px !important;
    padding-right:0 !important;
    border-left:0 !important;
}

#layout-menu .menu-sub .menu-link{
    padding-left:24px !important;
    padding-right:30px !important;
}

#layout-menu .menu-sub .menu-link:before{
    flex:0 0 6px !important;
}

#layout-menu a,
#layout-menu a:hover,
#layout-menu a:focus,
#layout-menu a:active{
    text-decoration:none !important;
}

/* Ensure icon area stays aligned */
#layout-menu .menu-icon{
    margin:0 !important;
    flex:0 0 20px !important;
}

#layout-menu .menu-toggle:after{
    right:12px !important;
}

/* Main content must start after fixed sidebar */
.staff-main{
    width:calc(100% - 278px) !important;
    max-width:calc(100% - 278px) !important;
    margin-left:278px !important;
    overflow-x:hidden !important;
}

.staff-content{
    width:100% !important;
    max-width:100% !important;
    overflow-x:hidden !important;
}

.staff-content > *{
    max-width:100%;
}

/* Mobile drawer */
@media(max-width:1199px){
    #layout-menu{
        width:min(286px,86vw) !important;
        min-width:min(286px,86vw) !important;
        max-width:min(286px,86vw) !important;
    }

    .staff-main{
        width:100% !important;
        max-width:100% !important;
        margin-left:0 !important;
    }

    body:not(.staff-sidebar-open) #layout-menu{
        transform:translate3d(-105%,0,0) !important;
    }

    body.staff-sidebar-open #layout-menu{
        transform:translate3d(0,0,0) !important;
    }
}

@media(max-width:767px){
    #layout-menu .menu-inner{
        padding-bottom:34px !important;
    }

    .staff-topbar-title strong{
        max-width:150px !important;
    }
}
</style>


<style>
/* Lightweight shared component styles */
.staff-content .card{
    background:#fff;
}

.staff-content .form-control,
.staff-content .form-select,
.modal .form-control,
.modal .form-select{
    min-height:44px;
    border:1px solid var(--staff-border);
    border-radius:11px;
    box-shadow:none;
}

.staff-content .btn,
.modal .btn{
    min-height:39px;
    padding:8px 14px;
    border-radius:10px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    font-size:13px;
    font-weight:700;
}

.staff-content .table-responsive{
    overflow:auto;
    border:1px solid var(--staff-border);
    border-radius:14px;
    background:#fff;
}

.staff-content .table{
    margin-bottom:0;
}

.staff-content .table thead th{
    padding:13px 12px;
    color:#667085;
    background:#f8fafc;
    border-bottom:1px solid var(--staff-border);
    font-size:11px;
    font-weight:800;
    letter-spacing:.04em;
    text-transform:uppercase;
    white-space:nowrap;
}

.staff-content .table tbody td{
    padding:13px 12px;
    border-color:#edf0f4;
    vertical-align:middle;
}

.modal-content{
    overflow:hidden;
    border:0;
    border-radius:19px;
    box-shadow:0 28px 80px rgba(16,24,40,.22);
}

.modal-header,
.modal-footer{
    border-color:var(--staff-border);
}

.select2-container{
    width:100% !important;
}
</style>

@stack('styles')

</head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
                   @if(!empty($plan))
  <input type="hidden" id="expiry_date"  value="{{$plan->expiry}}"   />
  <input type="hidden" id="premuim"  value="{{$plan->package}}"   />
              @else
 @endif
<input type="hidden" id="user_email"  value="{{$teacherlogin->email}}"   />
<input type="hidden" id="affiliate_id"  value="{{$teacherlogin->affiliate_id}}"   />
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="/staff/dashboard" class="app-brand-link">
              <img
                src="{{ $staffLogoUrl }}"
                alt="{{ $affiliate_details->business_name ?? 'Institute Logo' }}"
                style="max-height:65px;"
              />
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item">
              <a href="/staff/dashboard" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>
            
            @if($status_details->list_business =='1')
            
                        <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
              
                 <img class="menu-icon" src="https://img.icons8.com/material-rounded/24/697a8d/overview-pages-3.png"   />
                <div data-i18n="Layouts">List Business &ensp;<span style="position: absolute;
    color: #696cff;margin-top: -7px;
    font-weight: 700;">Free</span></div>
              </a>

              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="/staff/business-listing/home" class="menu-link">
                    <div data-i18n="Without menu">Home</div>
                  </a>
                </li>
               
            
              </ul>
            </li>
            @else
            
            @endif
            
            @if($status_details->sell_courses =='1')
               <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
              
                 <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/sell.png"   />
                <div data-i18n="Layouts">Sell Courses</div>
              </a>

              <ul class="menu-sub">
                     <li class="menu-item">
                  <a href="{{url('staff/cosurse-listing/dashboard')}}" class="menu-link">
                    <div data-i18n="Without menu">Dashboard </div>
                  </a>
                </li>
               
                   <li class="menu-item">
                  <a href="{{url('staff/seller-profile')}}" class="menu-link">
                    <div data-i18n="Without menu"> Profile Setup</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/cosurse-listing/home')}}" class="menu-link">
                    <div data-i18n="Without menu">Create Course </div>
                  </a>
                </li>
               
               
            
              </ul>
            </li>
               @else
            
            @endif
            
            
             @if($status_details->website_manage =='1')
            
            <li class="menu-item" id="website_manage">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
            <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/domain.png"   />
                <div data-i18n="Layouts">Website Manage</div>
              </a>

              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{url('staff/managehome')}}" class="menu-link">
                    <div data-i18n="Without menu">Home Page</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/courselist')}}" class="menu-link">
                    <div data-i18n="Without navbar">Course Page</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/aboutusinfo')}}" class="menu-link">
                    <div data-i18n="Container">About Us Page</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/addteacher')}}" class="menu-link">
                    <div data-i18n="Fluid">Educators Page</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/addfaq')}}" class="menu-link">
                    <div data-i18n="Blank">Faq Page</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/addblog')}}" class="menu-link">
                    <div data-i18n="Blank">Blogs</div>
                  </a>
                </li>
                 <li class="menu-item">
                  <a href="/staff/web-inquiry" class="menu-link">
                    <div data-i18n="Blank">Website Inquiry</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/newsletters')}}" class="menu-link">
                    <div data-i18n="Blank">Newsletter</div>
                  </a>
                </li>
                
                <li class="menu-item">
                  <a href="{{url('staff/color-setting')}}" class="menu-link">
                    <div data-i18n="Blank">Colors</div>
                  </a>
                </li>

                <li class="menu-item">
                  <a href="/" target="_blank" class="menu-link">
                    <div data-i18n="Blank">My Website</div>
                  </a>
                </li>
               
              </ul>
            </li>
 @else
            
            @endif

            
                  @if($teacherlogin->affiliate_id == '2704')
            
             <li class="menu-item">
         <a href="{{url('staff/timetables')}}" class="menu-link">
             <img class="menu-icon" width="24" height="24"  src="https://img.icons8.com/windows/24/697a8d/story-time.png" alt="story-time"/>
                <div data-i18n="Layouts">Time Table</div>
              </a>

             
            </li>
       @endif
            
              @if($teacherlogin->affiliate_id == '2164')
            
                 <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
               <img class="menu-icon"  width="24" height="24" src="https://img.icons8.com/ios-filled/24/697a8d/timetable.png" alt="timetable"/>
                <div data-i18n="Account Settings">Batch Management</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{url('staff/batches')}}" class="menu-link">
                    <div data-i18n="Account">Batches</div>
                  </a>
                </li>
             
            
             
              
              </ul>
            </li>
            
            @endif
            

                <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/ios-filled/25/697a8d/layers.png" alt="layers"/>
                <div data-i18n="Account Settings">Batch</div>
              </a>
              <ul class="menu-sub">
                   <li class="menu-item">
                  <a href="{{url('staff/batches-2')}}" class="menu-link">
                    <div data-i18n="Account">Batch </div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/batch-2/attendance')}}" class="menu-link">
                    <div data-i18n="Account"> Batch Attendance </div>
                  </a>
                </li>
              
           
             
              </ul>
            </li>
            
        
                  <li class="menu-header small text-uppercase"><span class="menu-header-text">Management System</span></li>
           @if($status_details->front_office =='1')
          <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/system-task.png"   />
                <div data-i18n="Account Settings">Front  Office</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{url('staff/viewenquiry')}}" class="menu-link">
                    <div data-i18n="Account">Admission Enquiry</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/visitors')}}" class="menu-link">
                    <div data-i18n="Notifications">Visitor Books</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/generalcalls')}}" class="menu-link">
                    <div data-i18n="Connections">Absent Calling</div>
                  </a>
                </li>

                <li class="menu-item">
                  <a href="{{url('staff/sources')}}" class="menu-link">
                    <div data-i18n="Connections">Front Office Setup </div>
                  </a>
                </li>
              
              </ul>
            </li>
            
            @else
            
            @endif
           @if($status_details->student_info =='1')
         <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/student-male.png"   />
                <div data-i18n="Account Settings">Student  Information</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{url('staff/student/admission')}}" class="menu-link">
                    <div data-i18n="Account">Student Admission </div>
                  </a>
                </li>
                  <li class="menu-item">
                  <a href="{{url('staff/student/course/completed')}}" class="menu-link">
                    <div data-i18n="Account">Course Completed </div>
                  </a>
                </li>
                   <li class="menu-item">
                  <a href="{{url('staff/add-student-idcard')}}" class="menu-link">
                    <div data-i18n="Badges">Student Id Cards</div>
                  </a>
                </li>
              <li class="menu-item">
                  <a href="{{url('staff/pdf/documents')}}" class="menu-link">
                    <div data-i18n="Buttons">PDF Upload</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/student/category')}}" class="menu-link">
                    <div data-i18n="Notifications">Setup Info.</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/student/trash')}}" class="menu-link">
                    <div data-i18n="Notifications">Trash</div>
                  </a>
                </li>
               
           
             
              </ul>
            </li>
            
            @else
            
            @endif
            
            @if($status_details->fee_collection =='1')
             <li class="menu-item">
              <a href="{{url('staff/collect/fee')}}" class="menu-link ">
               <img class="menu-icon" src="https://img.icons8.com/fluency-systems-regular/24/697a8d/pay.png"   />
                <div data-i18n="Account Settings">Fee Collection</div>
              </a>
            
            </li>
            @else
            
            @endif
            
            @if($status_details->attendance =='1')
            
            @if($teacherlogin->affiliate_id == '2342')
            
                 <li class="menu-item">
              <a href="{{url('staff/student-attendance/v2')}}" class="menu-link">
                <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                <div data-i18n="Extended UI">Attendance </div>
              </a>
            
            </li>
             @elseif($teacherlogin->affiliate_id == '2834')
                <li class="menu-item">
              <a href="{{url('staff/student-attendance/v2')}}" class="menu-link">
                <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                <div data-i18n="Extended UI">Attendance </div>
              </a>
            
            </li>
             
            @else
              <li class="menu-item">
              <a href="{{url('staff/student-attendance')}}" class="menu-link">
                <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                <div data-i18n="Extended UI">Attendance </div>
              </a>
            
            </li>
            
            @endif
            
            @else
            
            
            @endif
            @if($status_details->examination =='1')
                
            
            
            @endif
            
            
               @if($status_details->hr_manager =='1')
               
               <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/networking-manager.png"   />
                <div data-i18n="Misc">HR Manager</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="/staff/add-staff-idcard" class="menu-link">
                    <div data-i18n="Error">Staff Directory</div>
                  </a>
                </li>
                 
             
                <li class="menu-item">
                  <a href="{{url('staff/leave-request')}}" class="menu-link">
                    <div data-i18n="Under Maintenance">Leave Request</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/leave-type')}}" class="menu-link">
                    <div data-i18n="Under Maintenance">Leave Type</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/staff-department')}}" class="menu-link">
                    <div data-i18n="Under Maintenance">Department</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/staff-designation')}}" class="menu-link">
                    <div data-i18n="Under Maintenance">Designation</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/payroll')}}" class="menu-link">
                    <div data-i18n="Under Maintenance">Payroll</div>
                  </a>
                </li>
              </ul>
            </li>
               @else
               
               @endif
               
               
                @if($status_details->income =='1')
                <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/growing-money.png"   />
                <div data-i18n="Extended UI">Incomes </div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{url('staff/add-income')}}" class="menu-link">
                    <div data-i18n="Perfect Scrollbar">Add Income</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/income-head')}}" class="menu-link">
                    <div data-i18n="Perfect Scrollbar">Income Head</div>
                  </a>
                </li>
              
              </ul>
            </li>
                
                @else
                
                
                @endif
                @if($status_details->expenses =='1')
                    <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/tax.png"   />
                <div data-i18n="Extended UI">Expenses </div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{url('staff/add-expense')}}" class="menu-link">
                    <div data-i18n="Perfect Scrollbar">Add Expense</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('staff/expense-head')}}" class="menu-link">
                    <div data-i18n="Perfect Scrollbar">Expense Head</div>
                  </a>
                </li>
              
              </ul>
            </li>
                
                @else
                
                
                @endif
                
                   <li class="menu-item {{ Request::is('staff/holiday/calendar*') || Request::is('staff/calendar*') ? 'active' : '' }}">
            <a href="{{url('staff/holiday/calendar')}}" class="menu-link">
                <img class="menu-icon" width="24" height="24" src="https://img.icons8.com/697a8d/24/calendar.png" alt="calendar"/>
                <div data-i18n="Layouts">Calendar</div>
            </a>
        </li>
        
                 @endif
            

          <li class="menu-item">
              <a href="{{url('teacher/logout')}}"      class="menu-link">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div data-i18n="Basic">LogOut</div>
              </a>
            </li>
          </ul>
        </aside>
        <!-- / Menu -->
        
        
        
        <main class="staff-main">
          <header class="staff-topbar">
            <div class="staff-topbar-left">
              <button
                type="button"
                class="staff-sidebar-trigger"
                id="staffSidebarTrigger"
                aria-label="Open navigation"
                aria-controls="layout-menu"
                aria-expanded="false"
              >
                <i class="bx bx-menu-alt-left"></i>
              </button>

              <div class="staff-topbar-title">
                <small>STAFF ERP</small>
                <strong>{{ $affiliate_details->business_name ?? 'Institute' }}</strong>
              </div>
            </div>

            <div class="staff-topbar-right">
              <span class="staff-topbar-date">{{ $formattedDateTime }}</span>

              <a href="{{ url('/') }}" target="_blank" class="staff-topbar-icon" title="Open website">
                <i class="bx bx-globe"></i>
              </a>

              <div class="staff-profile-dropdown" id="staffProfileDropdown">
                <button
                  type="button"
                  class="staff-profile"
                  id="staffProfileToggle"
                  aria-expanded="false"
                  aria-haspopup="true"
                >
                  <span class="staff-avatar">{{ $firstLetter }}</span>

                  <span class="staff-profile-text">
                    <strong>{{ $teacherlogin->name ?? 'Staff Member' }}</strong>
                    <span>
                      @if(!empty($status_details->staff_group))
                        {{ $status_details->staff_group }}@if(!empty($status_details->standard)) &bull; {{ $status_details->standard }}@endif
                      @else
                        Staff Account
                      @endif
                    </span>
                  </span>

                  <i class="bx bx-chevron-down staff-profile-chevron"></i>
                </button>

                <div class="staff-profile-menu" id="staffProfileMenu">
                  <div class="staff-profile-menu-head">
                    <span class="staff-profile-menu-avatar">{{ $firstLetter }}</span>
                    <div>
                      <strong>{{ $teacherlogin->name ?? 'Staff Member' }}</strong>
                      <span>{{ $teacherlogin->email ?? '' }}</span>
                      @if(!empty($status_details->staff_group))
                        <div class="mt-1 d-flex gap-1 flex-wrap">
                          <span class="badge bg-primary text-white" style="font-size:10px;">{{ $status_details->staff_group }}</span>
                          @if(!empty($status_details->standard))
                            <span class="badge bg-info text-white" style="font-size:10px;">{{ $status_details->standard }}</span>
                          @endif
                        </div>
                      @endif
                    </div>
                  </div>

                  <div class="staff-profile-menu-divider"></div>

                  <a href="{{ url('staff/dashboard') }}" class="staff-profile-menu-item">
                    <span class="staff-profile-menu-icon"><i class="bx bx-grid-alt"></i></span>
                    <span>
                      <strong>Dashboard</strong>
                      <small>Return to staff dashboard</small>
                    </span>
                  </a>

                  <div class="staff-profile-menu-divider"></div>

                  <a href="{{ url('teacher/logout') }}" class="staff-profile-menu-item logout-item">
                    <span class="staff-profile-menu-icon"><i class="bx bx-log-out"></i></span>
                    <span>
                      <strong>Logout</strong>
                      <small>End your current session</small>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </header>

          <section class="staff-content">
            @yield('testcontent')
          </section>
        </main>

    
        
         <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                                                     <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Ready to leave?  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <a class="btn btn-primary "  href="{{route('logout')}}">Logout</a>
                </div>
            </div>
        </div>
    </div>
    
 
<!--All Plan Modal-->


<!-- Common Modal -->
<div class="modal fade" id="commonmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  @if(!empty($plan))   
             @if($plan->package === "Free Trial")
               <div class="modal-dialog modal-xl">
                     @elseif($plan->package === "Start-Up Plan")
                     <div class="modal-dialog modal-xl">
                         @else
                     <div class="modal-dialog modal-md">
                   @endif
             @else
  <div class="modal-dialog modal-xl ">
      @endif
    <div class="modal-content">
      <div class="modal-header" style="border-bottom:1px solid #ebebeb;">
         @if(!empty($plan)) 
         
         @if($plan->package === "Free Trial")
                 <h1 class="modal-title fs-5" id="staticBackdropLabel">Choose Plan</h1>
                 @elseif($plan->package === "Start-Up Plan")
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Choose Plan</h1>
                @elseif($plan->package === "Premium")
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Enterprise Plan Enquiry</h1>

                @else
                
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Choose Plan</h1>

                @endif


         @else
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Choose Plan</h1>
        
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="row">
             @if(!empty($plan))   
             @if($plan->package === "Free Trial")
             
             
  <div class="col-lg-4 col-md-6 mb-2">  


<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>Subscription Plan</h3>
			<span class="plan-currency">₹</span>
			<span class="value">15000 </span>
			<span class="period">/ per year</span>

		 <!--<p class="text-center mt-3 premium_modal_btn" style="font-size:15px;color:green;cursor: pointer;">See Benefits</p>-->

		</div>
		<div class="plan-features">
			<a class="text-center button btn btn-success btn_start_up" href="javascript:void(0);">Buy Now</a>
		</div>
	</div>
</div> 
       <div class="col-lg-4 col-md-6 mb-2">  

<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>White label Plan</h3>
		
			<span class="plan-currency">₹</span>
			<span class="value">45000</span>
			<span class="period">/ One time</span>
	<p class="text-center mt-3 " style="font-size:15px;  margin-bottom: -9px;color:green;cursor: pointer;">₹ 5000/- renewal yearly</p>

		</div>
		<div class="plan-features">
			<a class="button btn btn-success btn_sell_course_plan" href="javascript:void(0);">Buy Now</a>
		</div>
	</div>
	
	
</div> 
       <div class="col-lg-4 col-md-6 mb-2">  
<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>Enterprise Plan</h3>
			      

			<!--<span class="plan-currency">₹</span>-->
			<p class="value" style="margin-bottom: 5px;">Enquiry Now</p>
			<p class="period" style="">custom plan </p>
				<!--<p class="text-center mt-3 sellcourse_modal_btn" style="font-size:15px;color:green;cursor: pointer;">See Benefits</p>-->
			 
		</div>
		<div class="plan-features">
		
			

			<a class="button btn btn-success btn_enterprise" href="javascript:void(0);">Contact Us </a>
		</div>
	</div>
</div> 
<div class="col-lg-12 col-md-12 mb-2 mt-2">
    <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header" style="  display: flex;
  justify-content: center;background:unset;border:unset;">
            
                        <button class="text-center "  style="font-size: 17px;
  background:#0cbc87;color:#ffffff;
  border: unset;
  padding: 5px;border-radius:7px;" type="button" >See All Benefits</button>

        </h2>
        <div class="accordion-content">
            
        	<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class=" p-3 rounded-3" style="background:#f5f7f9 !important;">
					<div class="row align-items-center">
						<div class="col-md-6 text-center text-md-start">
							<h5 class="mb-2 mb-md-0"> Ed-Tech Marketplace</h5>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">Subscription</h6>
								</div>
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">White Label</h6>
								</div>
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">Enterprise</h6>
								</div>
							</div>
						</div>
					</div>
				</div>

			
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Business Showcase on Digital Class</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marketplace Listing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Own Mobile App</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success">Basic</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">IOS App</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-danger bg-opacity-10  text-danger" title="Yes" data-bs-toggle="tooltip"><i class="fa fa-close"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-danger bg-opacity-10  text-danger" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-close"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

			
			</div>
		</div> 
		<!-- Table END --> 
		
			<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">ERP Management System</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">White Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Front Office Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             	<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Admission Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Fees Collection Modules</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Receipt Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">ID Card Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Admit Card Design</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Examination Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marksheet Prepare</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">HR /Pyroll Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Certificate Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Students Attandance</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Income & Expense Record</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Communication</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Whats app API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">SMS API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Email API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Automation Tools</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
		

			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Website Builder</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">White Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Home Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Course Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">About us Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Portfolio Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Educator Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Faq Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Blog Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Newsletter Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Contact us Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Social Media Integrate</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">SEO / Goolge Indexing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Inquiry Form</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Inquiry Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Meta Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
		

			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Course Selling</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Whiite Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Course Listing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							    <div class="btn bg-success bg-opacity-10  text-success">Unlimited</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							     <div class="btn bg-success bg-opacity-10  text-success">DC Seller</div>
							</div>
							<!-- Check -->
						<div class="col-4 d-flex justify-content-center">
							     <div class="btn bg-success bg-opacity-10  text-success">DC Seller</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Pramotion on Platform</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>	
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marketing By Digital Class</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>	
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Earning Program Via Affiliate</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -5px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
            
            
            
            		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Assignments</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									
                   <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">SDK Integration</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Live Session</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">User Access Rights </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Online Payment Gateway </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enterprise-Grade" style="  margin-left: -25px;" data-bs-toggle="tooltip">Grade A</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Marketing Automation </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enterprise-Grade" style="  margin-left: -25px;" data-bs-toggle="tooltip">Grade A</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Email & SMS Notification </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" title=" With API Charge" style="  margin-left: -15px;" data-bs-toggle="tooltip">API</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Multi Branch Features </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
	
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Domain </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
											<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Server </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">24/7 Support </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -5px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" title="Dedicated Support" style="  margin-left: -25px;" data-bs-toggle="tooltip">Dedicated Supp.</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Data Backup </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" title="From Dashboard" style="  margin-left: -5px;" data-bs-toggle="tooltip">From Dash.</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" title="From Dashboard" style="  margin-left: -15px;" data-bs-toggle="tooltip">From Dash.</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	  <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -5px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Integration with LMS</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	  <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		

		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Live Chat Support</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Webinar Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
							<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" title="Full" style="  margin-left: -25px;" data-bs-toggle="tooltip">Full</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">API Access</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-success bg-opacity-10  text-success" title="Premium Access" style="  margin-left: -25px;" data-bs-toggle="tooltip">Premium Access</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Third Party Integration</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-success bg-opacity-10  text-success" title="Extensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Extensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Reports</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
 <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Performance Dashboard</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
                                <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Membership & Subscription Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Bar Code System </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Finger Print Device Setup </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Digital Downloads </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">AI-Based Recommendations </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Customizable Certificates </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Video Hosting & Streaming </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Advanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Advanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Library Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Virtual Classroom Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Library Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Virtual Classroom Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END --> 
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto" >
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Feature Development </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Available" style="  margin-left: -25px;" data-bs-toggle="tooltip">Available</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Integration Solutions </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">AI-Powered Analytics </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Advanced Data Export </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Priority Feature Requests </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Multi-Tenant Architecture </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
		
        </div>
    </div>
  
  
  
</div>
</div>
             
             @elseif($plan->package === "Start-Up Plan")
             
        

  <div class="col-lg-4 col-md-6 mb-2">  


<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>Subscription Plan</h3>
			<span class="plan-currency">₹</span>
			<span class="value">15000 </span>
			<span class="period">/ per year</span>

		 <!--<p class="text-center mt-3 premium_modal_btn" style="font-size:15px;color:green;cursor: pointer;">See Benefits</p>-->

		</div>
		<div class="plan-features">
			<a class="text-center button btn btn-success btn_start_up" href="javascript:void(0);">Buy Now</a>
		</div>
	</div>
</div> 
       <div class="col-lg-4 col-md-6 mb-2">  

<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>White label Plan</h3>
		
			<span class="plan-currency">₹</span>
			<span class="value">45000</span>
			<span class="period">/ One time</span>
	<p class="text-center mt-3 " style="font-size:15px;  margin-bottom: -9px;color:green;cursor: pointer;">₹ 5000/- renewal yearly</p>

		</div>
		<div class="plan-features">
			<a class="button btn btn-success btn_sell_course_plan" href="javascript:void(0);">Buy Now</a>
		</div>
	</div>
	
	
</div> 
       <div class="col-lg-4 col-md-6 mb-2">  
<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>Enterprise Plan</h3>
			      

			<!--<span class="plan-currency">₹</span>-->
			<p class="value" style="margin-bottom: 5px;">Enquiry Now</p>
			<p class="period" style="">custom plan </p>
				<!--<p class="text-center mt-3 sellcourse_modal_btn" style="font-size:15px;color:green;cursor: pointer;">See Benefits</p>-->
			 
		</div>
		<div class="plan-features">
		
			

			<a class="button btn btn-success btn_enterprise" href="javascript:void(0);">Contact Us </a>
		</div>
	</div>
</div> 

<div class="col-lg-12 col-md-12 mb-2 mt-2">
    <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header" style="  display: flex;
  justify-content: center;background:unset;border:unset;">
            
                        <button class="text-center "  style="font-size: 17px;
  background:#0cbc87;color:#ffffff;
  border: unset;
  padding: 5px;border-radius:7px;" type="button" >See All Benefits</button>

        </h2>
        <div class="accordion-content">
            
        	<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class=" p-3 rounded-3" style="background:#f5f7f9 !important;">
					<div class="row align-items-center">
						<div class="col-md-6 text-center text-md-start">
							<h5 class="mb-2 mb-md-0"> Ed-Tech Marketplace</h5>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">Subscription</h6>
								</div>
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">White Label</h6>
								</div>
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">Enterprise</h6>
								</div>
							</div>
						</div>
					</div>
				</div>

			
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Business Showcase on Digital Class</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marketplace Listing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Own Mobile App</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success">Basic</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">IOS App</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-danger bg-opacity-10  text-danger" title="Yes" data-bs-toggle="tooltip"><i class="fa fa-close"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-danger bg-opacity-10  text-danger" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-close"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

			
			</div>
		</div> 
		<!-- Table END --> 
		
			<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">ERP Management System</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">White Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Front Office Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             	<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Admission Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Fees Collection Modules</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Receipt Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">ID Card Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Admit Card Design</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Examination Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marksheet Prepare</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">HR /Pyroll Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Certificate Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Students Attandance</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Income & Expense Record</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Communication</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Whats app API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">SMS API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Email API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Automation Tools</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
		

			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Website Builder</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">White Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Home Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Course Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">About us Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Portfolio Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Educator Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Faq Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Blog Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Newsletter Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Contact us Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Social Media Integrate</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">SEO / Goolge Indexing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Inquiry Form</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Inquiry Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Meta Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
		

			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Course Selling</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Whiite Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Course Listing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							    <div class="btn bg-success bg-opacity-10  text-success">Unlimited</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							     <div class="btn bg-success bg-opacity-10  text-success">DC Seller</div>
							</div>
							<!-- Check -->
						<div class="col-4 d-flex justify-content-center">
							     <div class="btn bg-success bg-opacity-10  text-success">DC Seller</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Pramotion on Platform</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>	
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marketing By Digital Class</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>	
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Earning Program Via Affiliate</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -5px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
            
            
            
            		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Assignments</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									
                   <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">SDK Integration</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Live Session</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">User Access Rights </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Online Payment Gateway </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enterprise-Grade" style="  margin-left: -25px;" data-bs-toggle="tooltip">Grade A</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Marketing Automation </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enterprise-Grade" style="  margin-left: -25px;" data-bs-toggle="tooltip">Grade A</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Email & SMS Notification </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" title=" With API Charge" style="  margin-left: -15px;" data-bs-toggle="tooltip">API</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Multi Branch Features </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
	
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Domain </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
											<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Server </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">24/7 Support </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -5px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" title="Dedicated Support" style="  margin-left: -25px;" data-bs-toggle="tooltip">Dedicated Supp.</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Data Backup </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" title="From Dashboard" style="  margin-left: -5px;" data-bs-toggle="tooltip">From Dash.</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" title="From Dashboard" style="  margin-left: -15px;" data-bs-toggle="tooltip">From Dash.</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	  <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -5px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Integration with LMS</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	  <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Live Chat Support</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Webinar Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
							<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" title="Full" style="  margin-left: -25px;" data-bs-toggle="tooltip">Full</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">API Access</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-success bg-opacity-10  text-success" title="Premium Access" style="  margin-left: -25px;" data-bs-toggle="tooltip">Premium Access</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Third Party Integration</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-success bg-opacity-10  text-success" title="Extensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Extensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Reports</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
 <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Performance Dashboard</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
                                <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Membership & Subscription Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Bar Code System </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Finger Print Device Setup </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Digital Downloads </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">AI-Based Recommendations </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Customizable Certificates </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Video Hosting & Streaming </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Advanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Advanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Library Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Virtual Classroom Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Library Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Virtual Classroom Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END --> 
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto" >
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Feature Development </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Available" style="  margin-left: -25px;" data-bs-toggle="tooltip">Available</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Integration Solutions </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">AI-Powered Analytics </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Advanced Data Export </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Priority Feature Requests </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Multi-Tenant Architecture </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
		
        </div>
    </div>
  
  
  
</div>
</div>
             
             @else
             <div class="col-md-12">  
<div class="card" style="">
    <div class="card-body" style="">

       
       <form method="POST" id="enquiry_form">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name</label>
    <input type="text" class="form-control" name="name" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email</label>
    <input type="email" class="form-control" name="email"  aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Phone</label>
    <input type="text" name="phone"  class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
      
    
							<label class="form-label">Who you are ?</label>
							<select class="form-select js-choice z-index-9" name="type" aria-label=".form-select-sm" required>
								<option  selected disabled>Select </option>
								<option value="Institute">Institute</option>
								<option value="School">School</option>
								<option value="College">College</option>
							
							</select>
						

  </div>
  
  <div class="mb-3">
      	<label class="form-label">Message *</label>
							<textarea class="form-control" rows="3" name="message" required></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
    </div>
    
</div>
</div> 
             
             @endif
             @else
             
        <div class="col-lg-3 col-md-6 mb-2">  
        
        
        <div class="plan color-1 four columns" style="">
        <div class="plan-price">
        <h3>Free Trial</h3>
        <p class="card-text" style="    font-size: 18px;">Unlock all premium features.</p>
        
        <span style="font-size: 15px;">validity : 3 days</span>
  <!--              <p class="text-center  free_modal_btn" style=" font-size:15px;color:green;cursor: pointer;  margin-top: 5px;-->
  <!--margin-bottom: -11px;">See Benefits</p>-->

        </div>
        <div class="plan-features">
            @if(!empty($trial_plan))
            
              <a class="button btn btn-success" href="javascript:void(0);">Already Used</a>
            @else
        <a class="button btn btn-success btn_free_trial" href="javascript:void(0);">Try Now</a>
        
        @endif
        </div>
        </div>
        </div> 
        
                <div class="col-lg-3 col-md-6 mb-2">  


<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>Subscription Plan</h3>
			<span class="plan-currency">₹</span>
			<span class="value">15000 </span>
			<span class="period">/ per year</span>

		 <!--<p class="text-center mt-3 premium_modal_btn" style="font-size:15px;color:green;cursor: pointer;">See Benefits</p>-->

		</div>
		<div class="plan-features">
			<a class="text-center button btn btn-success btn_start_up" href="javascript:void(0);">Buy Now</a>
		</div>
	</div>
</div> 
       <div class="col-lg-3 col-md-6 mb-2">  

<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>White label Plan</h3>
		
			<span class="plan-currency">₹</span>
			<span class="value">45000</span>
			<span class="period">/ One time</span>
	<p class="text-center mt-3 " style="font-size:15px;  margin-bottom: -9px;color:green;cursor: pointer;">₹ 5000/- renewal yearly</p>

		</div>
		<div class="plan-features">
			<a class="button btn btn-success btn_sell_course_plan" href="javascript:void(0);">Buy Now</a>
		</div>
	</div>
	
	
</div> 
       <div class="col-lg-3 col-md-6 mb-2">  
<div class="plan color-1 four columns">
		<div class="plan-price">
			<h3>Enterprise Plan</h3>
			      

			<!--<span class="plan-currency">₹</span>-->
			<p class="value" style="margin-bottom: 5px;">Enquiry Now</p>
			<p class="period" style="">custom plan </p>
				<!--<p class="text-center mt-3 sellcourse_modal_btn" style="font-size:15px;color:green;cursor: pointer;">See Benefits</p>-->
			 
		</div>
		<div class="plan-features">
		
			

			<a class="button btn btn-success btn_enterprise" href="javascript:void(0);">Contact Us </a>
		</div>
	</div>
</div> 
<div class="col-lg-12 col-md-12 mb-2 mt-2">
    <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header" style="  display: flex;
  justify-content: center;background:unset;border:unset;">
            
                        <button class="text-center "  style="font-size: 17px;
  background:#0cbc87;color:#ffffff;
  border: unset;
  padding: 5px;border-radius:7px;" type="button" >See All Benefits</button>

        </h2>
        <div class="accordion-content">
            
        	<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class=" p-3 rounded-3" style="background:#f5f7f9 !important;">
					<div class="row align-items-center">
						<div class="col-md-6 text-center text-md-start">
							<h5 class="mb-2 mb-md-0"> Ed-Tech Marketplace</h5>
						</div>
						<div class="col-md-6">
							<div class="row">
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">Subscription</h6>
								</div>
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">White Label</h6>
								</div>
								<div class="col-4 text-center py-2">
									<h6 class="mb-0">Enterprise</h6>
								</div>
							</div>
						</div>
					</div>
				</div>

			
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Business Showcase on Digital Class</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip">Yes</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marketplace Listing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Own Mobile App</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success">Basic</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
									<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">IOS App</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-danger bg-opacity-10  text-danger" title="Yes" data-bs-toggle="tooltip"><i class="fa fa-close"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-danger bg-opacity-10  text-danger" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-close"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

			
			</div>
		</div> 
		<!-- Table END --> 
		
			<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">ERP Management System</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">White Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Front Office Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             	<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Yes" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Admission Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Fees Collection Modules</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Receipt Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">ID Card Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Admit Card Design</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Examination Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marksheet Prepare</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">HR /Pyroll Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Certificate Generation</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Students Attandance</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Income & Expense Record</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Communication</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Whats app API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">SMS API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Email API Integration</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Automation Tools</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success">Basic*</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
		

			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-5">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Website Builder</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">White Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Home Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Course Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">About us Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Portfolio Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Educator Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Faq Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Blog Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Newsletter Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Contact us Page</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Social Media Integrate</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">SEO / Goolge Indexing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Inquiry Form</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Inquiry Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->
				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Meta Management</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
                             <div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							  <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" data-bs-toggle="tooltip">Custom</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
		

			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Course Selling</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Subscription</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Whiite Label</h6>
									</div>
									<div class="col-4 text-center py-2">
										<h6 class="mb-0">Enterprise</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Course Listing</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							    <div class="btn bg-success bg-opacity-10  text-success">Unlimited</div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							     <div class="btn bg-success bg-opacity-10  text-success">DC Seller</div>
							</div>
							<!-- Check -->
						<div class="col-4 d-flex justify-content-center">
							     <div class="btn bg-success bg-opacity-10  text-success">DC Seller</div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Pramotion on Platform</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>	
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
				<hr class="m-0"> <!-- Divider -->

				<!-- Table item -->
				<div class="row align-items-center p-3">
					<div class="col-md-6 text-center text-md-start">
						<h6 class="mb-3 mb-md-0">Marketing By Digital Class</h6>	
					</div>
					<!-- Content -->
					<div class="col-md-6 pt-2 pt-md-0">
						<div class="row">
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
							<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>	
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
							<!-- Check -->
							<div class="col-4 d-flex justify-content-center">
								<div class="btn bg-success bg-opacity-10  text-success" title="Commission Basis" data-bs-toggle="tooltip"><i class="fas fa-check"></i></div>
							</div>
						</div>
					</div>
				</div> <!-- Row END -->
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Earning Program Via Affiliate</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -5px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
            
            
            
            		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Assignments</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									
                   <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">SDK Integration</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Live Session</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">User Access Rights </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Online Payment Gateway </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enterprise-Grade" style="  margin-left: -25px;" data-bs-toggle="tooltip">Grade A</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Marketing Automation </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enterprise-Grade" style="  margin-left: -25px;" data-bs-toggle="tooltip">Grade A</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Email & SMS Notification </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" title="Basic" style="  margin-left: -5px;" data-bs-toggle="tooltip">Basic*</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" title=" With API Charge" style="  margin-left: -15px;" data-bs-toggle="tooltip">API</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Multi Branch Features </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
	
		<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Domain </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
											<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Server </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">24/7 Support </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -5px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" title="Dedicated Support" style="  margin-left: -25px;" data-bs-toggle="tooltip">Dedicated Supp.</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Data Backup </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-success bg-opacity-10  text-success" title="From Dashboard" style="  margin-left: -5px;" data-bs-toggle="tooltip">From Dash.</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									 <div class="btn bg-success bg-opacity-10  text-success" title="From Dashboard" style="  margin-left: -15px;" data-bs-toggle="tooltip">From Dash.</div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	  <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -5px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Integration with LMS</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								 <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	  <div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		

		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Live Chat Support</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -25px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Webinar Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
							<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									<div class="btn bg-success bg-opacity-10  text-success" title="Full" style="  margin-left: -25px;" data-bs-toggle="tooltip">Full</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">API Access</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-success bg-opacity-10  text-success" title="Premium Access" style="  margin-left: -25px;" data-bs-toggle="tooltip">Premium Access</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Third Party Integration</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	 <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-success bg-opacity-10  text-success" title="Extensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Extensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Reports</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
 <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
				<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Performance Dashboard</h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									  <div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
								<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
                                <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Membership & Subscription Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Bar Code System </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Finger Print Device Setup </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Digital Downloads </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">AI-Based Recommendations </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Customizable Certificates </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Fully Customizable" style="  margin-left: -25px;" data-bs-toggle="tooltip">Custom</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Video Hosting & Streaming </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Advanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Advanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Library Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Virtual Classroom Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Library Management </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Comprehensive" style="  margin-left: -25px;" data-bs-toggle="tooltip">Comprehensive</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Virtual Classroom Integration </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Enhanced" style="  margin-left: -25px;" data-bs-toggle="tooltip">Enhanced</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END --> 
		
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto" >
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Feature Development </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									    <div class="btn bg-success bg-opacity-10  text-success" title="Available" style="  margin-left: -25px;" data-bs-toggle="tooltip">Available</div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
	
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Custom Integration Solutions </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">AI-Powered Analytics </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Advanced Data Export </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3"  style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Priority Feature Requests </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
			<!-- Table START -->
		<div class="row mb-2">
			<div class="col-lg-10 mx-auto">
				<!-- Title -->
				<div class="row">
					<div class="col-12  p-3 rounded-3" style="background:#f5f7f9 !important;">
						<div class="row align-items-center">
							<div class="col-md-6 text-center text-md-start">
								<h5 class="mb-2 mb-md-0">Multi-Tenant Architecture </h5>
							</div>
							<div class="col-md-6">
								<div class="row">
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -5px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
										<div class="btn bg-danger bg-opacity-10  text-danger" style="  margin-left: -15px;"><i class="fas fa-close"></i></div>
									</div>
									<div class="col-4 text-center py-2" style="  display: flex;justify-content: center;">
									   	<div class="btn bg-success bg-opacity-10  text-success" style="  margin-left: -15px;"><i class="fas fa-check"></i></div>
									
									</div>
								
								</div>
							</div>
						</div>
					</div>
				</div>

			

		
			</div>
		</div>
		<!-- Table END -->  
		
		
        </div>
    </div>
  
  
  
</div>
</div>

@endif
</div>
      </div>

    </div>
  </div>
</div>
<!--Common Modal-->

<!-- Premium Modal -->
<div class="modal fade" id="getpremiummodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Subscription Plan</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<div class="card text-center">
    <div class="card-body">
        <h4 class="card-subtitle mb-3 text-danger">Discounted Price: ₹ 15000/year </h4>
        <p class="card-text">Unlock all premium features for a discounted price!</p>
        <a href="javascript:void(0);" class="btn btn-lg btn-primary btn_premium">Buy Now</a>
        
    </div>
    
   <div class="col-lg-12 col-md-12 col-12" >

          <p class="text-center" style="color:green;">See Benefits</p>
          
          <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header">
            
                        <button class="accordian_net_btn " type="button" >1.  Get Website &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

        </h2>
        <div class="accordion-content">
            
                          <ul style="text-align: left;">
    <li>💻 Dynamic Website Creation</li>
    <li>📱 Perfect Responsive Design</li>
    <li>👩‍💼 User-Friendly Admin Panel</li>
    <li>📝 Pre-designed Pages (Home, Courses, Tutor, Contact Us)</li>
    <li>📬 Efficient Inquiry Management</li>
    <li>🔍 Built-in SEO</li>
    <li>💳 Seamless Course Selling</li>
    <li>🎨 Enhanced Customization Options</li>
    <li>🛠 Advanced SEO Tools</li>
    <li>📊 Integrated Analytics Dashboard</li>
    <li>🤝 Dedicated Customer Support</li>
    <li>🥇 Priority Listing on Digital Class Marketplace</li>
    <li>📄 Unlimited Pages and Features</li>
    <li>🎩 VIP Support with Dedicated Account Manager</li>
    <li>🚀 Exclusive Marketing Campaigns</li>
    <li>🔔 Priority Access to New Features and Updates</li>
</ul> 
            
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">
                        <button class="accordian_net_btn" type="button">2. Advertise on  Marketplace  &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
            
             <ul style="text-align: left;">
                                  <li>📅 Showcase 365 days on Digital Class.</li>
                                  <li>🌐 Reach wide at low cost.</li>
                                  <li>🥇 Secure top marketplace spot.</li>
                                  <li>🔍 Digital Class's SEO drives traffic.</li>
                                  <li>💡 Access motivated students consistently.</li>
                                  <li>🗨 Boost brand recognition effortlessly.</li>
                                  <li>📊 Utilize insightful marketing data.</li>
                                  <li>🤝 Build trust with students.</li>
                                  <li>💰 Benefit from affordable ads.</li>
                                  <li>🤝 Explore collaborations easily.</li>
                                  <li>🚀 Foster growth and innovation.</li>
                                  <li>🌍 Engage diverse students</li>
                              </ul>  
        </div>
    </div>
  
    <div class="accordion-item">
        <h2 class="accordion-header">
                        <button class="accordian_net_btn" type="button" >3. Institute Management Soft. &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

            
        </h2>
        <div class="accordion-content">
<ul style="text-align: left;">
    <li>📊 Dashboard Interface</li>
    <li>🏢 Reception Management</li>
    <li>📚 Course Management</li>
    <li>🎓 Student Management</li>
    <li>👩‍💼 Staff Management</li>
    <li>📜 Certificate Management</li>
    <li>📦 Resource Allocation</li>
    <li>💰 Financial Management</li>
    <li>📧 Communication Tools</li>
    <li>📊 Reporting and Analytics</li>
    <li>🔗 Integration Capabilities</li>
    <li>📱 Manage with Mobile App</li>
</ul>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">  
        <button class="accordian_net_btn" type="button">4. Sell Unlimited Courses  &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
                       <ul style="text-align: left;">
    <li>📝 Marketplace Listing</li>
    <li>👀 Increased Visibility</li>
    <li>🚀 Boosted Enrollments</li>
    <li>🔄 Seamless Selling Process</li>
    <li>💰 Cost-Effective Solutions</li>
    <li>📢 Marketing Support</li>
    <li>📊 Analytics and Insights</li>
    <li>💳 Flexible Pricing Options</li>
    <li>🤝 Continuous Support Services</li>
    <li>🔗 Integration with Institute Management</li>
    <li>📞 Accessible Customer Assistance</li>
    <li>📈 Enhanced Course Promotion Features</li>
    <li>🖥 User-Friendly Interface</li>
    <li>💼 Transparent Commission Structure</li>
    <li>🔄 Regular Platform Update</li>
</ul>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">  
        <button class="accordian_net_btn" type="button">5. Earning via Digital Class &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
<ul style="text-align: left;">
        <li>📝 Additional Revenue Stream</li>
        <li>👀 No Product Creation Required</li>
        <li>🚀 Boosted Enrollments</li>
        <li>🔄 Minimal Risk</li>
        <li>💰 Passive Income Potential</li>
        <li>💳 Flexible Work Schedule</li>
        <li>📊 Scalability</li>
        <li>📢 Access to Marketing Resources</li>
        <li>🔗 Networking Opportunities</li>
        <li>🤝 Support and Training</li>
   
  
</ul>
        </div>
    </div>
</div>


    
   
 
</div>
</div>


      </div>

    </div>
  </div>
</div>
<!--Premium Modal-->

<!-- White Label Modal -->
<div class="modal fade" id="whitelabelmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">White Label Plan</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<div class="card text-center">
    <div class="card-body">
        <h4 class="card-subtitle mb-3 text-danger"> Price: ₹ 45000/ One time </h4>
        <p class="card-text">Unlock all premium features for a discounted price!</p>
        <a href="javascript:void(0);" class="btn btn-lg btn-primary btn_sell_course_plan">Buy Now</a>
        
    </div>
    
   <div class="col-lg-12 col-md-12 col-12" >

          <p class="text-center" style="color:green;">See Benefits</p>
          
          <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header">
            
                        <button class="accordian_net_btn " type="button" >1.  Get Website &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

        </h2>
        <div class="accordion-content">
            
                          <ul style="text-align: left;">
    <li>💻 Dynamic Website Creation</li>
    <li>📱 Perfect Responsive Design</li>
    <li>👩‍💼 User-Friendly Admin Panel</li>
    <li>📝 Pre-designed Pages (Home, Courses, Tutor, Contact Us)</li>
    <li>📬 Efficient Inquiry Management</li>
    <li>🔍 Built-in SEO</li>
    <li>💳 Seamless Course Selling</li>
    <li>🎨 Enhanced Customization Options</li>
    <li>🛠 Advanced SEO Tools</li>
    <li>📊 Integrated Analytics Dashboard</li>
    <li>🤝 Dedicated Customer Support</li>
    <li>🥇 Priority Listing on Digital Class Marketplace</li>
    <li>📄 Unlimited Pages and Features</li>
    <li>🎩 VIP Support with Dedicated Account Manager</li>
    <li>🚀 Exclusive Marketing Campaigns</li>
    <li>🔔 Priority Access to New Features and Updates</li>
</ul> 
            
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">
                        <button class="accordian_net_btn" type="button">2. Advertise on  Marketplace  &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
            
             <ul style="text-align: left;">
                                  <li>📅 Showcase 365 days on Digital Class.</li>
                                  <li>🌐 Reach wide at low cost.</li>
                                  <li>🥇 Secure top marketplace spot.</li>
                                  <li>🔍 Digital Class's SEO drives traffic.</li>
                                  <li>💡 Access motivated students consistently.</li>
                                  <li>🗨 Boost brand recognition effortlessly.</li>
                                  <li>📊 Utilize insightful marketing data.</li>
                                  <li>🤝 Build trust with students.</li>
                                  <li>💰 Benefit from affordable ads.</li>
                                  <li>🤝 Explore collaborations easily.</li>
                                  <li>🚀 Foster growth and innovation.</li>
                                  <li>🌍 Engage diverse students</li>
                              </ul>  
        </div>
    </div>
  
    <div class="accordion-item">
        <h2 class="accordion-header">
                        <button class="accordian_net_btn" type="button" >3. Institute Management Soft. &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

            
        </h2>
        <div class="accordion-content">
<ul style="text-align: left;">
    <li>📊 Dashboard Interface</li>
    <li>🏢 Reception Management</li>
    <li>📚 Course Management</li>
    <li>🎓 Student Management</li>
    <li>👩‍💼 Staff Management</li>
    <li>📜 Certificate Management</li>
    <li>📦 Resource Allocation</li>
    <li>💰 Financial Management</li>
    <li>📧 Communication Tools</li>
    <li>📊 Reporting and Analytics</li>
    <li>🔗 Integration Capabilities</li>
    <li>📱 Manage with Mobile App</li>
</ul>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">  
        <button class="accordian_net_btn" type="button">4. Sell Unlimited Courses  &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
                       <ul style="text-align: left;">
    <li>📝 Marketplace Listing</li>
    <li>👀 Increased Visibility</li>
    <li>🚀 Boosted Enrollments</li>
    <li>🔄 Seamless Selling Process</li>
    <li>💰 Cost-Effective Solutions</li>
    <li>📢 Marketing Support</li>
    <li>📊 Analytics and Insights</li>
    <li>💳 Flexible Pricing Options</li>
    <li>🤝 Continuous Support Services</li>
    <li>🔗 Integration with Institute Management</li>
    <li>📞 Accessible Customer Assistance</li>
    <li>📈 Enhanced Course Promotion Features</li>
    <li>🖥 User-Friendly Interface</li>
    <li>💼 Transparent Commission Structure</li>
    <li>🔄 Regular Platform Update</li>
</ul>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">  
        <button class="accordian_net_btn" type="button">5. Earning via Digital Class &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
<ul style="text-align: left;">
        <li>📝 Additional Revenue Stream</li>
        <li>👀 No Product Creation Required</li>
        <li>🚀 Boosted Enrollments</li>
        <li>🔄 Minimal Risk</li>
        <li>💰 Passive Income Potential</li>
        <li>💳 Flexible Work Schedule</li>
        <li>📊 Scalability</li>
        <li>📢 Access to Marketing Resources</li>
        <li>🔗 Networking Opportunities</li>
        <li>🤝 Support and Training</li>
   
  
</ul>
        </div>
    </div>
</div>


    
   
 
</div>
</div>


      </div>

    </div>
  </div>
</div>
<!--White Label Modal-->

<!-- Startup Modal -->
<div class="modal fade" id="getstartupmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Subscription Plan</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<div class="card text-center">
    <div class="card-body">
        <h4 class="card-subtitle mb-3 text-danger">Discounted Price: ₹ 15000/year </h4>
        <p class="card-text">Unlock all premium features for a discounted price!</p>
        <a href="javascript:void(0);" class="btn btn-lg btn-primary btn_start_up">Buy Now</a>
        
    </div>
    
   <div class="col-lg-12 col-md-12 col-12" >

          <p class="text-center" style="color:green;">See Benefits</p>
          
          <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header">
            
                        <button class="accordian_net_btn " type="button" >1.  Get Website &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

        </h2>
        <div class="accordion-content">
            
                          <ul style="text-align: left;">
    <li>💻 Dynamic Website Creation</li>
    <li>📱 Perfect Responsive Design</li>
    <li>👩‍💼 User-Friendly Admin Panel</li>
    <li>📝 Pre-designed Pages (Home, Courses, Tutor, Contact Us)</li>
    <li>📬 Efficient Inquiry Management</li>
    <li>🔍 Built-in SEO</li>
    <li>💳 Seamless Course Selling</li>
    <li>🎨 Enhanced Customization Options</li>
    <li>🛠 Advanced SEO Tools</li>
    <li>📊 Integrated Analytics Dashboard</li>
    <li>🤝 Dedicated Customer Support</li>
    <li>🥇 Priority Listing on Digital Class Marketplace</li>
    <li>📄 Unlimited Pages and Features</li>
    <li>🎩 VIP Support with Dedicated Account Manager</li>
    <li>🚀 Exclusive Marketing Campaigns</li>
    <li>🔔 Priority Access to New Features and Updates</li>
</ul> 
            
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">
                        <button class="accordian_net_btn" type="button">2. Advertise on  Marketplace  &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
            
             <ul style="text-align: left;">
                                  <li>📅 Showcase 365 days on Digital Class.</li>
                                  <li>🌐 Reach wide at low cost.</li>
                                  <li>🥇 Secure top marketplace spot.</li>
                                  <li>🔍 Digital Class's SEO drives traffic.</li>
                                  <li>💡 Access motivated students consistently.</li>
                                  <li>🗨 Boost brand recognition effortlessly.</li>
                                  <li>📊 Utilize insightful marketing data.</li>
                                  <li>🤝 Build trust with students.</li>
                                  <li>💰 Benefit from affordable ads.</li>
                                  <li>🤝 Explore collaborations easily.</li>
                                  <li>🚀 Foster growth and innovation.</li>
                                  <li>🌍 Engage diverse students</li>
                              </ul>  
        </div>
    </div>
  
  
</div>


    
   
 
</div>
</div>


      </div>

    </div>
  </div>
</div>
<!--Startup Modal-->

<!-- Free Modal -->
<div class="modal fade" id="getfreemodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Free Plan</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<div class="card text-center">
    <div class="card-body">
        
        <p class="card-text" style="    font-size: 20px;">Unlock all premium features for 3 days!</p>
          @if(!empty($trial_plan))
            <a href="javascript:void(0);" class="btn btn-lg btn-primary ">Already Used</a>
            @else
        <a href="javascript:void(0);" class="btn btn-lg btn-primary btn_free_trial">Try Now</a>
        @endif
        
    </div>
    
   <div class="col-lg-12 col-md-12 col-12" >

          <p class="text-center" style="color:green;">See Benefits</p>
          
          <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header">
            
                        <button class="accordian_net_btn " type="button" >1.  Get Website &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

        </h2>
        <div class="accordion-content">
            
                          <ul style="text-align: left;">
    <li>💻 Dynamic Website Creation</li>
    <li>📱 Perfect Responsive Design</li>
    <li>👩‍💼 User-Friendly Admin Panel</li>
    <li>📝 Pre-designed Pages (Home, Courses, Tutor, Contact Us)</li>
    <li>📬 Efficient Inquiry Management</li>
    <li>🔍 Built-in SEO</li>
    <li>💳 Seamless Course Selling</li>
    <li>🎨 Enhanced Customization Options</li>
    <li>🛠 Advanced SEO Tools</li>
    <li>📊 Integrated Analytics Dashboard</li>
    <li>🤝 Dedicated Customer Support</li>
    <li>🥇 Priority Listing on Digital Class Marketplace</li>
    <li>📄 Unlimited Pages and Features</li>
    <li>🎩 VIP Support with Dedicated Account Manager</li>
    <li>🚀 Exclusive Marketing Campaigns</li>
    <li>🔔 Priority Access to New Features and Updates</li>
</ul> 
            
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">
                        <button class="accordian_net_btn" type="button">2. Advertise on  Marketplace  &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
            
             <ul style="text-align: left;">
                                  <li>📅 Showcase 365 days on Digital Class.</li>
                                  <li>🌐 Reach wide at low cost.</li>
                                  <li>🥇 Secure top marketplace spot.</li>
                                  <li>🔍 Digital Class's SEO drives traffic.</li>
                                  <li>💡 Access motivated students consistently.</li>
                                  <li>🗨 Boost brand recognition effortlessly.</li>
                                  <li>📊 Utilize insightful marketing data.</li>
                                  <li>🤝 Build trust with students.</li>
                                  <li>💰 Benefit from affordable ads.</li>
                                  <li>🤝 Explore collaborations easily.</li>
                                  <li>🚀 Foster growth and innovation.</li>
                                  <li>🌍 Engage diverse students</li>
                              </ul>  
        </div>
    </div>
  
    <div class="accordion-item">
        <h2 class="accordion-header">
                        <button class="accordian_net_btn" type="button" >3. Institute Management Soft. &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

            
        </h2>
        <div class="accordion-content">
<ul style="text-align: left;">
    <li>📊 Dashboard Interface</li>
    <li>🏢 Reception Management</li>
    <li>📚 Course Management</li>
    <li>🎓 Student Management</li>
    <li>👩‍💼 Staff Management</li>
    <li>📜 Certificate Management</li>
    <li>📦 Resource Allocation</li>
    <li>💰 Financial Management</li>
    <li>📧 Communication Tools</li>
    <li>📊 Reporting and Analytics</li>
    <li>🔗 Integration Capabilities</li>
    <li>📱 Manage with Mobile App</li>
</ul>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">  
        <button class="accordian_net_btn" type="button">4. Sell Unlimited Courses  &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
                       <ul style="text-align: left;">
    <li>📝 Marketplace Listing</li>
    <li>👀 Increased Visibility</li>
    <li>🚀 Boosted Enrollments</li>
    <li>🔄 Seamless Selling Process</li>
    <li>💰 Cost-Effective Solutions</li>
    <li>📢 Marketing Support</li>
    <li>📊 Analytics and Insights</li>
    <li>💳 Flexible Pricing Options</li>
    <li>🤝 Continuous Support Services</li>
    <li>🔗 Integration with Institute Management</li>
    <li>📞 Accessible Customer Assistance</li>
    <li>📈 Enhanced Course Promotion Features</li>
    <li>🖥 User-Friendly Interface</li>
    <li>💼 Transparent Commission Structure</li>
    <li>🔄 Regular Platform Update</li>
</ul>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">  
        <button class="accordian_net_btn" type="button">5. Earning via Digital Class &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>
</h2>
        <div class="accordion-content">
<ul style="text-align: left;">
        <li>📝 Additional Revenue Stream</li>
        <li>👀 No Product Creation Required</li>
        <li>🚀 Boosted Enrollments</li>
        <li>🔄 Minimal Risk</li>
        <li>💰 Passive Income Potential</li>
        <li>💳 Flexible Work Schedule</li>
        <li>📊 Scalability</li>
        <li>📢 Access to Marketing Resources</li>
        <li>🔗 Networking Opportunities</li>
        <li>🤝 Support and Training</li>
   
  
</ul>
        </div>
    </div>
</div>


    
   
 
</div>
</div>


      </div>

    </div>
  </div>
</div>
<!--Free Modal-->
<!-- Sell Course Modal -->
<div class="modal fade" id="getsellcoursemodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Sell Course Plan</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<div class="card text-center">
    <div class="card-body">
        <h4 class="card-subtitle mb-3 text-danger">Discounted Price: ₹ 45000 one time </h4>
        <p class="card-text">Sell your courses on our Educational markeplace!</p>
        <a href="javascript:void(0);" class="btn btn-lg btn-primary btn_sell_course_plan">Buy Now</a>
        
    </div>
    
   <div class="col-lg-12 col-md-12 col-12" >

          <p class="text-center" style="color:green;">See Benefits</p>
          
          <div class="accordion">
                <div class="accordion-item">
        <h2 class="accordion-header">
            
                        <button class="accordian_net_btn " type="button" >1.  Sell Your Course,Content, Any Educational Product on Digital Class &ensp;<span class="accordion-btn-icon" style="font-size:25px !important;">+</span></button>

        </h2>
        <div class="accordion-content">
            
                          <ul style="text-align: left;">
    <li>💻 Course Selling Platform</li>
    <li>💳  Pay Commission only after sell</li>
    <li>👩 💼 Marketing support By Digital Class</li>
    <li>📬 Millions of User Reach</li>
     <li>📊 Dashboard Access</li>
       <li>🤝 Dedicated Course Selling Team</li>
        <li>📄 Unlimited Course selling</li>
        
        <li>🎩 Client Support Manager</li>
         <li>🛠 Training Support</li>
         

</ul> 
            
        </div>
    </div>

  
</div>


    
   
 
</div>
</div>


      </div>

    </div>
  </div>
</div>
<!--Sell Course Modal-->

<!-- Sell Course Modal -->
<div class="modal fade" id="enterprisemodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Enquiry Now</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
<div class="card" style="">
    <div class="card-body" style="">

       
     <form method="POST" id="enquiry_form">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name</label>
    <input type="text" class="form-control" name="name" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email</label>
    <input type="email" class="form-control" name="email"  aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Phone</label>
    <input type="text" name="phone"  class="form-control" id="exampleInputPassword1">
  </div>
  <div class="mb-3">
      
    
							<label class="form-label">Who you are ?</label>
							<select class="form-select js-choice z-index-9" name="type" aria-label=".form-select-sm" required>
								<option  selected disabled>Select </option>
								<option value="Institute">Institute</option>
								<option value="School">School</option>
								<option value="College">College</option>
							
							</select>
						

  </div>
  
  <div class="mb-3">
      	<label class="form-label">Message *</label>
							<textarea class="form-control" rows="3" name="message" required></textarea>
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
    </div>
    
</div>


      </div>

    </div>
  </div>
</div>
<!--Sell Course Modal-->


      </div>

      <!-- Overlay -->
      <div class="layout-overlay" id="staffSidebarOverlay"></div>
    </div>
    
    
<!-- Modal -->
<div class="modal fade" id="thememodal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
                                                        <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Change Theme & Font Color  </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST"  id="color_settings" >
            @csrf
            <input type="hidden" name="affiliate_id" value="{{$teacherlogin->affiliate_id}}">
            
            <input type="hidden" name="id" value="{{$socialmedia->id ?? ''}}">
              
              <fieldset>
            
           
            

                  <div class="row">
                    
                    <div class="col-sm-12">
                      <div class="mb-3">
                        <label for="form-label">Click to choose Theme  color </label><br>
                        <input class="form-control" name="color" value="{{$socialmedia->color ?? ''}}"   type="color" style="height:45px;line-height:35px;">
                      </div>
                    </div>
                  
                  
                  
                 
                  </div>
               

        <button type="submit" class="btn btn-primary" id="site_btn">Submit</button>

              
                
                </div>
               

              </fieldset>
            </form>
      </div>
    
    </div>
  </div>
</div>

<!--Theme Modal-->
    <!-- / Layout wrapper -->


    <!-- Essential staff dependencies only -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

-->


     
     
  
  
<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const sidebar = document.getElementById('layout-menu');
    const trigger = document.getElementById('staffSidebarTrigger');
    const overlay = document.getElementById('staffSidebarOverlay');
    const closeButton = document.querySelector('#layout-menu .app-brand .layout-menu-toggle');

    function isMobileView() {
        return window.innerWidth < 1200;
    }

    function openSidebar() {
        if (!sidebar || !isMobileView()) return;
        body.classList.add('staff-sidebar-open');
        trigger?.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        body.classList.remove('staff-sidebar-open');
        trigger?.setAttribute('aria-expanded', 'false');
    }

    trigger?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        body.classList.contains('staff-sidebar-open')
            ? closeSidebar()
            : openSidebar();
    });

    closeButton?.addEventListener('click', function (event) {
        event.preventDefault();
        closeSidebar();
    });

    overlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('#layout-menu .menu-toggle').forEach(function (toggle) {
        toggle.addEventListener('click', function (event) {
            event.preventDefault();

            const item = toggle.closest('.menu-item');
            const parent = item?.parentElement;

            parent?.querySelectorAll(':scope > .menu-item.open').forEach(function (opened) {
                if (opened !== item) opened.classList.remove('open');
            });

            item?.classList.toggle('open');
        });
    });

    const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';

    document.querySelectorAll('#layout-menu a.menu-link[href]').forEach(function (link) {
        const href = link.getAttribute('href');

        if (!href || href.startsWith('javascript') || href === '#') return;

        try {
            const linkPath = new URL(link.href, window.location.origin)
                .pathname
                .replace(/\/+$/, '') || '/';

            if (linkPath === currentPath) {
                link.classList.add('is-active');

                const item = link.closest('.menu-item');
                item?.classList.add('active');

                let parentItem = item?.parentElement?.closest('.menu-item');

                while (parentItem) {
                    parentItem.classList.add('open');
                    parentItem = parentItem.parentElement?.closest('.menu-item');
                }
            }
        } catch (error) {
            // Ignore invalid links.
        }
    });

    document.querySelectorAll(
        '#layout-menu a.menu-link:not(.menu-toggle):not(.layout-menu-toggle)'
    ).forEach(function (link) {
        link.addEventListener('click', function () {
            if (isMobileView()) closeSidebar();
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSidebar();
    });

    window.addEventListener('resize', function () {
        if (!isMobileView()) closeSidebar();
    });

    const profileDropdown = document.getElementById('staffProfileDropdown');
    const profileToggle = document.getElementById('staffProfileToggle');
    const profileMenu = document.getElementById('staffProfileMenu');

    function closeProfileMenu() {
        profileMenu?.classList.remove('show');
        profileToggle?.setAttribute('aria-expanded', 'false');
    }

    profileToggle?.addEventListener('click', function (event) {
        event.stopPropagation();
        const isOpen = profileMenu.classList.toggle('show');
        profileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    profileMenu?.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function (event) {
        if (profileDropdown && !profileDropdown.contains(event.target)) {
            closeProfileMenu();
        }
    });

    document.querySelectorAll('select.select2, .select2').forEach(function (element) {
        if (window.jQuery && !$(element).hasClass('select2-hidden-accessible')) {
            $(element).select2({ width: '100%' });
        }
    });
});
</script>
@stack('scripts')

</body>
</html>

@elseif(Session::get('student_login'))
<script>window.location.href = "{{ url('student/holiday-calendar') }}";</script>
@else
<script>window.location.href = "{{ url('staff/login') }}";</script>    
@endif
