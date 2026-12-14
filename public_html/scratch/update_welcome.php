<?php
$file = 'resources/views/welcome.blade.php';
$content = file_get_contents($file);

$targetPattern = '/\$heroImages\s*=\s*collect\(\[\s*\$header_home->image1\s*\?\?\s*null,\s*\$header_home->image2\s*\?\?\s*null,\s*\$header_home->image3\s*\?\?\s*null,?\s*\]\)/';

$replacement = <<<'PHP'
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
])
PHP;

$newContent = preg_replace($targetPattern, $replacement, $content, 1, $count);
if ($count > 0) {
    file_put_contents($file, $newContent);
    echo "welcome.blade.php successfully updated with 10 hero images!\n";
} else {
    echo "Could not match heroImages pattern in welcome.blade.php\n";
}
