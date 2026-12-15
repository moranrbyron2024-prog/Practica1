<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$txtNombre = $_REQUEST['txtNombre'];
$txtDireccion = $_REQUEST['txtDireccion'];
$txtTipo = $_REQUEST['txtTipo'];
$txtTelefono = $_REQUEST['txtTelefono'];

$query = "INSERT INTO importadora (nombre, direccion, tipo, telefono) VALUES ('$txtNombre', '$txtDireccion', '$txtTipo', '$txtTelefono')";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Importadora registrada correctamente</h2>
    <p style="margin:0;">El registro se guardo en la base de datos.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaImportadora">Volver a Lista Importadora</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al registrar importadora</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaImportadora">Volver a Lista Importadora</a>
<?php } ?>
</div>
