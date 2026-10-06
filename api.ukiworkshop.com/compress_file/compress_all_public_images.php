<?php

require __DIR__ . '/../vendor/autoload.php';

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

// Path ke root public storage
$rootDir = __DIR__ . '/../storage/app/public';

$manager = new ImageManager(new Driver());

// Rekap hasil
$success = 0;
$notFound = 0;
$skipped = 0;

// Fungsi rekursif scan folder
function scanAndCompress($dir, $manager, &$success, &$skipped) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $fullPath = $dir . '/' . $file;
        if (is_dir($fullPath)) {
            scanAndCompress($fullPath, $manager, $success, $skipped);
        } else {
            $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
            if ($ext === 'jpg' || $ext === 'jpeg') {
                try {
                    $image = $manager->read($fullPath);
                    $compressed = $image->toJpeg(35); // Kompres kualitas 35
                    file_put_contents($fullPath, $compressed);
                    echo "Kompres: $fullPath\n";
                    $success++;
                } catch (\Exception $e) {
                    echo "Gagal kompres $fullPath: " . $e->getMessage() . "\n";
                    $skipped++;
                }
            } else {
                // File selain jpg/jpeg dilewati
                $skipped++;
            }
        }
    }
}

// Mulai proses
scanAndCompress($rootDir, $manager, $success, $skipped);

echo "\n=== Rekap Kompres ===\n";
echo "Berhasil kompres: $success file\n";
echo "File dilewati (bukan jpg/jpeg/error): $skipped file\n";
echo "Selesai batch kompres.\n";