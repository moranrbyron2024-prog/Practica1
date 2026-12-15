<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Registrar Alumno</h2>
  </div>
  <form class="form-card" name="frmRegistrarEjemplo" id="frmRegistrarEjemplo" action="index.php?accion=InsertarEjemplo" method="POST">
    <div class="form-group">
      <label for="txtapaterno">apellido paterno*</label>
      <input class="input-field" type="text" name="txtapaterno" id="txtapaterno" required>
    </div>
    <div class="form-group">
      <label for="txtamaterno">apellido materno*</label>
      <input class="input-field" type="text" name="txtamaterno" id="txtamaterno" required>
    </div>
    <div class="form-group">
      <label for="txtnombres">nombres*</label>
      <input class="input-field" type="text" name="txtnombres" id="txtnombres" required>
    </div>
    <div class="form-group">
      <label for="txtedad">edad*</label>
      <input class="input-field" type="number" name="txtedad" id="txtedad" required>
    </div>
    <div class="form-group">
      <label for="txtgrupo">grupo*</label>
      <input class="input-field" type="text" name="txtgrupo" id="txtgrupo" required>
    </div>
    <div class="form-group">
      <label for="txtaltura">altura*</label>
      <input class="input-field" type="text" name="txtaltura" id="txtaltura" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=inicio" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnRegistrarAlumno" id="btnRegistrarAlumno" class="btn-modificar">Guardar</button>
    </div>
  </form>
</div>
