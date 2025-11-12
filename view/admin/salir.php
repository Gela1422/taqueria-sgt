<?php
// 1. Iniciar la sesión
// Es necesario para poder acceder a la sesión actual
session_start();

// 2. Destruir todas las variables de sesión
// Esto borra $_SESSION['admin_id'] y $_SESSION['admin_nombre']
$_SESSION = array();

// 3. Destruir la sesión completamente
// Esto elimina la cookie de sesión del navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// 4. Redirigir al login
// Lo redirigimos a admin.php, que está dos carpetas "arriba" (../../)
header("Location: ../../index.php?status=logout");
exit();
?>