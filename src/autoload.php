<?php

declare(strict_types=1);

// For anyone not using Composer: require this one file and the client works.
spl_autoload_register(static function (string $class): void {
    $file = str_starts_with($class, 'RugbyApi\\') ? __DIR__ . '/' . strtr(substr($class, 9), '\\', '/') . '.php' : '';
    if ($file !== '' && is_file($file)) {
        require_once $file;
    }
});
