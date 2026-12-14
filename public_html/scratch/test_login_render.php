<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

try {
    $view = view('Admin.teacher.login')->render();
    echo "View rendered successfully! HTML length: " . strlen($view) . "\n";
    if (strpos($view, 'data:image/png;base64,') !== false) {
        echo "SUCCESS: Found embedded base64 image in rendered view!\n";
    } elseif (strpos($view, 'staff_classroom_teacher') !== false) {
        echo "SUCCESS: Found asset URL in rendered view!\n";
    } else {
        echo "Image reference not found in rendered view!\n";
    }
} catch (\Throwable $e) {
    echo "Error rendering view: " . $e->getMessage() . "\n";
}
