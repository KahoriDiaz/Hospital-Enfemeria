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
        WHERE e.DNI_Personal = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $dni);
$stmt->execute();
$res = $stmt->get_result();
$encargado = $res->fetch_assoc();
$piso = $encargado['Nro_Piso'];
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="estilos.css">

    <title>Distribución Manual por Salas</title>
</head>
<body>
<h2>Distribución Manual de Personal por Salas (Piso <?php echo $piso; ?>)</h2>

<form action="guardar_distribucion.php" method="post">
<?php
// Traer salas del piso
$sql_salas = "SELECT d.NumeroSala, s.NombreSala, d.MinimosXTurno
              FROM Distribucion_Anual_Salas d
              JOIN Sala s ON d.NumeroSala = s.NumeroSala
              WHERE d.Nro_Piso = ?";
$stmt_salas = $conexion->prepare($sql_salas);
$stmt_salas->bind_param("i", $piso);
$stmt_salas->execute();
$res_salas = $stmt_salas->get_result();

while($sala = $res_salas->fetch_assoc()){
    $numeroSala = $sala['NumeroSala'];
    $nombreSala = $sala['NombreSala'];
    $minimos = $sala['MinimosXTurno'];

    echo "<h3>Sala $numeroSala - $nombreSala (Mínimo: $minimos)</h3>";

    // Traer empleados del piso cuya subespecialidad coincide
    $sql_emp = "SELECT e.DNI_Personal, e.ApellidosNombres
                FROM Personal_Por_Piso pp
                JOIN Empleado e ON pp.DNI_Personal = e.DNI_Personal
                WHERE pp.Nro_Piso = ? AND e.Subespecialidad = ?";
    $stmt_emp = $conexion->prepare($sql_emp);
    $stmt_emp->bind_param("is", $piso, $nombreSala);
    $stmt_emp->execute();
    $res_emp = $stmt_emp->get_result();

    if($res_emp->num_rows > 0){
        echo "<ul>";
        while($emp = $res_emp->fetch_assoc()){
            echo "<li>
                <input type='checkbox' name='asignados[$numeroSala][]' value='".$emp['DNI_Personal']."'> 
                ".$emp['ApellidosNombres']."
            </li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:red;'>No hay empleados disponibles para esta sala.</p>";
    }
}
?>
<br>
<input type="submit" value="Guardar Distribución">
</form>
<br>
<a href="encargado.php">Volver al Panel</a>
</body>
</html>
