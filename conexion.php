<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "loginn"
);

if (!$conexion) {
    die("Error de conexión");
}

?>