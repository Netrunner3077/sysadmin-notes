<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\AvatarStorage;
use App\Core\Cache;
use App\Core\View;
use App\Models\Page;
use App\Models\StatsRepository;
use App\Models\UserRepository;
use PDO;
use RuntimeException;
use Throwable;

final class SettingsController
{
    private const TABS = ['profile', 'security', 'developer'];

    private UserRepository $users;

    private StatsRepository $stats;

    public function __construct(PDO $pdo)
    {
        $this->users = new UserRepository($pdo);
        $this->stats = new StatsRepository($pdo);
    }

    public function index(): void
    {
        Auth::requireLogin();

        $user = $this->currentUser();
        $tab = is_string($_GET['tab'] ?? null) && in_array($_GET['tab'], self::TABS, true)
            ? $_GET['tab']
            : 'profile';

        $data = Page::getData('settings') + [
            'user' => $user,
            'tab' => $tab,
            'stats' => null,
            'cacheCount' => Cache::count(),
        ];

        if ($tab === 'developer') {
            $data['stats'] = $this->stats->summary();
        }

        View::render('settings', $data);
    }

    public function updateProfile(): void
    {
        Auth::requireLogin();
        $this->verifyCsrf('/settings?tab=profile');

        $user = $this->currentUser();
        $username = is_string($_POST['username'] ?? null)
            ? mb_strtolower(trim($_POST['username']), 'UTF-8')
            : '';
        $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
        $email = is_string($_POST['email'] ?? null) ? mb_strtolower(trim($_POST['email']), 'UTF-8') : '';
        $bio = is_string($_POST['bio'] ?? null) ? trim($_POST['bio']) : '';

        $error = $this->validateProfile($username, $name, $email, $bio);
        if ($error !== null) {
            Auth::flash('error', $error);
            header('Location: /settings?tab=profile');
            return;
        }

        try {
            if ($this->users->usernameExists($username, (int) $user['id'])) {
                Auth::flash('error', 'Этот логин уже занят.');
                header('Location: /settings?tab=profile');
                return;
            }
            if ($this->users->emailExists($email, (int) $user['id'])) {
                Auth::flash('error', 'Этот email уже используется.');
                header('Location: /settings?tab=profile');
                return;
            }

            $newAvatar = null;
            if (isset($_FILES['avatar']) && is_array($_FILES['avatar'])) {
                $errorCode = (int) ($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE);
                if ($errorCode !== UPLOAD_ERR_NO_FILE) {
                    $newAvatar = AvatarStorage::store($_FILES['avatar'], (int) $user['id']);
                }
            }

            $this->users->updateProfile(
                (int) $user['id'],
                $username,
                $name,
                $email,
                $email !== (string) $user['email'],
            );
            $this->users->updateBio((int) $user['id'], $bio);

            if ($newAvatar !== null) {
                $this->users->updateAvatar((int) $user['id'], $newAvatar);
                AvatarStorage::delete($user['avatar_path'] !== null ? (string) $user['avatar_path'] : null);
            }

            $updated = $this->users->findById((int) $user['id']);
            if ($updated !== null) {
                Auth::refresh($updated);
            }

            Auth::flash('success', 'Профиль обновлён.');
        } catch (RuntimeException $exception) {
            Auth::flash('error', $exception->getMessage());
        } catch (Throwable $exception) {
            error_log('Profile update: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось сохранить профиль.');
        }

        header('Location: /settings?tab=profile');
    }

    public function updatePassword(): void
    {
        Auth::requireLogin();
        $this->verifyCsrf('/settings?tab=security');

        $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $confirmation = is_string($_POST['password_confirmation'] ?? null)
            ? $_POST['password_confirmation']
            : '';

        if ($current === '' || $password === '' || $confirmation === '') {
            Auth::flash('error', 'Заполните все поля смены пароля.');
            header('Location: /settings?tab=security');
            return;
        }

        if ($password !== $confirmation) {
            Auth::flash('error', 'Новый пароль и подтверждение не совпадают.');
            header('Location: /settings?tab=security');
            return;
        }

        if (mb_strlen($password, 'UTF-8') < 8 || mb_strlen($password, 'UTF-8') > 72) {
            Auth::flash('error', 'Пароль должен быть длиной от 8 до 72 символов.');
            header('Location: /settings?tab=security');
            return;
        }

        if (preg_match('~[A-Za-z]~', $password) !== 1 || preg_match('~\d~', $password) !== 1) {
            Auth::flash('error', 'Пароль должен содержать хотя бы одну букву и одну цифру.');
            header('Location: /settings?tab=security');
            return;
        }

        try {
            $credentials = $this->users->findCredentials((int) Auth::id());
            if ($credentials === null || !password_verify($current, (string) $credentials['password_hash'])) {
                Auth::flash('error', 'Текущий пароль указан неверно.');
                header('Location: /settings?tab=security');
                return;
            }

            $this->users->updatePassword((int) $credentials['id'], password_hash($password, PASSWORD_DEFAULT));
            Auth::flash('success', 'Пароль изменён.');
        } catch (Throwable $exception) {
            error_log('Password update: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось изменить пароль.');
        }

        header('Location: /settings?tab=security');
    }

    public function deleteAvatar(): void
    {
        Auth::requireLogin();
        $this->verifyCsrf('/settings?tab=profile');

        $user = $this->currentUser();

        try {
            $this->users->updateAvatar((int) $user['id'], null);
            AvatarStorage::delete($user['avatar_path'] !== null ? (string) $user['avatar_path'] : null);
            $updated = $this->users->findById((int) $user['id']);
            if ($updated !== null) {
                Auth::refresh($updated);
            }
            Auth::flash('success', 'Аватар удалён.');
        } catch (Throwable $exception) {
            error_log('Avatar delete: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось удалить аватар.');
        }

        header('Location: /settings?tab=profile');
    }

    public function clearCache(): void
    {
        Auth::requireAdmin();
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела.');
            header('Location: /settings?tab=developer');
            return;
        }

        Cache::clear();
        Auth::flash('success', 'Кэш страниц очищен.');
        header('Location: /settings?tab=developer');
    }

    private function currentUser(): array
    {
        $user = $this->users->findById((int) Auth::id());
        if ($user === null) {
            Auth::logout();
            Auth::flash('error', 'Аккаунт не найден.');
            header('Location: /auth');
            exit;
        }

        return $user;
    }

    private function validateProfile(string $username, string $name, string $email, string $bio): ?string
    {
        if (preg_match('~\A[a-z0-9_]{3,30}\z~', $username) !== 1) {
            return 'Логин: от 3 до 30 символов, только латинские буквы, цифры и подчёркивание.';
        }

        if (mb_strlen($name, 'UTF-8') < 2 || mb_strlen($name, 'UTF-8') > 100) {
            return 'Имя должно быть длиной от 2 до 100 символов.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email, 'UTF-8') > 255) {
            return 'Введите корректный email.';
        }

        if (mb_strlen($bio, 'UTF-8') > 500) {
            return 'Описание профиля не должно превышать 500 символов.';
        }

        return null;
    }

    private function verifyCsrf(string $redirect): void
    {
        if (Auth::verifyCsrf()) {
            return;
        }

        Auth::flash('error', 'Сессия устарела. Повторите действие.');
        header('Location: ' . $redirect);
        exit;
    }
}
