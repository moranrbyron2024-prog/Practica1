<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT cod_area, nombre, direccion, tipo, telefono FROM importadora";
$listaImportadoras = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaImportadoras[] = array(
                'cod_area' => $renglon['cod_area'],
                'nombre' => $renglon['nombre'],
                'direccion' => $renglon['direccion'],
                'tipo' => $renglon['tipo'],
                'telefono' => $renglon['telefono']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}

function getImportadoraImagePhp($nombre, $codArea) {
    $lower = strtolower($nombre);
    if (strpos($lower, 'arcana') !== false) return 'imagenes/Importador1_3afbce25_3afbce25.jpg';
    if (strpos($lower, 'valdes') !== false) return 'imagenes/Importador2_db087672_db087672.jpg';
    if (strpos($lower, 'hernandez') !== false) return 'imagenes/Importador3_0f2b9edd_0f2b9edd.jpg';
    if (strpos($lower, 'tampico') !== false) return 'imagenes/Importador_4_34ffcd9d_34ffcd9d.jpg';
    if (strpos($lower, 'chipper') !== false) return 'imagenes/importadora5_ffa3605d_ffa3605d.jpg';
    $fallback = array(
        'imagenes/Importador1_3afbce25_3afbce25.jpg',
        'imagenes/Importador2_db087672_db087672.jpg',
        'imagenes/Importador3_0f2b9edd_0f2b9edd.jpg',
        'imagenes/Importador_4_34ffcd9d_34ffcd9d.jpg',
        'imagenes/importadora5_ffa3605d_ffa3605d.jpg'
    );
    return $fallback[((int)$codArea - 1) % count($fallback)];
}
?>
<section>
  <div class="table-header-bar">
    <h2 class="section-title">Lista Importadoras</h2>
    <a class="btn-modificar" href="index.php?accion=formRegistrarImportadora">+ Registrar Importadora</a>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>cod_area</th>
          <th>nombre</th>
          <th>direccion</th>
          <th>tipo</th>
          <th>telefono</th>
          <th style="text-align:center;">Modificar</th>
          <th style="text-align:center;">Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($listaImportadoras) === 0) { ?>
        <tr>
          <td colspan="7" style="text-align:center; color:#64748b; padding:28px;">
            No hay registros en la tabla importadora.
            <a href="index.php?accion=formRegistrarImportadora" style="font-weight:700; color:#0E1F39;">Registrar primer registro</a>
          </td>
        </tr>
        <?php } else { foreach ($listaImportadoras as $campos) {
          $logoSrc = getImportadoraImagePhp($campos['nombre'], $campos['cod_area']);
        ?>
        <tr>
          <td style="font-family:monospace; font-weight:700;"><?= htmlspecialchars($campos['cod_area']) ?></td>
          <td style="font-weight:700;">
            <div class="row-thumb">
              <img src="<?= $logoSrc ?>" alt="<?= htmlspecialchars($campos['nombre']) ?>">
              <span><?= htmlspecialchars($campos['nombre']) ?></span>
            </div>
          </td>
          <td><?= htmlspecialchars($campos['direccion']) ?></td>
          <td><?= htmlspecialchars($campos['tipo']) ?></td>
          <td style="font-family:monospace;"><?= htmlspecialchars($campos['telefono']) ?></td>
          <td style="text-align:center;"><a class="btn-modificar" href="index.php?accion=verFormModificarImportadoras&cod_area=<?= $campos['cod_area'] ?>">Modificar</a></td>
          <td style="text-align:center;"><a class="btn-eliminar" href="index.php?accion=FormEliminarImportadora&cod_area=<?= $campos['cod_area'] ?>">Eliminar</a></td>
        </tr>
        <?php } } ?>
      </tbody>
    </table>
  </div>

  <a href="index.php?accion=inicio" class="back-link">&larr; Volver al Inicio</a>
</section>
