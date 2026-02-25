<?php


require 'conexion.php';

$user = $_GET['user'];
$correo = $_GET['correo'];
$edad = $_GET['edad'];
$genero = $_GET['genero'];
$password = $_GET['password'];


$registro = mysqli_query($link, "INSERT INTO users (user,correo,edad,genero,password) VALUES ('$user','$correo','$edad','$genero','$password')");
echo "300";


// Preparamos y ejecutamos la consulta SQL
$query = "INSERT INTO users (user, correo, edad, genero, password) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($link, $query);
mysqli_stmt_bind_param($stmt, "ssiss", $user, $correo, $edad, $genero, $password);

if (mysqli_stmt_execute($stmt)) {
    echo "Registro exitoso";
} else {
    echo "Error en el registro: " . mysqli_error($link);
}

// Cerrar el statement
mysqli_stmt_close($stmt);

?>