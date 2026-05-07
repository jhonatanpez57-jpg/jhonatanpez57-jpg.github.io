<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistema Restaurante</title>

    <style>

        body{
            font-family: Arial;
            background: #f2f2f2;
            text-align: center;
        }

        .contenedor{
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        a{
            display: block;
            background: #007bff;
            color: white;
            padding: 15px;
            margin-top: 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover{
            background: #0056b3;
        }

        h1{
            color: #333;
        }

    </style>

</head>
<body>

<div class="contenedor">

    <h1>Menú Principal Restaurante</h1>

    <a href="clientes.php">Clientes</a>

    <a href="empleados.php">Empleados</a>

    <a href="pedidos.php">Pedidos</a>

    <a href="platillos.php">Platillos</a>

    <a href="detalle_pedido.php">Detalle Pedido</a>

    <a href="logout.php" style="background:red;">
        Cerrar Sesión
    </a>

</div>

</body>
</html>