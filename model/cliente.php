<?php
// (Este archivo se llama desde el controlador, que ya incluye 'conexion.php')

class Cliente {
    
    private $db;

    public function __construct() {
        // Obtenemos la conexión PDO
        $this->db = Conexion::conectar();
    }

    /**
     * Registra un nuevo cliente en la base de datos
     */
    public function registrarCliente($nombre, $usuario, $contrasena) {
        
        // 1. Verificar si el usuario ya existe
        $stmt_check = $this->db->prepare("SELECT idCliente FROM CLIENTE WHERE usuario = :usuario");
        $stmt_check->bindParam(':usuario', $usuario);
        $stmt_check->execute();
        
        if ($stmt_check->fetch()) {
            // Si fetch() encuentra algo, el usuario ya existe
            throw new Exception("El nombre de usuario ya está registrado.");
        }

        // 2. Encriptar la contraseña (¡Importante!)
        $hash_contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

        // 3. Insertar el nuevo cliente
        $sql = "INSERT INTO CLIENTE (nombre, usuario, contrasena) 
                VALUES (:nombre, :usuario, :hash)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':hash', $hash_contrasena);
        
        if (!$stmt->execute()) {
            throw new Exception("Error al crear la cuenta.");
        }
        
        // Retornamos el ID del cliente que acabamos de crear
        return $this->db->lastInsertId();
    }
}
?>