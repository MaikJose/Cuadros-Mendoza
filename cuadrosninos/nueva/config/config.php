<?php
define ("CLIENTE_ID", "ARrip3R9sBUVZZV5JtSZCX5oxkwNdAuT9sH3xaVxVxf9MHIkvwU11AsJ4MuiAoVIo5qA7Qjm7JOaYdvL");
define ("CURRENCY", "MXN");
define ("KEY_TOKEN", "Maik*123");
define ("MONEDA", "$");

session_start();

$num_cart =0;
if(isset($_SESSION['carrito']['productos'])){
	$num_cart = count($_SESSION['carrito']['productos']);
	
}
?>