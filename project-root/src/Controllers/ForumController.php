<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Str;
use App\Core\View;
use App\Models\ForumRepository;
use App\Models\Page;
use Throwable;

final class ForumController
{
    public function index(): void
    {
        $pdo = Database::connection();
        $repository = new ForumRepository($pdo);
        $boards = $repository->boards();
        $boardSlug = is_string($_GET['board'] ?? null) ? trim($_GET['board']) : '';
        $selectedBoard = null;

        if ($boardSlug !== '') {
            $selectedBoard = $repository->boardBySlug($boardSlug);
            if ($selectedBoard === null) {
                (new ErrorController())->notFound();
                return;
            }
        }

        $data = Page::getData('forum') + [
            'boards' => $boards,
            'selectedBoard' => $selectedBoard,
            'threads' => $repository->threads($selectedBoard !== null ? (int) $selectedBoard['id'] : null),
        ];

        View::render('forum', $data);
    }

    public function thread(string $id): void
    {
        if (ctype_digit($id) !== true || (int) $id < 1) {
            (new ErrorController())->notFound();
            return;
        }

        $pdo = Database::connection();
        $repository = new ForumRepository($pdo);
        $thread = $repository->threadById((int) $id);

        if ($thread === null) {
            (new ErrorController())->notFound();
            return;
        }

        $repository->incrementViews((int) $thread['id']);
        $thread['views_count'] = (int) $thread['views_count'] + 1;

        $data = Page::getData('thread') + [
            'thread' => $thread,
            'posts' => $repository->posts((int) $thread['id']),
            'canReply' => Auth::check() && $thread['locked_at'] === null,
        ];
        $data['title'] = $thread['title'] . ' — Форум SysAdmin Notes';
        $data['breadcrumbs'] = [
            Page::HOME_LINK,
            ['url' => '/forum', 'label' => 'Форум'],
            ['label' => Str::limit((string) $thread['title'], 60)],
        ];

        View::render('thread', $data);
    }

    public function newThread(): void
    {
        Auth::requireLogin();

        $pdo = Database::connection();
        $repository = new ForumRepository($pdo);
        $boardSlug = is_string($_GET['board'] ?? null) ? trim($_GET['board']) : '';
        $board = $boardSlug !== '' ? $repository->boardBySlug($boardSlug) : null;

        $this->renderForm($repository, $board, [], []);
    }

    public function createThread(): void
    {
        Auth::requireLogin();

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите отправку.');
            header('Location: /forum/new');
            return;
        }

        $pdo = Database::connection();
        $repository = new ForumRepository($pdo);
        $boardId = (int) ($_POST['board_id'] ?? 0);
        $board = $repository->boardById($boardId);
        $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
        $content = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';

        $errors = [];
        if ($board === null) {
            $errors[] = 'Выберите существующий раздел.';
        }

        $titleLength = mb_strlen($title, 'UTF-8');
        if ($titleLength < 5 || $titleLength > 150) {
            $errors[] = 'Заголовок темы должен быть длиной от 5 до 150 символов.';
        }

        $contentLength = mb_strlen($content, 'UTF-8');
        if ($contentLength < 10 || $contentLength > 10000) {
            $errors[] = 'Сообщение должно быть длиной от 10 до 10000 символов.';
        }

        if ($errors !== []) {
            http_response_code(422);
            $this->renderForm($repository, $board, $errors, [
                'title' => $title,
                'content' => $content,
            ]);
            return;
        }

        try {
            $threadId = $repository->createThread($boardId, (int) Auth::id(), $title, $content);
            Auth::flash('success', 'Тема создана.');
            header('Location: /forum/thread/' . $threadId);
        } catch (Throwable $exception) {
            error_log('Create thread: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать тему.');
            header('Location: /forum/new?board=' . rawurlencode((string) $board['slug']));
        }
    }

    public function reply(): void
    {
        Auth::requireLogin();

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите отправку.');
            header('Location: /forum');
            return;
        }

        $threadId = (int) ($_POST['thread_id'] ?? 0);
        $content = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';

        $pdo = Database::connection();
        $repository = new ForumRepository($pdo);
        $thread = $repository->threadById($threadId);

        if ($thread === null) {
            (new ErrorController())->notFound();
            return;
        }

        if ($thread['locked_at'] !== null) {
            Auth::flash('error', 'Тема закрыта для ответов.');
            header('Location: /forum/thread/' . $threadId);
            return;
        }

        $length = mb_strlen($content, 'UTF-8');
        if ($length < 2 || $length > 10000) {
            Auth::flash('error', 'Ответ должен быть длиной от 2 до 10000 символов.');
            header('Location: /forum/thread/' . $threadId . '#reply');
            return;
        }

        try {
            $repository->createPost($threadId, (int) Auth::id(), $content);
            Auth::flash('success', 'Ответ добавлен.');
            header('Location: /forum/thread/' . $threadId . '#posts');
        } catch (Throwable $exception) {
            error_log('Create reply: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось добавить ответ.');
            header('Location: /forum/thread/' . $threadId . '#reply');
        }
    }

    private function renderForm(ForumRepository $repository, ?array $board, array $errors, array $old): void
    {
        $boards = $repository->boards();

        $data = Page::getData('forum_new') + [
            'boards' => $boards,
            'selectedBoard' => $board,
            'errors' => $errors,
            'old' => $old,
        ];

        View::render('forum_new', $data);
    }
}
