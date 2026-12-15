<?php
include_once(__DIR__ . '/semilla_resenias.php');

$RESENIAS = array();
$conexionRes = @new mysqli('localhost', 'root', '', 'empresa');

if ($conexionRes && !$conexionRes->connect_error) {
    mysqli_set_charset($conexionRes, 'utf8mb4');
    $sqlRes = "SELECT id, author, role, rating, avatar, proofImage, comment FROM resenas ORDER BY id DESC";
    $resQuery = @mysqli_query($conexionRes, $sqlRes);
    if ($resQuery && mysqli_num_rows($resQuery) > 0) {
        while ($row = mysqli_fetch_assoc($resQuery)) {
            $RESENIAS[] = array(
                'id' => (int)$row['id'],
                'author' => $row['author'],
                'role' => $row['role'],
                'rating' => (int)$row['rating'],
                'avatar' => $row['avatar'],
                'proofImage' => $row['proofImage'],
                'comment' => $row['comment']
            );
        }
    }
}

if (count($RESENIAS) === 0 && isset($SEMILLA_RESENIAS)) {
    $RESENIAS = $SEMILLA_RESENIAS;
}
