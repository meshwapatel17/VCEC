<?php
// ============================================================
// HOSTINGER FIX SCRIPT - Adds Transfer Setup route + sidebar menu
// 
// INSTRUCTIONS:
// 1. Upload this file to: public_html/fix_transfer.php
// 2. Visit: https://yoursite.com/fix_transfer.php
// 3. DELETE this file after running!
// ============================================================

$results = [];

// ---- FIX 1: Add routes to web.php ----
$routeFile = __DIR__ . '/../routes/web.php';
$routeContent = file_get_contents($routeFile);

$newRoutes = '

// Student Transfer routes
Route::get(\'student/transfer\', function(){
      return view(\'Admin.student_transfer\');
});
Route::post(\'partner/student_transfer_api\',[AdminController::class,\'student_transfer_api\']);
Route::post(\'add_transfer_student\',[AdminController::class,\'add_transfer_student\']);
Route::post(\'edit_transfer_student\',[AdminController::class,\'edit_transfer_student\']);
Route::post(\'delete_transfer_student\',[AdminController::class,\'delete_transfer_student\']);
';

if (strpos($routeContent, "student/transfer") !== false) {
    $results[] = "✅ Routes already exist in web.php";
} else {
    // Add before last closing ?>  or just append
    file_put_contents($routeFile, $routeContent . $newRoutes);
    $results[] = "✅ Routes added to web.php successfully!";
}

// ---- FIX 2: Add Transfer Setup to sidebar ----
$sidebarFile = __DIR__ . '/../resources/views/Admin/layouts/testmaster.blade.php';

if (!file_exists($sidebarFile)) {
    $results[] = "❌ ERROR: testmaster.blade.php not found!";
} else {
    $sidebarContent = file_get_contents($sidebarFile);

    if (strpos($sidebarContent, 'Transfer Setup') !== false) {
        $results[] = "✅ Transfer Setup already in sidebar";
    } else {
        $insertHtml = '
                   <li class="menu-item">
                      <a href="/student/transfer" class="menu-link">
                         <div data-i18n="Notifications">Transfer Setup</div>
                      </a>
                   </li>';

        $pattern = '/(<li[^>]*>\s*<a[^>]*href="[^"]*\/student\/category[^"]*"[^>]*>\s*<div[^>]*>Setup Info\.<\/div>\s*<\/a>\s*<\/li>)/s';

        if (preg_match($pattern, $sidebarContent)) {
            $sidebarContent = preg_replace($pattern, '$1' . $insertHtml, $sidebarContent, 1);
            file_put_contents($sidebarFile, $sidebarContent);
            $results[] = "✅ Transfer Setup added to sidebar!";
        } else {
            // fallback: search for the text directly
            $search = '>Setup Info.</div>';
            $pos = strpos($sidebarContent, $search);
            if ($pos !== false) {
                // find closing </li> after this position
                $closePos = strpos($sidebarContent, '</li>', $pos);
                if ($closePos !== false) {
                    $sidebarContent = substr_replace($sidebarContent, '</li>' . $insertHtml, $closePos, 5);
                    file_put_contents($sidebarFile, $sidebarContent);
                    $results[] = "✅ Transfer Setup added to sidebar (fallback method)!";
                } else {
                    $results[] = "❌ Could not find closing li tag";
                }
            } else {
                $results[] = "❌ Could not find 'Setup Info.' in sidebar. Count: " . substr_count($sidebarContent, 'Setup Info');
            }
        }
    }
}

// ---- Output results ----
echo '<html><body style="font-family:Arial;padding:30px;background:#f5f5f5;">';
echo '<h2>🔧 Transfer Setup Fix Results</h2>';
foreach ($results as $r) {
    echo '<p style="font-size:18px;">' . $r . '</p>';
}
echo '<hr>';
echo '<p style="color:green;font-weight:bold;">Now refresh your live admin panel and check the Student Information sidebar!</p>';
echo '<p style="color:red;font-weight:bold;">⚠️ DELETE this file from Hostinger now!</p>';
echo '</body></html>';
