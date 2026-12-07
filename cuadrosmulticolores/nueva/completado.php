<?php
require 'config/config.php';
require 'config/database.php';
$db = new Database();
$con = $db->conectar();
include("../../IniciodeSesion/conexion.php");


$id_transaccion = isset($_GET['key']) ? $_GET['key']: '0';

$error = '';
if ($id_transaccion == ''){
	$error = 'Error al procesar la peticion';
}else{
	$sql= $con -> prepare("SELECT  count(ID) FROM compra WHERE id_transaccion=? AND status=?");
		$sql->execute([$id_transaccion, 'COMPLETED']);
		if($sql->fetchColumn()> 0){
			
			$sql= $con -> prepare("SELECT   id, fecha , email, total FROM compra WHERE id_transaccion=? AND status=?
			LIMIT 1");
			$sql->execute([$id_transaccion, 'COMPLETED']);
			$row =$sql->fetch(PDO::FETCH_ASSOC);
			
			$idCompra = $row['id'];
			$total = $row['total'];
			$fecha = $row['fecha'];
			$email = $row['email'];
			
			
			$sqlDet = $con->prepare ("SELECT nombre, precio, cantidad FROM detalle_compra WHERE id_compra =?");
			$sqlDet->execute([$idCompra]);
		
		}else {
			$error = 'Error al comprobar la compra';
		}
			
	
}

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
	integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="cssnueva/estilo.css" rel="stylesheet">
</head>

<body>
    <!--Barra de navegación-->
    <header>
        <div class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a href="#" class="navbar-brand">
                    <strong>Cuadros Mendoza</strong>
					
				
                </div>
				
			
        </div>
    </header>

    <!--Contenido-->
    <main>
        <div class="container">
		
		<?php if(strlen($error)  > 0) { ?>
			<div class="row">
				<div class="col">
				<h3><?php echo $error; ?></h3>
				
				</div>
			</div>
			
			
		<?php }else{ ?>
		<center><h2><b>Nota del pago</b></h2></center>
		
			<div class="row">
				<div class="col">
						<?php

echo " <h3>Nombre : $_SESSION[usuario]</h3>";

?>
				<b>Código de Transacción : </b><?php echo $id_transaccion; ?><br>
				<b>Fecha de la compra : </b><?php echo $fecha; ?><br>
				<b>Total : </b><?php echo $total ; ?><br>
				<b>Email : </b><?php echo $email; ?><br>
				</div>
			</div>
			
			<div class="row">
				<div class="col">	
				<table class="table">
					<thead>
						<tr>
							<th>Cantidad</th>
							<th>Producto</th>
							<th>Precio</th>
						</tr>
					</thead>
						<tbody>
							<?php while($row_det = $sqlDet->fetch(PDO::FETCH_ASSOC))  {
							$import = $row_det['precio'] * $row_det['cantidad'];?>
							<tr>
							<td><?php echo $row_det['cantidad'];?></td>
							<td><?php echo $row_det['nombre'];?></td>
							<td><?php echo $row_det['precio'] .'.00'.'$'; ?> </td>
						
							</tr>
							
						</tr
								<?php }?>
						</tbody>
				</table>
				</div>
			</div>
		<?php }?>
		</div>
		<div class="col-10">
						<tr>
							<td colspan="2">
								<p class="h3 text-end" id="total">Monto Pagado -><?php  echo MONEDA . number_format($total, 2,'.','.');
								?></p>
								</td>
						</tr>
						</div>
						<div class="col">
			<input type="button" value="Imprimir Nota" onclick="window.print()">
			</div>
				<div class="col-md-4">
			<a href="../../index1.php" class="btn btn-warning">
				<h4>Inicio</h4>
					</a> 
            </div>
	</main>
		
			
</body>
</html>
			