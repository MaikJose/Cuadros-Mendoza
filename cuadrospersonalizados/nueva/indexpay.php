<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuadros Mendoza</title>
	<script src="https://www.paypal.com/sdk/js?
	client-id=ARrip3R9sBUVZZV5JtSZCX5oxkwNdAuT9sH3xaVxVxf9MHIkvwU11AsJ4MuiAoVIo5qA7Qjm7JOaYdvL"></script>
	 <script src="https://www.paypal.com/sdk/js?client-id=ARrip3R9sBUVZZV5JtSZCX5oxkwNdAuT9sH3xaVxVxf9MHIkvwU11AsJ4MuiAoVIo5qA7Qjm7JOaYdvL" data-sdk-integration-source="button-factory"></script>
	
</head>
<body>

<div id="paypal-button-container"></div>

  <script>
    function initPayPalButton() {
      paypal.Buttons({
        style: {
          shape: 'rect',
          color: 'blue',
          layout: 'vertical',
          label: 'paypal',
          
        },

      createOrder: function(data, actions){
			return actions.order.create({
				purchase_units: [{
					amount:{
						value: 100
					}
				}]
			});
		},
		onApprove: function(data, actions){
			actions.order.capture().then(function(detalles){
				window.location.href="completado.html"
			});
		},
		
		onCancel: function(data){
			alert("Pago Cancelado");
			console.log(data);
		}
      }).render('#paypal-button-container');
    }
    initPayPalButton();
  </script>
</script>

</body>
</html>