<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ver Consultas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="encabezado">
            <h1>📊 Consultas Registradas</h1>
            <p>Listado completo de consultas</p>
        </div>
        
        <div class="menu">
            <a href="index.html">🏠 Inicio</a>
            <a href="contacto.html">📝 Contacto</a>
            <a href="dashboard.php" class="activo">📊 Ver Consultas</a>
        </div>
        
        <div class="carta">
            <div class="filtro">
                <label>🔍 Filtrar por fecha:</label>
                <input type="date" id="filtroFecha">
                <button onclick="limpiarFiltro()" class="boton-filtro">Limpiar</button>
            </div>
            
            <div class="tabla-contenedor">
                <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #667eea; color: white;">
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Mensaje</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody id="tablaBody">
                        <?php
                        // Conectar usando el puerto 3308
                        $conn = mysqli_connect("localhost", "root", "", "credencial", 3308);
                        
                        if (!$conn) {
                            echo "<tr><td colspan='5' style='color:red; text-align:center'>";
                            echo "❌ Error de conexión: " . mysqli_connect_error();
                            echo "</td></tr>";
                        } else {
                            $sql = "SELECT id, nombre, email, mensaje, DATE_FORMAT(fecha_registro, '%d/%m/%Y') as fecha 
                                    FROM consultas 
                                    ORDER BY fecha_registro DESC";
                            $resultado = mysqli_query($conn, $sql);
                            
                            if (mysqli_num_rows($resultado) > 0) {
                                while($fila = mysqli_fetch_assoc($resultado)) {
                                    echo "<tr data-fecha='{$fila['fecha']}'>";
                                    echo "<td>" . $fila['id'] . "</td>";
                                    echo "<td>" . htmlspecialchars($fila['nombre']) . "</td>";
                                    echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($fila['mensaje']) . "</td>";
                                    echo "<td>" . $fila['fecha'] . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center'>📭 No hay consultas registradas aún</td></tr>";
                            }
                            mysqli_close($conn);
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="pie">
            <p>Examen Primer Parcial - 2026</p>
        </div>
    </div>
    
    <script>
        // Filtro por fecha
        const filtro = document.getElementById('filtroFecha');
        
        function limpiarFiltro() {
            filtro.value = '';
            const filas = document.querySelectorAll('#tablaBody tr');
            filas.forEach(fila => {
                fila.style.display = '';
            });
        }
        
        if (filtro) {
            filtro.addEventListener('change', function() {
                const fechaSeleccionada = this.value.split('-').reverse().join('/');
                const filas = document.querySelectorAll('#tablaBody tr');
                
                filas.forEach(fila => {
                    const fechaFila = fila.getAttribute('data-fecha');
                    if (!fechaSeleccionada || fechaFila === fechaSeleccionada) {
                        fila.style.display = '';
                    } else {
                        fila.style.display = 'none';
                    }
                });
            });
        }
    </script>
</body>
</html>