<?php
$files = glob('resources/views/**/login.blade.php');
foreach ($files as $f) {
    echo $f . "\n";
}
$files2 = glob('resources/views/**/**/login.blade.php');
foreach ($files2 as $f) {
    echo $f . "\n";
}
