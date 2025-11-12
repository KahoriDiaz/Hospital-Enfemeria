<?php
session_start();
if(!isset($_SESSION['dni']) || $_SESSION['tipo'] != 'empleado'){
    header("Location: index.php");
    exit();
}

require 'conexion.php';
$dni = $_SESSION['dni'];
$stmt = $conexion->prepare("SELECT ApellidosNombres FROM Empleado WHERE DNI_Personal = ?");
$stmt->bind_param("s", $dni);
$stmt->execute();
$res = $stmt->get_result();
$empleado = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="estilos.css">

    <title>Panel de Empleado</title>
</head>
<body>
    <h2>Bienvenido, <?php echo htmlspecialchars($empleado['ApellidosNombres']); ?></h2>

    <h3>Opciones:</h3>
    <form action="accion_empleado.php" method="post">
        <button type="submit" name="opcion" value="ver_turnos">Ver mis turnos</button><br><br>
        <button type="submit" name="opcion" value="solicitar_permiso">Solicitar permiso especial</button>
    </form>
    <br>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>
