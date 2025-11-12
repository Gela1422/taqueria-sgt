<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGT - Registro de Cliente</title>
    <link href="https://fonts.googleapis.com/css2?family=Mukta+Malar:wght@600;800&family=Mukta+Vaani:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="login-container">
        <div class="login-box">
            <h2>Crear Cuenta</h2>
            
            <form action="cliente.php" method="POST">
                <input type="hidden" name="accion" value="registrar">

                <div class="input-group">
                    <label for="nombre">Nombre Completo</label> 
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                
                <div class="input-group">
                    <label for="usuario">Usuario (o email)</label> 
                    <input type="text" id="usuario" name="usuario" required>
                </div>

                <div class="input-group">
                    <label for="contrasena">Contraseña</label> 
                    <input type="password" id="contrasena" name="contrasena" required>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <p style="color: yellow;"><?php echo htmlspecialchars($_GET['error']); ?></p>
                <?php endif; ?>

                <button type="submit" class="btn-login">Registrarme</button> 
            </form>
            
            <div style="margin-top: 1rem; color: white;">
                ¿Ya tienes cuenta? <a href="cliente.php" style="color: white; font-weight: bold;">Inicia Sesión</a>
            </div>
        </div>
    </div>

</body>
</html>