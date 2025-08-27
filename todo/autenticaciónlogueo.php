<?php
session_start();
$servidor="localhost";
$usuario="root"; 
$contraseña="";
$basededatos="bd_vicmac";
$conexion = new mysqli($servidor, $usuario, $contraseña, $basededatos);

if ($conexion->connect_error) {
    echo "Hubo un error";
}

$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];


$sql = "SELECT * FROM estudiantes WHERE usuario='$usuario' AND contraseña='$contraseña'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    $_SESSION['usuario'] = $fila['usuario'];
    $_SESSION['contraseña'] = $fila['contraseña'];
    $_SESSION['rol'] = $fila['rol'];
    if ($fila['rol'] == 'profesor') {
        header("Location: clases.php");
    } else {
        header("Location: clasesE.php");
    }
    exit();
} else {
    echo "Credenciales incorrectas";
}
?>