<!DOCTYPE html>
<html lang="es">

<head>
   <meta charset="utf-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>Manzanas del Cuidado — Landing Page</title>
   <meta name="description" content="Espacios de la ciudad que brindan tiempo y servicios gratuitos a las cuidadoras y sus familias: estudiar, emprender, emplearse, descansar, orientarse, ejercitarse y más." />

   <!-- Fuente opcional -->
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
   <!-- Estilos -->
   <link rel="stylesheet" href="assets/css/index.css" />

   <style>

   </style>
</head>

<body>

   <!-- Navbar -->
   <header class="nav" aria-label="Barra de navegación">
      <div class="container inner">
         <a class="brand" href="#inicio">
            <span class="brand-badge" aria-hidden="true">
               <!-- corazón/ciudad -->
               <i class="fa-solid fa-apple-whole" style="color:#d4dbdc"></i>
            </span>
            <span>Manzanas del Cuidado</span>
         </a>
         <nav class="nav-links" aria-label="Enlaces principales">
            <a href="#servicios">Servicios</a>
            <a href="#como-funciona">Cómo funciona</a>
            <a href="views/login.php" class="cta">Incio de sesión</a>
            <a class="cta" href="views/registro.php">Registrarme</a>
         </nav>
      </div>
   </header>

   <!-- HERO -->
   <section class="hero container" id="inicio">
      <div class="hero-grid">
         <div>
            <span class="kicker">Tiempo y servicios gratuitos</span>
            <h1>Espacios para que las <em style="font-style:normal; color:#a369cb">cuidadoras</em> puedan estudiar, emprender, emplearse y descansar</h1>
            <p class="lead">Las Manzanas del Cuidado son áreas de la ciudad con infraestructura y servicios para atender, de forma cercana y simultánea, a las cuidadoras y a sus familias. Aquí pueden ejercitarse, recibir orientación jurídica y psicológica, lavar su ropa en lavanderías comunitarias y más, todo totalmente <strong>gratis</strong>.</p>
            <div class="hero-actions">
               <a class="btn primary" href="#servicios">Ver servicios</a>
            </div>
         </div>
         <aside class="hero-card" aria-label="Datos e impacto">
            <div class="badge" style="justify-content:center; margin-bottom:.8rem">Acceso cercano y simultáneo</div>
            <div class="stats">
               <div class="stat">
                  <h3>100%</h3>
                  <p>Servicios sin costo</p>
               </div>
               <div class="stat">
                  <h3>+Áreas</h3>
                  <p>Colegios, jardines, parques</p>
               </div>
               <div class="stat">
                  <h3>+Apoyos</h3>
                  <p>Hospitales y centros mayores</p>
               </div>
            </div>

            <!--  style="margin-top:1rem; color:#d8afe7" -->
            <p class="description_aside"> En una Manzana del Cuidado las cuidadoras y quienes ellas cuidan encuentran en un mismo entorno: educación, salud, recreación y apoyos especializados.</p>
         </aside>
      </div>
   </section>

   <!-- SERVICIOS -->
   <section id="servicios">
      <div class="container">
         <div class="section-head">
            <h2>Servicios disponibles</h2>
            <p>Tiempo y servicios gratuitos para que las cuidadoras puedan estudiar, emprender, emplearse, descansar, ejercitarse, recibir orientación y asesoría jurídica y psicológica, y realizar el lavado de ropa en lavanderías comunitarias.</p>
         </div>
         <div class="grid cards" role="list">
            <article class="card" role="listitem">
               <h3>Estudiar y capacitarse</h3>
               <p>Formación académica y técnica con rutas flexibles para impulsar el aprendizaje y el crecimiento profesional.</p>
            </article>
            <article class="card" role="listitem">
               <h3>Emprender y emplearse</h3>
               <p>Acompañamiento para emprendimientos, empleabilidad, elaboración de hoja de vida y conexiones con ofertas laborales.</p>
            </article>
            <article class="card" role="listitem">
               <h3>Descansar y ejercitarse</h3>
               <p>Espacios seguros para el autocuidado: actividades físicas, bienestar, relax y salud mental.</p>
            </article>
            <article class="card" role="listitem">
               <h3>Orientación y asesorías</h3>
               <p>Atención jurídica y psicológica para decisiones informadas y acompañamiento integral.</p>
            </article>
            <article class="card" role="listitem">
               <h3>Lavanderías comunitarias</h3>
               <p>Servicio de lavado gratuito para la ropa de las cuidadoras y sus familias dentro de la Manzana.</p>
            </article>
            <article class="card" role="listitem">
               <h3>Infraestructura cercana</h3>
               <p>Colegios, jardines, parques, hospitales y centros para personas mayores en un mismo entorno.</p>
            </article>
         </div>
      </div>
   </section>

   <!-- CÓMO FUNCIONA -->
   <section id="como-funciona">
      <div class="container split">
         <div>
            <div class="section-head">
               <h2>¿Cómo funciona una Manzana del Cuidado?</h2>
            </div>
            <ol style="padding-left:1rem; margin:0; color:rgb(38, 38, 38); display:grid; gap:.6rem">
               <li><strong>Ubicación cercana:</strong> son áreas de la ciudad con oferta coordinada de servicios para cuidadoras y sus familias.</li>
               <li><strong>Atención simultánea:</strong> en el mismo entorno, quienes cuidan y quienes son cuidados acceden a servicios pensados para cada necesidad.</li>
               <li><strong>Acceso gratuito:</strong> todas las actividades y apoyos se ofrecen sin costo para las cuidadoras.</li>
            </ol>
            <div style="margin-top:1rem" class="hero-actions">
               <a class="btn primary" href="#contacto">Quiero registrarme</a>
            </div>
         </div>
         <div class="illus" aria-hidden="true">

            <img src="assets/img/autocuidado.jpg" alt="Mujer meditando" />
           
         </div>
      </div>
   </section>



   <!-- FOOTER -->
   <footer>
      <div class="container" style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap">
         <p>© <span id="y"></span> Manzanas del Cuidado. Todos los derechos reservados.</p>
         <p><a href="#inicio">Volver arriba ↑</a></p>
      </div>
   </footer>


   <script src="https://kit.fontawesome.com/dbd1801b06.js" crossorigin="anonymous"></script>
   <script>
      document.getElementById('y').textContent = new Date().getFullYear();
   </script>
</body>

</html>