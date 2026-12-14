<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);
$menus = DB::table('app_program_sidebar')->get();
foreach ($menus as $m) {
    echo "{$m->id} - {$m->name} - {$m->url}\n";
}
