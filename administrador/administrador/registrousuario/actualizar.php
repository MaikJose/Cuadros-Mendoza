<?php
include("conexion.php"); 
$con=conectar();

$id=$_GET['id'];

$sql="SELECT * FROM registro WHERE ID='$id'";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);
?>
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
    <link href="cssnueva/estilo.css" rel="stylesheet">
</head>
<body>

			<center><h2>Modificar Informacion</h2></center>

			<div class="container mt-5">
				<form action="modificar.php" method="POST">
					
						<input type="hidden" name="ID" value="<?php echo $row['id'] ?>">
						
						
							
							<input type="text" class="form-control mb-3" name="nombre" placeholder="Nombre" value="<?php echo $row['nombre'] ?>">
							<input type="text" class="form-control mb-3" name="apellido" placeholder="Descripcion" value="<?php echo $row['apellido'] ?>">
							<input type="text" class="form-control mb-3" name="username" placeholder="descuento" value="<?php echo $row['username'] ?>">
							<input type="text" class="form-control mb-3" name="password" placeholder="precio" value="<?php echo $row['password'] ?>">
							<input type="text" class="form-control mb-3" name="correo" placeholder="precio costo" value="<?php echo $row['correo'] ?>">
							
							
						<input type="submit" class="btn btn-primary btn-block" value="Actualizar">
						
				</form>
				</div>
</body>
</html>
