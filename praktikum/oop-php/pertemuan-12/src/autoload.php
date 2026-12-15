<?php

declare(strict_types=1);

/**
 * Autoloader kecil tanpa dependency agar praktikum bisa langsung dijalankan
 * dengan `php demo.php` meskipun Composer belum diinstal.
 */
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});
