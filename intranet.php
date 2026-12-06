<?php
declare(strict_types=1);
require __DIR__ . '/auth/common.php';
requireIntranetLogin();
$username = htmlspecialchars((string)$_SESSION['intranet_user'], ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Intranet | Tecnología San Felipe</title>
  <link rel="icon" type="image/png" href="img/icono.png">
  <link rel="stylesheet" href="css-v2/bootstrap.min.css">
  <link rel="stylesheet" href="intranet.css">
</head>
<body class="portal-body">
  <aside class="portal-sidebar">
    <a class="portal-brand" href="intranet.php"><span class="portal-brand-mark">TSF</span><span>Tecnología<br><strong>San Felipe</strong></span></a>
    <p class="portal-nav-label">ESPACIO DE TRABAJO</p>
    <a class="portal-nav-link active" href="intranet.php"><span>▦</span> Resumen</a>
    <a class="portal-nav-link" href="#accesos"><span>◫</span> Herramientas</a>
    <a class="portal-nav-link" href="#actividad"><span>◷</span> Actividad</a>
    <div class="portal-sidebar-foot"><span class="portal-status-dot"></span> Portal interno</div>
  </aside>
  <main class="portal-main">
    <header class="portal-topbar"><span>Intranet <span class="portal-crumb">/ Resumen</span></span><div class="portal-user"><span class="portal-avatar"><?= strtoupper(substr($username, 0, 1)) ?></span><span><?= $username ?></span><a href="auth/logout.php">Cerrar sesión</a></div></header>
    <section class="portal-welcome">
      <p class="portal-kicker">TECNOLOGÍA SAN FELIPE · PORTAL INTERNO</p>
      <h1>Bienvenido al espacio de trabajo</h1>
      <p>Hola, <?= $username ?>. Desde aquí puedes acceder a las herramientas y novedades del equipo.</p>
      <div class="portal-welcome-decoration" aria-hidden="true">✳</div>
    </section>
    <section class="portal-section" id="accesos">
      <div class="portal-section-heading"><div><p class="portal-kicker">TU ESPACIO</p><h2>Accesos rápidos</h2></div><span class="portal-caption">Herramientas del equipo</span></div>
      <div class="portal-cards">
        <article class="portal-card"><span class="portal-card-icon teal">▤</span><p class="portal-card-label">OPERACIONES</p><h3>Gestión de servicios</h3><p>Espacio preparado para organizar tareas y solicitudes internas.</p><span class="portal-card-link">Próximamente <b>↗</b></span></article>
        <article class="portal-card"><span class="portal-card-icon blue">◉</span><p class="portal-card-label">RECURSOS</p><h3>Documentos del equipo</h3><p>Acceso centralizado a guías, documentos y recursos compartidos.</p><span class="portal-card-link">Próximamente <b>↗</b></span></article>
        <article class="portal-card"><span class="portal-card-icon violet">⌁</span><p class="portal-card-label">SOPORTE</p><h3>Centro de ayuda</h3><p>Información de soporte y canales de contacto internos.</p><span class="portal-card-link">Próximamente <b>↗</b></span></article>
      </div>
    </section>
    <section class="portal-activity" id="actividad"><span class="portal-activity-icon">✓</span><div><strong>Sesión iniciada correctamente</strong><p>Tu acceso a la intranet está activo.</p></div><span class="portal-session-pill">SESIÓN SEGURA</span></section>
    <footer class="portal-footer">© 2026 Tecnología San Felipe <span>Portal interno</span></footer>
  </main>
</body>
</html>
