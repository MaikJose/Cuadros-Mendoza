	<?php
	if(isset($_POST['iniciosesion'])){
		if(strlen($_POST['Nusuario'])>=1 && strlen($_POST['pass'])>=1){
			$Nombre=$_POST['Nusuario'];
			$Contra=$_POST['pass'];
			
			
			$conexion=mysqli_connect("localhost","root","","mendoza");
			$consulta=mysqli_query($conexion,"SELECT * FROM registro WHERE username=
			'$Nombre' AND password ='$Contra'");
			
			$detalles=mysqli_fetch_array($consulta);
			
			if($detalles){
				session_start();
				$_SESSION['usuario'] = $detalles['username'];
				$_SESSION['cargo'] = $detalles['cargo'];
				
				if($_SESSION['cargo']=='administrador'){
					header("Location:../indexadmin.php");
				}
				if($_SESSION['cargo']==''){
					header("Location: ../index1.php");
				}
			}
			else{
				echo "<h1>El usuario no existe</h1>";
				
			}
			
		}
		else{
			echo "completa";
	}
}
	?>