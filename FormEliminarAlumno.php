<?php
$id_alumno = $_GET['id_alumno'];
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT id_alumno, amaterno, apaterno, nombres, edad, grupo, altura FROM alumnos WHERE id_alumno = '$id_alumno'";
$DatosAlumnos = array('id_alumno' => '', 'apaterno' => '', 'amaterno' => '', 'nombres' => '', 'edad' => '', 'grupo' => '', 'altura' => '');

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $DatosAlumnos = array(
                'id_alumno' => $renglon['id_alumno'],
                'apaterno' => $renglon['apaterno'],
                'amaterno' => $renglon['amaterno'],
                'nombres' => $renglon['nombres'],
                'edad' => $renglon['edad'],
                'grupo' => $renglon['grupo'],
                'altura' => $renglon['altura']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}
?>
<div class="form-wrap">
  <div class="section-head-line" style="margin-bottom:18px;">
    <h2 class="section-title">Formulario para Eliminar Alumno</h2>
  </div>
  <div class="alert-delete">
    Confirma si deseas eliminar permanentemente este registro de Alumno.
  </div>
  <form class="form-card" name="frmEliminarEjemplo" id="frmEliminarEjemplo" action="index.php?accion=EliminarAlumno" method="POST">
    <div class="form-group">
      <label for="id_alumno">id_alumno*</label>
      <input class="input-field" type="text" name="id_alumno" id="id_alumno" value="<?= htmlspecialchars($DatosAlumnos['id_alumno']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtapaterno">apellido paterno*</label>
      <input class="input-field" type="text" name="txtapaterno" id="txtapaterno" value="<?= htmlspecialchars($DatosAlumnos['apaterno']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtamaterno">apellido materno*</label>
      <input class="input-field" type="text" name="txtamaterno" id="txtamaterno" value="<?= htmlspecialchars($DatosAlumnos['amaterno']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtnombres">nombres*</label>
      <input class="input-field" type="text" name="txtnombres" id="txtnombres" value="<?= htmlspecialchars($DatosAlumnos['nombres']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtedad">edad*</label>
      <input class="input-field" type="text" name="txtedad" id="txtedad" value="<?= htmlspecialchars($DatosAlumnos['edad']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtgrupo">grupo*</label>
      <input class="input-field" type="text" name="txtgrupo" id="txtgrupo" value="<?= htmlspecialchars($DatosAlumnos['grupo']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtaltura">altura*</label>
      <input class="input-field" type="text" name="txtaltura" id="txtaltura" value="<?= htmlspecialchars($DatosAlumnos['altura']) ?>" readonly>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=inicio" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnEliminarAlumno" id="btnEliminarAlumno" class="btn-eliminar">Eliminar</button>
    </div>
  </form>
</div>
