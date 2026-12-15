<?php
$Cod_Producto = $_REQUEST['txtCod_producto'];
$Nombre = $_REQUEST['txtNombre'];
$tipo = $_REQUEST['txtTipo'];
$Precio = $_REQUEST['txtPrecio'];
$Stock = $_REQUEST['txtStock'];

$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "UPDATE productos SET nombre = '$Nombre', tipo = '$tipo', precio = '$Precio', stock = '$Stock' WHERE codproducto = '$Cod_Producto'";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Producto modificado correctamente</h2>
    <p style="margin:0;">Los datos fueron actualizados.</p>
  </div>
  <a class="btn-modificar" href="index.php?accion=verListaProductos">Volver a Lista Productos</a>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al modificar Producto</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=verListaProductos">Volver a Lista Productos</a>
<?php } ?>
</div>
