<?php
// Iniciar sesión en todas las páginas que incluyan este archivo
session_start();

$host = 'localhost';
$nombre_bd = 'shop_db';
$usuario_bd = 'root'; 
$clave_bd = '';     

try {
    $conexion = new PDO("mysql:host=$host;dbname=$nombre_bd", $usuario_bd, $clave_bd);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->exec("SET NAMES 'utf8'");
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Función auxiliar para formatear euros en PHP
function formatoEuro($cantidad) {
    return number_format($cantidad, 2, ',', '.') . " €";
}
?>