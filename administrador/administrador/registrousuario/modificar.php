<?php 
include("conexion.php"); 
$con=conectar();

$id=$_POST['ID'];
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$username=$_POST['username'];
$password=$_POST['password'];
$correo=$_POST['correo'];



$sql="UPDATE registro SET nombre='$nombre', apellido='$apellido', username='$username',password='$password', correo='$correo' WHERE cargo='$cargo',id='$id'";
$query= mysqli_query($con, $sql);

if($query){
	header("Location:usuarioregistrado.php");
}
?>
