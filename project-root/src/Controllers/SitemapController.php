<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Env;
use App\Models\ChapterRepository;
use PDO;
use Throwable;

final class SitemapController
{
    private ChapterRepository $chapters;

    public function __construct(PDO $pdo)
    {
        $this->chapters = new ChapterRepository($pdo);
    }

    public function index(): void
    {
        try {
            $chapters = $this->chapters->published();
        } catch (Throwable $exception) {
            error_log('Sitemap: ' . $exception->getMessage());
            http_response_code(503);
            header('Content-Type: text/plain; charset=UTF-8');
            echo 'Sitemap temporarily unavailable.';
            return;
        }

        $urls = [
            ['loc' => '/', 'changefreq' => 'weekly', 'priority' => '1.0', 'lastmod' => null],
            ['loc' => '/gallery', 'changefreq' => 'monthly', 'priority' => '0.6', 'lastmod' => null],
            ['loc' => '/forum', 'changefreq' => 'daily', 'priority' => '0.8', 'lastmod' => null],
            ['loc' => '/auth', 'changefreq' => 'yearly', 'priority' => '0.3', 'lastmod' => null],
        ];

        foreach ($chapters as $chapter) {
            $urls[] = [
                'loc' => '/' . $chapter['slug'],
                'changefreq' => 'monthly',
                'priority' => '0.9',
                'lastmod' => $chapter['updated_at'] !== null
                    ? date('Y-m-d', strtotime((string) $chapter['updated_at'] . ' UTC'))
                    : null,
            ];
        }

        $base = $this->baseUrl();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= '    <url>' . "\n";
            $xml .= '        <loc>' . $this->escape($base . $url['loc']) . '</loc>' . "\n";
            if ($url['lastmod'] !== null) {
                $xml .= '        <lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
            }
            $xml .= '        <changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
            $xml .= '        <priority>' . $url['priority'] . '</priority>' . "\n";
            $xml .= '    </url>' . "\n";
        }

        $xml .= '</urlset>' . "\n";

        header('Content-Type: application/xml; charset=UTF-8');
        header('Cache-Control: public, max-age=600');
        echo $xml;
    }

    private function baseUrl(): string
    {
        $configured = Env::optional('APP_URL');
        if ($configured !== null) {
            $base = rtrim($configured, '/');
            if (filter_var($base, FILTER_VALIDATE_URL) !== false) {
                return $base;
            }
        }

        $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        if (preg_match('~\A[a-z0-9.\-:\[\]]+\z~i', $host) !== 1) {
            $host = 'localhost';
        }

        return $scheme . '://' . $host;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
