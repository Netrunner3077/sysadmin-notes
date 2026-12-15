<?php

use App\Core\Auth;

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
?>
<section class="section auth-section">
    <h1 class="section-title">Личный кабинет</h1>
    <p class="section-text">
        Войдите, чтобы сохранять прогресс, проходить тесты, комментировать главы
        и общаться на форуме.
    </p>

    <nav class="auth-switch" aria-label="Режим формы">
        <a class="auth-switch-link" href="#login">Вход</a>
        <a class="auth-switch-link" href="#register">Регистрация</a>
    </nav>

    <div class="auth-panel" id="login">
        <form class="form" action="/auth/login" method="post" id="login-form">
            <?= Auth::csrfField() ?>
            <div class="form-group">
                <label class="form-label" for="login-login">Логин или email</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-10 5L2 7"/>
                    </svg>
                    <input class="form-input form-input-icon" type="text" id="login-login" name="login"
                        placeholder="admin или admin@example.com" autocomplete="username" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="login-password">Пароль</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input class="form-input form-input-icon form-input-with-toggle" type="password"
                        id="login-password" name="password" placeholder="Не менее 8 символов"
                        autocomplete="current-password" minlength="8" required>
                    <button class="form-toggle-password" type="button" aria-controls="login-password"
                        aria-label="Показать пароль" hidden>
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path class="form-eye-slash" d="m3 3 18 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button class="btn btn-primary form-submit" type="submit">Войти</button>
        </form>

        <p class="note auth-demo-note">
            Демо-аккаунты: <code>admin@example.com / Admin123!</code>,
            <code>user@example.com / User1234!</code>.
        </p>
    </div>

    <div class="auth-panel" id="register">
        <form class="form" action="/auth/register" method="post" id="register-form">
            <?= Auth::csrfField() ?>
            <div class="form-group">
                <label class="form-label" for="reg-username">Логин</label>
                <input class="form-input" type="text" id="reg-username" name="username"
                    placeholder="Например, student_01" autocomplete="username" minlength="3" maxlength="30"
                    pattern="[a-z0-9_]{3,30}" required>
                <span class="form-help">3–30 символов: латинские буквы, цифры и подчёркивание.</span>
            </div>

            <div class="form-group">
                <label class="form-label" for="reg-name">Имя</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M4 21v-2a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v2"/>
                    </svg>
                    <input class="form-input form-input-icon" type="text" id="reg-name" name="name"
                        placeholder="Как к вам обращаться" autocomplete="name" minlength="2" maxlength="100" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="reg-email">Email</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-10 5L2 7"/>
                    </svg>
                    <input class="form-input form-input-icon" type="email" id="reg-email" name="email"
                        placeholder="student@example.com" autocomplete="email" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="reg-password">Пароль</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input class="form-input form-input-icon form-input-with-toggle" type="password"
                        id="reg-password" name="password" placeholder="Буквы и цифры, от 8 символов"
                        autocomplete="new-password" minlength="8" maxlength="72" required>
                    <button class="form-toggle-password" type="button" aria-controls="reg-password"
                        aria-label="Показать пароль" hidden>
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path class="form-eye-slash" d="m3 3 18 18"/>
                        </svg>
                    </button>
                </div>
                <span class="form-help">Минимум 8 символов, хотя бы одна буква и одна цифра.</span>
            </div>

            <div class="form-group form-group-inline">
                <input class="form-checkbox" type="checkbox" id="agree" name="agree" required>
                <label class="form-label form-label-checkbox" for="agree">
                    Согласен с условиями использования
                </label>
            </div>

            <button class="btn btn-primary form-submit" type="submit">Создать аккаунт</button>
        </form>
    </div>
</section>
