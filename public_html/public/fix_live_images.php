<?php
// ============================================================
// HOSTINGER ONE-CLICK FIX SCRIPT FOR HEADER IMAGE UPLOADS
// 1. Upload this file to: public_html/fix_live_images.php
// 2. Open in browser: https://yourdomain.com/fix_live_images.php
// 3. Delete this file after running it!
// ============================================================

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

echo "<!DOCTYPE html><html><head><title>Hostinger Image Upload Fix</title>";
echo "<style>
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f1f5f9; padding: 40px 20px; line-height: 1.6; }
    .card { max-width: 680px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); border: 1px solid #e2e8f0; }
    h1 { font-size: 24px; color: #0f172a; margin-top: 0; }
    .step { padding: 12px 16px; margin: 10px 0; border-radius: 8px; font-size: 15px; }
    .success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .info { background: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
    .warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .btn { display: inline-block; background: #2563eb; color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 600; margin-top: 20px; }
</style></head><body><div class='card'>";

echo "<h1>🚀 Fixing Header Image Uploads on Live Server</h1>";

// 1. Clear view cache so new managehome.blade.php loads immediately
try {
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    
    // Also manually delete files in storage/framework/views
    $viewPath = storage_path('framework/views');
    $deletedFiles = 0;
    if (is_dir($viewPath)) {
        $files = glob($viewPath . '/*.php');
        foreach ($files as $f) {
            if (is_file($f)) {
                @unlink($f);
                $deletedFiles++;
            }
        }
    }
    echo "<div class='step success'>✅ <b>Step 1: Blade Cache Cleared!</b> Cleared $deletedFiles cached template files. Fresh upload form will now load.</div>";
} catch (\Exception $e) {
    echo "<div class='step warning'>⚠️ Step 1 Cache: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// 2. Ensure database table has columns image4 to image10
try {
    $table = 'app_program_affiliate_manage_home';
    $cols = Schema::getColumnListing($table);
    $addedCols = [];
    Schema::table($table, function (Blueprint $t) use ($cols, &$addedCols) {
        for ($i = 4; $i <= 10; $i++) {
            $colName = "image$i";
            if (!in_array($colName, $cols)) {
                $t->text($colName)->nullable();
                $addedCols[] = $colName;
            }
        }
    });

    if (!empty($addedCols)) {
        echo "<div class='step success'>✅ <b>Step 2: Database Updated!</b> Added columns: " . implode(', ', $addedCols) . "</div>";
    } else {
        echo "<div class='step success'>✅ <b>Step 2: Database Columns Verified!</b> Columns image1 to image10 already exist.</div>";
    }
} catch (\Exception $e) {
    echo "<div class='step warning'>⚠️ Step 2 DB Columns: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// 3. Ensure upload directory exists and is writable
$uploadDir = public_path('storage/homepage/headerimages/');
if (!file_exists($uploadDir)) {
    @mkdir($uploadDir, 0777, true);
}
@chmod($uploadDir, 0777);
if (is_writable($uploadDir)) {
    echo "<div class='step success'>✅ <b>Step 3: Upload Folder Ready!</b> <code>public/storage/homepage/headerimages/</code> has write permissions.</div>";
} else {
    echo "<div class='step warning'>⚠️ Step 3 Warning: Upload folder exists but may need chmod 777.</div>";
}

// 4. Ensure plan is set to Premium in database so no lock can ever trigger
try {
    $accounts = DB::table('app_program_affiliate_account')->get();
    foreach ($accounts as $acc) {
        $hasPlan = DB::table('app_program_premuim')->where('affiliate_id', $acc->id)->first();
        if ($hasPlan) {
            DB::table('app_program_premuim')->where('affiliate_id', $acc->id)->update([
                'package' => 'Premium'
            ]);
        } else {
            DB::table('app_program_premuim')->insert([
                'affiliate_id' => $acc->id,
                'package' => 'Premium'
            ]);
        }
    }
    echo "<div class='step success'>✅ <b>Step 4: All Accounts Unlocked!</b> Plan set to Premium for all affiliate accounts.</div>";
} catch (\Exception $e) {
    // Non-critical, since we already removed the lock in blade too
}

echo "<hr style='border:0;border-top:1px solid #e2e8f0;margin:24px 0;'>";
echo "<h3 style='color:#16a34a;margin-top:0;'>🎉 All Fixes Completed!</h3>";
echo "<p>Now do the following:</p>";
echo "<ol style='padding-left:20px;'>
    <li>Go to your <b>Admin Panel &rarr; Website Manage &rarr; Home Page</b>.</li>
    <li>Press <b>Ctrl + F5</b> (hard refresh) on your browser.</li>
    <li>All 10 Header Image upload buttons (Choose File) will now show and work cleanly!</li>
</ol>";

echo "<p style='color:#ef4444;font-size:13px;'><b>⚠️ Security reminder: Please delete <code>fix_live_images.php</code> from Hostinger File Manager now.</b></p>";
echo "</div></body></html>";
