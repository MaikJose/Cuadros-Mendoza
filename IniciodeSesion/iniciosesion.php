<?php
session_start();
session_destroy();
include("conexion.php");
?>
<!DOCTYPE html> 
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesion</title>
    <link rel="stylesheet" href="css/login.css">
	
</head>
<header class="header">
              <header class="header">
                <a href="../index.php">

                <center><img src="../IniciodeSesion/imagen/mendoza.png" alt="logo" class="logo-img"></center>
                 </a>
<body  background="../IniciodeSesion/imagen/descarga.jpg" >

		<h1><center>¡Iniciar Sesión!</center></h1>
</header>

	 
<div class="form">
<form action="" method="POST">
	
	<center><h3>Usuario</h3>
	<br>
	<p><input type="text" name="Nusuario" placeholder="Usuario"></p>
	
	<label for="nombre"><center>Contraseña</center></label>
	<p><input type="password" name="pass" placeholder="Contraseña"></p>
	
    <p><input type="submit" name="iniciosesion" placeholder="Inicia Sesion">
   <input type="reset" value="Limpiar"></p>

    <nav>
    <center><h2><a class="nav__items nav__items--footer" href="../registro.html">¿Eres nuevo? Registrate</a></h2>
    </nav>
    </nav>
  
</form>
	</div>
        



</body>

</html>