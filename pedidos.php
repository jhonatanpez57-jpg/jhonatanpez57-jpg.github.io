<?php
include("conexion.php");

if(isset($_POST['guardar'])){

    $id_cliente = $_POST['id_cliente'];
    $id_empleado = $_POST['id_empleado'];
    $fecha = $_POST['fecha'];

    $insertar = "INSERT INTO pedidos(id_cliente, id_empleado, fecha)
                 VALUES('$id_cliente', '$id_empleado', '$fecha')";

    $resultado = mysqli_query($conexion, $insertar);

    if($resultado){
        echo "<script>alert('Pedido guardado correctamente');</script>";
    }else{
        echo "<script>alert('Error al guardar');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulario Pedidos</title>

    <style>

        body{
            font-family: Arial;
            background: #f2f2f2;
        }

        .contenedor{
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            width: 100%;
            padding: 10px;
            background: orange;
            color: white;
            border: none;
            margin-top: 15px;
            cursor: pointer;
        }

        table{
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        table, th, td{
            border: 1px solid black;
        }

        th, td{
            padding: 8px;
            text-align: center;
        }

    </style>

</head>
<body>

<div class="contenedor">

    <h2>Registro de Pedidos</h2>

    <form method="POST">

        <input type="number"
               name="id_cliente"
               placeholder="ID Cliente"
               required>

        <input type="number"
               name="id_empleado"
               placeholder="ID Empleado"
               required>

        <input type="date"
               name="fecha"
               required>

        <button type="submit" name="guardar">
            Guardar Pedido
        </button>

    </form>

    <table>

        <tr>
            <th>ID Pedido</th>
            <th>ID Cliente</th>
            <th>ID Empleado</th>
            <th>Fecha</th>
        </tr>

        <?php

        $consulta = "SELECT * FROM pedidos";
        $resultado = mysqli_query($conexion, $consulta);

        while($fila = mysqli_fetch_assoc($resultado)){

        ?>

        <tr>
            <td><?php echo $fila['id_pedido']; ?></td>
            <td><?php echo $fila['id_cliente']; ?></td>
            <td><?php echo $fila['id_empleado']; ?></td>
            <td><?php echo $fila['fecha']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>