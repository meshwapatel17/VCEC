<?php
$base64 = trim(file_get_contents('scratch/bg_base64.txt'));
echo "Base64 length: " . strlen($base64) . "\n";
echo "First 50 chars: " . substr($base64, 0, 50) . "\n";
echo "Last 50 chars: " . substr($base64, -50) . "\n";
