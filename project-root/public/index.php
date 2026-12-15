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
$authController = new AuthController();
$chapterController = new ChapterController();
$forumController = new ForumController();
$adminController = static fn (): AdminController => new AdminController(Database::connection());
$settingsController = new SettingsController();
$avatarController = new AvatarController();

$router->get('/', (new HomeController())->index(...));
$router->get('/gallery', (new GalleryController())->index(...));
$router->get('/auth', $authController->index(...));
$router->post('/auth/login', $authController->login(...));
$router->post('/auth/register', $authController->register(...));
$router->post('/auth/logout', $authController->logout(...));
$router->get('/settings', $settingsController->index(...));
$router->post('/settings/profile', $settingsController->updateProfile(...));
$router->post('/settings/password', $settingsController->updatePassword(...));
$router->post('/settings/avatar/delete', $settingsController->deleteAvatar(...));
$router->post('/settings/cache/clear', $settingsController->clearCache(...));
$router->get('/pdo', (new PdoController())->index(...));
$router->get('/forum', $forumController->index(...));
$router->get('/forum/new', $forumController->newThread(...));
$router->post('/forum/new', $forumController->createThread(...));
$router->get('/forum/thread/{id}', $forumController->thread(...));
$router->post('/forum/reply', $forumController->reply(...));
$router->get('/admin', static function () use ($adminController): void {
    $adminController()->index();
});
$router->get('/admin/chapter/new', static function () use ($adminController): void {
    $adminController()->createChapter();
});
$router->get('/admin/chapter/{id}', static function (string $id) use ($adminController): void {
    $adminController()->editChapter($id);
});
$router->post('/admin/chapter/save', static function () use ($adminController): void {
    $adminController()->saveChapter();
});
$router->post('/admin/board', static function () use ($adminController): void {
    $adminController()->createBoard();
});
$router->get('/avatar/{file}', $avatarController->show(...));
$router->get('/sitemap.xml', (new SitemapController())->index(...));
$router->post('/chapter/comment', $chapterController->comment(...));
$router->post('/chapter/quiz', $chapterController->quiz(...));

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
$router->get('/{slug}', $chapterController->show(...));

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
