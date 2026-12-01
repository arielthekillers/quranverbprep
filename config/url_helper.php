<?php

if (!function_exists('base_url')) {

    function base_url($path = "")
    {
        $appUrl = getenv('APP_URL');
        if ($appUrl !== false && trim($appUrl) !== '') {
            $base = rtrim(trim($appUrl), '/') . '/';
        } elseif (!empty($_SERVER['HTTP_HOST'])) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
                || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
            $scheme = $isHttps ? 'https' : 'http';
            $projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
            $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
            $subPath = ($docRoot !== '' && $projectRoot !== false && strpos($projectRoot, $docRoot) === 0)
                ? trim(substr($projectRoot, strlen($docRoot)), '/')
                : 'quranverbprep';
            $base = $scheme . '://' . $_SERVER['HTTP_HOST'] . ($subPath !== '' ? '/' . $subPath . '/' : '/');
        } else {
            $base = "http://localhost/quranverbprep/";
        }

        // Jika tanpa argumen → return base saja
        if ($path === "" || $path === null) {
            return $base;
        }

        // Tambahkan path
        return $base . ltrim($path, '/');
    }
}

if (!function_exists('site_url')) {

    function site_url($path = "")
    {
        return base_url($path);
    }
}
