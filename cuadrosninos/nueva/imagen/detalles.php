<?php

require  'config/config.php';
require 'config/database.php';
$db = new Database();
$con = $db->conectar();

$id = isset ($_GET['ID'])? $_GET['ID'] : '';
$token = isset($_GET ['token']) ? $_GET['token'] : '';

	if ($id == '' || $token == '' )  {
		echo 'error al procesar la peticion';
		exit;
	}else {
		$token_tmp = hash_hmac('sha1', $id, KEY_TOKEN);
		
		if ($token ==$token_tmp){
			
	$sql= $con->prepare("SELECT count (ID)FROM productos WHERE ID=? AND activo=1");
	$sql->execute([$id]);
	if ($sql->fetchColum() >0){
		
		$sql= $con -> prepare("SELECT nombre, descripcion, precio,descuento FROM productos WHERE id=? AND activo=1
		LIMIT 1");
		$sql->execute([$id]);
		$row =$sql->fetch(PDO::FETCH_ASSOC);
		$nombre=$row['nombre'];
		$descripcion=$row['descripcion'];
		$precio=$row['precio'];
		$descuento=$row['descuento'];
		$precio_desc = $precio - (($precio * $descuento) / 100);
		$dir_imagen = 'imagen/productos/'.$id.'/';
	
		$rutaimg = $dir_imagen . 'principal.jpg';
		
		if(!file_exists($rutaimg)){
			$rutaimg = 'imgen/no-photo.jpg';
		}
		$imagenes = array();
		$dir = dir ($dir_imagen);
		
		while(($archivo =$dir->read())!=false){
			if($archivo !='principal.jpg' &&(strpos($archivos,'jpg')|| strpos($archivos,'jpeg'))){
				$imagenes[]= $dir_imagen . $archivo;
				
			}
		}
		$dir->close();
	
	}
		}else{
			echo 'error al procesar la peticion';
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link href="cssnueva/estilo.css" rel="stylesheet">
</head>

<body>
    <!--Barra de navegación-->
    <header>
        <div class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a href="#" class="navbar-brand">
                    <strong>Cuadros Multiples</strong>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHeader" aria-controls="navbarHeader" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarHeader">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        
                    </ul>
                    <a href="carrito.php" class="btn btn-primary">Carrito</a>
                </div>
            </div>
        </div>
    </header>

    <!--Contenido-->
    <main>
		<div class="container">
			<div class="row">
				<div class="col-md-6 order-md-1">
				
				<div id="carouselimagen" class="carousel slide" data-bs-ride="carousel">
	<div class="carousel-inner">
    <div class="carousel-item active">
	  <img src="<?php echo $rutaimg; ?>" class="d-block w-100">
    </div>
	 <?php  foreach($imagenes as $img) {?>
    <div class="carousel-item ">
	 <img src="imagen/productos/1/principal.jpg">
	 <img src="<?php echo $img; ?>" class="d-block w-100">
	 <?php} ?>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>		
						<img src="imagen/productos/1/principal.jpg">
				</div>
				<div claSs="col-md-6 order-md-2">
				<h2><?php echo $nombre; ?></h2>
				
				<?php if($descuento> 0) {?>
					<p><del><?php echo MONEDA . number_format($precio, 2,'.','.');?></del></p>	
					
						<h2>
						<?php echo MONEDA .number_format($precio_desc, 2,'.','.');?>
						<small class="text-succes"><?php echo $descuento;?>% descuento</small>	
						</h2>
				<?php } else { ?>
				
				<h2><?php echo MONEDA .number_format($precio, 2,'.','.');?></h2>
				<?php } ?>
				<p class="lead">
					<?php echo $descripcion; ?>
				</p>
				<div class="d-grid gap-3 col-10 mx auto">
					<button class="btn btn-primary" type="button">Comprar ahora</button>
					<button class="btn btn-outline-primary" type="button">Agregar al carrito</button>
					</div>
				</div>
			</div>
		</div>
		
		
		
		
    </main>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    <!--
        Marko Robles
        Códigos de Programación
        2021
    -->
</body>
</html>