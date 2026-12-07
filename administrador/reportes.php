<?php
include("conexion2.php");
$con=conectar();

$sql="SELECT * FROM detalle_compra";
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
<header>
        <div class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a href="#" class="navbar-brand">
                    <strong>Reportes de Compras</strong>
                </a>
                
            </div>
        </div>
    </header>

				<div class="container mt-5">
					<div class="row">
					
					
						
						<div class="col-md-8">
						<h1>Articulos VENDIDOS</h1>
						<input type="text" class="form-control" id="buscar"	value="<?php echo $_POST["buscar"] ?>">
									<th>ID</th>
									<th>Nombre</th>
									<th>Descripcion</th>
									<th>Precio</th>
									<th>Precio Costo</th>
									<th>Descuento</th>					
									</tr>	
								</thead>
								<tbody>
										<?php 
											while($row=mysqli_fetch_array($query)){
										?>
											<tr>
											<th><?php echo $row['id'] ?></th>
											<th><?php echo $row['id_compra'] ?></th>
											<th><?php echo $row['id_producto'] ?></th>
											<th><?php echo $row['nombre'] ?></th>
											<th><?php echo $row['precio'] ?></th>
											<th><?php echo $row['cantidad'] ?></th>
											<th><a href="eliminar.php?id=<?php echo $row['id']?>" class="btn btn-danger">Eliminar</a></th>
											</tr>
										<?php
											}
										?>
										
										
									
								
								</tbody>
							</table>
						
						</div>
						</div>
					</div>
					
					
					
	</div>
	</div>
	<div class="container mt-5">
					<div class="row">
					
						<div class="col-md-3">
							<h3>Ingrese Nuevo Articulo</h3>
							<form action="insertar.php" method="POST" enctype="multipart/form-data">
								<input type="text" class="form-control mb-3" name="ID" placeholder="ID">
								<input type="text" class="form-control mb-3" name="nombre" placeholder="Nombre">
								<input type="text" class="form-control mb-3" name="descripcion" placeholder="Descripcion">
								<input type="text" class="form-control mb-3" name="precio" placeholder="Precio">
								<input type="text" class="form-control mb-3" name="preciocosto" placeholder="Precio Costo">
								<input type="text" class="form-control mb-3" name="descuento" placeholder="Descuento">
								<input type="text" class="form-control mb-3" name="id_categoria" placeholder="Categoria">
								<input type="text" class="form-control mb-3" name="activo" placeholder="Activo">
								
								<input type="file" class="form-control mb-3" name="archivo" id="archivo" accept="image/*">
								
								<input type="submit" class="btn btn-primary" >
							</form>	
						</div>
						
					
					
					
</body>
</html>