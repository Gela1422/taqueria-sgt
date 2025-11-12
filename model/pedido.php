<?php
// (Este archivo se llama desde el controlador, que ya incluye 'conexion.php')

class Pedido {
    
    private $db;

    public function __construct() {
        // Obtenemos la conexión PDO
        $this->db = Conexion::conectar();
    }

    /**
     * Obtiene el precio de un producto específico
     */
    public function obtenerPrecioProducto($idProducto) {
        $stmt = $this->db->prepare("SELECT precio FROM PRODUCTO WHERE idProducto = :id");
        $stmt->bindParam(':id', $idProducto, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$resultado) {
            throw new Exception("Producto no encontrado.");
        }
        return (float)$resultado['precio'];
    }

    /**
     * Inserta un nuevo pedido en la tabla PEDIDO
     * [cite: 1035]
     */
    public function crearPedido($nombreCliente, $total, $idCliente = null) {
        
        $sql = "INSERT INTO PEDIDO (nombreClientePedido, total, fecha, idCliente) 
                VALUES (:nombre, :total, NOW(), :idCliente)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre', $nombreCliente);
        $stmt->bindParam(':total', $total);
        $stmt->bindParam(':idCliente', $idCliente); // Puede ser null (para invitados)
        
        if (!$stmt->execute()) {
            throw new Exception("Error al crear el pedido.");
        }
        
        // Retornamos el ID del pedido que acabamos de crear
        return $this->db->lastInsertId();
    }

    /**
     * Inserta los detalles en la tabla DETALLE_PEDIDO
     * [cite: 1042]
     */
    public function crearDetallePedido($idPedido, $idProducto, $cantidad, $subtotal) {
        $sql = "INSERT INTO DETALLE_PEDIDO (idPedido, idProducto, cantidad, subtotal) 
                VALUES (:idPedido, :idProducto, :cantidad, :subtotal)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':idPedido', $idPedido, PDO::PARAM_INT);
        $stmt->bindParam(':idProducto', $idProducto, PDO::PARAM_INT);
        $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
        $stmt->bindParam(':subtotal', $subtotal);

        if (!$stmt->execute()) {
            throw new Exception("Error al guardar el detalle del pedido.");
        }
        return true;
    }
}
?>