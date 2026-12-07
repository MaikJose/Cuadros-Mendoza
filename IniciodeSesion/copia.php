<?php

	$conexion=mysqli_connect("localhost","root","","mendoza");
	$consulta=mysqli_query($conexion,"SELECT * FROM registrousuario  WHERE usuario='$ombre' 
				AND contraseña='$contraseña'");
	$detalles=mysqli_fetch_array($consulta);
	
?>