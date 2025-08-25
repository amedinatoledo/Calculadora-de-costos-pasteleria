let ingredientes = [];
let recetas = [];
let presupuestos = [];

// Función para agregar ingrediente
function agregarIngrediente() {
    const nombre = document.getElementById("ingrediente").value.trim();
    const cantidad = parseFloat(document.getElementById("cantidadComprada").value);
    const unidad = document.getElementById("unidadCompra").value;
    const costo = parseFloat(document.getElementById("costoTotal").value);

    if (!nombre || isNaN(cantidad) || cantidad <= 0 || isNaN(costo) || costo <= 0) {
        showError("Complete todos los campos correctamente");
        return;
    }

    ingredientes.push({
        id: Date.now(),
        nombre,
        cantidad,
        unidad,
        costo
    });

    saveToLocalStorage();
    cargarIngredientes();
    limpiarCampos();
    updateDashboard();
}

// Función para convertir unidades
function convertirUnidad() {
    const cantidad = parseFloat(document.getElementById("conversionCantidad").value);
    const unidadOrigen = document.getElementById("unidadOrigen").value;
    const unidadDestino = document.getElementById("unidadDestino").value;
    
    if (isNaN(cantidad) || cantidad <= 0) {
        showError("Ingrese una cantidad válida");
        return;
    }

    // Factores de conversión
    const conversionFactors = {
        gramos: { kilogramos: 0.001, mililitros: 1, litros: 0.001, unidad: 1 },
        kilogramos: { gramos: 1000, mililitros: 1000, litros: 1, unidad: 1 },
        mililitros: { gramos: 1, kilogramos: 0.001, litros: 0.001, unidad: 1 },
        litros: { gramos: 1000, kilogramos: 1, mililitros: 1000, unidad: 1 },
        unidad: { gramos: 1, kilogramos: 1, mililitros: 1, litros: 1 }
    };

    let resultado = cantidad;
    if (unidadOrigen !== unidadDestino) {
        resultado = cantidad * conversionFactors[unidadOrigen][unidadDestino];
    }

    document.getElementById("resultadoConversion").textContent = resultado.toFixed(2);
}

// Función para exportar datos
function exportData() {
    const data = {
        ingredientes: ingredientes,
        recetas: recetas,
        presupuestos: presupuestos,
        version: "1.0",
        fechaExportacion: new Date().toISOString()
    };
    
    const blob = new Blob([JSON.stringify(data, null, 2)], {type: "application/json"});
    const url = URL.createObjectURL(blob);
    const a = document.createElement("a");
    a.href = url;
    a.download = `backup_costos_${new Date().toISOString().split('T')[0]}.json`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    
    showSuccess("Datos exportados correctamente");
}

// Función para importar datos
document.getElementById("importFile").addEventListener("change", function(e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function(event) {
        try {
            const data = JSON.parse(event.target.result);
            
            if (!data.ingredientes || !data.recetas) {
                throw new Error("Formato de archivo inválido");
            }

            ingredientes = data.ingredientes;
            recetas = data.recetas;
            presupuestos = data.presupuestos || [];
            
            saveToLocalStorage();
            cargarIngredientes();
            cargarRecetas();
            updateDashboard();
            
            showSuccess("Datos importados correctamente");
        } catch (error) {
            showError("Error al importar: " + error.message);
        }
    };
    reader.readAsText(file);
});

// Función para calcular costo de receta
function calcularCostoReceta() {
    const desgloseCostos = document.getElementById("tablaDesglose");
    desgloseCostos.innerHTML = '';
    let costoTotal = 0;

    ingredientes.forEach((ing, index) => {
        const cantidadUsada = parseFloat(document.getElementById(`cantidadUsada${index}`).value);
        if (!isNaN(cantidadUsada) && cantidadUsada > 0) {
            if (cantidadUsada > ing.cantidad) {
                showError(`No hay suficiente ${ing.nombre} disponible`);
                return;
            }

            const costoPorUnidad = ing.costo / (ing.cantidad || 1);
            const costoUsado = costoPorUnidad * cantidadUsada;
            costoTotal += costoUsado;

            const fila = document.createElement('tr');
            fila.className = 'hover:bg-gray-50 dark:hover:bg-gray-600';
            fila.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${ing.nombre}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${cantidadUsada}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${ing.unidad}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${costoUsado.toFixed(2)}</td>`;
            desgloseCostos.appendChild(fila);
        }
    });

    document.getElementById("costoReceta").textContent = costoTotal.toFixed(2);

    const mermaPorcentaje = parseFloat(document.getElementById("merma").value) || 0;
    const indirectosPorcentaje = parseFloat(document.getElementById("indirectos").value) || 0;
    const gananciaPorcentaje = parseFloat(document.getElementById("margenGanancia").value) || 0;

    const costoConMerma = costoTotal / (1 - (mermaPorcentaje / 100));
    const costoConIndirectos = costoConMerma * (1 + (indirectosPorcentaje / 100));
    const precioVenta = costoConIndirectos * (1 + (gananciaPorcentaje / 100));

    document.getElementById("precioVenta").textContent = precioVenta.toFixed(2);
}

// Función para guardar receta
function guardarReceta() {
    const nombreReceta = document.getElementById("nombreReceta").value.trim();
    const precio = parseFloat(document.getElementById("precioVenta").textContent);
    const costo = parseFloat(document.getElementById("costoReceta").textContent);

    if (!nombreReceta) {
        showError("Por favor ingrese un nombre para la receta");
        return;
    }
    if (isNaN(costo) || isNaN(precio) || costo <= 0) {
        showError("Calcule el costo primero y verifique los valores");
        return;
    }
    if (recetas.some(rec => rec.nombre.toLowerCase() === nombreReceta.toLowerCase())) {
        showError("Ya existe una receta con este nombre");
        return;
    }

    recetas.push({
        id: Date.now(),
        nombre: nombreReceta,
        precio,
        costo,
        fecha: new Date().toISOString()
    });

    saveToLocalStorage();
    cargarRecetas();
    limpiarCamposReceta();
    updateDashboard();
    showSuccess("¡Receta guardada con éxito! 🎂");
}

// Función para cargar ingredientes
function cargarIngredientes() {
    const tablaIngredientes = document.getElementById("tablaIngredientes");
    tablaIngredientes.innerHTML = '';

    if (ingredientes.length === 0) {
        tablaIngredientes.innerHTML = `
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                    No hay ingredientes registrados
                </td>
            </tr>`;
        return;
    }

    ingredientes.forEach((ing, index) => {
        const fila = document.createElement('tr');
        fila.className = 'hover:bg-gray-50 dark:hover:bg-gray-600';
        fila.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${ing.nombre}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${ing.cantidad}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${ing.unidad}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">${ing.costo.toLocaleString()}</td>
            <td class="px-6 py-4 whitespace-nowrap">
                <input type="number" class="w-20 px-2 py-1 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-1 focus:ring-primary dark:bg-gray-800 dark:text-white" 
                       id="cantidadUsada${index}" placeholder="0" min="0" max="${ing.cantidad}" step="0.01">
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
                <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition-colors" onclick="eliminarIngrediente(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>`;
        tablaIngredientes.appendChild(fila);
    });
}

// Función para cargar recetas
function cargarRecetas() {
    const tablaRecetas = document.getElementById("tablaRecetas");
    tablaRecetas.innerHTML = '';

    if (recetas.length === 0) {
        tablaRecetas.innerHTML = `
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                    No hay recetas guardadas
                </td>
            </tr>`;
        return;
    }

    recetas.sort((a, b) => new Date(b.fecha) - new Date(a.fecha));

    recetas.forEach((rec, index) => {
        const fila = document.createElement('tr');
        fila.className = 'hover:bg-gray-50 dark:hover:bg-gray-600';
        fila.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-800 dark:text-gray-200">${rec.nombre}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">${new Date(rec.fecha).toLocaleDateString()}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-gray-200">
                ${rec.precio.toFixed(2)} <span class="text-xs text-green-500">(${((rec.precio - rec.costo) / rec.costo * 100).toFixed(1)}% margen)</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">
                <button class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors mr-2" onclick="editarReceta(${index})">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 transition-colors" onclick="seleccionarReceta(${index})">
                    <i class="fas fa-check"></i>
                </button>
                <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition-colors" onclick="eliminarReceta(${index})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>`;
        tablaRecetas.appendChild(fila);
    });
}

// Función para seleccionar receta
function seleccionarReceta(index) {
    const receta = recetas[index];
    document.getElementById("recetaSeleccionada").textContent = receta.nombre;
    document.getElementById("precioVenta").textContent = receta.precio.toFixed(2);
    showSuccess(`Receta "${receta.nombre}" seleccionada`);
}

// Función para eliminar un ingrediente
function eliminarIngrediente(index) {
    if (confirm("¿Está seguro de eliminar este ingrediente?")) {
        ingredientes.splice(index, 1);
        saveToLocalStorage();
        cargarIngredientes();
        updateDashboard();
    }
}

// Función para eliminar receta
function eliminarReceta(index) {
    if (confirm("¿Está seguro de eliminar esta receta?")) {
        recetas.splice(index, 1);
        saveToLocalStorage();
        cargarRecetas();
        updateDashboard();
        showSuccess("Receta eliminada correctamente");
    }
}

// Función para editar receta
function editarReceta(index) {
    const receta = recetas[index];
    document.getElementById("nombreReceta").value = receta.nombre;
    document.getElementById("margenGanancia").value = ((receta.precio - receta.costo) / receta.costo * 100).toFixed(1);
    document.getElementById("costoReceta").textContent = receta.costo.toFixed(2);
    document.getElementById("precioVenta").textContent = receta.precio.toFixed(2);
    
    // Eliminar la receta existente
    recetas.splice(index, 1);
    saveToLocalStorage();
}

// Función para generar presupuesto
function generarPresupuesto() {
    const nombreCliente = document.getElementById("nombreCliente").value.trim();
    const recetaSeleccionada = document.getElementById("recetaSeleccionada").textContent;
    const precio = document.getElementById("precioVenta").textContent;
    
    if (!nombreCliente) {
        showError("Ingrese el nombre del cliente");
        return;
    }
    if (recetaSeleccionada === "Ninguna receta seleccionada") {
        showError("Seleccione una receta para el presupuesto");
        return;
    }

    const presupuesto = {
        id: Date.now(),
        fecha: new Date().toISOString(),
        cliente: nombreCliente,
        telefono: document.getElementById("telefonoCliente").value,
        email: document.getElementById("emailCliente").value,
        fechaEntrega: document.getElementById("fechaEntrega").value,
        receta: recetaSeleccionada,
        precio: precio,
        estado: 'pendiente',
        sabor: document.getElementById("saborBizcocho").value,
        relleno: document.getElementById("relleno").value,
        cobertura: document.getElementById("cobertura").value,
        diseno: document.getElementById("diseno").value,
        delivery: parseFloat(document.getElementById("costoDelivery").value) || 0,
        fechaEntrega: document.getElementById("fechaEntrega").value
    };

    // Guardar presupuesto
    guardarPresupuesto(presupuesto);
    
    // Generar PDF profesional
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    // Configuración de colores
    const colorPrimario = [252, 217, 224]; // Rosa pastel claro
    const colorSecundario = [255, 182, 193]; // Rosa más fuerte

    // Fondo decorativo superior
    doc.setFillColor(colorPrimario[0], colorPrimario[1], colorPrimario[2]);
    doc.rect(0, 0, 210, 30, 'F');

    // Título principal
    doc.setTextColor(255, 105, 180); // Rosa fuerte
    doc.setFontSize(18);
    doc.setFont('helvetica', 'bold');
    doc.text("Presupuesto de Pastelería", 105, 20, { align: 'center' });

    // Fecha
    const fecha = new Date().toLocaleDateString();
    doc.setFontSize(10);
    doc.setTextColor(80);
    doc.text(`Fecha: ${fecha}`, 170, 10);

    // Datos del cliente
    doc.setTextColor(0);
    doc.setFontSize(12);
    doc.setFont('helvetica', 'bold');
    doc.text('CLIENTE', 20, 40);
    doc.setFont('helvetica', 'normal');
    doc.text(`Nombre: ${presupuesto.cliente}`, 20, 50);
    doc.text(`Teléfono: ${presupuesto.telefono}`, 20, 58);

    // Información del producto
    doc.setFont('helvetica', 'bold');
    doc.text('DETALLE DEL PRODUCTO', 20, 75);
    doc.setFont('helvetica', 'normal');
    doc.text(`Producto: ${presupuesto.receta}`, 20, 85);
    doc.text(`Precio total: Gs. ${parseFloat(presupuesto.precio).toLocaleString()}`, 20, 95);

    // Información del producto
doc.setFont('helvetica', 'bold');
doc.text('DETALLE DEL PRODUCTO', 20, 75);
doc.setFont('helvetica', 'normal');
doc.text(`Producto: ${presupuesto.receta}`, 20, 85);
doc.text(`Sabor del Bizcocho: ${presupuesto.sabor}`, 20, 95);
doc.text(`Relleno: ${presupuesto.relleno}`, 20, 103);
doc.text(`Cobertura: ${presupuesto.cobertura}`, 20, 111);
doc.text(`Diseño: ${presupuesto.diseno}`, 20, 119);

// Precio total con delivery
const totalConDelivery = parseFloat(presupuesto.precio) + presupuesto.delivery;
doc.setFont('helvetica', 'bold');
doc.text(`Precio total: Gs. ${parseFloat(totalConDelivery).toLocaleString()}`, 20, 135);

if (presupuesto.delivery > 0) {
    doc.setFont('helvetica', 'normal');
    doc.text(`(Incluye delivery: Gs. ${presupuesto.delivery.toLocaleString()})`, 20, 143);
}

    // Notas o condiciones
    doc.setFont('helvetica', 'bold');
    doc.text('CONDICIONES', 20, 115);
    doc.setFont('helvetica', 'normal');
    doc.text("• Este presupuesto es válido por 5 días hábiles.", 20, 125);
    doc.text("• El pedido se confirma con el 50% del pago anticipado.", 20, 132);

    // Contacto o redes sociales
    doc.setFont('helvetica', 'bold');
    doc.text('CONTACTO', 20, 150);
    doc.setFont('helvetica', 'normal');
    doc.text('Pastelería y Confiteria CANDY', 20, 160);
    doc.text('Instagram: @candy_py__', 20, 167);
    doc.text('WhatsApp: 0986172475', 20, 174);

    // Línea final decorativa
    doc.setDrawColor(colorSecundario[0], colorSecundario[1], colorSecundario[2]);
    doc.setLineWidth(1.5);
    doc.line(20, 280, 190, 280);
    doc.setFontSize(10);
    doc.setTextColor(100);
    doc.text("Gracias por confiar en nuestra pastelería 💕", 105, 287, { align: 'center' });

    // Guardar PDF
    const nombreArchivo = `Presupuesto_${presupuesto.cliente}_${new Date().toISOString().split('T')[0]}.pdf`;
    doc.save(nombreArchivo);

    // Mostrar confirmación
    showSuccess(`Presupuesto #${presupuesto.id} generado y descargado`);
    
    // Limpiar formulario
    document.getElementById("nombreCliente").value = '';
    document.getElementById("telefonoCliente").value = '';
    document.getElementById("emailCliente").value = '';
    document.getElementById("fechaEntrega").value = '';
    document.getElementById("recetaSeleccionada").textContent = "Ninguna receta seleccionada";
}

// Guardar presupuesto en localStorage
function guardarPresupuesto(presupuesto) {
    try {
        const presupuestosGuardados = JSON.parse(localStorage.getItem("presupuestos") || "[]");
        presupuestosGuardados.push(presupuesto);
        localStorage.setItem("presupuestos", JSON.stringify(presupuestosGuardados));
    } catch (e) {
        showError("Error guardando presupuesto");
        console.error("Error:", e);
    }
}

// Función para mostrar mensajes
function showError(mensaje) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'fixed top-4 right-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-lg';
    errorDiv.innerHTML = `<p>${mensaje}</p>`;
    document.body.appendChild(errorDiv);
    setTimeout(() => errorDiv.remove(), 3000);
}

// Función para mostrar éxito
function showSuccess(mensaje) {
    const successDiv = document.createElement('div');
    successDiv.className = 'fixed top-4 right-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-lg';
    successDiv.innerHTML = `<p>${mensaje}</p>`;
    document.body.appendChild(successDiv);
    setTimeout(() => successDiv.remove(), 3000);
}

// Función para guardar en localStorage
function saveToLocalStorage() {
    try {
        localStorage.setItem("ingredientes", JSON.stringify(ingredientes));
        localStorage.setItem("recetas", JSON.stringify(recetas));
        localStorage.setItem("presupuestos", JSON.stringify(presupuestos));
    } catch (e) {
        showError("Error guardando datos en el navegador");
        console.error("Storage error:", e);
    }
}

// Cargar datos al iniciar
document.addEventListener("DOMContentLoaded", () => {
    try {
        const savedIng = localStorage.getItem("ingredientes");
        const savedRec = localStorage.getItem("recetas");
        const savedPres = localStorage.getItem("presupuestos");
        
        if (savedIng) ingredientes = JSON.parse(savedIng);
        if (savedRec) recetas = JSON.parse(savedRec);
        if (savedPres) presupuestos = JSON.parse(savedPres);
    } catch (e) {
        console.error("Error cargando datos:", e);
    }

    cargarIngredientes();
    cargarRecetas();
    updateDashboard();
    
    // Inicializar receta seleccionada
    document.getElementById("recetaSeleccionada").textContent = "Ninguna receta seleccionada";
});