<?php
session_start();
if(!isset($_SESSION['dni']) || $_SESSION['tipo'] != 'encargado'){
    header("Location: index.php");
    exit();
}

require 'conexion.php';

$dni_encargado = $_SESSION['dni'];

// Obtener piso del encargado
$sql_piso = "SELECT Nro_Piso FROM Personal_Enfermeria WHERE DNI_Encargado = '$dni_encargado'";
$res_piso = $conexion->query($sql_piso);
$piso = $res_piso->fetch_assoc()['Nro_Piso'];

// Año actual
$anio = date('Y');

// Sala seleccionada (GET)
$sala_seleccionada = isset($_GET['sala']) ? intval($_GET['sala']) : 0;

// Obtener todas las salas del piso para el año
$sql_salas = "SELECT s.NumeroSala, s.NombreSala 
              FROM Sala s
              JOIN Distribucion_Anual_Salas d ON s.NumeroSala = d.NumeroSala
              WHERE d.Nro_Piso = $piso AND d.Anio_Distribucion = $anio
              ORDER BY s.NumeroSala";
$res_salas = $conexion->query($sql_salas);

// Obtener empleados asignados si hay sala seleccionada
$asignados = [];
if($sala_seleccionada > 0){
    $sql_asignados = "SELECT DNI_Personal FROM Personal_Asignado_Sala 
                      WHERE NumeroSala = $sala_seleccionada AND Anio_Distribucion = $anio";
    $res_asignados = $conexion->query($sql_asignados);
    while($fila = $res_asignados->fetch_assoc()){
        $asignados[] = $fila['DNI_Personal'];
    }
}

// Obtener empleados del piso cuya subespecialidad coincida con la sala seleccionada
$empleados = [];
if($sala_seleccionada > 0){
    $sql_empleados = "SELECT e.DNI_Personal, e.ApellidosNombres 
                      FROM Empleado e
                      JOIN Personal_Por_Piso p ON e.DNI_Personal = p.DNI_Personal
                      JOIN Sala s ON s.NumeroSala = $sala_seleccionada
                      WHERE p.Nro_Piso = $piso AND e.Subespecialidad = s.NombreSala";
    $res_empleados = $conexion->query($sql_empleados);
    while($fila = $res_empleados->fetch_assoc()){
        $empleados[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Distribución Anual por Sala</title>
</head>
<body>
    <h2>Distribución Anual por Salas (Piso <?php echo $piso; ?>)</h2>

    <!-- Selección de sala -->
    <form method="get" action="">
        <label for="sala">Seleccione una sala:</label>
        <select name="sala" id="sala" onchange="this.form.submit()">
            <option value="">--Seleccione--</option>
            <?php while($fila = $res_salas->fetch_assoc()): ?>
                <option value="<?php echo $fila['NumeroSala']; ?>" 
                    <?php if($fila['NumeroSala'] == $sala_seleccionada) echo "selected"; ?>>
                    <?php echo $fila['NombreSala']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <?php if($sala_seleccionada > 0): ?>
        <h3>Asignar empleados a la sala</h3>
        <?php if(count($empleados) > 0): ?>
            <form method="post" action="guardar_distribucion.php">
                <input type="hidden" name="sala" value="<?php echo $sala_seleccionada; ?>">
                <ul>
                    <?php foreach($empleados as $emp): ?>
                        <li>
                            <label>
                                <input type="checkbox" name="empleados[]" value="<?php echo $emp['DNI_Personal']; ?>" 
                                <?php if(in_array($emp['DNI_Personal'], $asignados)) echo "checked"; ?>>
                                <?php echo $emp['ApellidosNombres']; ?>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <button type="submit">Guardar Asignaciones</button>
            </form>
        <?php else: ?>
            <p>No hay empleados disponibles para esta sala (verifica subespecialidad y piso).</p>
        <?php endif; ?>
    <?php else: ?>
        <p>Selecciona una sala para asignar empleados.</p>
    <?php endif; ?>

    <br><a href="encargado.php">Volver al panel del encargado</a>
</body>
</html>
