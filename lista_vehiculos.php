<?php
$conexion = new mysqli("localhost", "root", "", "db01");

if ($conexion->connect_error) {
die("La conexión falló: " . $conexion->connect_error);
}

$stmt = $conexion->prepare("SELECT * FROM vehiculos");
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<style>
body { font-family: Arial; padding: 20px; }
h2 { text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #4CAF50; color: white; }
a { color: blue; }
</style>
</head>
<body>
<h2>Listado de Vehículos</h2>
<a href='FormVehiculos.html'>Nuevo vehículo</a>

<table>
<tr><th>Placa</th><th>Modelo</th><th>Marca</th><th>Año</th><th>Acciones</th></tr>
<?php
while ($fila = $resultado->fetch_assoc()) {
echo "<tr>";
echo "<td>" . $fila['placa'] . "</td>";
echo "<td>" . $fila['modelo'] . "</td>";
echo "<td>" . $fila['marca'] . "</td>";
echo "<td>" . $fila['anio'] . "</td>";
echo "<td><a href='editar.php?placa=" . $fila['placa'] . "'>Editar</a> | ";
echo "<a href='eliminar.php?placa=" . $fila['placa'] . "'>Eliminar</a></td>";
echo "</tr>";
}
?>
</table>
</body>
</html>
<?php
$conexion->close();
?>