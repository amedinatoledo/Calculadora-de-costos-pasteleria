<?php
class Database {
    private $host = "localhost";  // Cambia si usas otro servidor
    private $port = "5435";       // Puerto de PostgreSQL (por defecto 5432)
    private $db_name = "calculadora_costos";  // Nombre de la BD
    private $username = "postgres";  // Usuario de PostgreSQL (cuidado con el nombre)
    private $password = "123";  // Contraseña de tu BD
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
