<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuadros Mendoza</title>

    <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
  integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
  crossorigin="anonymous">

</head>
<body>
<header>
        <div class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a href="#" class="navbar-brand">
                    <strong>Administracion de los Cuadros</strong>
                </a>
</header>
<center>
<br>
<h2>Usuario de Administracion</h2> 
	 <br>
<?php 
include "conexion.php";
include "controlador.php";

?>
	 
<div class="form" class="col-5">
<form action="administrador/admin.php" method="POST">
	
    <label form="nombre"><center>Usuario</center></label>
    <br>
    <input type="text" name="usuario" placeholder="usuario" required="">
    <br>
    <br>
    <label form="nombre"><center>Contraseña</center></label>
    <br>
    <input type="password" name="contraseña" placeholder="Contraseña" required="">
    <br>
    <br>
   
    <input name="btningresar" type="submit"  value="Iniciar Sesion">
    <input type="reset" value="Limpiar">
    <br>
    <br>

</form>
	</div>
        </center>
</body>
</html>