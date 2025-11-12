<?php require_once 'template_header.php'; ?>

    <h1>Pedidos</h1> <a href="nuevo_pedido.php" class="btn-nuevo">+ Nuevo pedido</a> <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Productos (Resumen)</th> 
                    <th>Total</th>
                    <th>Estado</th> <th>Acciones</th> </tr>
            </thead>
            <tbody>
                <?php
                    // Funcionalidad: Consultar pedidos de la BD
                    $stmt = $conexion->query("SELECT * FROM PEDIDO ORDER BY fecha DESC LIMIT 10");
                    while ($pedido = $stmt->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($pedido['idPedido']); ?></td>
                    <td><?php echo htmlspecialchars($pedido['nombreClientePedido'] ?? 'N/A'); ?></td>
                    <td>(Resumen de productos iría aquí)</td>
                    <td>$<?php echo htmlspecialchars($pedido['total']); ?></td>
                    <td>
                        <?php if ($pedido['estado'] == 'Pendiente'): ?>
                            <span class="status-pendiente">Pendiente</span>
                        <?php elseif ($pedido['estado'] == 'Pagado'): ?>
                            <span class="status-pagado">Pagado</span>
                        <?php else: ?>
                            <span><?php echo htmlspecialchars($pedido['estado']); ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="#">Ver</a>
                        <a href="#">Eliminar</a>
                    </td>
                </tr>
                <?php } ?>
                
                <tr>
                    <td>01</td>
                    <td>Juan</td>
                    <td>Pastor</td>
                    <td>$380</td>
                    <td><span class="status-pendiente">Pendiente</span></td>
                    <td><a href="#">Ver</a> <a href="#">Eliminar</a></td>
                </tr>
                <tr>
                    <td>02</td>
                    <td>Carlos</td>
                    <td>Bistec</td>
                    <td>$560</td>
                    <td><span class="status-pagado">Pagado</span></td>
                    <td><a href="#">Ver</a> <a href="#">Eliminar</a></td>
                </tr>

            </tbody>
        </table>
    </div>

<?php require_once 'template_footer.php'; // (Solo contendría </main> </body> </html>) ?>