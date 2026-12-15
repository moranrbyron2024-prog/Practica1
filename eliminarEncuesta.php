<?php
$Num_Encuesta = $_REQUEST['txtNum_Encuesta'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "DELETE FROM encuestas WHERE num_encuesta = '$Num_Encuesta'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Registro de Encuesta eliminado correctamente</h2>
    <p style="margin:0;">El registro fue eliminado de la base de datos.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaEncuesta">Volver a Lista Encuesta</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al eliminar Encuesta</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaEncuesta">Volver a Lista Encuesta</a>
<?php } ?>
</div>
