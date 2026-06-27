<?php
session_start();
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Requerir el archivo de conexión a la BD
require_once '../config/db.php';

// Leer la URL para extraer controlador y acción
$url = isset($_GET['url']) ? $_GET['url'] : 'producto/index';
$url = explode('/', filter_var(rtrim($url, '/'), FILTER_SANITIZE_URL));

// Por defecto
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'ProductoController';
$actionName = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

// Obtener parámetros si los hay
$params = array_values(array_slice($url, 2));

// Ruta del controlador
$controllerPath = '../app/controllers/' . $controllerName . '.php';

if (file_exists($controllerPath)) {
    require_once $controllerPath;
    
    if (class_exists($controllerName)) {
        $controller = new $controllerName();
        
        if (method_exists($controller, $actionName)) {
            // Ejecutar el método dinámicamente usando call_user_func_array
            call_user_func_array([$controller, $actionName], $params);
        } else {
            echo "Error 404: Método '$actionName' no encontrado en '$controllerName'.";
        }
    } else {
        echo "Error 404: Clase controlador '$controllerName' no encontrada.";
    }
} else {
    echo "Error 404: Archivo controlador '$controllerName' no encontrado.";
}
?>
