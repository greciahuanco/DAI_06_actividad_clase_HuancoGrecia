<?php
$placa = $_POST['xpl'];
$modelo = $_POST['xmo'];
$marca = $_POST['xma'];
$anio = $_POST['xan'];

$conexion = new mysqli("localhost", "root", "", "db01");
if ($conexion->connect_error) {
die("Conexión fallida: " . $conexion->connect_error);
}

$stmt = $conexion->prepare("INSERT INTO vehiculos (placa, modelo, marca, anio) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $placa, $modelo, $marca, $anio);

if ($stmt->execute()) {
echo "Registro grabado correctamente ";
echo "<p><a href='lista_vehiculos.php'>Volver al listado</a></p>";
} else {
echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>