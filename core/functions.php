<?php
/**
 * Helper Functions
 * Reusable functions untuk seluruh aplikasi
 */

// Base path configuration
$GLOBALS['basePath'] = '/php-native-noframework';

/**
 * Set base path
 */
function setBasePath(string $path): void {
    $GLOBALS['basePath'] = rtrim($path, '/');
}

/**
 * Get base path
 */
function basePath(): string {
    return $GLOBALS['basePath'];
}

/**
 * Redirect ke URL lain
 */
function redirect(string $url): void {
    // Jika URL relatif (tidak dimulai dengan http), tambahkan base path
    if (strpos($url, 'http') !== 0 && strpos($url, '/') !== 0) {
        $url = basePath() . '/' . $url;
    } else if (strpos($url, '/') === 0 && strpos($url, basePath()) !== 0) {
        // URL absolut tapi tanpa base path
        $url = basePath() . $url;
    }
    header("Location: {$url}");
    exit;
}

/**
 * Tampilkan error page dan stop eksekusi
 */
function abort(int $code = 404): void {
    http_response_code($code);
    $file = "app/views/errors/{$code}.php";

    if (file_exists($file)) {
        include $file;
    } else {
        echo "<h1>Error {$code}</h1>";
    }
    exit;
}

/**
 * Sanitize output untuk mencegah XSS
 */
function e(string $data): string {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Cek apakah user sudah login
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Cek apakah user adalah admin
 */
function isAdmin(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Set flash message (pesan satu kali)
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get dan hapus flash message
 */
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Debug helper (print_r dengan formatting)
 */
function dd(...$data): void {
    echo '<pre>';
    foreach ($data as $item) {
        print_r($item);
    }
    echo '</pre>';
    exit;
}
