	<?php
	if(isset($_POST['iniciosesion'])){
		if(strlen($_POST['Nusuario'])>=1 && strlen($_POST['pass'])>=1){
			$Nombre=$_POST['Nusuario'];
			$Contra=$_POST['pass'];
			
			
			$conexion=mysqli_connect("localhost","root","","mendoza");
			$consulta=mysqli_query($conexion,"SELECT * FROM registro WHERE correo=
			'$Nombre' AND password ='$Contra'");
			
			$detalles=mysqli_fetch_array($consulta);
			
			if($detalles){
				session_start();
				$_SESSION['usuario'] = $detalles['email'];
				$_SESSION['id'] = $detalles['id'];
				
				if($_SESSION['id']=='1'){
					header("Location: admin.php");
				}
				if($_SESSION['id']!=='1'){
					header("Location: cliente.php");
				}
			}
			else{
				echo "El usuario no existe";
			}
			
		}
		else{
			echo "completa";
	}
}
	?>