<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT codproducto, nombre, tipo, precio, stock FROM productos";
$listaProductos = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaProductos[] = array(
                'codproducto' => $renglon['codproducto'],
                'nombre' => $renglon['nombre'],
                'tipo' => $renglon['tipo'],
                'precio' => $renglon['precio'],
                'stock' => $renglon['stock']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}

function getProductoImagePhp($nombre, $codProducto) {
    $lower = strtolower($nombre);
    if (strpos($lower, 'cepillo') !== false) return 'imagenes/Cepillo_1f0cc56a_1f0cc56a.jpg';
    if (strpos($lower, 'colgate') !== false) return 'imagenes/Colgate_02fb1f3f_02fb1f3f.jpg';
    if (strpos($lower, 'zote') !== false || strpos($lower, 'jabon') !== false) return 'imagenes/Jabon_zote_89152be5_89152be5.jpg';
    if (strpos($lower, 'pinol') !== false) return 'imagenes/pinol_bbd5c873_bbd5c873.jpg';
    if (strpos($lower, 'suavitel') !== false) return 'imagenes/Suavitel_2b70e169_2b70e169.jpg';
    $fallback = array(
        'imagenes/Cepillo_1f0cc56a_1f0cc56a.jpg',
        'imagenes/Colgate_02fb1f3f_02fb1f3f.jpg',
        'imagenes/Jabon_zote_89152be5_89152be5.jpg',
        'imagenes/pinol_bbd5c873_bbd5c873.jpg',
        'imagenes/Suavitel_2b70e169_2b70e169.jpg'
    );
    return $fallback[((int)$codProducto - 1) % count($fallback)];
}
?>
<section>
  <div class="table-header-bar">
    <h2 class="section-title">Lista Productos</h2>
    <a class="btn-modificar" href="index.php?accion=FormRegistrarProducto">+ Registrar Producto</a>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>codproducto</th>
          <th>nombre</th>
          <th>tipo</th>
          <th style="text-align:right;">precio</th>
          <th style="text-align:right;">stock</th>
          <th style="text-align:center;">Modificar</th>
          <th style="text-align:center;">Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($listaProductos) === 0) { ?>
        <tr>
          <td colspan="7" style="text-align:center; color:#64748b; padding:28px;">
            No hay registros en la tabla productos.
            <a href="index.php?accion=FormRegistrarProducto" style="font-weight:700; color:#0E1F39;">Registrar primer registro</a>
          </td>
        </tr>
        <?php } else { foreach ($listaProductos as $campos) {
          $imgSrc = getProductoImagePhp($campos['nombre'], $campos['codproducto']);
        ?>
        <tr>
          <td style="font-family:monospace; font-weight:700;"><?= htmlspecialchars($campos['codproducto']) ?></td>
          <td style="font-weight:700;">
            <div class="row-thumb">
              <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($campos['nombre']) ?>" style="object-fit:contain; padding:2px;">
              <span><?= htmlspecialchars($campos['nombre']) ?></span>
            </div>
          </td>
          <td><?= htmlspecialchars($campos['tipo']) ?></td>
          <td style="font-family:monospace; text-align:right;">$<?= number_format((float)$campos['precio'], 2) ?></td>
          <td style="font-family:monospace; text-align:right;"><?= htmlspecialchars($campos['stock']) ?></td>
          <td style="text-align:center;"><a class="btn-modificar" href="index.php?accion=verFormModificarProducto&codproducto=<?= $campos['codproducto'] ?>">Modificar</a></td>
          <td style="text-align:center;"><a class="btn-eliminar" href="index.php?accion=FormEliminarProductos&codproducto=<?= $campos['codproducto'] ?>">Eliminar</a></td>
        </tr>
        <?php } } ?>
      </tbody>
    </table>
  </div>

  <a href="index.php?accion=inicio" class="back-link">&larr; Volver al Inicio</a>
</section>
