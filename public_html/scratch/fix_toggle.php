<?php
$file = 'resources/views/Admin/layouts/testmaster.blade.php';
$content = file_get_contents($file);

$search = "            // Handle sidebar menu toggles
            $('.menu-toggle').click(function(e) {
                e.preventDefault();
                var \$parentItem = $(this).closest('.menu-item');
                \$parentItem.toggleClass('open');
                \$parentItem.siblings('.menu-item').removeClass('open');
            });";

$content = str_replace($search, "/*" . $search . "*/", $content);
file_put_contents($file, $content);
echo "Commented out duplicate menu toggle JS.\n";
