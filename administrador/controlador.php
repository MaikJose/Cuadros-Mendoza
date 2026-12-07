<?php

if(!empty($_POST["btningresar"])){
		if(!empty($_POST["usuario"]) and !empty($_POST["contraseña"])){
			$usuario=$_POST["usuario"];
			$contraseña=$_POST["contraseña"];
			
			$sql=$conexion->query("SELECT * FROM admin WHERE usuario='$usuario' and contraseña='$contraseña'");
			
			if($datos=$sql->fetch_object()){
				header("Location:selecedit.php");
			}else{
				echo "Datos invalido";
				
			}
			
}else{
	echo "campos vacios";
}

}
?>