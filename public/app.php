<?php

require_once dirname(__DIR__) . '/app/Core/bootstrap.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (PHP_SAPI === 'cli-server') {
    $publicFile = realpath(PUBLIC_PATH . '/' . ltrim($requestPath, '/'));
    $publicRoot = realpath(PUBLIC_PATH);
    if ($publicFile && $publicRoot && strpos($publicFile, $publicRoot) === 0 && is_file($publicFile)) {
        return false;
    }
}

function route_path()
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $uri = '/' . ltrim(str_replace('\\', '/', $uri), '/');

    $projectBase = '/' . basename(BASE_PATH);
    if (strpos($uri, $projectBase) === 0) {
        $uri = substr($uri, strlen($projectBase));
    }
    if (strpos($uri, '/public') === 0) {
        $uri = substr($uri, 7);
    }

    $uri = '/' . trim($uri, '/');
    return $uri === '/' ? '/' : $uri;
}

function serve_storage_file($path)
{
    $allowedPrefixes = ['/storage/uploads/', '/storage/videos/'];
    $isAllowed = false;
    foreach ($allowedPrefixes as $prefix) {
        if (strpos($path, $prefix) === 0) {
            $isAllowed = true;
            break;
        }
    }

    if (!$isAllowed) {
        return false;
    }

    $relative = substr($path, strlen('/storage/'));
    $file = realpath(STORAGE_PATH . '/' . $relative);
    $storageRoot = realpath(STORAGE_PATH);
    if (!$file || !$storageRoot || strpos($file, $storageRoot) !== 0 || !is_file($file)) {
        return false;
    }

    $mime = function_exists('mime_content_type') ? (mime_content_type($file) ?: 'application/octet-stream') : 'application/octet-stream';
    if (substr($file, -5) === '.m3u8') {
        $mime = 'application/vnd.apple.mpegurl';
    } elseif (substr($file, -3) === '.ts') {
        $mime = 'video/mp2t';
    }

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($file));
    readfile($file);
    return true;
}

$path = route_path();
if (serve_storage_file($path)) {
    exit;
}

$routes = [
    '/' => BASE_PATH . '/app/Views/pages/zabout.php',
    '/about.php' => BASE_PATH . '/app/Views/pages/zabout.php',
    '/zabout.php' => BASE_PATH . '/app/Views/pages/zabout.php',
    '/faq.php' => BASE_PATH . '/app/Views/pages/faq.php',
    '/admin' => BASE_PATH . '/app/Views/admin/index.php',
    '/admin/' => BASE_PATH . '/app/Views/admin/index.php',
    '/admin/index.php' => BASE_PATH . '/app/Views/admin/index.php',
    '/admin/pages.php' => BASE_PATH . '/app/Views/admin/pages.php',
    '/admin/faqs.php' => BASE_PATH . '/app/Views/admin/faqs.php',
    '/admin/rag.php' => BASE_PATH . '/app/Views/admin/rag.php',
    '/api/pages.php' => BASE_PATH . '/app/Controllers/Api/pages.php',
    '/api/upload-video.php' => BASE_PATH . '/app/Controllers/Api/upload-video.php',
];

if (isset($routes[$path])) {
    require $routes[$path];
    exit;
}

http_response_code(404);
echo '404 Not Found';
