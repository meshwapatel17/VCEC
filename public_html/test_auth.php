<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);
session()->put('admin_login', [
    (object)['id' => 1, 'name' => 'Admin', 'business_name' => 'Ascent', 'url_slug' => 'ascent']
]);
session()->save();
header('Location: /student/transfer');
exit;
