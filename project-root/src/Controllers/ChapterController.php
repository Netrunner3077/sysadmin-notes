<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Chapter;
use App\Models\Page;

final class ChapterController
{
    public function show(string $key): void
    {
        $data = Chapter::getChapterData($key);
        if ($data === null) {
            (new ErrorController())->notFound();
            return;
        }

        $data['breadcrumbs'] = [
            Page::HOME_LINK,
            Chapter::getPartLink($data['part']),
            ['label' => $data['label']],
        ];
        $data['scripts'] = ['/js/toc.js'];

        View::render($key, $data);
    }
}
