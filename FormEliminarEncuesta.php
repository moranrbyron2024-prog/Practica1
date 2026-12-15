<?php
$Num_Encuesta = $_GET['num_encuesta'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT num_encuesta, descripcion, respuesta, imagen, precio FROM encuestas WHERE num_encuesta = '$Num_Encuesta'";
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
    <h2 class="section-title">Formulario para Eliminar Encuesta</h2>
  </div>
  <div class="alert-delete">
    Confirma si deseas eliminar permanentemente este registro de Encuesta.
  </div>
  <form class="form-card" name="frmEliminarEncuesta" id="frmEliminarEncuesta" action="index.php?accion=EliminarEncuesta" method="POST">
    <div class="form-group">
      <label for="txtNum_Encuesta">num_encuesta*</label>
      <input class="input-field" type="text" name="txtNum_Encuesta" id="txtNum_Encuesta" value="<?= htmlspecialchars($datosEncuesta['num_encuesta']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtDescripcion">Descripcion*</label>
      <input class="input-field" type="text" name="txtDescripcion" id="txtDescripcion" value="<?= htmlspecialchars($datosEncuesta['descripcion']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtRespuesta">Respuesta*</label>
      <input class="input-field" type="text" name="txtRespuesta" id="txtRespuesta" value="<?= htmlspecialchars($datosEncuesta['respuesta']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtImagen">Imagen*</label>
      <input class="input-field" type="text" name="txtImagen" id="txtImagen" value="<?= htmlspecialchars($datosEncuesta['imagen']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtPrecio">Precio*</label>
      <input class="input-field" type="text" name="txtPrecio" id="txtPrecio" value="<?= htmlspecialchars($datosEncuesta['precio']) ?>" readonly>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaEncuesta" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnEliminarEncuesta" id="btnEliminarEncuesta" class="btn-eliminar">Eliminar</button>
    </div>
  </form>
</div>
