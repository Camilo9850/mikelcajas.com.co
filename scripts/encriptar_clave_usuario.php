<?php

// Script para encriptar la clave de un usuario específico
// Modifica el correo y la clave según el usuario que quieras actualizar

use Illuminate\Support\Facades\DB;

require_once __DIR__.'/../vendor/autoload.php';

// Configura el correo y la clave del usuario a encriptar
$correo = 'ana@ejemplo.com'; // Cambia por el correo deseado
$clavePlano = '654321';      // Cambia por la clave actual en texto plano

$claveEncriptada = password_hash($clavePlano, PASSWORD_DEFAULT);

try {
    $sql = 'UPDATE clientes SET clave = ? WHERE correo = ?';
    $affected = DB::update($sql, [$claveEncriptada, $correo]);
    if ($affected > 0) {
        echo "Clave encriptada correctamente para $correo\n";
    } else {
        echo "No se encontró el usuario o la clave ya está encriptada.\n";
    }
} catch (Exception $e) {
    echo 'Error: '.$e->getMessage()."\n";
}
