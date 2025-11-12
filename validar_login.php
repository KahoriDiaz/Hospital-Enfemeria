<?php
session_start();
require 'conexion.php';

if(isset($_POST['dni'], $_POST['tipo'])){
    $dni = $_POST['dni'];
    $tipo = $_POST['tipo'];

    if($tipo == 'encargado'){
        $stmt = $conexion->prepare(
            "SELECT e.ApellidosNombres, p.Nro_Piso
            FROM Empleado e
            JOIN Personal_Enfermeria p ON e.DNI_Personal = p.DNI_Encargado
            WHERE e.DNI_Personal = ?"
        );
    } else { // empleado
        $stmt = $conexion->prepare(
            "SELECT DNI_Personal, ApellidosNombres FROM Empleado WHERE DNI_Personal = ?"
        );
    }

    $stmt->bind_param("s", $dni);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $_SESSION['dni'] = $dni;
        $_SESSION['tipo'] = $tipo;

        if($tipo == 'encargado'){
            header("Location: encargado.php");
        } else {
            header("Location: empleado.php");
        }
        exit();
    } else {
        echo "<p>DNI no encontrado o no corresponde al tipo seleccionado.</p>";
        echo "<a href='index.php'>Volver</a>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>
