<?php
session_start();
if(!isset($_SESSION['dni']) || $_SESSION['tipo'] != 'encargado'){
    header("Location: index.php");
    exit();
}

require 'conexion.php';

$dni = $_SESSION['dni'];
$numeroSala = $_GET['numeroSala'];

// Piso del encargado
$sql = "SELECT Nro_Piso FROM Personal_Enfermeria WHERE DNI_Encargado = '$dni'";
$res = $conexion->query($sql);
$encargado = $res->fetch_assoc();
$piso = $encargado['Nro_Piso'];

// Nombre de la sala
$sql = "SELECT NombreSala FROM Sala WHERE NumeroSala = '$numeroSala'";
$res = $conexion->query($sql);
$sala = $res->fetch_assoc();
$nombreSala = $sala['NombreSala'];

// Empleados ya asignados a esta sala y año actual
$anio = date("Y");
$sql = "SELECT DNI_Personal FROM Personal_Asignado_Sala 
        WHERE NumeroSala = $numeroSala AND Anio_Distribucion = $anio";
$res = $conexion->query($sql);
$asignados = [];
while($row = $res->fetch_assoc()){
    $asignados[] = $row['DNI_Personal'];
}

// Empleados disponibles en el piso del encargado cuya subespecialidad coincide con la sala
$stmt = $conexion->prepare("SELECT e.DNI_Personal, e.ApellidosNombres
                            FROM Personal_Por_Piso pp
                            JOIN Empleado e ON pp.DNI_Personal = e.DNI_Personal
                            WHERE pp.Nro_Piso = ? AND e.Subespecialidad = ?");
$stmt->bind_param("is", $piso, $nombreSala);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="estilos.css">

    <title>Asignar Personal - Sala <?php echo $nombreSala; ?></title>
</head>
<body>
    <h2>Asignar Personal a Sala: <?php echo $nombreSala; ?></h2>
    <form action="guardar_distribucion.php" method="post">
        <input type="hidden" name="numeroSala" value="<?php echo $numeroSala; ?>">
        <input type="hidden" name="anio" value="<?php echo $anio; ?>">
        <?php while($emp = $result->fetch_assoc()): ?>
            <input type="checkbox" name="empleados[]" value="<?php echo $emp['DNI_Personal']; ?>"
                <?php echo in_array($emp['DNI_Personal'], $asignados) ? 'checked' : ''; ?>>
            <?php echo $emp['ApellidosNombres']; ?><br>
        <?php endwhile; ?>
        <br>
        <input type="submit" value="Guardar Asignación">
    </form>
    <br>
    <a href="seleccionar_sala.php">Volver a Salas</a>
</body>
</html>
