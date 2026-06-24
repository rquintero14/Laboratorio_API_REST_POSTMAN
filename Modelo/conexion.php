<?php
class mod_db {
    private $conexion;
    private $debug = false;

    public function __construct() {
        // Leer variables del .env manualmente
        $env = parse_ini_file(__DIR__ . '/../.env');

        $sql_host = $env['DB_HOST'];
        $sql_name = $env['DB_NAME'];
        $sql_user = $env['DB_USER'];
        $sql_pass = $env['DB_PASS'];

        $dsn = "mysql:host=$sql_host;dbname=$sql_name;charset=utf8mb4";
        try {
            $this->conexion = new PDO($dsn, $sql_user, $sql_pass);
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error de conexión: " . $e->getMessage()]);
            exit;
        }
    }

    public function getConexion() { return $this->conexion; }

    public function insertSeguro($tb_name, $data) {
        $columns      = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        $sql = "INSERT INTO $tb_name ($columns) VALUES ($placeholders)";
        try {
            $stmt = $this->conexion->prepare($sql);
            foreach ($data as $key => $value) $stmt->bindValue(":$key", $value);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function updateSeguro($tabla, $data, $condiciones) {
        $set = [];
        foreach ($data as $key => $value) $set[] = "$key = :$key";
        $setSQL = implode(", ", $set);

        $where = [];
        foreach ($condiciones as $key => $value) $where[] = "$key = :cond_$key";
        $whereSQL = implode(" AND ", $where);

        $sql = "UPDATE $tabla SET $setSQL WHERE $whereSQL";
        try {
            $stmt = $this->conexion->prepare($sql);
            foreach ($data as $key => $value)       $stmt->bindValue(":$key", $value);
            foreach ($condiciones as $key => $value) $stmt->bindValue(":cond_$key", $value);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteSeguro($tabla, $condiciones) {
        $where = [];
        foreach ($condiciones as $key => $value) $where[] = "$key = :$key";
        $whereSQL = implode(" AND ", $where);
        $sql = "DELETE FROM $tabla WHERE $whereSQL";
        try {
            $stmt = $this->conexion->prepare($sql);
            foreach ($condiciones as $key => $value) $stmt->bindValue(":$key", $value);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function Arreglos($string = "") {
        try {
            $stmt = $this->conexion->query($string);
            return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
        } catch (PDOException $e) {
            return [];
        }
    }

    public function log($Usuario) {
        try {
            $sql  = "SELECT * FROM usuarios WHERE usuario = :User";
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindParam(':User', $Usuario, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchObject();
        } catch (PDOException $e) {
            return null;
        }
    }
}