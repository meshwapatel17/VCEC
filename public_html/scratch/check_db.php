<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== app_program_student_marks columns ===\n";
print_r(Illuminate\Support\Facades\Schema::getColumnListing('app_program_student_marks'));

echo "\n=== Sample app_program_student_marks row ===\n";
$sample = Illuminate\Support\Facades\DB::table('app_program_student_marks')->first();
print_r($sample);

echo "\n=== app_program_classes columns ===\n";
if (Illuminate\Support\Facades\Schema::hasTable('app_program_classes')) {
    print_r(Illuminate\Support\Facades\Schema::getColumnListing('app_program_classes'));
} else {
    echo "app_program_classes does not exist\n";
}

echo "\n=== app_program_section columns ===\n";
if (Illuminate\Support\Facades\Schema::hasTable('app_program_section')) {
    print_r(Illuminate\Support\Facades\Schema::getColumnListing('app_program_section'));
} else {
    echo "app_program_section does not exist\n";
}
