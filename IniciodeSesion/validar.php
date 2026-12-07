<?php
$usuario=$_POST['Nusuario'];
$contraseña=$_POST['Ncontraseña'];
session_start();
$_SESSION['Nusuario']=$usuario;

$conexion=mysqli_connect("localhost","root","","roles");

$consulta="SELECT * FROM usuarios where usuario='$usuario' and contraseña='$contraseña'";
$resultado=mysqli_query($conexion,$consulta);

$filas=mysqli_fetch_array($resultado);

if($filas['id_cargo']==1){ //administrador
    header("Location: admin.php");

}else
if($filas['id_cargo']==2){ //cliente
header("Location: cliente.php");
}
else{
    ?>
    <?php
    include("index.html");
    ?>
    <h1 class="bad">ERROR EN LA AUTENTIFICACION</h1>
    <?php
}
mysqli_free_result($resultado);
mysql_close($conexion);

