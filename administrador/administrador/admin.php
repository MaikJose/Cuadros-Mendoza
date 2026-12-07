<?php

include("conexion.php");
$con=conectar();


$sql="SELECT * FROM productos";
$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);

session_start();
if($_SESSION['cargo']== 'administrador'){
	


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
                    <strong>Administracion de Cuadros </strong>
                </a>
                			
            </div>
			<div class="col-md-1">
			<a href="../../indexadmin.php" class="btn btn-warning">
				<h6>Inicio</h6></a>
			</div>
		<div class="col-md-4.5">
			<a href="reporte/reportes.php" class="btn btn-dark">
				Ventas
					</a>  
		</div>
		<div class="col-md-4.5">
			<a href="compras/compra.php" class="btn btn-dark">
				Compras
					</a>  
		</div>
		<div class="col-md-1">
			<a href="registrousuario/usuarioregistrado.php" class="btn btn-dark">
				Usuarios
					</a>  
		</div>
        </div>
    </header>
<br>
<br>

	
				<div class="container mt-5">
					<div class="row">
					
						<div class="col-md-3">
							<h3>Ingrese Nuevo Articulo</h3>
							<form action="insertar.php" method="POST" enctype="multipart/form-data">
							
								<label for="nombre"><center><h5>ID:</h5></center></label>
								<input type="text" class="form-control mb-3" name="ID" placeholder="ID">
								
								<label for="nombre"><center><h5>Nombre:</h5></center></label>
								<input type="text" class="form-control mb-3" name="nombre" placeholder="Nombre">
								
								<label for="nombre"><center><h5>Descripcion:</h5></center></label>
								<input type="text" class="form-control mb-3" name="descripcion" placeholder="Descripcion">
								
								<label for="nombre"><center><h5>Precio:</h5></center></label>
								<input type="text" class="form-control mb-3" name="precio" placeholder="Precio">
								
								<label for="nombre"><center><h5>Precio de Costo:</h5></center></label>
								<input type="text" class="form-control mb-3" name="preciocosto" placeholder="Precio Costo">
								
								<label for="nombre"><center><h5>Descuento:</h5></center></label>
								<input type="text" class="form-control mb-3" name="descuento" placeholder="Descuento">
								
								<label for="nombre"><center><h5>Categoria:</h5></center></label>
								<input type="text" class="form-control mb-3" name="id_categoria" placeholder="Categoria">
								
								<label for="nombre"><center><h5>Activo:</h5></center></label>
								<input type="text" class="form-control mb-3" name="activo" placeholder="Activo">
								
								<label for="nombre"><center><h5>Imagen:</h5></center></label>
								<input type="file" class="form-control mb-3" name="archivo" id="archivo" accept="image/*">
								
								<input type="submit" class="btn btn-primary" >
							</form>	
						</div>
						
						<div class="col-md-8">
						<h1>Seleccion de Cuadros</h1>
					<div class="container-fluid">
					
						   <div class="container-fluid">
	<form class="d-flex">
			
  </div>						
							<table class="table">
								<thead class="table-succes table-striped">
									<tr>
									<th>ID</th>
									<th>Nombre</th>
									<th>Descripcion</th>
									<th>Precio</th>
									<th>Precio Costo</th>
									<th>Descuento</th>
									<th>Categoria</th>
									<th>Activo</th>
									</tr>	
								</thead>
								<tbody>
										<?php 
										
									
											while($row=mysqli_fetch_array($query)){
																	
										?>
											<tr>
											<th><?php echo $row['ID'] ?></th>
											<th><?php echo $row['nombre'] ?></th>
											<th><?php echo $row['descripcion'] ?></th>
											<th><?php echo $row['precio'] ?></th>
											<th><?php echo $row['preciocosto'] ?></th>
											<th><?php echo $row['descuento'] ?></th>
											<th><?php echo $row['id_categoria'] ?></th>
											<th><?php echo $row['activo'] ?></th>
											<th><a href="actualizar.php?id=<?php echo $row['ID']?>" class="btn btn-info">Editar</a></th>
											<th><a href="eliminar.php?id=<?php echo $row['ID']?>" class="btn btn-danger">Eliminar</a></th>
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
					
					
					
</body>
</html>
<?php 
}
 else{
	 header("Location:iniciosesion.php");
 }
?>