<?php
$id_sucursal = $_GET['id_sucursal'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT id_sucursal, direccion, telefono, correo FROM empresa WHERE id_sucursal = '$id_sucursal'";
$datosEmpresa = array('id_sucursal' => '', 'direccion' => '', 'telefono' => '', 'correo' => '');

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $datosEmpresa = array(
                'id_sucursal' => $renglon['id_sucursal'],
                'direccion' => $renglon['direccion'],
                'telefono' => $renglon['telefono'],
                'correo' => $renglon['correo']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}
?>
<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Eliminar Empresa</h2>
  </div>
  <div class="alert-delete">
    Confirma si deseas eliminar permanentemente este registro de Empresa.
  </div>
  <form class="form-card" name="frmEliminarEmpresa" id="frmEliminarEmpresa" action="index.php?accion=EliminarEmpresa" method="POST">
    <div class="form-group">
      <label for="txtID_Sucursal">id_sucursal*</label>
      <input class="input-field" type="text" name="txtID_Sucursal" id="txtID_Sucursal" value="<?= htmlspecialchars($datosEmpresa['id_sucursal']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtDireccion">Direccion*</label>
      <input class="input-field" type="text" name="txtDireccion" id="txtDireccion" value="<?= htmlspecialchars($datosEmpresa['direccion']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtTelefono">Telefono*</label>
      <input class="input-field" type="text" name="txtTelefono" id="txtTelefono" value="<?= htmlspecialchars($datosEmpresa['telefono']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtCorreo">Correo*</label>
      <input class="input-field" type="text" name="txtCorreo" id="txtCorreo" value="<?= htmlspecialchars($datosEmpresa['correo']) ?>" readonly>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=verListaEmpresa" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnEliminarEmpresa" id="btnEliminarEmpresa" class="btn-eliminar">Eliminar</button>
    </div>
  </form>
</div>
