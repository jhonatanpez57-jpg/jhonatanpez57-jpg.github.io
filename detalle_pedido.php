<?php
include("conexion.php");

if(isset($_POST['guardar'])){

    $id_pedido = $_POST['id_pedido'];
    $id_platillo = $_POST['id_platillo'];
    $cantidad = $_POST['cantidad'];
    $precio_unitario = $_POST['precio_unitario'];

    $insertar = "INSERT INTO detalle_pedido
                (id_pedido, id_platillo, cantidad, precio_unitario)
                VALUES
                ('$id_pedido', '$id_platillo', '$cantidad', '$precio_unitario')";

    $resultado = mysqli_query($conexion, $insertar);

    if($resultado){
        echo "<script>alert('Detalle guardado correctamente');</script>";
    }else{
        echo "<script>alert('Error al guardar');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detalle Pedido</title>

    <style>

        body{
            font-family: Arial;
            background: #f2f2f2;
        }

        .contenedor{
            width: 500px;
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
            background: green;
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

    <h2>Detalle de Pedido</h2>

    <form method="POST">

        <input type="number"
               name="id_pedido"
               placeholder="ID Pedido"
               required>

        <input type="number"
               name="id_platillo"
               placeholder="ID Platillo"
               required>

        <input type="number"
               name="cantidad"
               placeholder="Cantidad"
               required>

        <input type="number"
               step="0.01"
               name="precio_unitario"
               placeholder="Precio Unitario"
               required>

        <button type="submit" name="guardar">
            Guardar Detalle
        </button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>ID Pedido</th>
            <th>ID Platillo</th>
            <th>Cantidad</th>
            <th>Precio</th>
        </tr>

        <?php

        $consulta = "SELECT * FROM detalle_pedido";
        $resultado = mysqli_query($conexion, $consulta);

        while($fila = mysqli_fetch_assoc($resultado)){

        ?>

        <tr>
            <td><?php echo $fila['id_detalle']; ?></td>
            <td><?php echo $fila['id_pedido']; ?></td>
            <td><?php echo $fila['id_platillo']; ?></td>
            <td><?php echo $fila['cantidad']; ?></td>
            <td>Q <?php echo $fila['precio_unitario']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>