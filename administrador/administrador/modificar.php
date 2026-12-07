<?php 
include("conexion.php"); 
$con=conectar();

$id= $_POST['ID'];
$nombre=$_POST['nombre'];
$descripcion=$_POST['descripcion'];
$precio=$_POST['precio'];
$preciocosto=$_POST['preciocosto'];
$descuento=$_POST['descuento'];
$id_categoria=$_POST['id_categoria'];
$activo=$_POST['activo'];

$sql="UPDATE productos SET nombre='$nombre', descripcion='$descripcion', precio='$precio',preciocosto='$preciocosto', descuento='$descuento', id_categoria='$id_categoria', activo='$activo' WHERE ID='$id'";
$query= mysqli_query($con, $sql);

if($query){
	header("Location:admin.php");
}
?>
