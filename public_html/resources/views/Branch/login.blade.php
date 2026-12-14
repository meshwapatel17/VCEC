<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Login | VCEC - Vinayak Computer Education Center</title>
    <link rel="icon" type="image/jpeg" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <style>
        :root {
            --primary: #3b1d28;
            --primary-dark: #241118;
            --primary-accent: #f23c33;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 440px;
            padding: 40px 36px;
            border: 1px solid rgba(0,0,0,0.06);
        }
        .brand-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-logo {
            width: 72px;
            height: 72px;
            border-radius: 12px;
            object-fit: contain;
            margin-bottom: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.1);
        }
        .brand-title {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 4px;
        }
        .brand-badge {
            display: inline-block;
            background: rgba(59, 29, 40, 0.08);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .form-control {
            height: 48px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-size: 14px;
            padding: 10px 16px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 29, 40, 0.15);
        }
        .btn-primary-custom {
            background: var(--primary);
            border: none;
            color: #ffffff;
            height: 48px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
            width: 100%;
            transition: all 0.2s;
        }
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(59, 29, 40, 0.25);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-header">
        <img class="brand-logo" src="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827" alt="VCEC Logo">
        <h4 class="brand-title">VCEC Computer Institute</h4>
        <div class="brand-badge"><i class="bx bx-buildings me-1"></i> Branch Portal Login</div>
        <p class="text-muted small mt-2 mb-0">Sign in with your branch credentials to access your isolated branch dashboard.</p>
    </div>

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

    <form action="{{ url('branch/login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold small text-secondary">Branch Login Email</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                    <i class="bx bx-envelope text-muted"></i>
                </span>
                <input type="email" name="email" class="form-control border-start-0" placeholder="branch@vcec.co.in" value="{{ old('email') }}" required autofocus style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold small text-secondary">Branch Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                    <i class="bx bx-lock-alt text-muted"></i>
                </span>
                <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required style="border-radius: 0 10px 10px 0;">
            </div>
        </div>

        <button type="submit" class="btn btn-primary-custom mb-3">
            <i class="bx bx-log-in me-1"></i> Sign In to Branch Portal
        </button>

        <div class="text-center mt-3 pt-3 border-top">
            <a href="{{ url('/') }}" class="text-decoration-none small text-muted me-3">
                <i class="bx bx-home me-1"></i> Main Website
            </a>
            <span class="text-muted">•</span>
            <a href="{{ url('admin/login') }}" class="text-decoration-none small text-muted ms-3">
                <i class="bx bx-shield-quarter me-1"></i> Head Admin Login
            </a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
