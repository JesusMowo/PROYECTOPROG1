<?php
require_once __DIR__ . '/controllers/notesController.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="Leon S. Kennedy" />
  <title>Leon S. Kennedy | Portafolio</title>
  <link rel="icon" href="assets/icons/leon_icon.png" type="image/png" />
  <link rel="stylesheet" href="css/styles.css" />

</head>
<body>
  <a class="skip-link" href="#contenido">Saltar al contenido</a>
  <header class="site-header">
    <a class="brand" href="#" aria-label="Inicio">
      <img src="assets/icons/leon_icon.png" width="28" height="28" aria-hidden="true" />
      <span class="brand-name">Leon S. Kennedy</span>
    </a>
    <p class="tagline">Rookie del 98. Experto en plagas. Salvavidas presidencial (otra vez).</p>
    <nav class="site-nav" aria-label="Navegación principal">
      <ul>
        <li><a href="#perfil">Perfil</a></li>
        <li><a href="#equipo">Equipo</a></li>
        <li><a href="#misiones">Misiones</a></li>
      </ul>
    </nav>
  </header>
  <main id="contenido">
    <section id="perfil" class="section">
      <div class="container">
        <h1>Leon S. Kennedy</h1>
        <p>
          De novato en Raccoon City a agente del gobierno. Si hay zombis, plagas
          o aldeanos con antorchas, probablemente ya estuvo ahí. Consejo del día:
          si ves una hierba verde, no la desperdicies.
        </p>
        <figure class="hero">
          <img src="assets/images/fondo_Leon.jpg"/>
        </figure>
        <p>
          Rumor no confirmado: escucha máquinas de escribir a kilómetros. Buenas noticias
          para tus puntos de guardado.
        </p>
      </div>
    </section>

    <section id="equipo" class="section">
      <div class="container">
        <h2>Habilidades y equipo</h2>
        <ul class="skills">
          <li>Puntería precisa con pistolas (Matilda, Red9).</li>
          <li>Maletín con Tetris avanzado para ítems imposibles.</li>
          <li>Patada giratoria anti-ganado (eficaz y elegante).</li>
        </ul>

        <div class="grid">
          <article class="card">
            <img src="assets/images/MatildaUwU.jpg" alt="Pistola Matilda" loading="lazy" />
            <h3>Matilda</h3>
            <p>Fiel desde Raccoon City. Headshots incluidos (con práctica).</p>
          </article>
          <article class="card">
            <img src="assets/images/red9.png" alt="Pistola Red9 con culata" loading="lazy" />
            <h3>Red9</h3>
            <p>Potencia con estilo. Bonus si usas la culata.</p>
          </article>
          <article class="card">
            <img src="assets/images/Spray_de_primeros_auxilios.webp" alt="Spray de primeros auxilios" loading="lazy" />
            <h3>Spray de primeros auxilios</h3>
            <p>Porque las mordidas no se curan solas. No preguntes la fórmula.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="misiones" class="section">
      <div class="container">
        <h2>Misiones destacadas</h2>
        <div class="grid">
          <article id="mision-rpd" class="card">
            <img src="assets/images/Operación R.P.D.webp" alt="Operación R.P.D. - ambiente policial" loading="lazy" />
            <h3>Operación R.P.D.</h3>
            <p>
              Primer día de trabajo. Zombis de bienvenida. Lección: nunca subestimar
              un cuchillo (pero tampoco confiarse).
            </p>
          </article>
          <article id="mision-pueblo" class="card">
            <img src="assets/images/pueblo_RE4.png" alt="Incidente en el pueblo - campanario y niebla" loading="lazy" />
            <h3>Incidente en el pueblo</h3>
            <p>
              Campanas, ganado y sierras. Si dicen “Detrás de ti, imbécil”… corre, pero
              con estilo.
            </p>
          </article>
          <article id="mision-proteccion" class="card">
            <img src="assets/images/LaCastrosa.webp" alt="Protección presidencial - compañera bajo custodia" loading="lazy" />
            <h3>Protección presidencial</h3>
            <p>
              Escoltar a cierta persona muy ruidosa. Resultado: éxito. O al menos,
              nadie terminó en una trampa de oso. Casi.
            </p>
          </article>
        </div>
      </div>
    </section>

    <section id="notas" class="section">
      <div class="container">
        <h2>Comentarios / Notas</h2>
        <?php include __DIR__ . '/views/notes_form.php'; ?>
        <hr />
        <h3>Notas enviadas</h3>
        <?php include __DIR__ . '/views/notes_list.php'; ?>
      </div>
    </section>

  </main>
  <footer class="site-footer">
    <div class="container">
      <p>Hecho con café, valentía y una máquina de escribir (auto‑save no disponible).</p>
      <p class="small">Consejo del día: hierba verde + roja = buena idea; morder zombis = mala idea.</p>
      <nav class="footer-nav" aria-label="Navegación del pie de página">
        <a href="#perfil">Perfil</a>
        <a href="#equipo">Equipo</a>
        <a href="#misiones">Misiones</a>
      </nav>
    </div>
  </footer>
</body>
</html>
