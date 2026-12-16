<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Cache;
use App\Core\View;
use App\Models\ChapterRepository;
use App\Models\Page;
use PDO;
use Throwable;

final class HomeController
{
    private ChapterRepository $chapters;

    public function __construct(PDO $pdo)
    {
        $this->chapters = new ChapterRepository($pdo);
    }

    public function index(): void
    {
        $cacheable = !\App\Core\Auth::check() && !\App\Core\Auth::hasFlashes();

        if ($cacheable) {
            $cached = Cache::get('home');
            if ($cached !== null) {
                header('X-Cache: HIT');
                echo $cached;
                return;
            }
        }

        try {
            $chapters = $this->chapters->published();
        } catch (Throwable $exception) {
            error_log('Home page: ' . $exception->getMessage());
            http_response_code(503);
            echo '<h1>Сервис временно недоступен</h1>';
            return;
        }

        $data = Page::getData('home') + [
            'chapters' => $chapters,
            'chapterCount' => count($chapters),
        ];

        if ($cacheable) {
            $html = View::capture('home', $data);
            Cache::put('home', $html);
            header('X-Cache: MISS');
            echo $html;
            return;
        }

        View::render('home', $data);
    }
}
