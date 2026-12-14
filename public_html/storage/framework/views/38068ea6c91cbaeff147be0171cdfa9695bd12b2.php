<?php
/*
|--------------------------------------------------------------------------
| Modern Institute Master Layout
|--------------------------------------------------------------------------
| Uses the first affiliate account. Fully responsive & modernized UI.
*/

try {
    $sitesettings = DB::table('app_program_affiliate_account')
        ->orderBy('id', 'asc')
        ->first();

    $affiliateId  = $sitesettings->id ?? 0;
    $businessName = 'VCEC';
    $logo         = 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827';
    $contact      = !empty($sitesettings->contact) ? $sitesettings->contact : '9876543210';
    $email        = !empty($sitesettings->email) ? $sitesettings->email : 'info@vcec.co.in';
    $address      = !empty($sitesettings->business_address) ? $sitesettings->business_address : 'VCEC Campus, Main City Center';

    $socialmedia = DB::table('app_program_affiliate_sitesettings')
        ->where('affiliate_id', $affiliateId)
        ->first();

    $noticeDetails = DB::table('app_program_noticeboard')
        ->where('affiliate_id', $affiliateId)
        ->where('expiry_date', '>=', now()->format('Y-m-d'))
        ->orderByDesc('id')
        ->get();
} catch (\Exception $e) {
    $sitesettings  = null;
    $affiliateId   = 0;
    $businessName  = 'VCEC';
    $logo          = 'https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827';
    $contact       = '9876543210';
    $email         = 'info@vcec.co.in';
    $address       = 'VCEC Campus, Main City Center';
    $socialmedia   = null;
    $noticeDetails = collect();
}

$primaryColor = $socialmedia->color ?? '#3b1d28';
$phoneDigits  = preg_replace('/\D+/', '', $contact);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $__env->yieldContent('title', 'VCEC | Vidhyarthi Career Education Center'); ?></title>

    <meta name="title" content="VCEC | Vidhyarthi Career Education Center">
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Welcome to VCEC - Vidhyarthi Career Education Center. Comprehensive coaching for academic and career excellence.'); ?>">
    <meta name="robots" content="<?php echo $__env->yieldContent('robots', 'index,follow'); ?>">
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonical', url()->current()); ?>">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', 'VCEC | Vidhyarthi Career Education Center'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('description', 'Welcome to VCEC - Vidhyarthi Career Education Center. Comprehensive coaching for academic and career excellence.'); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:image" content="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">

    <link rel="icon" type="image/jpeg" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link rel="shortcut icon" type="image/jpeg" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">
    <link rel="apple-touch-icon" href="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: <?php echo e($primaryColor); ?>;
            --primary-dark: color-mix(in srgb, var(--primary) 80%, #000000);
            --primary-soft: color-mix(in srgb, var(--primary) 8%, #ffffff);
            --primary-border: color-mix(in srgb, var(--primary) 22%, transparent);
            --heading: #0f172a;
            --text: #334155;
            --muted: #64748b;
            --border: #e2e8f0;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --footer: #090e17;
            --success: #10b981;
            --danger: #ef4444;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 20px;
            --radius-pill: 9999px;
            --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.05);
            --shadow-sm: 0 4px 16px rgba(15, 23, 42, 0.05);
            --shadow-md: 0 12px 36px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 25px 60px rgba(15, 23, 42, 0.15);
            --content-width: 1320px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text);
            background: #ffffff;
            font-family: "Plus Jakarta Sans", ui-sans-serif, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 15px;
            font-weight: 400;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        body.modal-open {
            overflow: hidden;
        }

        h1, h2, h3, h4, h5, h6, p, ul, ol {
            margin: 0;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--heading);
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.02em;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        button, input, textarea, select {
            font: inherit;
        }

        .site-container {
            width: min(calc(100% - 48px), var(--content-width));
            margin-inline: auto;
        }

        /* Notice Ticker */
        .notice-bar {
            overflow: hidden;
            color: #ffffff;
            background: var(--heading);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .notice-track {
            display: flex;
            width: max-content;
            min-width: 100%;
            gap: 40px;
            padding: 8px 0;
            white-space: nowrap;
            animation: noticeMove 32s linear infinite;
        }

        .notice-bar:hover .notice-track {
            animation-play-state: paused;
        }

        .notice-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .notice-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.2);
        }

        @keyframes  noticeMove {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        /* Modern Header */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            transition: all 0.2s ease;
        }

        .navbar {
            min-height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .brand-logo-shell,
        .brand-fallback {
            width: 58px;
            height: 58px;
            flex: 0 0 58px;
            border-radius: var(--radius-md);
        }

        .brand-logo-shell {
            display: grid;
            place-items: center;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-fallback {
            display: grid;
            place-items: center;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            font-size: 22px;
            font-weight: 700;
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-name {
            display: block;
            max-width: 220px;
            overflow: hidden;
            color: var(--heading);
            font-size: 17px;
            font-weight: 800;
            line-height: 1.2;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .brand-tagline {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        /* Nav Menu */
        .nav-menu {
            margin-left: auto;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
        }

        .nav-link,
        .nav-dropdown-button {
            min-height: 40px;
            padding: 0 14px;
            border: 0;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #475569;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            line-height: 1;
            transition: all 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active,
        .nav-dropdown-button:hover,
        .nav-dropdown.open .nav-dropdown-button {
            color: var(--primary);
            background: var(--primary-soft);
        }

        .nav-dropdown {
            position: relative;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 200px;
            padding: 6px;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            background: #ffffff;
            box-shadow: var(--shadow-md);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px);
            transition: all 0.2s ease;
        }

        .nav-dropdown.open .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            border-radius: var(--radius-sm);
            color: #334155;
            font-size: 13.5px;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .dropdown-menu a:hover {
            color: var(--primary);
            background: var(--primary-soft);
        }

        /* Action Buttons */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 0 0 auto;
        }

        .header-apply-btn {
            min-height: 44px;
            padding: 0 22px;
            border: 0;
            border-radius: var(--radius-md);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #ffffff;
            background: var(--primary);
            box-shadow: 0 4px 14px var(--primary-border);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.01em;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .header-apply-btn:hover {
            color: #ffffff;
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px var(--primary-border);
        }

        .header-apply-btn svg {
            transition: transform 0.2s ease;
        }

        .header-apply-btn:hover svg {
            transform: translateX(2px);
        }

        .mobile-apply-item {
            display: none;
        }

        .mobile-toggle {
            width: 42px;
            height: 42px;
            margin-left: auto;
            display: none;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: #ffffff;
            cursor: pointer;
            color: var(--heading);
        }

        .mobile-toggle svg {
            width: 20px;
            height: 20px;
        }

        .page-content {
            min-height: 60vh;
        }

        .btn {
            min-height: 44px;
            padding: 0 18px;
            border: 0;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #ffffff;
            background: var(--primary);
            box-shadow: 0 4px 12px var(--primary-border);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            color: var(--heading);
            border: 1px solid var(--border);
            background: #ffffff;
        }

        .btn-secondary:hover {
            background: var(--surface-soft);
        }

        /* Footer */
        .site-footer {
            margin-top: 80px;
            color: #94a3b8;
            background: var(--footer);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .footer-main {
            padding: 68px 0 44px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr 1.1fr 0.9fr;
            align-items: start;
            gap: 48px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
        }

        .footer-brand .brand-logo-shell,
        .footer-brand .brand-fallback {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-brand .brand-name {
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            white-space: normal;
        }

        .footer-brand .brand-tagline {
            color: #64748b;
        }

        .footer-description {
            max-width: 360px;
            color: #94a3b8;
            font-size: 13.5px;
            line-height: 1.7;
        }

        .footer-title {
            position: relative;
            margin-bottom: 20px;
            padding-bottom: 10px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .footer-title::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 28px;
            height: 2px;
            border-radius: 99px;
            background: var(--primary);
        }

        .footer-links {
            padding: 0;
            display: grid;
            gap: 10px;
            list-style: none;
        }

        .footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            font-size: 13.5px;
            transition: all 0.2s ease;
        }

        .footer-links a:hover {
            color: #ffffff;
            transform: translateX(3px);
        }

        .footer-contact {
            display: grid;
            gap: 12px;
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: #94a3b8;
            font-size: 13.5px;
            line-height: 1.5;
            transition: color 0.2s ease;
        }

        .footer-contact-item:hover {
            color: #ffffff;
        }

        .footer-contact-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 2px;
            color: var(--primary);
        }

        .footer-social {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .footer-social a {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-sm);
            color: #ffffff;
            background: rgba(255, 255, 255, 0.04);
            font-size: 13px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .footer-social a:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            background: var(--primary);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            background: rgba(0, 0, 0, 0.2);
        }

        .footer-bottom-inner {
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #64748b;
            font-size: 12.5px;
        }

        .footer-bottom-inner a {
            color: #94a3b8;
            font-weight: 500;
        }

        .footer-bottom-inner a:hover {
            color: #ffffff;
        }

        /* Floating Actions */
        .floating-actions {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 850;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .floating-button {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 50%;
            color: #ffffff;
            background: var(--heading);
            box-shadow: var(--shadow-md);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .floating-button:hover {
            transform: scale(1.06);
        }

        .floating-button.whatsapp {
            background: #25d366;
        }

        .floating-button svg {
            width: 22px;
            height: 22px;
        }

        /* Enquiry Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1300;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
        }

        .modal-backdrop.show {
            display: flex;
        }

        .modal-card {
            width: min(100%, 580px);
            max-height: calc(100vh - 40px);
            overflow: auto;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            background: #ffffff;
            box-shadow: var(--shadow-lg);
            animation: modalIn 0.2s ease;
        }

        @keyframes  modalIn {
            from { opacity: 0; transform: translateY(12px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .modal-header {
            padding: 24px 28px 18px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid var(--border);
        }

        .modal-kicker {
            display: block;
            margin-bottom: 4px;
            color: var(--primary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .modal-title {
            color: var(--heading);
            font-size: 21px;
            font-weight: 800;
        }

        .modal-close {
            width: 34px;
            height: 34px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: #ffffff;
            cursor: pointer;
            color: var(--muted);
            font-size: 20px;
            display: grid;
            place-items: center;
            transition: all 0.15s ease;
        }

        .modal-close:hover {
            color: var(--heading);
            background: var(--surface-soft);
        }

        .modal-body {
            padding: 24px 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-field.full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            outline: none;
            color: var(--heading);
            background: #ffffff;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .form-actions {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .toast {
            position: fixed;
            left: 50%;
            bottom: 28px;
            z-index: 1500;
            width: min(calc(100% - 32px), 400px);
            padding: 12px 18px;
            border-radius: var(--radius-md);
            color: #ffffff;
            background: var(--heading);
            box-shadow: var(--shadow-lg);
            opacity: 0;
            visibility: hidden;
            transform: translate(-50%, 10px);
            text-align: center;
            font-size: 13.5px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .toast.show {
            opacity: 1;
            visibility: visible;
            transform: translate(-50%, 0);
        }

        .toast.success { background: var(--success); }
        .toast.error { background: var(--danger); }

        /* Responsive Breakpoints */
        @media (max-width: 1080px) {
            .navbar {
                min-height: 72px;
            }

            .mobile-toggle {
                display: grid;
            }

            .header-actions {
                margin-left: auto;
            }

            .nav-menu {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                display: none;
                padding: 16px 24px 20px;
                border-bottom: 1px solid var(--border);
                background: #ffffff;
                box-shadow: var(--shadow-md);
                flex-direction: column;
                align-items: stretch;
                gap: 4px;
            }

            .nav-menu.open {
                display: flex;
            }

            .mobile-apply-item {
                display: block;
                margin-top: 8px;
            }

            .mobile-apply-item .header-apply-btn {
                width: 100%;
            }

            .nav-link,
            .nav-dropdown-button {
                width: 100%;
                min-height: 44px;
                padding: 0 12px;
                justify-content: space-between;
            }

            .dropdown-menu {
                position: static;
                width: 100%;
                margin-top: 4px;
                display: none;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                background: var(--surface-soft);
            }

            .nav-dropdown.open .dropdown-menu {
                display: block;
            }

            .footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 36px 28px;
            }
        }

        @media (max-width: 640px) {
            .site-container {
                width: min(calc(100% - 32px), var(--content-width));
            }

            .header-actions {
                display: none;
            }

            .footer-main {
                padding: 48px 0 32px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .footer-bottom-inner {
                padding: 16px 0;
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .modal-header,
            .modal-body {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<?php if($noticeDetails->count() > 0): ?>
    <div class="notice-bar">
        <div class="notice-track">
            <?php $__currentLoopData = $noticeDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="notice-item">
                    <span class="notice-dot"></span>
                    <span><?php echo e($notice->notice); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php $__currentLoopData = $noticeDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="notice-item" aria-hidden="true">
                    <span class="notice-dot"></span>
                    <span><?php echo e($notice->notice); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>

<header class="site-header">
    <div class="site-container navbar">
        <a class="brand" href="<?php echo e(url('/')); ?>" style="display: flex; align-items: center; gap: 12px; text-decoration: none;">
            <span class="brand-logo-shell" style="width: 56px; height: 56px; display: inline-flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 8px; flex-shrink: 0;">
                <img class="brand-logo" src="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827" alt="VCEC Logo" style="width: 100%; height: 100%; object-fit: contain;">
            </span>
            <span class="brand-copy">
                <span class="brand-name" style="font-size: 22px; font-weight: 800; color: #1a1a1a; line-height: 1.1; letter-spacing: -0.5px;">VCEC</span>
                <span class="brand-tagline" style="font-size: 11px; font-weight: 600; color: #666; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-top: 3px;">Computer Education Center</span>
            </span>
        </a>

        <ul class="nav-menu" id="navMenu">
            <li><a class="nav-link" href="<?php echo e(url('/')); ?>">Home</a></li>
            <li><a class="nav-link" href="<?php echo e(url('course')); ?>">Courses</a></li>
            <li><a class="nav-link <?php echo e(request()->is('our-results') ? 'active' : ''); ?>" href="<?php echo e(url('our-results')); ?>">Our Results</a></li>
            <li><a class="nav-link" href="<?php echo e(url('about-us')); ?>">About</a></li>
            <li><a class="nav-link" href="<?php echo e(url('blog')); ?>">Blog</a></li>
            <li><a class="nav-link" href="<?php echo e(url('gallery')); ?>">Gallery</a></li>
            <li><a class="nav-link" href="<?php echo e(url('contact')); ?>">Contact</a></li>
            <li><a class="nav-link" href="<?php echo e(url('faq')); ?>">FAQ</a></li>
            <li><a class="nav-link" href="<?php echo e(url('verify-certificate')); ?>">Verification</a></li>

            <li class="nav-dropdown" id="loginDropdown">
                <button class="nav-dropdown-button" type="button" id="loginDropdownButton" aria-expanded="false">
                    <span>Login</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div class="dropdown-menu">
                    <a href="<?php echo e(url('admin/login')); ?>" target="_blank" rel="noopener">Admin Login</a>
                    <a href="<?php echo e(url('staff/login')); ?>" target="_blank" rel="noopener">Staff Login</a>
                    <a href="<?php echo e(url('student/login')); ?>" target="_blank" rel="noopener">Student Login</a>
                </div>
            </li>

            <li class="mobile-apply-item">
                <button type="button" class="header-apply-btn" data-open-enquiry>
                    <span>Enquiry Now</span>
                </button>
            </li>
        </ul>

        <div class="header-actions">
            <button type="button" class="header-apply-btn" data-open-enquiry>
                <span>Enquiry Now</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12H19" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M13 6L19 12L13 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <button class="mobile-toggle" id="mobileToggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="navMenu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</header>

<main class="page-content">
    <?php echo $__env->yieldContent('main-content'); ?>
</main>

<footer class="site-footer">
    <div class="footer-main">
        <div class="site-container footer-grid">
            <div class="footer-column">
                <div class="footer-brand" style="display: flex; align-items: center; gap: 14px; margin-bottom: 20px;">
                    <span class="brand-logo-shell" style="width: 54px; height: 54px; display: inline-flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 8px; background: #ffffff; padding: 2px; flex-shrink: 0;">
                        <img class="brand-logo" src="https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827" alt="VCEC Logo" style="width: 100%; height: 100%; object-fit: contain;">
                    </span>
                    <span class="brand-copy">
                        <span class="brand-name" style="color: #ffffff; font-size: 22px; font-weight: 800;">VCEC</span>
                        <span class="brand-tagline" style="color: rgba(255,255,255,0.7); font-size: 11px; display: block; text-transform: uppercase; letter-spacing: 0.5px;">ISO Certified Computer Training Institute</span>
                    </span>
                </div>

                <p class="footer-description">
                    Vidhyarthi Career Education Center (VCEC) empowers students with professional IT skills, job-oriented diplomas in ADCA, DCA, Tally Prime, Full Stack Web Development, and recognized certifications.
                </p>
            </div>

            <div class="footer-column">
                <h3 class="footer-title">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
                    <li><a href="<?php echo e(url('course')); ?>">Courses</a></li>
                    <li><a href="<?php echo e(url('our-results')); ?>">Our Results</a></li>
                    <li><a href="<?php echo e(url('about-us')); ?>">About Us</a></li>
                    <li><a href="<?php echo e(url('blog')); ?>">Blog</a></li>
                    <li><a href="<?php echo e(url('contact')); ?>">Contact</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h3 class="footer-title">Contact Us</h3>
                <div class="footer-contact">
                    <?php if(!empty($address)): ?>
                        <div class="footer-contact-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            <span><?php echo e($address); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if(!empty($contact)): ?>
                        <a class="footer-contact-item" href="tel:+91<?php echo e($phoneDigits); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72"/>
                            </svg>
                            <span>+91 <?php echo e($contact); ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if(!empty($email)): ?>
                        <a class="footer-contact-item" href="mailto:<?php echo e($email); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16v16H4z"/>
                                <path d="m4 6 8 7 8-7"/>
                            </svg>
                            <span><?php echo e($email); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="footer-column">
                <h3 class="footer-title">Connect</h3>
                <div class="footer-social">
                    <a href="<?php echo e(!empty($socialmedia->facebook_link) ? $socialmedia->facebook_link : 'https://facebook.com'); ?>" target="_blank" rel="noopener" aria-label="Facebook">f</a>
                    <a href="<?php echo e(!empty($socialmedia->instagram_link ?? $socialmedia->insta_link ?? null) ? ($socialmedia->instagram_link ?? $socialmedia->insta_link) : 'https://instagram.com'); ?>" target="_blank" rel="noopener" aria-label="Instagram">◎</a>
                    <a href="<?php echo e(!empty($socialmedia->youtube_link) ? $socialmedia->youtube_link : 'https://youtube.com'); ?>" target="_blank" rel="noopener" aria-label="YouTube">▶</a>
                    <a href="<?php echo e(!empty($socialmedia->linkedin_link) ? $socialmedia->linkedin_link : 'https://linkedin.com'); ?>" target="_blank" rel="noopener" aria-label="LinkedIn">in</a>
                    <a href="<?php echo e(!empty($socialmedia->telegram_link) ? $socialmedia->telegram_link : 'https://t.me'); ?>" target="_blank" rel="noopener" aria-label="Telegram">➤</a>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="site-container footer-bottom-inner">
            <span>© <?php echo e(date('Y')); ?> VCEC (Vidhyarthi Career Education Center). All rights reserved.</span>
            <span>Powered by <a href="https://partner.digitalclassworld.com/admin/login" target="_blank" rel="noopener">Digital Class</a></span>
        </div>
    </div>
</footer>

<div class="floating-actions">
    <?php if(!empty($contact)): ?>
        <a class="floating-button whatsapp"
           href="https://api.whatsapp.com/send?phone=91<?php echo e($phoneDigits); ?>"
           target="_blank"
           rel="noopener"
           aria-label="Chat on WhatsApp">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M20.5 3.5A11.8 11.8 0 0 0 12.1 0C5.5 0 .2 5.3.2 11.9c0 2.1.6 4.2 1.6 6L0 24l6.3-1.7a12 12 0 0 0 5.7 1.5h.1c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.2-3.5-8.4zM12.1 21.8h-.1a9.9 9.9 0 0 1-5.1-1.4l-.4-.2-3.7 1 1-3.6-.2-.4a9.8 9.8 0 1 1 8.5 4.6zm5.4-7.4c-.3-.2-1.7-.9-2-.9-.3-.1-.5-.2-.7.2s-.8.9-1 1.1c-.2.2-.4.2-.7.1a8 8 0 0 1-2.4-1.5 9 9 0 0 1-1.7-2.1c-.2-.3 0-.5.1-.6l.5-.6c.2-.2.2-.4.3-.6.1-.2 0-.5 0-.6-.1-.2-.7-1.7-1-2.3-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.6c.2.2 2.4 3.7 5.9 5.2.8.4 1.5.6 2 .7.8.3 1.6.2 2.2.1.7-.1 1.7-.7 1.9-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.4z"/>
            </svg>
        </a>
    <?php endif; ?>

    <button class="floating-button" type="button" id="scrollTopButton" aria-label="Scroll to top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="m18 15-6-6-6 6"/>
        </svg>
    </button>
</div>

<div class="modal-backdrop" id="enquiryModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="enquiryTitle">
        <div class="modal-header">
            <div>
                <span class="modal-kicker">Get In Touch</span>
                <h2 class="modal-title" id="enquiryTitle">Enquiry Now</h2>
            </div>

            <button type="button" class="modal-close" id="enquiryClose" aria-label="Close">✕</button>
        </div>

        <div class="modal-body">
            <form id="enquiryForm" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="source" value="Website">
                <input type="hidden" name="affiliate_id" value="<?php echo e($affiliateId); ?>">

                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label" for="enquiryName">Full Name</label>
                        <input class="form-control" id="enquiryName" type="text" name="name" required placeholder="John Doe">
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="enquiryEmail">Email Address</label>
                        <input class="form-control" id="enquiryEmail" type="email" name="email" required placeholder="name@example.com">
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="enquiryPhone">Phone Number</label>
                        <input class="form-control" id="enquiryPhone" type="tel" name="phone" required pattern="[0-9]{10}" minlength="10" maxlength="10" inputmode="numeric" autocomplete="tel" placeholder="10-digit number">
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="enquirySubject">Course / Interested In</label>
                        <input class="form-control" id="enquirySubject" type="text" name="subject" required placeholder="e.g. JEE, NEET, Foundation">
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="enquiryMessage">Message (Optional)</label>
                        <textarea class="form-control" id="enquiryMessage" name="message" placeholder="Ask your question or specify batch requirement..."></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="enquiryCancel">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="enquirySubmit">Send Enquiry</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="toast" id="toastMessage"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const navMenu = document.getElementById('navMenu');
    const mobileToggle = document.getElementById('mobileToggle');
    const loginDropdown = document.getElementById('loginDropdown');
    const loginDropdownButton = document.getElementById('loginDropdownButton');
    const enquiryModal = document.getElementById('enquiryModal');
    const enquiryForm = document.getElementById('enquiryForm');
    const enquirySubmit = document.getElementById('enquirySubmit');
    const toastMessage = document.getElementById('toastMessage');
    const scrollTopButton = document.getElementById('scrollTopButton');

    function showToast(message, type) {
        toastMessage.textContent = message;
        toastMessage.className = 'toast show ' + (type || '');

        window.clearTimeout(window.toastTimer);
        window.toastTimer = window.setTimeout(function () {
            toastMessage.className = 'toast';
        }, 3500);
    }

    function openEnquiry() {
        if (!enquiryModal) return;
        enquiryModal.classList.add('show');
        enquiryModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        window.setTimeout(function () {
            document.getElementById('enquiryName')?.focus();
        }, 100);
    }

    function closeEnquiry() {
        if (!enquiryModal) return;
        enquiryModal.classList.remove('show');
        enquiryModal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    }

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function () {
            const isOpen = navMenu.classList.toggle('open');
            mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    if (loginDropdownButton && loginDropdown) {
        loginDropdownButton.addEventListener('click', function (event) {
            event.stopPropagation();
            const isOpen = loginDropdown.classList.toggle('open');
            loginDropdownButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    document.querySelectorAll('[data-open-enquiry]').forEach(function (button) {
        button.addEventListener('click', openEnquiry);
    });

    document.getElementById('enquiryClose')?.addEventListener('click', closeEnquiry);
    document.getElementById('enquiryCancel')?.addEventListener('click', closeEnquiry);

    enquiryModal?.addEventListener('click', function (event) {
        if (event.target === enquiryModal) closeEnquiry();
    });

    document.addEventListener('click', function (event) {
        if (loginDropdown && !loginDropdown.contains(event.target)) {
            loginDropdown.classList.remove('open');
            loginDropdownButton?.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeEnquiry();
            loginDropdown?.classList.remove('open');
            loginDropdownButton?.setAttribute('aria-expanded', 'false');
            navMenu?.classList.remove('open');
            mobileToggle?.setAttribute('aria-expanded', 'false');
        }
    });

    document.querySelectorAll('.nav-link').forEach(function (link) {
        const currentUrl = window.location.href.replace(/\/$/, '');
        const linkUrl = link.href.replace(/\/$/, '');

        if (currentUrl === linkUrl) link.classList.add('active');

        link.addEventListener('click', function () {
            navMenu?.classList.remove('open');
            mobileToggle?.setAttribute('aria-expanded', 'false');
        });
    });

    scrollTopButton?.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    enquiryForm?.addEventListener('submit', async function (event) {
        event.preventDefault();

        enquirySubmit.disabled = true;
        enquirySubmit.textContent = 'Sending...';

        try {
            const response = await fetch('<?php echo e(url('digitalclass/manage/sendnqury')); ?>', {
                method: 'POST',
                body: new FormData(enquiryForm),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) throw new Error('Submission failed');

            enquiryForm.reset();
            closeEnquiry();
            showToast('Thank you! Your enquiry has been received.', 'success');
        } catch (error) {
            showToast('Unable to submit enquiry. Please try again.', 'error');
        } finally {
            enquirySubmit.disabled = false;
            enquirySubmit.textContent = 'Send Enquiry';
        }
    });
});
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\meshw\Downloads\VCEC\public_html\resources\views/layouts/master.blade.php ENDPATH**/ ?>