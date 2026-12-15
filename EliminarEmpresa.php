<?php
$ID_Sucursal = $_REQUEST['txtID_Sucursal'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "DELETE FROM empresa WHERE id_sucursal = '$ID_Sucursal'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Registro de Empresa eliminado correctamente</h2>
    <p style="margin:0;">El registro fue eliminado de la base de datos.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaEmpresa">Volver a Lista Empresa</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al eliminar Empresa</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaEmpresa">Volver a Lista Empresa</a>
<?php } ?>
</div>
