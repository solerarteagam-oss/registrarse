<?php
session_start();
include("conexion.php");

if(isset($_POST['ingresar'])){

    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];
    $correo = $_POST['correo'];
    $genero = $_POST['genero'];
    $edad = $_POST['edad'];

    $consulta = "SELECT * FROM usuarios
                WHERE usuario='$usuario'
                AND contraseña='$contraseña'
                AND correo='$correo'";

    $resultado = mysqli_query($conexion, $consulta);

    if(mysqli_num_rows($resultado) > 0){

        $_SESSION['usuario'] = $usuario;

        header("Location: inicio.php");
        exit();

    }else{
        echo "<h2>Usuario, correo o contraseña incorrectos</h2>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>Iniciar Sesión</h1>

    <form method="POST" onsubmit="return validarFormulario()">

        <label>Correo:</label><br>
        <input type="email" id="correo" name="correo" required>
        <br><br>

        <label>Usuario:</label><br>
        <input type="text" id="usuario" name="usuario" required>
        <br><br>

        <label>Contraseña:</label><br>
        <input type="password" id="contraseña" name="contraseña" required>
        <br><br>

        <label>Género:</label><br>
        <select id="genero" name="genero" required>
            <option value="">Seleccione...</option>
            <option value="Masculino">Masculino</option>
            <option value="Femenino">Femenino</option>
            <option value="Otro">Otro</option>
        </select>
        <br><br>

        <label>Edad:</label><br>
        <input type="number" id="edad" name="edad" required>
        <br><br>

        <input type="submit" name="ingresar" value="Ingresar">

    </form>

    <script>

        function validarFormulario(){

            let usuario = document.getElementById("usuario").value;
            let contraseña = document.getElementById("contraseña").value;
            let genero = document.getElementById("genero").value;
            let edad = document.getElementById("edad").value;

            if(usuario.length < 3){
                alert("El usuario debe tener mínimo 3 caracteres");
                return false;
            }

            if(contraseña.length < 4){
                alert("La contraseña debe tener mínimo 4 caracteres");
                return false;
            }

            if(genero == ""){
                alert("Seleccione un género");
                return false;
            }

            if(edad < 1 || edad > 120){
                alert("Ingrese una edad válida");
                return false;
            }

            return true;
        }

    </script>

</body>
</html>