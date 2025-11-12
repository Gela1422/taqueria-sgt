<?php
session_start();
require_once 'model/conexion.php';
require_once 'controller/cliente_controller.php';
// Incluimos el nuevo modelo que vamos a crear
require_once 'model/cliente.php'; 

$controlador = new ClienteController();

// Comprobamos si se está enviando un formulario
if (isset($_POST['accion'])) {

    switch ($_POST['accion']) {
        case 'login':
            $controlador->login();
            break;
        case 'registrar':
            $controlador->registrar();
            break;
    }

} else if (isset($_GET['vista'])) {
    
    // Para mostrar la vista de registro si no hay formulario
    if ($_GET['vista'] == 'registrar') {
        $controlador->mostrarRegistro();
    } else {
        $controlador->mostrarLogin();
    }

} else {
    // Por defecto, mostrar el login
    $controlador->mostrarLogin();
}
?>