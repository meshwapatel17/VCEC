<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<html><head><title>Fix Application Key</title><style>body{font-family:Arial,sans-serif;padding:30px;background:#f8f9fa;color:#333;} .card{background:#fff;padding:25px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);max-width:700px;margin:auto;} .success{color:#155724;background:#d4edda;padding:10px 14px;border-radius:4px;margin-bottom:12px;font-weight:bold;} a{color:#007bff;text-decoration:none;font-weight:bold;}</style></head><body><div class='card'>";
echo "<h2 style='color:#3b1d28;margin-top:0;'>VCEC Application Key Generator</h2>";

$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    if (file_exists(__DIR__ . '/.env.example')) {
        copy(__DIR__ . '/.env.example', $envFile);
        echo "<div class='success'>✓ Created .env file from .env.example</div>";
    } else {
        file_put_contents($envFile, "APP_NAME=Laravel\nAPP_ENV=production\nAPP_KEY=\nAPP_DEBUG=true\nAPP_URL=https://vcec.co.in\n");
        echo "<div class='success'>✓ Created base .env file</div>";
    }
}

$envContent = file_get_contents($envFile);

// Check if APP_KEY is empty or missing
if (!preg_match('/^APP_KEY=(.+)$/m', $envContent, $matches) || empty(trim($matches[1]))) {
    $newKey = 'base64:' . base64_encode(random_bytes(32));
    if (preg_match('/^APP_KEY=.*$/m', $envContent)) {
        $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $newKey, $envContent);
    } else {
        $envContent = "APP_KEY=" . $newKey . "\n" . $envContent;
    }
    file_put_contents($envFile, $envContent);
    echo "<div class='success'>✓ Successfully generated and saved application key: <code>" . htmlspecialchars($newKey) . "</code></div>";
} else {
    echo "<div class='success'>✓ Valid APP_KEY already exists in .env: <code>" . htmlspecialchars(substr($matches[1], 0, 15)) . "...</code></div>";
}

// Clear config cache
$configCache = __DIR__ . '/bootstrap/cache/config.php';
if (file_exists($configCache)) {
    @unlink($configCache);
    echo "<div class='success'>✓ Cleared cached configuration</div>";
}

echo "<p style='margin-top:20px;'><a href='/' style='background:#3b1d28;color:#fff;padding:10px 18px;border-radius:4px;display:inline-block;margin-right:10px;'>Visit VCEC Website</a> <a href='/admin' style='background:#007bff;color:#fff;padding:10px 18px;border-radius:4px;display:inline-block;'>Open Admin</a></p>";
echo "</div></body></html>";

