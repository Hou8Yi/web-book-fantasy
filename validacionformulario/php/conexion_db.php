<?php
$conexion = mysqli_connect("localhost", "root", "", "register_db");
 if ($conexion) {
    echo "Se ha realizado exitosa-mente la conexion";
 } else{
    echo "No se ha realizado la conexion mongol";
 }
?>