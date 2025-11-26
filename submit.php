<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost'); // Ej: localhost
define('DB_USER', 'u558290792_ferher_elpilar');
define('DB_PASSWORD', 'Fh_93403769');
define('DB_NAME', 'u558290792_db_elpilar');

// Conexión a la base de datos
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Recibir datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $apellidos = $conn->real_escape_string($_POST['apellidos']);
    $nombres = $conn->real_escape_string($_POST['nombres']);
    $curso = $conn->real_escape_string($_POST['curso']);
    $electivo1 = $conn->real_escape_string($_POST['electivo1']);
    $electivo2 = $conn->real_escape_string($_POST['electivo2']);

    // Preparar y ejecutar la consulta SQL para insertar datos
    $sql = "INSERT INTO inscripciones (apellidos, nombres, curso, electivo_prioridad_1, electivo_prioridad_2) VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("sssss", $apellidos, $nombres, $curso, $electivo1, $electivo2);

    if ($stmt->execute()) {
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Inscripción Exitosa</title><link rel='stylesheet' href='style.css'></head><body><div class='container'><h1>¡Inscripción Exitosa!</h1><p>Gracias por tu inscripción, " . htmlspecialchars($nombres) . " " . htmlspecialchars($apellidos) . ".</p><p>Tu solicitud ha sido enviada correctamente.</p><a href='index.html'>Aceptar</a></div></body></html>";
    } else {
        echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Error de Inscripción</title><link rel='stylesheet' href='style.css'></head><body><div class='container'><h1>Error al guardar la inscripción</h1><p>Hubo un problema al procesar tu solicitud. Por favor, intenta de nuevo.</p><p>Error: " . $stmt->error . "</p><a href='index.html'>Volver al formulario</a></div></body></html>";
    }

    $stmt->close();
} else {
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Acceso Inválido</title><link rel='stylesheet' href='style.css'></head><body><div class='container'><h1>Acceso Inválido</h1><p>Este archivo debe ser accedido a través del envío de un formulario.</p><a href='index.html'>Volver al formulario</a></div></body></html>";
}

$conn->close();
?>