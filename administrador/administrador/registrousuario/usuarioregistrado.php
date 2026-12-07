<?php
include("conexionregistro.php");
$con=conectar();

$sql="SELECT * FROM registro";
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
                    <strong>Registros</strong>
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
						<h1>Usuarios Registrados</h1>
							
							
						
							<table class="table">
								<thead class="table-succes table-striped">
									<tr>
									<th>ID</th>
									<th>Nomnbre</th>
									<th>Apellido</th>
									<th>Nombre de Usuarios</th>
									<th>Contraseña </th>
									<th>Correo</th>	
																		
									</tr>	
								</thead>
								<tbody>
										<?php 
											while($row=mysqli_fetch_array($query)){
										?>
											<tr>
											<th><?php echo $row['id'] ?></th>
											<th><?php echo $row['nombre'] ?></th>
											<th><?php echo $row['apellido'] ?></th>
											<th><?php echo $row['username'] ?></th>
											<th><?php echo $row['password'] ?></th>
											<th><?php echo $row['correo'] ?></th>
											
										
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