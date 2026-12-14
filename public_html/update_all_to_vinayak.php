<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<html><head><title>Replace All to Vinayak Computer Education Center</title><style>body{font-family:Arial,sans-serif;padding:30px;background:#f8f9fa;} .card{background:#fff;padding:25px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);max-width:800px;margin:auto;} .success{color:#155724;background:#d4edda;padding:8px 12px;border-radius:4px;margin-bottom:8px;font-weight:bold;} a{color:#007bff;text-decoration:none;font-weight:bold;}</style></head><body><div class='card'>";
echo "<h2 style='color:#3b1d28;margin-top:0;'>Vinayak Computer Education Center - Complete Site & Database Renamer</h2>";

$baseDir = __DIR__;
$replacements = [
    'Vidhyarthi Career Education Center' => 'Vinayak Computer Education Center',
    'Vidyarthi Career Education Center'  => 'Vinayak Computer Education Center',
    'Vidhyarthi Career Point'            => 'Vinayak Computer Education Center',
    'Vidyarthi Career Point'             => 'Vinayak Computer Education Center',
    'Vidhyarthi Coaching Institute'      => 'Vinayak Computer Education Center',
    'Vidyarthi Coaching Institute'       => 'Vinayak Computer Education Center',
    'Vidhyarthi Career'                  => 'Vinayak Computer Education',
    'Vidyarthi Career'                   => 'Vinayak Computer Education',
    'Vidhyarthi'                         => 'Vinayak',
    'Vidyarthi'                          => 'Vinayak',
    'vidhyarthi'                         => 'vinayak',
    'vidyarthi'                          => 'vinayak',
];

// 1. Scan and replace in resources/views
$viewsDir = $baseDir . '/resources/views';
$updatedFiles = 0;

if (is_dir($viewsDir)) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsDir));
    foreach ($iterator as $file) {
        if ($file->isFile() && in_array($file->getExtension(), ['php', 'blade'])) {
            $path = $file->getRealPath();
            $content = file_get_contents($path);
            $changed = false;
            
            foreach ($replacements as $old => $new) {
                if (stripos($content, $old) !== false) {
                    $content = str_ireplace($old, $new, $content);
                    $changed = true;
                }
            }
            
            if ($changed) {
                file_put_contents($path, $content);
                $rel = str_replace($baseDir, '', $path);
                echo "<div class='success'>✓ Updated branding in: " . htmlspecialchars($rel) . "</div>";
                $updatedFiles++;
            }
        }
    }
}

echo "<p><strong>Total template files updated: {$updatedFiles}</strong></p>";

// 2. Update Database records
try {
    if (file_exists($baseDir . '/vendor/autoload.php') && file_exists($baseDir . '/bootstrap/app.php')) {
        require_once $baseDir . '/vendor/autoload.php';
        $app = require_once $baseDir . '/bootstrap/app.php';
        $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
        
        $vcecLogo = "https://ik.imagekit.io/gnzjd77mb/vcecnewlogo%20(1).jpeg?updatedAt=1784711463827";
        
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_account')) {
            \Illuminate\Support\Facades\DB::table('app_program_affiliate_account')->update([
                'business_name' => 'Vinayak Computer Education Center',
                'name' => 'Vinayak Computer Education Center',
                'tagline' => 'ISO Certified Computer Training Institute',
                'logo' => $vcecLogo
            ]);
            echo "<div class='success'>✓ Updated database table: app_program_affiliate_account</div>";
        }
        
        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_meta_settings')) {
            \Illuminate\Support\Facades\DB::table('app_program_meta_settings')->update([
                'title_home' => 'VCEC | Vinayak Computer Education Center',
                'description_home' => 'VCEC is an ISO certified computer training institute offering ADCA, DCA, Tally Prime, Web Development with 100% lab training.',
                'title_about' => 'About Us | VCEC - Vinayak Computer Education Center',
                'title_course' => 'Courses | VCEC - Vinayak Computer Education Center',
                'title_faq' => 'Frequently Asked Questions | VCEC - Vinayak Computer Education Center',
                'title_blog' => 'Blog | VCEC - Vinayak Computer Education Center',
                'title_contact' => 'Contact Us | VCEC - Vinayak Computer Education Center',
                'title_gallery' => 'Gallery | VCEC - Vinayak Computer Education Center',
                'title_certificate' => 'Verify Certificate | VCEC - Vinayak Computer Education Center',
            ]);
            echo "<div class='success'>✓ Updated database table: app_program_meta_settings</div>";
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_manage_home')) {
            \Illuminate\Support\Facades\DB::table('app_program_affiliate_manage_home')->update([
                'title' => 'Vinayak Computer Education Center',
                'tagline' => 'ISO Certified Computer Training Institute',
                'logo' => $vcecLogo
            ]);
            echo "<div class='success'>✓ Updated database table: app_program_affiliate_manage_home</div>";
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('app_program_affiliate_sitesettings')) {
            \Illuminate\Support\Facades\DB::table('app_program_affiliate_sitesettings')->update([
                'title' => 'Vinayak Computer Education Center',
                'site_title' => 'Vinayak Computer Education Center',
            ]);
            echo "<div class='success'>✓ Updated database table: app_program_affiliate_sitesettings</div>";
        }
    }
} catch (\Throwable $e) {
    echo "<div style='color:orange;'>Database note: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// 3. Clear compiled views cache
$cacheDir = $baseDir . '/storage/framework/views';
$cleared = 0;
if (is_dir($cacheDir)) {
    foreach (glob($cacheDir . '/*.php') as $f) {
        if (is_file($f)) {
            @unlink($f);
            $cleared++;
        }
    }
}
echo "<div class='success'>✓ Cleared {$cleared} cached blade template files in storage/framework/views/!</div>";

echo "<p style='margin-top:20px;'><a href='/' style='background:#3b1d28;color:#fff;padding:12px 20px;border-radius:4px;display:inline-block;margin-right:10px;'>Visit Website</a> <a href='/admin' style='background:#007bff;color:#fff;padding:12px 20px;border-radius:4px;display:inline-block;'>Open Admin Panel</a></p>";
echo "</div></body></html>";

