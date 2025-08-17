<?php

// Script para encriptar claves en texto plano en la tabla clientes
require_once __DIR__.'/../vendor/autoload.php';
use Illuminate\Database\Capsule\Manager as Capsule;

// Configuración de la base de datos (ajusta según tu entorno)
$capsule = new Capsule;
$capsule->addConnection([
    'driver' => 'mysql',
    'host' => 'localhost',
    'database' => 'nombre_base_datos', // Cambia por tu base
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix' => '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

// Buscar clientes con clave en texto plano
$clientes = Capsule::table('clientes')->get();
foreach ($clientes as $cliente) {
    if (substr($cliente->clave, 0, 4) !== '$2y$') { // No está encriptada
        $claveEncriptada = password_hash($cliente->clave, PASSWORD_DEFAULT);
        Capsule::table('clientes')
            ->where('idcliente', $cliente->idcliente)
            ->update(['clave' => $claveEncriptada]);
        echo "Cliente {$cliente->correo} actualizado\n";
    }
}
echo "Proceso finalizado.\n";
