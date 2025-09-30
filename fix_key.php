<?php

$envFile = __DIR__ . '/.env';
$key = 'base64:/4MhYmGqisjVed+IR1KX/Q8J0jsZB+qOcyJGFLFmYYMw=';

// Read the current .env content
$content = file_exists($envFile) ? file_get_contents($envFile) : '';

// Update or add the APP_KEY
if (preg_match('/^APP_KEY=/m', $content)) {
    $content = preg_replace('/^APP_KEY=.*$/m', "APP_KEY=$key", $content);
} else {
    $content .= "\nAPP_KEY=$key\n";
}

// Write the content back to .env
file_put_contents($envFile, $content);

echo "Application key has been set in .env file.\n";
