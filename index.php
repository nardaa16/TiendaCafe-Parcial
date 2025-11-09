<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Home - Tienda de Café</title>
  <script src="js/ejercicio.js"></script>
</head>

<body>
  <header>
    <div>
      <h1>TIENDA DE CAFE</h1>
    </div>

    <nav>      <!-- menu de navegacion l a dif secciones-->
      <ul>
        <li><a href="https://tiendadecafe.com.ar/tienda/">NUESTRO CAFÉ </a></li>
        <li><a href="#tutoriales">TUTORIALES</a></li>
        <li><a href="#locales">LOCALES</a></li>
        <li><a href="#menu"> NUESTRO MENÚ</a></li>
        <li><a href="#trabajar">TRABAJÁ CON NOSOTROS</a></li>
        <li><a href="#franquicias">FRANQUICIAS</a></li>
        <li><a href="#contacto">CONTACTO</a></li>
      </ul>
    </nav>
  </header>

    <main> <!-- contenido principal-->

      <section>
        <div>
          <h2>Tu café preferido</h2>
          <h2>SIEMPRE CERCA</h2>
          
          <p>Blends, varietales, cafés del mundo</p>
          <p>Encontrá tu Tienda más cercana y tentate con nuestros sabores</p>

          <a href="#locales">ENCONTRANOS</a>   
        </div>
      </section>
      
    
      <section>

        <h2> NUESTROS PRODUCTOS</h2>

        <ul class="producto-list">
          <li>
            <img src="https://tiendadecafe.com.ar/wp-content/uploads/2021/03/Productos_cafe_packs_BRASIL_frente.jpg" alt="Café Brasil">
            <h3>Café Brasil</h3>
          </li>
          <li>
           <img src="https://tiendadecafe.com.ar/wp-content/uploads/2021/03/Productos_cafe_packs_BARISTA_frente.jpg" alt="Café Barista">
            <h3>Café Barista</h3>
          </li>
          <li>
            <img src="https://tiendadecafe.com.ar/wp-content/uploads/2021/03/Productos_cafe_packs_MINKA_frente.jpg" alt="Café Minka">
            <h3>Café Minka</h3>
          </li>
          <li>
            <img src="https://tiendadecafe.com.ar/wp-content/uploads/2021/03/Productos_cafe_packs_COLOMBIA_frente.jpg" alt="Café Colombia">
            <h3>Café Colombia</h3>
          </li>
          <li>
             <img src="https://tiendadecafe.com.ar/wp-content/uploads/2021/03/Productos_cafe_packs_SCEGLIERE_frente.jpg" alt="Café Scegliere">
            <h3>Café Scegliere</h3>
          </li>
        </ul>


        <article class="tarjeta barista">
        <div>
            <p>Aprendé a hacer tu café como un experto</p>
            <h3>SECRETOS DEL BARISTA</h3>
            <a href="#">VER</a>
        </div>
        </article>
        

        <article  class="tarjeta platos">
        <div>
            <p>Conocé todo lo que podés encontrar en nuestros locales</p>
            <h3>NUESTROS PLATOS</h3>
            <a href="#">VER</a>
        </div>
        </article>
      </section>
    

    <section class="cafe-section">
      <p class="nuestro-cafe">NUESTRO CAFÉ</p>
      <H2>¿CUÁL VAS A ELEGIR HOY?</H2>


      <div class="columnas-container">
        <div class="columna izq">
          <article>
            <h3>BARISTA</h3>
            <p> Nuestro tradicional house blend, el hijo prodigio de la casa.
              Granos provenientes de Brasil, nos permiten obtener este café
              pleno, de cuerpo medio, sin acidez ni amargor. Si lo vas a tomar
              en tu casa, te vas a sentir bien cerca de TIENDA.</p>
          </article>

          <article>
            <h3>SCEGLIERE</h3>
            <p>Una combinación única, lograda por la combinación de tres
              varietales: Brasil Santos Mogiana, Colombia Supremo y Moka. Un
              café de cuerpo medio, levemente acidulado y estructuralmente
              complejo.</p>
          </article>

          <article>
            <h3>MINKA</h3>
            <p> Este blend nos regala un café de gran cuerpo, con un sabor
              especiado. Si sos amante del café intenso, te vas a enamorar de
              nuestro Minka.</p>
          </article>
        </div>

        <div class="columna imagen">
          <img src="https://tiendadecafe.com.ar/wp-content/uploads/2021/04/packhome_01-768x634.jpg" alt="Café con leche sirviéndose">

        </div>

        <div class="columna derec">
          <article>
            <h3>COLOMBIA</h3>
            <p>Nuestro varietal clásico. Adentrate en las regiones colombianas
              con este café de cuerpo suave, gusto frutado, aroma floral y una
              delicada acidez. Inconfundible.</p>
          </article>

          <article>
            <h3>DESCAFEINADO</h3>
            <p>Si querés disfrutar un exquisito café, pero reducir tu dosis
              diaria de cafeína, este es tu blend! Café originario de Colombia,
              suave, de cuerpo medio y un aroma que te invita a probarlo.
              Recomendado para aquellas personas sensibles a la cafeína.</p>
          </article>

          <article>
            <h3>BRASIL</h3>
            <p> Un café de cuerpo suave, y baja acidez hacen de BRASIL el ideal
              para tus preparaciones de café filtrado.</p>
          </article>
        </div>
      </div>
    </section>

      
      <section class="sucursales">
        <h2>Siempre hay un <span>TIENDA CERCA TUYO</span></h2>
        <p>Encontrá nuestra sucursal más cercana.</p>
        <a href="#" class="btn">Ingresar</a>
      </section>
    </main>

     <footer>
        <h3>TIENDA DE CAFÉ</h3>
        
        <!-- FORMULARIO DE CONTACTO -->
        <form method="POST" action="procesar_suscripcion.php">
            <h4>¡SUSCRIBITE PARA RECIBIR DESCUENTOS!</h4> 
            
            <!-- CAMPO NOMBRE -->
            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            
            <!-- CAMPO EMAIL -->
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <!-- BOTÓN ENVIAR -->
            <button type="submit">SUSCRIBIRME</button>
        </form>
        
        <!-- ENLACES SOCIALES -->
         <h4>CONECTATE CON NOSOTROS</h4>
        <div>
            <a href="#">Facebook</a>
            <a href="#">Instagram</a>
        </div>

        <p>&copy; 2021 Tienda de café </p>
    </footer>
</body>
</html>