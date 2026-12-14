@if(Session::get('student_login'))
@foreach(session()->get('student_login') as $studentlogin)
@php

$affiliate_details = DB::table('app_program_affiliate_account')->where('id',$studentlogin->affiliate_id)->first();


$url_slug=$affiliate_details->url_slug;

$courses = DB::table('app_program_affliliate_course_listing')->where('affiliate_id',$studentlogin->affiliate_id)->get();
$sitesetting= DB::table('app_program_affiliate_account')->where('url_slug',$url_slug)->first();
 $socialmedia=DB::table('app_program_affiliate_sitesettings')->where('affiliate_id',$sitesetting->id)->first();  

   $currentDateTime = \Carbon\Carbon::now();
    $formattedDateTime = $currentDateTime->format('l j F'); // Format as "Monday 12 May
    $ongoingSeconds = $currentDateTime->format('s'); // Extract the seconds part
$plan = DB::table('app_program_premuim')->where('affiliate_id',$studentlogin->affiliate_id)->first();

$font_color=$socialmedia->font_color ?? '#000000';

$hashtags = explode('#', $font_color);
$hashtags = array_filter($hashtags);
$iconcolor=$hashtags[1];
$menubar = DB::table('app_program_sidebar')->where('affiliate_id',$studentlogin->affiliate_id)->first();
$trial_plan=DB::table('app_program_trails')->where('affiliate_id',$studentlogin->affiliate_id)->first();

$rawStudentLogo = trim($affiliate_details->logo ?? '');

if (!empty($rawStudentLogo)) {
    $studentLogoUrl = preg_match('/^https?:\/\//i', $rawStudentLogo)
        ? $rawStudentLogo
        : asset(ltrim($rawStudentLogo, '/'));
} else {
    $studentLogoUrl = asset('storage/logo/63e21949381d5.png');
}

$rawStudentFavicon = trim($affiliate_details->favicon ?? '');

if (!empty($rawStudentFavicon)) {
    $studentFaviconUrl = preg_match('/^https?:\/\//i', $rawStudentFavicon)
        ? $rawStudentFavicon
        : asset(ltrim($rawStudentFavicon, '/'));
} else {
    $studentFaviconUrl = $studentLogoUrl;
}

$studentInitial = strtoupper(substr($studentlogin->name ?? 'S', 0, 1));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, viewport-fit=cover"
    >

    <title>@yield('title', 'Student Dashboard')</title>

    <meta name="description" content="Student ERP Dashboard">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link
        rel="icon"
        type="image/png"
        href="{{ $studentFaviconUrl }}?v={{ md5($studentFaviconUrl) }}"
    >
    <link
        rel="apple-touch-icon"
        href="{{ $studentFaviconUrl }}?v={{ md5($studentFaviconUrl) }}"
    >

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css"
    >
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
    >

    <style>
        :root{
            --student-primary: {{ $socialmedia->color ?? '#5f63f2' }};
            --student-primary-dark: color-mix(
                in srgb,
                var(--student-primary) 76%,
                #172033
            );
            --student-primary-soft: color-mix(
                in srgb,
                var(--student-primary) 10%,
                #ffffff
            );
            --student-bg:#f5f7fb;
            --student-surface:#ffffff;
            --student-heading:#172033;
            --student-text:#526076;
            --student-muted:#8a94a6;
            --student-border:#e5eaf1;
            --student-danger:#dc4c64;
            --student-sidebar-width:278px;
            --student-radius:18px;
            --student-shadow:0 14px 40px rgba(16,24,40,.08);
        }

        *,
        *::before,
        *::after{
            box-sizing:border-box;
        }

        html,
        body{
            width:100%;
            min-height:100%;
            margin:0;
            overflow-x:hidden;
        }

        body{
            color:var(--student-text);
            background:var(--student-bg);
            font-family:'Inter',sans-serif;
            font-size:14px;
            -webkit-font-smoothing:antialiased;
        }

        body.student-sidebar-open{
            overflow:hidden;
        }

        a{
            text-decoration:none;
        }

        .student-layout{
            width:100%;
            min-height:100vh;
        }

        /* White sidebar */
        #layout-menu{
            position:fixed;
            inset:0 auto 0 0;
            z-index:1060;
            width:var(--student-sidebar-width);
            min-width:var(--student-sidebar-width);
            max-width:var(--student-sidebar-width);
            height:100vh;
            overflow:hidden;
            color:#344054;
            background:#fff;
            border-right:1px solid var(--student-border);
            box-shadow:12px 0 35px rgba(16,24,40,.06);
            transition:transform .25s ease,visibility .25s ease;
        }

        .student-brand{
            height:86px;
            padding:14px 18px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            border-bottom:1px solid var(--student-border);
            background:#fff;
        }

        .student-brand-link{
            min-width:0;
            flex:1;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
        }

        .student-brand-link img{
            width:auto;
            height:auto;
            max-width:180px;
            max-height:115px;
            object-fit:contain;
        }

        .student-sidebar-close{
            width:38px;
            height:38px;
            flex:0 0 38px;
            display:none;
            place-items:center;
            border-radius:12px;
            color:#667085;
            background:#f2f4f7;
        }

        .menu-inner{
            width:100%;
            height:calc(100vh - 86px);
            margin:0;
            padding:15px 13px 34px !important;
            overflow-x:hidden;
            overflow-y:auto;
            list-style:none;
            scrollbar-width:thin;
            scrollbar-color:#d0d5dd transparent;
        }

        .menu-inner::-webkit-scrollbar{
            width:5px;
        }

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
            width:100%;
            min-width:0;
            margin:4px 0;
            overflow:hidden;
            list-style:none;
        }

        .menu-link{
            position:relative;
            width:100%;
            min-width:0;
            min-height:46px;
            padding:10px 12px !important;
            display:flex !important;
            align-items:center;
            gap:11px;
            overflow:hidden;
            border-radius:13px;
            color:#344054 !important;
            font-size:13px;
            font-weight:600;
            transition:.2s ease;
        }

        .menu-link:hover{
            color:var(--student-primary) !important;
            background:var(--student-primary-soft);
            transform:translateX(2px);
        }

        .menu-item.active > .menu-link,
        .menu-link.is-active{
            color:#fff !important;
            background:linear-gradient(
                135deg,
                var(--student-primary),
                var(--student-primary-dark)
            );
            box-shadow:0 10px 24px color-mix(
                in srgb,
                var(--student-primary) 24%,
                transparent
            );
        }

        .menu-link > div{
            min-width:0;
            overflow:hidden;
            text-overflow:ellipsis;
            white-space:nowrap;
        }

        .menu-icon{
            width:20px !important;
            height:20px !important;
            flex:0 0 20px;
            margin:0 !important;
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
            color:var(--student-primary);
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
            padding-right:38px !important;
        }

        .menu-toggle::after{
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

        .menu-item.open > .menu-toggle{
            color:var(--student-primary) !important;
            background:var(--student-primary-soft);
        }

        .menu-item.open > .menu-toggle::after{
            transform:translateY(-50%) rotate(90deg);
        }

        .menu-sub{
            display:none;
            width:100%;
            margin:6px 0 8px;
            padding:4px 0 4px 16px !important;
            overflow:hidden;
            list-style:none;
        }

        .menu-item.open > .menu-sub{
            display:block;
        }

        .menu-sub .menu-link{
            min-height:39px;
            padding:8px 30px 8px 24px !important;
            color:#667085 !important;
            font-size:12px;
            font-weight:500;
        }

        .menu-sub .menu-link::before{
            content:'';
            width:6px;
            height:6px;
            flex:0 0 6px;
            margin-left:-14px;
            border-radius:50%;
            background:currentColor;
            opacity:.5;
        }

        .menu-sub .menu-item.active > .menu-link,
        .menu-sub .menu-link.is-active{
            color:var(--student-primary) !important;
            background:var(--student-primary-soft);
            box-shadow:none;
        }

        /* Main shell */
        .student-main{
            width:calc(100% - var(--student-sidebar-width));
            min-height:100vh;
            margin-left:var(--student-sidebar-width);
            background:var(--student-bg);
        }

        .student-topbar{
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
            background:rgba(255,255,255,.95);
            backdrop-filter:blur(16px);
            box-shadow:0 5px 22px rgba(16,24,40,.035);
        }

        .student-topbar-left,
        .student-topbar-right{
            min-width:0;
            display:flex;
            align-items:center;
            gap:12px;
        }

        .student-sidebar-trigger,
        .student-topbar-icon{
            width:44px;
            height:44px;
            flex:0 0 44px;
            border:1px solid var(--student-border);
            border-radius:14px;
            display:grid;
            place-items:center;
            color:var(--student-heading);
            background:#fff;
            cursor:pointer;
            transition:.2s ease;
        }

        .student-sidebar-trigger:hover,
        .student-topbar-icon:hover{
            color:var(--student-primary);
            border-color:color-mix(
                in srgb,
                var(--student-primary) 30%,
                var(--student-border)
            );
            background:var(--student-primary-soft);
        }

        .student-sidebar-trigger i,
        .student-topbar-icon i{
            font-size:21px;
        }

        .student-topbar-title{
            min-width:0;
        }

        .student-topbar-title small{
            display:block;
            color:var(--student-muted);
            font-size:10px;
            font-weight:800;
            letter-spacing:.11em;
        }

        .student-topbar-title strong{
            display:block;
            max-width:340px;
            margin-top:3px;
            overflow:hidden;
            color:var(--student-heading);
            font-size:17px;
            text-overflow:ellipsis;
            white-space:nowrap;
        }

        .student-topbar-date{
            color:var(--student-muted);
            font-size:12px;
            font-weight:600;
        }

        .student-content{
            width:100%;
            min-height:calc(100vh - 78px);
            padding:22px 24px 30px;
            overflow-x:hidden;
        }

        /* Profile dropdown */
        .student-profile-dropdown{
            position:relative;
        }

        .student-profile{
            min-width:220px;
            padding:6px 10px 6px 7px;
            border:1px solid var(--student-border);
            border-radius:15px;
            display:flex;
            align-items:center;
            gap:9px;
            color:inherit;
            background:#fff;
            cursor:pointer;
            box-shadow:0 5px 16px rgba(16,24,40,.04);
        }

        .student-avatar,
        .student-profile-menu-avatar{
            display:grid;
            place-items:center;
            color:#fff;
            background:linear-gradient(
                135deg,
                var(--student-primary),
                var(--student-primary-dark)
            );
            font-weight:800;
        }

        .student-avatar{
            width:38px;
            height:38px;
            flex:0 0 38px;
            border-radius:12px;
        }

        .student-profile-text{
            min-width:0;
            text-align:left;
        }

        .student-profile-text strong{
            display:block;
            max-width:145px;
            overflow:hidden;
            color:var(--student-heading);
            font-size:12px;
            text-overflow:ellipsis;
            white-space:nowrap;
        }

        .student-profile-text span{
            display:block;
            margin-top:2px;
            color:var(--student-muted);
            font-size:10px;
        }

        .student-profile-chevron{
            margin-left:auto;
            color:var(--student-muted);
            font-size:18px;
            transition:transform .2s ease;
        }

        .student-profile[aria-expanded="true"] .student-profile-chevron{
            transform:rotate(180deg);
        }

        .student-profile-menu{
            position:absolute;
            top:calc(100% + 12px);
            right:0;
            z-index:1100;
            width:310px;
            padding:10px;
            border:1px solid var(--student-border);
            border-radius:18px;
            background:#fff;
            box-shadow:0 24px 60px rgba(16,24,40,.18);
            opacity:0;
            visibility:hidden;
            transform:translateY(-8px) scale(.98);
            transform-origin:top right;
            transition:.18s ease;
        }

        .student-profile-menu.show{
            opacity:1;
            visibility:visible;
            transform:translateY(0) scale(1);
        }

        .student-profile-menu-head{
            padding:10px;
            display:flex;
            align-items:center;
            gap:12px;
        }

        .student-profile-menu-avatar{
            width:46px;
            height:46px;
            flex:0 0 46px;
            border-radius:14px;
        }

        .student-profile-menu-head strong,
        .student-profile-menu-head span{
            display:block;
            max-width:210px;
            overflow:hidden;
            text-overflow:ellipsis;
            white-space:nowrap;
        }

        .student-profile-menu-head strong{
            color:var(--student-heading);
            font-size:13px;
        }

        .student-profile-menu-head span{
            margin-top:3px;
            color:var(--student-muted);
            font-size:11px;
        }

        .student-profile-menu-divider{
            height:1px;
            margin:7px 4px;
            background:var(--student-border);
        }

        .student-profile-menu-item{
            padding:10px;
            display:flex;
            align-items:center;
            gap:11px;
            border-radius:12px;
            color:var(--student-text);
            transition:.18s ease;
        }

        .student-profile-menu-item:hover{
            color:var(--student-primary);
            background:var(--student-primary-soft);
            transform:translateX(2px);
        }

        .student-profile-menu-icon{
            width:38px;
            height:38px;
            flex:0 0 38px;
            display:grid;
            place-items:center;
            border-radius:11px;
            color:var(--student-primary);
            background:var(--student-primary-soft);
            font-size:19px;
        }

        .student-profile-menu-item strong{
            display:block;
            color:inherit;
            font-size:12px;
        }

        .student-profile-menu-item small{
            display:block;
            margin-top:2px;
            color:var(--student-muted);
            font-size:10px;
        }

        .student-profile-menu-item.logout-item{
            color:var(--student-danger);
        }

        .student-profile-menu-item.logout-item:hover{
            background:#fff0f2;
        }

        .student-profile-menu-item.logout-item .student-profile-menu-icon{
            color:var(--student-danger);
            background:#fff0f2;
        }

        /* Shared page components */
        .student-content .card{
            border:1px solid var(--student-border);
            border-radius:var(--student-radius);
            background:#fff;
            box-shadow:var(--student-shadow);
        }

        .student-content .card-header{
            padding:16px 19px;
            border-bottom:1px solid var(--student-border);
            background:#fff;
        }

        .student-content .card-body{
            padding:19px;
        }

        .student-content .btn,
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

        .student-content .btn-primary,
        .modal .btn-primary{
            border-color:var(--student-primary);
            background:linear-gradient(
                135deg,
                var(--student-primary),
                var(--student-primary-dark)
            );
        }

        .student-content .form-control,
        .student-content .form-select,
        .modal .form-control,
        .modal .form-select{
            min-height:44px;
            border:1px solid var(--student-border);
            border-radius:11px;
            box-shadow:none;
        }

        .student-content .form-control:focus,
        .student-content .form-select:focus,
        .modal .form-control:focus,
        .modal .form-select:focus{
            border-color:var(--student-primary);
            box-shadow:0 0 0 4px var(--student-primary-soft);
        }

        .student-content .table-responsive{
            overflow:auto;
            border:1px solid var(--student-border);
            border-radius:14px;
            background:#fff;
        }

        .student-content .table{
            margin-bottom:0;
        }

        .student-content .table thead th{
            padding:13px 12px;
            color:#667085;
            background:#f8fafc;
            border-bottom:1px solid var(--student-border);
            font-size:11px;
            font-weight:800;
            letter-spacing:.04em;
            text-transform:uppercase;
            white-space:nowrap;
        }

        .student-content .table tbody td{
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

        .select2-container{
            width:100% !important;
        }

        .student-overlay{
            position:fixed;
            inset:0;
            z-index:1055;
            opacity:0;
            visibility:hidden;
            pointer-events:none;
            background:rgba(15,23,42,.48);
            transition:opacity .22s ease,visibility .22s ease;
        }

        @media(min-width:1200px){
            .student-sidebar-trigger{
                display:none;
            }
        }

        @media(max-width:1199px){
            #layout-menu{
                width:min(286px,86vw);
                min-width:min(286px,86vw);
                max-width:min(286px,86vw);
                visibility:hidden;
                pointer-events:none;
                transform:translate3d(-105%,0,0);
            }

            body.student-sidebar-open #layout-menu{
                visibility:visible;
                pointer-events:auto;
                transform:translate3d(0,0,0);
            }

            body.student-sidebar-open .student-overlay{
                opacity:1;
                visibility:visible;
                pointer-events:auto;
            }

            .student-sidebar-close{
                display:grid;
            }

            .student-main{
                width:100%;
                margin-left:0;
            }
        }

        @media(max-width:767px){
            .student-topbar{
                height:70px;
                padding:0 12px;
            }

            .student-topbar-date,
            .student-profile-text,
            .student-profile-chevron{
                display:none;
            }

            .student-topbar-title strong{
                max-width:150px;
                font-size:14px;
            }

            .student-profile{
                min-width:0;
                width:44px;
                height:44px;
                padding:3px;
                justify-content:center;
            }

            .student-profile-menu{
                position:fixed;
                top:72px;
                right:10px;
                left:10px;
                width:auto;
            }

            .student-content{
                padding:14px;
            }
        }

        @media print{
            #layout-menu,
            .student-topbar,
            .student-overlay{
                display:none !important;
            }

            .student-main{
                width:100% !important;
                margin:0 !important;
            }

            .student-content{
                padding:0 !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <input type="hidden" id="user_email" value="{{ $studentlogin->email }}">
    <input type="hidden" id="affiliate_id" value="{{ $studentlogin->affiliate_id }}">
    <input type="hidden" id="student_name" value="{{ $studentlogin->name }}">

    <div class="student-layout">
<aside id="layout-menu" class="student-sidebar">
          <div class="student-brand">
            <a href="/student/dashboard" class="student-brand-link">
              <img
                src="{{ $studentLogoUrl }}"
                alt="{{ $affiliate_details->business_name ?? 'Institute Logo' }}"
              />
            </a>

            <a href="javascript:void(0);" class="student-sidebar-close" id="studentSidebarClose" aria-label="Close navigation">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item">
              <a href="/student/dashboard" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>
    
              @if($studentlogin->affiliate_id == 2164)
            <li class="menu-item">
              <a href="{{url('student/batches-2')}}" class="menu-link ">
               <img class="menu-icon"  width="24" height="24" src="https://img.icons8.com/ios-filled/24/697a8d/timetable.png" alt="timetable"/>
                <div data-i18n="Account Settings"> Batches</div>
              </a>
           
            </li>
               <li class="menu-item">
              <a href="{{url('studentview/attendance')}}" class="menu-link ">
                  <img class="menu-icon"  width="24" height="24"  src="https://img.icons8.com/glyph-neue/24/697a8d/attendance-mark.png" alt="attendance-mark"/>
                <div data-i18n="Account Settings">Your Attendance</div>
              </a>
           
            </li>
            
            @endif

                   <li class="menu-item">
              <a href="{{url('student/batches-2')}}" class="menu-link ">
                  
                  <img class="menu-icon" src="https://img.icons8.com/ios-filled/25/697a8d/layers.png" alt="layers"/>

                <div data-i18n="Account Settings">Batch</div>
              </a>
            
            </li>
        
           
             @if($studentlogin->affiliate_id == 1774)
               <li class="menu-item">
              <a href="{{url('student/zoom-meeting')}}" class="menu-link">
                 
                 <img  class="menu-icon"  src="https://img.icons8.com/sf-regular/48/697a8d/zoom.png" alt="zoom"/>
                <div data-i18n="User interface">Live Classes</div>
              </a>
           
            </li>
            @elseif($studentlogin->affiliate_id == 1818)
              <li class="menu-item">
              <a href="{{url('student/zoom-meeting')}}" class="menu-link">
                 
                 <img  class="menu-icon"  src="https://img.icons8.com/sf-regular/48/697a8d/zoom.png" alt="zoom"/>
                <div data-i18n="User interface">Live Classes</div>
              </a>
           
            </li>
            
    
            
            @endif
            
        
            
                 <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
              <img class="menu-icon"  src="https://img.icons8.com/?size=24&id=39362&format=png&color=697a8d" alt="exam"/>
                <div data-i18n="Account Settings">Examination</div>
              </a>
              <ul class="menu-sub">
                   <li class="menu-item">
                  <a href="/student/all-quizs" class="menu-link">
                    <div data-i18n="Account">Online Exam </div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{url('student/offline/exam')}}" class="menu-link">
                    <div data-i18n="Account"> Offline Exam Marks </div>
                  </a>
                </li>
              
           
             
              </ul>
            </li>
            
   <li class="menu-item">
              <a href="{{url('student/pdf/documents')}}" class="menu-link ">
                <img class="menu-icon" src="https://img.icons8.com/sf-regular/70/697a8d/pdf.png" alt="pdf"/>
                <div data-i18n="Account Settings">PDF Documents </div>
              </a>
         
            </li>
            @if($studentlogin->affiliate_id == '1709')
   <li class="menu-item">
              <a href="{{url('student/upload/documents')}}" class="menu-link ">
                <img class="menu-icon" src="https://img.icons8.com/?size=70&id=3BHQYYtGIHcN&format=png&color=697a8d" alt="pdf"/>
                <div data-i18n="Account Settings">Upload Documents </div>
              </a>
         
            </li>
            
            @endif
             <li class="menu-item">
              <a href="{{url('student/leave-request')}}"      class="menu-link">
                  <img class="menu-icon" src="https://img.icons8.com/ios-glyphs/30/697a8d/reviewer-male.png" alt="reviewer-male"/>
                <div data-i18n="Basic">Leave Apply</div>
              </a>
            </li>
            
            <li class="menu-item {{ Request::is('student/holiday*') || Request::is('student/calendar*') || Request::is('student/calander*') ? 'active' : '' }}">
            <a href="{{url('student/holiday-calendar')}}" class="menu-link">
                <img class="menu-icon" width="24" height="24" src="https://img.icons8.com/697a8d/24/calendar.png" alt="calendar"/>
                <div data-i18n="Layouts">Holiday Calendar</div>
            </a>
        </li>
        <li class="menu-item">
         <a href="{{url('student/announcement')}}" class="menu-link">
             <img class="menu-icon"  width="24" height="24"  src="https://img.icons8.com/ios-glyphs/24/697a8d/commercial.png" alt="commercial"/>
                <div data-i18n="Layouts"> Announcement</div>
              </a>

            </li>
          <li class="menu-item">
              <a href="{{url('student/logout')}}"      class="menu-link">
                <i class="menu-icon tf-icons bx bx-collection"></i>
                <div data-i18n="Basic">LogOut</div>
              </a>
            </li>
          </ul>
        </aside>

        <main class="student-main">
            <header class="student-topbar">
                <div class="student-topbar-left">
                    <button
                        type="button"
                        class="student-sidebar-trigger"
                        id="studentSidebarTrigger"
                        aria-label="Open navigation"
                        aria-controls="layout-menu"
                        aria-expanded="false"
                    >
                        <i class="bx bx-menu-alt-left"></i>
                    </button>

                    <div class="student-topbar-title">
                        <small>STUDENT ERP</small>
                        <strong>
                            {{ $affiliate_details->business_name ?? 'Institute' }}
                        </strong>
                    </div>
                </div>

                <div class="student-topbar-right">
                    <span class="student-topbar-date">
                        {{ $formattedDateTime }}
                    </span>

                    <a
                        href="{{ url('/') }}"
                        target="_blank"
                        class="student-topbar-icon"
                        title="Open institute website"
                    >
                        <i class="bx bx-globe"></i>
                    </a>

                    <div
                        class="student-profile-dropdown"
                        id="studentProfileDropdown"
                    >
                        <button
                            type="button"
                            class="student-profile"
                            id="studentProfileToggle"
                            aria-expanded="false"
                            aria-haspopup="true"
                        >
                            <span class="student-avatar">
                                {{ $studentInitial }}
                            </span>

                            <span class="student-profile-text">
                                <strong>
                                    {{ $studentlogin->name ?? 'Student' }}
                                </strong>
                                <span>Student Account</span>
                            </span>

                            <i
                                class="bx bx-chevron-down student-profile-chevron"
                            ></i>
                        </button>

                        <div
                            class="student-profile-menu"
                            id="studentProfileMenu"
                        >
                            <div class="student-profile-menu-head">
                                <span class="student-profile-menu-avatar">
                                    {{ $studentInitial }}
                                </span>

                                <div>
                                    <strong>
                                        {{ $studentlogin->name ?? 'Student' }}
                                    </strong>
                                    <span>{{ $studentlogin->email ?? '' }}</span>
                                </div>
                            </div>

                            <div class="student-profile-menu-divider"></div>

                            <a
                                href="{{ url('student/dashboard') }}"
                                class="student-profile-menu-item"
                            >
                                <span class="student-profile-menu-icon">
                                    <i class="bx bx-grid-alt"></i>
                                </span>
                                <span>
                                    <strong>Dashboard</strong>
                                    <small>Return to student dashboard</small>
                                </span>
                            </a>

                            <div class="student-profile-menu-divider"></div>

                            <a
                                href="{{ url('student/logout') }}"
                                class="student-profile-menu-item logout-item"
                            >
                                <span class="student-profile-menu-icon">
                                    <i class="bx bx-log-out"></i>
                                </span>
                                <span>
                                    <strong>Logout</strong>
                                    <small>End your current session</small>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <section class="student-content">
                @yield('testcontent')
            </section>
        </main>
    </div>

    <div class="student-overlay" id="studentSidebarOverlay"></div>

    <div
        class="modal fade"
        id="logoutModal"
        tabindex="-1"
        aria-labelledby="logoutModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">
                        Ready to leave?
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body">
                    Select Logout below to end your current student session.
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>
                    <a
                        href="{{ url('student/logout') }}"
                        class="btn btn-primary"
                    >
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>
    <script
        src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"
    ></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
    ></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const body = document.body;
            const sidebar = document.getElementById('layout-menu');
            const trigger = document.getElementById('studentSidebarTrigger');
            const overlay = document.getElementById('studentSidebarOverlay');
            const closeButton = document.getElementById('studentSidebarClose');

            function isMobileView() {
                return window.innerWidth < 1200;
            }

            function openSidebar() {
                if (!sidebar || !isMobileView()) {
                    return;
                }

                body.classList.add('student-sidebar-open');
                trigger?.setAttribute('aria-expanded', 'true');
            }

            function closeSidebar() {
                body.classList.remove('student-sidebar-open');
                trigger?.setAttribute('aria-expanded', 'false');
            }

            trigger?.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();

                body.classList.contains('student-sidebar-open')
                    ? closeSidebar()
                    : openSidebar();
            });

            closeButton?.addEventListener('click', function (event) {
                event.preventDefault();
                closeSidebar();
            });

            overlay?.addEventListener('click', closeSidebar);

            document
                .querySelectorAll('#layout-menu .menu-toggle')
                .forEach(function (toggle) {
                    toggle.addEventListener('click', function (event) {
                        event.preventDefault();

                        const item = toggle.closest('.menu-item');
                        const parent = item?.parentElement;

                        parent
                            ?.querySelectorAll(':scope > .menu-item.open')
                            .forEach(function (openedItem) {
                                if (openedItem !== item) {
                                    openedItem.classList.remove('open');
                                }
                            });

                        item?.classList.toggle('open');
                    });
                });

            const currentPath =
                window.location.pathname.replace(/\/+$/, '') || '/';

            document
                .querySelectorAll('#layout-menu a.menu-link[href]')
                .forEach(function (link) {
                    const href = link.getAttribute('href');

                    if (
                        !href ||
                        href.startsWith('javascript') ||
                        href === '#'
                    ) {
                        return;
                    }

                    try {
                        const linkPath =
                            new URL(link.href, window.location.origin)
                                .pathname
                                .replace(/\/+$/, '') || '/';

                        if (linkPath === currentPath) {
                            link.classList.add('is-active');

                            const item = link.closest('.menu-item');
                            item?.classList.add('active');

                            let parentItem =
                                item?.parentElement?.closest('.menu-item');

                            while (parentItem) {
                                parentItem.classList.add('open');
                                parentItem =
                                    parentItem.parentElement
                                        ?.closest('.menu-item');
                            }
                        }
                    } catch (error) {
                        // Ignore invalid URLs.
                    }
                });

            document
                .querySelectorAll(
                    '#layout-menu a.menu-link:not(.menu-toggle)'
                )
                .forEach(function (link) {
                    link.addEventListener('click', function () {
                        if (isMobileView()) {
                            closeSidebar();
                        }
                    });
                });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeSidebar();
                }
            });

            window.addEventListener('resize', function () {
                if (!isMobileView()) {
                    closeSidebar();
                }
            });

            const profileDropdown =
                document.getElementById('studentProfileDropdown');
            const profileToggle =
                document.getElementById('studentProfileToggle');
            const profileMenu =
                document.getElementById('studentProfileMenu');

            function closeProfileMenu() {
                profileMenu?.classList.remove('show');
                profileToggle?.setAttribute('aria-expanded', 'false');
            }

            profileToggle?.addEventListener('click', function (event) {
                event.stopPropagation();

                const isOpen = profileMenu.classList.toggle('show');

                profileToggle.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );
            });

            profileMenu?.addEventListener('click', function (event) {
                event.stopPropagation();
            });

            document.addEventListener('click', function (event) {
                if (
                    profileDropdown &&
                    !profileDropdown.contains(event.target)
                ) {
                    closeProfileMenu();
                }
            });

            if (window.jQuery) {
                $('select.select2, .select2').each(function () {
                    if (!$(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2({
                            width: '100%'
                        });
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>

@endforeach
@else
<script>
    window.location = "{{ url('admin/batches') }}";
</script>
@endif
