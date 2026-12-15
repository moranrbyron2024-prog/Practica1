<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Registrar Producto</h2>
  </div>
  <form class="form-card" name="frmInsertarProducto" id="frmInsertarProducto" action="index.php?accion=InsertarProductos" method="POST">
    <div class="form-group">
      <label for="txtNombre">Nombre*</label>
      <input class="input-field" type="text" name="txtNombre" id="txtNombre" required>
    </div>
    <div class="form-group">
      <label for="txtTipo">Tipo*</label>
      <input class="input-field" type="text" name="txtTipo" id="txtTipo" required>
    </div>
    <div class="form-group">
      <label for="txtPrecio">Precio*</label>
      <input class="input-field" type="number" step="0.01" name="txtPrecio" id="txtPrecio" required>
    </div>
    <div class="form-group">
      <label for="txtStock">Stock*</label>
      <input class="input-field" type="number" name="txtStock" id="txtStock" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaProductos" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnRegistrarProducto" id="btnRegistrarProducto" class="btn-modificar">Guardar</button>
    </div>
  </form>
</div>
