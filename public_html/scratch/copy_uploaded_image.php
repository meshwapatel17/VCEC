<?php
$uploaded = 'C:/Users/Dell/.gemini/antigravity-ide/brain/e7fc6c6c-d238-4981-aa83-acaf7f5e0740/.user_uploaded/media_1793189352202.png';

echo "Exists: " . (file_exists($uploaded) ? "YES" : "NO") . "\n";
echo "Size: " . filesize($uploaded) . " bytes\n";
$info = getimagesize($uploaded);
echo "Image info: " . json_encode($info) . "\n";

$targets = [
    'public/assets/images/staff_classroom_teacher.png',
    'public/assets/images/staff_classroom_teacher.jpg',
    'public/staff_classroom_teacher.png',
    'staff_classroom_teacher.png',
    'assets/images/staff_classroom_teacher.png'
];

foreach ($targets as $target) {
    $dir = dirname($target);
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
    if (copy($uploaded, $target)) {
        echo "Copied to $target (" . filesize($target) . " bytes)\n";
    } else {
        echo "FAILED to copy to $target\n";
    }
}
