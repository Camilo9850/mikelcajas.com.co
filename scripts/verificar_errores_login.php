<?php

// Script para revisar errores en el log de PHP
// Cambia la ruta si tu log está en otro lugar
$logPath = __DIR__.'/../../../../../../xampp/php/logs/php_error_log';

if (! file_exists($logPath)) {
    echo "No se encontró el archivo de log: $logPath\n";
    exit(1);
}

$lines = file($logPath);
if (! $lines) {
    echo "No se pudo leer el archivo de log.\n";
    exit(1);
}

// Buscar líneas relevantes de login
foreach ($lines as $line) {
    if (strpos($line, 'Login') !== false) {
        echo $line;
    }
}

echo "\n--- Fin de búsqueda ---\n";
