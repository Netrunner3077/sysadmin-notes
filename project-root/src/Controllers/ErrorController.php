<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Page;

final class ErrorController
{
    public function notFound(): void
    {
        http_response_code(404);
        View::render('404', Page::getData('404'));
    }
}
