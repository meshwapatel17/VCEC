<?php
// ============================================================
// RUN THIS FILE ON HOSTINGER TO ADD TRANSFER SETUP TO SIDEBAR
// Upload this file to: public_html/add_transfer_menu.php
// Then visit: https://yoursite.com/add_transfer_menu.php
// DELETE this file from Hostinger after running it!
// ============================================================

$file = __DIR__ . '/../resources/views/Admin/layouts/testmaster.blade.php';

if (!file_exists($file)) {
    die('ERROR: testmaster.blade.php not found at: ' . $file);
}

$content = file_get_contents($file);

if (strpos($content, 'Transfer Setup') !== false) {
    die('Transfer Setup already exists in sidebar. Nothing to do.');
}

$insertHtml = '
                   <li class="menu-item">
                      <a href="/student/transfer" class="menu-link">
                         <div data-i18n="Notifications">Transfer Setup</div>
                      </a>
                   </li>';

// Insert after "Setup Info." menu item (first occurrence)
$pattern = '/(<li class="menu-item">\s*<a href="[^"]*\/student\/category[^"]*" class="menu-link">\s*<div data-i18n="Notifications">Setup Info\.<\/div>\s*<\/a>\s*<\/li>)/s';

if (preg_match($pattern, $content)) {
    $content = preg_replace($pattern, '$1' . $insertHtml, $content, 1);
    file_put_contents($file, $content);
    echo '<h2 style="color:green;">✅ SUCCESS! Transfer Setup added to sidebar.</h2>';
    echo '<p>Now <strong>refresh your live website</strong> and check the Student Information menu.</p>';
    echo '<p style="color:red;"><strong>⚠️ IMPORTANT: Delete this file from Hostinger immediately after seeing this message!</strong></p>';
} else {
    echo '<h2 style="color:orange;">⚠️ Could not find Setup Info. anchor point.</h2>';
    echo '<p>The sidebar structure may be different on live. Count of "Setup Info." occurrences: ' . substr_count($content, 'Setup Info.') . '</p>';
}
