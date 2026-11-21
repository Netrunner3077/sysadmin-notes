<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;

final class SettingsController
{
    public function index(): void
    {
        View::render('settings', Page::getData('settings'));
    }
}
