<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT id_sucursal, direccion, telefono, correo FROM empresa";
$listaEmpresas = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaEmpresas[] = array(
                'id_sucursal' => $renglon['id_sucursal'],
                'direccion' => $renglon['direccion'],
                'telefono' => $renglon['telefono'],
                'correo' => $renglon['correo']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}

function getEmpresaImagePhp($direccion, $idSucursal) {
    $lower = strtolower($direccion);
    if (strpos($lower, 'revolucion') !== false) return 'imagenes/Revolucion_a7924d1a_a7924d1a.png';
    if (strpos($lower, 'santo miguel') !== false) return 'imagenes/Santo_Miguel_4eb51a71_4eb51a71.jpg';
    if (strpos($lower, 'juan gutierrez') !== false || strpos($lower, 'juan guitierrez') !== false) {
        return 'imagenes/Juan_Guitierrez_069c9c47_069c9c47.png';
    }
    if (strpos($lower, 'benito juarez') !== false) return 'imagenes/Benito_Juarez_e2681f6b_e2681f6b.jpg';
    if (strpos($lower, 'ingenieros') !== false || strpos($lower, 'aguascalientes') !== false) {
        return 'imagenes/Ingenieros_d84fb621_d84fb621.png';
    }
    $fallback = array(
        'imagenes/Ingenieros_d84fb621_d84fb621.png',
        'imagenes/Revolucion_a7924d1a_a7924d1a.png',
        'imagenes/Santo_Miguel_4eb51a71_4eb51a71.jpg',
        'imagenes/Juan_Guitierrez_069c9c47_069c9c47.png',
        'imagenes/Benito_Juarez_e2681f6b_e2681f6b.jpg'
    );
    return $fallback[((int)$idSucursal - 1) % count($fallback)];
}
?>
<section>
  <div class="table-header-bar">
    <h2 class="section-title">Lista Empresa</h2>
    <a class="btn-modificar" href="index.php?accion=formInsertarEmpresa">+ Registrar Empresa</a>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>id_sucursal</th>
          <th>direccion</th>
          <th>telefono</th>
          <th>correo</th>
          <th style="text-align:center;">Modificar</th>
          <th style="text-align:center;">Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($listaEmpresas) === 0) { ?>
        <tr>
          <td colspan="6" style="text-align:center; color:#64748b; padding:28px;">
            No hay registros en la tabla empresa.
            <a href="index.php?accion=formInsertarEmpresa" style="font-weight:700; color:#0E1F39;">Registrar primer registro</a>
          </td>
        </tr>
        <?php } else { foreach ($listaEmpresas as $campos) {
          $logoSrc = getEmpresaImagePhp($campos['direccion'], $campos['id_sucursal']);
        ?>
        <tr>
          <td style="font-family:monospace; font-weight:700;"><?= htmlspecialchars($campos['id_sucursal']) ?></td>
          <td>
            <div class="row-thumb">
              <img src="<?= $logoSrc ?>" alt="<?= htmlspecialchars($campos['direccion']) ?>" style="object-fit:contain; padding:2px;">
              <span><?= htmlspecialchars($campos['direccion']) ?></span>
            </div>
          </td>
          <td style="font-family:monospace;"><?= htmlspecialchars($campos['telefono']) ?></td>
          <td><?= htmlspecialchars($campos['correo']) ?></td>
          <td style="text-align:center;"><a class="btn-modificar" href="index.php?accion=verFormModificarEmpresa&id_sucursal=<?= $campos['id_sucursal'] ?>">Modificar</a></td>
          <td style="text-align:center;"><a class="btn-eliminar" href="index.php?accion=FormEliminarEmpresa&id_sucursal=<?= $campos['id_sucursal'] ?>">Eliminar</a></td>
        </tr>
        <?php } } ?>
      </tbody>
    </table>
  </div>

  <a href="index.php?accion=inicio" class="back-link">&larr; Volver al Inicio</a>
</section>
