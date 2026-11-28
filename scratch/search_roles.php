<?php

$paths = [
    'app' => 'c:/laragon/www/KELAS XI/chefonomics/app',
    'routes' => 'c:/laragon/www/KELAS XI/chefonomics/routes',
    'views' => 'c:/laragon/www/KELAS XI/chefonomics/resources/views',
];

$keywords = ['role', 'isAdmin', 'isSiswa', 'isGuruOrAdmin', 'admin.'];

foreach ($paths as $name => $path) {
    echo "=== Scanning {$name} ===" . PHP_EOL;
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
    foreach ($iterator as $file) {
        if ($file->isFile() && in_array($file->getExtension(), ['php'])) {
            $content = file_get_contents($file->getPathname());
            $relPath = str_replace('c:/laragon/www/KELAS XI/chefonomics/', '', str_replace('\\', '/', $file->getPathname()));
            $lines = explode("\n", $content);
            foreach ($lines as $num => $line) {
                foreach ($keywords as $kw) {
                    if (stripos($line, $kw) !== false) {
                        echo "{$relPath}:" . ($num + 1) . " -> " . trim($line) . PHP_EOL;
                        break;
                    }
                }
            }
        }
    }
}
