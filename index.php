<?php
$config = require __DIR__ . '/config/app.php';
$phone = preg_replace('/\D+/', '', (string) ($config['whatsapp_number'] ?? ''));
$phoneReady = preg_match('/^56[0-9]{9}$/', $phone) === 1;
$directWhatsAppUrl = $phoneReady ? 'https://wa.me/' . $phone . '?text=' . rawurlencode('Hola Alex, vengo del sitio web y quisiera consultar por un flete o mudanza.') : '';
$facebook = (string) ($config['facebook_url'] ?? '');
$facebookReady = filter_var($facebook, FILTER_VALIDATE_URL) && in_array(parse_url($facebook, PHP_URL_SCHEME), ['http', 'https'], true);
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
require_once __DIR__ . '/includes/reviews.php';
$reviewsEnabled = reviews_enabled();
$reviews = $reviewsEnabled ? approved_reviews() : [];
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['csrf_reviews'])) $_SESSION['csrf_reviews'] = bin2hex(random_bytes(32));
if (empty($_SESSION['review_form_issued_at'])) $_SESSION['review_form_issued_at'] = time();
$reviewFeedback = (string) ($_SESSION['review_flash'] ?? '');
$reviewFeedbackType = ($_SESSION['review_flash_type'] ?? '') === 'success' ? 'success' : 'error';
unset($_SESSION['review_flash'], $_SESSION['review_flash_type']);
?>
<!doctype html>
<html lang="es-CL">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Fletes y mudanzas en Concepción y Coronel, Región del Biobío. Traslado de muebles, mercadería y artículos. Solicita tu cotización por WhatsApp.">
<meta name="theme-color" content="#173dd1">
<title>Fletes y Mudanzas en Concepción y Coronel | Alex</title>
<link rel="canonical" href="https://alexmudanzasyfletes.cl/">
<meta property="og:type" content="website">
<meta property="og:locale" content="es_CL">
<meta property="og:site_name" content="Alex Mudanzas y Fletes">
<meta property="og:title" content="Fletes y Mudanzas en Concepción y Coronel | Alex">
<meta property="og:description" content="Traslado de muebles, artículos y mercadería en Concepción y Coronel. Cotiza directamente por WhatsApp desde nuestra web.">
<meta property="og:url" content="https://alexmudanzasyfletes.cl/">
<meta property="og:image" content="https://alexmudanzasyfletes.cl/assets/img/hero.webp">
<meta property="og:image:alt" content="Camión de Alex Mudanzas y Fletes">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Fletes y Mudanzas en Concepción y Coronel | Alex">
<meta name="twitter:description" content="Cotiza tu flete o mudanza desde nuestra web y envía la solicitud por WhatsApp.">
<meta name="twitter:image" content="https://alexmudanzasyfletes.cl/assets/img/hero.webp">
<link rel="icon" href="assets/img/favicon.png" type="image/png">
<link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
<header class="site-header">
  <a class="logo" href="#inicio" aria-label="Alex Mudanzas y Fletes, volver al inicio"><img src="assets/img/logo.png" alt="" width="2172" height="724"></a>
  <nav aria-label="Navegación principal"><a href="#servicios">Servicios</a><a href="#trabajos">Nuestro trabajo</a><a href="#opiniones">Opiniones</a><a href="#nosotros">Quiénes somos</a></nav>
  <a href="#cotizar" class="btn blue">Cotizar</a>
</header>
<main>
<section id="inicio" class="blue hero">
  <div class="hero-media"><img src="assets/img/hero.webp" alt="Camión de trabajo de Alex, para mudanzas y fletes en Chile" width="1366" height="768" fetchpriority="high"></div>
  <div class="hero-copy">
    <small>CONCEPCIÓN · REGIÓN DEL BIOBÍO</small>
    <h1>Tu carga llega <span class="accent">donde la necesitas.</span></h1>
    <p>Mudanzas y fletes de muebles, artículos, cajas, mercadería y productos. Atención directa, un servicio cercano y soluciones para cada traslado.</p>
    <a class="btn" href="#cotizar">Cotiza tu traslado →</a>
  </div>
</section>
<section class="yellow strip values-strip" aria-label="Nuestros valores">
  <div class="values-track">
    <div class="values-set"><span>✓ Responsabilidad</span><span>✓ Atención cercana</span><span>✓ Cotización directa</span></div>
    <div class="values-set" aria-hidden="true"><span>✓ Responsabilidad</span><span>✓ Atención cercana</span><span>✓ Cotización directa</span></div>
  </div>
</section>
<section id="servicios">
  <small class="section-eyebrow section-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.5"/><circle cx="18" cy="18" r="1.5"/></svg>NUESTROS SERVICIOS</small>
  <h2>Fletes y mudanzas <span class="heading-line">a tu medida.</span></h2>
  <p class="muted lead">Desde una carga puntual hasta el traslado de tus pertenencias, cuéntanos qué necesitas transportar.</p>
  <div class="grid services">
    <article class="card service-card lilac"><img src="assets/img/fletes.webp" alt="Imagen ilustrativa de flete y entrega de verduras y mercadería" loading="lazy"><div class="service-content"><h3>01. Fletes y transporte de carga</h3><p>Traslado de verduras, mercadería, artículos, cajas y otros objetos. Ideal para entregas y movimientos de carga.</p><a href="#cotizar" class="service-link" data-service="Flete">Consultar flete →</a></div></article>
    <article class="card service-card yellow"><img src="assets/img/mudanzas.webp" alt="Imagen referencial de mudanza, tomada de la maqueta V3" loading="lazy"><div class="service-content"><h3>02. Mudanzas</h3><p>Traslado de muebles y pertenencias de casa o departamento, con la posibilidad de solicitar apoyo de ayudantes.</p><a href="#cotizar" class="service-link" data-service="Mudanza">Consultar mudanza →</a></div></article>
  </div>
  <p class="muted helper-note">Puedes solicitar solo transporte o indicar si necesitas ayuda para cargar y descargar.</p>
</section>
<section id="trabajos" class="blue">
  <small class="section-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8" cy="9" r="1.5"/><path d="m3 17 6-5 4 3 3-3 5 4"/></svg>NUESTRO TRABAJO</small>
  <h2>Cada traslado cuenta.</h2>
  <p>Dos tipos de servicio, un mismo compromiso: ayudarte a llevar lo que necesitas a su destino.</p>
  <div class="grid gallery">
    <figure><img src="assets/img/cargas-mixtas.webp" alt="Fotografía referencial original de la galería V3" loading="lazy"><figcaption>Traslados y transporte</figcaption></figure>
    <figure><img src="assets/img/camion.webp" alt="Fotografía referencial original de la galería V3" loading="lazy"><figcaption>Logística y mudanzas</figcaption></figure>
  </div>
  <p class="gallery-disclaimer">Las imágenes son referenciales y no documentan trabajos específicos realizados por Alex.</p>
</section>
<section id="nosotros" class="about"><small class="section-eyebrow section-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3"/><path d="M5.5 20v-2a6.5 6.5 0 0 1 13 0v2"/></svg>QUIÉNES SOMOS</small><h2>Un servicio cercano, <span class="heading-line">de persona a persona.</span></h2><p>Hola, soy Alex. Me dedico a realizar mudanzas y fletes, con atención directa para coordinar cada traslado según lo que necesitas. Tú me cuentas el origen, el destino y qué hay que transportar; yo reviso tu solicitud y te respondo personalmente.</p></section>
<section id="cotizar" class="yellow quote-section">
 <div class="quote-intro"><small class="section-eyebrow section-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v12H8l-4 3zM8 9h8M8 13h5"/></svg>SOLICITUD DE COTIZACIÓN</small><h2>Cuéntame qué necesitas transportar.</h2><p>Cuéntame de dónde a dónde necesitas transportar y te prepararé el mensaje para WhatsApp.</p></div>
 <form class="card quote-form" id="quote-form" novalidate>
  <div class="quote-group" aria-labelledby="quote-contact-title">
   <div class="quote-group-heading"><span class="quote-group-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3"/><path d="M5.5 20v-2a6.5 6.5 0 0 1 13 0v2"/></svg></span><div><h3 id="quote-contact-title">Tus datos</h3><p>Para saber con quién estamos hablando.</p></div></div>
   <div class="quote-field"><label for="nombre">Tu nombre <span aria-hidden="true">*</span></label><input id="nombre" name="nombre" autocomplete="name" required maxlength="80" placeholder="Ej. Camila Pérez"></div>
   <div class="quote-field"><label for="telefono">Tu número de contacto (+56) <span aria-hidden="true">*</span></label><div class="phone-field"><span aria-hidden="true">+56</span><input id="telefono" name="telefono" type="tel" inputmode="numeric" autocomplete="tel-national" required pattern="[0-9]{9}" placeholder="912345678" title="Ingresa 9 dígitos después de +56"></div></div>
  </div>
  <div class="quote-group" aria-labelledby="quote-transport-title">
   <div class="quote-group-heading"><span class="quote-group-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.5"/><circle cx="18" cy="18" r="1.5"/></svg></span><div><h3 id="quote-transport-title">Detalles del transporte</h3><p>Cuéntanos qué necesitas trasladar.</p></div></div>
   <fieldset class="choice-fieldset" aria-label="Tipo de servicio">
    <legend>Tipo de servicio <span aria-hidden="true">*</span></legend>
    <div class="choice-grid service-choices">
     <label class="choice-card"><input type="radio" name="tipo" value="Flete" required><span class="choice-card-body"><span class="choice-card-title"><span class="choice-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.5"/><circle cx="18" cy="18" r="1.5"/></svg></span><strong>Flete</strong></span><small>Productos, artículos y carga</small></span></label>
     <label class="choice-card"><input type="radio" name="tipo" value="Mudanza" required><span class="choice-card-body"><span class="choice-card-title"><span class="choice-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 9-7 9 7v9H3z"/><path d="M9 20v-7h6v7"/></svg></span><strong>Mudanza</strong></span><small>Muebles y pertenencias</small></span></label>
    </div>
   </fieldset>
   <div class="quote-field"><label for="origen">Dirección o sector de origen <span aria-hidden="true">*</span></label><input id="origen" name="origen" required maxlength="160" placeholder="Calle o sector y comuna" autocomplete="off"></div>
   <div class="quote-field"><label for="destino">Dirección o sector de destino <span aria-hidden="true">*</span></label><input id="destino" name="destino" required maxlength="160" placeholder="Calle o sector y comuna" autocomplete="off"></div>
   <div class="quote-field"><label for="fecha">Fecha tentativa <span aria-hidden="true">*</span></label><input id="fecha" name="fecha" type="date" required></div>
  </div>
  <div class="quote-group" aria-labelledby="quote-extra-title">
   <div class="quote-group-heading"><span class="quote-group-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v12H8l-4 3zM8 9h8M8 13h6"/></svg></span><div><h3 id="quote-extra-title">Información adicional</h3><p>Para preparar mejor tu cotización.</p></div></div>
   <fieldset class="choice-fieldset">
    <legend>¿Necesitas ayuda para cargar o descargar?</legend>
    <div class="choice-grid helper-choices">
     <label class="choice-card"><input type="radio" name="ayudantes" value="Solo transporte" checked><span class="choice-card-body"><span class="choice-card-title"><strong>Solo transporte</strong></span><small>Yo me encargo</small></span></label>
     <label class="choice-card"><input type="radio" name="ayudantes" value="1 ayudante"><span class="choice-card-body"><span class="choice-card-title"><strong>1 ayudante</strong></span><small>Necesito apoyo</small></span></label>
     <label class="choice-card"><input type="radio" name="ayudantes" value="2 ayudantes"><span class="choice-card-body"><span class="choice-card-title"><strong>2 ayudantes</strong></span><small>Más apoyo</small></span></label>
     <label class="choice-card"><input type="radio" name="ayudantes" value="Por definir"><span class="choice-card-body"><span class="choice-card-title"><strong>No sé aún</strong></span><small>Lo conversamos</small></span></label>
    </div>
   </fieldset>
   <label for="detalle">¿Qué llevarás? / Detalles adicionales (opcional)</label><textarea id="detalle" name="detalle" maxlength="600" rows="4" placeholder="Ej. Cajas de verduras, refrigerador, muebles, cantidad aproximada, acceso por escalera..."></textarea>
  </div>
  <button type="submit" class="btn blue form-btn" <?= $phoneReady ? '' : 'disabled' ?>>Enviar solicitud por WhatsApp →</button>
  <p id="form-status" class="form-status" role="status" aria-live="polite"></p>
  <p class="privacy-note">El mensaje se prepara aquí y tú confirmas el envío en WhatsApp.</p>
 </form>
</section>
<section id="opiniones" class="reviews-section">
 <div class="reviews-heading"><div><small class="section-eyebrow section-label"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 3.1 6.3 7 1-5.1 5 .9 7-5.9-3.2-5.9 3.2.9-7-5.1-5 7-1z"/></svg>EXPERIENCIAS DE CLIENTES</small><h2>Tu opinión también <span class="heading-line">cuenta.</span></h2><p class="muted">Si contrataste un servicio, cuéntanos cómo fue tu experiencia. Las opiniones se revisan antes de aparecer en el sitio.</p></div><a class="btn blue" href="#dejar-opinion">Dejar mi opinión ↓</a></div>
 <?php if ($reviews): ?><div class="reviews-grid">
 <?php foreach ($reviews as $review): ?>
 <article class="review-card"><div class="review-stars" aria-label="<?= (int)$review['rating'] ?> de 5 estrellas"><?= str_repeat('★', (int)$review['rating']) ?><span class="review-stars-empty"><?= str_repeat('☆', 5-(int)$review['rating']) ?></span></div><p><?= e((string)$review['comment']) ?></p><strong><?= e((string)$review['display_name']) ?></strong></article>
 <?php endforeach; ?></div>
 <?php else: ?><div class="reviews-empty"><span aria-hidden="true">★ ★ ★ ★ ★</span><p>Pronto podrás leer aquí las experiencias de nuestros clientes.</p></div><?php endif; ?>
 <div class="review-invite" id="dejar-opinion"><div class="review-invite-copy"><small class="section-eyebrow review-invite-eyebrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 3.1 6.3 7 1-5.1 5 .9 7-5.9-3.2-5.9 3.2.9-7-5.1-5 7-1z"/></svg>DEJA TU EVALUACIÓN</small><h3>¿Cómo fue tu experiencia?</h3><p class="muted">Tu opinión ayudará a otras personas a conocer el servicio.</p></div>
 <?php if ($reviewsEnabled): ?>
 <form method="post" action="review-submit.php" class="review-form" id="review-form">
 <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf_reviews']) ?>">
 <div class="review-rating"><span class="rating-title">Tu evaluación <span aria-hidden="true">*</span></span><div class="star-input" role="group" aria-label="Selecciona de 1 a 5 estrellas">
 <?php for ($n=5;$n>=1;$n--): ?><input type="radio" id="star-<?= $n ?>" name="rating" value="<?= $n ?>" required <?= $n===5?'checked':'' ?>><label for="star-<?= $n ?>" title="<?= $n ?> estrellas" aria-label="<?= $n ?> estrellas">★</label><?php endfor; ?>
 </div></div>
 <label for="review-name">Tu nombre <span aria-hidden="true">*</span></label><input id="review-name" name="name" maxlength="70" required autocomplete="name" placeholder="Ej. Camila Pérez">
 <label for="review-comment">Tu comentario <span aria-hidden="true">*</span></label><textarea id="review-comment" name="comment" rows="3" minlength="15" maxlength="800" required placeholder="Cuéntanos qué servicio contrataste y cómo te fue..."></textarea>
 <label class="review-consent"><input type="checkbox" name="consent" value="1" required><span>Autorizo publicar mi nombre y comentario si mi evaluación es aprobada.</span></label>
 <div class="trap-field" aria-hidden="true"><label for="website">Sitio web</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
 <button type="submit" class="btn blue">Enviar opinión para revisión →</button>
 <p class="review-hint">No se publica automáticamente. La información se usa únicamente para gestionar tu opinión.</p>
 </form>
 <?php else: ?><p class="review-setup">Aún no hay evaluaciones</p><?php endif; ?>
 <?php if ($reviewFeedback): ?><p class="review-feedback" role="status" data-result="<?= e($reviewFeedbackType) ?>"><?= e($reviewFeedback) ?></p><?php endif; ?>
 </div>
</section>
<div class="review-modal" id="review-modal" role="dialog" aria-modal="true" aria-labelledby="review-modal-title" aria-describedby="review-modal-message" data-state="sending" hidden>
 <div class="review-modal-panel">
  <button type="button" class="review-modal-close" aria-label="Cerrar aviso" hidden>×</button>
  <div class="review-modal-icon" aria-hidden="true"><span class="review-modal-spinner"></span><svg class="review-modal-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m4 12 5 5L20 6"/></svg><svg class="review-modal-alert" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/></svg></div>
  <h2 id="review-modal-title" tabindex="-1">Enviando tu opinión…</h2>
  <p id="review-modal-message" aria-live="polite">Espera un momento mientras recibimos tu evaluación.</p>
  <p class="review-modal-note" id="review-modal-note" hidden></p>
  <button type="button" class="btn blue review-modal-action" hidden>Entendido</button>
 </div>
</div>
</main>
<footer class="site-footer">
 <div class="footer-main">
  <div class="footer-brand"><a class="footer-brand-name" href="#inicio">Alex Mudanzas y Fletes</a><p>Fletes y mudanzas con atención directa para cada traslado.</p><p class="footer-location">Concepción · Región del Biobío · Chile</p></div>
  <nav class="footer-nav" aria-label="Enlaces del pie de página"><h2>Explora</h2><a href="#servicios">Servicios</a><a href="#trabajos">Nuestro trabajo</a><a href="#opiniones">Opiniones</a><a href="#nosotros">Quiénes somos</a><a href="#inicio">Volver arriba ↑</a></nav>
  <div class="footer-contact"><h2>Cuéntanos tu traslado</h2><p>Prepara una solicitud con los detalles del servicio o escríbenos por WhatsApp.</p><div class="footer-actions"><a class="btn footer-cta" href="#cotizar">Solicitar cotización →</a></div><?php if ($facebookReady): ?><a class="footer-social" href="<?= e($facebook) ?>" target="_blank" rel="noopener noreferrer">Facebook ↗</a><?php endif; ?></div>
 </div>
 <div class="footer-bottom"><small>© <?= date('Y') ?> Alex Mudanzas y Fletes. Todos los derechos reservados.</small><small>Desarrollado por <a href="https://www.zentdigital.cl/" target="_blank" rel="noopener noreferrer">ZentDigital</a></small></div>
</footer>
<?php if ($phoneReady): ?><a class="btn whatsapp-float" href="<?= e($directWhatsAppUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="Escribir a Alex por WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="#25D366"/><path d="M12 5a7 7 0 0 0-6 10.6L5 19l3.5-1A7 7 0 1 0 12 5Z" fill="none" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 8.5c-.3-.4-.8-.4-1.1-.1l-.7.8c-.3.4-.3.9-.1 1.4 1 2.2 2.8 4 5 5 .5.2 1 .2 1.4-.1l.8-.7c.3-.3.3-.8-.1-1.1l-1.1-.9c-.3-.2-.6-.2-.9 0l-.6.4a7.4 7.4 0 0 1-2.8-2.8l.4-.6c.2-.3.2-.6 0-.9Z" fill="#fff"/></svg><span>WhatsApp</span></a><?php endif; ?>
<script>window.ALEX_CONFIG = Object.freeze({whatsappNumber: <?= json_encode($phoneReady ? $phone : '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>});</script>
<script src="assets/js/site.js?v=final-visual-1" charset="utf-8" defer></script>
<script src="assets/js/reviews.js" defer></script>
</body></html>
