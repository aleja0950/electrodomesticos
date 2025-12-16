<?php
require_once("../config/config.php");
function insertar( $nombre, $apellido, $identificacion,
 $contrasena) {
    global $con;
        $query = "INSERT INTO usuarios(nombre, apellido, identificacion,
        contraseña)
                 VALUES ('$nombre', '$apellido', '$identificacion',
               '$contrasena')";

         return mysqli_query ($con, $query);
}
     
