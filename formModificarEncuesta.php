<?php
$num_encuesta = $_GET['num_encuesta'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT num_encuesta, descripcion, respuesta, imagen, precio FROM encuestas WHERE num_encuesta = '$num_encuesta'";
$datosEncuesta = array('num_encuesta' => '', 'descripcion' => '', 'respuesta' => '', 'imagen' => '', 'precio' => '');

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $datosEncuesta = array(
                'num_encuesta' => $renglon['num_encuesta'],
                'descripcion' => $renglon['descripcion'],
                'respuesta' => $renglon['respuesta'],
                'imagen' => $renglon['imagen'],
                'precio' => $renglon['precio']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}
?>
<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Modificar Encuesta</h2>
  </div>
  <form class="form-card" name="frmModificarEncuesta" id="frmModificarEncuesta" action="index.php?accion=ModificarEncuesta" method="POST">
    <div class="form-group">
      <label for="txtNum_Encuesta">num_encuesta*</label>
      <input class="input-field" type="text" name="txtNum_Encuesta" id="txtNum_Encuesta" value="<?= htmlspecialchars($datosEncuesta['num_encuesta']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtDescripcion">Descripcion*</label>
      <input class="input-field" type="text" name="txtDescripcion" id="txtDescripcion" value="<?= htmlspecialchars($datosEncuesta['descripcion']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtRespuesta">Respuesta*</label>
      <input class="input-field" type="text" name="txtRespuesta" id="txtRespuesta" value="<?= htmlspecialchars($datosEncuesta['respuesta']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtImagen">Imagen*</label>
      <input class="input-field" type="text" name="txtImagen" id="txtImagen" value="<?= htmlspecialchars($datosEncuesta['imagen']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtPrecio">Precio*</label>
      <input class="input-field" type="number" name="txtPrecio" id="txtPrecio" value="<?= htmlspecialchars($datosEncuesta['precio']) ?>" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaEncuesta" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnModificarEncuesta" id="btnModificarEncuesta" class="btn-modificar">Modificar</button>
    </div>
  </form>
</div>
