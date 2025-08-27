<?php
$host="localhost";
$user = "root";
$pass = "";
$dbname = "bd_vicmac";

$conn = new mysqli ($host, $user, $pass, $dbname);

if ($conn-> connect_error){
    die ("conexion fallida".$conn->connect_error);
}
?>