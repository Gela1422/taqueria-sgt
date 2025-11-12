<?php 
require_once 'template_header.php'; 

/*
 * INICIO DE LÓGICA DE REPORTES
 * (Funcionalidad simple por ahora)
 */

// 1. Obtener totales (Mockup 17)
$stmt_totales = $conexion->query("
    SELECT 
        COUNT(*) AS total_pedidos, 
        SUM(total) AS ingresos_totales 
    FROM PEDIDO 
    WHERE estado = 'Pagado'
");
$totales = $stmt_totales->fetch(PDO::FETCH_ASSOC);

// 2. Obtener detalles de pedidos (Mockup 17)
$stmt_pedidos = $conexion->query("
    SELECT idPedido, nombreClientePedido, total, fecha, estado 
    FROM PEDIDO 
    ORDER BY fecha DESC 
    LIMIT 10
");
$pedidos = $stmt_pedidos->fetchAll(PDO::FETCH_ASSOC);

?>

    <h1>Reportes</h1> <div class="report-filters">
        <form action="reportes.php" method="GET">
            <div class="form-group">
                <label for="fecha_desde">Desde</label> <input type="date" id="fecha_desde" name="fecha_desde">
            </div>
            <div class="form-group">
                <label for="fecha_hasta">Hasta</label> <input type="date" id="fecha_hasta" name="fecha_hasta">
            </div>
            <button type="submit" class="btn-generar">Generar Reporte</button> </form>
    </div>

    <div class="report-summary">
        <div class="summary-box">
            <div class="value"><?php echo $totales['total_pedidos'] ?? 0; ?></div> <div class="label">Total de pedidos (Pagados)</div>
        </div>
        <div class="summary-box">
            <div class="value">$<?php echo number_format($totales['ingresos_totales'] ?? 0, 2); ?></div> <div class="label">Ingresos Totales</div>
        </div>
    </div>

    <div class="table-container">
        <h3>Detalles de pedidos</h3> <table>
            <thead>
                <tr>
                    <th>ID</th> <th>Cliente</th> <th>Total</th> <th>Fecha</th> <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td><?php echo htmlspecialchars($pedido['idPedido']); ?></td>
                    <td><?php echo htmlspecialchars($pedido['nombreClientePedido']); ?></td>
                    <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($pedido['fecha'])); ?></td> <td>
                        <?php if ($pedido['estado'] == 'Pendiente'): ?>
                            <span class="status-pendiente">Pendiente</span>
                        <?php elseif ($pedido['estado'] == 'Pagado'): ?>
                            <span class="status-pagado">Pagado</span>
                        <?php else: ?>
                            <span><?php echo htmlspecialchars($pedido['estado']); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>

                <?php if (empty($pedidos)): ?>
                <tr>
                    <td colspan="5">No hay pedidos registrados todavía.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php require_once 'template_footer.php'; ?>