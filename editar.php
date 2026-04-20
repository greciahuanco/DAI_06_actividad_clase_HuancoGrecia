<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Editar Vehículo</title>
<style>
body { font-family: Arial; padding: 20px; background-color: #f4f4f4; }
form { background: white; padding: 20px; max-width: 400px; margin: 50px auto; }
h2 { text-align: center; }
label { display: block; margin-top: 10px; }
input[type="text"], input[type="number"] { width: 100%; padding: 8px; margin-top: 5px; }
input[readonly] { background-color: #ddd; }
input[type="submit"] { width: 100%; padding: 10px; margin-top: 20px; background: #ff9800; color: white; border: none; }
a { display: block; text-align: center; margin-top: 10px; }
</style>
</head>
<body>
<?php
$placa = $_GET['placa'];
$conexion = new mysqli("localhost", "root", "", "db01");
if ($conexion->connect_error) {
die("La conexión falló: " . $conexion->connect_error);
}
$stmt = $conexion->prepare("SELECT * FROM vehiculos WHERE placa = ?");
$stmt->bind_param("s", $placa);
$stmt->execute();
$resultado = $stmt->get_result();
$vehiculo = $resultado->fetch_assoc();
$stmt->close();
$conexion->close();
?>

<form method="post" action="modificar_vehiculo.php">
<h2>Editar Vehículo</h2>
<label>Placa:</label>
<input type="text" name="xpl" value="<?php echo $vehiculo['placa']; ?>" readonly />
<label>Modelo:</label>
<input type="text" name="xmo" value="<?php echo $vehiculo['modelo']; ?>" required />
<label>Marca:</label>
<input type="text" name="xma" value="<?php echo $vehiculo['marca']; ?>" required />
<label>Año:</label>
<input type="number" name="xan" value="<?php echo $vehiculo['anio']; ?>" required />
<input type="submit" value="Grabar Cambios" />
<a href="lista_vehiculos.php">Volver al listado</a>
</form>
</body>
</html>