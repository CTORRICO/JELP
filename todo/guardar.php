<?php
/*guardar los datos que se ingresen tras crear una cuenta*/
$conexion = new mysqli("localhost", "root", "", "bd_vicmac");

$ci = $_POST['CI'];
$nombre = $_POST['nombre'];
$apellido_paterno = $_POST['apellidoPaterno'];
$apellido_materno = $_POST['apellidoMaterno'];
$celular = $_POST['celular'];
$contrasena =$_POST['contrasena'];
$fecha_nacimiento = $_POST['fechadenacimiento'];
$direccion = $_POST['direccion'];
$RUDE = $_POST['RUDE'];

$sql = "INSERT INTO estudiantes 
(CI, nombre, Apellidopaterno, Apellidomaterno, Numerodecelular, contraseña, fechadenacimiento, direccion,RUDE)
VALUES 
('$ci', '$nombre', '$apellido_paterno', '$apellido_materno', '$celular', '$contrasena', '$fecha_nacimiento', '$direccion','$RUDE')";

if ($conexion->query($sql)) {
    echo "Registro guardado exitosamente.<br>";
} else {
    echo "Error: " . $conexion->error;
}

echo "<a href='mostrar.php'>Ver registros</a>";
?>