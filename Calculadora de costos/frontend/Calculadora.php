<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Costos CANDY</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f0e8;
            color: #333;
            margin: 20px;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            color: #8b4513;
            text-align: center;
        }
        .btn-primary {
            background-color: #8b4513;
            border-color: #8b4513;
        }
        .btn-primary:hover {
            background-color: #a0522d;
            border-color: #a0522d;
        }
        .table {
            margin-top: 20px;
        }
        input[type="number"] {
            width: 100px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Calculadora de Costos CANDY</h1>
        
        <div class="card p-4 mb-4">
            <h2>Registrar Ingredientes</h2>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>Ingrediente</label>
                    <input type="text" class="form-control" id="ingrediente">
                </div>
                <div class="form-group col-md-2">
                    <label>Cantidad Comprada</label>
                    <input type="number" class="form-control" id="cantidadComprada">
                </div>
                <div class="form-group col-md-2">
                    <label>Unidad</label>
                    <select class="form-control" id="unidadCompra">
                        <option value="gramos">Gramos</option>
                        <option value="kilogramos">Kilogramos</option>
                        <option value="mililitros">Mililitros</option>
                        <option value="litros">Litros</option>
                        <option value="unidad">Unidad</option>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label>Costo Total (Gs)</label>
                    <input type="number" class="form-control" id="costoTotal">
                </div>
            </div>
            <button class="btn btn-primary" onclick="agregarIngrediente()">Agregar</button>
        </div>

        <h2>Ingredientes Registrados</h2>
        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th>Ingrediente</th>
                    <th>Cantidad</th>
                    <th>Unidad</th>
                    <th>Costo (Gs)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody id="tablaIngredientes"></tbody>
        </table>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            cargarIngredientes();
        });

        function agregarIngrediente() {
            const ingrediente = document.getElementById("ingrediente").value;
            const cantidad = parseFloat(document.getElementById("cantidadComprada").value);
            const unidad = document.getElementById("unidadCompra").value;
            const costo = parseFloat(document.getElementById("costoTotal").value);
            
            if (!ingrediente || isNaN(cantidad) || isNaN(costo)) {
                alert("Todos los campos son obligatorios y deben tener valores válidos.");
                return;
            }

            const nuevoIngrediente = { ingrediente, cantidad, unidad, costo };
            let ingredientes = JSON.parse(localStorage.getItem("ingredientes")) || [];
            ingredientes.push(nuevoIngrediente);
            localStorage.setItem("ingredientes", JSON.stringify(ingredientes));
            cargarIngredientes();
        }

        function cargarIngredientes() {
            const tabla = document.getElementById("tablaIngredientes");
            tabla.innerHTML = "";
            const ingredientes = JSON.parse(localStorage.getItem("ingredientes")) || [];
            ingredientes.forEach((ing, index) => {
                const fila = `<tr>
                    <td>${ing.ingrediente}</td>
                    <td>${ing.cantidad}</td>
                    <td>${ing.unidad}</td>
                    <td>${ing.costo}</td>
                    <td><button class='btn btn-danger btn-sm' onclick='eliminarIngrediente(${index})'>Eliminar</button></td>
                </tr>`;
                tabla.innerHTML += fila;
            });
        }

        function eliminarIngrediente(index) {
            let ingredientes = JSON.parse(localStorage.getItem("ingredientes"));
            ingredientes.splice(index, 1);
            localStorage.setItem("ingredientes", JSON.stringify(ingredientes));
            cargarIngredientes();
        }
    </script>
</body>
</html>
