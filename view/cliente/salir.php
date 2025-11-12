<?php
// 1. Iniciar la sesión
session_start();

// 2. Destruir todas las variables de sesión del CLIENTE
// (Esto borra $_SESSION['cliente_id'] y $_SESSION['cliente_nombre'])
$_SESSION = array();

// 3. Destruir la sesión completamente
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// 4. Redirigir a la PÁGINA PRINCIPAL (index.php)
// (Está dos carpetas "arriba": ../../)
header("Location: ../../index.php");
exit();
?>