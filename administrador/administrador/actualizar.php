<?php
include("conexion.php"); 
$con=conectar();

$id=$_GET['id'];

$sql="SELECT * FROM productos WHERE ID='$id'";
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
					
						<input type="hidden" name="ID" value="<?php echo $row['ID'] ?>">
						
						
							<label for="nombre"><center><h5>Nombre:</h5></center></label>
							<input type="text" class="form-control mb-3" name="nombre" placeholder="Nombre" value="<?php echo $row['nombre'] ?>">
							
							<label for="nombre"><center><h5>Descripcion:</h5></center></label>
							<input type="text" class="form-control mb-3" name="descripcion" placeholder="Descripcion" value="<?php echo $row['descripcion'] ?>">
							
							<label for="nombre"><center><h5>Descuento:</h5></center></label>
							<input type="text" class="form-control mb-3" name="descuento" placeholder="descuento" value="<?php echo $row['descuento'] ?>">
							
							<label for="nombre"><center><h5>Precio:</h5></center></label>
							<input type="text" class="form-control mb-3" name="precio" placeholder="precio" value="<?php echo $row['precio'] ?>">
							
							<label for="nombre"><center><h5>Precio de Costo:</h5></center></label>
							<input type="text" class="form-control mb-3" name="preciocosto" placeholder="precio costo" value="<?php echo $row['preciocosto'] ?>">
							
							<label for="nombre"><center><h5>Categoría:</h5></center></label>
							<input type="text" class="form-control mb-3" name="id_categoria" placeholder="id_categoria" value="<?php echo $row['id_categoria'] ?>">
							
							<label for="nombre"><center><h5>Activo:</h5></center></label>
							<input type="text" class="form-control mb-3" name="activo" placeholder="activo" value="<?php echo $row['activo'] ?>">
							
							
						<input type="submit" class="btn btn-primary btn-block" value="Actualizar">
						<a href="admin.php" class="btn btn-danger">Cancelar</a>
						
				</form>
				</div>
</body>
</html>
