<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$view = 'Admin/teacher/login.blade.php';
try {
    $compiler = app('blade.compiler');
    $content = file_get_contents(resource_path('views/' . $view));
    $compiled = $compiler->compileString($content);
    $tmp = tempnam(sys_get_temp_dir(), 'blade_');
    file_put_contents($tmp, $compiled);
    $output = shell_exec("php -l \"$tmp\"");
    unlink($tmp);
    echo "$view: " . trim($output) . "\n";
} catch (\Throwable $e) {
    echo "$view Error: " . $e->getMessage() . "\n";
}
