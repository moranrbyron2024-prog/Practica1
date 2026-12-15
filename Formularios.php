
<?php
$seleccionados = isset($_GET['tipos']) ? $_GET['tipos'] : [];

if (!is_array($seleccionados)) {
    $seleccionados = [];
}

$tiposPermitidos = [
    'alumno',
    'cliente',
    'empleado',
    'producto',
    'proveedor'
];

$seleccionados = array_values(array_intersect(
    $seleccionados,
    $tiposPermitidos
));

$nombresTipos = [
    'alumno' => 'alumno',
    'cliente' => 'cliente',
    'empleado' => 'empleado',
    'producto' => 'producto',
    'proveedor' => 'proveedor'
];
?>

<h2>Formularios de registro</h2>

<!-- Selección de formularios -->
<form action="index.php" method="GET">

    <input type="hidden" name="accion" value="Formularios">

    <label>Selecciona uno o varios formularios:</label>

    <select name="tipos[]" multiple size="5">
        <option value="alumno"
            <?= in_array('alumno', $seleccionados) ? 'selected' : '' ?>>
            Alumno
        </option>

        <option value="cliente"
            <?= in_array('cliente', $seleccionados) ? 'selected' : '' ?>>
            Cliente
        </option>

        <option value="empleado"
            <?= in_array('empleado', $seleccionados) ? 'selected' : '' ?>>
            Empleado
        </option>

        <option value="producto"
            <?= in_array('producto', $seleccionados) ? 'selected' : '' ?>>
            Producto
        </option>

        <option value="proveedor"
            <?= in_array('proveedor', $seleccionados) ? 'selected' : '' ?>>
            Proveedor
        </option>
    </select>

    <br><br>

    <button type="submit">Mostrar formulario</button>

</form>

<hr>

<?php if (count($seleccionados) > 0) { ?>

<!-- FORMULARIO GENERAL -->
<form action="index.php?accion=InsertarFormulario"
      method="POST"
      enctype="multipart/form-data">

    <?php foreach ($seleccionados as $tipo) { ?>

        <input type="hidden" name="tipos[]"
               value="<?= $tipo ?>">

        <?php if ($tipo == 'alumno') { ?>

            <h3>Registrar alumno</h3>

            <label>Apellido paterno</label>
            <input type="text" name="datos[alumno][txtapaterno]" required>

            <label>Apellido materno</label>
            <input type="text" name="datos[alumno][$txtamaterno]" required>

            <label>Nombres</label>
            <input type="text" name="datos[alumno][$txtnombres]" required>

            <label>Edad</label>
            <input type="number" name="datos[alumno][$txtedad]" required>

            <label>Grupo</label>
            <input type="text" name="datos[alumno][$txtgrupo]" required>

            <label>Altura</label>
            <input type="text" name="datos[alumno][$txtaltura]" required>

        <?php } elseif ($tipo == 'cliente') { ?>

            <h3>Registrar cliente</h3>

            <label>Nombre</label>
            <input type="text" name="datos[cliente][txtnombre]" required>

            <label>Apellidos</label>
            <input type="text" name="datos[cliente][txtapellidos]" required>

            <label>Teléfono</label>
            <input type="text" name="datos[cliente][txttelefono]" required>

            <label>Correo</label>
            <input type="email" name="datos[cliente][txtcorreo]" required>

        <?php } elseif ($tipo == 'empleado') { ?>

            <h3>Registrar empleado</h3>

            <label>Apellidos</label>
            <input type="text" name="datos[empleado][txtapellidos]" required>

            <label>Nombres</label>
            <input type="text" name="datos[empleado][txtnombres]" required>

            <label>Edad</label>
            <input type="number" name="datos[empleado][txtedad]" required>

            <label>Correo</label>
            <input type="email" name="datos[empleado][txtcorreo]" required>

        <?php } elseif ($tipo == 'producto') { ?>

            <h3>Registrar producto</h3>

            <label>Nombre</label>
            <input type="text" name="datos[producto][txtnombre]" required>

            <label>Imagen</label>
            <input type="file" name="imagenArchivo[producto]"
                   accept="image/*">

            <input type="text" name="datos[producto][txtimagen]"
                   placeholder="Nombre del archivo">

            <label>Tipo</label>
            <input type="text" name="datos[producto][txttipo]" required>

            <label>Precio</label>
            <input type="number" step="0.01"
                   name="datos[producto][txtprecio]" required>

            <label>Stock</label>
            <input type="number" name="datos[producto][txtstock]" required>

        <?php } elseif ($tipo == 'proveedor') { ?>

            <h3>Registrar proveedor</h3>

            <label>Nombre</label>
            <input type="text" name="datos[proveedor][txtnombre]" required>

            <label>Dirección</label>
            <input type="text" name="datos[proveedor][txtdireccion]" required>

            <label>Teléfono</label>
            <input type="text" name="datos[proveedor][txttelefono]" required>

            <label>Correo</label>
            <input type="email" name="datos[proveedor][txtcorreo]" required>

        <?php } ?>

        <hr>

    <?php } ?>

    <!-- ÚNICO BOTÓN PARA TODOS LOS FORMULARIOS -->
    <button type="submit">
        <?php if (count($seleccionados) == 1) { ?>
            Agregar <?= $nombresTipos[$seleccionados[0]] ?>
        <?php } else { ?>
            Agregarlos
        <?php } ?>
    </button>

</form>

<?php } ?>
