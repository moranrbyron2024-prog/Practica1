<?php
$accionActual = isset($_GET["accion"]) ? $_GET["accion"] : "inicio";
?>
<header class="navbar">
  <div class="navbar-inner">
    <a href="index.php?accion=inicio" class="navbar-brand">Alta Hygienia</a>

    <nav class="navbar-links">
      <a href="index.php?accion=inicio" class="navbar-link <?= $accionActual === 'inicio' ? 'active' : '' ?>">Inicio</a>
      <a href="index.php?accion=verListaEmpresa" class="navbar-link <?= in_array($accionActual, array('verListaEmpresa','formInsertarEmpresa','verFormModificarEmpresa','FormEliminarEmpresa')) ? 'active' : '' ?>">Empresa</a>
      <a href="index.php?accion=verListaImportadora" class="navbar-link <?= in_array($accionActual, array('verListaImportadora','formRegistrarImportadora','verFormModificarImportadoras','FormEliminarImportadora')) ? 'active' : '' ?>">Importadora</a>
      <a href="index.php?accion=verListaEncuesta" class="navbar-link <?= in_array($accionActual, array('verListaEncuesta','formRegistrarEncuesta','verFormModificarEncuesta','FormEliminarEncuesta')) ? 'active' : '' ?>">Encuesta</a>
      <a href="index.php?accion=verListaProductos" class="navbar-link <?= in_array($accionActual, array('verListaProductos','FormRegistrarProducto','verFormModificarProducto','FormEliminarProductos')) ? 'active' : '' ?>">Productos</a>
        </nav>

    <a href="index.php?accion=verPractica1" class="navbar-cta <?= in_array($accionActual, array('verPractica1','verPractica2','verPractica3')) ? 'active' : '' ?>">Prácticas</a>
<a href="http://localhost/Practica_4/index.php"
   class="navbar-section1">
    Sección 1
</a>
    <button type="button" class="navbar-toggle" onclick="toggleMobileMenu()" aria-label="Abrir menu">&#9776;</button>
  </div>

  <div id="navDemo" class="mobile-menu">
    <a href="index.php?accion=inicio" class="<?= $accionActual === 'inicio' ? 'active' : '' ?>">Inicio</a>
    <a href="index.php?accion=verListaEmpresa" class="<?= $accionActual === 'verListaEmpresa' ? 'active' : '' ?>">Empresa</a>
    <a href="index.php?accion=verListaImportadora" class="<?= $accionActual === 'verListaImportadora' ? 'active' : '' ?>">Importadora</a>
    <a href="index.php?accion=verListaEncuesta" class="<?= $accionActual === 'verListaEncuesta' ? 'active' : '' ?>">Encuesta</a>
    <a href="index.php?accion=verListaProductos" class="<?= $accionActual === 'verListaProductos' ? 'active' : '' ?>">Productos</a>
  </div>
</header>
