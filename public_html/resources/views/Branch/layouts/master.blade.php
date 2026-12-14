<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Branch Portal') | VCEC - Vinayak Computer Education Center</title>
    <link rel="icon" type="image/jpeg" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <style>
        :root {
            --primary: #3b1d28;
            --primary-dark: #241118;
            --primary-light: #4a2433;
            --sidebar-width: 260px;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f5f7fb;
            color: #334155;
            margin: 0;
            padding: 0;
        }
        .branch-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }
        .sidebar-brand {
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .sidebar-logo {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: contain;
        }
        .sidebar-menu {
            list-style: none;
            padding: 16px 12px;
            margin: 0;
            flex-grow: 1;
            overflow-y: auto;
        }
        .menu-header {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
            padding: 12px 14px 6px;
        }
        .menu-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 8px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
            margin-bottom: 3px;
        }
        .menu-item a:hover,
        .menu-item.active a {
            background: rgba(59, 29, 40, 0.08);
            color: var(--primary);
        }
        .menu-item a i {
            font-size: 20px;
        }
        .branch-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .branch-navbar {
            height: 68px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .main-wrapper {
            padding: 28px;
            flex-grow: 1;
        }
        .branch-badge {
            background: rgba(59, 29, 40, 0.1);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 6px;
        }
        @media (max-width: 991px) {
            .branch-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .branch-sidebar.show {
                transform: translateX(0);
            }
            .branch-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

@php
    $branch = session('branch_login');
    $permissions = !empty($branch->permissions) ? json_decode($branch->permissions, true) : [];
    if (!is_array($permissions)) {
        $permissions = [];
    }
@endphp

<!-- Sidebar -->
<aside class="branch-sidebar" id="branchSidebar">
    <div class="sidebar-brand">
        <img class="sidebar-logo" src="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827" alt="VCEC Logo">
        <div>
            <div class="fw-bold fs-6 text-dark" style="line-height: 1.2;">VCEC ERP</div>
            <span class="badge bg-label-primary font-monospace" style="font-size: 11px;">BRANCH PORTAL</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="menu-item {{ Request::is('branch/dashboard') ? 'active' : '' }}">
            <a href="{{ url('branch/dashboard') }}">
                <i class="bx bx-home-circle"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="menu-header">Authorized Modules</li>

        @if(in_array('front_office', $permissions))
        <li class="menu-item {{ Request::is('branch/enquiry*') ? 'active' : '' }}">
            <a href="{{ url('branch/enquiry') }}">
                <i class="bx bx-chat"></i>
                <span>Admission Enquiry</span>
            </a>
        </li>
        @endif

        @if(in_array('student_admission', $permissions))
        <li class="menu-item {{ Request::is('branch/admission*') ? 'active' : '' }}">
            <a href="{{ url('branch/admission') }}">
                <i class="bx bx-user-plus"></i>
                <span>Student Admission</span>
            </a>
        </li>
        @endif

        @if(in_array('fee_collection', $permissions))
        <li class="menu-item {{ Request::is('branch/fee*') ? 'active' : '' }}">
            <a href="{{ url('branch/fee') }}">
                <i class="bx bx-credit-card"></i>
                <span>Collect Fees</span>
            </a>
        </li>
        @endif

        @if(in_array('attendance', $permissions))
        <li class="menu-item {{ Request::is('branch/attendance*') ? 'active' : '' }}">
            <a href="{{ url('branch/attendance') }}">
                <i class="bx bx-calendar-check"></i>
                <span>Attendance</span>
            </a>
        </li>
        @endif

        <li class="menu-header">Account</li>
        <li class="menu-item">
            <a href="{{ url('branch/logout') }}" class="text-danger">
                <i class="bx bx-log-out"></i>
                <span>Sign Out</span>
            </a>
        </li>
    </ul>

    <div class="p-3 border-top bg-light">
        <div class="small fw-semibold text-truncate">{{ $branch->branch_name ?? 'Branch' }}</div>
        <div class="small text-muted font-monospace">{{ $branch->email ?? '' }}</div>
    </div>
</aside>

<!-- Main Wrapper -->
<div class="branch-content">
    <nav class="branch-navbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
                <i class="bx bx-menu fs-5"></i>
            </button>
            <div>
                <span class="fw-bold text-dark fs-6">{{ $branch->branch_name ?? 'Branch Portal' }}</span>
                <span class="branch-badge ms-2"><i class="bx bx-map-pin me-1"></i> {{ $branch->city ?? 'Campus' }}</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-md-block">
                <div class="small fw-bold text-dark">{{ date('l, d M Y') }}</div>
                <small class="text-muted"><i class="bx bx-shield-check text-success"></i> Branch Data Isolated</small>
            </div>
            <a href="{{ url('branch/logout') }}" class="btn btn-sm btn-outline-danger">
                <i class="bx bx-log-out me-1"></i> Logout
            </a>
        </div>
    </nav>

    <main class="main-wrapper">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggle = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('branchSidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
    }
});
</script>
@stack('scripts')
</body>
</html>
