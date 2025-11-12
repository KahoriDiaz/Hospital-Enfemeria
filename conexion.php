<?php
$servidor = "localhost";   
$usuario = "root";         
$clave = "hola";             
$baseDatos = "HospitalDeEnfermeria"; 

$conexion = new mysqli($servidor, $usuario, $clave, $baseDatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
} else {
}
?>
