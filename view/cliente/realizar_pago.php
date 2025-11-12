<?php
session_start();
require_once '../../model/conexion.php';

// Verificamos si hay un pedido pendiente de pago en la sesión
if (!isset($_SESSION['idPedidoNuevo'])) {
    // Si no hay pedido, lo mandamos al inicio
    header("Location: ../../index.php");
    exit();
}

$idPedido = $_SESSION['idPedidoNuevo'];
$conexion = Conexion::conectar();

// Obtenemos el total del pedido
$stmt = $conexion->prepare("SELECT total FROM PEDIDO WHERE idPedido = :id");
$stmt->bindParam(':id', $idPedido);
$stmt->execute();
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    // Si el pedido no existe, lo mandamos al inicio
    header("Location: ../../index.php");
    exit();
}
$total_a_pagar = $pedido['total'];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Pago - Taquería Los Portales</title>
    <link href="https://fonts.googleapis.com/css2?family=Mukta+Malar:wght@600;800&family=Mukta+Vaani:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body class="public-page">

    <div class="cliente-form-container">
        <div class="form-image-side" style="background-image: url('../../assets/img/tacos-vertical.jpg');">
            </div>

        <div class="form-content-side">
            <div class="form-header">
                <a href="realizar_pedido.php" class="btn-back">←</a> 
                <div class="logo">TAQUERÍA LOS PORTALES</div>
            </div>
            
            <h2>Pago</h2> <h3>Total a Pagar: $<?php echo number_format($total_a_pagar, 2); ?></h3>

            <form action="#" method="POST">
                <div class="form-group">
                    <label for="numero_tarjeta">Número de tarjeta:</label> <input type="text" id="numero_tarjeta" name="numero_tarjeta">
                </div>
                
                <div class="form-group">
                    <label for="nombre_tarjeta">Nombre en la tarjeta:</label> <input type="text" id="nombre_tarjeta" name="nombre_tarjeta">
                </div>

                <div class="paypal-logo">
                    [cite_start]PayPal [cite: 589]
                </div>
                
                <div class="form-actions-pago">
                    <button type="submit" class="btn-ordenar-pagar">Ordenar y pagar</button> <a href="cancelar_pedido.php?id=<?php echo $idPedido; ?>" class="btn-cancelar-cliente">Cancelar</a> </div>
            </form>
        </div>
    </div>

</body>
</html>