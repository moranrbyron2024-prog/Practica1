<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$id_alumno = $_REQUEST['id_alumno'];

$query = "DELETE FROM alumnos WHERE id_alumno = '$id_alumno'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Alumno eliminado correctamente</h2>
    <p style="margin:0;">El registro fue eliminado de la base de datos.</p>
  </div>
  <div style="display:flex; gap:12px;">
    <a class="btn-modificar" href="index.php?accion=inicio#practicas">Volver a Practicas</a>
    <a class="btn-cancelar" href="index.php?accion=verListaAlumnos">Lista Alumnos</a>
  </div>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al eliminar alumno</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=inicio">Volver al Inicio</a>
<?php } ?>
</div>
