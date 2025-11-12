<?php 
require_once 'template_header.php'; 
// (Necesitamos cargar los productos para el dropdown)
$stmt_productos = $conexion->query("SELECT idProducto, nombre FROM PRODUCTO");
$productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);
?>

    <h1>Nuevo Pedido</h1> 

    <form action="../../controller/pedido_controller.php" method="POST">
        <input type="hidden" name="accion" value="crear">

        <div class="form-container">
            <div class="form-group">
                <label for="nombreClientePedido">Nombre del Cliente:</label>
                <input type="text" id="nombreClientePedido" name="nombreClientePedido" required>
            </div>
            
            <div class="form-group">
                <label for="idProducto">Producto:</label>
                <select id="idProducto" name="idProducto" required>
                    <option value="">-- Seleccione un producto --</option>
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
                <label for="descripcion">Descripción (Opcional):</label>
                <input type="text" id="descripcion" name="descripcion" placeholder="Ej. Sin cebolla">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-guardar">Guardar</button>
                <a href="pedidos.php" class="btn-cancelar">Cancelar</a>
            </div>
        </div>
    </form>

    <?php require_once 'template_footer.php'; ?>