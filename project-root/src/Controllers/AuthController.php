<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\Page;
use App\Models\UserRepository;
use PDO;
use PDOException;
use Throwable;

final class AuthController
{
    private UserRepository $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new UserRepository($pdo);
    }

    public function index(): void
    {
        if (Auth::check()) {
            header('Location: /settings');

            return;
        }

        View::render('auth', Page::getData('auth'));
    }

    public function login(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите вход.');
            header('Location: /auth#login');
            return;
        }

        $login = is_string($_POST['login'] ?? null)
            ? mb_strtolower(trim($_POST['login']), 'UTF-8')
            : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if ($login === '' || $password === '') {
            Auth::flash('error', 'Введите логин и пароль.');
            header('Location: /auth#login');
            return;
        }

        try {
            $user = $this->users->findByLogin($login);
        } catch (Throwable $exception) {
            error_log('Login: ' . $exception->getMessage());
            Auth::flash('error', 'База данных временно недоступна.');
            header('Location: /auth#login');
            return;
        }

        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            Auth::flash('error', 'Неверный логин или пароль.');
            header('Location: /auth#login');
            return;
        }

        if ($user['blocked_at'] !== null) {
            Auth::flash('error', 'Аккаунт заблокирован. Обратитесь к администратору.');
            header('Location: /auth#login');
            return;
        }

        $this->users->touchLogin((int) $user['id']);
        Auth::login($user);
        Auth::flash('success', 'Вы вошли в аккаунт.');

        if (($user['role'] ?? '') === 'admin') {
            header('Location: /admin');
            return;
        }

        header('Location: /settings');
    }

    public function register(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Сессия устарела. Повторите регистрацию.');
            header('Location: /auth#register');
            return;
        }

        $username = is_string($_POST['username'] ?? null)
            ? mb_strtolower(trim($_POST['username']), 'UTF-8')
            : '';
        $name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
        $email = is_string($_POST['email'] ?? null) ? mb_strtolower(trim($_POST['email']), 'UTF-8') : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $agreed = isset($_POST['agree']);

        if (!$agreed) {
            Auth::flash('error', 'Подтвердите согласие с условиями использования.');
            header('Location: /auth#register');
            return;
        }

        $error = $this->validateRegistration($username, $name, $email, $password);
        if ($error !== null) {
            Auth::flash('error', $error);
            header('Location: /auth#register');
            return;
        }

        try {
            if ($this->users->usernameExists($username)) {
                Auth::flash('error', 'Этот логин уже занят.');
                header('Location: /auth#register');
                return;
            }
            if ($this->users->emailExists($email)) {
                Auth::flash('error', 'Этот email уже зарегистрирован.');
                header('Location: /auth#register');
                return;
            }

            $userId = $this->users->create($username, $name, $email, password_hash($password, PASSWORD_DEFAULT));
            $user = $this->users->findById($userId);
            if ($user === null) {
                throw new \RuntimeException('Не удалось прочитать созданного пользователя.');
            }

            Auth::login($user);
            Auth::flash('success', 'Аккаунт создан. Добро пожаловать!');
            header('Location: /settings');
        } catch (PDOException $exception) {
            error_log('Register: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать аккаунт: логин или email уже используются.');
            header('Location: /auth#register');
        } catch (Throwable $exception) {
            error_log('Register: ' . $exception->getMessage());
            Auth::flash('error', 'Не удалось создать аккаунт. Попробуйте позже.');
            header('Location: /auth#register');
        }
    }

    public function logout(): void
    {
        if (!Auth::verifyCsrf()) {
            Auth::flash('error', 'Не удалось завершить сеанс.');
            header('Location: /');
            return;
        }

        Auth::logout();
        Auth::flash('success', 'Вы вышли из аккаунта.');
        header('Location: /');
    }

    private function validateRegistration(string $username, string $name, string $email, string $password): ?string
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

        if (mb_strlen($password, 'UTF-8') < 8 || mb_strlen($password, 'UTF-8') > 72) {
            return 'Пароль должен быть длиной от 8 до 72 символов.';
        }

        if (preg_match('~[A-Za-z]~', $password) !== 1 || preg_match('~\d~', $password) !== 1) {
            return 'Пароль должен содержать хотя бы одну букву и одну цифру.';
        }

        return null;
    }
}
