<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan variabel session sudah ada
if (!isset($_SESSION['logged_in'])) {
    $_SESSION['logged_in'] = 0;
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return !empty($_SESSION['logged_in']) && (int)$_SESSION['logged_in'] === 1;
    }
}

if (!function_exists('require_login')) {
    function require_login(string $redirectUrl = '../index.php?page=login'): void
    {
        if (!is_logged_in()) {
            header("Location: " . $redirectUrl);
            exit;
        }
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
    }
}

if (!function_exists('require_valid_csrf')) {
    function require_valid_csrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($_SESSION['csrf_token']) || !is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            die("Permintaan tidak valid (CSRF token tidak cocok).");
        }
    }
}

if (!function_exists('normalisasi_huruf_awal')) {
    /**
     * Normalisasi huruf pertama kata Arab:
     * - Menghapus harakat
     * - Menyatukan semua bentuk alif menjadi "ا"
     */
    function normalisasi_huruf_awal(string $huruf): string
    {
        $harakat = ['َ', 'ً', 'ُ', 'ٌ', 'ِ', 'ٍ', 'ْ', 'ّ'];
        $huruf = str_replace($harakat, '', $huruf);

        $alif_variants = ['أ', 'إ', 'آ', 'ٱ'];
        if (in_array($huruf, $alif_variants, true)) {
            return 'ا';
        }

        return $huruf;
    }
}
