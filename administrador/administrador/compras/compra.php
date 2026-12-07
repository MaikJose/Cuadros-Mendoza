<?php
include("conexion.php");
$con=conectar();
$sql="SELECT * FROM compra";
if(isset($_POST['buscar'])){
	$fecha=$_POST['fecha'];
	$sql="SELECT * FROM compra where fecha LIKE '%$fecha%'";
}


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
                    <strong>Compras</strong>
                </a>
                	<a href="../admin.php" class="btn btn-info">
				<h6>Atrás</h6></a>
                </a>
            </div>
        </div>
    </header>

				<div class="container mt-5">
					<div class="row">
					
					
						
						<div class="col-md-8">
						<h1>Detalle de la Compras</h1>
						
						<br>
						
						<form action="compra.php" method="POST">
							<div class="row">
								<div class="col-6">
								
									<input type="date" name="fecha" class="form-control" placeholder="Buscar por Fecha">
									<br>
									<input type="submit" value="Buscar" name="buscar" class="btn btn-success">
								<div>
								
							</div>
							</form>
							<table class="table mt-3" >
								<thead class="table-succes table-striped">
									<tr>
									<th>ID</th>
									<th>ID de Transaccion</th>
									<th>Fecha</th>
									<th>Status</th>
									<th>Email </th>
									<th>ID de Cliente</th>	
									<th>Total</th>										
									</tr>	
								</thead>
								<tbody>
										<?php 
											while($row=mysqli_fetch_array($query)){
										?>
											<tr>
											<th><?php echo $row['id'] ?></th>
											<th><?php echo $row['id_transaccion'] ?></th>
											<th><?php echo $row['fecha'] ?></th>
											<th><?php echo $row['status'] ?></th>
											<th><?php echo $row['email'] ?></th>
											<th><?php echo $row['id_cliente'] ?></th>
											<th><?php echo $row['total'] ?>$</th>
											
										
											</tr>
										<?php
											}
										?>
										
										</div>
									
								
								</tbody>
							</table>
						
						</div>
						</div>
					</div>
					
					
					
	</div>
	</div>
	
	
			
					
					
</body>
</html>