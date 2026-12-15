<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$txtDireccion = $_REQUEST['txtDireccion'];
$txtTelefono = $_REQUEST['txtTelefono'];
$txtCorreo = $_REQUEST['txtCorreo'];

$query = "INSERT INTO empresa (direccion, telefono, correo) VALUES ('$txtDireccion', '$txtTelefono', '$txtCorreo')";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Empresa registrada correctamente</h2>
    <p style="margin:0;">El registro se guardo en la base de datos.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaEmpresa">Volver a Lista Empresa</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al registrar empresa</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaEmpresa">Volver a Lista Empresa</a>
<?php } ?>
</div>
