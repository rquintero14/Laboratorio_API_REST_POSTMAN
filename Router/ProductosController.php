<?php
require_once "Modelo/conexion.php";
require_once "Modelo/ValidarForm.php";
require_once "Modelo/Productos.php";

class ProductoController {

    private $db;
    private $misDatos;
    private $myProducto;

    public function __construct() {
        $this->db         = new mod_db();
        $this->misDatos   = new FormValidator();
        $this->myProducto = new ObjProductos($this->db);
    }

    // POST — Crear producto
    public function crearProducto() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (is_null($data)) {
            http_response_code(400);
            echo json_encode(["error" => "JSON inválido o vacío."]);
            return;
        }

        $this->misDatos->enviarDatos($data);
        $this->misDatos->setRequiredFields(['codigo', 'producto', 'precio', 'cantidad']);
        $this->misDatos->validate();

        if ($this->misDatos->getError()) {
            http_response_code(400);
            echo json_encode(["error" => "Datos con errores.", "detalles" => $this->misDatos->getErrorArray()]);
            return;
        }

        $this->myProducto->DatosRequeridos($data);

        if ($this->myProducto->registrarProductos()) {
            http_response_code(201);
            echo json_encode(["message" => "Producto creado exitosamente."]);
        } else {
            http_response_code(503);
            echo json_encode(["error" => "No se pudo crear el producto."]);
        }
    }

    // GET — Listar todos los productos
    public function listarProductos() {
        $resultados = $this->myProducto->AllProducts();

        if (count($resultados) > 0) {
            http_response_code(200);
            echo json_encode(["total" => count($resultados), "data" => $resultados]);
        } else {
            http_response_code(200);
            echo json_encode(["total" => 0, "data" => [], "message" => "No hay productos registrados."]);
        }
    }

    // PUT — Actualizar producto por ID
    public function actualizarProducto() {
        // El ID viene en la URL: /index.php?id=3
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Debe proporcionar un ID válido en la URL. Ej: ?id=1"]);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (is_null($data)) {
            http_response_code(400);
            echo json_encode(["error" => "JSON inválido o vacío."]);
            return;
        }

        $this->misDatos->enviarDatos($data);
        $this->misDatos->setRequiredFields(['codigo', 'producto', 'precio', 'cantidad']);
        $this->misDatos->validate();

        if ($this->misDatos->getError()) {
            http_response_code(400);
            echo json_encode(["error" => "Datos con errores.", "detalles" => $this->misDatos->getErrorArray()]);
            return;
        }

        $this->myProducto->DatosRequeridos($data);
        $this->myProducto->setId($_GET['id']);

        if ($this->myProducto->actualizarProducto()) {
            http_response_code(200);
            echo json_encode(["message" => "Producto actualizado exitosamente."]);
        } else {
            http_response_code(503);
            echo json_encode(["error" => "No se pudo actualizar el producto."]);
        }
    }

    // DELETE — Eliminar producto por ID
    public function eliminarProducto() {
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Debe proporcionar un ID válido en la URL. Ej: ?id=1"]);
            return;
        }

        $this->myProducto->setId($_GET['id']);

        if ($this->myProducto->eliminarProducto()) {
            http_response_code(200);
            echo json_encode(["message" => "Producto eliminado exitosamente."]);
        } else {
            http_response_code(503);
            echo json_encode(["error" => "No se pudo eliminar el producto."]);
        }
    }
}