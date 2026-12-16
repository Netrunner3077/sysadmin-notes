<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Cache;
use App\Core\Str;
use App\Core\View;
use App\Models\ChapterRepository;
use App\Models\ForumRepository;
use App\Models\Page;
use App\Models\StatsRepository;
use PDO;
use Throwable;

final class AdminController
{
    private ChapterRepository $chapters;

    private ForumRepository $forums;

    private StatsRepository $stats;

    private ErrorController $errors;

    public function __construct(PDO $pdo)
    {
        $this->chapters = new ChapterRepository($pdo);
        $this->forums = new ForumRepository($pdo);
        $this->stats = new StatsRepository($pdo);
        $this->errors = new ErrorController();
    }

    public function index(): void
    {
        Auth::requireAdmin();

        View::render('admin', Page::getData('admin') + [
            'chapters' => $this->chapters->all(),
            'boards' => $this->forums->boards(),
            'stats' => $this->stats->summary(),
        ]);
    }

    public function createChapter(): void
    {
        Auth::requireAdmin();

        $this->renderForm([
            'id' => 0,
            'slug' => '',
            'title' => '',
            'part' => 1,
            'label' => '',
            'description' => '',
            'content' => '',
            'sort_order' => 1,
            'published_at' => gmdate('Y-m-d H:i:s'),
        ]);
    }

    public function editChapter(string $id): void
    {
        Auth::requireAdmin();

        if (ctype_digit($id) !== true || (int) $id < 1) {
            $this->errors->notFound();
            return;
        }

        $chapter = $this->chapters->findById((int) $id);
        if ($chapter === null) {
            $this->errors->notFound();
            return;
        }

        $this->renderForm($chapter);
    }

    public function saveChapter(): void
    {
        Auth::requireAdmin();

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите сохранение.');
            header('Location: /admin');
            return;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->chapters->findById($id) : null;

        if ($id > 0 && $existing === null) {
            $this->errors->notFound();
            return;
        }

        $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
        $slug = is_string($_POST['slug'] ?? null)
            ? mb_strtolower(trim($_POST['slug']), 'UTF-8')
            : '';
        $label = is_string($_POST['label'] ?? null) ? trim($_POST['label']) : '';
        $description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';
        $content = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';
        $part = (int) ($_POST['part'] ?? 0);
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $published = isset($_POST['published']);
        $publishedAt = $published
            ? ($existing['published_at'] ?? gmdate('Y-m-d H:i:s'))
            : null;

        if ($slug === '') {
            $slug = Str::slug($title, 'chapter');
        }

        $errors = [];
        if (mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 255) {
            $errors[] = 'Название главы должно быть длиной от 3 до 255 символов.';
        }
        if (preg_match('~\A[a-z0-9-]{1,100}\z~', $slug) !== 1) {
            $errors[] = 'Slug: только строчные латинские буквы, цифры и дефис.';
        } elseif ($this->chapters->slugExists($slug, $id > 0 ? $id : null)) {
            $errors[] = 'Глава с таким slug уже существует.';
        }
        if ($part < 1 || $part > 3) {
            $errors[] = 'Часть должна быть от 1 до 3.';
        }
        if (mb_strlen($label, 'UTF-8') < 2 || mb_strlen($label, 'UTF-8') > 255) {
            $errors[] = 'Короткое название должно быть длиной от 2 до 255 символов.';
        }
        if (mb_strlen($description, 'UTF-8') > 500) {
            $errors[] = 'Описание не должно превышать 500 символов.';
        }
        if (mb_strlen($content, 'UTF-8') > 500000) {
            $errors[] = 'Содержимое главы слишком большое.';
        }
        if ($sortOrder < 0 || $sortOrder > 999) {
            $errors[] = 'Порядок сортировки должен быть от 0 до 999.';
        }

        $form = [
            'id' => $id,
            'slug' => $slug,
            'title' => $title,
            'part' => $part,
            'label' => $label,
            'description' => $description,
            'content' => $content,
            'sort_order' => $sortOrder,
            'published_at' => $publishedAt,
        ];

        if ($errors !== []) {
            http_response_code(422);
            $this->renderForm($form, $errors);
            return;
        }

        try {
            if ($id > 0) {
                $this->chapters->update($id, $form);
                Auth::flash('success', 'Глава обновлена.');
            } else {
                $this->chapters->create($form);
                Auth::flash('success', 'Глава создана.');
            }
            Cache::clear();
        } catch (Throwable $exception) {
            error_log('Save chapter: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось сохранить главу.');
        }

        header('Location: /admin');
    }

    public function createBoard(): void
    {
        Auth::requireAdmin();

        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите сохранение.');
            header('Location: /admin#boards');
            return;
        }

        $title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
        $slug = is_string($_POST['slug'] ?? null)
            ? mb_strtolower(trim($_POST['slug']), 'UTF-8')
            : '';
        $description = is_string($_POST['description'] ?? null) ? trim($_POST['description']) : '';
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);

        if ($slug === '') {
            $slug = Str::slug($title, 'board');
        }

        $errors = [];
        if (mb_strlen($title, 'UTF-8') < 2 || mb_strlen($title, 'UTF-8') > 100) {
            $errors[] = 'Название раздела должно быть длиной от 2 до 100 символов.';
        }
        if (preg_match('~\A[a-z0-9-]{1,100}\z~', $slug) !== 1) {
            $errors[] = 'Slug раздела содержит недопустимые символы.';
        }
        if (mb_strlen($description, 'UTF-8') > 500) {
            $errors[] = 'Описание раздела не должно превышать 500 символов.';
        }
        if ($sortOrder < 0 || $sortOrder > 999) {
            $errors[] = 'Порядок сортировки должен быть от 0 до 999.';
        }

        try {
            if ($this->forums->boardSlugExists($slug)) {
                $errors[] = 'Раздел с таким slug уже существует.';
            }

            if ($errors !== []) {
                Auth::flash('error', implode(' ', $errors));
                header('Location: /admin#boards');
                return;
            }

            $this->forums->createBoard($slug, $title, $description, $sortOrder);
            Auth::flash('success', 'Раздел форума создан.');
        } catch (Throwable $exception) {
            error_log('Create board: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать раздел.');
        }

        header('Location: /admin#boards');
    }

    private function renderForm(array $chapter, array $errors = []): void
    {
        $data = Page::getData('admin_chapter') + [
            'chapter' => $chapter,
            'errors' => $errors,
        ];
        $data['title'] = ((int) ($chapter['id'] ?? 0) > 0 ? 'Редактор: ' : 'Новая глава: ')
            . ($chapter['label'] !== '' ? $chapter['label'] : 'без названия')
            . ' — SysAdmin Notes';

        View::render('admin_chapter', $data);
    }
}

