<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Cache;
use App\Core\Markdown;
use App\Core\View;
use App\Models\ChapterRepository;
use App\Models\CommentRepository;
use App\Models\Page;
use App\Models\ProgressRepository;
use App\Models\QuizRepository;
use PDO;

final class ChapterController
{
    private ChapterRepository $chapters;

    private CommentRepository $comments;

    private QuizRepository $quiz;

    private ProgressRepository $progress;

    private Markdown $markdown;

    private ErrorController $errors;

    public function __construct(PDO $pdo)
    {
        $this->chapters = new ChapterRepository($pdo);
        $this->comments = new CommentRepository($pdo);
        $this->quiz = new QuizRepository($pdo);
        $this->progress = new ProgressRepository($pdo);
        $this->markdown = new Markdown();
        $this->errors = new ErrorController();
    }

    public function show(string $slug): void
    {
        if (preg_match('~\A[a-z0-9-]{1,100}\z~', $slug) !== 1) {
            $this->errors->notFound();
            return;
        }

        $chapter = $this->chapters->findBySlug($slug, !Auth::isAdmin());

        if ($chapter === null) {
            $this->errors->notFound();
            return;
        }

        $cacheable = !Auth::check() && !Auth::hasFlashes();
        $cacheKey = 'chapter-' . $slug;

        if ($cacheable) {
            $cached = Cache::get($cacheKey);
            if ($cached !== null) {
                header('X-Cache: HIT');
                echo $cached;
                return;
            }
        }

        $rendered = $this->markdown->render((string) ($chapter['content'] ?? ''));
        $comments = $this->comments->forChapter((int) $chapter['id']);
        $quiz = $this->quiz->forChapter((int) $chapter['id']);
        $published = $this->chapters->published();
        $navigation = $this->chapters->nextPrevious($published, $slug);
        $userId = Auth::id();

        $data = Page::getData('chapter');
        $data['title'] = $chapter['title'] . ' — SysAdmin Notes';
        $data['description'] = $chapter['description'] ?? '';
        $data['breadcrumbs'] = [
            Page::HOME_LINK,
            ['url' => '/#part-' . $chapter['part'], 'label' => 'Часть ' . $chapter['part']],
            ['label' => $chapter['label']],
        ];
        $data['chapter'] = $chapter;
        $data['contentHtml'] = $rendered['html'];
        $data['toc'] = $rendered['toc'];
        $data['comments'] = $comments;
        $data['commentsCount'] = count($comments);
        $data['quiz'] = $quiz;
        $data['completed'] = $userId !== null
            && $this->progress->isCompleted($userId, (int) $chapter['id']);
        $data['previous'] = $navigation['previous'];
        $data['next'] = $navigation['next'];
        $data['canComment'] = Auth::check();
        $data['isAdmin'] = Auth::isAdmin();
        $data['showProgress'] = true;

        if ($cacheable) {
            $html = View::capture('chapter', $data);
            Cache::put($cacheKey, $html);
            header('X-Cache: MISS');
            echo $html;
            return;
        }

        View::render('chapter', $data);
    }

    public function comment(): void
    {
        Auth::requireLogin();

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите отправку.');
            header('Location: /');
            return;
        }

        $slug = is_string($_POST['slug'] ?? null) ? trim($_POST['slug']) : '';
        $content = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';

        if (preg_match('~\A[a-z0-9-]{1,100}\z~', $slug) !== 1) {
            $this->errors->notFound();
            return;
        }

        $chapter = $this->chapters->findBySlug($slug, !Auth::isAdmin());
        if ($chapter === null) {
            $this->errors->notFound();
            return;
        }

        $length = mb_strlen($content, 'UTF-8');
        if ($length < 2 || $length > 2000) {
            Auth::flash('error', 'Комментарий должен быть от 2 до 2000 символов.');
            header('Location: /' . rawurlencode($slug) . '#comments');
            return;
        }

        $this->comments->create((int) $chapter['id'], (int) Auth::id(), $content);
        Cache::forget('chapter-' . $slug);
        Auth::flash('success', 'Комментарий добавлен.');
        header('Location: /' . rawurlencode($slug) . '#comments');
    }

    public function quiz(): void
    {
        Auth::requireLogin();

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите отправку.');
            header('Location: /');
            return;
        }

        $slug = is_string($_POST['slug'] ?? null) ? trim($_POST['slug']) : '';
        if (preg_match('~\A[a-z0-9-]{1,100}\z~', $slug) !== 1) {
            $this->errors->notFound();
            return;
        }

        $chapter = $this->chapters->findBySlug($slug, !Auth::isAdmin());
        if ($chapter === null) {
            $this->errors->notFound();
            return;
        }

        $answers = $_POST['answers'] ?? [];
        if (!is_array($answers)) {
            $answers = [];
        }

        $result = $this->quiz->grade((int) $chapter['id'], $answers);

        if ($result['passed']) {
            $this->progress->markCompleted((int) Auth::id(), (int) $chapter['id']);
            Cache::forget('chapter-' . $slug);
            Auth::flash('success', 'Все ответы верны. Глава отмечена как изученная.');
        } else {
            Auth::flash(
                'error',
                'Правильных ответов: ' . $result['score'] . ' из ' . $result['total'] . '. Попробуйте ещё раз.',
            );
        }

        header('Location: /' . rawurlencode($slug) . '#quiz');
    }
}
