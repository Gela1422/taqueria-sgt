<?php
session_start();
// Seguridad simple: si no hay sesión, regresa al login
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../admin.php");
    exit();
}
// Incluimos la conexión para futuras consultas
require_once '../../model/conexion.php';
$conexion = Conexion::conectar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - SGT</title>
    <link href="https://fonts.googleapis.com/css2?family=Mukta+Malar:wght@600;800&family=Mukta+Vaani:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    
    <header class="admin-header">
        <div>TAQUERÍA LOS PORTALES</div>
        <div>
            <span><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></span>
        </div>
    </header>

    <nav class="admin-sidebar">
        <div class="logo">
            TAQUERÍA<br>LOS PORTALES
        </div>
        
        <?php
        // ----------------------------------------------------
        // --- ESTA ES LA PARTE NUEVA QUE TE FALTABA ---
        // Obtenemos el nombre del archivo actual para el menú activo
        $paginaActual = basename($_SERVER['PHP_SELF']);
        // ----------------------------------------------------
        ?>
        
        <div class="menu">
            <a href="pedidos.php" class="<?php echo ($paginaActual == 'pedidos.php' || $paginaActual == 'nuevo_pedido.php') ? 'active' : ''; ?>">Pedidos</a>
            
            <a href="reportes.php" class="<?php echo ($paginaActual == 'reportes.php') ? 'active' : ''; ?>">Reportes</a>
            
            <a href="pagos.php" class="<?php echo ($paginaActual == 'pagos.php') ? 'active' : ''; ?>">Pagos</a>
            
            <a href="salir.php">Salir</a>
        </div>
    </nav>

    <main class="admin-content">