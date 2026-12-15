<?php
$codproducto = $_GET['codproducto'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT codproducto, nombre, tipo, precio, stock FROM productos WHERE codproducto = '$codproducto'";
$datosProductos = array('codproducto' => '', 'nombre' => '', 'tipo' => '', 'precio' => '', 'stock' => '');

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $datosProductos = array(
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
?>
<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Modificar Producto</h2>
  </div>
  <form class="form-card" name="frmModificarProductos" id="frmModificarProductos" action="index.php?accion=ModificarProductos" method="POST">
    <div class="form-group">
      <label for="txtCod_producto">codproducto*</label>
      <input class="input-field" type="text" name="txtCod_producto" id="txtCod_producto" value="<?= htmlspecialchars($datosProductos['codproducto']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtNombre">Nombre*</label>
      <input class="input-field" type="text" name="txtNombre" id="txtNombre" value="<?= htmlspecialchars($datosProductos['nombre']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtTipo">Tipo*</label>
      <input class="input-field" type="text" name="txtTipo" id="txtTipo" value="<?= htmlspecialchars($datosProductos['tipo']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtPrecio">Precio*</label>
      <input class="input-field" type="number" step="0.01" name="txtPrecio" id="txtPrecio" value="<?= htmlspecialchars($datosProductos['precio']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtStock">Stock*</label>
      <input class="input-field" type="number" name="txtStock" id="txtStock" value="<?= htmlspecialchars($datosProductos['stock']) ?>" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaProductos" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnModificarProducto" id="btnModificarProducto" class="btn-modificar">Modificar</button>
    </div>
  </form>
</div>
