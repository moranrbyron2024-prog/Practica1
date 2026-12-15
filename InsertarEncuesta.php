<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$txtDescripcion = $_REQUEST['txtDescripcion'];
$txtRespuesta = $_REQUEST['txtRespuesta'];
$txtImagen = $_REQUEST['txtImagen'];
$txtPrecio = $_REQUEST['txtPrecio'];

$query = "INSERT INTO encuestas (descripcion, respuesta, imagen, precio) VALUES ('$txtDescripcion', '$txtRespuesta', '$txtImagen', '$txtPrecio')";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Encuesta registrada correctamente</h2>
    <p style="margin:0;">El registro se guardo en la base de datos.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaEncuesta">Volver a Lista Encuesta</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al registrar encuesta</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaEncuesta">Volver a Lista Encuesta</a>
<?php } ?>
</div>
