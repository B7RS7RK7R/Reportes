<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar PDF por Fechas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 10px; text-align: center; }
        .subtitulo { text-align: center; color: #666; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: #555; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; margin-right: 10px; text-decoration: none; display: inline-block; }
        .btn-info { background: #2196F3; color: white; }
        .btn-success { background: #4CAF50; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn:hover { opacity: 0.9; }
        .acciones { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }
        .info-box { background: #e3f2fd; border-left: 4px solid #2196F3; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .info-box p { margin: 5px 0; color: #555; }
        .opciones-rapidas { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .btn-pequeno { padding: 5px 10px; font-size: 12px; background: #9E9E9E; color: white; border: none; border-radius: 3px; cursor: pointer; }
        .btn-pequeno:hover { background: #757575; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📄 Generar PDF de Productos</h1>
        <p class="subtitulo">Selecciona el rango de fechas para el reporte</p>

        <div class="info-box">
            <p>📅 <strong>Opciones de generación:</strong></p>
            <p>• Deja las fechas vacías para generar PDF con todos los productos</p>
            <p>• Selecciona un rango de fechas para filtrar por fecha de creación</p>
        </div>

        <form id="formPDF" action="index.php" method="GET" target="_blank">
            <input type="hidden" name="accion" value="pdf">

            <div class="opciones-rapidas">
                <button type="button" class="btn-pequeno" onclick="setHoy()">Hoy</button>
                <button type="button" class="btn-pequeno" onclick="setUltimaSemana()">Última semana</button>
                <button type="button" class="btn-pequeno" onclick="setUltimoMes()">Último mes</button>
                <button type="button" class="btn-pequeno" onclick="setEsteAno()">Este año</button>
                <button type="button" class="btn-pequeno" onclick="limpiarFechas()">Limpiar</button>
            </div>

            <div class="form-group">
                <label for="fecha_inicio">Fecha de Inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio">
            </div>

            <div class="form-group">
                <label for="fecha_fin">Fecha de Fin</label>
                <input type="date" id="fecha_fin" name="fecha_fin">
            </div>

            <div class="acciones">
                <button type="submit" class="btn btn-info">📄 Generar PDF Filtrado</button>
                <button type="button" class="btn btn-success" onclick="generarCompleto()">📊 PDF Completo</button>
                <a href="index.php" class="btn btn-secondary">Volver</a>
            </div>
        </form>
    </div>

    <script>
        const fechaInicio = document.getElementById('fecha_inicio');
        const fechaFin = document.getElementById('fecha_fin');

        function formatDate(date) {
            return date.toISOString().split('T')[0];
        }

        function setHoy() {
            const hoy = formatDate(new Date());
            fechaInicio.value = hoy;
            fechaFin.value = hoy;
        }

        function setUltimaSemana() {
            const hoy = new Date();
            const semanaAtras = new Date(hoy);
            semanaAtras.setDate(hoy.getDate() - 7);
            fechaInicio.value = formatDate(semanaAtras);
            fechaFin.value = formatDate(hoy);
        }

        function setUltimoMes() {
            const hoy = new Date();
            const mesAtras = new Date(hoy);
            mesAtras.setMonth(hoy.getMonth() - 1);
            fechaInicio.value = formatDate(mesAtras);
            fechaFin.value = formatDate(hoy);
        }

        function setEsteAno() {
            const hoy = new Date();
            const inicioAno = new Date(hoy.getFullYear(), 0, 1);
            fechaInicio.value = formatDate(inicioAno);
            fechaFin.value = formatDate(hoy);
        }

        function limpiarFechas() {
            fechaInicio.value = '';
            fechaFin.value = '';
        }

        function generarCompleto() {
            limpiarFechas();
            document.getElementById('formPDF').submit();
        }

        document.getElementById('formPDF').addEventListener('submit', function(e) {
            const inicio = fechaInicio.value;
            const fin = fechaFin.value;

            if ((inicio && !fin) || (!inicio && fin)) {
                alert('Debes seleccionar ambas fechas o dejarlas vacías');
                e.preventDefault();
                return;
            }

            if (inicio && fin && inicio > fin) {
                alert('La fecha de inicio no puede ser mayor que la fecha de fin');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>