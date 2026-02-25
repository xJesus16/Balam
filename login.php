<?php

require "conexion.php";
$email = $_GET["email"];
$password = $_GET["password"];


$login = mysqli_query($link, "SELECT * FROM usuarios WHERE email = '$email' AND binary password = '$password'");

if (mysqli_num_rows($login) > 0) {
    echo "101";

} else {
    echo "102";

}

?>