<?php
session_start();
if($_SESSION['cargo']=='administrador'){
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
	echo "<h1>$_SESSION[usuario] </h1>";
	?>
	<a href="exit.php"><button>Cerrar sesion</button></a>
</body>
</html>

<?php 
}
else{
	header("Location:iniciosesion.php");
}


?>