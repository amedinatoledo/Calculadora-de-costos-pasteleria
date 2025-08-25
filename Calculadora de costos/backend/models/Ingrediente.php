<?php
class Ingrediente {
    private $conn;
    private $table_name = "ingredientes";

    public $id;
    public $nombre;
    public $cantidad_comprada;
    public $unidad;
    public $costo_total;
    public $imagen;
    public $enlace;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crearIngrediente() {
        $query = "INSERT INTO " . $this->table_name . " (nombre, cantidad_comprada, unidad, costo_total, imagen, enlace) 
                  VALUES (:nombre, :cantidad_comprada, :unidad, :costo_total, :imagen, :enlace)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":cantidad_comprada", $this->cantidad_comprada);
        $stmt->bindParam(":unidad", $this->unidad);
        $stmt->bindParam(":costo_total", $this->costo_total);
        $stmt->bindParam(":imagen", $this->imagen);
        $stmt->bindParam(":enlace", $this->enlace);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function obtenerIngredientes() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>
