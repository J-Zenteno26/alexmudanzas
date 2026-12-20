<?php
require_once __DIR__ . '/../includes/reviews.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
header('X-Frame-Options: DENY'); header('Cache-Control: no-store');
$adminHash = review_db_config()['ALEX_ADMIN_PASSWORD_HASH'];
if (!reviews_enabled() || !$adminHash) { http_response_code(503); exit('Administración no configurada.'); }
if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
$message = '';
$logged = reviews_admin_authenticated($_SESSION, $adminHash);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!is_string($_POST['csrf']??null) || !hash_equals($_SESSION['admin_csrf'],$_POST['csrf']) || !is_string($_POST['action']??null)) { http_response_code(403); exit('Sesión inválida'); }
  if ($_POST['action']==='login' && !$logged) {
    if (!empty($_SESSION['login_locked_until']) && time() < $_SESSION['login_locked_until']) $message='Intenta nuevamente más tarde.';
    elseif (is_string($_POST['password']??null) && password_verify($_POST['password'],$adminHash)) { session_regenerate_id(true); $_SESSION['reviews_admin']=true; $_SESSION['reviews_admin_hash']=hash('sha256',$adminHash); $_SESSION['login_attempts']=0; $_SESSION['login_locked_until']=0; $_SESSION['admin_csrf']=bin2hex(random_bytes(32)); header('Location: /admin/',true,303); exit; }
    else { $_SESSION['login_attempts']=($_SESSION['login_attempts']??0)+1; if ($_SESSION['login_attempts']>=5) { $_SESSION['login_locked_until']=time()+900; $_SESSION['login_attempts']=0; } $message='Contraseña incorrecta.'; }
  } elseif ($_POST['action']==='logout' && $logged) { unset($_SESSION['reviews_admin'],$_SESSION['reviews_admin_hash']); session_regenerate_id(true); $_SESSION['admin_csrf']=bin2hex(random_bytes(32)); header('Location: /admin/',true,303); exit; }
  elseif ($logged && in_array($_POST['action'], ['approved','rejected'],true)) {
    $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
    if (!$id || $id<1) { http_response_code(400); exit('Evaluación inválida'); }
    try {
      moderate_review(review_db(), $id, $_POST['action']);
    } catch (PDOException $error) { error_log('AlexMudanzas: error al moderar reseña'); http_response_code(503); exit('No se pudo actualizar la evaluación.'); }
    header('Location: /admin/',true,303); exit;
  } else { http_response_code(403); exit('Acción no permitida'); }
}
$pending=[];
if ($logged) {
  try { $pending=pending_reviews(review_db()); }
  catch (PDOException $error) { error_log('AlexMudanzas: error al consultar reseñas pendientes'); http_response_code(503); exit('No se pudieron cargar las evaluaciones.'); }
}
function h(string $v): string {return htmlspecialchars($v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
?><!doctype html><html lang="es-CL"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Moderación de opiniones · AlexMudanzas</title><link rel="stylesheet" href="../assets/css/site.css"></head><body>
<header class="site-header"><a class="logo" href="../">alex<span class="logo-name">MUDANZAS Y FLETES</span></a><a class="btn blue" href="../">Ver sitio</a></header><main><section class="admin-review-page"><small class="section-eyebrow">ADMINISTRACIÓN</small><h1>Opiniones pendientes</h1>
<?php if (!$logged): ?><form method="post" class="card admin-login"><input type="hidden" name="csrf" value="<?= h($_SESSION['admin_csrf']) ?>"><input type="hidden" name="action" value="login"><label for="password">Contraseña administrativa</label><input id="password" type="password" name="password" required autocomplete="current-password"><button class="btn blue">Ingresar</button><?php if($message):?><p role="alert"><?=h($message)?></p><?php endif;?></form>
<?php else: ?><form method="post" class="admin-logout"><input type="hidden" name="csrf" value="<?= h($_SESSION['admin_csrf']) ?>"><input type="hidden" name="action" value="logout"><button class="btn blue">Cerrar sesión</button></form><p class="muted">Puedes aprobar o rechazar las opiniones. No se permite alterar la evaluación del cliente.</p>
<?php if (!$pending): ?><div class="reviews-empty"><p>¡Todo al día! No hay opiniones pendientes.</p></div><?php endif; ?>
<div class="reviews-grid"><?php foreach ($pending as $r): ?><article class="review-card"><div class="review-stars"><?= str_repeat('★',(int)$r['rating']) ?></div><p><?=h((string)$r['comment'])?></p><strong><?=h((string)$r['display_name'])?></strong><p class="muted"><?=h((string)$r['created_at'])?></p><div class="admin-review-actions"><?php foreach(['approved'=>'Aprobar','rejected'=>'Rechazar'] as $action=>$label):?><form method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['admin_csrf'])?>"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><input type="hidden" name="action" value="<?=h($action)?>"><button class="btn <?= $action==='approved'?'blue':'reject' ?>"><?=h($label)?></button></form><?php endforeach;?></div></article><?php endforeach;?></div><?php endif; ?></section></main></body></html>
