<?php
include("conexion.php");

if(isset($_POST['guardar'])){

    $nombre = $_POST['nombre'];
    $puesto = $_POST['puesto'];
    $salario = $_POST['salario'];

    $insertar = "INSERT INTO empleados(nombre, puesto, salario)
                 VALUES('$nombre', '$puesto', '$salario')";

    $resultado = mysqli_query($conexion, $insertar);

    if($resultado){
        echo "<script>alert('Empleado guardado correctamente');</script>";
    }else{
        echo "<script>alert('Error al guardar');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulario Empleados</title>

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
            background: #007bff;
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

    <h2>Registro de Empleados</h2>

    <form method="POST">

        <input type="text"
               name="nombre"
               placeholder="Nombre del empleado"
               required>

        <input type="text"
               name="puesto"
               placeholder="Puesto"
               required>

        <input type="number"
               step="0.01"
               name="salario"
               placeholder="Salario"
               required>

        <button type="submit" name="guardar">
            Guardar Empleado
        </button>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Puesto</th>
            <th>Salario</th>
        </tr>

        <?php

        $consulta = "SELECT * FROM empleados";
        $resultado = mysqli_query($conexion, $consulta);

        while($fila = mysqli_fetch_assoc($resultado)){

        ?>

        <tr>
            <td><?php echo $fila['id_empleado']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['puesto']; ?></td>
            <td>Q <?php echo $fila['salario']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>