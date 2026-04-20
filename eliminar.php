<?php
$placa = $_GET['placa'];

$conexion = new mysqli("localhost", "root", "", "db01");
if ($conexion->connect_error) {
die("La conexión falló: " . $conexion->connect_error);
}

$stmt = $conexion->prepare("DELETE FROM vehiculos WHERE placa = ?");
$stmt->bind_param("s", $placa);

if ($stmt->execute()) {
echo "Vehículo $placa eliminado correctamente.";
} else {
echo "Error al eliminar el vehículo: " . $conexion->error;
}

echo "<p><a href='lista_vehiculos.php'>Volver al listado</a></p>";

$stmt->close();
$conexion->close();
?>