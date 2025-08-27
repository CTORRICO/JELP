conectar los datos ingresados con lo que ya hay en la base de datos(con errores)
<?php
require 'db.php';
$sql = "SELECT * FROM registro";

$resultado = $conexion->query($sql);
if ($resultado->num_rows > 0) {
    while ($fila=$resultado->fetch_assoc()){
        echo $fila['id']."".$fila['Nombre']."".$fila['Apellidopaterno']."".$fila['Apellidomaterno']."".$fila['CI']."".$fila['Numerodecelular']."".$fila['Contraseña']."".$fila['fechadenacimiento']."".$fila['direccion']."".$fila['RUDE'].
        $id=$fila['id'];

echo "<a href='formularioEditar.php?id=$id'><button>editar</button></a>";
echo "<a href='eliminarregistro.php?id=$id'><button>eliminar</button></a>";
}
} 
?>
