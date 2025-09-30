<?php
$logFile = __DIR__ . '/storage/logs/laravel.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $lastLines = array_slice($lines, -50); // Get last 50 lines
    echo "=== DERNIÈRES LIGNES DU FICHIER DE LOG ===\n\n";
    foreach ($lastLines as $line) {
        echo $line;
    }
} else {
    echo "Le fichier de log n'existe pas.";
}
