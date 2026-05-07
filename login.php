<?php
session_start();
include("conexion.php");

if(isset($_POST['ingresar'])){

    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    $consulta = "SELECT * FROM usuarios
                 WHERE usuario='$usuario'
                 AND contraseña='$contraseña'";

    $resultado = mysqli_query($conexion, $consulta);

    if(mysqli_num_rows($resultado) > 0){

        $_SESSION['usuario'] = $usuario;

        header("Location: menu.php");

    }else{
        echo "<script>alert('Usuario o contraseña incorrectos');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Restaurante</title>

    <style>

        body{
            font-family: Arial;
            background: #f2f2f2;
        }

        .login{
            width: 350px;
            margin: 100px auto;
            background: white;
            padding: 30px;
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

        h2{
            text-align: center;
        }

    </style>

</head>
<body>

<div class="login">

    <h2>Login Restaurante</h2>

    <form method="POST">

        <input type="text"
               name="usuario"
               placeholder="Usuario"
               required>

        <input type="password"
               name="contraseña"
               placeholder="Contraseña"
               required>

        <button type="submit" name="ingresar">
            Ingresar
        </button>

    </form>

</div>

</body>
</html>