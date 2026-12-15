<?php
include_once(__DIR__ . '/datos_resenias.php');

$rootDir = dirname(__DIR__);
$preparedReviews = array();
foreach ($RESENIAS as $r) {
    $avatarPath = isset($r['avatar']) ? $r['avatar'] : '';
    $proofPath = isset($r['proofImage']) ? $r['proofImage'] : '';
    $r['avatarExists'] = ($avatarPath !== '' && file_exists($rootDir . '/' . $avatarPath));
    $r['proofExists'] = ($proofPath !== '' && file_exists($rootDir . '/' . $proofPath));
    $preparedReviews[] = $r;
}

$reseniasJson = json_encode($preparedReviews, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

function reviewAccentPhp($rating) {
  if ($rating >= 4) return '#4094FF';
  if ($rating === 3) return '#949EAA';
  return '#FF341E';
}

function reviewLabelPhp($rating) {
  if ($rating === 5) return 'Excelente';
  if ($rating === 4) return 'Muy bueno';
  if ($rating === 3) return 'Regular';
  return 'Crítica';
}
?>
<section>
  <div class="practica-nav">
    <a href="index.php?accion=inicio" class="back-link" style="margin-top:0;">&larr; Volver al Inicio</a>
    <button type="button" id="openFullAddReviewBtn" class="btn-modificar">+ Agregar Reseña</button>
  </div>

  <div class="table-header-bar">
    <h2 class="section-title">Tabla de Reseñas de Clientes</h2>
    <span style="font-family:monospace; font-size:14px; color:#475569;"><?= count($preparedReviews) ?> reseñas</span>
  </div>

  <div class="table-scroll">
    <table class="data-table">
      <thead>
        <tr>
          <th>id</th>
          <th>foto</th>
          <th>cliente</th>
          <th>calificacion</th>
          <th>comentario</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($preparedReviews) === 0) { ?>
        <tr>
          <td colspan="5" style="text-align:center; color:#64748b; padding:28px;">
            No hay reseñas registradas.
          </td>
        </tr>
        <?php } else { foreach ($preparedReviews as $idx => $rev) {
          $accent = reviewAccentPhp($rev['rating']);
          $label = reviewLabelPhp($rev['rating']);
        ?>
        <tr>
          <td style="font-family:monospace; font-weight:700;">#<?= str_pad((string)$rev['id'], 2, '0', STR_PAD_LEFT) ?></td>
          <td>
            <button type="button" data-full-idx="<?= $idx ?>" style="padding:0; border:1px solid #cbd5e1; border-radius:6px; overflow:hidden; background:#f1f5f9; width:80px; height:56px; display:block; cursor:pointer;" aria-label="Ampliar foto de <?= htmlspecialchars($rev['author']) ?>">
              <?php if ($rev['proofExists']) { ?>
                <img src="<?= htmlspecialchars($rev['proofImage']) ?>" alt="Foto reseña - <?= htmlspecialchars($rev['author']) ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
              <?php } else { ?>
                <span style="display:flex; align-items:center; justify-content:center; width:100%; height:100%; background:#0E1F39; color:#4EE5ED; font-size:11px; font-weight:700;">Sin foto</span>
              <?php } ?>
            </button>
          </td>
          <td>
            <div class="review-author-wrap">
              <?php if ($rev['avatarExists']) { ?>
                <img src="<?= htmlspecialchars($rev['avatar']) ?>" alt="<?= htmlspecialchars($rev['author']) ?>" class="review-avatar">
              <?php } else { ?>
                <div class="review-avatar-initials" style="width:36px; height:36px; font-size:11px;"><?= htmlspecialchars(strtoupper(mb_substr(trim($rev['author']), 0, 2))) ?></div>
              <?php } ?>
              <div>
                <strong><?= htmlspecialchars($rev['author']) ?></strong><br>
                <span style="font-size:12px; color:#64748b;"><?= htmlspecialchars($rev['role']) ?></span>
              </div>
            </div>
          </td>
          <td style="white-space:nowrap;">
            <div class="review-stars" style="margin-bottom:4px;">
              <?php for ($s = 1; $s <= 5; $s++) {
                $filled = $s <= $rev['rating'];
              ?>
                <span style="color:<?= $filled ? $accent : '#949EAA' ?>; opacity:<?= $filled ? '1' : '0.4' ?>;"><?= $filled ? '&#9733;' : '&#9734;' ?></span>
              <?php } ?>
            </div>
            <span style="font-family:monospace; font-size:12px; font-weight:700;"><?= $rev['rating'] ?>/5 &middot; <?= $label ?></span>
          </td>
          <td style="max-width:420px; line-height:1.5;">
            &ldquo;<?= htmlspecialchars($rev['comment']) ?>&rdquo;
          </td>
        </tr>
        <?php } } ?>
      </tbody>
    </table>
  </div>
</section>

<!-- Modal para Agregar Reseña -->
<div id="fullAddReviewModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-label="Agregar nueva reseña" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal-card">
    <div class="modal-header">
      <h3>Agregar Reseña</h3>
      <button type="button" class="modal-close" id="closeFullAddReviewBtn" aria-label="Cerrar">&times;</button>
    </div>
    <form class="form-card" style="border:none; border-radius:0;" action="index.php?accion=InsertarResena" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="redirect" value="verResenas">
      <div class="form-group">
        <label for="fullRevAuthor">Tu nombre*</label>
        <input class="input-field" type="text" id="fullRevAuthor" name="author" placeholder="Ej. Laura Hernández" required>
      </div>
      <div class="form-group">
        <label for="fullRevRole">Tipo de cliente o empresa</label>
        <input class="input-field" type="text" id="fullRevRole" name="role" placeholder="Ej. Cliente residencial / Empresa">
      </div>
      <div class="form-group">
        <label>Calificación*</label>
        <input type="hidden" id="fullRevRatingInput" name="rating" value="5">
        <div class="star-picker" id="starPickerFull">
          <button type="button" class="star-pick-btn active" data-val="1">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="2">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="3">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="4">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="5">&#9733;</button>
        </div>
      </div>
      <div class="form-group">
        <label for="fullRevProofPreset">Imagen del servicio (opcional)</label>
        <select class="input-field" id="fullRevProofPreset" name="proofImage">
          <option value="reseñas/resena1_50f5e8a0_50f5e8a0.jpg">Limpieza Residencial (Cocina y Hogar)</option>
          <option value="reseñas/resena2_d97c5605_d97c5605.jpg">Limpieza General de Casa</option>
          <option value="reseñas/resena3_223369d3_223369d3.jpg">Mantenimiento de Oficinas</option>
          <option value="reseñas/resena4_691ed28a_691ed28a.jpg">Despacho y Áreas de Trabajo</option>
          <option value="reseñas/resena5_ea6340a5_ea6340a5.jpg">Lavado de Tapicería y Salas</option>
          <option value="reseñas/resena6_b3e94b96_b3e94b96.jpg">Lavado de Colchones y Alfombras</option>
        </select>
      </div>
      <div class="form-group">
        <label for="fullRevProofUpload">O subir foto propia (JPG/PNG)</label>
        <input class="input-field" type="file" id="fullRevProofUpload" name="proofUpload" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <div class="form-group">
        <label for="fullRevComment">Tu reseña*</label>
        <textarea class="input-field" id="fullRevComment" name="comment" rows="3" placeholder="Cuéntanos tu experiencia..." required></textarea>
      </div>
      <div class="form-actions">
        <button type="button" class="btn-cancelar" id="cancelFullAddReviewBtn">Cancelar</button>
        <button type="submit" class="btn-modificar">Publicar Reseña</button>
      </div>
    </form>
  </div>
</div>

<div id="reviewFullLightbox" class="reviews-lightbox" role="dialog" aria-modal="true" aria-label="Prueba de reseña">
  <div class="reviews-lightbox-card">
    <div class="reviews-lightbox-head">
      <div class="reviews-lightbox-author">
        <img id="fullLbAvatar" src="" alt="" class="reviews-lightbox-avatar" style="display:none;">
        <div>
          <p id="fullLbTitle" class="reviews-lightbox-title"></p>
          <p id="fullLbSub" class="reviews-lightbox-sub"></p>
        </div>
      </div>
      <button type="button" id="fullLbClose" class="reviews-lightbox-close" aria-label="Cerrar vista previa">&times;</button>
    </div>
    <div class="reviews-lightbox-img-wrap">
      <img id="fullLbProof" src="" alt="">
    </div>
    <div class="reviews-lightbox-body">
      <p id="fullLbComment"></p>
    </div>
  </div>
</div>

<script>
(function() {
  var reviews = <?= $reseniasJson ?>;
  var lightbox = document.getElementById('reviewFullLightbox');
  var lbAvatar = document.getElementById('fullLbAvatar');
  var lbTitle = document.getElementById('fullLbTitle');
  var lbSub = document.getElementById('fullLbSub');
  var lbProof = document.getElementById('fullLbProof');
  var lbComment = document.getElementById('fullLbComment');
  var lbClose = document.getElementById('fullLbClose');

  var addModal = document.getElementById('fullAddReviewModal');
  var openAddBtn = document.getElementById('openFullAddReviewBtn');
  var closeAddBtn = document.getElementById('closeFullAddReviewBtn');
  var cancelAddBtn = document.getElementById('cancelFullAddReviewBtn');
  var ratingInput = document.getElementById('fullRevRatingInput');
  var starButtons = document.querySelectorAll('#starPickerFull .star-pick-btn');

  openAddBtn.addEventListener('click', function() { addModal.classList.add('open'); });
  closeAddBtn.addEventListener('click', function() { addModal.classList.remove('open'); });
  cancelAddBtn.addEventListener('click', function() { addModal.classList.remove('open'); });

  for (var s = 0; s < starButtons.length; s++) {
    starButtons[s].addEventListener('click', function() {
      var val = parseInt(this.getAttribute('data-val'), 10);
      ratingInput.value = val;
      for (var k = 0; k < starButtons.length; k++) {
        var bVal = parseInt(starButtons[k].getAttribute('data-val'), 10);
        if (bVal <= val) starButtons[k].classList.add('active');
        else starButtons[k].classList.remove('active');
      }
    });
  }

  var btns = document.querySelectorAll('[data-full-idx]');
  for (var i = 0; i < btns.length; i++) {
    btns[i].addEventListener('click', function() {
      var rev = reviews[parseInt(this.getAttribute('data-full-idx'), 10)];
      if (!rev) return;
      if (rev.avatarExists && rev.avatar) {
        lbAvatar.src = rev.avatar;
        lbAvatar.alt = rev.author;
        lbAvatar.style.display = 'block';
      } else {
        lbAvatar.style.display = 'none';
      }
      lbTitle.textContent = rev.author + ' · ' + rev.rating + '/5 estrellas';
      lbSub.textContent = 'Reseña #' + String(rev.id).padStart(2, '0');
      if (rev.proofExists && rev.proofImage) {
        lbProof.src = rev.proofImage;
        lbProof.style.display = 'block';
      } else {
        lbProof.style.display = 'none';
      }
      lbComment.textContent = '“' + rev.comment + '”';
      lightbox.classList.add('open');
    });
  }

  lbClose.addEventListener('click', function() {
    lightbox.classList.remove('open');
  });
  lightbox.addEventListener('click', function(e) {
    if (e.target === lightbox) lightbox.classList.remove('open');
  });
})();
</script>
