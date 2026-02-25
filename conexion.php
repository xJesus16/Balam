<?php
    global $host,$user,$pass,$db;

    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db = 'vuforia';

    $link = mysqli_connect($host,$user,$pass,$db,3308) or die ("Error en la conexion");
    mysqli_select_db($link,$db) or die ("Error en la base de datos");

?>


