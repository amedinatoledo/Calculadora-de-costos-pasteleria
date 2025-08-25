<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ingredientes = $_POST['ingrediente'];
    $costos = $_POST['costo'];
    $cantidades = $_POST['cantidad'];

    $costoTotal = 0;
    $detallesIngredientes = [];

    for ($i = 0; $i < count($ingredientes); $i++) {
        $costoPorIngrediente = $costos[$i] * $cantidades[$i];
        $costoTotal += $costoPorIngrediente;
        $detallesIngredientes[] = [
            'nombre' => $ingredientes[$i],
            'costo' => number_format($costoPorIngrediente, 2),
            'cantidad' => $cantidades[$i],
            'costo_unitario' => number_format($costos[$i], 2)
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Costo</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body