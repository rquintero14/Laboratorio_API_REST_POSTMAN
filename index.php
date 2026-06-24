<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/AuthService.php';
require_once __DIR__ . '/Router/ProductosController.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Manejar preflight OPTIONS 
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ==========================================
// ACTIVIDAD 3: Verificar JWT ANTES de todo
// ==========================================
$authService = new AuthService();
$authService->validarToken(); // Si el token falla, responde 401 y hace exit

// Si llegamos aquí, el token es válido
$method     = $_SERVER['REQUEST_METHOD'];
$controller = new ProductoController();

// ==========================================
// ACTIVIDAD 4: CRUD Seguro con switch
// ==========================================
switch ($method) {

    case 'POST':
        $controller->crearProducto();
        break;

    case 'GET':
        $controller->listarProductos();
        break;

    case 'PUT':
        $controller->actualizarProducto();
        break;

    case 'DELETE':
        $controller->eliminarProducto();
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Método HTTP no permitido."]);
        break;
}