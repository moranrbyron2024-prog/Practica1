<?php
$edad = 17;
$nombre = "Diego Valdes Zavala";
$municipio = "Tijuana";
$bebidaFavorita = "capuccino";
$pasatiempo = "aprender idiomas";
$comidaFavorita = "pasta";
$numeroFavorito = 3;
$visitarPais = "Italia";
$colorFavorito = "Rojo";
$PeliculaFavorita = "Rambo";
$horaDormir = "8:45 PM";
$escritura = "zurdo";
$idiomaFavorito = "Indonesio";
$dispositivo = "laptop";
$generoMusica = "rock";
?>
<section>
  <div class="practica-nav">
    <a href="index.php?accion=inicio" class="back-link" style="margin-top:0;">&larr; Volver al Inicio</a>
    <ul class="practica-pills">
      <li><a href="index.php?accion=verPractica1" class="practica-pill active">Practica 1</a></li>
      <li><a href="index.php?accion=verPractica2" class="practica-pill">Practica 2</a></li>
      <li><a href="index.php?accion=verPractica3" class="practica-pill">Practica 3</a></li>
    </ul>
  </div>

  <div class="practica-card">
    <p class="practica-code"><?php echo 100 . "Hola en php" . $nombre; ?></p>
    <h2 class="section-title" style="margin-bottom:12px;">Diego Valdes Zavala</h2>
    <h3 style="font-size:20px; margin:0 0 12px 0; color:#0E1F39;"><?php echo $edad; ?></h3>
    <p style="font-size:17px; line-height:1.7; color:#1e293b; margin:0;">
      Hola, mi nombre es <?=$nombre?> , soy de <?=$municipio?> y tengo <?=$edad?> anos de edad.
      Mi numero favorito es el <?=$numeroFavorito?>, al igual que mi color favorito es el <?=$colorFavorito?>.
      De pasatiempo me gusta <?=$pasatiempo?> y mi favorito es el <?=$idiomaFavorito?>, trabajo facilmente en la <?=$dispositivo?> para dormirme a las <?=$horaDormir?>.
      Lo unico de mi es que soy <?=$escritura?>, me gusta la pelicula <?=$PeliculaFavorita?> , y por eso me gusta la musica <?=$generoMusica?>.
      Algun dia quisiera visitar a <?=$visitarPais?> porque me gusta la <?=$comidaFavorita?> y acompanado con un <?=$bebidaFavorita?>.
    </p>
  </div>
</section>
