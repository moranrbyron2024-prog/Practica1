<?php
// Código para actualizar la información de un producto.

$conexion = new mysqli('localhost', 'root', '', 'empresa');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}
$conexion->set_charset('utf8mb4');

$txtcodproducto = $_POST['txtcodproducto'] ?? '';
$txtnombre = trim($_POST['txtnombre'] ?? '');
$txtimagen = trim($_POST['txtimagen'] ?? '');
$txttipo = trim($_POST['txttipo'] ?? '');
$txtprecio = trim($_POST['txtprecio'] ?? '');
$txtstock = trim($_POST['txtstock'] ?? '');

// Este archivo está dentro de la carpeta Practica_4/Producto.
$carpetaImagenes = __DIR__;
$imagenFinal = basename($txtimagen);

// Si se seleccionó o arrastró una imagen nueva, se guarda con un nombre único.
if (isset($_FILES['imagenArchivo']) &&
    $_FILES['imagenArchivo']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['imagenArchivo']['error'] !== UPLOAD_ERR_OK) {
        die('No se pudo recibir la imagen. Intenta seleccionarla nuevamente.');
    }

    if ($_FILES['imagenArchivo']['size'] > 5 * 1024 * 1024) {
        die('La imagen no debe superar los 5 MB.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $tipoMime = finfo_file($finfo, $_FILES['imagenArchivo']['tmp_name']);
    finfo_close($finfo);

    $extensionesPermitidas = array(
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp'
    );

    if (!isset($extensionesPermitidas[$tipoMime])) {
        die('Formato no permitido. Utiliza JPG, PNG, GIF o WEBP.');
    }

    $extension = $extensionesPermitidas[$tipoMime];
    $imagenFinal = 'producto_' . uniqid() . '.' . $extension;
    $destino = $carpetaImagenes . DIRECTORY_SEPARATOR . $imagenFinal;

    if (!move_uploaded_file($_FILES['imagenArchivo']['tmp_name'], $destino)) {
        die('No se pudo guardar la nueva imagen en la carpeta Producto.');
    }
} else {
    // Si no se subió otra imagen, se conserva la imagen indicada en el formulario.
    if ($imagenFinal === '' ||
        !is_file($carpetaImagenes . DIRECTORY_SEPARATOR . $imagenFinal)) {
        die('La imagen indicada no existe en la carpeta Producto.');
    }
}

$query = "UPDATE productos
          SET nombre = ?, imagen = ?, tipo = ?, precio = ?, stock = ?
          WHERE codproducto = ?";

$stmt = $conexion->prepare($query);
$stmt->bind_param(
    "ssssss",
    $txtnombre,
    $imagenFinal,
    $txttipo,
    $txtprecio,
    $txtstock,
    $txtcodproducto
);

if ($stmt->execute()) {
echo "<p>Los datos se modificaron correctamente.</p>";

echo '
<meta http-equiv="refresh" content="1;url=../index.php">
';

  
} else {
    echo 'Error al modificar el producto: ' . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
