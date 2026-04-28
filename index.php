<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>El Faro - Noticias Actualizadas</title>

  <!-- Bulma -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f5f7fa;
      font-family: 'Open Sans', sans-serif;
    }

    .titulo-faro {
      font-family: 'Merriweather', serif;
    }

    .hero-faro {
      background: linear-gradient(135deg, #0a2342, #1d4e89);
      color: white;
    }

    .hero-faro .title,
    .hero-faro .subtitle {
      color: white;
    }

    .menu-secundario a {
      margin: 0.3rem;
    }

    .card img {
      object-fit: cover;
    }

    .noticia-principal img {
      width: 100%;
      height: 420px;
      object-fit: cover;
    }

    .noticia-secundaria img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .footer-faro {
      background-color: #0a2342;
      color: white;
      padding: 3rem 1.5rem;
      margin-top: 2rem;
    }

    .footer-faro a {
      color: #ffd166;
    }

    .etiqueta {
      margin-bottom: 0.8rem;
    }

    .media-box video,
    .media-box audio {
      width: 100%;
    }

    .lista-noticias li {
      margin-bottom: 0.7rem;
    }
  </style>
</head>
<body>

  <!-- AVISO SUPERIOR -->
  <div class="notification is-warning has-text-centered mb-0 is-radiusless">
    <strong>Último minuto:</strong> Revisa las noticias más recientes, contenido multimedia y reportajes destacados en El Faro.
  </div>

  <!-- ENCABEZADO -->
  <section class="hero hero-faro">
    <div class="hero-body">
      <div class="container has-text-centered">
        <h1 class="title is-1 titulo-faro">El Faro</h1>
        <p class="subtitle is-4">Noticias actualizadas, opinión y reportajes en un solo lugar</p>
      </div>
    </div>
  </section>

  <!-- MENÚ PRINCIPAL -->
  <nav class="navbar is-white" role="navigation" aria-label="main navigation">
    <div class="container">
      <div class="navbar-brand">
        <a class="navbar-item has-text-weight-bold" href="#">El Faro</a>
      </div>

      <div class="navbar-menu is-active">
        <div class="navbar-start">
          <a class="navbar-item" href="#">Inicio</a>
          <a class="navbar-item" href="#">Política</a>
          <a class="navbar-item" href="#">Economía</a>
          <a class="navbar-item" href="#">Deportes</a>
          <a class="navbar-item" href="#">Cultura</a>
          <a class="navbar-item" href="#">Tecnología</a>
         <a class="navbar-item">
        <a class="navbar-item" href="vista/registro.php">Registro</a>
        <a class="navbar-item" href="vista/contacto.php">Contacto</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- ACCESOS RÁPIDOS -->
  <section class="section pb-3">
    <div class="container has-text-centered menu-secundario">
      <a class="button is-link is-light">Noticias Locales</a>
      <a class="button is-info is-light">Internacional</a>
      <a class="button is-success is-light">Entrevistas</a>
      <a class="button is-warning is-light">Opinión</a>
      <a class="button is-danger is-light">Tendencias</a>
    </div>
  </section>

  <!-- CONTENIDO PRINCIPAL -->
  <section class="section pt-2">
    <div class="container">
      <div class="columns">

        <!-- NOTICIA PRINCIPAL -->
        <div class="column is-8">
          <div class="card noticia-principal">
            <div class="card-image">
              <figure class="image is-16by9">
                <img src="faro.jpg" alt="Nuevo rediseño del sitio El Faro">
                            </figure>
            </div>
            <div class="card-content">
              <span class="tag is-danger etiqueta">Destacado</span>
              <p class="title is-3">Nuevo rediseño del sitio “El Faro” mejora la experiencia de lectura</p>
              <p class="subtitle is-6">Publicado hoy · Equipo de redacción</p>
              <div class="content">
                El diario digital “El Faro” presenta una propuesta visual más moderna, con secciones mejor organizadas, accesos rápidos, contenido destacado y elementos multimedia para mejorar la experiencia del usuario en computador y celular.
              </div>
            </div>
          </div>

          <!-- VIDEO -->
          <div class="box media-box mt-5">
            <h2 class="title is-5">Video destacado</h2>
            <p class="mb-3">Mira el contenido audiovisual incorporado al nuevo diseño del sitio.</p>
            <video controls>
              <source src="1.mp4" type="video/mp4">
              Tu navegador no soporta la reproducción de video.
            </video>
          </div>
        </div>

        <!-- COLUMNA LATERAL -->
        <div class="column is-4">
          <div class="box">
            <h2 class="title is-5">Más leído</h2>
            <ul class="lista-noticias">
              <li><a href="#">Avances tecnológicos marcan tendencia este año</a></li>
              <li><a href="#">Economía local muestra señales de recuperación</a></li>
              <li><a href="#">Deportes: resultados de la fecha</a></li>
              <li><a href="#">Cultura y espectáculos este fin de semana</a></li>
            </ul>
          </div>

          <!-- AUDIO -->
          <div class="box media-box">
            <h2 class="title is-5">Audio informativo</h2>
            <p class="mb-3">Escucha un contenido de apoyo incorporado al sitio.</p>
            <audio controls>
              <source src="2.mp3" type="audio/mpeg">
              Tu navegador no soporta la reproducción de audio.
            </audio>
          </div>

          <div class="box">
            <h2 class="title is-5">Boletín</h2>
            <p>Suscríbete para recibir noticias destacadas en tu correo.</p>
            <div class="field mt-3">
              <div class="control">
                <input class="input" type="email" placeholder="Ingresa tu correo">
              </div>
            </div>
            <div class="control mt-2">
              <button class="button is-link is-fullwidth">Suscribirse</button>
            </div>
          </div>
        </div>
      </div>

      <!-- OTRAS NOTICIAS MÁS PEQUEÑAS -->
      <div class="mt-6">
        <h2 class="title is-4">Otras noticias</h2>

        <div class="columns is-multiline">
          <div class="column is-4">
            <div class="card noticia-secundaria">
              <div class="card-image">
                <figure class="image is-4by3">
                 <img src="politica.jpg" alt="Noticia 1">
                </figure>
              </div>
              <div class="card-content">
                <p class="title is-5">Política: nuevos debates se toman la agenda pública</p>
                <div class="content">
                  Distintos sectores analizan propuestas y cambios para las próximas semanas.
                </div>
              </div>
            </div>
          </div>

          <div class="column is-4">
            <div class="card noticia-secundaria">
              <div class="card-image">
                <figure class="image is-4by3">
                  <img src="deportes.jpg" alt="Partido de fútbol">
                </figure>
              </div>
              <div class="card-content">
                <p class="title is-5">Deportes: jornada intensa deja varios resultados sorpresivos</p>
                <div class="content">
                  Equipos locales y visitantes protagonizaron encuentros de alto nivel.
                </div>
              </div>
            </div>
          </div>

          <div class="column is-4">
            <div class="card noticia-secundaria">
              <div class="card-image">
                <figure class="image is-4by3">
                  <img src="tecnologia.jpg" alt="Educación digital">
                </figure>
              </div>
              <div class="card-content">
                <p class="title is-5">Tecnología: nuevas herramientas digitales apoyan el aprendizaje</p>
                <div class="content">
                  Plataformas y recursos web están facilitando el acceso a la información.
                </div>
              </div>
            </div>
          </div>

          <div class="column is-4">
            <div class="card noticia-secundaria">
              <div class="card-image">
                <figure class="image is-4by3">
                  <img src="economia.jpg" alt="Análisis económico">
                </figure>
              </div>
              <div class="card-content">
                <p class="title is-5">Economía: expertos proyectan nuevos desafíos para el mercado</p>
                <div class="content">
                  El comportamiento del consumo sigue siendo observado de cerca.
                </div>
              </div>
            </div>
          </div>

        <div class="column is-4">
  <a href="#" style="color: inherit; text-decoration: none;">
    <div class="card noticia-secundaria">
      <div class="card-image">
        <figure class="image is-4by3">
          <img src="cultura.jpg" alt="Actividad cultural">
        </figure>
      </div>

      <div class="card-content">
        <p class="title is-5">Cultura: actividades gratuitas convocan a familias este mes</p>
        <div class="content">
          La cartelera ofrece panoramas para distintas edades y gustos.
        </div>
      </div>
    </div>
  </a>
</div>

          <div class="column is-4">
            <div class="card noticia-secundaria">
              <div class="card-image">
                <figure class="image is-4by3">
                  <img src="opinion.jpg" alt="Opinión informativa">
                </figure>
              </div>
              <div class="card-content">
                <p class="title is-5">Opinión: la importancia de informarse en medios confiables</p>
                <div class="content">
                  Especialistas destacan el rol del periodismo en tiempos de sobreinformación.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- FOOTER GRANDE -->
  <footer class="footer-faro">
    <div class="container">
      <div class="columns">
        <div class="column">
          <h3 class="title is-5 has-text-white">El Faro</h3>
          <p>Portal de noticias con información actualizada, entrevistas, reportajes y contenido de interés nacional e internacional.</p>
        </div>

        <div class="column">
          <h3 class="title is-6 has-text-white">Secciones</h3>
          <ul>
            <li><a href="#">Inicio</a></li>
            <li><a href="#">Política</a></li>
            <li><a href="#">Economía</a></li>
            <li><a href="#">Deportes</a></li>
          </ul>
        </div>

        <div class="column">
          <h3 class="title is-6 has-text-white">Contacto</h3>
          <p>Correo: contacto@elfaro.cl</p>
          <p>Teléfono: +56 9 1234 5678</p>
        </div>
      </div>

      <hr>

      <div class="has-text-centered">
        <p>© 2026 El Faro. Todos los derechos reservados.</p>
      </div>
    </div>
  </footer>

</body>
</html>