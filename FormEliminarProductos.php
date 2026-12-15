<?php
$Cod_Producto = $_GET['codproducto'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT codproducto, nombre, tipo, precio, stock FROM productos WHERE codproducto = '$Cod_Producto'";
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
    <h2 class="section-title">Formulario para Eliminar Producto</h2>
  </div>
  <div class="alert-delete">
    Confirma si deseas eliminar permanentemente este registro de Producto.
  </div>
  <form class="form-card" name="frmEliminarProducto" id="frmEliminarProducto" action="index.php?accion=EliminarProductos" method="POST">
    <div class="form-group">
      <label for="txtCod_Producto">codproducto*</label>
      <input class="input-field" type="text" name="txtCod_Producto" id="txtCod_Producto" value="<?= htmlspecialchars($datosProductos['codproducto']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtNombre">Nombre*</label>
      <input class="input-field" type="text" name="txtNombre" id="txtNombre" value="<?= htmlspecialchars($datosProductos['nombre']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtTipo">Tipo*</label>
      <input class="input-field" type="text" name="txtTipo" id="txtTipo" value="<?= htmlspecialchars($datosProductos['tipo']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtPrecio">Precio*</label>
      <input class="input-field" type="text" name="txtPrecio" id="txtPrecio" value="<?= htmlspecialchars($datosProductos['precio']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtStock">Stock*</label>
      <input class="input-field" type="text" name="txtStock" id="txtStock" value="<?= htmlspecialchars($datosProductos['stock']) ?>" readonly>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaProductos" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnEliminarProducto" id="btnEliminarProducto" class="btn-eliminar">Eliminar</button>
    </div>
  </form>
</div>
