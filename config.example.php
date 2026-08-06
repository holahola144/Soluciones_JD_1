<?php
/**
 * Plantilla de Configuración Global y Conexión a la Base de Datos
 * Soluciones Informática JD & PortilloLab
 * 
 * INSTRUCCIONES:
 * 1. Copia este archivo a config.php: cp config.example.php config.php
 * 2. Reemplaza las constantes con tus credenciales reales de PostgreSQL.
 */

// Iniciar sesión de forma segura si no está ya iniciada
if (session_status() === PHP_SESSION_NONE) {
    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $is_https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

// Configuración de la Base de Datos (PostgreSQL)
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'soluciones_jd');
define('DB_USER', 'postgres');
define('DB_PASS', 'CAMBIA_ESTA_CONTRASEÑA'); // Cambiar por tu contraseña real de BD

/**
 * Devuelve la conexión PDO (lazy). Solo se conecta cuando un script la necesita.
 */
function get_pdo(): PDO {
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    try {
        $dsn = 'pgsql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('Error de conexión a la base de datos: ' . $e->getMessage());
        die('Lo sentimos, ha ocurrido un error al conectar con la base de datos. Por favor, verifica que PostgreSQL esté iniciado y las credenciales en config.php sean correctas.');
    }

    return $pdo;
}

// Configuración de Correo SMTP (Para mail_helper.php)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_correo@gmail.com');
define('SMTP_PASS', 'tu_contraseña_app');
define('SMTP_FROM', 'tu_correo@gmail.com');
define('SMTP_FROM_NAME', 'Soluciones Informática JD');
define('SMTP_TO', 'jsdnlportillo@gmail.com');

/** Longitud mínima de contraseña para todos los usuarios. */
define('PASSWORD_MIN_LENGTH', 8);

/**
 * Limpia entradas de texto antes de guardar en BD (solo trim, sin escapar HTML).
 */
function sanitize(string $data): string {
    return trim($data);
}

/**
 * Escapa texto para salida HTML segura.
 */
function e(?string $data): string {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Genera o devuelve el token CSRF de la sesión actual.
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Devuelve un campo hidden con el token CSRF para formularios HTML.
 */
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verifica el token CSRF enviado en POST.
 */
function verify_csrf(?string $token = null): bool {
    $token = $token ?? ($_POST['csrf_token'] ?? '');
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Aborta la petición si el token CSRF no es válido.
 */
function require_csrf(): void {
    if (!verify_csrf()) {
        http_response_code(403);
        die('Token de seguridad inválido. Recargue la página e intente nuevamente.');
    }
}

/**
 * Comprueba si una acción superó el límite de intentos por IP.
 * Devuelve true si la petición está permitida, false si fue bloqueada.
 */
function rate_limit_allow(string $action, int $max_attempts, int $window_seconds): bool {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $file = sys_get_temp_dir() . '/soluciones_jd_rate_' . md5($action . '_' . $ip);
    $now = time();
    $data = ['count' => 0, 'reset_at' => $now + $window_seconds];

    if (is_file($file)) {
        $stored = json_decode((string) file_get_contents($file), true);
        if (is_array($stored) && ($stored['reset_at'] ?? 0) > $now) {
            $data = $stored;
        }
    }

    if ($data['count'] >= $max_attempts) {
        return false;
    }

    $data['count']++;
    file_put_contents($file, json_encode($data), LOCK_EX);

    return true;
}

/**
 * Reinicia el contador de rate limit para una acción e IP.
 */
function rate_limit_reset(string $action): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $file = sys_get_temp_dir() . '/soluciones_jd_rate_' . md5($action . '_' . $ip);
    if (is_file($file)) {
        unlink($file);
    }
}

/**
 * Verifica si el usuario actual ha iniciado sesión
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['usuario_id']);
}

/**
 * Verifica si el usuario actual tiene rol de administrador
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}

/**
 * Redirecciona al login si el usuario no ha iniciado sesión
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

/**
 * Redirecciona al index si el usuario no es administrador
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: dashboard.php");
        exit;
    }
}
?>
