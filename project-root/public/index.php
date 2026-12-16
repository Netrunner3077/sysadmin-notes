<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\AvatarController;
use App\Controllers\ChapterController;
use App\Controllers\ErrorController;
use App\Controllers\ForumController;
use App\Controllers\GalleryController;
use App\Controllers\HomeController;
use App\Controllers\PdoController;
use App\Controllers\SettingsController;
use App\Controllers\SitemapController;
use App\Core\Database;
use App\Core\Router;
use Closure;
use Throwable;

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

$authController = static fn (): AuthController => new AuthController(Database::connection());
$chapterController = static fn (): ChapterController => new ChapterController(Database::connection());
$forumController = static fn (): ForumController => new ForumController(Database::connection());
$adminController = static fn (): AdminController => new AdminController(Database::connection());
$settingsController = static fn (): SettingsController => new SettingsController(Database::connection());
$homeController = static fn (): HomeController => new HomeController(Database::connection());
$pdoController = static fn (): PdoController => new PdoController(Database::connection());
$sitemapController = static fn (): SitemapController => new SitemapController(Database::connection());
$avatarController = new AvatarController();

$action = static function (Closure $controller, string $method): Closure {
    return static function (...$arguments) use ($controller, $method): void {
        $instance = $controller();
        $instance->$method(...$arguments);
    };
};

$router->get('/', static function () use ($homeController): void {
    try {
        $controller = $homeController();
    } catch (Throwable $exception) {
        error_log('Home page: ' . $exception->getMessage());
        http_response_code(503);
        echo '<h1>Сервис временно недоступен</h1>';
        return;
    }

    $controller->index();
});
$router->get('/gallery', (new GalleryController())->index(...));
$router->get('/auth', $action($authController, 'index'));
$router->post('/auth/login', $action($authController, 'login'));
$router->post('/auth/register', $action($authController, 'register'));
$router->post('/auth/logout', $action($authController, 'logout'));
$router->get('/settings', $action($settingsController, 'index'));
$router->post('/settings/profile', $action($settingsController, 'updateProfile'));
$router->post('/settings/password', $action($settingsController, 'updatePassword'));
$router->post('/settings/avatar/delete', $action($settingsController, 'deleteAvatar'));
$router->post('/settings/cache/clear', $action($settingsController, 'clearCache'));
$router->get('/pdo', static function () use ($pdoController): void {
    try {
        $pdoController()->index();
    } catch (Throwable $exception) {
        PdoController::connectionFailed($exception);
    }
});
$router->get('/forum', $action($forumController, 'index'));
$router->get('/forum/new', $action($forumController, 'newThread'));
$router->post('/forum/new', $action($forumController, 'createThread'));
$router->get('/forum/thread/{id}', $action($forumController, 'thread'));
$router->post('/forum/reply', $action($forumController, 'reply'));
$router->get('/admin', $action($adminController, 'index'));
$router->get('/admin/chapter/new', $action($adminController, 'createChapter'));
$router->get('/admin/chapter/{id}', $action($adminController, 'editChapter'));
$router->post('/admin/chapter/save', $action($adminController, 'saveChapter'));
$router->post('/admin/board', $action($adminController, 'createBoard'));
$router->get('/avatar/{file}', $avatarController->show(...));
$router->get('/sitemap.xml', static function () use ($sitemapController): void {
    try {
        $controller = $sitemapController();
    } catch (Throwable $exception) {
        error_log('Sitemap: ' . $exception->getMessage());
        http_response_code(503);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Sitemap temporarily unavailable.';
        return;
    }

    $controller->index();
});
$router->post('/chapter/comment', $action($chapterController, 'comment'));
$router->post('/chapter/quiz', $action($chapterController, 'quiz'));

$router->redirect('/index.html', '/');
$router->redirect('/gallery.html', '/gallery');
$router->redirect('/auth.html', '/auth');
$router->redirect('/pdo.html', '/pdo');
$router->redirect('/forum.html', '/forum');
$router->redirect('/settings.html', '/settings');
$router->redirect('/admin.html', '/admin');
$router->get('/{slug}.html', static function (string $slug): void {
    $destination = '/' . rawurlencode($slug);
    $query = $_SERVER['QUERY_STRING'] ?? '';
    if ($query !== '' && strpbrk($query, "\r\n") === false) {
        $destination .= '?' . $query;
    }
    header('Location: ' . $destination, true, 301);
});
$router->get('/{slug}', $action($chapterController, 'show'));

header('Content-Type: text/html; charset=UTF-8');
$headRequest = $method === 'HEAD';
if ($headRequest) {
    ob_start();
}

try {
    $router->dispatch($uri, $method, (new ErrorController())->notFound(...));
} finally {
    if ($headRequest) {
        ob_end_clean();
    }
}
