<?php
function conection(){
    $host = "localhost";
    $port = 3306;
    $user = "root";
    $pass = "";
    $bd   = "lista_santaclose";

    $conec = mysqli_connect($host, $user, $pass, $bd, $port);
    if(!$conec){
        die("Error de conexion: " . mysqli_connect_error());
    }
    mysqli_set_charset($conec, "utf8mb4");
    return $conec;
}
?>