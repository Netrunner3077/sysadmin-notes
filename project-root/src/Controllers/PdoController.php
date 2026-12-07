<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Models\ChapterRepository;
use App\Models\Page;
use App\Models\StatsRepository;
use PDO;
use Throwable;

/**
 * Учебная страница PDO: подключение, выборка, поиск и один параметр.
 *
 * Страница предназначена для локальной проверки и не является
 * частью публичной навигации курса.
 */
final class PdoController
{
    public function index(): void
    {
        $data = Page::getData('pdo') + [
            'chapters' => [],
            'stats' => [
                'users' => 0,
                'chapters' => 0,
                'threads' => 0,
                'posts' => 0,
                'comments' => 0,
            ],
            'search' => '',
            'searchResults' => [],
            'selectedChapter' => null,
            'lookupError' => null,
            'databaseName' => '',
            'serverVersion' => '',
            'driverName' => '',
            'clientVersion' => '',
            'connectionStatus' => '',
            'error' => null,
            'exampleCode' => <<<'PHP'
$statement = $pdo->prepare(
    'SELECT id, slug, title
     FROM chapters
     WHERE slug = :slug
     LIMIT 1'
);
$statement->execute(['slug' => $slug]);
$chapter = $statement->fetch();
PHP,
        ];

        $query = $_GET['q'] ?? '';
        $search = is_string($query) ? trim($query) : '';
        if (strlen($search) > 100) {
            $search = preg_replace('/^(.{0,100}).*$/us', '$1', $search) ?? '';
        }
        $data['search'] = $search;

        $rawSlug = $_GET['slug'] ?? '';
        $slug = is_string($rawSlug) ? trim($rawSlug) : '';
        if ($slug !== '' && preg_match('/\A[a-z0-9-]{1,100}\z/', $slug) !== 1) {
            $data['lookupError'] = 'Некорректный slug главы.';
            $slug = '';
        }

        try {
            $pdo = Database::connection();
            $chapters = new ChapterRepository($pdo);
            $stats = new StatsRepository($pdo);

            $databaseStatement = $pdo->prepare('SELECT DATABASE()');
            $databaseStatement->execute();
            $data['databaseName'] = (string) $databaseStatement->fetchColumn();
            $data['serverVersion'] = (string) $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
            $data['driverName'] = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
            $data['clientVersion'] = (string) $pdo->getAttribute(PDO::ATTR_CLIENT_VERSION);
            $data['connectionStatus'] = (string) $pdo->getAttribute(PDO::ATTR_CONNECTION_STATUS);
            $data['chapters'] = $chapters->published();
            $data['stats'] = $stats->summary();

            if ($search !== '') {
                $data['searchResults'] = $chapters->search($search);
            }

            if ($slug !== '') {
                $data['selectedChapter'] = $chapters->findBySlug($slug);
                if ($data['selectedChapter'] === null) {
                    $data['lookupError'] = 'Глава с таким slug не найдена.';
                }
            }
        } catch (Throwable $exception) {
            http_response_code(503);
            $data['error'] = 'Не удалось получить данные из базы. Проверьте .env, '
                . 'запустите docker compose ps и bin/check-db.php.';
            error_log('PDO demo: ' . $exception->getMessage());
        }

        View::render('pdo', $data);
    }
}
