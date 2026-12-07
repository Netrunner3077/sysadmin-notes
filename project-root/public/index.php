<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\ChapterController;
use App\Controllers\ErrorController;
use App\Controllers\GalleryController;
use App\Controllers\HomeController;
use App\Controllers\PdoController;
use App\Controllers\SettingsController;
use App\Core\Router;
use App\Models\Chapter;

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
$chapterController = new ChapterController();

$router->get('/', (new HomeController())->index(...));
$router->get('/gallery', (new GalleryController())->index(...));
$router->get('/auth', (new AuthController())->index(...));
$router->get('/settings', (new SettingsController())->index(...));
$router->get('/pdo', (new PdoController())->index(...));

$router->redirect('/index.html', '/');
$router->redirect('/gallery.html', '/gallery');
$router->redirect('/auth.html', '/auth');
$router->redirect('/pdo.html', '/pdo');

foreach (Chapter::keys() as $key) {
    $path = '/' . $key;
    $router->get($path, static fn () => $chapterController->show($key));
    $router->redirect($path . '.html', $path);
}

header('Content-Type: text/html; charset=UTF-8');
$headRequest = $method === 'HEAD';
if ($headRequest) ob_start();

try {
    $router->dispatch($uri, $method, (new ErrorController())->notFound(...));
} finally {
    if ($headRequest) ob_end_clean();
}
