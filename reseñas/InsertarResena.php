<?php
$author = isset($_POST['author']) ? trim($_POST['author']) : '';
$role = isset($_POST['role']) ? trim($_POST['role']) : 'Cliente verificado';
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 5;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
$proofImage = isset($_POST['proofImage']) ? trim($_POST['proofImage']) : 'reseñas/resena1_50f5e8a0_50f5e8a0.jpg';
$redirectTarget = isset($_POST['redirect']) && $_POST['redirect'] === 'verResenas'
    ? 'index.php?accion=verResenas'
    : 'index.php?accion=inicio#resenas';

if ($rating < 1 || $rating > 5) {
    $rating = 5;
}
if ($role === '') {
    $role = 'Cliente verificado';
}

// Manejo opcional de subida de imagen local
if (isset($_FILES['proofUpload']) && isset($_FILES['proofUpload']['error']) && $_FILES['proofUpload']['error'] === UPLOAD_ERR_OK) {
    $allowedExt = array('jpg', 'jpeg', 'png', 'webp');
    $origName = $_FILES['proofUpload']['name'];
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (in_array($ext, $allowedExt, true)) {
        $destDir = __DIR__;
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0775, true);
        }
        $safeFile = 'resena_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destPath = $destDir . '/' . $safeFile;
        if (@move_uploaded_file($_FILES['proofUpload']['tmp_name'], $destPath)) {
            $proofImage = 'reseñas/' . $safeFile;
        }
    }
}

$avatar = '';
$guardado = false;
$errorMsg = '';

if ($author === '' || $comment === '') {
    $errorMsg = 'Por favor completa tu nombre y tu comentario.';
} else {
    $conexion = @new mysqli('localhost', 'root', '', 'empresa');
    if ($conexion && !$conexion->connect_error) {
        mysqli_set_charset($conexion, 'utf8mb4');
        $stmt = $conexion->prepare("INSERT INTO resenas (author, role, rating, avatar, proofImage, comment) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param('ssisss', $author, $role, $rating, $avatar, $proofImage, $comment);
            if ($stmt->execute()) {
                $guardado = true;
            } else {
                $errorMsg = $stmt->error;
            }
            $stmt->close();
        } else {
            $errorMsg = $conexion->error;
        }
    } else {
        $errorMsg = 'No se pudo conectar a la base de datos MySQL.';
    }
}
?>
<div class="form-wrap">
<?php if ($guardado) { ?>
  <div class="alert-success">
    <h2 class="section-title" style="font-size:24px; color:#065f46; margin-bottom:8px;">Reseña publicada correctamente</h2>
    <p style="margin:0;">Gracias, <strong><?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8') ?></strong>. Tu reseña de <?= (int)$rating ?>/5 estrellas ya está visible en la sección de reseñas.</p>
  </div>
  <div style="display:flex; flex-wrap:wrap; gap:12px;">
    <a class="btn-modificar" href="index.php?accion=inicio#resenas">Ver en Carrusel de Reseñas</a>
    <a class="btn-cancelar" href="index.php?accion=verResenas">Ver todas las reseñas</a>
  </div>
<?php } else { ?>
  <div class="alert-delete">
    <h2 class="section-title" style="font-size:24px; margin-bottom:8px;">No se pudo guardar la reseña</h2>
    <p style="margin:0;"><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></p>
  </div>
  <a class="btn-cancelar" href="<?= htmlspecialchars($redirectTarget, ENT_QUOTES, 'UTF-8') ?>">Volver a Reseñas</a>
<?php } ?>
</div>
