<?php
$conexion = new mysqli('localhost', 'root', '', 'empresa');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}
$conexion->set_charset('utf8mb4');

$txtnombre = trim($_POST['txtnombre'] ?? '');
$txtimagen = trim($_POST['txtimagen'] ?? '');
$txttipo = trim($_POST['txttipo'] ?? '');
$txtprecio = trim($_POST['txtprecio'] ?? '');
$txtstock = trim($_POST['txtstock'] ?? '');

// Este archivo está dentro de la carpeta Practica_4/Producto.
$carpetaImagenes = __DIR__;
$imagenFinal = $txtimagen;

// Si se seleccionó o arrastró un archivo, se utiliza ese archivo.
if (isset($_FILES['imagenArchivo']) &&
    $_FILES['imagenArchivo']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['imagenArchivo']['error'] !== UPLOAD_ERR_OK) {
        die('No se pudo recibir la imagen. Intenta seleccionarla nuevamente.');
    }

    // Límite de 5 MB.
    if ($_FILES['imagenArchivo']['size'] > 5 * 1024 * 1024) {
        die('La imagen no debe superar los 5 MB.');
    }

    // Comprobar que realmente sea un tipo de imagen permitido.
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
        die('No se pudo guardar la imagen en la carpeta Producto.');
    }
} else {
    // Si no se subió un archivo, se permite escribir el nombre manualmente.
    $imagenFinal = basename($imagenFinal);

    if ($imagenFinal === '' ||
        !is_file($carpetaImagenes . DIRECTORY_SEPARATOR . $imagenFinal)) {
        die('Selecciona una imagen o escribe el nombre de un archivo que ya exista en la carpeta Producto.');
    }
}

$query = "INSERT INTO productos (nombre, imagen, tipo, precio, stock) VALUES (?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($query);
$stmt->bind_param("sssss", $txtnombre, $imagenFinal, $txttipo, $txtprecio, $txtstock);

if ($stmt->execute()) {
    echo '<h2>Producto registrado</h2>';
    
} else {
    echo 'Error al registrar el producto: ' . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
