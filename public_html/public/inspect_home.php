<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = DB::table('app_program_affiliate_manage_home')->get();
echo "=== app_program_affiliate_manage_home ===\n";
foreach ($rows as $r) {
    echo "ID: " . ($r->id ?? '') . ", affiliate_id: " . ($r->affiliate_id ?? '') . "\n";
    for ($i = 1; $i <= 10; $i++) {
        $col = 'image' . $i;
        if (isset($r->$col) && $r->$col) {
            echo "  $col: " . $r->$col . "\n";
        }
    }
}

$accounts = DB::table('app_program_affiliate_account')->get();
echo "\n=== app_program_affiliate_account ===\n";
foreach ($accounts as $a) {
    echo "ID: " . ($a->id ?? '') . ", name: " . ($a->name ?? '') . ", url_slug: " . ($a->url_slug ?? '') . "\n";
}
