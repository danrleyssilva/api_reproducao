<?php
require_once 'class/dispositivosClass.php';
require_once 'class/salvar_dadosClass.php';

$dispositivosAssociados = (new dispositivosClass())->retornaDispositivoVideo();
$videos = (new dispositivosClass())->retornaVideos();
$dispositivos = (new salvarDadosClass())->retornarDispositivos();

// echo '<pre>';
// var_dump($dispositivos);
$ipLocal = $_SERVER['SERVER_ADDR'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manager</title>
  <!-- <link
    href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;700&display=swap"
    rel="stylesheet" /> -->
  <link href="css/templatemo-electric-xtra.css" rel="stylesheet" />
  <!--

TemplateMo 596 Electric Xtra

https://templatemo.com/tm-596-electric-xtra

-->
</head>

<body>
  <!-- Animated Grid Background -->
  <div class="grid-bg"></div>
  <div class="gradient-overlay"></div>
  <div class="scanlines"></div>

  <!-- Animated Shapes -->
  <div class="shapes-container">
    <div class="shape shape-circle"></div>
    <div class="shape shape-triangle"></div>
    <div class="shape shape-square"></div>
  </div>

  <!-- Floating Particles -->
  <div id="particles"></div>

  <!-- Navigation -->
  <nav id="navbar">
    <div class="nav-container">
      <a href="#home" class="logo-link">
        <svg class="logo-svg" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" style="stop-color: #ff5e00; stop-opacity: 1" />
              <stop offset="100%" style="stop-color: #00b2ff; stop-opacity: 1" />
            </linearGradient>
          </defs>
          <polygon points="20,2 38,14 38,26 20,38 2,26 2,14" fill="none" stroke="url(#logoGradient)" stroke-width="2" />
          <polygon points="20,8 32,16 32,24 20,32 8,24 8,16" fill="url(#logoGradient)" opacity="0.3" />
          <circle cx="20" cy="20" r="3" fill="url(#logoGradient)" />
        </svg>
        <!-- <span class="logo-text">ELECTRIC XTRA</span> -->
      </a>
      <ul class="nav-links" id="navLinks">
        <li><a href="index.php" class="nav-link">Home</a></li>
        <li><a href="dispositivos.php" class="nav-link">Dispositivos</a></li>
        <li><a href="videos.php" class="nav-link">Videos</a></li>
        <!-- <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li> -->
      </ul>
      <div class="menu-toggle" id="menuToggle">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </nav>

  <section class="contact" id="contact">



    <h2 class="section-title">Associar Dispositivos</h2>
    <!-- <button type="button" onclick="reiniciar()" class="submit-btn"  style="background-color: #4e3534;">Reiniciar Dispositivos</button> -->
    <div class="contact-container">
      <div id="toast-container"></div>
      <div class="contact-form">
        <form id="contactForm">
          <div class="form-group">
            <label for="dispositivo">Dispositivo</label>
            <select name="dispositivo" id="dispositivo">

              <option value="">Selecione</option>
              <?php foreach ($dispositivos as $d): ?>
                <option value="<?= $d['id'] ?>"><?= $d['codigo'] ?></option>
              <?php endforeach; ?>

            </select>
          </div>
          <div class="form-group">
            <label for="select_video">Video</label>

            <select name="select_video" id="select_video">

              <option value="">Selecione</option>
              <?php foreach ($videos as $v): ?>
                <option value="<?= $v['id_video'] ?>"><?= $v['url'] ?></option>
              <?php endforeach; ?>

            </select>
          </div>
        </form>
        <button type="button" class="submit-btn" id="btn_associar" onclick="associarDispositivo()">Associar</button>
      </div>
    </div>


  </section>


  <section class="contact" id="contact">
    <div class="contact-container">
      <div class="contact-form">
        <table class="styled-table">
          <thead>
            <tr>
              <th>Dispositivo</th>
              <th>Video</th>
              <th style="text-align: center;">Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($dispositivosAssociados as $d): ?>
              <tr id="tr-<?= $d['id_dispositivo'] ?>">
                <td><?= $d['dispositivo'] ?></td>
                <td><?= $d['video'] ?></td>
                <td><button type="button" onclick="desassociarDispositivo(<?= $d['id_dispositivo'] ?>,<?= $d['id_video'] ?>)" class="submit-btn"  style="background-color: #4e3534;">Desassociar</button></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>


  <!-- Footer -->
  <footer style="margin-top:2.7em;">
    <div class="footer-content" >

      <p class="copyright">
        Copyright ©2025 -
        <a href="https://logicsoftwares.com.br" target="_blank" rel="nofollow noopener">Logic Tecnologia & Inovação</a>
      </p>
    </div>
  </footer>

  <script src="node_modules/jquery/dist/jquery.min.js"></script>
  <script src="app/templatemo-electric-scripts.js"></script>

</body>

</html>

<script>
function reiniciar() {
  $.ajax({
    url: '/api_reprodutor/get_video.php?refresh=true',
    method: 'POST',

    success: function (data) {
      if (data > 0) {
        mostrarMensagem('Dispositivo excluído com sucesso!', 'success');
        $('#tr_disposivo-' + id_dispositivo).remove();
      } else {
        mostrarMensagem('Dispositivo não excluído!', 'warning');
      }
    },
  });
}
</script>