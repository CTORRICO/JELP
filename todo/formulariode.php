<?php
/*editar los datos de la cuenta*/
$conexion = new mysqli("localhost", "root", "", "based");
$ci = $_GET['ci'];
$resultado = $conexion->query("SELECT * FROM registro WHERE ci='$ci'");
$usuario = $resultado->fetch_assoc();
?>

<form method="POST" action="actualizar.php">
    <input type="hidden" name="ci" value="<?php echo $usuario['ci']; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required><br>

    <label>Apellido Paterno:</label>
    <input type="text" name="apellido_paterno" value="<?php echo $usuario['apellido_paterno']; ?>" required><br>

    <label>Apellido Materno:</label>
    <input type="text" name="apellido_materno" value="<?php echo $usuario['apellido_materno']; ?>" required><br>

    <label>Celular:</label>
    <input type="text" name="celular" value="<?php echo $usuario['celular']; ?>" required><br>

    <label>Fecha de nacimiento:</label>
    <input type="date" name="fecha_nacimiento" value="<?php echo $usuario['fecha_nacimiento']; ?>" required><br>

    <label>Dirección:</label>
    <input type="text" name="direccion" value="<?php echo $usuario['direccion']; ?>" required><br>

    <input type="submit" value="Actualizar">
</form>