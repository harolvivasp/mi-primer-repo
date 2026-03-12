<?php
// 1. Importamos el controlador de Clientes (asegúrate de que la ruta sea correcta)
require_once '../app/ClientesController.php';

// 2. Leemos la acción (por defecto es 'index')
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// 3. ¡CORRECCIÓN AQUÍ!: Debes crear una instancia de ClientesController, no de ProductoController
$controller = new ClientesController();

// 4. Verificamos si el método existe en la clase para evitar errores
if (!method_exists($controller, $action)) {
    header("HTTP/1.0 404 Not Found");
    echo "<h1>404 - La acción '$action' no existe en HuertaTech</h1>";
    exit;
}

// 5. Ejecutamos la acción (ej: index(), create(), etc.)
$controller->$action();