<section class="section auth-section">
    <h1 class="section-title">Вход в личный кабинет</h1>
    <p class="section-text">
        Формы работают в деморежиме. Для проверки можно использовать вымышленные данные.
    </p>

    <nav class="auth-switch" aria-label="Режим формы">
        <a class="auth-switch-link" href="#login">Вход</a>
        <a class="auth-switch-link" href="#register">Регистрация</a>
    </nav>
    <p class="note auth-script-note">Для проверки формы в деморежиме требуется JavaScript.</p>

    <div class="auth-panel" id="login">
        <form class="form" action="#" method="post" id="login-form">
            <input type="hidden" name="_csrf" value="">
            <div class="form-group">
                <label class="form-label" for="login-email">Email</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-10 5L2 7"/>
                    </svg>
                    <input class="form-input form-input-icon" type="email" id="login-email" name="login-email"
                        placeholder="admin@example.com" autocomplete="email" required
                        aria-describedby="login-email-error">
                </div>
                <span class="form-error" id="login-email-error" data-message="Введите корректный email"></span>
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
                        id="login-password" name="login-password" placeholder="Не менее 8 символов"
                        autocomplete="current-password" minlength="8" required
                        aria-describedby="login-password-error">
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
                <span class="form-error" id="login-password-error"
                    data-message="Пароль должен быть не короче 8 символов"></span>
            </div>

            <div class="form-group form-group-inline">
                <input class="form-checkbox" type="checkbox" id="remember" name="remember">
                <label class="form-label form-label-checkbox" for="remember">Запомнить меня</label>
            </div>

            <button class="btn btn-primary form-submit" type="submit" disabled>Войти</button>
            <p class="form-status" role="status" aria-live="polite"></p>
        </form>
    </div>

    <div class="auth-panel" id="register">
        <form class="form" action="#" method="post" id="register-form">
            <input type="hidden" name="_csrf" value="">
            <div class="form-group">
                <label class="form-label" for="reg-name">Имя</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M4 21v-2a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v2"/>
                    </svg>
                    <input class="form-input form-input-icon" type="text" id="reg-name" name="reg-name"
                        placeholder="Как к вам обращаться" autocomplete="name" minlength="2" required
                        aria-describedby="reg-name-error">
                </div>
                <span class="form-error" id="reg-name-error"
                    data-message="Имя должно содержать минимум 2 символа"></span>
            </div>

            <div class="form-group">
                <label class="form-label" for="reg-email">Email</label>
                <div class="form-group-with-icon">
                    <svg class="form-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="m22 7-10 5L2 7"/>
                    </svg>
                    <input class="form-input form-input-icon" type="email" id="reg-email" name="reg-email"
                        placeholder="admin@example.com" autocomplete="email" required
                        aria-describedby="reg-email-error">
                </div>
                <span class="form-error" id="reg-email-error" data-message="Введите корректный email"></span>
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
                        id="reg-password" name="reg-password" placeholder="Не менее 8 символов"
                        autocomplete="new-password" minlength="8" required
                        aria-describedby="reg-password-error">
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
                <span class="form-error" id="reg-password-error"
                    data-message="Пароль должен быть не короче 8 символов"></span>
            </div>

            <div class="form-group form-group-inline">
                <input class="form-checkbox" type="checkbox" id="agree" name="agree" required
                    aria-describedby="agree-error">
                <label class="form-label form-label-checkbox" for="agree">
                    Согласен с условиями использования
                </label>
                <span class="form-error" id="agree-error" data-message="Подтвердите согласие"></span>
            </div>

            <button class="btn btn-primary form-submit" type="submit" disabled>Создать аккаунт</button>
            <p class="form-status" role="status" aria-live="polite"></p>
        </form>
    </div>
</section>
