<?php
require 'includes/db.php';

/*
Sobre esta aplicación, tener en cuenta:
- Hibridación: Es una app monolítica (PHP genera el HTML), pero incrustamos 
interactividad moderna (JS) para el carrito para no recargar la página cada 
vez que añadimos un producto.
- Paso de datos PHP -> JS: Observa cómo en tienda.php usamos data-id y data-precio.
Es la forma estándar de comunicar el Backend con el Frontend sin usar API JSON.
- Paso de datos JS -> PHP: Observa el input type="hidden". JS serializa 
el objeto (array) a texto (JSON string) y PHP lo recibe como si fuera un 
campo de texto normal y lo vuelve a convertir a array.
*/

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $conexion->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="contenedor">
        <!-- HEADER CORREGIDO -->
        <header class="navegacion">
            <strong>Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
            <!-- Botón Cerrar Sesión -->
            <a href="logout.php" class="btn-secundario">Cerrar Sesión</a>
        </header>

        <?php if(isset($_GET['mensaje'])): ?>
            <div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:20px; border-radius:4px;">
                ¡Pedido realizado con éxito!
            </div>
        <?php endif; ?>

        <main class="layout-tienda">
            <section class="columna-productos">
                <h2>Productos</h2>
                <div id="lista-productos" class="grid-productos">
                    <?php foreach($productos as $p): ?>
                        <div class="tarjeta">
                            <h3><?php echo htmlspecialchars($p['nombre']); ?></h3>
                            <p class="precio"><?php echo formatoEuro($p['precio']); ?></p>
                            <button class="btn-agregar" 
                                    data-id="<?php echo $p['id']; ?>" 
                                    data-nombre="<?php echo htmlspecialchars($p['nombre']); ?>" 
                                    data-precio="<?php echo $p['precio']; ?>">
                                Añadir
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <aside class="columna-carrito">
                <h2>Mi Carrito</h2>
                <div id="items-carrito">Vacío</div>
                <h3>Total: <span id="total-carrito">0,00 €</span></h3>
                
                <form id="form-pedido" action="procesar_pedido.php" method="POST">
                    <input type="hidden" name="datos_carrito" id="input-carrito-json">
                    <input type="hidden" name="total_calculado" id="input-total">
                    <button type="button" id="btn-comprar">Finalizar Compra</button>
                </form>
            </aside>
        </main>
    </div>
    <script src="js/tienda.js"></script>
</body>
</html>