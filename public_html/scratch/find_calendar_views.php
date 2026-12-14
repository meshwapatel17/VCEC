<?php
$dir = __DIR__ . '/../resources/views';

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
foreach ($iterator as $file) {
    if ($file->isFile() && substr($file->getFilename(), -10) === '.blade.php') {
        $content = file_get_contents($file->getPathname());
        if (stripos($content, 'holiday') !== false && (stripos($content, 'calendar') !== false || stripos($content, 'calander') !== false)) {
            // Find lines
            $lines = explode("\n", $content);
            foreach ($lines as $i => $line) {
                if (stripos($line, 'holiday') !== false && (stripos($line, 'calendar') !== false || stripos($line, 'calander') !== false)) {
                    $rel = str_replace(dirname(__DIR__) . DIRECTORY_SEPARATOR, '', $file->getPathname());
                    echo "$rel:" . ($i + 1) . " " . trim($line) . "\n";
                }
            }
        }
    }
}
