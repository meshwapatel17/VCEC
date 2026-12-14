<?php
$file = 'resources/views/Admin/layouts/testmaster.blade.php';
$content = file_get_contents($file);

$insertHtml = '
                   <li class="menu-item">
                      <a href="/student/transfer" class="menu-link">
                         <div data-i18n="Notifications">Transfer Setup</div>
                      </a>
                   </li>';

$search = '<div data-i18n="Notifications">Setup Info.</div>
                     </a>
                  </li>';

if (strpos($content, 'Transfer Setup') === false) {
    // Let's use regex to find Setup Info and append
    $pattern = '/<li class="menu-item">\s*<a href="\/student\/category" class="menu-link">\s*<div data-i18n="Notifications">Setup Info\.<\/div>\s*<\/a>\s*<\/li>/i';
    $content = preg_replace($pattern, "$0" . $insertHtml, $content);
    file_put_contents($file, $content);
    echo "Added Transfer Setup to sidebar.\n";
} else {
    echo "Transfer Setup already exists in sidebar.\n";
}
