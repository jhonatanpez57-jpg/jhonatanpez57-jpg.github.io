<?php
include("conexion.php");

if(isset($_POST['guardar'])){

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $direccion = $_POST['direccion'];

    $insertar = "INSERT INTO clientes(nombre, telefono, correo, direccion)
                 VALUES('$nombre', '$telefono', '$correo', '$direccion')";

    $resultado = mysqli_query($conexion, $insertar);

    if($resultado){
        echo "<script>alert('Cliente guardado correctamente');</script>";
    }else{
        echo "<script>alert('Error al guardar');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulario Clientes</title>

    <style>
        body{
            font-family: Arial;
            background: #f2f2f2;
        }

        .contenedor{
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input, textarea{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            background: blue;
            color: white;
            border: none;
            padding: 10px;
            margin-top: 15px;
            width: 100%;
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

    <h2>Registro de Clientes</h2>

    <form method="POST">

        <input type="text" name="nombre" placeholder="Nombre" required>

        <input type="text" name="telefono" placeholder="Teléfono" required>

        <input type="email" name="correo" placeholder="Correo" required>

        <textarea name="direccion" placeholder="Dirección"></textarea>

        <button type="submit" name="guardar">
            Guardar Cliente
        </button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Dirección</th>
        </tr>

        <?php

        $consulta = "SELECT * FROM clientes";
        $resultado = mysqli_query($conexion, $consulta);

        while($fila = mysqli_fetch_assoc($resultado)){

        ?>

        <tr>
            <td><?php echo $fila['id_cliente']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['telefono']; ?></td>
            <td><?php echo $fila['correo']; ?></td>
            <td><?php echo $fila['direccion']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>