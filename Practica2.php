<?php
// Este es un comentario
// 15 de Septiembre de 2026
$IDAlumno = 64663;
$Apaterno = "Lonce";
$Amaterno = "Pelaez";
$Nombre = "Alan";
?>
<section>
  <div class="practica-nav">
    <a href="index.php?accion=inicio" class="back-link" style="margin-top:0;">&larr; Volver al Inicio</a>
    <ul class="practica-pills">
      <li><a href="index.php?accion=verPractica1" class="practica-pill">Practica 1</a></li>
      <li><a href="index.php?accion=verPractica2" class="practica-pill active">Practica 2</a></li>
      <li><a href="index.php?accion=verPractica3" class="practica-pill">Practica 3</a></li>
    </ul>
  </div>

  <div class="practica-card">
    <h2 class="section-title" style="margin-bottom:4px;">Diego Valdes Zavala</h2>
    <h3 class="font-poiret" style="font-size:24px; color:#334155; margin:0 0 20px 0;">Practica Tablas</h3>

    <div class="table-scroll">
      <table class="data-table">
        <thead>
          <tr>
            <th>IDAlumno</th>
            <th>Apaterno</th>
            <th>Amaterno</th>
            <th>Nombre</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="font-family:monospace;">6465</td>
            <td>Moran</td>
            <td>Reyes</td>
            <td>Byron Danilo</td>
          </tr>
          <tr>
            <td style="font-family:monospace;"><?=$IDAlumno?></td>
            <td><?=$Apaterno?></td>
            <td><?=$Amaterno?></td>
            <td><?=$Nombre?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
