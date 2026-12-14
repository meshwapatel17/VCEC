<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/teacher/management', 'GET');
$app->instance('request', $request);

echo "Testing template compilations:\n";

try {
    $mockAdmin = (object)[
        'id' => 1,
        'business_name' => 'Ascent Institute',
        'url_slug' => 'ascent'
    ];
    session()->put('admin_login', collect([$mockAdmin]));
    
    // Blade compile manage-teacher
    $v1 = view('Admin.teacher.manage-teacher')->render();
    echo "1. Admin.teacher.manage-teacher: SUCCESS (length: " . strlen($v1) . ")\n";
} catch (\Throwable $e) {
    echo "1. Admin.teacher.manage-teacher: " . get_class($e) . " - " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
}

try {
    $mockStaff = (object)[
        'id' => 1,
        'affiliate_id' => 1,
        'name' => 'Teacher Name',
        'role' => 'Teacher',
        'email' => 'teacher@example.com',
        'front_office' => '1',
        'student_info' => '1',
        'fee_collection' => '0',
        'attendance' => '1',
        'examination' => '1',
        'marksheets' => '1',
        'income' => '0',
        'expenses' => '0',
        'hr_manager' => '1',
        'library' => '1',
        'website_manage' => '1',
        'communicate' => '1'
    ];
    
    $v2 = view('Admin.teacher.teacher-access-module', ['details' => $mockStaff])->render();
    echo "2. Admin.teacher.teacher-access-module: SUCCESS (length: " . strlen($v2) . ")\n";
} catch (\Throwable $e) {
    echo "2. Admin.teacher.teacher-access-module: " . get_class($e) . " - " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
}

try {
    session()->put('teacher_login', collect([$mockStaff]));
    $v3 = view('Admin.teacher.master')->render();
    echo "3. Admin.teacher.master: SUCCESS (length: " . strlen($v3) . ")\n";
} catch (\Throwable $e) {
    echo "3. Admin.teacher.master: " . get_class($e) . " - " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "Done.\n";
