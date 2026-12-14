<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$cols = Schema::getColumnListing('app_program_page_aboutus');
echo "Columns in app_program_page_aboutus:\n";
print_r($cols);

$row = DB::table('app_program_page_aboutus')->first();
echo "First row:\n";
print_r($row);
