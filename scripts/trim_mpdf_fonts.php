<?php
$dir = dirname(__DIR__) . '/vendor/mpdf/mpdf/ttfonts';
if (!is_dir($dir)) {
    exit(0);
}
foreach (glob($dir . '/*') ?: [] as $file) {
    if (is_file($file) && stripos(basename($file), 'garuda') === false) {
        @unlink($file);
    }
}
