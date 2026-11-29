<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;

final class HomeController
{
    public function index(): void
    {
        View::render('home', Page::getData('home'));
    }
}
