<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Registrar Empresa</h2>
  </div>
  <form class="form-card" name="frmInsertarEmpresa" id="frmInsertarEmpresa" action="index.php?accion=InsertarEmpresa" method="POST">
    <div class="form-group">
      <label for="txtDireccion">Direccion*</label>
      <input class="input-field" type="text" name="txtDireccion" id="txtDireccion" required>
    </div>
    <div class="form-group">
      <label for="txtTelefono">Telefono*</label>
      <input class="input-field" type="number" name="txtTelefono" id="txtTelefono" required>
    </div>
    <div class="form-group">
      <label for="txtCorreo">Correo*</label>
      <input class="input-field" type="email" name="txtCorreo" id="txtCorreo" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaEmpresa" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnRegistrarEmpresa" id="btnRegistrarEmpresa" class="btn-modificar">Guardar</button>
    </div>
  </form>
</div>
