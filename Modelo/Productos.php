<?php
require_once "Modelo/SanitizarEntrada.php";

class ObjProductos {

    private $Codigo;
    private $Producto;
    private $Precio;
    private $Cantidad;
    private $pdo;
    private $idp;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function DatosRequeridos(array $datos) {
        $this->Codigo   = SanitizarEntrada::limpiarXSS($datos['codigo']);
        $datos['producto'] = SanitizarEntrada::limpiarXSS($datos['producto']);
        $this->Producto = SanitizarEntrada::TipoTitulo($datos['producto']);
        $this->Precio   = $datos['precio'];
        $this->Cantidad = $datos['cantidad'];
    }

    public function setId($id) {
        $this->idp = (int)$id;
    }

    public function registrarProductos(): bool {
        $data = [
            "codigo"   => $this->Codigo,
            "producto" => $this->Producto,
            "precio"   => $this->Precio,
            "cantidad" => $this->Cantidad
        ];
        return $this->pdo->insertSeguro("productos", $data);
    }

    public function AllProducts(): array {
        return $this->pdo->Arreglos("SELECT * FROM productos");
    }

    public function actualizarProducto(): bool {
        $dataActualizar = [
            "codigo"   => $this->Codigo,
            "producto" => $this->Producto,
            "precio"   => $this->Precio,
            "cantidad" => $this->Cantidad
        ];
        $condicion = ["id" => $this->idp];
        return $this->pdo->updateSeguro("productos", $dataActualizar, $condicion);
    }

    public function eliminarProducto(): bool {
        $condicion = ["id" => $this->idp];
        return $this->pdo->deleteSeguro("productos", $condicion);
    }
}