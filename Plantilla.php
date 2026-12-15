<!-- Hero Slideshow -->
<section class="hero-box">
  <div class="mySlides" style="display:block;">
    <img src="imagenes/chihuahua_1d92caaa_1d92caaa.jpg" alt="AguasCalientes">
    <div class="hero-overlay"></div>
    <div class="hero-caption">
      <div>
        <h3>AguasCalientes</h3>
        <p>Nuestro punto de origen nunca lo olvidaremos</p>
      </div>
      <div class="hero-dots">
        <button type="button" class="hero-btn active" onclick="showSlide(0)">AguasCalientes</button>
        <button type="button" class="hero-btn" onclick="showSlide(1)">Tamaulipas</button>
      </div>
    </div>
  </div>

  <div class="mySlides">
    <img src="imagenes/tamaulipas_d91ddbdf_d91ddbdf.jpg" alt="Tamaulipas">
    <div class="hero-overlay"></div>
    <div class="hero-caption">
      <div>
        <h3>Tamaulipas</h3>
        <p>El primer estado de expansion gracias a Garcia y asociados.</p>
      </div>
      <div class="hero-dots">
        <button type="button" class="hero-btn" onclick="showSlide(0)">AguasCalientes</button>
        <button type="button" class="hero-btn active" onclick="showSlide(1)">Tamaulipas</button>
      </div>
    </div>
  </div>
</section>

<!-- Tablas de la Base de Datos -->
<section id="tablas" class="section-block">
  <div class="section-head-line">
    <h2 class="section-title">Tablas de la Base de Datos: empresa</h2>
  </div>

  <div class="tablas-grid">
    <a href="index.php?accion=verListaEmpresa" class="tabla-card">
      <h3>Tabla Empresa</h3>
      <span>Abrir pagina de Empresa &rarr;</span>
    </a>
    <a href="index.php?accion=verListaImportadora" class="tabla-card">
      <h3>Tabla Importadora</h3>
      <span>Abrir pagina de Importadora &rarr;</span>
    </a>
    <a href="index.php?accion=verListaEncuesta" class="tabla-card">
      <h3>Tabla Encuestas</h3>
      <span>Abrir pagina de Encuestas &rarr;</span>
    </a>
    <a href="index.php?accion=verListaProductos" class="tabla-card">
      <h3>Tabla Productos</h3>
      <span>Abrir pagina de Productos &rarr;</span>
    </a>
  </div>
</section>

<!-- Practicas + Tabla Alumnos siempre visible -->
<section id="practicas" class="practicas-box">
  <div class="section-head-line" style="margin-bottom: 12px;">
    <h2 class="section-title">Practicas</h2>
  </div>

  <ul class="practicas-list">
    <li><a href="index.php?accion=verPractica1">Practica 1</a></li>
    <li><a href="index.php?accion=verPractica2">Practica 2</a></li>
    <li><a href="index.php?accion=verPractica3">Practica 3</a></li>
  </ul>

  <div class="practicas-divider">
    <?php include("ListaAlumnos.php"); ?>
  </div>
</section>

<!-- Fundadores -->
<section id="Sobre_nosotros" class="section-block">
  <div class="center-head">
    <h2 class="section-title">Fundadores</h2>
    <p class="italic-sub">Conoce nuestra historia!</p>
    <p class="justify-text">
      Nuestra compania fue fundada en AguasCalientes por nuestros 3 fundadores Jose Antonio Martinez,
      Lucia Caminos Arzen y Carlos Antonio Cota Juarez. Se conocieron en su anterior trabajo y los 3
      tenian el sueno de crear una compania para todo tipo de personas donde se pudiera encontrar cualquier
      necesidad de limpieza. Abrieron la primera sucursal de Alta Hygienia el 11 de Julio del 2012, y el
      17 de Mayo de 2015 se consolido como una compania nacional.
    </p>
  </div>

  <div class="grid-3">
    <div class="founder-card">
      <img src="imagenes/Hombre_fino_5c6c53b1_5c6c53b1.jpg" alt="Jose Antonio Martinez">
      <p>Jose Antonio Martinez</p>
    </div>
    <div class="founder-card">
      <img src="imagenes/mucho_gusto_68aeb8e0_68aeb8e0.jpg" alt="Lucia Caminos Arzen">
      <p>Lucia Caminos Arzen</p>
    </div>
    <div class="founder-card">
      <img src="imagenes/pavinio_a482db90_a482db90.jpg" alt="Carlos Antonio Cota Juarez">
      <p>Carlos Antonio Cota Juarez</p>
    </div>
  </div>
</section>

<!-- Succursales -->
<section id="succursales" class="succursales-box">
  <h2>Succursales</h2>
  <p class="succursales-sub">Donde puedes encontrarnos?</p>

  <div class="grid-3">
    <div class="branch-card">
      <img src="imagenes/chihuahua_1d92caaa_1d92caaa.jpg" alt="Tijuana" class="branch-cover">
      <div class="branch-body">
        <div class="branch-meta">
          <img src="imagenes/Revolucion_a7924d1a_a7924d1a.png" alt="Logo Tijuana" class="branch-logo">
          <div>
            <h3 style="margin:0; font-size:18px;">Tijuana</h3>
            <p style="margin:4px 0 0 0; font-size:12px; color:#64748b;">Direccion</p>
            <p style="margin:4px 0 0 0; font-size:14px; color:#334155;">AV Revolucion, calle tercera 1456.</p>
          </div>
        </div>
        <button type="button" class="branch-btn" onclick="openModal('Tijuana')">Celular: 664-849-5671</button>
      </div>
    </div>

    <div class="branch-card">
      <img src="imagenes/tamaulipas_d91ddbdf_d91ddbdf.jpg" alt="Tamaulipas" class="branch-cover">
      <div class="branch-body">
        <div class="branch-meta">
          <img src="imagenes/Santo_Miguel_4eb51a71_4eb51a71.jpg" alt="Logo Tamaulipas" class="branch-logo">
          <div>
            <h3 style="margin:0; font-size:18px;">Tamaulipas</h3>
            <p style="margin:4px 0 0 0; font-size:12px; color:#64748b;">Direccion</p>
            <p style="margin:4px 0 0 0; font-size:14px; color:#334155;">AV. Santo Miguel 8465, Tampico, Tamaulipas.</p>
          </div>
        </div>
        <button type="button" class="branch-btn" onclick="openModal('Tamaulipas')">Celular: 833-456-2315</button>
      </div>
    </div>

    <div class="branch-card">
      <img src="imagenes/chihuahua_1d92caaa_1d92caaa.jpg" alt="Texcoco" class="branch-cover">
      <div class="branch-body">
        <div class="branch-meta">
          <img src="imagenes/Juan_Guitierrez_069c9c47_069c9c47.png" alt="Logo Texcoco" class="branch-logo">
          <div>
            <h3 style="margin:0; font-size:18px;">Texcoco</h3>
            <p style="margin:4px 0 0 0; font-size:12px; color:#64748b;">Direccion</p>
            <p style="margin:4px 0 0 0; font-size:14px; color:#334155;">AV. Juan Gutierrez 326, Texcoco, Mexico.</p>
          </div>
        </div>
        <button type="button" class="branch-btn" onclick="openModal('Texcoco')">Celular: 595-765-9873</button>
      </div>
    </div>
  </div>
</section>

<!-- Reseñas (Carrusel automático) -->
<?php include("reseñas/resenias_carrusel.php"); ?>

<!-- Contacto Principal -->
<section id="contactanos!" class="section-block" style="margin-bottom:0;">
  <div class="center-head">
    <h2 class="section-title">CONTACTO PRINCIPAL</h2>
    <p class="italic-sub">Localizados en AguasCalientes!</p>
  </div>

  <div class="contact-grid">
    <div class="contact-info">
      <div><strong>Ubicacion:</strong> AguasCalientes, Mexico</div>
      <div><strong>Celular:</strong> 449-943-8214</div>
      <div><strong>Correo:</strong> altahygieniaAguascalients@hotmail.com</div>
    </div>

    <form class="contact-form" action="index.php" method="GET" onsubmit="document.getElementById('contactOk').style.display='block'; this.reset(); return false;">
      <div id="contactOk" class="alert-success" style="display:none; margin-bottom:0; padding:10px 14px; font-size:14px;">Mensaje enviado correctamente.</div>
      <div class="contact-row">
        <input class="input-field" type="text" name="Name" placeholder="Nombre" required>
        <input class="input-field" type="email" name="Email" placeholder="Correo" required>
      </div>
      <input class="input-field" type="text" name="Message" placeholder="Mensaje" required>
      <button type="submit" class="btn-send">SEND</button>
    </form>
  </div>

  <img src="imagenes/map_0dace9f4_0dace9f4.jpg" alt="Mapa de ubicacion Alta Hygienia" class="map-img">
</section>

<!-- Modal saludos -->
<div id="saludos" class="modal-backdrop" onclick="if(event.target===this)closeModal()">
  <div class="modal-card">
    <div class="modal-header">
      <h3 id="modalTitle">Gracias</h3>
      <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
    </div>
    <div style="padding:24px; display:flex; flex-direction:column; gap:14px;">
      <div class="form-group">
        <label>Gracias por contactarnos (Cantidad)</label>
        <input type="text" class="input-field" placeholder="Ej. 10 unidades">
      </div>
      <div class="form-group">
        <label>Lo comunicaremos con un representante</label>
        <input type="email" class="input-field" placeholder="Ingresa tu correo">
      </div>
      <div style="display:flex; justify-content:flex-end; gap:10px; padding-top:8px;">
        <button type="button" class="btn-cancelar" onclick="closeModal()">Cerrar</button>
        <button type="button" class="btn-eliminar" style="color:#4EE5ED;" onclick="closeModal()">Enviar solicitud</button>
      </div>
    </div>
  </div>
</div>

<script>
var slideIdx = 0;
function showSlide(n) {
  var slides = document.getElementsByClassName("mySlides");
  if (!slides.length) return;
  slideIdx = (n + slides.length) % slides.length;
  for (var i = 0; i < slides.length; i++) {
    slides[i].style.display = (i === slideIdx) ? "block" : "none";
  }
}
setInterval(function() {
  showSlide(slideIdx + 1);
}, 4500);

function openModal(branch) {
  document.getElementById("modalTitle").textContent = "Gracias - " + branch;
  document.getElementById("saludos").classList.add("open");
}
function closeModal() {
  document.getElementById("saludos").classList.remove("open");
}
</script>
