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
?>
<section id="resenas" class="reviews-section">
  <div class="reviews-header">
    <h2>Reseñas de Nuestros Clientes</h2>
    <div class="reviews-header-actions">
      <button type="button" id="reviewsAutoBtn" class="reviews-auto-btn is-active" aria-pressed="true">
        Pausar movimiento automático
      </button>
      <button type="button" id="openAddReviewModalBtn" class="reviews-add-btn">
        + Agregar Reseña
      </button>
      <a href="index.php?accion=verResenas" class="reviews-all-link">
        Ver tabla (<?= count($preparedReviews) ?>)
      </a>
    </div>
  </div>

  <div id="reviewsGrid" class="reviews-grid"></div>

  <div class="reviews-controls">
    <div class="reviews-nav-group">
      <button type="button" id="reviewsPrevBtn" class="reviews-nav-btn" aria-label="Reseña anterior">&#10094;</button>
      <button type="button" id="reviewsNextBtn" class="reviews-nav-btn" aria-label="Siguiente reseña">&#10095;</button>
      <span id="reviewsCounter" class="reviews-counter">1 / <?= count($preparedReviews) ?></span>
    </div>
    <span id="reviewsAutoLabel" class="reviews-counter">Movimiento automático: Activo</span>
  </div>
</section>

<!-- Modal para Agregar Reseña -->
<div id="addReviewModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-label="Agregar nueva reseña" onclick="if(event.target===this)this.classList.remove('open')">
  <div class="modal-card">
    <div class="modal-header">
      <h3>Agregar Reseña</h3>
      <button type="button" class="modal-close" id="closeAddReviewModalBtn" aria-label="Cerrar">&times;</button>
    </div>
    <form class="form-card" style="border:none; border-radius:0;" action="index.php?accion=InsertarResena" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="redirect" value="inicio">
      <div class="form-group">
        <label for="revAuthor">Tu nombre*</label>
        <input class="input-field" type="text" id="revAuthor" name="author" placeholder="Ej. Laura Hernández" required>
      </div>
      <div class="form-group">
        <label for="revRole">Tipo de cliente o empresa</label>
        <input class="input-field" type="text" id="revRole" name="role" placeholder="Ej. Cliente residencial / Empresa">
      </div>
      <div class="form-group">
        <label>Calificación*</label>
        <input type="hidden" id="revRatingInput" name="rating" value="5">
        <div class="star-picker" id="starPickerCarousel">
          <button type="button" class="star-pick-btn active" data-val="1">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="2">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="3">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="4">&#9733;</button>
          <button type="button" class="star-pick-btn active" data-val="5">&#9733;</button>
        </div>
      </div>
      <div class="form-group">
        <label for="revProofPreset">Imagen del servicio (opcional)</label>
        <select class="input-field" id="revProofPreset" name="proofImage">
          <option value="reseñas/resena1_50f5e8a0_50f5e8a0.jpg">Limpieza Residencial (Cocina y Hogar)</option>
          <option value="reseñas/resena2_d97c5605_d97c5605.jpg">Limpieza General de Casa</option>
          <option value="reseñas/resena3_223369d3_223369d3.jpg">Mantenimiento de Oficinas</option>
          <option value="reseñas/resena4_691ed28a_691ed28a.jpg">Despacho y Áreas de Trabajo</option>
          <option value="reseñas/resena5_ea6340a5_ea6340a5.jpg">Lavado de Tapicería y Salas</option>
          <option value="reseñas/resena6_b3e94b96_b3e94b96.jpg">Lavado de Colchones y Alfombras</option>
        </select>
      </div>
      <div class="form-group">
        <label for="revProofUpload">O subir foto propia (JPG/PNG)</label>
        <input class="input-field" type="file" id="revProofUpload" name="proofUpload" accept=".jpg,.jpeg,.png,.webp">
      </div>
      <div class="form-group">
        <label for="revComment">Tu reseña*</label>
        <textarea class="input-field" id="revComment" name="comment" rows="3" placeholder="Cuéntanos cómo fue tu experiencia con Alta Hygienia..." required></textarea>
      </div>
      <div class="form-actions">
        <button type="button" class="btn-cancelar" id="cancelAddReviewBtn">Cancelar</button>
        <button type="submit" class="btn-modificar">Publicar Reseña</button>
      </div>
    </form>
  </div>
</div>

<!-- Lightbox de prueba -->
<div id="reviewLightbox" class="reviews-lightbox" role="dialog" aria-modal="true" aria-label="Prueba de reseña">
  <div class="reviews-lightbox-card">
    <div class="reviews-lightbox-head">
      <div class="reviews-lightbox-author">
        <img id="lightboxAvatar" src="" alt="" class="reviews-lightbox-avatar" style="display:none;">
        <div id="lightboxInitials" class="review-avatar-initials">AH</div>
        <div>
          <p id="lightboxTitle" class="reviews-lightbox-title"></p>
          <p id="lightboxSub" class="reviews-lightbox-sub"></p>
        </div>
      </div>
      <button type="button" id="lightboxCloseBtn" class="reviews-lightbox-close" aria-label="Cerrar vista previa">&times;</button>
    </div>
    <div class="reviews-lightbox-img-wrap">
      <img id="lightboxProof" src="" alt="">
    </div>
    <div class="reviews-lightbox-body">
      <p id="lightboxComment"></p>
    </div>
  </div>
</div>

<script>
(function() {
  var reviews = <?= $reseniasJson ?>;
  if (!reviews || !reviews.length) return;

  var activeIndex = 0;
  var inspected = false;
  var autoEnabled = true;
  var autoTimer = null;

  var gridEl = document.getElementById('reviewsGrid');
  var counterEl = document.getElementById('reviewsCounter');
  var prevBtn = document.getElementById('reviewsPrevBtn');
  var nextBtn = document.getElementById('reviewsNextBtn');
  var autoBtn = document.getElementById('reviewsAutoBtn');
  var autoLabel = document.getElementById('reviewsAutoLabel');

  var addModal = document.getElementById('addReviewModal');
  var openAddBtn = document.getElementById('openAddReviewModalBtn');
  var closeAddBtn = document.getElementById('closeAddReviewModalBtn');
  var cancelAddBtn = document.getElementById('cancelAddReviewBtn');
  var ratingInput = document.getElementById('revRatingInput');
  var starButtons = document.querySelectorAll('#starPickerCarousel .star-pick-btn');

  var lightbox = document.getElementById('reviewLightbox');
  var lbAvatar = document.getElementById('lightboxAvatar');
  var lbInitials = document.getElementById('lightboxInitials');
  var lbTitle = document.getElementById('lightboxTitle');
  var lbSub = document.getElementById('lightboxSub');
  var lbProof = document.getElementById('lightboxProof');
  var lbComment = document.getElementById('lightboxComment');
  var lbClose = document.getElementById('lightboxCloseBtn');

  function esc(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function getInitials(name) {
    var parts = String(name || 'AH').trim().split(/\s+/);
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return (parts[0][0] + parts[1][0]).toUpperCase();
  }

  function ratingLabel(r) {
    if (r === 5) return 'Excelente';
    if (r === 4) return 'Muy bueno';
    if (r === 3) return 'Regular';
    return 'Crítica';
  }

  function accentColor(r) {
    if (r >= 4) return '#4094FF';
    if (r === 3) return '#949EAA';
    return '#FF341E';
  }

  function starsHtml(r) {
    var color = accentColor(r);
    var out = '<div class="review-stars" aria-label="' + r + ' de 5 estrellas">';
    for (var i = 1; i <= 5; i++) {
      var filled = i <= r;
      out += '<span style="color:' + (filled ? color : '#949EAA') + '; opacity:' + (filled ? '1' : '0.4') + ';">' + (filled ? '&#9733;' : '&#9734;') + '</span>';
    }
    out += '</div>';
    return out;
  }

  function openLightbox(review) {
    inspected = true;
    if (review.avatarExists && review.avatar) {
      lbAvatar.src = review.avatar;
      lbAvatar.alt = review.author;
      lbAvatar.style.display = 'block';
      lbInitials.style.display = 'none';
    } else {
      lbAvatar.style.display = 'none';
      lbInitials.textContent = getInitials(review.author);
      lbInitials.style.display = 'flex';
    }
    lbTitle.textContent = review.author + ' · ' + review.rating + '/5 estrellas';
    lbSub.textContent = 'Reseña #' + String(review.id).padStart(2, '0');
    if (review.proofExists && review.proofImage) {
      lbProof.src = review.proofImage;
      lbProof.style.display = 'block';
    } else {
      lbProof.style.display = 'none';
    }
    lbComment.textContent = '“' + review.comment + '”';
    lightbox.classList.add('open');
  }

  function closeLightbox() {
    inspected = false;
    lightbox.classList.remove('open');
  }

  function renderCarousel() {
    var count = Math.min(3, reviews.length);
    var html = '';
    for (var i = 0; i < count; i++) {
      var idx = (activeIndex + i) % reviews.length;
      var rev = reviews[idx];
      var color = accentColor(rev.rating);
      var tagColor = rev.rating <= 2 ? '#FF341E' : '#0E1F39';
      var numStr = String(rev.id).padStart(2, '0');
      html += '<article class="review-card">';
      html += '  <div>';
      html += '    <button type="button" class="review-proof-btn" data-review-idx="' + idx + '" aria-label="Ampliar reseña de ' + esc(rev.author) + '">';
      if (rev.proofExists && rev.proofImage) {
        html += '      <img src="' + esc(rev.proofImage) + '" alt="Prueba de servicio - ' + esc(rev.author) + '" class="review-proof-img">';
      } else {
        html += '      <div class="review-proof-fallback"><strong>Alta Hygienia</strong><span>Servicio calificado ' + rev.rating + '/5</span></div>';
      }
      html += '    </button>';
      html += '    <div class="review-card-body">';
      html += '      <div class="review-meta-row">';
      html +=          starsHtml(rev.rating);
      html += '        <span class="review-tag" style="color:' + tagColor + ';">#' + numStr + ' &middot; ' + rev.rating + '/5 &middot; ' + ratingLabel(rev.rating) + '</span>';
      html += '      </div>';
      html += '      <p class="review-comment">&ldquo;' + esc(rev.comment) + '&rdquo;</p>';
      html += '    </div>';
      html += '  </div>';
      html += '  <div class="review-card-footer">';
      html += '    <div class="review-author-wrap">';
      if (rev.avatarExists && rev.avatar) {
        html += '      <img src="' + esc(rev.avatar) + '" alt="' + esc(rev.author) + '" class="review-avatar">';
      } else {
        html += '      <div class="review-avatar-initials">' + esc(getInitials(rev.author)) + '</div>';
      }
      html += '      <div style="min-width:0;">';
      html += '        <p class="review-author">' + esc(rev.author) + '</p>';
      html += '        <p class="review-role">' + esc(rev.role) + '</p>';
      html += '      </div>';
      html += '    </div>';
      html += '    <span class="review-dot" style="background-color:' + color + ';" aria-hidden="true"></span>';
      html += '  </div>';
      html += '</article>';
    }
    gridEl.innerHTML = html;
    counterEl.textContent = (activeIndex + 1) + ' / ' + reviews.length;

    var btns = gridEl.querySelectorAll('.review-proof-btn');
    for (var j = 0; j < btns.length; j++) {
      btns[j].addEventListener('click', function() {
        var rIdx = parseInt(this.getAttribute('data-review-idx'), 10);
        openLightbox(reviews[rIdx]);
      });
    }
  }

  function updateAutoPlayState() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
    if (autoEnabled && reviews.length > 1) {
      autoBtn.textContent = 'Pausar movimiento automático';
      autoBtn.classList.add('is-active');
      autoBtn.setAttribute('aria-pressed', 'true');
      autoLabel.textContent = 'Movimiento automático: Activo';
      autoTimer = setInterval(function() {
        if (!inspected && !addModal.classList.contains('open')) {
          activeIndex = (activeIndex + 1) % reviews.length;
          renderCarousel();
        }
      }, 3600);
    } else {
      autoBtn.textContent = 'Activar movimiento automático';
      autoBtn.classList.remove('is-active');
      autoBtn.setAttribute('aria-pressed', 'false');
      autoLabel.textContent = 'Movimiento automático: Pausado';
    }
  }

  autoBtn.addEventListener('click', function() {
    autoEnabled = !autoEnabled;
    updateAutoPlayState();
  });

  prevBtn.addEventListener('click', function() {
    activeIndex = (activeIndex - 1 + reviews.length) % reviews.length;
    renderCarousel();
  });

  nextBtn.addEventListener('click', function() {
    activeIndex = (activeIndex + 1) % reviews.length;
    renderCarousel();
  });

  openAddBtn.addEventListener('click', function() {
    addModal.classList.add('open');
  });
  closeAddBtn.addEventListener('click', function() {
    addModal.classList.remove('open');
  });
  cancelAddBtn.addEventListener('click', function() {
    addModal.classList.remove('open');
  });

  for (var s = 0; s < starButtons.length; s++) {
    starButtons[s].addEventListener('click', function() {
      var val = parseInt(this.getAttribute('data-val'), 10);
      ratingInput.value = val;
      for (var k = 0; k < starButtons.length; k++) {
        var bVal = parseInt(starButtons[k].getAttribute('data-val'), 10);
        if (bVal <= val) {
          starButtons[k].classList.add('active');
        } else {
          starButtons[k].classList.remove('active');
        }
      }
    });
  }

  lbClose.addEventListener('click', closeLightbox);
  lightbox.addEventListener('click', function(e) {
    if (e.target === lightbox) closeLightbox();
  });

  renderCarousel();

  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reducedMotion) {
    autoEnabled = false;
  }
  updateAutoPlayState();
})();
</script>
