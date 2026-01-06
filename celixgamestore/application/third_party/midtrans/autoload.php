<?php

// Check if Composer autoloader exists and require it
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// Custom autoloader for Midtrans classes
spl_autoload_register(function ($class) {
    if (strpos($class, 'Midtrans') !== 0) {
        return;
    }

    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
