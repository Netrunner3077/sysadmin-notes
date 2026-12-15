<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\AvatarStorage;

final class AvatarController
{
    public function show(string $file): void
    {
        $path = AvatarStorage::absolutePath($file);
        if ($path === null) {
            http_response_code(404);
            return;
        }

        header('Content-Type: ' . AvatarStorage::mime($file));
        header('Content-Length: ' . (string) filesize($path));
        header('Cache-Control: public, max-age=86400');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
    }
}
