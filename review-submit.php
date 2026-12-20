<?php
require_once __DIR__ . '/includes/reviews.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
function review_response(string $message, bool $sent = false, int $status = 200): never {
    if (str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode(['ok' => $sent, 'message' => $message, 'csrf' => $_SESSION['csrf_reviews'] ?? ''], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        exit;
    }
    $_SESSION['review_flash'] = $message;
    $_SESSION['review_flash_type'] = $sent ? 'success' : 'error';
    header('Location: /#dejar-opinion', true, 303);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Método no permitido'); }
if (!isset($_POST['csrf'],$_SESSION['csrf_reviews']) || !is_string($_POST['csrf']) || !hash_equals($_SESSION['csrf_reviews'],$_POST['csrf'])) review_response('La sesión del formulario venció. Recarga la página e inténtalo de nuevo.', false, 403);
if (!empty($_POST['website'])) review_response('Tu opinión fue enviada para revisión. Gracias por compartir tu experiencia.', true);
if (empty($_SESSION['review_form_issued_at']) || time()-(int)$_SESSION['review_form_issued_at'] < 3) review_response('Espera unos segundos y vuelve a enviar tu opinión.', false, 429);
if (!empty($_SESSION['review_last']) && time()-(int)$_SESSION['review_last'] < 120) review_response('Espera un momento antes de volver a enviar una opinión.', false, 429);
if (!is_string($_POST['name']??null) || !is_string($_POST['comment']??null) || !is_string($_POST['rating']??null) || !is_string($_POST['consent']??null)) review_response('Revisa tu nombre, las estrellas, el comentario y la autorización.', false, 422);
$name = preg_replace('/\s+/u',' ',trim($_POST['name']));
$comment = preg_replace('/[^\S\r\n]+/u',' ',trim($_POST['comment']));
$rating = filter_var($_POST['rating'], FILTER_VALIDATE_INT);
if ($name === null || $comment === null || !in_array($rating,[1,2,3,4,5],true) || mb_strlen($name)>70 || mb_strlen($name)<2 || mb_strlen($comment)>800 || mb_strlen(preg_replace('/\s+/u','',$comment))<15 || $_POST['consent'] !== '1') review_response('Revisa tu nombre, las estrellas, el comentario y la autorización.', false, 422);
$db = review_db(); if (!$db) review_response('Las opiniones no están disponibles por el momento.', false, 503);
try {
    $stmt = $db->prepare("INSERT INTO reviews (display_name,rating,comment,status) VALUES (:name,:rating,:comment,'pending')");
    $stmt->execute(['name'=>$name,'rating'=>$rating,'comment'=>$comment]);
    $_SESSION['review_last']=time(); $_SESSION['csrf_reviews']=bin2hex(random_bytes(32)); $_SESSION['review_form_issued_at']=time();
    review_response('Tu opinión fue enviada para revisión. Gracias por compartir tu experiencia.', true);
} catch (PDOException $error) { error_log('AlexMudanzas: error al registrar reseña'); review_response('No pudimos registrar tu opinión. Intenta más tarde.', false, 503); }
