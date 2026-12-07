<?php

if(!empty($_POST["btningresar"])){
		if(!empty($_POST["contraseña"]) and !empty($_POST["contraseña"])){
			$correo=$_POST["correo"];
			$contraseña=$_POST["contraseña"];
			
			$sql=$conexion->query("SELECT * FROM registro WHERE correo='$correo' and contraseña='$contraseña'");
			
			if($datos=$sql->fetch_object()){
				header("Location:index1.php");
			}else{
				echo "Datos invalido";
				
			}
			
}else{
	
  echo" Datos Invalidos";
    
}

}
 ?>
    