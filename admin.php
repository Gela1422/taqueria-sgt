<?php
session_start();
require_once 'model/conexion.php';
require_once 'controller/admin_controller.php';

$controlador = new AdminController();

if (isset($_POST['usuario']) && isset($_POST['contrasena'])) {
    // 1. Funcionalidad: Procesar el login
    $controlador->login();
} else {
    // 2. Interfaz: Mostrar la vista de login
    $controlador->mostrarLogin();
}
?>