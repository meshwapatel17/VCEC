<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$header_home = DB::table('app_program_affiliate_manage_home')->first();
echo "header_home DB object:\n";
print_r($header_home);

$heroImages = collect([
    $header_home->image1 ?? null,
    $header_home->image2 ?? null,
    $header_home->image3 ?? null,
    $header_home->image4 ?? null,
    $header_home->image5 ?? null,
    $header_home->image6 ?? null,
    $header_home->image7 ?? null,
    $header_home->image8 ?? null,
    $header_home->image9 ?? null,
    $header_home->image10 ?? null,
])->filter(function ($image) {
    return !is_null($image) && trim((string) $image) !== '';
})->values();

echo "\nheroImages collect:\n";
print_r($heroImages->all());

foreach ($heroImages as $img) {
    echo "Image: $img, asset(): " . asset($img) . "\n";
    $cleanPath = ltrim(parse_url($img, PHP_URL_PATH), '/');
    echo "  file_exists(public_path($cleanPath)): " . (file_exists(public_path($cleanPath)) ? 'YES' : 'NO') . "\n";
}
