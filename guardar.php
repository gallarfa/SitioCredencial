<?php
header('Content-Type: application/json');

// Configuración CON EL PUERTO CORRECTO
$host = 'localhost';
$puerto = 3308;  // ← ¡Este es el puerto que usa tu MySQL!
$user = 'root';
$pass = '';
$db = 'credencial';

// Conectar usando el puerto 3308
$conn = mysqli_connect($host, $user, $pass, $db, $puerto);

// Verificar conexión
if (!$conn) {
    echo json_encode([
        'estado' => 'error', 
        'mensaje' => 'Error de conexión: ' . mysqli_connect_error()
    ]);
    exit;
}

// Recibir datos
$json = file_get_contents('php://input');
$datos = json_decode($json, true);

if (!$datos) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'No se recibieron datos']);
    mysqli_close($conn);
    exit;
}

// Limpiar datos
$nombre = mysqli_real_escape_string($conn, trim($datos['nombre']));
$email = mysqli_real_escape_string($conn, trim($datos['email']));
$mensaje = mysqli_real_escape_string($conn, trim($datos['mensaje']));

// Validar campos
if (empty($nombre) || empty($email) || empty($mensaje)) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Todos los campos son obligatorios']);
    mysqli_close($conn);
    exit;
}

// Verificar si el email ya existe
$check = mysqli_query($conn, "SELECT id FROM consultas WHERE email = '$email'");

if (mysqli_num_rows($check) > 0) {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Este email ya está registrado']);
    mysqli_close($conn);
    exit;
}

// Insertar datos
$sql = "INSERT INTO consultas (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(['estado' => 'éxito', 'mensaje' => '✅ Consulta guardada correctamente']);
} else {
    echo json_encode(['estado' => 'error', 'mensaje' => 'Error al guardar: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>