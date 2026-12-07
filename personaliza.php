<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cuadros Mendoza</title>
        <link rel="stylesheet" href="css/normalize.css">
        <link rel="stylesheet" href="css/estilosperso.css">

    </head>
<body>	

    <main>

    <section class="hero">
    <h1 class="hero__title">Personaliza tu Cuadro</h1>
        <div class="hero__container">
            <div class="products__row">
                <article class="products__row--item">
                <div class="about__row--texts">
                    <a href=""><img src="assets/diseño.jpg" alt="" class="products__row--img"></a>
                    
                    <div class="products__row--hover">
                        <h2 class="subtitle__jumbotron">Elige tu Modelo</h2>
                        
                        <form action="#" class="navbar-form" role="form" method="POST" enctype="multipart/form-data">
                            <label for="lang">Modelos</label>
                            <select class="select" name="modelos" id="lang">
                                <option value="selecciona">Selecciona un Modelo</option>
                                <option value="poliptico">Poliptico</option>
							    <option value="triptico">Triptico</option>
                                <option value="3 piezas">3 Piezas</option>                           
                                <option value="4 piezas">4 Piezas</option>
                            </select>

        
                            <div class="form-group">
                            <input class="select" type="file" name="imagen" require=""></input>
                            <input type="submit" class="btn" value="Siguiente"/>

                            </div>
                        </form>
                    </div>
                </div>
                </article>
            </div>
        </div> 
    </section>

    </main>
    <script src="https://kit.fontawesome.com/1978023c77.js" crossorigin="anonymous"></script>
</body>
</html>