<?php
header('Content-Type: text/plain');

$paths = [
    'Base Path' => realpath(__DIR__ . '/../portfolio'),
    'Bootstrap Cache' => realpath(__DIR__ . '/../portfolio/bootstrap/cache'),
    'Storage Path' => realpath(__DIR__ . '/../portfolio/storage'),
    'Framework Path' => realpath(__DIR__ . '/../portfolio/storage/framework'),
    'Views Path' => realpath(__DIR__ . '/../portfolio/storage/framework/views'),
    'Sessions Path' => realpath(__DIR__ . '/../portfolio/storage/framework/sessions'),
    'Cache Path' => realpath(__DIR__ . '/../portfolio/storage/framework/cache'),
];

echo "--- Directory Realpaths ---\n";
foreach ($paths as $name => $path) {
    echo "$name: " . ($path ? $path : "NOT FOUND (realpath failed)") . "\n";
}

echo "\n--- Writable Check ---\n";
foreach ($paths as $name => $path) {
    if ($path) {
        echo "$name is writable: " . (is_writable($path) ? "YES" : "NO") . "\n";
        echo "$name is readable: " . (is_readable($path) ? "YES" : "NO") . "\n";
    }
}

echo "\n--- PHP User ---\n";
echo "PHP User: " . get_current_user() . "\n";
echo "PHP Process UID: " . posix_getuid() . "\n";
