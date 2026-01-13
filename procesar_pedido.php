<?php
require 'includes/db.php';

if (!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// 1. Recibir datos del formulario (Input Hidden)
$jsonCarrito = $_POST['datos_carrito'] ?? '[]';
$total = $_POST['total_calculado'] ?? 0;

// 2. Decodificar JSON a Array PHP
$items = json_decode($jsonCarrito, true);

if (empty($items)) {
    die("Error: El carrito está vacío");
}

// 3. Validar seguridad (Opcional pero recomendado: recalcular total en servidor)
// Para este ejercicio confiamos en el total enviado o lo recalculamos simple:
// $total = 0; foreach($items as $i) $total += $i['precio'] * $i['cantidad'];

// 4. Guardar en Base de Datos
$stmt = $conexion->prepare("INSERT INTO pedidos (usuario_id, total, items_json) VALUES (?, ?, ?)");
$stmt->execute([$_SESSION['usuario_id'], $total, $jsonCarrito]);

// 5. Redirigir
header("Location: tienda.php?mensaje=exito");
exit;
?>