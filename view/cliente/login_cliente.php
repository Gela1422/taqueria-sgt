<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGT - Inicio de Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Mukta+Malar:wght@600;800&family=Mukta+Vaani:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="login-container">
        <div class="login-box">
            <h2>Inicio de Sesión</h2>
            
            <form action="cliente.php" method="POST">

                <input type="hidden" name="accion" value="login">
                
                <div class="input-group">
                    <label for="usuario">Usuario</label> 
                    <input type="text" id="usuario" name="usuario" required>
                </div>
                <div class="input-group">
                    <label for="contrasena">Contraseña</label> 
                    <input type="password" id="contrasena" name="contrasena" required>
                </div>

                <?php if (isset($error)): ?>
                    <p style="color: yellow;"><?php echo $error; ?></p>
                <?php endif; ?>

                <button type="submit" class="btn-login">Iniciar sesión</button> 
            </form>
            
            <div style="margin-top: 1rem; color: white;">
                ¿No tienes cuenta? <a href="cliente.php?vista=registrar" style="color: white; font-weight: bold;">Regístrate</a>
            </div>
        </div>
    </div>

</body>
</html>