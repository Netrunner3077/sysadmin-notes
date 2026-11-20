<?php

declare(strict_types=1);

use App\Controllers\PageController;
use App\Core\Router;

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (PHP_SAPI === 'cli-server') {
    $path = rawurldecode(explode('?', $uri, 2)[0]);
    $assetPattern = '~\A/(?:css|js|img)/(?:[\w-]+/)*[\w-][\w.-]*\.(?:css|js|jpe?g|png|webp|gif|svg|ico|woff2?|ttf|eot)\z~i';
    if (preg_match($assetPattern, $path) && is_file(__DIR__ . $path)) {
        return false;
    }
}

require dirname(__DIR__) . '/src/autoload.php';

$router = new Router();
$controller = new PageController();
$pages = [
    '/' => $controller->home(...),
    '/intro' => $controller->intro(...),
    '/os' => $controller->os(...),
    '/networks' => $controller->networks(...),
    '/tools' => $controller->tools(...),
    '/security' => $controller->security(...),
    '/backup' => $controller->backup(...),
    '/virtualization' => $controller->virtualization(...),
    '/automation' => $controller->automation(...),
    '/resources' => $controller->resources(...),
    '/gallery' => $controller->gallery(...),
    '/auth' => $controller->auth(...),
];

foreach ($pages as $path => $handler) {
    $router->get($path, $handler);
    $router->redirect(($path === '/' ? '/index' : $path) . '.html', $path);
}
$router->get('/settings', $controller->settings(...));

header('Content-Type: text/html; charset=UTF-8');
$headRequest = $method === 'HEAD';
if ($headRequest) ob_start();

try {
    $router->dispatch($uri, $method, $controller->notFound(...));
} finally {
    if ($headRequest) ob_end_clean();
}
