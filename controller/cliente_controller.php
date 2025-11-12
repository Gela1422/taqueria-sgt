<?php
// (Este controlador se llama desde cliente.php, que ya inicia la sesión)
require_once 'model/conexion.php';
// (El modelo Cliente ya se incluye en cliente.php)

class ClienteController {

    // --- Función de Login (ya existe) ---
    public function mostrarLogin() {
        // Carga la VISTA de login del cliente
        require_once 'view/cliente/login_cliente.php';
    }

    // --- Función de Login (ya existe) ---
    public function login() {
        $conexion = Conexion::conectar();
        $usuario = trim($_POST['usuario']);
        $contrasena = trim($_POST['contrasena']);

        $stmt = $conexion->prepare("SELECT * FROM CLIENTE WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cliente && password_verify($contrasena, $cliente['contrasena'])) {
            $_SESSION['cliente_id'] = $cliente['idCliente'];
            $_SESSION['cliente_nombre'] = $cliente['nombre'];
            
            // Redirigir a la pantalla de "Realizar Pedido"
            header("Location: view/cliente/realizar_pedido.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos.";
            require_once 'view/cliente/login_cliente.php';
        }
    }

    // --- NUEVA FUNCIÓN DE REGISTRO ---
    public function mostrarRegistro() {
        // Carga la VISTA de registro
        require_once 'view/cliente/registro_cliente.php';
    }

    // --- NUEVA FUNCIÓN DE REGISTRO ---
    public function registrar() {
        $clienteModel = new Cliente();
        
        $nombre = trim($_POST['nombre']);
        $usuario = trim($_POST['usuario']);
        $contrasena = trim($_POST['contrasena']);

        // Validaciones simples
        if (empty($nombre) || empty($usuario) || empty($contrasena)) {
            $error = "Todos los campos son obligatorios.";
            header("Location: cliente.php?vista=registrar&error=" . urlencode($error));
            exit();
        }

        try {
            // 1. Intentar registrar al cliente (el modelo hace el trabajo)
            $nuevoId = $clienteModel->registrarCliente($nombre, $usuario, $contrasena);

            // 2. ¡Éxito! Iniciar sesión automáticamente
            $_SESSION['cliente_id'] = $nuevoId;
            $_SESSION['cliente_nombre'] = $nombre;

            // 3. Redirigir a la página de pedidos
            header("Location: view/cliente/realizar_pedido.php");
            exit();

        } catch (Exception $e) {
            // 4. Manejar errores (ej. usuario ya existe)
            $error = $e->getMessage();
            header("Location: cliente.php?vista=registrar&error=" . urlencode($error));
            exit();
        }
    }
}
?>