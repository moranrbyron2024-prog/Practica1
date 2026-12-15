<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$txtNombre = $_REQUEST['txtNombre'];
$txtTipo = $_REQUEST['txtTipo'];
$txtPrecio = $_REQUEST['txtPrecio'];
$txtStock = $_REQUEST['txtStock'];

$query = "INSERT INTO productos (nombre, tipo, precio, stock) VALUES ('$txtNombre', '$txtTipo', '$txtPrecio', '$txtStock')";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Producto registrado correctamente</h2>
    <p style="margin:0;">El registro se guardo en la base de datos.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaProductos">Volver a Lista Productos</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al registrar producto</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaProductos">Volver a Lista Productos</a>
<?php } ?>
</div>
