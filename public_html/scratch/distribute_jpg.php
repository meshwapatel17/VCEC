<?php
$jpgPath = 'public/assets/images/staff_classroom_teacher.jpg';
if (!file_exists($jpgPath)) {
    die("JPG not found\n");
}

$destinations = [
    'public/staff_classroom_teacher.jpg',
    'staff_classroom_teacher.jpg',
    'assets/images/staff_classroom_teacher.jpg'
];

foreach ($destinations as $dest) {
    $dir = dirname($dest);
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
    copy($jpgPath, $dest);
    echo "Copied to $dest (" . filesize($dest) . " bytes)\n";
}

$base64 = base64_encode(file_get_contents($jpgPath));
file_put_contents('scratch/bg_base64.txt', $base64);
echo "Base64 length: " . strlen($base64) . " chars\n";
