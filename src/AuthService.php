<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../Modelo/IAutenticable.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthService implements IAutenticable {

    private string $secretKey;

    public function __construct() {
        $env = parse_ini_file(__DIR__ . '/../.env');
        $this->secretKey = $env['JWT_SECRET_KEY'];
    }

    // Implementación de IAutenticable
    public function hashearPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public function verificarPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    // Generar token JWT
    public function generarToken(string $usuario): string {
        $payload = [
            'iss' => 'localhost',          // Emisor
            'iat' => time(),               // Emitido en
            'exp' => time() + (60 * 60),  // Expira en 1 hora
            'data' => ['usuario' => $usuario]
        ];
        return JWT::encode($payload, $this->secretKey, 'HS256');
    }

    // Validar token JWT — retorna el payload o lanza excepción
    public function validarToken(): object {
        $headers = getallheaders();

        if (!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(["error" => "Token no proporcionado. Acceso denegado."]);
            exit;
        }

        $authHeader = $headers['Authorization'];
        // Formato esperado: "Bearer <token>"
        $token = str_replace('Bearer ', '', $authHeader);

        try {
            return JWT::decode($token, new Key($this->secretKey, 'HS256'));
        } catch (Exception $e) {
            http_response_code(401);
            echo json_encode(["error" => "Token inválido o expirado: " . $e->getMessage()]);
            exit;
        }
    }
}
