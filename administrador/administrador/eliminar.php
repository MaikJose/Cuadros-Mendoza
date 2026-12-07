<?php
include("conexion2.php"); 
$con=conectar();

$id= $_GET['id'];

$sql="DELETE FROM productos WHERE id='$id'";
$query= mysqli_query($con,$sql);

if($query){
	header("Location:admin.php");
}else{
	echo 'no elimino nada';
}
?>