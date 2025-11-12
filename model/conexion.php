<?php
class Conexion {
    public static function conectar() {
        $servidor = "localhost";
        $usuario = "root"; // Tu usuario de MySQL
        $password = ""; // Tu contraseña de MySQL
        $db = "taqueria_sgt";

        try {
            $conexion = new PDO("mysql:host=$servidor;dbname=$db", $usuario, $password);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexion;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>