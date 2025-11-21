<?php
require_once 'vendor/autoload.php';

// Importar funciones del controlador
require_once 'app/Controllers/ProductoController.php';

use function App\Controllers\index;
use function App\Controllers\crear;
use function App\Controllers\guardar;
use function App\Controllers\editar;
use function App\Controllers\actualizar;
use function App\Controllers\eliminar;
use function App\Controllers\mostrarFiltroPDF;
use function App\Controllers\generarPDF;

$accion = $_GET['accion'] ?? 'index';

switch($accion) {
    case 'crear':
        crear();
        break;
    
    case 'guardar':
        guardar();
        break;
    
    case 'editar':
        if (isset($_GET['id'])) {
            editar($_GET['id']);
        } else {
            header("Location: index.php");
        }
        break;
    
    case 'actualizar':
        actualizar();
        break;
    
    case 'eliminar':
        if (isset($_GET['id'])) {
            eliminar($_GET['id']);
        } else {
            header("Location: index.php");
        }
        break;
    
    case 'filtro_pdf':
        mostrarFiltroPDF();
        break;
    
    case 'pdf':
        generarPDF();
        break;
    
    default:
        index();
        break;
}