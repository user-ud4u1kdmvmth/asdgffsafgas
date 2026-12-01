<?php

declare(strict_types=1);

namespace App\Services;

final class TextFormatter
{
    private const RESULT = '/^(.+?)\s+—\s+(\d{1,3})\s?%$/u';

    public static function blocks(string $body): array
    {
        $blocks = [];
        $paragraph = [];
        $flush = static function () use (&$blocks, &$paragraph): void {
            if ($paragraph !== []) {
                $blocks[] = ['type' => 'p', 'lines' => $paragraph];
                $paragraph = [];
            }
        };

        foreach (explode("\n", str_replace("\r", '', $body)) as $line) {
            $line = trim($line);
            if ($line === '') {
                $flush();
                continue;
            }
            if (preg_match('/^##\s+(.+)$/u', $line, $match) === 1) {
                $flush();
                $blocks[] = ['type' => 'h2', 'text' => $match[1]];
                continue;
            }
            $list = null;
            if (preg_match('/^[-•]\s+(.+)$/u', $line, $match) === 1) {
                $list = 'ul';
            } elseif (preg_match('/^\d{1,2}[.)]\s+(.+)$/u', $line, $match) === 1) {
                $list = 'ol';
            }
            if ($list !== null) {
                $flush();
                $last = array_key_last($blocks);
                if ($last !== null && $blocks[$last]['type'] === $list) {
                    $blocks[$last]['items'][] = $match[1];
                } else {
                    $blocks[] = ['type' => $list, 'items' => [$match[1]]];
                }
                continue;
            }
            $paragraph[] = $line;
        }
        $flush();

        foreach ($blocks as $index => $block) {
            if ($block['type'] !== 'ul' || count($block['items']) < 3) {
                continue;
            }
            $rows = [];
            foreach ($block['items'] as $item) {
                if (preg_match(self::RESULT, $item, $match) !== 1) {
                    continue 2;
                }
                $rows[] = ['label' => $match[1], 'value' => (int) $match[2]];
            }
            $blocks[$index] = ['type' => 'results', 'rows' => $rows];
        }
        return $blocks;
    }

    public static function html(string $body): string
    {
        $html = '';
        foreach (self::blocks($body) as $block) {
            $html .= match ($block['type']) {
                'h2' => '<h2>' . self::inline($block['text']) . "</h2>\n",
                'ul', 'ol' => '<' . $block['type'] . '><li>'
                    . implode('</li><li>', array_map([self::class, 'inline'], $block['items']))
                    . '</li></' . $block['type'] . ">\n",
                'results' => self::results($block['rows']),
                default => '<p>' . implode('<br>', array_map([self::class, 'inline'], $block['lines'])) . "</p>\n",
            };
        }
        return $html;
    }

    public static function plain(string $body): string
    {
        $lines = [];
        foreach (self::blocks($body) as $block) {
            if ($block['type'] === 'p') {
                $lines[] = implode(' ', $block['lines']);
            }
        }
        return implode(' ', $lines);
    }

    public static function excerpt(string $body, int $limit = 170): string
    {
        $text = '';
        foreach (self::blocks($body) as $block) {
            if ($block['type'] === 'p') {
                $text = implode(' ', $block['lines']);
                break;
            }
        }
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));
        if (str_ends_with($text, '!')) {
            $text = mb_substr($text, 0, -1) . '.';
        }
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        $cut = mb_substr($text, 0, $limit);
        $space = mb_strrpos($cut, ' ');
        if ($space !== false) {
            $cut = mb_substr($cut, 0, $space);
        }
        return preg_replace('/[\s,.:;—–-]+$/u', '', $cut) . '…';
    }

    public static function minutes(string $body): int
    {
        $words = preg_match_all('/[\p{L}\p{N}]+/u', $body);
        return max(1, (int) round($words / 180));
    }

    private static function inline(string $text): string
    {
        $parts = preg_split('#(https?://[^\s<>"]+)#u', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        $html = '';
        foreach ($parts as $index => $part) {
            if ($index % 2 === 0) {
                $html .= e($part);
                continue;
            }
            $tail = '';
            while ($part !== '' && preg_match('/[.,;:!?)»]$/u', $part) === 1) {
                $tail = mb_substr($part, -1) . $tail;
                $part = mb_substr($part, 0, -1);
            }
            $label = (string) preg_replace('#^https?://(www\.)?#', '', $part);
            $html .= '<a href="' . e($part) . '" rel="nofollow noopener ugc">' . e(rtrim($label, '/')) . '</a>' . e($tail);
        }
        return $html;
    }

    private static function results(array $rows): string
    {
        $top = max(1, max(array_column($rows, 'value')));
        $html = '<table class="results"><caption>Итоги голосования</caption><tbody>';
        foreach ($rows as $row) {
            $html .= '<tr' . ($row['value'] === $top ? ' class="is-first"' : '') . '>'
                . '<th scope="row">' . e($row['label']) . '</th>'
                . '<td class="results__bar">' . bar($row['value'] / $top) . '</td>'
                . '<td class="results__num">' . $row['value'] . '%</td></tr>';
        }
        return $html . "</tbody></table>\n";
    }
}
