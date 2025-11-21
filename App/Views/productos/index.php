<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .acciones { margin-bottom: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 5px; cursor: pointer; border: none; font-size: 14px; transition: background 0.3s; }
        .btn-primary { background: #4CAF50; color: white; }
        .btn-primary:hover { background: #45a049; }
        .btn-danger { background: #f44336; color: white; }
        .btn-danger:hover { background: #da190b; }
        .btn-warning { background: #ff9800; color: white; }
        .btn-warning:hover { background: #e68900; }
        .btn-info { background: #2196F3; color: white; }
        .btn-info:hover { background: #0b7dda; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #4CAF50; color: white; }
        tr:hover { background: #f5f5f5; }
        .mensaje { padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .acciones-tabla { display: flex; gap: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛍️ Gestión de Productos</h1>

        <?php if(isset($_GET['mensaje'])): 
            $clase = $_GET['mensaje'] == 'error' ? 'error' : 'success';
            $textos = [
                'creado' => '✓ Producto creado exitosamente',
                'actualizado' => '✓ Producto actualizado exitosamente',
                'eliminado' => '✓ Producto eliminado exitosamente',
                'error' => '✗ Ocurrió un error al procesar la solicitud'
            ];
        ?>
            <div class="mensaje <?= $clase ?>"><?= $textos[$_GET['mensaje']] ?? '' ?></div>
        <?php endif; ?>

        <div class="acciones">
            <a href="index.php?accion=crear" class="btn btn-primary">+ Nuevo Producto</a>
            <a href="index.php?accion=filtro_pdf" class="btn btn-info">📄 Generar PDF</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($productos) > 0): ?>
                    <?php foreach($productos as $prod): ?>
                    <tr>
                        <td><?= $prod['id'] ?></td>
                        <td><?= htmlspecialchars($prod['nombre']) ?></td>
                        <td><?= htmlspecialchars($prod['descripcion']) ?></td>
                        <td>$<?= number_format($prod['precio'], 2) ?></td>
                        <td><?= $prod['stock'] ?></td>
                        <td>
                            <div class="acciones-tabla">
                                <a href="index.php?accion=editar&id=<?= $prod['id'] ?>" class="btn btn-warning">Editar</a>
                                <a href="index.php?accion=eliminar&id=<?= $prod['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px;">No hay productos registrados</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>