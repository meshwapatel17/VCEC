<?php
$zipFile = 'public/hostinger_update.zip';

$filesToInclude = [
    // Views
    'resources/views/Admin/layouts/testmaster.blade.php',
    'resources/views/Admin/managehome.blade.php',
    'resources/views/Admin/teacher/managehome.blade.php',
    'resources/views/welcome.blade.php',
    'resources/views/Admin/login.blade.php',
    'resources/views/Admin/teacher/login.blade.php',
    'resources/views/Admin/student/login.blade.php',
    'resources/views/Admin/student/master.blade.php',
    'resources/views/Admin/student/holiday_calendar.blade.php',
    'resources/views/Admin/batches2.blade.php',
    'resources/views/Admin/teacher/master.blade.php',
    'resources/views/Admin/teacher/holiday_calendar.blade.php',
    'resources/views/Admin/holiday_calendar.blade.php',
    'resources/routes/web.php',
    'routes/web.php',
    'public/fix_student_calendar.php',

    // Controllers
    'app/Http/Controllers/AdminController.php',
    'app/Http/Controllers/AppController.php',

    // Public scripts & assets
    'public/fix_live_images.php',
    'public/add_header_image_columns.php',
    'public/assets/images/starterimage.jpeg',
    'public/assets/images/staff_login_teacher.png',
    'public/assets/images/student_login_teacher.png',
    'public/assets/images/staff_login_bg_image.jpg',
    'public/assets/images/student_login_bg_image.jpg',

    // Migration
    'database/migrations/2026_10_01_000001_add_image_slots_to_app_program_affiliate_manage_home.php',
];

$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Cannot open <$zipFile>\n");
}

foreach ($filesToInclude as $localPath) {
    if (file_exists($localPath)) {
        // Strip leading 'public/' if it's in public folder, or preserve relative path
        $zip->addFile($localPath, $localPath);
        echo "Added: $localPath\n";
    } else {
        echo "WARNING: File not found: $localPath\n";
    }
}

$zip->close();
echo "Successfully created $zipFile (" . round(filesize($zipFile) / 1024, 2) . " KB)\n";
