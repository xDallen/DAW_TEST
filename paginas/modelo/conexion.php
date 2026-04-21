<?php
// Crear una clase conexión
class Conexion {
    // Atributos para la conexión
    private $usuario = "root";
    private $password = "";
    private $servidor = "localhost";
    private $base = "bd_ventas_ds500";

    // Método para conectar a la BD
    public function Conectar() {
        // Iniciar el controlador de errores
        try {
            $cnx = new PDO("mysql:host=$this->servidor; dbname=$this->base;", 
                            $this->usuario, $this->password);
            
            $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Retornar la conexión
            return $cnx;
        } catch (PDOException $ex) {
            echo "Hubo un error: " . $ex->getMessage();
        }
    }
}