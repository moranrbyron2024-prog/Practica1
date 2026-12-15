<?php
$Cod_area = $_REQUEST['txtCod_area'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "DELETE FROM importadora WHERE cod_area = '$Cod_area'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Registro de Importadora eliminado correctamente</h2>
    <p style="margin:0;">El registro fue eliminado de la base de datos.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaImportadora">Volver a Lista Importadora</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al eliminar Importadora</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaImportadora">Volver a Lista Importadora</a>
<?php } ?>
</div>
