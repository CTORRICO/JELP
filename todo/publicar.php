<?php
include "configuracion.php";
session_start();

// Obtener datos de sesión y parámetros
$id = $_SESSION['id'] ?? null;
$nom = $_SESSION['nombre'] ?? null;
$idclase = $_GET['id'] ?? null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $publi = trim($_POST['mensaje'] ?? '');

    if (!$id || !$nom || !$idclase || !$publi) {
        // Datos incompletos, redirigir con error
        header("Location: tablon.html?id=" . urlencode($idclase) . "&error=Datos incompletos");
        exit;
    }

    // Establecer zona horaria local
    date_default_timezone_set('America/La_Paz');

    // Obtener fecha y hora actual en formato correcto
    $fcrea = date("Y-m-d H:i:s");

    // Verificar si la clase existe
    $sql2 = "SELECT * FROM clases WHERE idclases = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("i", $idclase);
    $stmt2->execute();
    $resultado = $stmt2->get_result();

    if ($resultado->num_rows > 0) {
        // Preparar inserción para evitar inyección
        $sql = "INSERT INTO publica (nom_publi, contenido, f_crea, clases_idclases, clases_usuarios_user) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssii", $nom, $publi, $fcrea, $idclase, $id);

        if ($stmt->execute()) {
            header("Location: tablon.html?id=" . urlencode($idclase));
            exit;
        } else {
            header("Location: tablon.html?id=" . urlencode($idclase) . "&error=Error al publicar");
            exit;
        }
    } else {
        header("Location: tablon.html?id=" . urlencode($idclase) . "&error=Clase no encontrada");
        exit;
    }
} else {
    // Si no es POST, solicitud inválida
    header("Location: tablon.html?id=" . urlencode($idclase) . "&error=Solicitud no válida");
    exit;
}
