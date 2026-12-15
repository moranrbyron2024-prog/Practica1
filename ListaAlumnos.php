<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');
$query = "SELECT id_alumno, apaterno, amaterno, nombres, edad, grupo, altura FROM alumnos";
$listaAlumno = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaAlumno[] = array(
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

$esVistaSola = isset($accion) && $accion === 'verListaAlumnos';
?>
<div>
  <div class="table-header-bar">
    <h3 class="section-title" style="font-size:24px;">Lista Alumnos</h3>
    <a class="btn-modificar" href="index.php?accion=formRegistrarEjemplo">+ Registrar Alumno</a>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>id_alumno</th>
          <th>apaterno</th>
          <th>amaterno</th>
          <th>nombres</th>
          <th style="text-align:right;">edad</th>
          <th>grupo</th>
          <th style="text-align:right;">altura</th>
          <th style="text-align:center;">Modificar</th>
          <th style="text-align:center;">Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($listaAlumno) === 0) { ?>
        <tr>
          <td colspan="9" style="text-align:center; color:#64748b; padding:28px;">
            No hay registros en la tabla alumnos.
            <a href="index.php?accion=formRegistrarEjemplo" style="font-weight:700; color:#0E1F39;">Registrar primer alumno</a>
          </td>
        </tr>
        <?php } else { foreach ($listaAlumno as $campos) { ?>
        <tr>
          <td style="font-family:monospace; font-weight:700;"><?= htmlspecialchars($campos['id_alumno']) ?></td>
          <td><?= htmlspecialchars($campos['apaterno']) ?></td>
          <td><?= htmlspecialchars($campos['amaterno']) ?></td>
          <td style="font-weight:700;"><?= htmlspecialchars($campos['nombres']) ?></td>
          <td style="font-family:monospace; text-align:right;"><?= htmlspecialchars($campos['edad']) ?></td>
          <td style="font-family:monospace;"><?= htmlspecialchars($campos['grupo']) ?></td>
          <td style="font-family:monospace; text-align:right;"><?= htmlspecialchars($campos['altura']) ?></td>
          <td style="text-align:center;"><a class="btn-modificar" href="index.php?accion=verFormModificarAlumno&id_alumno=<?= $campos['id_alumno'] ?>">Modificar</a></td>
          <td style="text-align:center;"><a class="btn-eliminar" href="index.php?accion=FormEliminarAlumno&id_alumno=<?= $campos['id_alumno'] ?>">Eliminar</a></td>
        </tr>
        <?php } } ?>
      </tbody>
    </table>
  </div>

  <?php if ($esVistaSola) { ?>
  <a href="index.php?accion=inicio" class="back-link">&larr; Volver al Inicio</a>
  <?php } ?>
</div>
