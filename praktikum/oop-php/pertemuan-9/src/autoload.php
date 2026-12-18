<?php

declare(strict_types=1);

use App\Core\Psr4Autoloader;

require_once __DIR__ . '/Core/Psr4Autoloader.php';
require_once __DIR__ . '/Helper/GlobalFunctions.php';

/**
 * Bootstrap autoloader PSR-4 tanpa dependency agar praktikum bisa langsung
 * dijalankan dengan `php demo.php` maupun `composer demo`.
 */
$baseProject = dirname(__DIR__);

$loader = new Psr4Autoloader();
$loader->addNamespace('App\\', __DIR__);
$loader->addNamespace('Payment\\', $baseProject . '/packages/payment/src');
$loader->addNamespace('Accounting\\', $baseProject . '/packages/accounting/src');
$loader->register();

return $loader;
