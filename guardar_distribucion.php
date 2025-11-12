<?php
session_start();
if(!isset($_SESSION['dni']) || $_SESSION['tipo'] != 'encargado'){
    header("Location: index.php");
    exit();
}

require 'conexion.php';

// Validar que se envió sala
if(!isset($_POST['sala']) || empty($_POST['sala'])){
    die("Error: No se seleccionó ninguna sala. Vuelve y selecciona primero una sala.");
}

$sala = intval($_POST['sala']);
$empleados = isset($_POST['empleados']) ? $_POST['empleados'] : [];
$anio = date('Y');

// Verificar que la sala exista en Distribucion_Anual_Salas
$check_sql = "SELECT * FROM Distribucion_Anual_Salas WHERE NumeroSala = $sala AND Anio_Distribucion = $anio";
$res = $conexion->query($check_sql);
if($res->num_rows == 0){
    die("Error: La sala $sala para el año $anio no existe en Distribucion_Anual_Salas");
}

// Eliminar asignaciones anteriores
$sql_delete = "DELETE FROM Personal_Asignado_Sala WHERE NumeroSala = $sala AND Anio_Distribucion = $anio";
$conexion->query($sql_delete);

// Insertar los seleccionados
foreach($empleados as $dni_emp){
    $dni_emp = $conexion->real_escape_string($dni_emp);
    $sql_insert = "INSERT INTO Personal_Asignado_Sala (Anio_Distribucion, NumeroSala, DNI_Personal, Rol)
                   VALUES ($anio, $sala, '$dni_emp', 'Enfermero')";
    $conexion->query($sql_insert);
}

// Redirigir de vuelta a la sala seleccionada
header("Location: seleccionar_sala.php?sala=$sala");
exit();
