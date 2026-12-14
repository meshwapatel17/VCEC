@php

$navigation_hide = '';
$current_url = url()->full();

if (request()->getQueryString()) {

    $navigation_hide = '1';

    $login_id = intval(request()->query('id'));

    $adminlogin = DB::table('app_program_affiliate_account')
        ->where('id', $login_id)
        ->get();

    session(['admin_login' => $adminlogin]);

} else {

    $navigation_hide = '0';

}

@endphp

@php
if (!Session::get('admin_login')) {
    echo "<script>window.location = '" . url('admin/login') . "';</script>";
    exit();
}
$raw_admin = session()->get('admin_login');
if (is_array($raw_admin) || $raw_admin instanceof \Illuminate\Support\Collection) {
    $adminlogin = $raw_admin[0] ?? (is_object($raw_admin) ? $raw_admin->first() : null);
} else {
    $adminlogin = $raw_admin;
}
if (!$adminlogin) {
    echo "<script>window.location = '" . url('admin/login') . "';</script>";
    exit();
}
@endphp

@php $adminlogin = session()->get('admin_login')[0] ?? null; @endphp

@php

$url_slug = $adminlogin->url_slug;

/*
|--------------------------------------------------------------------------
| COURSES
|--------------------------------------------------------------------------
*/

try {
    $courses = DB::table('app_program_affliliate_course_listing')->where('affiliate_id', $adminlogin->id)->get();
} catch (\Throwable $e) { $courses = collect(); }

try {
    $sitesetting = DB::table('app_program_affiliate_account')->where('url_slug', $url_slug)->first();
} catch (\Throwable $e) { $sitesetting = null; }

try {
    $socialmedia = DB::table('app_program_affiliate_sitesettings')->where('affiliate_id', $adminlogin->id)->first();
} catch (\Throwable $e) { $socialmedia = null; }

$currentDateTime = \Carbon\Carbon::now();
$formattedDateTime = $currentDateTime->format('l j F');
$ongoingSeconds = $currentDateTime->format('s');

try {
    $plan = DB::table('app_program_premuim')->where('affiliate_id', $adminlogin->id)->first();
} catch (\Throwable $e) { $plan = null; }

$font_color = $socialmedia->font_color ?? '#000000';
$hashtags = explode('#', $font_color);
$hashtags = array_filter($hashtags);
$iconcolor = $hashtags[1] ?? '000000';

try {
    $menubar = DB::table('app_program_sidebar')->where('affiliate_id', $adminlogin->id)->first();
} catch (\Throwable $e) { $menubar = null; }

try {
    $trial_plan = DB::table('app_program_trails')->where('affiliate_id', $adminlogin->id)->first();
} catch (\Throwable $e) { $trial_plan = null; }

try {
    $zoom_setting = DB::table('affiliate_zoom_setting')->where('affiliate_id', $adminlogin->id)->first();
} catch (\Throwable $e) { $zoom_setting = null; }

/*
|--------------------------------------------------------------------------
| LOGO / FAVICON
|--------------------------------------------------------------------------
*/

$logoUrl = 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827';
$faviconUrl = $logoUrl;


@endphp
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
      <title>VCEC | Admin Dashboard</title>
      <meta name="robots" content="noindex,nofollow" />
      <meta name="csrf-token" content="{{ csrf_token() }}">
      <link rel="icon" type="image/png" href="{{ $faviconUrl }}?v={{ md5($faviconUrl) }}">
      <link rel="shortcut icon" href="{{ $faviconUrl }}?v={{ md5($faviconUrl) }}">
      <link rel="apple-touch-icon" href="{{ $faviconUrl }}?v={{ md5($faviconUrl) }}">
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

      <style>
         :root{
            --admin-primary: {{ $socialmedia->color ?? '#5b5cf0' }};
            --admin-primary-dark: color-mix(in srgb, var(--admin-primary) 76%, #111827);
            --admin-primary-soft: color-mix(in srgb, var(--admin-primary) 10%, #ffffff);
            --admin-bg: #f5f7fb;
            --admin-surface: #ffffff;
            --admin-heading: #172033;
            --admin-text: #526076;
            --admin-muted: #8a94a6;
            --admin-border: #e7eaf0;
            --admin-sidebar: #111827;
            --admin-sidebar-soft: #1b2434;
            --admin-sidebar-text: #d7deea;
            --admin-sidebar-muted: #8e9aae;
            --admin-success: #16a66a;
            --admin-danger: #dc4c64;
            --admin-warning: #f59e0b;
            --admin-sidebar-width: 278px;
            --admin-radius: 18px;
            --admin-shadow: 0 14px 40px rgba(16,24,40,.08);
         }

         *{box-sizing:border-box}

         html{scroll-behavior:smooth}

         body{
            margin:0;
            min-height:100vh;
            color:var(--admin-text);
            background:var(--admin-bg);
            font-family:'Inter',sans-serif;
            font-size:14px;
            -webkit-font-smoothing:antialiased;
         }

         a{text-decoration:none}

         .layout-wrapper,
         .layout-container{
            min-height:100vh;
         }

         .layout-container{
            display:flex;
         }

         /* Sidebar */
         #layout-menu{
            position:fixed;
            inset:0 auto 0 0;
            z-index:1040;
            width:var(--admin-sidebar-width);
            height:100vh;
            overflow:hidden;
            color:var(--admin-sidebar-text);
            background:
               radial-gradient(circle at 20% 0%, color-mix(in srgb,var(--admin-primary) 22%,transparent), transparent 30%),
               linear-gradient(180deg,var(--admin-sidebar),#0d1420);
            border-right:1px solid rgba(255,255,255,.06);
            box-shadow:18px 0 50px rgba(15,23,42,.12);
            transition:transform .25s ease,width .25s ease;
         }

         .app-brand{
            height:86px;
            padding:15px 18px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            border-bottom:1px solid rgba(255,255,255,.08);
         }

         .app-brand-link{
            min-width:0;
            display:flex;
            align-items:center;
            gap:12px;
         }

         .app-brand-link img{
            max-width:190px;
            max-height:115px !important;
            object-fit:contain;
            filter:drop-shadow(0 8px 14px rgba(0,0,0,.18));
         }

         .layout-menu-toggle{
            width:38px;
            height:38px;
            border-radius:12px;
            display:grid !important;
            place-items:center;
            color:#fff;
            background:rgba(255,255,255,.08);
         }

         .menu-inner{
            height:calc(100vh - 86px);
            margin:0;
            padding:16px 13px 28px !important;
            overflow-y:auto;
            list-style:none;
            scrollbar-width:thin;
            scrollbar-color:rgba(255,255,255,.18) transparent;
         }

         .menu-inner::-webkit-scrollbar{width:5px}
         .menu-inner::-webkit-scrollbar-thumb{
            border-radius:10px;
            background:rgba(255,255,255,.18);
         }

         .menu-header{
            margin:22px 11px 8px;
            padding:0 !important;
            color:var(--admin-sidebar-muted) !important;
            font-size:10px !important;
            font-weight:800;
            letter-spacing:.13em;
         }

         .menu-item{
            margin:4px 0;
            list-style:none;
         }

         .menu-link{
            min-height:46px;
            padding:10px 12px;
            display:flex;
            align-items:center;
            gap:11px;
            border-radius:13px;
            color:var(--admin-sidebar-text) !important;
            font-size:13px;
            font-weight:600;
            transition:.2s ease;
         }

         .menu-link:hover{
            color:#fff !important;
            background:rgba(255,255,255,.08);
            transform:translateX(2px);
         }

         .menu-item.active > .menu-link,
         .menu-link.is-active{
            color:#fff !important;
            background:linear-gradient(135deg,var(--admin-primary),var(--admin-primary-dark));
            box-shadow:0 10px 24px color-mix(in srgb,var(--admin-primary) 24%,transparent);
         }

         .menu-icon{
            width:20px !important;
            height:20px !important;
            flex:0 0 20px;
            object-fit:contain;
            filter:brightness(0) invert(1);
            opacity:.78;
         }

         i.menu-icon{
            display:grid;
            place-items:center;
            font-size:19px;
         }

         .menu-link:hover .menu-icon,
         .menu-item.active > .menu-link .menu-icon,
         .menu-link.is-active .menu-icon{
            opacity:1;
         }

         .menu-toggle{
            position:relative;
            padding-right:38px;
         }

         .menu-toggle:after{
            content:'\ea4a';
            position:absolute;
            right:13px;
            top:50%;
            transform:translateY(-50%);
            font-family:'boxicons';
            font-size:18px;
            transition:transform .22s ease;
         }

         .menu-item.open > .menu-toggle:after{
            transform:translateY(-50%) rotate(90deg);
         }

         .menu-sub{
            display:none;
            margin:6px 0 8px;
            padding:4px 0 4px 19px;
            list-style:none;
         }

         .menu-item.open > .menu-sub{
            display:block;
         }

         .menu-sub .menu-link{
            min-height:39px;
            padding:8px 11px 8px 25px;
            color:#aeb8c8 !important;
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
            opacity:.55;
         }

         /* Main dashboard shell */
         .admin-main{
            width:calc(100% - var(--admin-sidebar-width));
            min-height:100vh;
            margin-left:var(--admin-sidebar-width);
            transition:margin-left .25s ease,width .25s ease;
         }

         .admin-main.full-width{
            width:100%;
            margin-left:0;
         }

         .admin-topbar{
            position:sticky;
            top:0;
            z-index:1020;
            height:76px;
            padding:0 26px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:18px;
            border-bottom:1px solid rgba(231,234,240,.9);
            background:rgba(255,255,255,.88);
            backdrop-filter:blur(16px);
         }

         .topbar-left,
         .topbar-right{
            display:flex;
            align-items:center;
            gap:12px;
         }

         .sidebar-trigger,
         .topbar-icon{
            width:42px;
            height:42px;
            border:1px solid var(--admin-border);
            border-radius:13px;
            display:grid;
            place-items:center;
            color:var(--admin-heading);
            background:#fff;
            cursor:pointer;
            transition:.2s;
         }

         .sidebar-trigger:hover,
         .topbar-icon:hover{
            color:var(--admin-primary);
            border-color:color-mix(in srgb,var(--admin-primary) 30%,var(--admin-border));
            background:var(--admin-primary-soft);
         }

         .topbar-title small{
            display:block;
            color:var(--admin-muted);
            font-size:10px;
            font-weight:700;
            letter-spacing:.1em;
            text-transform:uppercase;
         }

         .topbar-title strong{
            display:block;
            margin-top:2px;
            color:var(--admin-heading);
            font-size:16px;
         }

         .topbar-date{
            color:var(--admin-muted);
            font-size:12px;
            font-weight:600;
         }

         .admin-profile{
            padding:6px 9px 6px 7px;
            display:flex;
            align-items:center;
            gap:9px;
            border:1px solid var(--admin-border);
            border-radius:14px;
            background:#fff;
         }

         .admin-avatar,
         .admin-profile-menu-avatar,
         .navbar-dropdown.dropdown-user,
         .dropdown-user,
         .dropdown-style-switcher{
            display:none !important;
         }

         .hide-arrow::after,
         .dropdown-toggle.hide-arrow::after{
            display:none !important;
            content:none !important;
         }

         .admin-profile-text strong{
            display:block;
            max-width:150px;
            overflow:hidden;
            color:var(--admin-heading);
            font-size:12px;
            text-overflow:ellipsis;
            white-space:nowrap;
         }

         .admin-profile-text span{
            display:block;
            color:var(--admin-muted);
            font-size:10px;
         }

         .admin-content{
            min-height:calc(100vh - 76px);
            padding:24px;
         }

         /* Shared modern component overrides */
         .card{
            border:1px solid var(--admin-border);
            border-radius:var(--admin-radius);
            box-shadow:var(--admin-shadow);
         }

         .card-header{
            border-bottom:1px solid var(--admin-border);
            background:#fff;
            border-radius:var(--admin-radius) var(--admin-radius) 0 0 !important;
         }

         .btn{
            border-radius:11px;
            font-size:13px;
            font-weight:700;
         }

         .btn-primary{
            border-color:var(--admin-primary);
            background:linear-gradient(135deg,var(--admin-primary),var(--admin-primary-dark));
         }

         .btn-primary:hover,
         .btn-primary:focus{
            border-color:var(--admin-primary-dark);
            background:var(--admin-primary-dark);
         }

         .form-control,
         .form-select,
         .select2-container--default .select2-selection--single,
         .select2-container--default .select2-selection--multiple{
            min-height:44px;
            border:1px solid var(--admin-border);
            border-radius:11px;
            box-shadow:none !important;
         }

         .form-control:focus,
         .form-select:focus{
            border-color:var(--admin-primary);
            box-shadow:0 0 0 4px var(--admin-primary-soft) !important;
         }

         .table{
            --bs-table-bg:transparent;
            color:var(--admin-text);
         }

         .table thead th{
            padding:13px 12px;
            color:#667085;
            background:#f8fafc;
            border-bottom:1px solid var(--admin-border);
            font-size:11px;
            font-weight:800;
            letter-spacing:.04em;
            text-transform:uppercase;
            white-space:nowrap;
         }

         .table tbody td{
            padding:13px 12px;
            border-color:#eef1f5;
            vertical-align:middle;
         }

         .modal-content{
            overflow:hidden;
            border:0;
            border-radius:20px;
            box-shadow:0 30px 90px rgba(15,23,42,.22);
         }

         .modal-header,
         .modal-footer{
            border-color:var(--admin-border);
         }

         .dropdown-menu{
            border:1px solid var(--admin-border);
            border-radius:14px;
            box-shadow:var(--admin-shadow);
         }

         .select2-container{width:100% !important}

         .dataTables_wrapper .dataTables_filter input,
         .dataTables_wrapper .dataTables_length select{
            border:1px solid var(--admin-border);
            border-radius:9px;
         }

         .layout-overlay{
            position:fixed;
            inset:0;
            z-index:1035;
            display:none;
            background:rgba(15,23,42,.56);
            backdrop-filter:blur(2px);
         }

         body.sidebar-open .layout-overlay{display:block}

         @media(max-width:1199px){
            #layout-menu{
               transform:translateX(-100%);
            }

            body.sidebar-open #layout-menu{
               transform:translateX(0);
            }

            .admin-main{
               width:100%;
               margin-left:0;
            }
         }

         @media(max-width:767px){
            .admin-topbar{
               height:68px;
               padding:0 14px;
            }

            .topbar-date,
            .admin-profile-text span{
               display:none;
            }

            .admin-profile-text strong{
               max-width:110px;
               font-size:11px;
            }

            .admin-content{
               padding:14px;
            }

            .topbar-title strong{
               max-width:160px;
               overflow:hidden;
               text-overflow:ellipsis;
               white-space:nowrap;
            }
         }

         @media print{
            #layout-menu,
            .admin-topbar,
            .layout-overlay{
               display:none !important;
            }

            .admin-main{
               width:100% !important;
               margin:0 !important;
            }

            .admin-content{
               padding:0 !important;
            }
         }
      </style>

      <style>
         .admin-profile-dropdown{position:relative}

         .admin-profile{
            min-width:auto;
            padding:6px 14px;
            border:1px solid var(--admin-border);
            border-radius:15px;
            display:flex;
            align-items:center;
            gap:9px;
            color:inherit;
            background:#fff;
            cursor:pointer;
            box-shadow:0 5px 16px rgba(16,24,40,.04);
            transition:.18s ease;
         }

         .admin-profile:hover,
         .admin-profile[aria-expanded="true"]{
            border-color:color-mix(in srgb,var(--admin-primary) 30%,var(--admin-border));
            box-shadow:0 10px 26px rgba(16,24,40,.08);
         }

         .admin-profile-chevron{
            margin-left:auto;
            color:var(--admin-muted);
            font-size:18px;
            transition:transform .2s ease;
         }

         .admin-profile[aria-expanded="true"] .admin-profile-chevron{
            transform:rotate(180deg);
         }

         .admin-profile-menu{
            position:absolute;
            top:calc(100% + 12px);
            right:0;
            z-index:1100;
            width:320px;
            padding:10px;
            border:1px solid var(--admin-border);
            border-radius:18px;
            background:#fff;
            box-shadow:0 24px 60px rgba(16,24,40,.18);
            opacity:0;
            visibility:hidden;
            transform:translateY(-8px) scale(.98);
            transform-origin:top right;
            transition:.18s ease;
         }

         .admin-profile-menu.show{
            opacity:1;
            visibility:visible;
            transform:translateY(0) scale(1);
         }

         .admin-profile-menu-head{
            padding:10px;
            display:flex;
            align-items:center;
            gap:12px;
         }

         .admin-profile-menu-avatar{
            width:46px;
            height:46px;
            flex:0 0 46px;
            display:grid;
            place-items:center;
            border-radius:14px;
            color:#fff;
            background:linear-gradient(135deg,var(--admin-primary),var(--admin-primary-dark));
            font-size:16px;
            font-weight:800;
         }

         .admin-profile-menu-head strong,
         .admin-profile-menu-head span{
            display:block;
            max-width:220px;
            overflow:hidden;
            text-overflow:ellipsis;
            white-space:nowrap;
         }

         .admin-profile-menu-head strong{
            color:var(--admin-heading);
            font-size:13px;
         }

         .admin-profile-menu-head span{
            margin-top:3px;
            color:var(--admin-muted);
            font-size:11px;
         }

         .admin-profile-menu-divider{
            height:1px;
            margin:7px 4px;
            background:var(--admin-border);
         }

         .admin-profile-menu-item{
            padding:10px;
            display:flex;
            align-items:center;
            gap:11px;
            border-radius:12px;
            color:var(--admin-text);
            transition:.18s ease;
         }

         .admin-profile-menu-item:hover{
            color:var(--admin-primary);
            background:var(--admin-primary-soft);
            transform:translateX(2px);
         }

         .admin-profile-menu-icon{
            width:38px;
            height:38px;
            flex:0 0 38px;
            display:grid;
            place-items:center;
            border-radius:11px;
            color:var(--admin-primary);
            background:var(--admin-primary-soft);
            font-size:19px;
         }

         .admin-profile-menu-item strong{
            display:block;
            color:inherit;
            font-size:12px;
            font-weight:700;
         }

         .admin-profile-menu-item small{
            display:block;
            margin-top:2px;
            color:var(--admin-muted);
            font-size:10px;
         }

         .admin-profile-menu-item.logout-item{color:var(--admin-danger)}
         .admin-profile-menu-item.logout-item:hover{
            color:#c53b52;
            background:#fff0f2;
         }
         .admin-profile-menu-item.logout-item .admin-profile-menu-icon{
            color:var(--admin-danger);
            background:#fff0f2;
         }

         @media(max-width:767px){
            .admin-profile{
               min-width:0;
               width:44px;
               height:44px;
               padding:4px;
               justify-content:center;
            }

            .admin-profile-text,
            .admin-profile-chevron{display:none}

            .admin-profile-menu{
               position:fixed;
               top:72px;
               right:10px;
               left:10px;
               width:auto;
            }
         }
      </style>


      <style>
         /* =========================================================
            WHITE SIDEBAR + THEME ACTIVE STATE
            ========================================================= */

         :root{
            --admin-sidebar:#ffffff;
            --admin-sidebar-soft:#f8fafc;
            --admin-sidebar-text:#344054;
            --admin-sidebar-muted:#98a2b3;
         }

         #layout-menu{
            color:var(--admin-sidebar-text);
            background:#ffffff;
            border-right:1px solid var(--admin-border);
            box-shadow:12px 0 35px rgba(16,24,40,.06);
         }

         .app-brand{
            background:#ffffff;
            border-bottom:1px solid var(--admin-border);
         }

         .app-brand-link{
            flex:1;
            justify-content:center;
         }

         .app-brand-link img{
            filter:none;
         }

         .layout-menu-toggle{
            color:#667085 !important;
            background:#f2f4f7 !important;
         }

         .layout-menu-toggle:hover{
            color:var(--admin-primary) !important;
            background:var(--admin-primary-soft) !important;
         }

         .menu-inner{
            scrollbar-color:#d0d5dd transparent;
         }

         .menu-inner::-webkit-scrollbar-thumb{
            background:#d0d5dd;
         }

         .menu-header{
            color:var(--admin-sidebar-muted) !important;
         }

         .menu-link{
            color:var(--admin-sidebar-text) !important;
         }

         .menu-link:hover{
            color:var(--admin-primary) !important;
            background:var(--admin-primary-soft);
            transform:translateX(2px);
         }

         .menu-item.active > .menu-link,
         .menu-link.is-active{
            color:#ffffff !important;
            background:linear-gradient(
                135deg,
                var(--admin-primary),
                var(--admin-primary-dark)
            );
            box-shadow:0 10px 24px color-mix(
                in srgb,
                var(--admin-primary) 24%,
                transparent
            );
         }

         .menu-icon{
            filter:none !important;
            opacity:.78;
         }

         i.menu-icon{
            color:#667085;
         }

         .menu-link:hover i.menu-icon{
            color:var(--admin-primary);
         }

         .menu-item.active > .menu-link i.menu-icon,
         .menu-link.is-active i.menu-icon{
            color:#ffffff;
         }

         .menu-item.active > .menu-link img.menu-icon,
         .menu-link.is-active img.menu-icon{
            filter:brightness(0) invert(1) !important;
            opacity:1;
         }

         .menu-sub{
            border-left:1px solid #eaecf0;
         }

         .menu-sub .menu-link{
            color:#667085 !important;
         }

         .menu-sub .menu-link:hover{
            color:var(--admin-primary) !important;
            background:var(--admin-primary-soft);
         }

         .menu-sub .menu-item.active > .menu-link,
         .menu-sub .menu-link.is-active{
            color:var(--admin-primary) !important;
            background:var(--admin-primary-soft);
            box-shadow:none;
         }

         .menu-sub .menu-item.active > .menu-link:before,
         .menu-sub .menu-link.is-active:before{
            opacity:1;
            background:var(--admin-primary);
         }

         .menu-toggle:after{
            color:#98a2b3;
         }

         .menu-item.open > .menu-toggle{
            color:var(--admin-primary) !important;
            background:var(--admin-primary-soft);
         }

         .menu-item.open > .menu-toggle i.menu-icon{
            color:var(--admin-primary);
         }

         .layout-overlay{
            cursor:pointer;
         }

         @media(max-width:1199px){
            #layout-menu{
               z-index:1060;
               box-shadow:20px 0 55px rgba(16,24,40,.18);
            }

            body.sidebar-open{
               overflow:hidden;
            }

            body.sidebar-open .layout-overlay{
               display:block;
               z-index:1055;
            }

            .layout-menu-toggle{
               display:grid !important;
            }
         }

         @media(min-width:1200px){
            .app-brand .layout-menu-toggle{
               display:none !important;
            }
         }
      </style>


      <style>
         /* Mobile sidebar final fixes */
         .layout-overlay{
            width:auto !important;
            height:auto !important;
            border-radius:0 !important;
            background:rgba(15,23,42,.48) !important;
            backdrop-filter:none !important;
            -webkit-backdrop-filter:none !important;
         }

         .sidebar-trigger{
            position:relative;
            z-index:1;
            overflow:hidden;
            backdrop-filter:none !important;
            -webkit-backdrop-filter:none !important;
         }

         .sidebar-trigger::before,
         .sidebar-trigger::after{
            display:none !important;
         }

         @media(max-width:1199px){
            #layout-menu{
               visibility:hidden;
               pointer-events:none;
               transform:translate3d(-100%,0,0);
               transition:
                  transform .25s ease,
                  visibility .25s ease;
               will-change:transform;
            }

            body.sidebar-open #layout-menu{
               visibility:visible;
               pointer-events:auto;
               transform:translate3d(0,0,0);
            }

            .layout-overlay{
               display:block;
               opacity:0;
               visibility:hidden;
               pointer-events:none;
               transition:
                  opacity .22s ease,
                  visibility .22s ease;
            }

            body.sidebar-open .layout-overlay{
               opacity:1;
               visibility:visible;
               pointer-events:auto;
            }

            body.sidebar-open{
               overflow:hidden;
               touch-action:none;
            }
         }

         @media(min-width:1200px){
            #layout-menu{
               visibility:visible !important;
               pointer-events:auto !important;
               transform:none !important;
            }

            .layout-overlay{
               display:none !important;
            }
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
      <input type="hidden" id="expiry_date"  value="{{ $plan->expiry ?? '' }}"   />
      <input type="hidden" id="premuim"  value="{{ $plan->package ?? '' }}"   />
      @else
      <input type="hidden" id="expiry_date"  value=""   />
      <input type="hidden" id="premuim"  value=""   />
      @endif
      <input type="hidden" id="user_email"  value="{{$adminlogin->email}}"   />
      <input type="hidden" id="affiliate_id"  value="{{$adminlogin->id}}"   />
      @if($navigation_hide == '0')
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
         <div class="app-brand demo">
            <a href="/admin" class="app-brand-link">
            <img 
    src="{{ $logoUrl }}"
    alt="{{ $adminlogin->business_name ?? $adminlogin->name ?? 'Institute Logo' }}"
    style="max-height: 65px;"
/>
            </a>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
         </div>
         <div class="menu-inner-shadow"></div>
         <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item active">
               <a href="/admin" class="menu-link">
                  <i class="menu-icon tf-icons bx bx-home-circle"></i>
                  <div data-i18n="Analytics">Dashboard</div>
               </a>
            </li>
            <!--<li class="menu-item ">-->
            <!--  <a href="{{url('center/setup')}}" class="menu-link">-->
            <!--    <i class="menu-icon tf-icons bx bx-store"></i>-->
            <!--    <div data-i18n="Analytics">Center Setup</div>-->
            <!--  </a>-->
            <!--</li>-->
            <!-- Layouts -->
            <!--        <li class="menu-item">-->
            <!--          <a href="javascript:void(0);" class="menu-link menu-toggle">-->
            <!--             <img class="menu-icon" src="https://img.icons8.com/material-rounded/24/697a8d/overview-pages-3.png"   />-->
            <!--            <div data-i18n="Layouts">List Business &ensp;<span style="position: absolute;-->
            <!--color: #696cff;margin-top: -7px;-->
            <!--font-weight: 700;">Free</span></div>-->
            <!--          </a>-->
            <!--          <ul class="menu-sub">-->
            <!--            <li class="menu-item">-->
            <!--              <a href="/business-listing/home" class="menu-link">-->
            <!--                <div data-i18n="Without menu">Home</div>-->
            <!--              </a>-->
            <!--            </li>-->
            <!--          </ul>-->
            <!--        </li>-->
            <!--<li class="menu-item">-->
            <!--  <a href="javascript:void(0);" class="menu-link menu-toggle">-->
            <!--     <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/sell.png"   />-->
            <!--    <div data-i18n="Layouts">Sell Courses</div>-->
            <!--  </a>-->
            <!--  <ul class="menu-sub">-->
            <!--         <li class="menu-item">-->
            <!--      <a href="{{url('cosurse-listing/dashboard')}}" class="menu-link">-->
            <!--        <div data-i18n="Without menu">Dashboard </div>-->
            <!--      </a>-->
            <!--    </li>-->
            <!--       <li class="menu-item">-->
            <!--      <a href="{{url('seller-profile')}}" class="menu-link">-->
            <!--        <div data-i18n="Without menu"> Profile Setup</div>-->
            <!--      </a>-->
            <!--    </li>-->
            <!--    <li class="menu-item">-->
            <!--      <a href="{{url('cosurse-listing/home')}}" class="menu-link">-->
            <!--        <div data-i18n="Without menu">Create Course </div>-->
            <!--      </a>-->
            <!--    </li>-->
            <!--  </ul>-->
            <!--</li>-->
            @if($menubar == null)
            <li class="menu-item" id="website_manage">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/domain.png"   />
                  <div data-i18n="Layouts">Website Manage</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{route('managehome')}}" class="menu-link">
                        <div data-i18n="Without menu">Home Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('courselist')}}" class="menu-link">
                        <div data-i18n="Without navbar">Course Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('aboutusinfo')}}" class="menu-link">
                        <div data-i18n="Container">About Us Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('addteacher')}}" class="menu-link">
                        <div data-i18n="Fluid">Educators Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('addfaq')}}" class="menu-link">
                        <div data-i18n="Blank">Faq Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('addblog')}}" class="menu-link">
                        <div data-i18n="Blank">Blogs</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('ourresults')}}" class="menu-link">
                        <div data-i18n="Blank">Our Results</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('setup/gallery')}}" class="menu-link">
                        <div data-i18n="Blank">Gallery</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('newsletters')}}" class="menu-link">
                        <div data-i18n="Blank">Newsletter</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/web-inquiry" class="menu-link">
                        <div data-i18n="Blank">Website Inquiry</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('digitalclass/color-setting')}}" class="menu-link">
                        <div data-i18n="Blank">Colors</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/" target="_blank" class="menu-link">
                        <div data-i18n="Blank">My Website</div>
                     </a>
                  </li>
                  <!--<li class="menu-item">-->
                  <!--   <a href="{{url('ad/banner')}}"  class="menu-link">-->
                  <!--      <div data-i18n="Blank">Adv. Banner</div>-->
                  <!--   </a>-->
                  <!--</li>-->
               </ul>
            </li>
            @else
            @if($menubar->Website_Builder == 1)
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/domain.png"   />
                  <div data-i18n="Layouts">Website Manage</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{route('managehome')}}" class="menu-link">
                        <div data-i18n="Without menu">Home Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('courselist')}}" class="menu-link">
                        <div data-i18n="Without navbar">Course Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('aboutusinfo')}}" class="menu-link">
                        <div data-i18n="Container">About Us Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('addteacher')}}" class="menu-link">
                        <div data-i18n="Fluid">Educators Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('addfaq')}}" class="menu-link">
                        <div data-i18n="Blank">Faq Page</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('addblog')}}" class="menu-link">
                        <div data-i18n="Blank">Blogs</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('ourresults')}}" class="menu-link">
                        <div data-i18n="Blank">Our Results</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('setup/gallery')}}" class="menu-link">
                        <div data-i18n="Blank">Gallery</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/web-inquiry" class="menu-link">
                        <div data-i18n="Blank">Website Inquiry</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('newsletters')}}" class="menu-link">
                        <div data-i18n="Blank">Newsletter</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('digitalclass/color-setting')}}" class="menu-link">
                        <div data-i18n="Blank">Colors</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/{{$url_slug}}" target="_blank" class="menu-link">
                        <div data-i18n="Blank">My Website</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('ad/banner')}}" class="menu-link">
                        <div data-i18n="Blank">Adv. Banner</div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @endif
            @endif

            @if($adminlogin->id == '2704')
            <li class="menu-item">
               <a href="{{url('admin/timetables')}}" class="menu-link">
                  <img class="menu-icon" width="24" height="24"  src="https://img.icons8.com/windows/24/697a8d/story-time.png" alt="story-time"/>
                  <div data-i18n="Layouts">Time Table</div>
               </a>
            </li>
            @endif

            @if($adminlogin->id == '2019')
            <li class="menu-item" >
               <a href="https://dashboard.tawk.to/#/dashboard" target="_blank" class="menu-link">
                  <img class="menu-icon"  width="24" height="24" src="https://img.icons8.com/sf-black-filled/24/697a8d/chat.png" alt="chat"/>
                  <div data-i18n="Layouts">Live Chat</div>
               </a>
            </li>
            @endif
            <!--  <li class="menu-item">-->
            <!--<a href="javascript:void(0);" class="menu-link menu-toggle">-->
            <!--   <img class="menu-icon"  width="24" height="24" src="https://img.icons8.com/windows/24/697a8d/books--v2.png" alt="books--v2"/>-->
            <!--       <div data-i18n="Layouts">Book Store</div>-->
            <!--     </a>-->
            <!--      <ul class="menu-sub">-->
            <!--       <li class="menu-item">-->
            <!--         <a href="{{url('setup/book')}}" class="menu-link">-->
            <!--           <div data-i18n="Account">Setup Books</div>-->
            <!--         </a>-->
            <!--       </li>-->
            <!--       <li class="menu-item">-->
            <!--         <a href="{{url('sold/book')}}" class="menu-link">-->
            <!--           <div data-i18n="Account">Sold Books</div>-->
            <!--         </a>-->
            <!--       </li>-->
            <!--     </ul>-->
            <!--   </li>-->
            <li class="menu-item {{ Request::is('admin/batches*') || Request::is('admin/rooms*') || Request::is('admin/batch-2/attendance*') || Request::is('admin/batches-2*') ? 'active open' : '' }}">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" width="24" height="24" src="https://img.icons8.com/ios-filled/24/697a8d/timetable.png" alt="timetable"/>
                  <div data-i18n="Account Settings">Batch Management</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item {{ Request::is('admin/batches*') || Request::is('admin/batches-2*') ? 'active' : '' }}">
                     <a href="{{url('admin/batches')}}" class="menu-link">
                        <div data-i18n="Account">Batches</div>
                     </a>
                  </li>
                  <li class="menu-item {{ Request::is('admin/rooms*') ? 'active' : '' }}">
                     <a href="{{url('admin/rooms')}}" class="menu-link">
                        <div data-i18n="Account">Rooms</div>
                     </a>
                  </li>
                  <li class="menu-item {{ Request::is('admin/batch-2/attendance*') ? 'active' : '' }}">
                     <a href="{{url('admin/batch-2/attendance')}}" class="menu-link">
                        <div data-i18n="Account">Batch Attendance</div>
                     </a>
                  </li>
               </ul>
            </li>
            <!-- Branch Management -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Branch Management</span></li>
            <li class="menu-item {{ Request::is('admin/branches*') ? 'active open' : '' }}">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" width="24" height="24" src="https://img.icons8.com/material-outlined/24/697a8d/department.png" alt="branch"/>
                  <div data-i18n="Branch Management">Branch Management</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item {{ Request::is('admin/branches') ? 'active' : '' }}">
                     <a href="{{ url('admin/branches') }}" class="menu-link">
                        <div data-i18n="Manage Branches">Manage Branches</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{ url('branch/login') }}" target="_blank" class="menu-link">
                        <div data-i18n="Branch Login">Branch Login Portal</div>
                     </a>
                  </li>
               </ul>
            </li>
           
            <!-- Components -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Management System</span></li>
            @if(empty($menubar))
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/system-task.png"   />
                  <div data-i18n="Account Settings">Front  Office</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{route('viewenquiry')}}" class="menu-link">
                        <div data-i18n="Account">Admission Enquiry</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('import/enquiry')}}" class="menu-link">
                        <div data-i18n="Notifications">Import Enquiry</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('visitors')}}" class="menu-link">
                        <div data-i18n="Notifications">Visitor Books</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('generalcalls')}}" class="menu-link">
                        <div data-i18n="Connections">Absent Calling</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('complains')}}" class="menu-link">
                        <div data-i18n="Connections">Complains </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('postals')}}" class="menu-link">
                        <div data-i18n="Connections">Postal Service </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('digitalclass/sources')}}" class="menu-link">
                        <div data-i18n="Connections">Front Office Setup </div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @if($menubar->Front_Office == 1)
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/system-task.png"   />
                  <div data-i18n="Account Settings">Front  Office</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{route('viewenquiry')}}" class="menu-link">
                        <div data-i18n="Account">Admission Enquiry</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('import/enquiry')}}" class="menu-link">
                        <div data-i18n="Notifications">Import Enquiry</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('visitors')}}" class="menu-link">
                        <div data-i18n="Notifications">Visitor Books</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('generalcalls')}}" class="menu-link">
                        <div data-i18n="Connections">Absent Calling</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('complains')}}" class="menu-link">
                        <div data-i18n="Connections">Complains </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('postals')}}" class="menu-link">
                        <div data-i18n="Connections">Postal Service </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('digitalclass/sources')}}" class="menu-link">
                        <div data-i18n="Connections">Front Office Setup </div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @endif
            @endif
            @if(empty($menubar))
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/student-male.png"   />
                  <div data-i18n="Account Settings">Student Information</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('student/admission')}}" class="menu-link">
                        <div data-i18n="Account">Student Admission </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('student/course/completed')}}" class="menu-link">
                        <div data-i18n="Account">Course Completed </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('/import/admission')}}" class="menu-link">
                        <div data-i18n="Badges">Import Admission</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('/add-student-idcard')}}" class="menu-link">
                        <div data-i18n="Badges">Student Id Cards</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('admin/student/leave-request')}}"  class="menu-link">
                        <div data-i18n="Notifications"> Leave Request</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/student/login" target="_blank" class="menu-link">
                        <div data-i18n="Notifications">Student Login</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('upgraded/student')}}" class="menu-link">
                        <div data-i18n="Notifications">Upgraded Student</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('pdf/documents')}}" class="menu-link">
                        <div data-i18n="Buttons">PDF Upload</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/student/category" class="menu-link">
                        <div data-i18n="Notifications">Setup Info.</div>
                     </a>
                  </li>

                  <li class="menu-item">
                     <a href="/student/trash" class="menu-link">
                        <div data-i18n="Notifications">Trash</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('admission/form/settings')}}" class="menu-link">
                        <div data-i18n="Notifications">Admission Form Setting</div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @if($menubar->Student_Information == 1)
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/student-male.png"   />
                  <div data-i18n="Account Settings">Student Information</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('student/admission')}}" class="menu-link">
                        <div data-i18n="Account">Student Admission </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('student/course/completed')}}" class="menu-link">
                        <div data-i18n="Account">Course Completed </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('/import/admission')}}" class="menu-link">
                        <div data-i18n="Badges">Import Admission</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('/add-student-idcard')}}" class="menu-link">
                        <div data-i18n="Badges">Student Id Cards</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('admin/student/leave-request')}}"  class="menu-link">
                        <div data-i18n="Notifications"> Leave Request</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/student/login" target="_blank" class="menu-link">
                        <div data-i18n="Notifications">Student Login</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('upgraded/student')}}" class="menu-link">
                        <div data-i18n="Notifications">Upgraded Student</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('pdf/documents')}}" class="menu-link">
                        <div data-i18n="Buttons">PDF Upload</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/student/category" class="menu-link">
                        <div data-i18n="Notifications">Setup Info.</div>
                     </a>
                  </li>

                  <li class="menu-item">
                     <a href="/admission/settings" class="menu-link">
                        <div data-i18n="Notifications">Admission Settings</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="/student/trash" class="menu-link">
                        <div data-i18n="Notifications">Trash</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('admission/form/settings')}}" class="menu-link">
                        <div data-i18n="Notifications">Admission Form Setting</div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @endif
            @endif
            @if($adminlogin->id == '1709')
            <li class="menu-item">
               <a href="{{url('admin/upload/documents')}}" class="menu-link ">
                  <img class="menu-icon" src="https://img.icons8.com/?size=70&id=3BHQYYtGIHcN&format=png&color=697a8d" alt="pdf"/>
                  <div data-i18n="Account Settings">Uploaded Documents </div>
               </a>
            </li>
            @endif
            @if($menubar == null) 
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/fluency-systems-regular/24/697a8d/pay.png"   />
                  <div data-i18n="Account Settings">Fee  Collection</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('collect/fee')}}" class="menu-link">
                        <div data-i18n="Account">Collect Fees </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('setup/fee')}}" class="menu-link">
                        <div data-i18n="Account"> Setup Fee </div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @if($menubar->Fee_Collections == 1)
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/fluency-systems-regular/24/697a8d/pay.png"   />
                  <div data-i18n="Account Settings">Fee  Collection</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('collect/fee')}}" class="menu-link">
                        <div data-i18n="Account">Collect Fees </div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('setup/fee')}}" class="menu-link">
                        <div data-i18n="Account"> Setup Fee </div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @endif
            @endif
            @if($menubar == null) 
            <!-- Extended components -->
            @if($adminlogin->id == '2342')
            <li class="menu-item">
               <a href="{{url('student-attendance/v2')}}" class="menu-link">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                  <div data-i18n="Extended UI">Attendance </div>
               </a>
            </li>
            @elseif($adminlogin->id == '2834')
            <li class="menu-item">
               <a href="{{url('student-attendance/v2')}}" class="menu-link">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                  <div data-i18n="Extended UI">Attendance </div>
               </a>
            </li>
            @else
            <li class="menu-item">
               <a href="{{url('student-attendance')}}" class="menu-link">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                  <div data-i18n="Extended UI">Attendance </div>
               </a>
            </li>
            @endif
            @else
            @if($menubar->Attendance == 1)
            @if($adminlogin->id == '2342')
            <li class="menu-item">
               <a href="{{url('student-attendance/v2')}}" class="menu-link">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                  <div data-i18n="Extended UI">Attendance </div>
               </a>
            </li>
            @else
            <li class="menu-item">
               <a href="{{url('student-attendance')}}" class="menu-link">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/checked-user-male.png"   />
                  <div data-i18n="Extended UI">Attendance </div>
               </a>
            </li>
            @endif
            @else
            @endif
            @endif

            @if(empty($menubar) || !isset($menubar->Certificates) || $menubar->Certificates != '0')
            <li class="menu-item {{ Request::is('add-student-certificate*') || Request::is('generate-certificate*') || Request::is('bonafide/certificate*') ? 'active open' : '' }}">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" width="24" height="24" src="https://img.icons8.com/material-outlined/24/697a8d/contract.png" alt="contract"/>
                  <div data-i18n="Authentications">Certificates</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item {{ Request::is('add-student-certificate*') ? 'active' : '' }}">
                     <a href="{{url('add-student-certificate')}}" class="menu-link">
                        <div data-i18n="Basic">Student Certificate</div>
                     </a>
                  </li>
                  <li class="menu-item {{ Request::is('generate-certificate*') ? 'active' : '' }}">
                     <a href="{{url('/generate-certificate')}}" class="menu-link">
                        <div data-i18n="Basic">Generate Certificate</div>
                     </a>
                  </li>
                  <li class="menu-item {{ Request::is('bonafide/certificate*') ? 'active' : '' }}">
                     <a href="{{url('/bonafide/certificate')}}" class="menu-link">
                        <div data-i18n="Basic">Bonafide Certificate</div>
                     </a>
                  </li>
               </ul>
            </li>
            @endif


            @if($menubar == null) 
            <!--<li class="menu-item">-->
            <!--   <a href="javascript:void(0);" class="menu-link menu-toggle">-->
            <!--      <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/networking-manager.png"   />-->
            <!--      <div data-i18n="Misc">Human Resource</div>-->
            <!--   </a>-->
            <!--   <ul class="menu-sub">-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('employee/directory')}}" class="menu-link">-->
            <!--            <div data-i18n="Error">Employee Directory</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('employee/attendance')}}" class="menu-link">-->
            <!--            <div data-i18n="Error">Employee Attendance</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="/add-staff-idcard" class="menu-link">-->
            <!--            <div data-i18n="Error">Employee ID Card</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('leave-request')}}" class="menu-link">-->
            <!--            <div data-i18n="Under Maintenance">Leave Request</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('leave-type')}}" class="menu-link">-->
            <!--            <div data-i18n="Under Maintenance">Setup HR</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('payroll')}}" class="menu-link">-->
            <!--            <div data-i18n="Under Maintenance">Payroll</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--   </ul>-->
            <!--</li>-->
            @else
            @if($menubar->HR_Manager == 1)
            <!--<li class="menu-item">-->
            <!--   <a href="javascript:void(0);" class="menu-link menu-toggle">-->
            <!--      <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/networking-manager.png"   />-->
            <!--      <div data-i18n="Misc">Human Resource</div>-->
            <!--   </a>-->
            <!--   <ul class="menu-sub">-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('employee/directory')}}" class="menu-link">-->
            <!--            <div data-i18n="Error">Employee Directory</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('employee/attendance')}}" class="menu-link">-->
            <!--            <div data-i18n="Error">Employee Attendance</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="/add-staff-idcard" class="menu-link">-->
            <!--            <div data-i18n="Error">Employee ID Card</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('leave-request')}}" class="menu-link">-->
            <!--            <div data-i18n="Under Maintenance">Leave Request</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('leave-type')}}" class="menu-link">-->
            <!--            <div data-i18n="Under Maintenance">Setup HR</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--      <li class="menu-item">-->
            <!--         <a href="{{url('payroll')}}" class="menu-link">-->
            <!--            <div data-i18n="Under Maintenance">Payroll</div>-->
            <!--         </a>-->
            <!--      </li>-->
            <!--   </ul>-->
            <!--</li>-->
            @else
            @endif
            @endif
            @if($menubar == null)
            <!-- Extended components -->
            <li class="menu-item">
               <a href="javascript:void(0)" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/growing-money.png"   />
                  <div data-i18n="Extended UI">Incomes </div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('add-income')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Add Income</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('income-head')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Setup Income Head</div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @if($menubar->Incomes == 1)
            <li class="menu-item">
               <a href="javascript:void(0)" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/growing-money.png"   />
                  <div data-i18n="Extended UI">Incomes </div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('add-income')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Add Income</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('income-head')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Setup Income Head</div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @endif
            @endif
            @if($menubar == null)
            <!-- Extended components -->
            <li class="menu-item">
               <a href="javascript:void(0)" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/tax.png"   />
                  <div data-i18n="Extended UI">Expenses </div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('add-expense')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Add Expense</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('expense-head')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Setup Expense Head</div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @if($menubar->Expenses == 1)
            <li class="menu-item">
               <a href="javascript:void(0)" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/tax.png"   />
                  <div data-i18n="Extended UI">Expenses </div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{url('add-expense')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Add Expense</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('expense-head')}}" class="menu-link">
                        <div data-i18n="Perfect Scrollbar">Setup Expense Head</div>
                     </a>
                  </li>
               </ul>
            </li>
            @else
            @endif
            @endif
            <li class="menu-item {{ Request::is('holiday/calendar*') || Request::is('calendar*') || Request::is('admin/calendar*') ? 'active' : '' }}">
               <a href="{{url('holiday/calendar')}}" class="menu-link">
                  <img class="menu-icon" width="24" height="24" src="https://img.icons8.com/697a8d/24/calendar.png" alt="calendar"/>
                  <div data-i18n="Layouts">Calendar</div>
               </a>
            </li>
            <!--<li class="menu-item">-->
            <!--           <a href="javascript:void(0);" class="menu-link menu-toggle">-->
            <!--              <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/downloads.png"   />-->
            <!--             <div data-i18n="Form Elements">Download Center</div>-->
            <!--           </a>-->
            <!--           <ul class="menu-sub">-->
            <!--             <li class="menu-item">-->
            <!--               <a href="{{url('content-type')}}" class="menu-link">-->
            <!--                 <div data-i18n="Basic Inputs">Content Type</div>-->
            <!--               </a>-->
            <!--             </li>-->
            <!--             <li class="menu-item">-->
            <!--               <a href="{{url('upload-content')}}" class="menu-link">-->
            <!--                 <div data-i18n="Input groups">Upload/Share Content</div>-->
            <!--               </a>-->
            <!--             </li>-->
            <!--             <li class="menu-item">-->
            <!--               <a href="{{url('video-tutorial')}}" class="menu-link">-->
            <!--                 <div data-i18n="Input groups">Video Tutorial</div>-->
            <!--               </a>-->
            <!--             </li>-->
            <!--           </ul>-->
            <!--         </li>-->
            <li class="menu-item">
               <a href="javascript:void(0);" class="menu-link menu-toggle">
                  <img class="menu-icon" src="https://img.icons8.com/material-outlined/24/697a8d/android-user.png"   />
                  <div data-i18n="Form Layouts">System Settings</div>
               </a>
               <ul class="menu-sub">
                  <li class="menu-item">
                     <a href="{{route('purchase')}}" class="menu-link">
                        <div data-i18n="Vertical Form">Billing & Account</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('digitalclass/manage/profile')}}" class="menu-link">
                        <div data-i18n="Horizontal Form">Profile</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{route('sitesettings')}}" class="menu-link">
                        <div data-i18n="Horizontal Form">Site Settings</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('zoom/setting')}}" class="menu-link">
                        <div data-i18n="Horizontal Form">Zoom Settings</div>
                     </a>
                  </li>
                  <li class="menu-item">
                     <a href="{{url('sidebar-menu')}}" class="menu-link">
                        <div data-i18n="Horizontal Form">Sidebar Menu</div>
                     </a>
                  </li>
               </ul>
            </li>
            <li class="menu-item">
               <a href="{{url('payment/settings')}}"      class="menu-link">
                  <img class="menu-icon" src="https://img.icons8.com/dotty/24/697a8d/card-in-use.png" alt="card-in-use"/>
                  <div data-i18n="Basic">Payment Settings</div>
               </a>
            </li>
            <li class="menu-item">
               <a href="{{route('logout')}}"      class="menu-link">
                  <i class="menu-icon tf-icons bx bx-collection"></i>
                  <div data-i18n="Basic">LogOut</div>
               </a>
            </li>
         </ul>
      </aside>
      @else
      @endif
      <!-- / Menu -->
      <main class="admin-main {{ $navigation_hide == '1' ? 'full-width' : '' }}">
         <header class="admin-topbar">
            <div class="topbar-left">
               @if($navigation_hide == '0')
               <button type="button" class="sidebar-trigger" id="adminSidebarTrigger" aria-label="Toggle sidebar">
                  <i class="bx bx-menu-alt-left fs-4"></i>
               </button>
               @endif

               <div class="topbar-title">
                  <small>Institute ERP</small>
                  <strong>{{ $adminlogin->business_name ?? $adminlogin->name ?? 'Admin Dashboard' }}</strong>
               </div>
            </div>

            <div class="topbar-right">
               <span class="topbar-date">{{ $formattedDateTime }}</span>

               <a href="{{ url('/') }}" target="_blank" class="topbar-icon" title="Open website">
                  <i class="bx bx-globe fs-5"></i>
               </a>

               <div class="admin-profile-dropdown" id="adminProfileDropdown">
                  <button type="button"
                     class="admin-profile"
                     id="adminProfileToggle"
                     aria-expanded="false"
                     aria-haspopup="true">
                     <span class="admin-profile-text">
                        <strong>{{ $adminlogin->business_name ?? $adminlogin->name ?? 'Administrator' }}</strong>
                        <span>Administrator</span>
                     </span>

                     <i class="bx bx-chevron-down admin-profile-chevron"></i>
                  </button>

                  <div class="admin-profile-menu" id="adminProfileMenu" role="menu">
                     <div class="admin-profile-menu-head">
                        <div>
                           <strong>{{ $adminlogin->business_name ?? $adminlogin->name ?? 'Administrator' }}</strong>
                           <span>{{ $adminlogin->email ?? '' }}</span>
                        </div>
                     </div>

                     <div class="admin-profile-menu-divider"></div>

                     <a href="{{ url('digitalclass/manage/profile') }}" class="admin-profile-menu-item">
                        <span class="admin-profile-menu-icon"><i class="bx bx-user"></i></span>
                        <span>
                           <strong>My Profile</strong>
                           <small>View and update profile</small>
                        </span>
                     </a>

                     <a href="{{ route('purchase') }}" class="admin-profile-menu-item">
                        <span class="admin-profile-menu-icon"><i class="bx bx-credit-card"></i></span>
                        <span>
                           <strong>Billing & Account</strong>
                           <small>Manage subscription details</small>
                        </span>
                     </a>

                     <a href="{{ route('sitesettings') }}" class="admin-profile-menu-item">
                        <span class="admin-profile-menu-icon"><i class="bx bx-cog"></i></span>
                        <span>
                           <strong>Site Settings</strong>
                           <small>Manage website preferences</small>
                        </span>
                     </a>

                     <div class="admin-profile-menu-divider"></div>

                     <a href="{{ route('logout') }}" class="admin-profile-menu-item logout-item">
                        <span class="admin-profile-menu-icon"><i class="bx bx-log-out"></i></span>
                        <span>
                           <strong>Logout</strong>
                           <small>End your current session</small>
                        </span>
                     </a>
                  </div>
               </div>
            </div>
         </header>

         <section class="admin-content">
            @yield('testcontent')
         </section>
      </main>
      <!--          <a href="javascript:void(0)" title="Change Theme" class="float">-->
      <!--<img width="24" height="24" src="https://img.icons8.com/material-outlined/24/ffffff/fill-color.png" style="    margin-top: 10px;"  alt="fill-color"/>-->
      <!--</a>-->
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
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>Subscription Plan</h3>
                                       <span class="plan-currency" style="  font-size: 25px;">₹</span>
                                       <span class="value" style="  font-size: 25px;">17999 </span>
                                       <span class="period">/ Yearly</span>
                                       <!--<p class=" mt-3 " style="font-size:15px; color:green;cursor: pointer;">₹ 6000/- renewal yearly</p>-->
                                    </div>
                                    <div class="plan-features">
                                       <a class="text-center button btn btn-success btn_start_up" href="javascript:void(0);">Buy Now</a>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 mb-2">
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>White label Plan</h3>
                                       <span class="plan-currency" style="  font-size: 25px;">₹</span>
                                       <span class="value" style="  font-size: 25px;">39999</span>
                                       <span class="period">/ One time</span>
                                       <p class=" mt-3 " style="font-size:15px;color:green;cursor: pointer;">₹ 15000/- renewal yearly</p>
                                    </div>
                                    <div class="plan-features">
                                       <a class="button btn btn-success btn_sell_course_plan" href="javascript:void(0);">Buy Now</a>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 mb-2">
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>Enterprise Plan</h3>
                                       <!--<span class="plan-currency">₹</span>-->
                                       <p class="period" style="">Enquiry now for custom plan as per  your needs, we will provide one of the best solution for you  </p>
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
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
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>Subscription Plan</h3>
                                       <span class="plan-currency" style="  font-size: 25px;">₹</span>
                                       <span class="value" style="  font-size: 25px;">17999 </span>
                                       <span class="period">/ Yearly</span>
                                       <!--<p class=" mt-3 " style="font-size:15px; color:green;cursor: pointer;">₹ 6000/- renewal yearly</p>-->
                                    </div>
                                    <div class="plan-features">
                                       <a class="text-center button btn btn-success btn_start_up" href="javascript:void(0);">Buy Now</a>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 mb-2">
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>White label Plan</h3>
                                       <span class="plan-currency" style="  font-size: 25px;">₹</span>
                                       <span class="value" style="  font-size: 25px;">39999</span>
                                       <span class="period">/ One time</span>
                                       <p class=" mt-3 " style="font-size:15px;color:green;cursor: pointer;">₹ 15000/- renewal yearly</p>
                                    </div>
                                    <div class="plan-features">
                                       <a class="button btn btn-success btn_sell_course_plan" href="javascript:void(0);">Buy Now</a>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-4 col-md-6 mb-2">
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>Enterprise Plan</h3>
                                       <!--<span class="plan-currency">₹</span>-->
                                       <p class="period" style="">Enquiry now for custom plan as per  your needs, we will provide one of the best solution for you  </p>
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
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
                                 <div class="plan color-1 four columns card p-3" style="">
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
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>Subscription Plan</h3>
                                       <span class="plan-currency" style="  font-size: 25px;">₹</span>
                                       <span class="value" style="  font-size: 25px;">17999 </span>
                                       <span class="period">/ Yearly</span>
                                       <!--<p class=" mt-3 " style="font-size:15px; color:green;cursor: pointer;">₹ 6000/- renewal yearly</p>-->
                                    </div>
                                    <div class="plan-features">
                                       <a class="text-center button btn btn-success btn_start_up" href="javascript:void(0);">Buy Now</a>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 mb-2">
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>White label Plan</h3>
                                       <span class="plan-currency" style="  font-size: 25px;">₹</span>
                                       <span class="value" style="  font-size: 25px;">39999</span>
                                       <span class="period">/ One time</span>
                                       <p class=" mt-3 " style="font-size:15px;color:green;cursor: pointer;">₹ 15000/- renewal yearly</p>
                                    </div>
                                    <div class="plan-features">
                                       <a class="button btn btn-success btn_sell_course_plan" href="javascript:void(0);">Buy Now</a>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-lg-3 col-md-6 mb-2">
                                 <div class="plan color-1 four columns card p-3">
                                    <div class="plan-price">
                                       <h3>Enterprise Plan</h3>
                                       <!--<span class="plan-currency">₹</span>-->
                                       <p class="period" style="">Enquiry now for custom plan as per  your needs, we will provide one of the best solution for you  </p>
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
                                                <hr class="m-0">
                                                <!-- Divider -->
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
                                                </div>
                                                <!-- Row END -->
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
                                 <h4 class="card-subtitle mb-3 text-danger">Discounted Price: ₹ 17999/year </h4>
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
                                 <h4 class="card-subtitle mb-3 text-danger"> Price: ₹ 39999/ One time </h4>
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
                                 <h4 class="card-subtitle mb-3 text-danger">Discounted Price: ₹ 17999/year </h4>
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
                                 <h4 class="card-subtitle mb-3 text-danger">Discounted Price: ₹ 39999 one time </h4>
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
                                             <li>🛠 Training Support</li>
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
            <div class="layout-overlay" id="adminSidebarOverlay"></div>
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
                        <input type="hidden" name="affiliate_id" value="{{$adminlogin->id}}">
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
      <!-- Core dashboard dependencies -->
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
      <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
      <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
      <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

      <script>
         document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('#layout-menu .menu-toggle').forEach(function (toggle) {
               toggle.addEventListener('click', function (event) {
                  event.preventDefault();

                  const item = toggle.closest('.menu-item');
                  const parentList = item?.parentElement;

                  parentList?.querySelectorAll(':scope > .menu-item.open').forEach(function (openItem) {
                     if (openItem !== item) {
                        openItem.classList.remove('open');
                     }
                  });

                  item?.classList.toggle('open');
               });
            });

            const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';

            document.querySelectorAll('#layout-menu a.menu-link[href]').forEach(function (link) {
               const href = link.getAttribute('href');

               if (!href || href.startsWith('javascript') || href === '#') {
                  return;
               }

               try {
                  const linkPath = new URL(link.href, window.location.origin)
                     .pathname
                     .replace(/\/+$/, '') || '/';

                  if (linkPath === currentPath) {
                     link.classList.add('is-active');

                     const currentItem = link.closest('.menu-item');
                     currentItem?.classList.add('active');

                     let parent = currentItem?.parentElement?.closest('.menu-item');

                     while (parent) {
                        parent.classList.add('open');
                        parent = parent.parentElement?.closest('.menu-item');
                     }
                  }
               } catch (error) {
                  // Ignore invalid or non-local links.
               }
            });

            document.querySelectorAll('select.select2, .select2').forEach(function (element) {
               if (window.jQuery && !$(element).hasClass('select2-hidden-accessible')) {
                  $(element).select2({
                     width: '100%',
                     dropdownAutoWidth: true
                  });
               }
            });
         });
      </script>

      <!-- Google tag (gtag.js) -->
      <!--saas-->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MMC0GCSJ0Z"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-MMC0GCSJ0Z');
    </script>
   
      <script type="text/javascript">
         
         function googleTranslateElementInit() {
         
         new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
         
         }
         
      </script>
      <script>
         window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
         
          gtag('config', 'G-P5W4L5XKQH');    
            
         !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
         n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
         n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
         t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
         document,'script','https://connect.facebook.net/en_US/fbevents.js');
         fbq('init', '108082621191571'); // pixel ID
         
         
          
            
         $(".free_modal_btn").click(function() {
           $('#getfreemodal').css('background', 'black'); 
           $("#getfreemodal").modal('show');
         });
          $(".startup_modal_btn").click(function() {
              $('#getstartupmodal').css('background', 'black'); 
                       $("#getstartupmodal").modal('show');
         
                 
           });
          $(".btn_enterprise").click(function() {
              $('#enterprisemodal').css('background', 'black'); 
                       $("#enterprisemodal").modal('show');
         
                 
           });
           
          $(".whitelabel_modal_btn").click(function() {
              $('#whitelabelmodal').css('background', 'black'); 
                       $("#whitelabelmodal").modal('show');
         
                 
           });
          $(".sellcourse_modal_btn").click(function() {
              $('#getsellcoursemodal').css('background', 'black'); 
                       $("#getsellcoursemodal").modal('show');
         
                 
           });
          $(".premium_modal_btn").click(function() {
              $('#getpremiummodal').css('background', 'black'); 
                       $("#getpremiummodal").modal('show');
         
                 
           });
         
         function showfield(name){
          if(name=='Other'){
              document.getElementById('div1').innerHTML='<textarea class="form-control"  name="enquiry_for" placeholder="Please Especify" style=""/></textarea>';
          }
          else{ document.getElementById('div1').innerHTML='';
          }
         }
         
             $(".btn_logout").click(function() {
               
                 localStorage.removeItem("isAppLogin");
                 
             });
         
          $(document).ready(function() {
              
              
                  $('[data-bs-toggle="tooltip"]').tooltip();
              
              
              
                var premuim = $("#premuim").val();
            
            var affiliate_id = $("#affiliate_id").val();
            var expiry_date = $("#expiry_date").val();
         
           if(premuim){
               
                
                
             }
            else{
             
             
               $("#commonmodal").modal('show');
                
            }
              
         var currentURL = window.location.href;
         
         var navLinks = document.getElementsByClassName("menu-item");
         
         for (var i = 0; i < navLinks.length; i++) {
             var link = navLinks[i];
         
             // Use .getAttribute('href') to get the href attribute value
             var linkURL = link.querySelector('.menu-link').getAttribute('href');
         
             // Check if the current URL ends with the link's URL
             if (currentURL.endsWith(linkURL)) {
                 link.classList.add('active');
             } else {
                 link.classList.remove('active');
         }
         }
           
         
         $("#openlogoutModal").click(function() {
            
                 $("#logoutModal").modal('show');
                 
          });
          
           if(localStorage.getItem("isAppLogin")){
               
             $(".btn_logout").attr("href", "/application/login");  
               
           }else{
               
             $(".btn_logout").attr("href", "/admin/login");  
         
           }
         
         
          
              
           $('.accordion-header').click(function(){
                 // Slide up all content panels except the one clicked
                 $('.accordion-content').not($(this).next()).slideUp();
                 
                 // Toggle rotation class for the icon
                 $('.accordion-btn-icon').not($(this).find('.accordion-btn-icon')).removeClass('rotate-icon');
                 $(this).find('.accordion-btn-icon').toggleClass('rotate-icon');
         
                 // Toggle the display of the clicked content panel
                 $(this).next('.accordion-content').slideToggle();
             });
         
             // Handle sidebar menu toggles
             $('.menu-toggle').click(function(e) {
                 e.preventDefault();
                 var $parentItem = $(this).closest('.menu-item');
                 $parentItem.toggleClass('open');
                 $parentItem.siblings('.menu-item').removeClass('open');
             });
            
          });
         
         
         
         // Enquiry 
         
         
          $('#enquiry_form').submit(function(e){
         
         $("#btn_enquiry").prop('disabled', true);
         $(".spinner-border-sm").css("display","inline-block");
         
         
         e.preventDefault(); 
         
         var formData = new FormData(this);
         
         
         $.ajax({
         type: "POST",
         url: "{{url('enterprise/enquiry')}}",
         data: formData,
         processData: false,
         contentType: false,
         dataType: 'json', 
         encode  : true,
         success: function(data)
         {
             $('#enquiry_form')[0].reset();
         
                 $("#commonmodal").modal('hide');
                   $("#enterprisemodal").modal('hide');
         
          swal("Request Submited Successfully", "Our Team Contact You Soon", "success");
         
         $("#btn_enquiry").prop('disabled', false);
         
         },
         error: function(errResponse) {
          swal("Somthing Went Wrong!", "Enquiry not Submited", "error");
         $("#btn_enquiry").prop('disabled', false);
         
         
         }
         });
         
         });
         
         
         
         $(".btn_availed_offer").click(function() {
                 
                  swal("Oops !", "You already taken this trial", "error");
                
          });
         
         
         
         var today = new Date();
         var dd = String(today.getDate()).padStart(2, '0');
         var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
         var yyyy = today.getFullYear();
         
         today = yyyy + '-' + mm + '-' + dd;
         
         
         
          
          
          const items = document.querySelectorAll(".accordion button");
         
          function toggleAccordion() {
            const itemToggle = this.getAttribute('aria-expanded');
            for (i = 0; i < items.length; i++) {
              items[i].setAttribute('aria-expanded', 'false');
            }
            if (itemToggle == 'false') {
              this.setAttribute('aria-expanded', 'true');
            }
          }
          items.forEach(item => item.addEventListener('click', toggleAccordion));
          ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
              n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
          }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
          fbq('init', '108082621191571'); // pixel ID
          
          $(".btn_free_trial").click(function() {
              
              
             
            var affiliate_id = $("#affiliate_id").val();
            var user_email = $("#user_email").val();
         
            var package = "Free Trial";
            var validity = "3";
            var payment_method = "-";
             
            $.ajax({
              url: '/digitalclass/business-listing/premuim',
              type: 'post',
              dataType: 'json',
              data: {
                affiliate_id: affiliate_id,
                package: package,
                validity: validity,
                payment_method: payment_method
              },
              success: function(data) {
                  
                        gtag("event", "Free Trial", {
           currency: "INR",
           value: "free",
           coupon: "None",
           payment_type: "Free"
         
         });
         
         fbq('track', 'Purchase',
           {
             value: 0,
             currency: 'INR',
             content_type: 'Free'
           }
         );
         
         
                            swal({ title: "Welcome to Dashboard!",
         text: "Successfully subscribed for free trial",
         type: "success"}).then(okay => {
           if (okay) {
         
            window.location.href = "/admin";
          }
         });
             
              },
              error: function(XMLHttpRequest, textStatus, errorThrown) {}
            });
          });
          
         
         
          // AJAX
          $(".btn_premium").click(function() {
         $("#getpremiummodal").modal('hide');
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var tran_amount = "17999";
            var package = "Premium";
              var validity = "365";
            var affiliate_id = $("#affiliate_id").val();
            var _token = "";
              var payment_method = "Razorpay";
            var options = {
              "key": "rzp_live_4qfGb2EYyvLtUv",
              "amount": (tran_amount * 100), // 2000 paise = INR 20
              "name": "Digital Class",
              "description": "Payment",
              "image": "/public/razorpaylogo2.png",
              "handler": function(response) {
                $.ajax({
                  url: '/digitalclass/business-listing/premuim',
                  type: 'post',
                  dataType: 'json',
                  data: {
                    razorpay_payment_id: response.razorpay_payment_id,
                    tran_amount: tran_amount,
                    affiliate_id: affiliate_id,
                    package: package,
                    validity: validity,
                    payment_method: payment_method,
                    _token: _token
                  },
                  success: function(msg) {
                      
                                     gtag("event", "Premium", {
           currency: "INR",
           value: "17999",
           coupon: "None",
           payment_type: "Premium"
         
         });
                      
                      swal({ title: "Successfully subscribed Premium Plan",
         text: "",
         type: "success"}).then(okay => {
           if (okay) {
            window.location.href = "/admin";
          }
         });
                      
                 },
                
                
                
                
                  error: function(XMLHttpRequest, textStatus, errorThrown) {
                    //success coming here
                  }
                });
              },
              "prefill": {
                "contact": '',
                "email": '',
              },
              "theme": {
                "color": "#ff6620"
              }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
            e.preventDefault();
          });
          
          $(".btn_start_up").click(function() {
         
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var tran_amount = "17999";
            var package = "Premium";
              var validity = "365";
            var affiliate_id = $("#affiliate_id").val();
            var _token = "";
              var payment_method = "Razorpay";
            var options = {
              "key": "rzp_live_4qfGb2EYyvLtUv",
              "amount": (tran_amount * 100), // 2000 paise = INR 20
              "name": "Digital Class",
              "description": "Payment",
              "image": "/public/razorpaylogo2.png",
              "handler": function(response) {
                $.ajax({
                  url: '/digitalclass/business-listing/premuim',
                  type: 'post',
                  dataType: 'json',
                  data: {
                    razorpay_payment_id: response.razorpay_payment_id,
                    tran_amount: tran_amount,
                    affiliate_id: affiliate_id,
                    package: package,
                    validity: validity,
                    payment_method: payment_method,
                    _token: _token
                  },
                  success: function(msg) {
                      
                                                  gtag("event", "StartUp", {
           currency: "INR",
           value: "700",
           coupon: "None",
           payment_type: "StartUp"
         
         });
                      swal({ title: "Start-Up Plan Activated",
         text: "",
         type: "success"}).then(okay => {
           if (okay) {
            window.location.href = "/admin";
          }
         });
                      
                 },
                
                
                
                
                  error: function(XMLHttpRequest, textStatus, errorThrown) {
                    //success coming here
                  }
                });
              },
              "prefill": {
                "contact": '',
                "email": '',
              },
              "theme": {
                "color": "#ff6620"
              }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
            e.preventDefault();
          });
          // Sell Course Plan
          $(".btn_sell_course_plan").click(function() {
         
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var tran_amount = "39999";
            var package = "White Label Plan";
              var validity = "365";
            var affiliate_id = $("#affiliate_id").val();
            var _token = "";
              var payment_method = "Razorpay";
            var options = {
              "key": "rzp_live_4qfGb2EYyvLtUv",
              "amount": (tran_amount * 100), // 2000 paise = INR 20
              "name": "Digital Class",
              "description": "Payment",
              "image": "/public/razorpaylogo2.png",
              "handler": function(response) {
                $.ajax({
                  url: '/digitalclass/business-listing/premuim',
                  type: 'post',
                  dataType: 'json',
                  data: {
                    razorpay_payment_id: response.razorpay_payment_id,
                    tran_amount: tran_amount,
                    affiliate_id: affiliate_id,
                    package: package,
                    validity: validity,
                    payment_method: payment_method,
                    _token: _token
                  },
                  success: function(msg) {
                      
          gtag("event", "Sell Course", {
           currency: "INR",
           value: "1899",
           coupon: "None",
           payment_type: "Sell Course"
         
         });
                      
                      swal({ title: "Sell Courses  Plan Activated",
         text: "",
         type: "success"}).then(okay => {
           if (okay) {
            window.location.href = "/admin";
          }
         });
                      
                 },
                
                
                
                
                  error: function(XMLHttpRequest, textStatus, errorThrown) {
                    //success coming here
                  }
                });
              },
              "prefill": {
                "contact": '',
                "email": '',
              },
              "theme": {
                "color": "#ff6620"
              }
            };
            var rzp1 = new Razorpay(options);
            rzp1.open();
            e.preventDefault();
          });
      </script>
      <script>
         window.onload = function funLoad() { 
            $(".rtl").css("visibility","visible");
         
         } 
         
         $( ".color_changer" ).click(function() {
         var color = $(this).attr("data-info");
         
         
                  var formdata = new FormData();
                  
                  formdata.append('affiliate_id', $("#affiliate_id").val());
                  formdata.append('color', $("color").color = $(this).attr("data-info"));
                  
         
            
         $.ajax({
         type: "POST",
         url: "{{url('digitalclass/colorchange')}}",
         data:formdata,
         processData: false,
         contentType: false,
         dataType: 'json', 
         encode  : true,
         success: function(data)
         {
         
         swal("Awesome!", "Theme Changed Successfully", "success");
         
         
         
         
         
         },error: function(errResponse) {
         swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");
         
         
         }
         });
         
         });
         
            $( document ).ready(function() {
          
          $('#myTable').DataTable({
         dom: 'Bfrtip',
         order: [[0, 'desc']], // Sort the first column (sequence numbers) in descending order
         columns: [
         null, // Leave the first column as is (sequence numbers)
         null, // Leave the second column as is (name)
         null, // Leave the third column as is
         null, // Leave the fourth column as is
         null, // Leave the fifth column as is
         null, // Leave the sixth column as is
         null, // Leave the seventh column as is
         null, // Leave the eighth column as is
         null, // Leave the ninth column as is
         null  // Leave the tenth column as is
         ],
         buttons: [
         {
            extend: 'copyHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/office/25/copy.png" alt="copy"/>',
            titleAttr: 'Copy'
         },
         {
            extend: 'excelHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/color/25/export-excel.png" alt="ms-excel"/>',
            titleAttr: 'Excel'
         },
         {
            extend: 'csvHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/color/25/export-csv.png" alt="export-csv"/>',
            titleAttr: 'CSV'
         },
         {
            extend: 'pdfHtml5',
            text: '<img width="25" height="25" src="https://img.icons8.com/color/25/export-pdf.png" alt="export-csv"/>',
            titleAttr: 'PDF'
         },
         ]
         });
         
         
         $('#myTable2').DataTable( {
         dom: 'Bfrtip',
         buttons: [
            {
                extend:    'copyHtml5',
                text:     '<img width="25" height="25" src="https://img.icons8.com/office/25/copy.png" alt="copy"/>',
                titleAttr: 'Copy'
            },
            {
                extend:    'excelHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-excel.png" alt="ms-excel"/>',
                titleAttr: 'Excel'
            },
            {
                extend:    'csvHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-csv.png" alt="export-csv"/>',
                titleAttr: 'CSV'
            },
            {
                extend:    'pdfHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-pdf.png" alt="export-csv"/>',
                titleAttr: 'PDF'
            },
         
         ]
         } );
         
         $('#myTable3').DataTable( {
         dom: 'Bfrtip',
         buttons: [
            {
                extend:    'copyHtml5',
                text:     '<img width="25" height="25" src="https://img.icons8.com/office/25/copy.png" alt="copy"/>',
                titleAttr: 'Copy'
            },
            {
                extend:    'excelHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-excel.png" alt="ms-excel"/>',
                titleAttr: 'Excel'
            },
            {
                extend:    'csvHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-csv.png" alt="export-csv"/>',
                titleAttr: 'CSV'
            },
            {
                extend:    'pdfHtml5',
                text:      '<img width="25" height="25" src="https://img.icons8.com/color/25/export-pdf.png" alt="export-csv"/>',
                titleAttr: 'PDF'
            },
         
         ]
         } );
          
         });
         $(".float").click(function() {
         $("#thememodal").modal('show');
            });
            
            $('#color_settings').submit(function(e){
         
         $("#site_btn").prop('disabled', true);
         $(".spinner-border-sm").css("display","inline-block");
         
         
         e.preventDefault(); 
         
         var formData = new FormData(this);
         
            $.ajax({
                 type: "POST",
                 url: "{{url('digitalclass/colorchange')}}",
                 data:formData,
                 processData: false,
                 contentType: false,
                 dataType: 'json', 
                 encode  : true,
                 success: function(data)
                 {
                     $("#thememodal").modal('hide');
         swal("Awesome! Theme Changed Successfully", "", "success", {
         button: "OK",
         }).then((value) => {
         location.reload();
         });
         
         
         $("#site_btn").prop('disabled', false);
         
         
                 },error: function(errResponse) {
                 swal("Somthing Went Wrong!", "Something went Wrong ! ", "error");
         
         
                 }
                 });
         
         
         });
   
         
      </script>
      

      <script>
         document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.modal .modal-dialog').forEach(function (dialog) {
               dialog.classList.add('modal-dialog-scrollable');
            });

            document.querySelectorAll('.modal').forEach(function (modalElement) {
               modalElement.addEventListener('hidden.bs.modal', function () {
                  if (!document.querySelector('.modal.show')) {
                     document.body.classList.remove('modal-open');
                     document.body.style.removeProperty('overflow');
                     document.body.style.removeProperty('padding-right');

                     document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
                        backdrop.remove();
                     });
                  }
               });
            });
         });
      </script>

      
      <script>
         document.addEventListener('DOMContentLoaded', function () {
            const dropdown = document.getElementById('adminProfileDropdown');
            const toggle = document.getElementById('adminProfileToggle');
            const menu = document.getElementById('adminProfileMenu');

            function closeProfileMenu() {
               if (!toggle || !menu) return;
               menu.classList.remove('show');
               toggle.setAttribute('aria-expanded', 'false');
            }

            toggle?.addEventListener('click', function (event) {
               event.stopPropagation();
               const isOpen = menu.classList.toggle('show');
               toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            menu?.addEventListener('click', function (event) {
               event.stopPropagation();
            });

            document.addEventListener('click', function (event) {
               if (dropdown && !dropdown.contains(event.target)) {
                  closeProfileMenu();
               }
            });

            document.addEventListener('keydown', function (event) {
               if (event.key === 'Escape') closeProfileMenu();
            });
         });
      </script>


      


      <script>
         document.addEventListener('DOMContentLoaded', function () {
            const body = document.body;
            const sidebar = document.getElementById('layout-menu');
            const trigger = document.getElementById('adminSidebarTrigger');
            const overlay = document.getElementById('adminSidebarOverlay');
            const closeButton = document.querySelector(
               '#layout-menu .app-brand .layout-menu-toggle'
            );

            function isMobileView() {
               return window.innerWidth < 1200;
            }

            function openSidebar() {
               if (!sidebar || !isMobileView()) return;

               body.classList.add('sidebar-open');
               trigger?.setAttribute('aria-expanded', 'true');
               sidebar.setAttribute('aria-hidden', 'false');
            }

            function closeSidebar() {
               body.classList.remove('sidebar-open');
               trigger?.setAttribute('aria-expanded', 'false');

               if (sidebar && isMobileView()) {
                  sidebar.setAttribute('aria-hidden', 'true');
               }
            }

            if (sidebar && isMobileView()) {
               sidebar.setAttribute('aria-hidden', 'true');
            }

            trigger?.setAttribute('aria-controls', 'layout-menu');
            trigger?.setAttribute('aria-expanded', 'false');

            trigger?.addEventListener('click', function (event) {
               event.preventDefault();
               event.stopPropagation();

               body.classList.contains('sidebar-open')
                  ? closeSidebar()
                  : openSidebar();
            });

            closeButton?.addEventListener('click', function (event) {
               event.preventDefault();
               event.stopPropagation();
               closeSidebar();
            });

            overlay?.addEventListener('click', function () {
               closeSidebar();
            });

            sidebar?.addEventListener('click', function (event) {
               event.stopPropagation();
            });

            document.querySelectorAll(
               '#layout-menu a.menu-link:not(.menu-toggle):not(.layout-menu-toggle)'
            ).forEach(function (link) {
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
               if (isMobileView()) {
                  if (!body.classList.contains('sidebar-open')) {
                     sidebar?.setAttribute('aria-hidden', 'true');
                  }
               } else {
                  body.classList.remove('sidebar-open');
                  sidebar?.removeAttribute('aria-hidden');
                  trigger?.setAttribute('aria-expanded', 'false');
               }
            });
         });
      </script>

@stack('scripts')
   
<script>
// Clean sidebar menu toggle - runs after jQuery is loaded
$(document).ready(function() {
    // Remove any old handlers first
    $('#layout-menu').off('click', '.menu-toggle');

    // Bind fresh handler
    $('#layout-menu').on('click', '.menu-toggle', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $item = $(this).closest('.menu-item');
        var isOpen = $item.hasClass('open');
        // Close all siblings at same level
        $item.siblings('.menu-item').removeClass('open');
        // Toggle current
        if (isOpen) {
            $item.removeClass('open');
        } else {
            $item.addClass('open');
        }
    });

    // Also open the active menu item on page load
    $('#layout-menu .menu-link.is-active').each(function() {
        $(this).closest('.menu-item').addClass('open');
        $(this).closest('.menu-sub').closest('.menu-item').addClass('open');
    });
});
</script>
</body>
</html>

