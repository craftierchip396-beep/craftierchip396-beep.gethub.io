<?php
$enlace = mysqli_connect("localhost", "root", "", "registros");

if (!$enlace) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Validar que los campos existen
if (
    isset($_POST['nombre']) &&
    isset($_POST['telefono']) &&
    isset($_POST['correo']) &&
    isset($_POST['calle']) &&
    isset($_POST['pedido'])
) {

    // Limpiar datos
    $nombre = mysqli_real_escape_string($enlace, $_POST['nombre']);
    $telefono = mysqli_real_escape_string($enlace, $_POST['telefono']);
    $correo = mysqli_real_escape_string($enlace, $_POST['correo']);
    $calle = mysqli_real_escape_string($enlace, $_POST['calle']);
    $pedido = mysqli_real_escape_string($enlace, $_POST['pedido']);

    // Mostrar datos recibidos
    echo "Tu nombre es: $nombre <br>";
    echo "Tu teléfono es: $telefono <br>";
    echo "Tu correo es: $correo <br>";
    echo "Tu calle es: $calle <br>";
    echo "Tu pedido es: $pedido <br>";

    // Insertar en la base de datos
    $sql = "INSERT INTO clientes (nombre, telefono, correo, calle, pedido)
            VALUES ('$nombre', '$telefono', '$correo', '$calle', '$pedido')";

    if (mysqli_query($enlace, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Error al insertar: " . mysqli_error($enlace);
    }

} else {
    echo "⚠ Faltan campos en el formulario.";
}

// Cerrar conexión
mysqli_close($enlace);
?>
