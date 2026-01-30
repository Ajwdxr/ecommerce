<?php

/**
 * Application Configuration
 */

// Load database config first (which loads .env)
require_once __DIR__ . '/database.php';

// Application settings
define('APP_NAME', $_ENV['APP_NAME'] ?? 'eCommerce Store');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');
define('APP_URL', rtrim($_ENV['APP_URL'] ?? 'http://localhost/ecommerce/public', '/'));
define('APP_DEBUG', filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN));

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Load Composer Autoloader if exists
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
}

// Simple PSR-4 Autoloader for App namespace (Fallback if no composer)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = APP_PATH . '/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require_once $file;
});

// Load common helpers manually for immediate availability
require_once APP_PATH . '/Helpers/Auth.php';
require_once APP_PATH . '/Helpers/Validator.php';

// Session settings
define('SESSION_LIFETIME', (int)($_ENV['SESSION_LIFETIME'] ?? 120));

// Pagination
define('ITEMS_PER_PAGE', 12);

// Upload settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Currency
define('CURRENCY_SYMBOL', 'RM');
define('CURRENCY_CODE', 'MYR');

/**
 * Get asset URL
 * @param string $path
 * @return string
 */
function asset(string $path): string
{
    return APP_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Get upload URL
 * @param string $path
 * @return string
 */
function upload(string $path): string
{
    return APP_URL . '/uploads/' . ltrim($path, '/');
}

/**
 * Generate URL
 * @param string $path
 * @return string
 */
function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Redirect to URL
 * @param string $path
 * @return void
 */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Get current URL
 * @return string
 */
function currentUrl(): string
{
    return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http")
        . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
}

/**
 * Format price with currency
 * @param float $price
 * @return string
 */
function formatPrice(float $price): string
{
    return CURRENCY_SYMBOL . ' ' . number_format($price, 2);
}

/**
 * Generate CSRF token
 * @return string
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCsrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Escape HTML output
 * @param string|null $string
 * @return string
 */
function e(?string $string): string
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate slug from string
 * @param string $string
 * @return string
 */
function slug(string $string): string
{
    $string = preg_replace('/[^a-zA-Z0-9\s]/', '', $string);
    $string = strtolower(trim($string));
    return preg_replace('/\s+/', '-', $string);
}

/**
 * Flash message helper
 * @param string $key
 * @param mixed $message
 * @return mixed
 */
function flash(string $key, $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

/**
 * Check if request is AJAX
 * @return bool
 */
function isAjax(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Return JSON response
 * @param mixed $data
 * @param int $status
 * @return void
 */
function json($data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
