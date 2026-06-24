<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../Modelo/IAutenticable.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthService implements IAutenticable
{
    private string $secretKey;

    public function __construct()
    {
        $env = parse_ini_file(__DIR__ . '/../.env');

        if (!$env || !isset($env['JWT_SECRET_KEY'])) {
            die('JWT_SECRET_KEY no configurada en el archivo .env');
        }
        
        $this->secretKey = $env['JWT_SECRET_KEY'];
    }

    // Implementación de IAutenticable
    public function hashearPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public function verificarPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    // Generar Token JWT
    public function generarToken(string $usuario): string
    {
        $payload = [
            'iss' => 'localhost',
            'iat' => time(),
            'exp' => time() + 3600, // 1 hora
            'data' => [
                'usuario' => $usuario
            ]
        ];

        return JWT::encode(
            $payload,
            $this->secretKey,
            'HS256'
        );
    }

    // Validar Token JWT
    public function validarToken(): object
    {
        $encabezado_auth = null;

        if (isset($_SERVER['Authorization'])) {
            $encabezado_auth = trim($_SERVER['Authorization']);

        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $encabezado_auth = trim($_SERVER['HTTP_AUTHORIZATION']);

        } elseif (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            if (isset($headers['Authorization'])) {
                $encabezado_auth = trim($headers['Authorization']);
            }
        }

        // No se envió token
        if (!$encabezado_auth) {
            http_response_code(401);
            echo json_encode([
                "error" => "Token no proporcionado. Acceso denegado."
            ]);
            exit;
        }

        // Remover "Bearer "
        $token = str_replace(
            'Bearer ',
            '',
            $encabezado_auth
        );

        try {
            return JWT::decode(
                $token,
                new Key(
                    $this->secretKey,
                    'HS256'
                )
            );

        } catch (\Firebase\JWT\ExpiredException $e) {
            http_response_code(401);
            echo json_encode([
                "error" => "El token ha expirado."
            ]);
            exit;
        } catch (\Firebase\JWT\SignatureInvalidException $e) {

            http_response_code(401);
            echo json_encode([
                "error" => "La firma del token es inválida."
            ]);

            exit;

        } catch (\Exception $e) {
            http_response_code(401);
            echo json_encode([
                "error" => "Token inválido."
            ]);
            exit;
        }
    }
}