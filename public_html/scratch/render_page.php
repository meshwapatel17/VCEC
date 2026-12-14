<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/staff/login', 'GET');
$app->instance('request', $request);

echo "Testing view resolutions:\n";

try {
    $v1 = view('Admin.teacher.login')->render();
    echo "1. Admin.teacher.login: SUCCESS (length: " . strlen($v1) . ")\n";
} catch (\Throwable $e) {
    echo "1. Admin.teacher.login: ERROR - " . $e->getMessage() . "\n";
}

try {
    $v2 = view('Admin.Teacher.login')->render();
    echo "2. Admin.Teacher.login: SUCCESS (length: " . strlen($v2) . ")\n";
} catch (\Throwable $e) {
    echo "2. Admin.Teacher.login: ERROR - " . $e->getMessage() . "\n";
}

try {
    $v3 = view('admin.teacher.login')->render();
    echo "3. admin.teacher.login: SUCCESS (length: " . strlen($v3) . ")\n";
} catch (\Throwable $e) {
    echo "3. admin.teacher.login: ERROR - " . $e->getMessage() . "\n";
}

// Test index with mock session
try {
    $mockTeacher = (object)[
        'id' => 1,
        'affiliate_id' => 1,
        'name' => 'Test Staff',
        'email' => 'test@staff.com'
    ];
    session()->put('teacher_login', collect([$mockTeacher]));
    
    $v4 = view('Admin.teacher.index')->render();
    echo "4. Admin.teacher.index with session: SUCCESS (length: " . strlen($v4) . ")\n";
} catch (\Throwable $e) {
    echo "4. Admin.teacher.index with session: ERROR - " . $e->getMessage() . "\n";
}

echo "Done.\n";