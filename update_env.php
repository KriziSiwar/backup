<?php

$envPath = __DIR__ . '/.env';
$envContent = file_get_contents($envPath);

// Update database configuration
$envContent = preg_replace(
    ['/DB_CONNECTION=.*/m', '/DB_HOST=.*/m', '/DB_PORT=.*/m', '/DB_DATABASE=.*/m', '/DB_USERNAME=.*/m', '/DB_PASSWORD=.*/m'],
    ['DB_CONNECTION=mysql', 'DB_HOST=127.0.0.1', 'DB_PORT=3306', 'DB_DATABASE=gardiennage_pneus', 'DB_USERNAME=root', 'DB_PASSWORD='],
    $envContent
);

file_put_contents($envPath, $envContent);

echo ".env file has been updated with database configuration.\n";
