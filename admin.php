<?php
require 'includes/db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado. <a href='index.php'>Volver</a>");
}

$sql = "SELECT pedidos.*, usuarios.usuario 
        FROM pedidos 
        JOIN usuarios ON pedidos.usuario_id = usuarios.id 
        ORDER BY fecha DESC";
$stmt = $conexion->query($sql);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin Monolito</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <!-- HEADER CORREGIDO -->
        <header class="navegacion">
            <strong>Panel Admin</strong>
            <div>
                <!-- Enlace a la tienda -->
                <a href="tienda.php" style="margin-right: 15px; text-decoration: none; color: #007bff;">Ir a Tienda</a>
                <!-- Botón Salir -->
                <a href="logout.php" class="btn-secundario">Salir</a>
            </div>
        </header>

        <h2>Listado de Pedidos</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Total</th>
                    <th>Fecha</th>
                    <th>Detalles</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pedidos as $p): ?>
                    <?php 
                        $items = json_decode($p['items_json'], true);
                        $detalles = [];
                        if(is_array($items)){
                            foreach($items as $item) {
                                $detalles[] = $item['cantidad'] . "x " . $item['nombre'];
                            }
                        }
                        $textoDetalle = implode(", ", $detalles);
                    ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['usuario']); ?></td>
                        <td><?php echo formatoEuro($p['total']); ?></td>
                        <td><?php echo $p['fecha']; ?></td>
                        <td><small><?php echo htmlspecialchars($textoDetalle); ?></small></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>