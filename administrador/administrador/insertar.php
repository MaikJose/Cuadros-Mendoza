<?php 
include("conexion.php"); 
$con=conectar();

$id= $_POST['ID'];
$nombre= $_POST['nombre'];
$descripcion= $_POST['descripcion'];
$precio= $_POST['precio'];
$preciocosto= $_POST['preciocosto'];
$descuento= $_POST['descuento'];
$id_categoria= $_POST['id_categoria'];
$activo= $_POST['activo'];

$sql="INSERT  INTO productos VALUES ('$id','$nombre','$descripcion','$precio','$preciocosto','$descuento','$id_categoria','$activo')";
$query= mysqli_query($con, $sql);

//$id_insert=$quey->insert_id;

if($_FILES["archivo"]["error"]>0){
	
	echo "Error al cargar archivo";
}else{
	$permitidos= array("imagen/gif","image/png","application/pdf");
	$limite_kb= 200;
	
	if(in_array($_FILES["archivo"]["type"],$permitidos)&& $_FILES["archivo"]
	["size"] <=$limite_kb* 1024){
		
		$ruta = 'cuadrosmendoza/cuadrosmultiples/nueva/file/'.$id_insert.'/';
		$archivo=$ruta.$_FILES["archivo"]["principal.jpg"];
		
		if(!file_exists($ruta)){
			mkdir($ruta);
		}
		if(!file_exists($archivo)){
			
			$resultado= @move_uploaded_file($_FILES["archivo"]["tmp_name"], 
			$archivo);
			if($resultado){
				echo "archivo guardado";
			
		} else {
				echo "error al guardar";
			}
			
		}else{
			echo "archivo ya existe";
		}
	    }else{
		echo "Archivo no permitido o exede el tamaño";
	}
}


if($query){
	header("Location:admin.php");
}else{
	echo 'no inserto nada';
}


?>