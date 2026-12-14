<?php
// ============================================================
// RUN THIS SCRIPT ON HOSTINGER TO ADD HEADER IMAGES 4-10 COLUMNS
// Upload to: public_html/add_header_image_columns.php
// Visit in browser: https://yoursite.com/add_header_image_columns.php
// DELETE THIS FILE AFTER RUNNING IT!
// ============================================================

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

$tableName = 'app_program_affiliate_manage_home';

echo "<!DOCTYPE html><html><head><title>Database Update - Header Images</title>";
echo "<style>body{font-family:sans-serif;padding:30px;line-height:1.6;background:#f8fafc;color:#1e293b;} .success{color:#16a34a;font-weight:bold;} .info{color:#0284c7;} .box{background:#fff;padding:24px;border-radius:12px;border:1px solid #e2e8f0;max-width:650px;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);}</style></head><body><div class='box'>";
echo "<h2>Database Column Updater: 10 Header Images</h2>";

try {
    if (!Schema::hasTable($tableName)) {
        die("<p style='color:red;'>Table <b>$tableName</b> does not exist!</p></div></body></html>");
    }

    $existingColumns = Schema::getColumnListing($tableName);
    echo "<p class='info'>Existing columns: " . implode(', ', $existingColumns) . "</p>";

    $added = [];
    Schema::table($tableName, function (Blueprint $table) use ($existingColumns, &$added) {
        for ($i = 4; $i <= 10; $i++) {
            $col = "image$i";
            if (!in_array($col, $existingColumns)) {
                $table->text($col)->nullable();
                $added[] = $col;
            }
        }
    });

    if (!empty($added)) {
        echo "<p class='success'>✅ Successfully added columns: " . implode(', ', $added) . " to table <b>$tableName</b>!</p>";
    } else {
        echo "<p class='success'>✅ Columns image4 to image10 already exist! Nothing needed.</p>";
    }

    echo "<hr><p class='success'>Done! You can now upload up to 10 Header Images from Website Manager &rarr; Home Page.</p>";
    echo "<p style='color:#dc2626;'><b>⚠️ Please DELETE this file from your Hostinger server now for security.</b></p>";
} catch (\Exception $e) {
    echo "<p style='color:red;'>Error updating table: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "</div></body></html>";
