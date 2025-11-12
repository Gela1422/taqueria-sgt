<?php
// Usaremos este archivo también para el modelo simple por ahora
class AdminController {

    public function mostrarLogin() {
        // Carga la VISTA de login
        require_once 'view/admin/login.php';
    }

    public function login() {
        $conexion = Conexion::conectar();
        
        // AÑADIMOS trim() PARA LIMPIAR ESPACIOS EN BLANCO
        $usuario = trim($_POST['usuario']);
        $contrasena = trim($_POST['contrasena']);

        // RS-001: Autenticación [cite: 210]
        $stmt = $conexion->prepare("SELECT * FROM ADMINISTRADOR WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($contrasena, $admin['contrasena'])) {
            // Contraseña correcta!
            $_SESSION['admin_id'] = $admin['idAdmin'];
            $_SESSION['admin_nombre'] = $admin['nombre'];
            
            // Redirigir a la pantalla de bienvenida [cite: 471]
            header("Location: view/admin/pedidos.php"); // Lo mandamos directo a pedidos por practicidad
            exit();
        } else {
            // Error
            $error = "Usuario o contraseña incorrectos.";
            require_once 'view/admin/login.php'; // Recargar vista de login con error
        }
    }
}
?>