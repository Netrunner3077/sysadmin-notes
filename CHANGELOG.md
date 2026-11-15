# Changelog

Все значимые изменения в проекте документируются в этом файле.

Формат основан на [Keep a Changelog](https://keepachangelog.com/ru/1.0.0/),
проект придерживается [Semantic Versioning](https://semver.org/lang/ru/).

## [Unreleased]

### Added

- Docker infrastructure: `nginx` + `php-fpm` in two containers
- `docker-compose.yml` with build-time static bundling
- Nginx configuration with `alias` for `/css/` and `/img/`
- `Dockerfile` for `nginx` (custom, with baked config and static files)
- `Dockerfile` for `php-fpm` 8.3-alpine with PDO/MySQL extensions
- `Makefile` for container management (`up`, `down`, `build`, `logs`, `shell-*`)
- `.dockerignore` for clean build contexts

### Changed

- Project now launches via `docker compose up -d` (port `8080`)
- Static files served from `/css/` and `/img/` via nginx `alias`
- All CSS colors extracted to `variables.css` (preparing for dark theme)
- Dark theme skeleton added via `@media (prefers-color-scheme: dark)`

### Removed

- `temp/README.txt` — obsolete duplicate

## [0.1.0] - 2026-10-10

### Added

- 12 HTML-страниц:
  - 9 глав курса (введение, ОС, сети, инструменты, безопасность,
    резервное копирование, виртуализация, автоматизация, ресурсы)
  - страница-оглавление курса
  - галерея изображений
  - страница входа / регистрации
- Модульная архитектура CSS — 18 файлов, объединённых через `main.css`
- CSS-переменные (`:root`) для единой цветовой схемы
- Адаптивная вёрстка от 320px до широких мониторов
- Единое меню с выпадающим списком «Ещё ▾»
- Кнопка-бургер с анимацией в крестик на мобильных
- Переключатель «Вход / Регистрация» без JavaScript (через `:target`)
- Живая валидация форм через `:user-invalid` / `:user-valid`
- Навигация «предыдущая / следующая глава» в конце каждой главы
- Кастомный скроллбар для блоков кода
- Плавная прокрутка с уважением к `prefers-reduced-motion`
- Доступность: `aria-label`, `focus-visible`, семантические теги

### Documentation

- `README.md` — полное описание проекта, хода выполнения задания,
  соответствия критериям и roadmap
- `CHANGELOG.md` — этот файл
- `.gitignore` — исключения для системы контроля версий

[Unreleased]: https://gitlab.backend-alliance.tech/php/php-junior-4/-/compare/0.1.0...HEAD
[0.1.0]: https://gitlab.backend-alliance.tech/php/php-junior-4/-/releases/0.1.0