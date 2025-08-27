<?php
/*guardar los nuevos datos que se pongan al momento de editar*/
$conexion = new mysqli("localhost", "root", "", "based");

$ci = $_POST['CI'];
$nombre = $_POST['nombre'];
$apellido_paterno = $_POST['apellidoPaterno'];
$apellido_materno = $_POST['apellidoMaterno'];
$celular = $_POST['Celular'];
$fecha_nacimiento = $_POST['fechadenacimiento'];
$direccion = $_POST['direccion'];
$contrasena =$_POST['Contraseña'];

$sql = "UPDATE estudiantes SET 
    nombre='$nombre',
    Apellidopaterno='$apellido_paterno',
    Apellidomaterno='$apellido_materno',
    Numerodecelular='$celular',
    fechadenacimiento='$fecha_nacimiento',
    direccion='$direccion',
    Contraseña='$contrasena'

WHERE CI='$ci'";

if ($conexion->query($sql)) {
    echo "Registro actualizado correctamente.<br>";
} else {
    echo "Error al actualizar: " . $conexion->error;
}

echo "<a href='read.php'>Volver a la lista</a>";
?>