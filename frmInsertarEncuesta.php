<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Registrar Encuesta</h2>
  </div>
  <form class="form-card" name="frmInsertarEncuesta" id="frmInsertarEncuesta" action="index.php?accion=InsertarEncuesta" method="POST">
    <div class="form-group">
      <label for="txtDescripcion">Descripcion*</label>
      <input class="input-field" type="text" name="txtDescripcion" id="txtDescripcion" required>
    </div>
    <div class="form-group">
      <label for="txtRespuesta">Respuesta*</label>
      <input class="input-field" type="text" name="txtRespuesta" id="txtRespuesta" required>
    </div>
    <div class="form-group">
      <label for="txtImagen">Imagen*</label>
      <input class="input-field" type="text" name="txtImagen" id="txtImagen" placeholder="Ej. imagenes/encuesta1_e8e153dd_e8e153dd.jpg" required>
    </div>
    <div class="form-group">
      <label for="txtPrecio">Precio*</label>
      <input class="input-field" type="number" name="txtPrecio" id="txtPrecio" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaEncuesta" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnRegistrarEncuesta" id="btnRegistrarEncuesta" class="btn-modificar">Guardar</button>
    </div>
  </form>
</div>
