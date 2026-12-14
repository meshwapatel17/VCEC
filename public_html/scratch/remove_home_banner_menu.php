<?php
$file = 'resources/views/Admin/layouts/testmaster.blade.php';
$content = file_get_contents($file);

$search1 = '<li class="menu-item">' . "\r\n" .
'                      <a href="{{url(\'home/banner\')}}"  class="menu-link">' . "\r\n" .
'                         <div data-i18n="Blank">Home Banner</div>' . "\r\n" .
'                      </a>' . "\r\n" .
'                   </li>';

$search2 = '<li class="menu-item">' . "\n" .
'                      <a href="{{url(\'home/banner\')}}"  class="menu-link">' . "\n" .
'                         <div data-i18n="Blank">Home Banner</div>' . "\n" .
'                      </a>' . "\n" .
'                   </li>';

$count = 0;
$content = str_replace($search1, '', $content, $count1);
$content = str_replace($search2, '', $content, $count2);

$total = $count1 + $count2;
echo "Replaced: $total occurrences\n";

if ($total > 0) {
    file_put_contents($file, $content);
    echo "Successfully updated $file\n";
} else {
    // Try regex
    $pattern = '/\s*<li class="menu-item">\s*<a href="\{\{url\(\'home\/banner\'\)\}\}"\s+class="menu-link">\s*<div data-i18n="Blank">Home Banner<\/div>\s*<\/a>\s*<\/li>/i';
    $content = preg_replace($pattern, '', $content, -1, $pregCount);
    echo "Regex replaced: $pregCount occurrences\n";
    if ($pregCount > 0) {
        file_put_contents($file, $content);
        echo "Successfully updated $file with regex\n";
    }
}
