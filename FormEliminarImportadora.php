<?php
$Cod_area = $_GET['cod_area'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT cod_area, nombre, direccion, tipo, telefono FROM importadora WHERE cod_area = '$Cod_area'";
$datosImportadora = array('cod_area' => '', 'nombre' => '', 'direccion' => '', 'tipo' => '', 'telefono' => '');

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $datosImportadora = array(
                'cod_area' => $renglon['cod_area'],
                'nombre' => $renglon['nombre'],
                'direccion' => $renglon['direccion'],
                'tipo' => $renglon['tipo'],
                'telefono' => $renglon['telefono']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}
?>
<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Eliminar Importadora</h2>
  </div>
  <div class="alert-delete">
    Confirma si deseas eliminar permanentemente este registro de Importadora.
  </div>
  <form class="form-card" name="frmEliminarImportadora" id="frmEliminarImportadora" action="index.php?accion=EliminarImportadora" method="POST">
    <div class="form-group">
      <label for="txtCod_area">cod_area*</label>
      <input class="input-field" type="text" name="txtCod_area" id="txtCod_area" value="<?= htmlspecialchars($datosImportadora['cod_area']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtNombre">Nombre*</label>
      <input class="input-field" type="text" name="txtNombre" id="txtNombre" value="<?= htmlspecialchars($datosImportadora['nombre']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtDireccion">Direccion*</label>
      <input class="input-field" type="text" name="txtDireccion" id="txtDireccion" value="<?= htmlspecialchars($datosImportadora['direccion']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtTipo">Tipo*</label>
      <input class="input-field" type="text" name="txtTipo" id="txtTipo" value="<?= htmlspecialchars($datosImportadora['tipo']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtTelefono">Telefono*</label>
      <input class="input-field" type="text" name="txtTelefono" id="txtTelefono" value="<?= htmlspecialchars($datosImportadora['telefono']) ?>" readonly>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaImportadora" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnEliminarImportadora" id="btnEliminarImportadora" class="btn-eliminar">Eliminar</button>
    </div>
  </form>
</div>
