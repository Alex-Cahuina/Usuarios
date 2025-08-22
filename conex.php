<?php
    $server = "localhost";
    $user = "root";
    $pass = "";
    $db = "BDusuarios";

    $conexion = new mysqli($server, $user, $pass, $db);

    if ($conexion->connect_error) {
        die("Connection fallida: " . $conexion->connect_error);
    }
?>
