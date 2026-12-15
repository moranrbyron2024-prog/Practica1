<?php
$Num_Encuesta = $_REQUEST['txtNum_Encuesta'];
$Descripcion = $_REQUEST['txtDescripcion'];
$Respuesta = $_REQUEST['txtRespuesta'];
$Imagen = $_REQUEST['txtImagen'];
$Precio = $_REQUEST['txtPrecio'];

$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "UPDATE encuestas SET descripcion = '$Descripcion', respuesta = '$Respuesta', imagen = '$Imagen', precio = '$Precio' WHERE num_encuesta = '$Num_Encuesta'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Encuesta modificada correctamente</h2>
    <p style="margin:0;">Los datos fueron actualizados.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaEncuesta">Volver a Lista Encuesta</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al modificar Encuesta</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaEncuesta">Volver a Lista Encuesta</a>
<?php } ?>
</div>
