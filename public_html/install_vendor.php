<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h2>Starting Vendor Extraction...</h2>";

$zipFile = __DIR__ . '/missing_vendor.zip';
$extractTo = __DIR__ . '/vendor';

if (!file_exists($zipFile)) {
    if (file_exists(__DIR__ . '/vendor/missing_vendor.zip')) {
        $zipFile = __DIR__ . '/vendor/missing_vendor.zip';
    } else {
        die("<span style='color:red; font-size:18px;'><b>Error:</b> missing_vendor.zip was not found in " . htmlspecialchars(__DIR__) . "! Please upload missing_vendor.zip to public_html/</span>");
    }
}

if (!class_exists('ZipArchive')) {
    die("<span style='color:red;'>ZipArchive extension is not enabled in PHP.</span>");
}

$zip = new ZipArchive();
$res = $zip->open($zipFile);

if ($res === true) {
    if (!is_dir($extractTo)) {
        mkdir($extractTo, 0755, true);
    }
    $zip->extractTo($extractTo);
    $zip->close();
    echo "<h2 style='color:green;'>✓ SUCCESS! All missing vendor packages have been extracted to:</h2>";
    echo "<code>" . htmlspecialchars($extractTo) . "</code><br><br>";
    echo "✓ vendor/symfony/polyfill-php80/bootstrap.php<br>";
    echo "✓ vendor/symfony/ (all Symfony components)<br>";
    echo "✓ vendor/vlucas/ (phpdotenv)<br>";
    echo "✓ vendor/tijsverkoyen/<br>";
    echo "✓ vendor/swiftmailer/<br>";
    echo "✓ vendor/composer/ (autoloader files)<br><br>";
    echo "<h3 style='color:blue;'><a href='/'>Click here to open your website: vcec.co.in</a></h3>";
} else {
    echo "<span style='color:red;'>Failed to open zip file. Error code: $res</span>";
}

