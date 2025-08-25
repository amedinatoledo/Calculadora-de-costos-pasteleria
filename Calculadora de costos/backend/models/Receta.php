<?php
class Receta {
    private $conn;
    private $table_name = "recetas";

    public $id;
    public $nombre;
    public $ingredientes;
    public $costo_total;
    public $precio_venta;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crearReceta() {
        $query = "INSERT INTO " . $this->table_name . " (nombre, ingredientes, costo_total, precio_venta) 
                  VALUES (:nombre, :ingredientes, :costo_total, :precio_venta)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":ingredientes", $this->ingredientes);
        $stmt->bindParam(":costo_total", $this->costo_total);
        $stmt->bindParam(":precio_venta", $this->precio_venta);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function obtenerRecetas() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>
