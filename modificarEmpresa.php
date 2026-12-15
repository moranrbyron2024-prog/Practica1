<?php
$ID_Sucursal = $_REQUEST['txtID_Sucursal'];
$Direccion = $_REQUEST['txtDireccion'];
$Telefono = $_REQUEST['txtTelefono'];
$Correo = $_REQUEST['txtCorreo'];

$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "UPDATE empresa SET direccion = '$Direccion', telefono = '$Telefono', correo = '$Correo' WHERE id_sucursal = '$ID_Sucursal'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Registro de Empresa modificado correctamente</h2>
    <p style="margin:0;">Los datos de la sucursal fueron actualizados.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaEmpresa">Volver a Lista Empresa</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al modificar Empresa</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaEmpresa">Volver a Lista Empresa</a>
<?php } ?>
</div>
