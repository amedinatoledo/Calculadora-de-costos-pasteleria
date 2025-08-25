<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';
include_once '../models/Ingrediente.php';

$database = new Database();
$db = $database->getConnection();

$ingrediente = new Ingrediente($db);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $ingrediente->obtenerIngredientes();
    $ingredientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($ingredientes);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->nombre) && !empty($data->cantidad_comprada) && !empty($data->unidad) && !empty($data->costo_total)) {
        $ingrediente->nombre = $data->nombre;
        $ingrediente->cantidad_comprada = $data->cantidad_comprada;
        $ingrediente->unidad = $data->unidad;
        $ingrediente->costo_total = $data->costo_total;
        $ingrediente->imagen = $data->imagen ?? "";
        $ingrediente->enlace = $data->enlace ?? "";

        if ($ingrediente->crearIngrediente()) {
            echo json_encode(["message" => "Ingrediente agregado."]);
        } else {
            echo json_encode(["message" => "Error al agregar el ingrediente."]);
        }
    } else {
        echo json_encode(["message" => "Datos incompletos."]);
    }
}
?>
