<?php

declare(strict_types=1);

namespace App\Core;

use Parsedown;

final class Markdown
{
    public function render(string $markdown): array
    {
        $parser = new Parsedown();
        $parser->setBreaksEnabled(true);
        $parser->setMarkupEscaped(false);

        $html = $parser->text($markdown);
        $toc = [];
        $used = [];

        $html = preg_replace_callback(
            '~<h([23])([^>]*)>(.*?)</h\1>~s',
            static function (array $match) use (&$toc, &$used): string {
                $level = $match[1];
                $attributes = $match[2];
                $inner = $match[3];
                $id = '';

                if (preg_match('~\bid="([^"]*)"~', $attributes, $idMatch) === 1) {
                    $id = $idMatch[1];
                    $attributes = preg_replace('~\s+id="[^"]*"~', '', $attributes) ?? $attributes;
                }

                if ($id === '') {
                    $plain = html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $id = Str::slug($plain);
                }

                $base = $id;
                $counter = 2;
                while (isset($used[$id])) {
                    $id = $base . '-' . $counter;
                    $counter++;
                }
                $used[$id] = true;

                if ($level === '2') {
                    $plain = html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $toc[] = ['id' => $id, 'label' => trim($plain)];
                }

                return '<h' . $level . $attributes . ' id="'
                    . htmlspecialchars($id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                    . '" tabindex="-1">' . $inner . '</h' . $level . '>';
            },
            $html,
        ) ?? $html;

        $html = preg_replace('~<pre>~', '<pre class="code-block">', $html) ?? $html;
        $html = preg_replace_callback(
            '~<pre class="code-block"><code([^>]*)>~',
            static function (array $match): string {
                $attributes = $match[1];
                if (!str_contains($attributes, 'class=')) {
                    $attributes .= ' class="language-bash"';
                }

                return '<pre class="code-block"><code' . $attributes . '>';
            },
            $html,
        ) ?? $html;

        $html = preg_replace_callback(
            '~<img\s([^>]*)>~',
            static function (array $match): string {
                $attributes = rtrim($match[1]);
                if (str_ends_with($attributes, '/')) {
                    $attributes = rtrim(substr($attributes, 0, -1));
                }
                if (!str_contains($attributes, 'loading=')) {
                    $attributes .= ' loading="lazy"';
                }
                if (!str_contains($attributes, 'decoding=')) {
                    $attributes .= ' decoding="async"';
                }

                return '<img ' . $attributes . '>';
            },
            $html,
        ) ?? $html;

        $html = preg_replace(
            '~<table>.*?</table>~s',
            '<div class="table-scroll">$0</div>',
            $html,
        ) ?? $html;

        $html = preg_replace_callback(
            '~<a href="(https?://[^"]+)"([^>]*)>~',
            static function (array $match): string {
                $attributes = $match[2];
                if (str_contains($attributes, 'target=')) {
                    return $match[0];
                }

                return '<a href="' . $match[1] . '"' . $attributes
                    . ' target="_blank" rel="noopener noreferrer">';
            },
            $html,
        ) ?? $html;

        return ['html' => $html, 'toc' => $toc];
    }
}
