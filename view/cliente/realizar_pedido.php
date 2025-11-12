<?php
// ¡ACTUALIZADO! Esta página ahora REQUIERE inicio de sesión.
session_start();
require_once '../../model/conexion.php';

// --- NUEVO BLOQUE DE SEGURIDAD ---
// Si no hay sesión de CLIENTE, se redirige al login de cliente.
if (!isset($_SESSION['cliente_id'])) {
    header("Location: ../../cliente.php?error=nologin");
    exit();
}
// ---------------------------------

$conexion = Conexion::conectar();

// Consultar productos (Rellenos)
$stmt_productos = $conexion->query("SELECT idProducto, nombre, precio FROM PRODUCTO");
$productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);

// Ya sabemos que el cliente está logueado, tomamos sus datos
$nombreCliente = $_SESSION['cliente_nombre'];
$idCliente = $_SESSION['cliente_id'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realiza tu pedido - Taquería Los Portales</title>
    <link href="https://fonts.googleapis.com/css2?family=Mukta+Malar:wght@600;800&family=Mukta+Vaani:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="public-page">

    <div class="cliente-form-container">
        <div class="form-image-side" style="background-image: url('../../assets/img/tacos-vertical.jpg');">
        </div>

        <div class="form-content-side">
            <div class="form-header">
                <a href="../../index.php" class="btn-back">←</a> 
                <div class="logo">TAQUERÍA LOS PORTALES</div>
                <a href="salir.php" class="btn-salir-cliente">Salir</a>
            </div>
            
            <h2>Realiza tu pedido</h2> 

            <h3>¡Hola, <?php echo htmlspecialchars($nombreCliente); ?>!</h3>

            <form action="../../controller/pedido_controller.php" method="POST">
                <input type="hidden" name="accion" value="crear_cliente">
                
                <div class="form-group">
                    <label for="idProducto">Relleno:</label> 
                    <select id="idProducto" name="idProducto" required>
                        <option value="">-- Seleccione un relleno --</option>
                        <?php foreach ($productos as $producto): ?>
                            <option value="<?php echo $producto['idProducto']; ?>">
                                <?php echo htmlspecialchars($producto['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cantidad">Cantidad:</label> 
                    <input type="number" id="cantidad" name="cantidad" value="1" min="1" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción de la orden (Opcional):</label> 
                    <input type="text" id="descripcion" name="descripcion" placeholder="Ej. Con todo, menos cebolla">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-siguiente">Siguiente</button> 
                </div>
            </form>
        </div>
    </div>

</body>
</html>