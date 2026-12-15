<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$txtapaterno = $_REQUEST['txtapaterno'];
$txtamaterno = $_REQUEST['txtamaterno'];
$txtnombres = $_REQUEST['txtnombres'];
$txtedad = $_REQUEST['txtedad'];
$txtgrupo = $_REQUEST['txtgrupo'];
$txtaltura = $_REQUEST['txtaltura'];

$query = "INSERT INTO alumnos (apaterno, amaterno, nombres, edad, grupo, altura) VALUES ('$txtapaterno', '$txtamaterno', '$txtnombres', '$txtedad', '$txtgrupo', '$txtaltura')";
?>
<div class="form-wrap">
<?php if ($resultado = mysqli_query($conexion, $query)) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Alumno registrado correctamente</h2>
    <p style="margin:0;">El registro se guardo en la base de datos.</p>
  </div>
  <div style="display:flex; gap:12px;">
    <a class="btn-modificar" href="index.php?accion=inicio#practicas">Volver a Practicas</a>
    <a class="btn-cancelar" href="index.php?accion=verListaAlumnos">Lista Alumnos</a>
  </div>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">Error al registrar alumno</h2>
    <p style="margin:0;"><?php echo mysqli_error($conexion); ?></p>
  </div>
  <a class="btn-cancelar" href="index.php?accion=inicio">Volver al Inicio</a>
<?php } ?>
</div>
