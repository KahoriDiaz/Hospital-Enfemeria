<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="estilos.css">

    <meta charset="UTF-8">
    <title>Inicio - Hospital de Enfermería</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        input {
            padding: 10px;
            width: 250px;
            font-size: 16px;
            margin-bottom: 15px;
        }
        button {
            width: 270px;
            padding: 10px;
            margin: 5px 0;
            border: none;
            background: #007bff;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Hospital de Enfermería</h2>
    <p>Ingrese su DNI para continuar</p>
    <form action="validar_login.php" method="POST">
        <input type="text" name="dni" placeholder="Ingrese su DNI" required maxlength="8"><br>
        <button type="submit" name="tipo" value="encargado">Ingresar como Encargado</button><br>
        <button type="submit" name="tipo" value="empleado">Ingresar como Empleado</button>
    </form>
</div>

</body>
</html>
