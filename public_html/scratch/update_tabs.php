<?php

$files = [
    'resources/views/Admin/student_category.blade.php',
    'resources/views/Admin/section_class.blade.php',
    'resources/views/Admin/class_section.blade.php',
    'resources/views/Admin/admission-session.blade.php',
    'resources/views/Admin/location.blade.php'
];

$transferTabHtml = '
        <li class="nav-item" role="presentation">
          <a href="/student/transfer" class="nav-link" style="background:#fcfdfd;text-align:left;  justify-content: left;"  tabindex="-1">Transfer</a>
        </li>
';

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        
        // Check if it already has "Transfer" link
        if (strpos($content, '>Transfer</a>') === false) {
            // Find the last </li> before </ul> in the nav-tabs
            // A simple regex to insert the new tab right before </ul>
            $pattern = '/(<\/li>\s*)(<\/ul>\s*<\/div>\s*<div class="col-lg-10 p-2">)/i';
            $content = preg_replace($pattern, "$1$transferTabHtml$2", $content, 1);
            
            // Wait, maybe the regex is too specific.
            // Let's just find the closing </ul> for the nav-tabs.
            $pattern = '/(<ul class="nav nav-tabs" role="tablist".*?)(<\/ul>)/is';
            $content = preg_replace_callback($pattern, function($matches) use ($transferTabHtml) {
                return $matches[1] . $transferTabHtml . $matches[2];
            }, $content);
            
            file_put_contents($file, $content);
            echo "Updated $file\n";
        } else {
            echo "Already has Transfer tab: $file\n";
        }
    }
}
