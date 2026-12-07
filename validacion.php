<?php
$correo=$_POST['correo'];
$contraseña=$_POST['contraseña'];
session_start();
$_SESSION['correo']=$correo;

$conexion = mysqli_connect("localhost","root","","mendoza");

$consulta="SELECT * FROM registro Where correo='$correo' and contraseña='$contraseña'";
$resultado=mysqli_query($conexion, $consulta);

$filas=mysqli_num_rows($resultado);

if($filas){
	header("Location.index.php");
	
}else{
	?>
	<?php
	include("iniciosesion.html");
	?>
	<h2 class="bad">ERROR DE AUTENTIFICACIÒN</h2>
	<?php
}
mysqli_free_result($resultado);
mysqli_close($conexion);

	