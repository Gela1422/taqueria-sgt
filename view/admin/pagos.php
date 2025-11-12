<?php 
require_once 'template_header.php'; 

/*
 * INICIO DE LÓGICA DE PAGOS
 * (Funcionalidad simple por ahora)
 */

// Consultamos los pagos uniéndolos con el pedido
// para obtener el nombre del cliente.
$stmt_pagos = $conexion->query("
    SELECT 
        pago.idPago,
        pedido.nombreClientePedido,
        pago.monto,
        pago.metodo,
        pago.fechaPago
    FROM PAGO AS pago
    JOIN PEDIDO AS pedido ON pago.idPedido = pedido.idPedido
    ORDER BY pago.fechaPago DESC
");
$pagos = $stmt_pagos->fetchAll(PDO::FETCH_ASSOC);

?>

    <h1>Pagos recibidos</h1> <div class="report-filters">
        <form action="pagos.php" method="GET">
            <div class="form-group">
                <label for="fecha_desde">Fecha</label> <input type="date" id="fecha_desde" name="fecha_desde">
            </div>
            <button type="submit" class="btn-filtrar">Filtrar</button> </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th> <th>Cliente</th> <th>Monto</th> <th>Fecha</th> <th>Estado</th> </tr>
            </thead>
            <tbody>
                <?php foreach ($pagos as $pago): ?>
                <tr>
                    <td><?php echo htmlspecialchars($pago['idPago']); ?></td>
                    <td><?php echo htmlspecialchars($pago['nombreClientePedido']); ?></td>
                    <td>$<?php echo number_format($pago['monto'], 2); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($pago['fechaPago'])); ?></td>
                    <td>
                        <span class="status-pagado">Pagado</span> </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($pagos)): ?>
                <tr>
                    <td colspan="5">No se han recibido pagos todavía.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php require_once 'template_footer.php'; ?>