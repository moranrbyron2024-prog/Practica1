<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT num_encuesta, descripcion, respuesta, imagen, precio FROM encuestas";
$listaEncuesta = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaEncuesta[] = array(
                'num_encuesta' => $renglon['num_encuesta'],
                'descripcion' => $renglon['descripcion'],
                'respuesta' => $renglon['respuesta'],
                'imagen' => $renglon['imagen'],
                'precio' => $renglon['precio']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}

function resolveEncuestaImagePhp($imagen) {
    $img = trim($imagen);
    if ($img === '') return '';
    $base = basename($img);
    $known = array(
        'encuesta1_e8e153dd.jpg' => 'imagenes/encuesta1_e8e153dd_e8e153dd.jpg',
        'encuesta1_e8e153dd_e8e153dd.jpg' => 'imagenes/encuesta1_e8e153dd_e8e153dd.jpg',
        'Encuesta2_e9fd432b.jpg' => 'imagenes/Encuesta2_e9fd432b_e9fd432b.jpg',
        'Encuesta2_e9fd432b_e9fd432b.jpg' => 'imagenes/Encuesta2_e9fd432b_e9fd432b.jpg',
        'Encuesta3_41251e99.jpg' => 'imagenes/Encuesta3_41251e99_41251e99.jpg',
        'Encuesta3_41251e99_41251e99.jpg' => 'imagenes/Encuesta3_41251e99_41251e99.jpg',
        'Encuesta4_c05151fa.jpg' => 'imagenes/Encuesta4_c05151fa_c05151fa.jpg',
        'Encuesta4_c05151fa_c05151fa.jpg' => 'imagenes/Encuesta4_c05151fa_c05151fa.jpg',
        'Encuesta5_a9501c5b.jpg' => 'imagenes/Encuesta5_a9501c5b_a9501c5b.jpg',
        'Encuesta5_a9501c5b_a9501c5b.jpg' => 'imagenes/Encuesta5_a9501c5b_a9501c5b.jpg'
    );
    if (isset($known[$base])) return $known[$base];
    if (strpos($img, 'imagenes/') === 0 || strpos($img, 'http') === 0) return $img;
    if (strpos($img, '/imagenes/') === 0) return ltrim($img, '/');
    if (preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $img)) return 'imagenes/' . $base;
    return '';
}
?>
<section>
  <div class="table-header-bar">
    <h2 class="section-title">Lista Encuesta</h2>
    <a class="btn-modificar" href="index.php?accion=formRegistrarEncuesta">+ Registrar Encuesta</a>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>num_encuesta</th>
          <th>descripcion</th>
          <th>respuesta</th>
          <th>imagen</th>
          <th style="text-align:right;">precio</th>
          <th style="text-align:center;">Modificar</th>
          <th style="text-align:center;">Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($listaEncuesta) === 0) { ?>
        <tr>
          <td colspan="7" style="text-align:center; color:#64748b; padding:28px;">
            No hay registros en la tabla encuestas.
            <a href="index.php?accion=formRegistrarEncuesta" style="font-weight:700; color:#0E1F39;">Registrar primer registro</a>
          </td>
        </tr>
        <?php } else { foreach ($listaEncuesta as $campos) {
          $imgSrc = resolveEncuestaImagePhp($campos['imagen']);
          $fileLabel = basename($campos['imagen']);
        ?>
        <tr>
          <td style="font-family:monospace; font-weight:700;"><?= htmlspecialchars($campos['num_encuesta']) ?></td>
          <td style="font-weight:700;"><?= htmlspecialchars($campos['descripcion']) ?></td>
          <td><?= htmlspecialchars($campos['respuesta']) ?></td>
          <td>
            <?php if ($imgSrc !== '') { ?>
            <div class="row-thumb">
              <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($campos['descripcion']) ?>">
              <span style="font-family:monospace; font-size:12px; color:#64748b;"><?= htmlspecialchars($fileLabel) ?></span>
            </div>
            <?php } else { ?>
            <span style="font-family:monospace; font-size:12px;"><?= htmlspecialchars($campos['imagen']) ?></span>
            <?php } ?>
          </td>
          <td style="font-family:monospace; text-align:right;">$<?= htmlspecialchars($campos['precio']) ?></td>
          <td style="text-align:center;"><a class="btn-modificar" href="index.php?accion=verFormModificarEncuesta&num_encuesta=<?= $campos['num_encuesta'] ?>">Modificar</a></td>
          <td style="text-align:center;"><a class="btn-eliminar" href="index.php?accion=FormEliminarEncuesta&num_encuesta=<?= $campos['num_encuesta'] ?>">Eliminar</a></td>
        </tr>
        <?php } } ?>
      </tbody>
    </table>
  </div>

  <a href="index.php?accion=inicio" class="back-link">&larr; Volver al Inicio</a>
</section>
