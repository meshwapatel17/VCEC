@php
$currentUrl = url()->full();

try {
    $institute = DB::table('app_program_affiliate_account')
        ->orderBy('id', 'asc')
        ->first();
} catch (\Throwable $e) {
    $institute = null;
}

$affiliateId  = $institute->id ?? 0;
$businessName = "VCEC";
$logo         = 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827';

$staffBgFile = public_path('assets/images/staff_classroom_teacher.png');
if (!file_exists($staffBgFile)) {
    $staffBgFile = base_path('assets/images/staff_classroom_teacher.png');
}
if (!file_exists($staffBgFile)) {
    $staffBgFile = public_path('staff_classroom_teacher.png');
}
$staffBgUrl = file_exists($staffBgFile)
    ? 'data:image/png;base64,' . base64_encode(file_get_contents($staffBgFile))
    : asset('assets/images/staff_classroom_teacher.png');

$contact = $institute->contact ?? '';
$email   = $institute->email ?? '';

try {
    $siteSettings = DB::table('app_program_affiliate_sitesettings')
        ->where('affiliate_id', $affiliateId)
        ->first();
} catch (\Throwable $e) {
    $siteSettings = null;
}

$primaryColor = $siteSettings->color ?? '#cf4c2f';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Login | {{ $businessName }}</title>

    <meta name="robots" content="noindex,nofollow">
    <meta name="title" content="Staff Login | {{ $businessName }}">
    <meta name="description" content="Secure staff login for {{ $businessName }}.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Staff Login | {{ $businessName }}">
    <meta property="og:description" content="Secure staff login for {{ $businessName }}.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $logo }}">

    @if(!empty($logo))
        <link rel="icon" href="{{ $logo }}">
    @endif

    <style>
        :root {
            --primary: {{ $primaryColor }};
            --primary-dark: color-mix(in srgb, var(--primary) 74%, #172033);
            --primary-soft: color-mix(in srgb, var(--primary) 10%, #ffffff);
            --heading: #172033;
            --text: #445066;
            --muted: #7a8496;
            --border: #e6e9ef;
            --surface: #ffffff;
            --surface-soft: #f7f8fb;
            --success: #1f9d68;
            --danger: #d84a4a;
            --shadow-lg: 0 30px 90px rgba(16, 24, 40, .16);
            --shadow-md: 0 18px 45px rgba(16, 24, 40, .10);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            color: var(--text);
            background:
                radial-gradient(circle at 10% 12%, color-mix(in srgb, var(--primary) 13%, transparent), transparent 28%),
                radial-gradient(circle at 90% 85%, color-mix(in srgb, var(--primary) 10%, transparent), transparent 30%),
                linear-gradient(135deg, #f9fafc 0%, #f1f4f8 100%);
            font-family: ui-sans-serif, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        body.modal-open {
            overflow: hidden;
        }

        button,
        input {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .login-shell {
            min-height: 100vh;
            padding: 28px;
            display: grid;
            place-items: center;
        }

        .login-card {
            width: min(1180px, 100%);
            min-height: 700px;
            display: grid;
            grid-template-columns: 460px minmax(0, 1fr);
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 30px;
            background: rgba(255,255,255,.94);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(16px);
        }

        .login-panel {
            padding: 44px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background:
                radial-gradient(circle at 0% 0%, color-mix(in srgb, var(--primary) 9%, transparent), transparent 35%),
                #ffffff;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 36px;
        }

        .brand-logo-wrap,
        .brand-fallback {
            width: 72px;
            height: 72px;
            flex: 0 0 72px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: #ffffff;
            border: 1px solid var(--border);
            box-shadow: 0 10px 26px rgba(16,24,40,.08);
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            padding: 5px;
            object-fit: contain;
        }

        .brand-fallback {
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            font-size: 26px;
            font-weight: 700;
        }

        .brand-name {
            display: block;
            color: var(--heading);
            font-size: 18px;
            font-weight: 700;
            line-height: 1.25;
        }

        .brand-tagline {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .login-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .login-kicker::before {
            content: "";
            width: 28px;
            height: 3px;
            border-radius: 999px;
            background: var(--primary);
        }

        .login-title {
            margin: 0;
            color: var(--heading);
            font-size: 34px;
            line-height: 1.15;
            letter-spacing: -.04em;
        }

        .login-subtitle {
            margin: 12px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .login-form {
            margin-top: 30px;
        }

        .field-group {
            margin-bottom: 17px;
        }

        .field-label {
            display: block;
            margin-bottom: 7px;
            color: #344054;
            font-size: 13px;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 52px;
            padding: 0 48px 0 15px;
            border: 1px solid var(--border);
            border-radius: 14px;
            outline: none;
            color: var(--heading);
            background: #ffffff;
            font-size: 14px;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-soft);
            background: #ffffff;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            width: 20px;
            height: 20px;
            transform: translateY(-50%);
            color: #98a2b3;
            pointer-events: none;
        }

        .password-toggle {
            position: absolute;
            right: 9px;
            top: 50%;
            width: 36px;
            height: 36px;
            transform: translateY(-50%);
            border: 0;
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #667085;
            background: transparent;
            cursor: pointer;
        }

        .password-toggle:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .password-toggle svg {
            width: 19px;
            height: 19px;
        }

        .login-btn {
            width: 100%;
            min-height: 52px;
            border: 0;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 14px 30px color-mix(in srgb, var(--primary) 28%, transparent);
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px color-mix(in srgb, var(--primary) 34%, transparent);
        }

        .login-btn:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        .role-links {
            margin-top: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .role-link {
            min-height: 46px;
            border: 1px solid var(--border);
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--heading);
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .role-link:hover {
            color: var(--primary);
            border-color: color-mix(in srgb, var(--primary) 32%, var(--border));
            background: var(--primary-soft);
        }

        .visual-panel {
            position: relative;
            overflow: hidden;
            min-height: 700px;
            background-color: #101828;
            background-image: url("{{ $staffBgUrl }}");
            background-position: center 20%;
            background-size: cover;
            background-repeat: no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .visual-panel img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            display: block;
            z-index: 0;
            transition: transform .6s cubic-bezier(.16, 1, .3, 1);
        }

        .visual-panel:hover img {
            transform: scale(1.02);
        }

        .visual-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                linear-gradient(180deg, rgba(16, 24, 40, .03) 0%, rgba(16, 24, 40, .10) 38%, rgba(16, 24, 40, .52) 100%),
                linear-gradient(135deg, color-mix(in srgb, var(--primary) 12%, transparent), transparent 52%);
        }

        .visual-top-brand {
            position: absolute;
            top: 26px;
            right: 26px;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 8px 18px 8px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .94);
            border: 1px solid rgba(255, 255, 255, .9);
            box-shadow: 0 12px 32px rgba(16, 24, 40, .18);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .visual-top-logo-wrap {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            border-radius: 50%;
            background: #ffffff;
            display: grid;
            place-items: center;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(16, 24, 40, .08);
            padding: 3px;
        }

        .visual-top-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .visual-top-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            text-align: left;
        }

        .visual-top-name {
            color: #172033;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
            max-width: 240px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .visual-top-sub {
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .visual-content {
            position: absolute;
            left: 26px;
            right: 26px;
            bottom: 26px;
            z-index: 2;
            color: #ffffff;
            padding: 24px 26px;
            border-radius: 22px;
            background: rgba(16, 24, 40, .72);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, .18);
            box-shadow: 0 20px 45px rgba(16, 24, 40, .35);
        }

        .visual-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #ffffff;
        }

        .visual-badge::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--primary);
            box-shadow: 0 0 10px var(--primary);
        }

        .visual-title {
            max-width: 100%;
            margin: 12px 0 0;
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -.02em;
        }

        .visual-text {
            max-width: 100%;
            margin-top: 8px;
            color: rgba(255, 255, 255, .82);
            font-size: 13px;
            line-height: 1.5;
        }

        .feature-list {
            margin-top: 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .feature-pill {
            padding: 6px 12px;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 10px;
            background: rgba(255, 255, 255, .08);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1200;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(10,18,32,.68);
            backdrop-filter: blur(7px);
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal-card {
            width: min(100%, 500px);
            border-radius: 24px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            padding: 22px 24px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 1px solid var(--border);
        }

        .modal-title {
            margin: 0;
            color: var(--heading);
            font-size: 22px;
        }

        .modal-subtitle {
            margin-top: 5px;
            color: var(--muted);
            font-size: 13px;
        }

        .modal-close {
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #ffffff;
            cursor: pointer;
            font-size: 21px;
        }

        .modal-body {
            padding: 24px;
        }

        .message {
            display: none;
            margin-top: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .message.success {
            color: var(--success);
        }

        .message.error {
            color: var(--danger);
        }

        .toast {
            position: fixed;
            left: 50%;
            bottom: 26px;
            z-index: 1500;
            width: min(calc(100% - 30px), 420px);
            padding: 14px 16px;
            border-radius: 13px;
            color: #ffffff;
            background: #172033;
            box-shadow: var(--shadow-md);
            opacity: 0;
            visibility: hidden;
            transform: translate(-50%, 12px);
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            transition: all .22s ease;
        }

        .toast.show {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }

        .toast.success {
            background: var(--success);
        }

        .toast.error {
            background: var(--danger);
        }

        @media (max-width: 980px) {
            .login-card {
                grid-template-columns: 1fr;
                min-height: auto;
                max-width: 560px;
            }

            .visual-panel {
                display: block;
                min-height: 320px;
                order: -1;
            }

            .visual-content {
                left: 18px;
                right: 18px;
                bottom: 18px;
                padding: 16px 20px;
            }

            .visual-title {
                font-size: 18px;
            }

            .visual-text {
                display: none;
            }

            .login-panel {
                padding: 38px 30px;
            }
        }

        @media (max-width: 560px) {
            .login-shell {
                padding: 14px;
            }

            .login-card {
                border-radius: 22px;
            }

            .visual-panel {
                display: block;
                min-height: 240px;
                order: -1;
            }

            .visual-content {
                left: 14px;
                right: 14px;
                bottom: 14px;
                padding: 14px 16px;
            }

            .visual-title {
                font-size: 16px;
            }

            .feature-list {
                display: none;
            }

            .login-panel {
                padding: 30px 20px;
            }

            .brand {
                margin-bottom: 28px;
            }

            .brand-logo-wrap,
            .brand-fallback {
                width: 62px;
                height: 62px;
                flex-basis: 62px;
                border-radius: 17px;
            }

            .brand-name {
                font-size: 16px;
            }

            .login-title {
                font-size: 29px;
            }

            .role-links {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <input type="hidden" id="source" value="{{ $currentUrl }}">
    <input type="hidden" id="_token" value="{{ csrf_token() }}">

    <main class="login-shell">
        <section class="login-card">
            <div class="login-panel">
                <a class="brand" href="{{ url('/') }}">
                    @if(!empty($logo))
                        <span class="brand-logo-wrap">
                            <img class="brand-logo" src="{{ $logo }}" alt="{{ $businessName }}" onerror="this.onerror=null; this.src='{{ 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827' }}';">
                        </span>
                    @else
                        <span class="brand-fallback">{{ strtoupper(substr($businessName, 0, 1)) }}</span>
                    @endif

                    <span>
                        <span class="brand-name">{{ $businessName }}</span>
                        <span class="brand-tagline">Staff Management Portal</span>
                    </span>
                </a>

                <div>
                    <div class="login-kicker">Secure Staff Access</div>
                    <h1 class="login-title">Staff Login</h1>
                    <p class="login-subtitle">
                        Sign in to access classes, students, attendance and assigned institute operations.
                    </p>
                </div>

                <form class="login-form" id="staffLoginForm">
                    <div class="field-group">
                        <label class="field-label" for="email">Email address</label>
                        <div class="input-wrap">
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                autocomplete="email"
                                placeholder="Enter your email"
                                required
                            >
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 4h16v16H4z"/>
                                <path d="m4 6 8 7 8-7"/>
                            </svg>
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="password">Password</label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                placeholder="Enter your password"
                                required
                            >

                            <button class="password-toggle" type="button" id="passwordToggle" aria-label="Show password">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-btn" id="btn__login">
                        <span id="loginButtonText">Login to Staff Dashboard</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14"/>
                            <path d="m13 6 6 6-6 6"/>
                        </svg>
                    </button>

                    <div class="role-links">
                        <a href="{{ url('admin/login') }}" class="role-link">Admin Login</a>
                        <a href="{{ url('student/login') }}" class="role-link">Student Login</a>
                    </div>
                </form>
            </div>

            <div class="visual-panel">
                <img
                    src="{{ $staffBgUrl }}"
                    alt="{{ $businessName }} staff portal"
                >

                @if(!empty($logo))
                    <div class="visual-top-brand">
                        <span class="visual-top-logo-wrap">
                            <img src="{{ $logo }}" alt="{{ $businessName }}" class="visual-top-logo" onerror="this.onerror=null; this.src='{{ 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827' }}';">
                        </span>
                        <div class="visual-top-text">
                            <span class="visual-top-name">{{ $businessName }}</span>
                            <span class="visual-top-sub">Staff Portal</span>
                        </div>
                    </div>
                @endif

                <div class="visual-content">
                    @if(!empty($logo))
                        <div class="visual-brand-badge">
                            <img src="{{ $logo }}" alt="{{ $businessName }}" class="visual-brand-badge-logo" onerror="this.onerror=null; this.src='{{ 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827' }}';">
                            <span>{{ $businessName }}</span>
                        </div>
                    @endif

                    <span class="visual-badge">Staff Workspace</span>
                    <h2 class="visual-title">Manage your daily academic work from one secure dashboard.</h2>
                    <p class="visual-text">
                        Access student records, assigned classes, attendance, tasks and institute activities with ease.
                    </p>

                    <div class="feature-list">
                        <span class="feature-pill">Student Records</span>
                        <span class="feature-pill">Attendance</span>
                        <span class="feature-pill">Class Access</span>
                        <span class="feature-pill">Academic Tasks</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal-backdrop" id="twoFactorModal" aria-hidden="true">
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="twoFactorTitle">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title" id="twoFactorTitle">Two-Factor Authentication</h2>
                    <p class="modal-subtitle">Enter the OTP sent to your registered mobile number.</p>
                </div>

                <button type="button" class="modal-close" id="closeTwoFactor" aria-label="Close">×</button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="contact" value="">

                <div class="field-group">
                    <label class="field-label" for="otp">Enter OTP</label>
                    <input
                        type="text"
                        class="form-control"
                        id="otp"
                        name="otp"
                        inputmode="numeric"
                        maxlength="6"
                        placeholder="Enter 6-digit OTP"
                    >

                    <p class="message success" id="msg_success"></p>
                    <p class="message error" id="msg_failed"></p>
                </div>

                <button type="button" class="login-btn" id="twoFactorLoginDone" disabled>
                    Complete Login
                </button>
            </div>
        </div>
    </div>

    <div class="toast" id="toastMessage"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const token = document.getElementById('_token').value;
            const loginForm = document.getElementById('staffLoginForm');
            const loginButton = document.getElementById('btn__login');
            const loginButtonText = document.getElementById('loginButtonText');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            const twoFactorModal = document.getElementById('twoFactorModal');
            const closeTwoFactor = document.getElementById('closeTwoFactor');
            const contactInput = document.getElementById('contact');
            const otpInput = document.getElementById('otp');
            const twoFactorLoginDone = document.getElementById('twoFactorLoginDone');
            const successMessage = document.getElementById('msg_success');
            const failedMessage = document.getElementById('msg_failed');
            const toast = document.getElementById('toastMessage');

            function showToast(message, type) {
                toast.textContent = message;
                toast.className = 'toast show ' + (type || '');

                window.clearTimeout(window.staffToastTimer);
                window.staffToastTimer = window.setTimeout(function () {
                    toast.className = 'toast';
                }, 3500);
            }

            function showMessage(element, message) {
                successMessage.style.display = 'none';
                failedMessage.style.display = 'none';

                element.textContent = message;
                element.style.display = 'block';
            }

            function openTwoFactorModal(number) {
                contactInput.value = number || '';
                otpInput.value = '';
                otpInput.readOnly = false;
                twoFactorLoginDone.disabled = true;

                twoFactorModal.classList.add('show');
                twoFactorModal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('modal-open');

                window.setTimeout(function () {
                    otpInput.focus();
                }, 100);
            }

            function closeTwoFactorModal() {
                twoFactorModal.classList.remove('show');
                twoFactorModal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('modal-open');
            }

            function setLoginLoading(isLoading) {
                loginButton.disabled = isLoading;
                loginButtonText.textContent = isLoading
                    ? 'Signing in...'
                    : 'Login to Staff Dashboard';
            }

            passwordToggle.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                passwordToggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });

            closeTwoFactor.addEventListener('click', closeTwoFactorModal);

            twoFactorModal.addEventListener('click', function (event) {
                if (event.target === twoFactorModal) {
                    closeTwoFactorModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeTwoFactorModal();
                }
            });

            otpInput.addEventListener('input', function () {
                otpInput.value = otpInput.value.replace(/\D/g, '').slice(0, 6);

                if (otpInput.value.length === 6) {
                    verifyOtp();
                } else {
                    twoFactorLoginDone.disabled = true;
                }
            });

            loginForm.addEventListener('submit', async function (event) {
                event.preventDefault();

                if (!emailInput.value.trim()) {
                    showToast('Email address is required.', 'error');
                    emailInput.focus();
                    return;
                }

                if (!passwordInput.value) {
                    showToast('Password is required.', 'error');
                    passwordInput.focus();
                    return;
                }

                setLoginLoading(true);

                const formData = new FormData();
                formData.append('email', emailInput.value.trim());
                formData.append('password', passwordInput.value);
                formData.append('_token', token);

                try {
                    const response = await fetch(window.location.origin + '/teacher_login', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (data.success === '1' || data.success === 1) {
                        showToast('Login successful. Redirecting to dashboard...', 'success');

                        window.setTimeout(function () {
                            window.location.href = window.location.origin + '/staff/dashboard';
                        }, 600);
                    } else if (data.success === '2' || data.success === 2) {
                        openTwoFactorModal(data.data);
                    } else {
                        showToast(data.message || 'Invalid email or password.', 'error');
                    }
                } catch (error) {
                    showToast('Unable to login. Please try again.', 'error');
                } finally {
                    setLoginLoading(false);
                }
            });

            async function verifyOtp() {
                const number = contactInput.value.trim();
                const otp = otpInput.value.trim();

                if (!number || otp.length !== 6) {
                    return;
                }

                const formData = new FormData();
                formData.append('otp', otp);
                formData.append('number', number);
                formData.append('_token', token);

                try {
                    const response = await fetch(window.location.origin + '/admin/business-listing/verify_otp_signup', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (data === 1 || data.success === 1 || data.success === '1') {
                        otpInput.readOnly = true;
                        twoFactorLoginDone.disabled = false;
                        showMessage(successMessage, 'OTP verified successfully.');
                    } else {
                        twoFactorLoginDone.disabled = true;
                        showMessage(failedMessage, 'Invalid OTP. Please try again.');
                    }
                } catch (error) {
                    twoFactorLoginDone.disabled = true;
                    showMessage(failedMessage, 'OTP verification failed.');
                }
            }

            twoFactorLoginDone.addEventListener('click', async function () {
                twoFactorLoginDone.disabled = true;
                twoFactorLoginDone.textContent = 'Signing in...';

                const formData = new FormData();
                formData.append('email', emailInput.value.trim());
                formData.append('password', passwordInput.value);
                formData.append('_token', token);

                try {
                    const response = await fetch(window.location.origin + '/two_fa_login', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (data.success === '1' || data.success === 1) {
                        closeTwoFactorModal();
                        showToast('Login successful. Redirecting to dashboard...', 'success');

                        window.setTimeout(function () {
                            window.location.href = window.location.origin + '/staff/dashboard';
                        }, 600);
                    } else {
                        showMessage(failedMessage, data.message || 'Unable to complete staff login.');
                        twoFactorLoginDone.disabled = false;
                    }
                } catch (error) {
                    showMessage(failedMessage, 'Unable to complete two-factor login.');
                    twoFactorLoginDone.disabled = false;
                } finally {
                    twoFactorLoginDone.textContent = 'Complete Login';
                }
            });

            const source = document.getElementById('source').value;
            const queryString = source.includes('?') ? source.split('?')[1] : '';

            if (!localStorage.getItem('utm_session')) {
                const randomNumber = Math.floor(10000 + Math.random() * 90000);
                localStorage.setItem('utm_session', queryString + randomNumber);
            }
        });
    </script>
</body>
</html>
