<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Registrar Importadora</h2>
  </div>
  <form class="form-card" name="frmInsertarImportadora" id="frmInsertarImportadora" action="index.php?accion=InsertarImportadora" method="POST">
    <div class="form-group">
      <label for="txtNombre">Nombre*</label>
      <input class="input-field" type="text" name="txtNombre" id="txtNombre" required>
    </div>
    <div class="form-group">
      <label for="txtDireccion">Direccion*</label>
      <input class="input-field" type="text" name="txtDireccion" id="txtDireccion" required>
    </div>
    <div class="form-group">
      <label for="txtTipo">Tipo*</label>
      <input class="input-field" type="text" name="txtTipo" id="txtTipo" required>
    </div>
    <div class="form-group">
      <label for="txtTelefono">Telefono*</label>
      <input class="input-field" type="number" name="txtTelefono" id="txtTelefono" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaImportadora" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnRegistrarImportadora" id="btnRegistrarImportadora" class="btn-modificar">Guardar</button>
    </div>
  </form>
</div>
