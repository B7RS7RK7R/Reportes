<?php
namespace App\Controllers;

use App\Database;
use App\Models\Producto;
use App\Traits\PDFGeneratorTrait;

// Funciones del controlador sin usar clase
function getProductoModel() {
    static $producto = null;
    if ($producto === null) {
        $database = new Database();
        $db = $database->getConnection();
        $producto = new Producto($db);
    }
    return $producto;
}

function index() {
    $producto = getProductoModel();
    $stmt = $producto->leerTodos();
    $productos = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    require_once __DIR__ . '/../Views/productos/index.php';
}

function crear() {
    require_once __DIR__ . '/../Views/productos/crear.php';
}

function guardar() {
    if ($_POST) {
        $producto = getProductoModel();
        $producto->nombre = $_POST['nombre'] ?? '';
        $producto->descripcion = $_POST['descripcion'] ?? '';
        $producto->precio = $_POST['precio'] ?? 0;
        $producto->stock = $_POST['stock'] ?? 0;

        if ($producto->crear()) {
            header("Location: index.php?mensaje=creado");
        } else {
            header("Location: index.php?mensaje=error");
        }
        exit;
    }
}

function editar($id) {
    $producto = getProductoModel();
    $producto->id = $id;
    $producto->leerUno();
    require_once __DIR__ . '/../Views/productos/editar.php';
}

function actualizar() {
    if ($_POST) {
        $producto = getProductoModel();
        $producto->id = $_POST['id'] ?? 0;
        $producto->nombre = $_POST['nombre'] ?? '';
        $producto->descripcion = $_POST['descripcion'] ?? '';
        $producto->precio = $_POST['precio'] ?? 0;
        $producto->stock = $_POST['stock'] ?? 0;

        if ($producto->actualizar()) {
            header("Location: index.php?mensaje=actualizado");
        } else {
            header("Location: index.php?mensaje=error");
        }
        exit;
    }
}

function eliminar($id) {
    $producto = getProductoModel();
    $producto->id = $id;
    if ($producto->eliminar()) {
        header("Location: index.php?mensaje=eliminado");
    } else {
        header("Location: index.php?mensaje=error");
    }
    exit;
}

function mostrarFiltroPDF() {
    require_once __DIR__ . '/../Views/productos/filtro_pdf.php';
}

function generarPDF() {
    $producto = getProductoModel();
    
    $fecha_inicio = $_GET['fecha_inicio'] ?? '';
    $fecha_fin = $_GET['fecha_fin'] ?? '';
    
    if (!empty($fecha_inicio) && !empty($fecha_fin)) {
        $stmt = $producto->leerPorFechas($fecha_inicio, $fecha_fin);
        $titulo = "Del " . date('d/m/Y', strtotime($fecha_inicio)) . 
                  " al " . date('d/m/Y', strtotime($fecha_fin));
    } else {
        $stmt = $producto->leerTodos();
        $titulo = "Todos los productos";
    }
    
    $productos = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    
    // Usar el trait mediante una clase auxiliar
    $pdfGen = new class {
        use PDFGeneratorTrait;
    };
    $pdfGen->generarPDFProductos($productos, $titulo);
}