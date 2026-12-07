<?php 
include("conexion.php");
session_start();
if ($_SESSION['cargo']=='administrador'){

?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximun-scale=1.0, minimun-scale=1.0">
        <title>Cuadros Mendoza</title>
        <link rel="stylesheet" href="css/normalize.css">
        <link rel="stylesheet" href="css/indexnuevo.css">
        <link rel="stylesheet" href="fonts.css">
    </head>
   
   
    <body>

        <header class="hero">
		
		<?php

echo " <h1>Bienvenido $_SESSION[usuario]</h1>";

?>

		
            <div class="container">
                <nav class="nav">
                        <ul class="cont-ul">
                            <li><a href="#" class="bt-menu"><span class="icon-menu"></span></a>
                            <ul class="cont-ul_sub">
                                <li><a href="salaadmin.php"><span class="icon-cart"></span>Sala de Compra</a></li>
                                <li><a href="personaliza.php"><span class="icon-price-tags"></span>Tips de Compras</a></li>
								<li><a href="acercaadmin.php"><span class="icon-price-tags"></span>Acerca de la Pagina</a></li>
                            </ul>
                        </li>
                        </ul>
                     
                
                    <div class="footer__icons">
                        <span class="footer__container-icons">
                            <a class="fa-brands fa-facebook-f footer__icon" href="https://www.facebook.com/Cuadrosmendozaa"></a>
                        </span>
                        <span class="footer__container-icons">
                            <a class="fa-brands fa-instagram footer__icon" href="https://instagram.com/Cuadrosmendozaa"></a>
                        </span>
                        <span class="footer__container-icons">
                            <a class="fa-brands fa-whatsapp footer__icon" href="https://web.whatsapp.com/cuadrosmendozaa"></a>
                        </span>
                        <span class="footer__container-icons">
                            <a class="fa-solid fa-envelope footer__icon" href="https://mail.google.com/mail/u/4/?ogb1#inbox?compose=CllgCJvlqhhHlvpnwKtjZsKlrwccrgPKpqhlxrvjGXcjNWDjNNvGBzSrXKzwQHjKTdwzjSQbCqB"></a>
                        </span>
                    </div>
                    <div>
                  
                    </div>
                    <nav class="nav">
                    <a href="administrador/administrador/admin.php" class="nav__items nav__items--cta">Modificar Cuadros</a>
                    </nav>
					<nav class="nav">
                    <a href="exit.php" class="nav__items nav__items--cta">Cerrar Sesion</a>
                    </nav>
                </nav>

                <section class="about container">
                    <figure class="about__imag">
                    <a href="assets/MENDOZA AL CUADRADO ORIGINAL color azul.png"><img src="assets/MENDOZA AL CUADRADO ORIGINAL color azul.png" alt="Multiples" class="about__picture"></a>
                    </figure>
                    
                    <div class="about__texts">
                        <h1 class="hero__title">¿Quienes Somos?</h1>
                        <h2 class="subtitle">Cuadros Mendoza</h2>
                          <h3>  <p class="about__paragraph">Es un Proyecto en el cual inicio una mañana al despertar con la idea de emprender algo nuevo, iniciaba mis estudios de Diseño Grafico y tuve la grandiosa idea de crear un diseño en mi computador, luego quise materializarlo y procedi a buscar los metodos adecuados para darlo por echo, luego note el resultado y fue visto por muchos, de ahi se dio la oportunidad de crear un diseño personalizado a una amiga y luego se dio a conocer mi trabajo; haci comenzo lo que hoy llamamos "Cuadros Mendoza".</p></h3>

                        <div class="testimony__grid">
                            <article class="testimony__item">
                                <div class="testimony__person">
                                    <img src="assets/clientes3.jpg" alt="" class="testimony__img">
                                    <div class="testimony__texts">
                                    <h3 class="testimony__name">Mariela</h3>
                                    <p class="testimony__verification">Gerente Clinico</p>                       
                                    </div>
                                </div>
                                <h3 class="testimony__review">"Lo Mejor en Cuadros lo tiene Cuadros Mendoza".</h3>
                            </article>  

                            <article class="testimony__item">
                                <div class="testimony__person">
                                    <img src="assets/clientes.jpg" alt="" class="testimony__img">
                                    <div class="testimony__texts">                                
                                    <h3 class="testimony__name">Angela</h3>
                                    <p class="testimony__verification">Modelo</p>
                                    </div>
                                </div>
                                <h3 class="testimony__review">"Fue increible como han quedado los cuadros con mis peludos"</h3>
                            </article>           
                        </div>
                    </div>
                </section>
            </div>

        </header>
        <script src="https://kit.fontawesome.com/1978023c77.js" crossorigin="anonymous"></script>
    </body>
</html>
<?php 
}
else{
	header("index1.php");
}
?>