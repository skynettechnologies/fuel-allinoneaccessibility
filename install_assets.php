<?php
$source       = __DIR__ . '/assets';
$source_js    = __DIR__ . '/assets/js/allinoneaccessibility.js'; // single file
$docroot      = __DIR__ . '/../../../../public/';
$destination  = $docroot . 'assets/allinoneaccessibility';       // full folder copy
$destinationjs = $docroot . 'assets/js/allinoneaccessibility.js'; // single js file copy

function copy_recursive($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst, 0777, true);

    while (false !== ($file = readdir($dir))) {
        if ($file == '.' || $file == '..') continue;

        $srcPath = $src . '/' . $file;
        $dstPath = $dst . '/' . $file;

        if (is_dir($srcPath)) {
            copy_recursive($srcPath, $dstPath);
        } else {
            copy($srcPath, $dstPath);
        }
    }
    closedir($dir);
}

// Copy full assets folder
if (!is_dir($destination)) {
    copy_recursive($source, $destination);
    echo "Assets copied successfully to {$destination}\n";
} else {
    echo "Assets already exist at {$destination}!\n";
}

// Copy single JS file into public/assets/js/
if (file_exists($source_js)) {
    @mkdir(dirname($destinationjs), 0777, true);
    if (copy($source_js, $destinationjs)) {
        echo "JS file copied successfully to {$destinationjs}\n";
    } else {
        echo "Failed to copy JS file!\n";
    }
} else {
    echo "Source JS file not found: {$source_js}\n";
}
