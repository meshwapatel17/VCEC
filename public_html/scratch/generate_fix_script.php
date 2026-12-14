<?php
// Generator script to build self-contained public/fix_student_calendar.php

$viewContent = file_get_contents(__DIR__ . '/../resources/views/Admin/student/holiday_calendar.blade.php');
$viewBase64 = base64_encode($viewContent);

$routesBlock = <<<'PHP'
// Calendar & Events

Route::get('holiday/calendar', function () {
    if (Session::has('student_login') && !Session::has('login')) {
        return redirect('/student/holiday-calendar');
    }
    if (Session::has('teacher_login') && !Session::has('login')) {
        return redirect('/staff/holiday/calendar');
    }
    return view('Admin.holiday_calendar');
});

Route::get('calendar', function () {
    if (Session::has('student_login') && !Session::has('login')) {
        return redirect('/student/holiday-calendar');
    }
    if (Session::has('teacher_login') && !Session::has('login')) {
        return redirect('/staff/holiday/calendar');
    }
    return redirect('/holiday/calendar');
});

Route::get('admin/calendar', function () {
    if (Session::has('student_login') && !Session::has('login')) {
        return redirect('/student/holiday-calendar');
    }
    if (Session::has('teacher_login') && !Session::has('login')) {
        return redirect('/staff/holiday/calendar');
    }
    return redirect('/holiday/calendar');
});

// STAFF HOLIDAY CALENDAR
Route::get('staff/holiday/calendar', function () {
    if (Session::has('student_login') && !Session::has('teacher_login')) {
        return redirect('/student/holiday-calendar');
    }
    if (!Session::has('teacher_login')) {
        return redirect('/staff/login');
    }
    return view('Admin.teacher.holiday_calendar');
});

Route::get('staff/calendar', function () {
    if (Session::has('student_login') && !Session::has('teacher_login')) {
        return redirect('/student/holiday-calendar');
    }
    if (!Session::has('teacher_login')) {
        return redirect('/staff/login');
    }
    return redirect('/staff/holiday/calendar');
});

// STUDENT HOLIDAY CALENDAR (Supports student/holiday-calendar, student/holiday/calendar, student/holiday/calander, student/calendar, student/calander)
Route::get('student/holiday-calendar', function () {
    if (!Session::has('student_login')) {
        return redirect('/student/login');
    }
    return view('Admin.student.holiday_calendar');
});
Route::get('student/holiday/calendar', function () {
    if (!Session::has('student_login')) {
        return redirect('/student/login');
    }
    return view('Admin.student.holiday_calendar');
});
Route::get('student/holiday/calander', function () {
    if (!Session::has('student_login')) {
        return redirect('/student/login');
    }
    return view('Admin.student.holiday_calendar');
});
Route::get('student/calendar', function () {
    if (!Session::has('student_login')) {
        return redirect('/student/login');
    }
    return view('Admin.student.holiday_calendar');
});
Route::get('student/calander', function () {
    if (!Session::has('student_login')) {
        return redirect('/student/login');
    }
    return view('Admin.student.holiday_calendar');
});

Route::post('add_holidays', [AdminController::class, 'add_holidays']);
Route::post('delete_holiday', [AdminController::class, 'deleteholidays']);
Route::post('get-holidays', [AdminController::class, 'getholidays']);
Route::get('get-calendar-meta', [AdminController::class, 'getCalendarMeta']);
PHP;

$routesBase64 = base64_encode($routesBlock);

$fixScript = <<<PHP
<?php
/**
 * Standalone Student Holiday Calendar Fixer & Cache Cleaner
 * 
 * Upload to Hostinger public_html/ and open in browser:
 * https://ascentinstitute.co.in/fix_student_calendar.php
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

\$logs = [];

// Step 1: Locate Laravel root
\$laravelRoot = __DIR__;
if (!file_exists(\$laravelRoot . '/routes/web.php')) {
    if (file_exists(dirname(\$laravelRoot) . '/routes/web.php')) {
        \$laravelRoot = dirname(\$laravelRoot);
    }
}
\$logs[] = ['type' => 'info', 'msg' => "Detected Laravel root: <code>" . htmlspecialchars(\$laravelRoot) . "</code>"];

// Step 2: Write / Update Student Holiday Calendar View
\$studentViewDir = \$laravelRoot . '/resources/views/Admin/student';
if (!is_dir(\$studentViewDir)) {
    @mkdir(\$studentViewDir, 0755, true);
}
\$studentViewFile = \$studentViewDir . '/holiday_calendar.blade.php';
\$viewData = base64_decode('$viewBase64');

if (file_put_contents(\$studentViewFile, \$viewData) !== false) {
    \$logs[] = ['type' => 'success', 'msg' => "Updated view: <code>resources/views/Admin/student/holiday_calendar.blade.php</code> (" . strlen(\$viewData) . " bytes)"];
} else {
    \$logs[] = ['type' => 'error', 'msg' => "Failed to write <code>resources/views/Admin/student/holiday_calendar.blade.php</code>. Check folder permissions!"];
}

// Step 3: Update Route files (both routes/web.php and resources/routes/web.php)
\$routesReplacement = base64_decode('$routesBase64');

\$routeFiles = [
    \$laravelRoot . '/routes/web.php',
    \$laravelRoot . '/resources/routes/web.php'
];

foreach (\$routeFiles as \$rFile) {
    if (!file_exists(\$rFile)) {
        continue;
    }
    \$content = file_get_contents(\$rFile);
    
    // Check if Calendar & Events block exists
    if (strpos(\$content, '// Calendar & Events') !== false) {
        \$pattern = '/\/\/ Calendar & Events.*?(?=\/\/ Time Table|$)/s';
        if (preg_match(\$pattern, \$content)) {
            \$content = preg_replace(\$pattern, \$routesReplacement . "\n\n", \$content);
        } else {
            \$content .= "\n\n" . \$routesReplacement;
        }
    } elseif (strpos(\$content, 'holiday/calendar') !== false) {
        \$pattern = '/Route::get\([\'"]holiday\/calendar[\'"].*?Route::get\([\'"]get-calendar-meta[\'"][^;]*;/s';
        if (preg_match(\$pattern, \$content)) {
            \$content = preg_replace(\$pattern, \$routesReplacement, \$content);
        } else {
            \$content .= "\n\n" . \$routesReplacement;
        }
    } else {
        if (substr(trim(\$content), -2) === '?>') {
            \$content = substr(trim(\$content), 0, -2) . "\n\n" . \$routesReplacement . "\n?>";
        } else {
            \$content .= "\n\n" . \$routesReplacement;
        }
    }
    
    if (file_put_contents(\$rFile, \$content) !== false) {
        \$relPath = str_replace(\$laravelRoot . '/', '', \$rFile);
        \$logs[] = ['type' => 'success', 'msg' => "Updated routes in <code>" . htmlspecialchars(\$relPath) . "</code> (student/holiday-calendar and all spelling aliases mapped)."];
    } else {
        \$relPath = str_replace(\$laravelRoot . '/', '', \$rFile);
        \$logs[] = ['type' => 'error', 'msg' => "Could not write to <code>" . htmlspecialchars(\$relPath) . "</code>."];
    }
}

// Step 4: Robust Sidebar link update function for student layouts
function updateStudentSidebarLink(\$filePath, &\$logs, \$laravelRoot) {
    if (!file_exists(\$filePath)) {
        return;
    }
    \$relPath = str_replace(\$laravelRoot . '/', '', \$filePath);
    \$content = file_get_contents(\$filePath);
    \$original = \$content;

    \$replacementLi = '            <li class="menu-item {{ Request::is(\'student/holiday*\') || Request::is(\'student/calendar*\') || Request::is(\'student/calander*\') ? \'active\' : \'\' }}">' . "\n" .
                     '            <a href="{{url(\'student/holiday-calendar\')}}" class="menu-link">' . "\n" .
                     '                <img class="menu-icon" width="24" height="24" src="https://img.icons8.com/697a8d/24/calendar.png" alt="calendar"/>' . "\n" .
                     '                <div data-i18n="Layouts">Holiday Calendar</div>' . "\n" .
                     '            </a>' . "\n" .
                     '        </li>';

    // 1. Try to match any <li> containing calendar/calander and Holiday Calendar/Calendar
    \$pattern = '/<li[^>]*class="menu-item[^"]*"[^>]*>\s*<a[^>]*href="[^"]*(?:calendar|calander)[^"]*"[^>]*>.*?<\/a>\s*<\/li>/is';
    if (preg_match(\$pattern, \$content)) {
        \$content = preg_replace(\$pattern, \$replacementLi, \$content, 1);
    } elseif (strpos(\$content, 'Holiday Calendar') !== false) {
        // Fallback: match <li> around 'Holiday Calendar'
        \$pattern2 = '/<li[^>]*class="menu-item[^"]*"[^>]*>[\s\S]*?Holiday Calendar[\s\S]*?<\/li>/i';
        if (preg_match(\$pattern2, \$content)) {
            \$content = preg_replace(\$pattern2, \$replacementLi, \$content, 1);
        }
    } elseif (strpos(\$content, 'student/logout') !== false) {
        // Fallback: insert before logout
        \$logoutPattern = '/(<li[^>]*class="menu-item[^"]*"[^>]*>\s*<a[^>]*student\/logout)/i';
        \$content = preg_replace(\$logoutPattern, \$replacementLi . "\n" . '$1', \$content, 1);
    }

    if (\$content !== \$original) {
        file_put_contents(\$filePath, \$content);
        \$logs[] = ['type' => 'success', 'msg' => "Updated sidebar link in <code>" . htmlspecialchars(\$relPath) . "</code> to <code>student/holiday-calendar</code>."];
    } else {
        \$logs[] = ['type' => 'info', 'msg' => "Sidebar in <code>" . htmlspecialchars(\$relPath) . "</code> already up to date."];
    }
}

// Run sidebar updates on both student layouts
updateStudentSidebarLink(\$laravelRoot . '/resources/views/Admin/student/master.blade.php', \$logs, \$laravelRoot);
updateStudentSidebarLink(\$laravelRoot . '/resources/views/Admin/batches2.blade.php', \$logs, \$laravelRoot);

// Step 5: Update Teacher Master & Calendar safeguards so student sessions are never trapped
\$teacherMaster = \$laravelRoot . '/resources/views/Admin/teacher/master.blade.php';
if (file_exists(\$teacherMaster)) {
    \$tmContent = file_get_contents(\$teacherMaster);
    \$tmOriginal = \$tmContent;
    if (strpos(\$tmContent, "student/holiday-calendar") === false) {
        if (strpos(\$tmContent, "@elseif(Session::get('student_login'))") !== false) {
            \$tmContent = preg_replace('/@elseif\(Session::get\(\'student_login\'\)\)[\s\S]*?window\.location[^;]*;[\s\S]*?<\/script>/i', "@elseif(Session::get('student_login'))\n<script>window.location.href = \"{{ url('student/holiday-calendar') }}\";</script>", \$tmContent);
        } else {
            \$target = '@else' . "\n" . '<script>window.location.href = "{{ url(\'staff/login\') }}";</script>';
            \$replacement = "@elseif(Session::get('student_login'))\n<script>window.location.href = \"{{ url('student/holiday-calendar') }}\";</script>\n@else\n<script>window.location.href = \"{{ url('staff/login') }}\";</script>";
            \$tmContent = str_replace(\$target, \$replacement, \$tmContent);
        }
        if (\$tmContent !== \$tmOriginal) {
            file_put_contents(\$teacherMaster, \$tmContent);
            \$logs[] = ['type' => 'success', 'msg' => 'Updated student safeguard in <code>Admin/teacher/master.blade.php</code>.'];
        }
    }
}

\$teacherCal = \$laravelRoot . '/resources/views/Admin/teacher/holiday_calendar.blade.php';
if (file_exists(\$teacherCal)) {
    \$tcContent = file_get_contents(\$teacherCal);
    \$tcOriginal = \$tcContent;
    if (strpos(\$tcContent, "student/holiday-calendar") === false) {
        if (strpos(\$tcContent, "@elseif(Session::get('student_login'))") !== false) {
            \$tcContent = preg_replace('/@elseif\(Session::get\(\'student_login\'\)\)[\s\S]*?window\.location[^;]*;[\s\S]*?<\/script>/i', "@elseif(Session::get('student_login'))\n<script>\nwindow.location = \"{{ url('student/holiday-calendar') }}\";\n</script>", \$tcContent);
        } else {
            \$target = '@else' . "\n" . '<script>' . "\n" . 'window.location = "{{ url(\'staff/login\') }}";' . "\n" . '</script>';
            \$replacement = "@elseif(Session::get('student_login'))\n<script>\nwindow.location = \"{{ url('student/holiday-calendar') }}\";\n</script>\n" . \$target;
            \$tcContent = str_replace(\$target, \$replacement, \$tcContent);
        }
        if (\$tcContent !== \$tcOriginal) {
            file_put_contents(\$teacherCal, \$tcContent);
            \$logs[] = ['type' => 'success', 'msg' => 'Updated student safeguard in <code>Admin/teacher/holiday_calendar.blade.php</code>.'];
        }
    }
}

// Step 6: Thorough Cache Cleanup (direct file deletion)
\$cacheFilesDeleted = 0;
\$bootstrapCache = \$laravelRoot . '/bootstrap/cache';
if (is_dir(\$bootstrapCache)) {
    foreach (['routes-v7.php', 'config.php', 'services.php', 'packages.php'] as \$f) {
        \$target = \$bootstrapCache . '/' . \$f;
        if (file_exists(\$target)) {
            @unlink(\$target);
            \$cacheFilesDeleted++;
        }
    }
}

\$viewsCache = \$laravelRoot . '/storage/framework/views';
if (is_dir(\$viewsCache)) {
    \$viewFiles = glob(\$viewsCache . '/*.php');
    if (\$viewFiles) {
        foreach (\$viewFiles as \$vf) {
            @unlink(\$vf);
            \$cacheFilesDeleted++;
        }
    }
}

\$logs[] = ['type' => 'success', 'msg' => "Purged \$cacheFilesDeleted cached route & compiled view files. Server will recompile all fresh routes and views immediately."];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Holiday Calendar Fix</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --success: #16a34a;
            --success-bg: #dcfce7;
            --warning: #d97706;
            --warning-bg: #fef3c7;
            --error: #dc2626;
            --error-bg: #fee2e2;
            --info: #0284c7;
            --info-bg: #e0f2fe;
            --text: #1e293b;
            --bg: #f8fafc;
        }
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            width: 100%;
            max-width: 720px;
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
        }
        .header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f1f5f9;
        }
        .icon-badge {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }
        h1 { margin: 0; font-size: 22px; color: #0f172a; }
        p.subtitle { margin: 4px 0 0; color: #64748b; font-size: 14px; }
        .log-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }
        .log-success { background: var(--success-bg); color: #14532d; border: 1px solid #bbf7d0; }
        .log-warning { background: var(--warning-bg); color: #78350f; border: 1px solid #fde68a; }
        .log-error { background: var(--error-bg); color: #7f1d1d; border: 1px solid #fecaca; }
        .log-info { background: var(--info-bg); color: #0c4a6e; border: 1px solid #bae6fd; }
        code {
            background: rgba(0,0,0,0.06);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 13px;
            font-family: SFMono-Regular, Consolas, Monaco, monospace;
        }
        .actions {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 2px solid #f1f5f9;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: #f1f5f9; color: #334155; }
        .btn-outline:hover { background: #e2e8f0; }
        .security-note {
            margin-top: 20px;
            font-size: 13px;
            color: #dc2626;
            background: #fef2f2;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon-badge">📅</div>
            <div>
                <h1>Student Holiday Calendar Fix Applied</h1>
                <p class="subtitle">Sidebar links updated, aliases registered, and cache purged</p>
            </div>
        </div>

        <div class="logs">
            <?php foreach (\$logs as \$log): ?>
                <div class="log-item log-<?= \$log['type'] ?>">
                    <span><?= \$log['type'] === 'success' ? '✅' : (\$log['type'] === 'warning' ? '⚠️' : (\$log['type'] === 'error' ? '❌' : 'ℹ️')) ?></span>
                    <div><?= \$log['msg'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="security-note">
            ⚠️ <b>Security Notice:</b> Please delete <code>fix_student_calendar.php</code> from Hostinger File Manager after verifying.
        </div>

        <div class="actions">
            <a href="/student/holiday-calendar" class="btn btn-primary" target="_blank">
                🚀 Open Student Holiday Calendar
            </a>
            <a href="/student/dashboard" class="btn btn-outline" target="_blank">
                Student Dashboard
            </a>
        </div>
    </div>
</body>
</html>
PHP;

file_put_contents(__DIR__ . '/../public/fix_student_calendar.php', $fixScript);
echo "Generated public/fix_student_calendar.php (" . strlen($fixScript) . " bytes)\n";
