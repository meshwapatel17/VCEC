<?php
$source = 'public/assets/images/staff_classroom_teacher.png';
$im = imagecreatefrompng($source);
if ($im) {
    $jpgPath = 'public/assets/images/staff_classroom_teacher.jpg';
    imagejpeg($im, $jpgPath, 85);
    imagedestroy($im);
    echo "JPG size: " . filesize($jpgPath) . " bytes\n";
    
    // Also test 80% quality
    $im2 = imagecreatefrompng($source);
    $jpg80Path = 'public/assets/images/staff_classroom_teacher_opt.jpg';
    imagejpeg($im2, $jpg80Path, 80);
    imagedestroy($im2);
    echo "JPG 80 size: " . filesize($jpg80Path) . " bytes\n";
} else {
    echo "Failed to load PNG\n";
}
