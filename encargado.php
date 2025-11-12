<?php
session_start();
if(!isset($_SESSION['dni']) || $_SESSION['tipo'] != 'encargado'){
    header("Location: index.php");
    exit();
}

require 'conexion.php';

$dni = $_SESSION['dni'];

// Obtener datos del encargado y su piso
$sql = "SELECT e.ApellidosNombres, p.Nro_Piso
        FROM Empleado e
        JOIN Personal_Enfermeria p ON e.DNI_Personal = p.DNI_Encargado
        WHERE e.DNI_Personal = '$dni'";
$result = $conexion->query($sql);
$encargado = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="estilos.css">

    <title>Panel del Encargado</title>
</head>
<body>
    <h2>Bienvenido, <?php echo $encargado['ApellidosNombres']; ?> (Piso <?php echo $encargado['Nro_Piso']; ?>)</h2>
    
    <h3>Opciones:</h3>
<form action="seleccionar_sala.php" method="get">
    <button type="submit">Distribución Anual por Salas</button>
</form>

    <br>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>
