<?php
$Cod_area = $_REQUEST['txtCod_area'];
$Nombre = $_REQUEST['txtNombre'];
$Direccion = $_REQUEST['txtDireccion'];
$tipo = $_REQUEST['txtTipo'];
$Telefono = $_REQUEST['txtTelefono'];

$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "UPDATE importadora SET nombre = '$Nombre', direccion = '$Direccion', tipo = '$tipo', telefono = '$Telefono' WHERE cod_area = '$Cod_area'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Importadora modificada correctamente</h2>
    <p style="margin:0;">Los datos fueron actualizados.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaImportadora">Volver a Lista Importadora</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al modificar Importadora</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaImportadora">Volver a Lista Importadora</a>
<?php } ?>
</div>
