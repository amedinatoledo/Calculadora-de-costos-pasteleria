<!DOCTYPE html>
<html lang="es" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Calculadora de Costos Candy</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            primary: '#F472B6',   /* Rosa vibrante */
            secondary: '#34D399', /* Verde menta */
            accent: '#C084FC',    /* Lavanda intensa */
            cream: '#FEF3C7',     /* Crema suave */
            choco: '#D2B48C',     /* Marrón claro */
            darkbg: '#1F2937',    /* Gris oscuro */
            lighttext: '#FDF6F0', /* Texto claro */
            bordercandy: '#F9A8D4'
          },
          fontFamily: {
            poppins: ['Poppins', 'sans-serif']
          },
          boxShadow: {
            candy: '0 2px 4px rgba(255, 105, 180, 0.2)'
          }
        }
      }
    }
  </script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap');
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fce1e4 0%, #e3f9f1 100%);
    }
  </style>
</head>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script>
    // Hacer jsPDF disponible globalmente
    window.jsPDF = window.jspdf.jsPDF;
  </script>
</head>
<body class="text-gray-800 dark:text-lighttext text-base font-semibold transition-all duration-300">
  <!-- Input file oculto para importar -->
  <input type="file" id="importFile" class="hidden" />

  <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">
    <div class="w-full max-w-6xl bg-white dark:bg-darkbg rounded-3xl shadow-2xl p-8 space-y-10">
      <div class="flex justify-between items-center">
        <h1 class="text-4xl font-extrabold text-primary dark:text-secondary text-center w-full drop-shadow">Calculadora de Costos Candy</h1>
        <button onclick="toggleDarkMode()" class="p-2 rounded-full bg-accent hover:scale-110 transition-all">
          <i class="fas fa-moon dark:hidden text-white"></i>
          <i class="fas fa-sun hidden dark:inline text-white"></i>
        </button>
      </div>
      
      <!-- Botones de navegación / acción -->
      <div class="flex flex-wrap justify-center gap-4">
        <!-- Hace scroll hacia la sección de Ingredientes -->
        <button class="bg-primary text-white font-extrabold text-lg uppercase px-6 py-3 rounded-full shadow-lg hover:bg-pink-500 transition" onclick="scrollToSection('formIngredientes')">
          Agregar Ingrediente
        </button>
        <!-- Hace scroll hacia la sección de Recetas -->
        <button class="bg-secondary text-white font-extrabold text-lg uppercase px-6 py-3 rounded-full shadow-lg hover:bg-emerald-400 transition" onclick="scrollToSection('formReceta')">
          Calcular Receta
        </button>
        <!-- Llama a la función exportData() -->
        <button class="bg-accent text-white font-extrabold text-lg uppercase px-6 py-3 rounded-full shadow-lg hover:bg-purple-300 transition" onclick="exportData()">
          Exportar
        </button>
      
        <!-- Botón para abrir el modal del conversor -->
        <button class="bg-choco text-white font-extrabold text-lg uppercase px-6 py-3 rounded-full shadow-lg hover:bg-yellow-500 transition" onclick="abrirModalConversor()">
          <i class="fas fa-ruler-combined mr-2"></i>Abrir Conversor de Unidades
        </button>
      </div>
      
      <!-- Sección: Registrar Ingredientes -->
      <div id="formIngredientes" class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow mb-8">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Registrar Ingredientes</h2>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ingrediente</label>
                  <input type="text" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="ingrediente" required>
              </div>
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cantidad</label>
                  <input type="number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="cantidadComprada" required min="0">
              </div>
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Unidad</label>
                  <select class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="unidadCompra">
                      <option value="gramos">Gramos</option>
                      <option value="kilogramos">Kilogramos</option>
                      <option value="mililitros">Mililitros</option>
                      <option value="litros">Litros</option>
                      <option value="unidad">Unidad</option>
                  </select>
              </div>
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Costo (Gs)</label>
                  <input type="number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="costoTotal" required min="0">
              </div>
          </div>
          <button class="mt-4 px-4 py-2 bg-primary text-white rounded hover:bg-red-600 transition-colors" onclick="agregarIngrediente()">
              <i class="fas fa-plus mr-2"></i>Agregar Ingrediente
          </button>

          <div class="mt-6">
              <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Ingredientes Registrados</h3>
              <div class="overflow-x-auto">
                  <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                      <thead class="bg-gray-50 dark:bg-gray-600">
                          <tr>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Ingrediente</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Cantidad</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Unidad</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Costo (Gs)</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Usar en Receta</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Acciones</th>
                          </tr>
                      </thead>
                      <tbody id="tablaIngredientes" class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-600">
                      </tbody>
                  </table>
              </div>
          </div>
      </div>
      
      <!-- Sección: Crear Receta -->
      <div id="formReceta" class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow mb-8">
    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Crear Receta</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombre de la Receta</label>
            <input type="text" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="nombreReceta" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Margen de Ganancia (%)</label>
            <input type="number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="margenGanancia" placeholder="Ej: 20" min="0" max="100" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Porcentaje de Merma (%)</label>
            <input type="number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="merma" placeholder="Ej: 5" min="0" max="100" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gastos Indirectos (%)</label>
            <input type="number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="indirectos" placeholder="Ej: 10" min="0" max="100" required>
        </div>
    </div>
          <button class="mt-4 px-4 py-2 bg-secondary text-white rounded hover:bg-teal-500 transition-colors" onclick="calcularCostoReceta()">
              <i class="fas fa-calculator mr-2"></i>Calcular Costo
          </button>
          
          <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="bg-gray-100 dark:bg-gray-600 p-4 rounded">
                  <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">Costo Total</h3>
                  <p class="text-2xl font-bold text-primary dark:text-secondary">Gs <span id="costoReceta">0.00</span></p>
              </div>
              <div class="bg-gray-100 dark:bg-gray-600 p-4 rounded">
                  <h3 class="text-lg font-medium text-gray-800 dark:text-gray-200">Precio de Venta</h3>
                  <p class="text-2xl font-bold text-primary dark:text-secondary">Gs <span id="precioVenta">0.00</span></p>
              </div>
          </div>
          
          <div id="desgloseCostos" class="mt-6">
              <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Desglose de Costos</h3>
              <div class="overflow-x-auto">
                  <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                      <thead class="bg-gray-50 dark:bg-gray-600">
                          <tr>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Ingrediente</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Cantidad Usada</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Unidad</th>
                              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Costo (Gs)</th>
                          </tr>
                      </thead>
                      <tbody id="tablaDesglose" class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-600">
                      </tbody>
                  </table>
              </div>
          </div>
          
          <div class="mt-6 flex justify-between">
              <button class="px-4 py-2 bg-primary text-white rounded hover:bg-red-600 transition-colors" onclick="guardarReceta()">
                  <i class="fas fa-save mr-2"></i>Guardar Receta
              </button>
              <button class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-white rounded hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors" onclick="limpiarCamposReceta()">
                  <i class="fas fa-broom mr-2"></i>Limpiar
              </button>
          </div>
      </div>
      
      <!-- Sección: Recetas Guardadas -->
      <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow mb-8">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Recetas Guardadas</h2>
          <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                  <thead class="bg-gray-50 dark:bg-gray-600">
                      <tr>
                          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Receta</th>
                          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Precio (Gs)</th>
                          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-200 uppercase tracking-wider">Acciones</th>
                      </tr>
                  </thead>
                  <tbody id="tablaRecetas" class="bg-white dark:bg-gray-700 divide-y divide-gray-200 dark:divide-gray-600">
                  </tbody>
              </table>
          </div>
      </div>

      <!-- Sección: Datos del Cliente y Presupuesto -->
      <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow">
          <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Datos del Cliente</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombre del Cliente</label>
                  <input type="text" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="nombreCliente">
              </div>
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Teléfono</label>
                  <input type="tel" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="telefonoCliente">
              </div>
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                  <input type="email" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="emailCliente">
              </div>
              <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fecha de Entrega</label>
                  <input type="date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" id="fechaEntrega">
              </div>
          </div>
          
          <div class="mt-6">
              <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Receta Seleccionada</h3>
              <div class="bg-gray-100 dark:bg-gray-600 p-4 rounded">
                  <p class="text-gray-800 dark:text-gray-200" id="recetaSeleccionada">Ninguna receta seleccionada</p>
              </div>
          </div>
          
          <div class="mt-6 flex justify-end">
              <button class="px-6 py-3 bg-accent text-white rounded-lg hover:bg-purple-300 transition-colors flex items-center" onclick="generarPresupuesto()">
                  <i class="fas fa-file-pdf mr-2"></i> Generar Presupuesto
              </button>
          </div>
      </div>
    </div>
  </div>
  <!-- Scripts - ORDEN CORRECTO: -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script>
    window.jsPDF = window.jspdf.jsPDF;
  </script>
  <!-- Modal del Conversor de Unidades -->
  <div id="modalConversor" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white dark:bg-gray-700 p-6 rounded-lg shadow-lg max-w-md w-full relative">
      <!-- Botón para cerrar el modal -->
      <button class="absolute top-2 right-2 text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white" onclick="cerrarModalConversor()">
        <i class="fas fa-times"></i>
      </button>
      <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Conversor de Unidades</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cantidad</label>
          <input type="number" id="conversionCantidad" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white" placeholder="Ingrese cantidad" required>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">De Unidad</label>
          <select id="unidadOrigen" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white">
            <option value="gramos">Gramos</option>
            <option value="kilogramos">Kilogramos</option>
            <option value="mililitros">Mililitros</option>
            <option value="litros">Litros</option>
            <option value="unidad">Unidad</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">A Unidad</label>
          <select id="unidadDestino" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-800 dark:text-white">
            <option value="gramos">Gramos</option>
            <option value="kilogramos">Kilogramos</option>
            <option value="mililitros">Mililitros</option>
            <option value="litros">Litros</option>
            <option value="unidad">Unidad</option>
          </select>
        </div>
      </div>
      <button class="mt-4 px-4 py-2 bg-accent text-white rounded hover:bg-purple-300 transition-colors" onclick="convertirUnidad()">
        <i class="fas fa-exchange-alt mr-2"></i>Convertir
      </button>
      <div class="mt-6">
        <h3 class="text-lg font-medium text-gray-800 dark:text-gray-100">Resultado</h3>
        <p class="text-2xl font-bold text-primary dark:text-secondary" id="resultadoConversion">0.00</p>
      </div>
    </div>
  </div>
  
  <!-- Scripts -->
  <script>
    // Funciones básicas para el modal y navegación
    function toggleDarkMode() {
      document.documentElement.classList.toggle('dark');
    }
    function abrirModalConversor() {
      document.getElementById('modalConversor').classList.remove('hidden');
    }
    function cerrarModalConversor() {
      document.getElementById('modalConversor').classList.add('hidden');
    }
    // Función para scroll suave a una sección
    function scrollToSection(sectionId) {
      const section = document.getElementById(sectionId);
      if (section) {
        section.scrollIntoView({ behavior: 'smooth' });
      }
    }
  </script>
  <script src="script.js"></script>

</body>
</html>

