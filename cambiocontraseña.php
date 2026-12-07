<!DOCTYPE html> 
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurar Contraseña</title>
    <link rel="stylesheet" href="css/login.css">
	
</head>
<header class="header">
                <a href="index1.php">

                <center><img src="IniciodeSesion/imagen/mendoza.png" alt="logo" class="logo-img"></center>
                 </a>
<body  background="IniciodeSesion/imagen/clientes2.jpg">

		<h1><center>Cambio de Contraseña</center></h1>
</header>
    <div class="img-fondo">

        <div class="velo-negro">

<div class="form">
<form action="index1.php" method="POST">

    <input type="text" name="correo" placeholder="@gmail" required="">
    <br>
    <br>
    <input type="password" name="contraseña" placeholder="Nueva Contraseña" required="">
    <br>
    <br>   
    <input type="password" name="contraseña" placeholder="Confirmar Contraseña" required="">
<br>
<br>
    <input type="submit"  value="Restaurar" href="index1.php">
    <input type="reset" value="Limpiar">
    <br>
    <br>
</form>
	</div>
        
</body>

</html>