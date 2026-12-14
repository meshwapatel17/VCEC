<?php
$content = file_get_contents('resources/views/Admin/teacher/login.blade.php');
$lines = explode("\n", $content);
foreach ($lines as $i => $line) {
    if (stripos($line, 'staffBg') !== false || stripos($line, 'classroom') !== false || stripos($line, 'visual') !== false) {
        echo ($i + 1) . ": " . trim($line) . "\n";
    }
}
