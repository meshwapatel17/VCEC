<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<html><head><title>Extract VCEC Views & Setup</title><style>body{font-family:Arial,sans-serif;padding:30px;background:#f8f9fa;color:#333;} .card{background:#fff;padding:25px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);max-width:700px;margin:auto;} .success{color:#155724;background:#d4edda;padding:10px 14px;border-radius:4px;margin-bottom:12px;font-weight:bold;} a{color:#007bff;text-decoration:none;font-weight:bold;}</style></head><body><div class='card'>";
echo "<h2 style='color:#3b1d28;margin-top:0;'>VCEC View Deployment & Cache Cleaner</h2>";

$zipFile = __DIR__ . '/vcec_full_website_views.zip';

if (!file_exists($zipFile)) {
    echo "<div style='color:#721c24;background:#f8d7da;padding:10px 14px;border-radius:4px;'>vcec_full_website_views.zip not found in " . htmlspecialchars(__DIR__) . ". Please upload it first.</div>";
    echo "</div></body></html>";
    exit;
}

$zip = new ZipArchive();
if ($zip->open($zipFile) === TRUE) {
    $zip->extractTo(__DIR__);
    $zip->close();
    echo "<div class='success'>✓ Successfully extracted all VCEC views & templates!</div>";
} else {
    echo "<div style='color:#721c24;background:#f8d7da;padding:10px 14px;border-radius:4px;'>Failed to open zip file.</div>";
}

// Ensure valid APP_KEY in .env
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    if (!preg_match('/^APP_KEY=(.+)$/m', $envContent, $matches) || empty(trim($matches[1]))) {
        $newKey = 'base64:' . base64_encode(random_bytes(32));
        if (preg_match('/^APP_KEY=.*$/m', $envContent)) {
            $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $newKey, $envContent);
        } else {
            $envContent = "APP_KEY=" . $newKey . "\n" . $envContent;
        }
        file_put_contents($envFile, $envContent);
        echo "<div class='success'>✓ Generated & saved APP_KEY in .env</div>";
    }
}

// Auto-create and migrate database tables if missing
try {
    if (file_exists(__DIR__ . '/setup_vcec_database.php')) {
        echo "<div class='success'>✓ Automatically running database migration & setup...</div>";
        require_once __DIR__ . '/setup_vcec_database.php';
    } elseif (file_exists(__DIR__ . '/vendor/autoload.php') && file_exists(__DIR__ . '/bootstrap/app.php')) {
        require_once __DIR__ . '/vendor/autoload.php';
        $app = require_once __DIR__ . '/bootstrap/app.php';
        $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

        if (!\Illuminate\Support\Facades\Schema::hasTable('app_program_enquiry_source')) {
            \Illuminate\Support\Facades\Schema::create('app_program_enquiry_source', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('affiliate_id')->default(1487);
                $table->string('source')->nullable();
                $table->string('parcel_type')->nullable();
                $table->date('date')->nullable();
                $table->timestamps();
            });
            echo "<div class='success'>✓ Automatically created missing table: <code>app_program_enquiry_source</code></div>";
        }
    }
} catch (\Throwable $e) {
    echo "<div style='color:orange;'>Database note: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// Clear compiled views cache
$viewsCacheDir = __DIR__ . '/storage/framework/views';
$cleared = 0;
if (is_dir($viewsCacheDir)) {
    foreach (glob($viewsCacheDir . '/*.php') as $cachedFile) {
        if (is_file($cachedFile)) {
            @unlink($cachedFile);
            $cleared++;
        }
    }
}
echo "<div class='success'>✓ Cleared {$cleared} cached blade view files in storage/framework/views/</div>";

// Clear route & config cache if present
foreach ([__DIR__ . '/bootstrap/cache/config.php', __DIR__ . '/bootstrap/cache/routes-v7.php', __DIR__ . '/bootstrap/cache/packages.php', __DIR__ . '/bootstrap/cache/services.php'] as $cacheFile) {
    if (file_exists($cacheFile)) {
        @unlink($cacheFile);
    }
}
echo "<div class='success'>✓ Cleared bootstrap cache files!</div>";

echo "<p style='margin-top:20px;'><a href='/' style='background:#3b1d28;color:#fff;padding:10px 18px;border-radius:4px;display:inline-block;margin-right:10px;'>Visit VCEC Homepage</a> <a href='/setup_vcec_database.php' style='background:#28a745;color:#fff;padding:10px 18px;border-radius:4px;display:inline-block;'>Run Database Sync</a></p>";
echo "</div></body></html>";
