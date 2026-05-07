<?php
include("conexion.php");

if(isset($_POST['guardar'])){

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];

    $insertar = "INSERT INTO platillos(nombre, descripcion, precio)
                 VALUES('$nombre', '$descripcion', '$precio')";

    $resultado = mysqli_query($conexion, $insertar);

    if($resultado){
        echo "<script>alert('Platillo guardado correctamente');</script>";
    }else{
        echo "<script>alert('Error al guardar');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulario Platillos</title>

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

        input, textarea{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            width: 100%;
            padding: 10px;
            background: #28a745;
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

    <h2>Registro de Platillos</h2>

    <form method="POST">

        <input type="text"
               name="nombre"
               placeholder="Nombre del platillo"
               required>

        <textarea name="descripcion"
                  placeholder="Descripción del platillo"
                  required></textarea>

        <input type="number"
               step="0.01"
               name="precio"
               placeholder="Precio"
               required>

        <button type="submit" name="guardar">
            Guardar Platillo
        </button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
        </tr>

        <?php

        $consulta = "SELECT * FROM platillos";
        $resultado = mysqli_query($conexion, $consulta);

        while($fila = mysqli_fetch_assoc($resultado)){

        ?>

        <tr>
            <td><?php echo $fila['id_platillo']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['descripcion']; ?></td>
            <td>Q <?php echo $fila['precio']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>