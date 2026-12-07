<?php
require 'conexion2.php';

$id=$_POST['id'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$username= $_POST['username'];
$password = $_POST['password'];
$correo = $_POST['correo'];
$cargo = $_POST['cargo'];

$insertar = "INSERT INTO registro VALUES  ('$id','$nombre','$apellido','$username','$password','$correo','$cargo')";

$query = mysqli_query($conectar,$insertar);

if ($query){
	echo "Datos guardados correctamente...";
header("location:IniciodeSesion/iniciosesion.php");
}else {
	echo"No se guardado ningun dato";
}

?>