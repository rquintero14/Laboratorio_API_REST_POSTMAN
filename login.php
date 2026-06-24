<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/Modelo/conexion.php';
require_once __DIR__ . '/src/AuthService.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Método no permitido. Use POST."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);

    echo json_encode([
        "error" => "JSON inválido"
    ]);

    exit;
}

if (!isset($data['usuario']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(["error" => "Debe enviar usuario y password."]);
    exit;
}

$db          = new mod_db();
$authService = new AuthService();

// Buscar usuario en BD
$usuarioDB = $db->log($data['usuario']);

if (!$usuarioDB) {
    http_response_code(401);
    echo json_encode(["error" => "Usuario no encontrado."]);
    exit;
}

// Actividad 2: Verificar password con bcrypt
if (!$authService->verificarPassword($data['password'], $usuarioDB->password)) {
    http_response_code(401);
    echo json_encode(["error" => "Contraseña incorrecta."]);
    exit;
}

// Generar y devolver token
$token = $authService->generarToken($usuarioDB->usuario);

http_response_code(200);
echo json_encode([
    "message" => "Login exitoso.",
    "token"   => $token
]);