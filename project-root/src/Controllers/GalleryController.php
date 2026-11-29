<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;

final class GalleryController
{
    public function index(): void
    {
        View::render('gallery', Page::getData('gallery'));
    }
}
