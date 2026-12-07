<?php
include("conexionregistro.php"); 
$con=conectar();

$id= $_GET['id'];

$sql="DELETE FROM registro HERE id='$id'";
$query= mysqli_query($con,$sql);

if($query){
	header("Location:usuarioregistrado.php");
}else{
	echo 'no elimino nada';
}
?>