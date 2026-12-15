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
    <h2 class="section-title">Formulario para Modificar Alumno</h2>
  </div>
  <form class="form-card" name="frmModificarEjemplo" id="frmModificarEjemplo" action="index.php?accion=ModificarEjemplo" method="POST">
    <div class="form-group">
      <label for="txtid_alumno">id_alumno*</label>
      <input class="input-field" type="text" name="txtid_alumno" id="txtid_alumno" value="<?= htmlspecialchars($DatosAlumnos['id_alumno']) ?>" readonly>
    </div>
    <div class="form-group">
      <label for="txtapaterno">apellido paterno*</label>
      <input class="input-field" type="text" name="txtapaterno" id="txtapaterno" value="<?= htmlspecialchars($DatosAlumnos['apaterno']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtamaterno">apellido materno*</label>
      <input class="input-field" type="text" name="txtamaterno" id="txtamaterno" value="<?= htmlspecialchars($DatosAlumnos['amaterno']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtnombres">nombres*</label>
      <input class="input-field" type="text" name="txtnombres" id="txtnombres" value="<?= htmlspecialchars($DatosAlumnos['nombres']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtedad">edad*</label>
      <input class="input-field" type="number" name="txtedad" id="txtedad" value="<?= htmlspecialchars($DatosAlumnos['edad']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtgrupo">grupo*</label>
      <input class="input-field" type="text" name="txtgrupo" id="txtgrupo" value="<?= htmlspecialchars($DatosAlumnos['grupo']) ?>" required>
    </div>
    <div class="form-group">
      <label for="txtaltura">altura*</label>
      <input class="input-field" type="text" name="txtaltura" id="txtaltura" value="<?= htmlspecialchars($DatosAlumnos['altura']) ?>" required>
    </div>
    <div class="form-actions">
      <a href="index.php?accion=inicio" class="btn-cancelar">Cancelar</a>
      <button type="submit" name="btnmodificarEjemplo" id="btnmodificarEjemplo" class="btn-modificar">Modificar</button>
    </div>
  </form>
</div>
