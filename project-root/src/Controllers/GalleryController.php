<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Cache;
use App\Core\View;
use App\Models\Page;

final class GalleryController
{
    public function index(): void
    {
        $cacheable = !Auth::check() && !Auth::hasFlashes();

        if ($cacheable) {
            $cached = Cache::get('gallery');
            if ($cached !== null) {
                header('X-Cache: HIT');
                echo $cached;
                return;
            }
        }

        $data = Page::getData('gallery');

        if ($cacheable) {
            $html = View::capture('gallery', $data);
            Cache::put('gallery', $html);
            header('X-Cache: MISS');
            echo $html;
            return;
        }

        View::render('gallery', $data);
    }
}
