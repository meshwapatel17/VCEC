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

    <title>Admin Login | {{ $businessName }}</title>

    <meta name="robots" content="noindex,nofollow">
    <meta name="title" content="Admin Login | {{ $businessName }}">
    <meta name="description" content="Secure administrator login for {{ $businessName }}.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Admin Login | {{ $businessName }}">
    <meta property="og:description" content="Secure administrator login for {{ $businessName }}.">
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

        .login-row-links {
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

        .login-footer-actions {
            margin-top: 20px;
            display: grid;
            gap: 12px;
            text-align: center;
        }

        .forgot-link {
            color: var(--primary);
            font-size: 13px;
            font-weight: 600;
        }

        .create-link {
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
        }

        .visual-panel {
            position: relative;
            overflow: hidden;
            min-height: 700px;
            background: #172033;
        }

        .visual-panel img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 18%;
            display: block;
        }

        .visual-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                linear-gradient(180deg, rgba(10,18,32,.06) 0%, rgba(10,18,32,.30) 45%, rgba(10,18,32,.82) 100%),
                linear-gradient(135deg, color-mix(in srgb, var(--primary) 28%, transparent), transparent 45%);
        }

        .visual-top-brand {
            position: absolute;
            top: 32px;
            right: 32px;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 8px 18px 8px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(255, 255, 255, .9);
            box-shadow: 0 14px 35px rgba(16, 24, 40, .22);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .visual-top-logo-wrap {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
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

        .visual-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            padding: 6px 14px 6px 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .25);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .02em;
        }

        .visual-brand-badge-logo {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #ffffff;
            object-fit: contain;
            padding: 2px;
        }

        .visual-content {
            position: absolute;
            left: 48px;
            right: 48px;
            bottom: 48px;
            z-index: 2;
            color: #ffffff;
        }

        .visual-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 999px;
            background: rgba(255,255,255,.10);
            backdrop-filter: blur(10px);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .visual-title {
            max-width: 560px;
            margin: 18px 0 0;
            color: #ffffff;
            font-size: 40px;
            line-height: 1.12;
            letter-spacing: -.04em;
        }

        .visual-text {
            max-width: 560px;
            margin-top: 14px;
            color: rgba(255,255,255,.78);
            font-size: 14px;
        }

        .feature-list {
            margin-top: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .feature-pill {
            padding: 9px 12px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 12px;
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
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

            .login-row-links {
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
                        <span class="brand-tagline">Institute Management Portal</span>
                    </span>
                </a>

                <div>
                    <div class="login-kicker">Secure Access</div>
                    <h1 class="login-title">Admin Login</h1>
                    <p class="login-subtitle">
                        Sign in to manage students, staff, fees, classes and institute operations.
                    </p>
                </div>

                <form class="login-form" id="adminLoginForm">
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
                                <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-btn" id="btn__login">
                        <span id="loginButtonText">Login to Dashboard</span>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14"/>
                            <path d="m13 6 6 6-6 6"/>
                        </svg>
                    </button>

                    <div class="login-row-links">
                        <a href="{{ url('student/login') }}" class="role-link">Student Login</a>
                        <a href="{{ url('staff/login') }}" class="role-link">Staff Login</a>
                    </div>


                   
                </form>
            </div>

            <div class="visual-panel">
                <img
                    src="{{ asset('assets/images/staff_classroom_teacher.png') }}?v={{ time() }}"
                    alt="{{ $businessName }} administration portal"
                >

                @if(!empty($logo))
                    <div class="visual-top-brand">
                        <span class="visual-top-logo-wrap">
                            <img src="{{ $logo }}" alt="{{ $businessName }}" class="visual-top-logo" onerror="this.onerror=null; this.src='{{ 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827' }}';">
                        </span>
                        <div class="visual-top-text">
                            <span class="visual-top-name">{{ $businessName }}</span>
                            <span class="visual-top-sub">Admin Portal</span>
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

                    <span class="visual-badge">Smart Institute ERP</span>
                    <h2 class="visual-title">Manage your entire institute from one secure dashboard.</h2>
                    <p class="visual-text">
                        Track admissions, staff, fees, classes, students and daily operations with a modern management system.
                    </p>

                    <div class="feature-list">
                        <span class="feature-pill">Student Management</span>
                        <span class="feature-pill">Fee Management</span>
                        <span class="feature-pill">Staff Access</span>
                        <span class="feature-pill">Class Booking</span>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="toast" id="toastMessage"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loginForm = document.getElementById('adminLoginForm');
            const loginButton = document.getElementById('btn__login');
            const loginButtonText = document.getElementById('loginButtonText');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            const toast = document.getElementById('toastMessage');
            const token = document.getElementById('_token')?.value || '{{ csrf_token() }}';

            function showToast(message, type = '') {
                toast.textContent = message;
                toast.className = 'toast show ' + type;

                window.clearTimeout(window.loginToastTimer);

                window.loginToastTimer = window.setTimeout(function () {
                    toast.className = 'toast';
                }, 3500);
            }

            function setLoginLoading(isLoading) {
                loginButton.disabled = isLoading;
                loginButtonText.textContent = isLoading
                    ? 'Signing in...'
                    : 'Login to Dashboard';
            }

            passwordToggle?.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';

                passwordToggle.setAttribute(
                    'aria-label',
                    isPassword ? 'Hide password' : 'Show password'
                );
            });

            loginForm?.addEventListener('submit', async function (event) {
                event.preventDefault();

                const email = emailInput.value.trim();
                const password = passwordInput.value;

                if (!email) {
                    showToast('Email address is required.', 'error');
                    emailInput.focus();
                    return;
                }

                if (!password) {
                    showToast('Password is required.', 'error');
                    passwordInput.focus();
                    return;
                }

                setLoginLoading(true);

                const formData = new FormData();
                formData.append('_token', token);
                formData.append('email', email);
                formData.append('password', password);

                try {
                    const response = await fetch('{{ route('admin_login') }}', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const responseText = await response.text();

                    let data = {};

                    try {
                        data = responseText ? JSON.parse(responseText) : {};
                    } catch (parseError) {
                        data = responseText;
                    }

                    const isSuccess =
                        data === 1 ||
                        data === '1' ||
                        data?.success === 1 ||
                        data?.success === '1' ||
                        data?.data === 1 ||
                        data?.data === '1';

                    if (isSuccess) {
                        showToast('Login successful. Redirecting...', 'success');

                        window.setTimeout(function () {
                            window.location.href = '{{ url('/admin') }}';
                        }, 500);

                        return;
                    }

                    let errorMessage = 'Invalid email or password.';

                    if (typeof data === 'object' && data !== null) {
                        errorMessage = data.message || data.error || errorMessage;
                    }

                    showToast(errorMessage, 'error');
                } catch (error) {
                    console.error('Admin login error:', error);
                    showToast('Unable to login. Please try again.', 'error');
                } finally {
                    setLoginLoading(false);
                }
            });

            const source = document.getElementById('source')?.value || '';
            const queryString = source.includes('?') ? source.split('?')[1] : '';

            if (!localStorage.getItem('utm_session')) {
                const randomNumber = Math.floor(10000 + Math.random() * 90000);
                localStorage.setItem('utm_session', queryString + randomNumber);
            }
        });
    </script>
</body>
</html>
