<?php
/** Opiniones (PostgreSQL). El formulario de cotización no usa esta conexión. */
function review_db_config(): array {
    $keys = ['ALEX_DB_HOST', 'ALEX_DB_PORT', 'ALEX_DB_NAME', 'ALEX_DB_USER', 'ALEX_DB_PASS', 'ALEX_DB_SSLMODE', 'ALEX_ADMIN_PASSWORD_HASH'];
    $fileValues = [];
    $path = dirname(__DIR__) . '/.env';
    if (is_file($path) && filesize($path) <= 65536) {
        foreach (@file($path, FILE_IGNORE_NEW_LINES) ?: [] as $line) {
            if (!preg_match('/^\s*(?:export\s+)?(ALEX_(?:DB_[A-Z_]+|ADMIN_PASSWORD_HASH))\s*=\s*(.*)$/', $line, $match) || !in_array($match[1], $keys, true)) continue;
            $value = trim($match[2]);
            if ($value !== '' && ($value[0] === '"' || $value[0] === "'")) {
                $quote = $value[0];
                if (!preg_match('/^' . preg_quote($quote, '/') . '(.*)' . preg_quote($quote, '/') . '(?:\s*(?:#.*)?)?$/', $value, $quoted)) continue;
                $value = $quoted[1];
                if ($quote === '"') $value = preg_replace_callback('/\\\\([\\\\"nrt])/', static fn($m) => ['\\'=>'\\', '"'=>'"', 'n'=>"\n", 'r'=>"\r", 't'=>"\t"][$m[1]], $value);
            } else {
                $value = trim(preg_replace('/\s+#.*$/', '', $value));
            }
            $fileValues[$match[1]] = $value;
        }
    }
    $config = [];
    foreach ($keys as $key) {
        $environment = getenv($key);
        $config[$key] = $environment !== false ? $environment : ($fileValues[$key] ?? '');
    }
    return $config;
}
function review_db(): ?PDO {
    static $connection = false;
    if ($connection !== false) return $connection;
    $config = review_db_config();
    $host = $config['ALEX_DB_HOST']; $name = $config['ALEX_DB_NAME'];
    $user = $config['ALEX_DB_USER']; $pass = $config['ALEX_DB_PASS'];
    $port = $config['ALEX_DB_PORT'] !== '' ? $config['ALEX_DB_PORT'] : '5432';
    $sslmode = $config['ALEX_DB_SSLMODE'] !== '' ? $config['ALEX_DB_SSLMODE'] : 'require';
    if (!$host || !$name || !$user || $pass === '' || !extension_loaded('pdo_pgsql')) return null;
    if (!preg_match('/^[a-zA-Z0-9.-]+$/D', $host) || !preg_match('/^[a-zA-Z0-9_-]+$/D', $name)
        || !ctype_digit($port) || (int)$port < 1 || (int)$port > 65535
        || !in_array($sslmode, ['require', 'verify-ca', 'verify-full'], true)) {
        error_log('AlexMudanzas: configuración de reseñas inválida');
        return null;
    }
    try {
        $connection = new PDO(sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=%s', $host, (int)$port, $name, $sslmode), $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]);
        return $connection;
    } catch (PDOException $error) { error_log('AlexMudanzas: conexión de reseñas no disponible'); return null; }
}
function reviews_enabled(): bool {
    $db = review_db();
    if (!$db) return false;
    try { $db->query('SELECT id,display_name,rating,comment,status,created_at,approved_at FROM reviews LIMIT 0'); return true; }
    catch (PDOException $error) { error_log('AlexMudanzas: tabla de reseñas no disponible'); return false; }
}
function approved_reviews(?PDO $db = null): array {
    $db ??= review_db(); if (!$db) return [];
    try { return $db->query("SELECT display_name,rating,comment FROM reviews WHERE status='approved' ORDER BY approved_at DESC, id DESC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC); }
    catch (PDOException $error) { error_log('AlexMudanzas: reseñas no disponibles'); return []; }
}
function pending_reviews(PDO $db): array {
    return $db->query("SELECT id,display_name,rating,comment,created_at FROM reviews WHERE status='pending' ORDER BY created_at ASC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
}
function moderate_review(PDO $db, int $id, string $status): bool {
    if ($id < 1 || !in_array($status, ['approved', 'rejected'], true)) return false;
    $stmt = $db->prepare("UPDATE reviews SET status=:status, approved_at=CASE WHEN :stamp='approved' THEN CURRENT_TIMESTAMP ELSE NULL END WHERE id=:id AND status='pending'");
    $stmt->execute(['status'=>$status, 'stamp'=>$status, 'id'=>$id]);
    return $stmt->rowCount() === 1;
}
function reviews_admin_authenticated(array $session, string $adminHash): bool {
    return !empty($session['reviews_admin'])
        && is_string($session['reviews_admin_hash'] ?? null)
        && hash_equals($session['reviews_admin_hash'], hash('sha256', $adminHash));
}
