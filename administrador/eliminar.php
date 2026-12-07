<?php
include("conexion2.php"); 
$con=conectar();

$id= $_GET['id'];

$sql="DELETE FROM detalle_compra WHERE id='$id'";
$query= mysqli_query($con,$sql);

if($query){
	header("Location:reportes.php");
}else{
	echo 'no elimino nada';
}
?>