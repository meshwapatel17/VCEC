<?php
$zip = new ZipArchive();
if ($zip->open('admin_views_latest.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    $dir = new RecursiveDirectoryIterator('resources/views/Admin/');
    $ite = new RecursiveIteratorIterator($dir);
    foreach ($ite as $file) {
        if (!$file->isDir()) {
            $zip->addFile($file->getPathname(), str_replace('\\', '/', $file->getPathname()));
        }
    }
    if (file_exists('routes/web.php')) {
        $zip->addFile('routes/web.php', 'routes/web.php');
    }
    if (file_exists('resources/routes/web.php')) {
        $zip->addFile('resources/routes/web.php', 'resources/routes/web.php');
    }
    $zip->close();
    echo "Created admin_views_latest.zip successfully.\n";
} else {
    echo "Failed to create zip file.\n";
}
