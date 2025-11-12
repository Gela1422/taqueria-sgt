<?php
session_start();
require_once '../model/conexion.php';
require_once '../model/pedido.php';

// Verificamos que la acción esté definida
if (isset($_POST['accion'])) {
    
    $pedidoModel = new Pedido();

    switch ($_POST['accion']) {
        
        case 'crear_cliente':
            // 1. Recoger datos del formulario
            $idProducto = $_POST['idProducto'];
            $cantidad = (int)$_POST['cantidad'];
            
            // 2. ¡ACTUALIZADO! Obtenemos los datos del cliente desde la SESIÓN.
            // Esto es más seguro y asegura que el usuario está logueado.
            if (!isset($_SESSION['cliente_id'])) {
                // Doble chequeo de seguridad
                header("Location: ../../cliente.php?error=nologin");
                exit();
            }
            $nombreCliente = $_SESSION['cliente_nombre'];
            $idCliente = $_SESSION['cliente_id']; // Sabemos que no es null
            
            // 3. Pedir al modelo que calcule el total
            $precioProducto = $pedidoModel->obtenerPrecioProducto($idProducto);
            $totalPedido = $precioProducto * $cantidad;
            $subtotalDetalle = $totalPedido;

            try {
                // 4. Pedir al modelo que inserte el pedido
                //    (Ahora pasamos el idCliente, que SIEMPRE tiene un valor)
                $idNuevoPedido = $pedidoModel->crearPedido(
                    $nombreCliente, 
                    $totalPedido,
                    $idCliente
                );
                
                // 5. Pedir al modelo que inserte el detalle
                $pedidoModel->crearDetallePedido(
                    $idNuevoPedido, 
                    $idProducto, 
                    $cantidad, 
                    $subtotalDetalle
                );

                // 6. GUARDAR EL ID DEL PEDIDO EN SESIÓN
                $_SESSION['idPedidoNuevo'] = $idNuevoPedido;

                // 7. Redirigir a la PÁGINA DE PAGO
                header("Location: ../view/cliente/realizar_pago.php");
                exit();

            } catch (Exception $e) {
                // Manejo de error
                header("Location: ../view/cliente/realizar_pedido.php?error=1");
                exit();
            }
            break;

        /*
         * NUEVO CÓDIGO PARA EL CLIENTE
         */
        case 'crear_cliente':
            // 1. Recoger datos del formulario del cliente
            $nombreCliente = trim($_POST['nombreClientePedido']);
            $idProducto = $_POST['idProducto'];
            $cantidad = (int)$_POST['cantidad'];
            
            // 2. Pedir al modelo que calcule el total
            $precioProducto = $pedidoModel->obtenerPrecioProducto($idProducto);
            $totalPedido = $precioProducto * $cantidad;
            $subtotalDetalle = $totalPedido;

            try {
                // 3. Pedir al modelo que inserte el pedido
                $idNuevoPedido = $pedidoModel->crearPedido(
                    $nombreCliente, 
                    $totalPedido
                );
                
                // 4. Pedir al modelo que inserte el detalle
                $pedidoModel->crearDetallePedido(
                    $idNuevoPedido, 
                    $idProducto, 
                    $cantidad, 
                    $subtotalDetalle
                );

                // 5. GUARDAR EL ID DEL PEDIDO EN SESIÓN
                //    para que la página de pago sepa qué cobrar.
                $_SESSION['idPedidoNuevo'] = $idNuevoPedido;

                // 6. Redirigir a la PÁGINA DE PAGO
                header("Location: ../view/cliente/realizar_pago.php");
                exit();

            } catch (Exception $e) {
                // Manejo de error (simple por ahora)
                header("Location: ../view/cliente/realizar_pedido.php?error=1");
                exit();
            }
            break;
            
    } // Fin del switch
} else {
    // Si no hay acción, redirigir
    header("Location: ../view/admin/pedidos.php");
    exit();
}
?>