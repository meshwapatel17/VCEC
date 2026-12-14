<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>VCEC Server Diagnostics</h1>";

echo "<h3>1. PHP Version</h3>";
echo "PHP Version: " . PHP_VERSION . " (Laravel 8 requires PHP 7.3 - 8.0)<br>";

echo "<h3>2. Environment (.env)</h3>";
if (file_exists(__DIR__ . '/.env')) {
    echo "<span style='color:green'>✓ .env file found!</span><br>";
} else {
    echo "<span style='color:red'>✗ .env file is MISSING in root! Upload .env!</span><br>";
}

echo "<h3>3. Vendor Autoload</h3>";
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    echo "<span style='color:green'>✓ vendor/autoload.php found!</span><br>";
    try {
        require __DIR__ . '/vendor/autoload.php';
        echo "<span style='color:green'>✓ Composer autoloader loaded successfully!</span><br>";
    } catch (Throwable $e) {
        echo "<span style='color:red'>✗ Autoloader failed: " . $e->getMessage() . "</span><br>";
    }
} else {
    echo "<span style='color:red'>✗ vendor/autoload.php is MISSING!</span><br>";
}

echo "<h3>4. Storage Permissions</h3>";
$storage = __DIR__ . '/storage';
if (is_writable($storage)) {
    echo "<span style='color:green'>✓ storage directory is writable!</span><br>";
} else {
    echo "<span style='color:red'>✗ storage directory is NOT writable! Set permissions to 775 or 777!</span><br>";
}

echo "<h3>5. Laravel Boot Test</h3>";
try {
    $app = require_once __DIR__ . '/bootstrap/app.php';
    echo "<span style='color:green'>✓ Laravel booted successfully!</span><br>";
} catch (Throwable $e) {
    echo "<span style='color:red'>✗ Laravel failed to boot: " . $e->getMessage() . "</span><br>";
}

