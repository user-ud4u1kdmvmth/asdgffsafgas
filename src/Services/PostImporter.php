<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;
use App\Repositories\TagRepository;
use Throwable;

final class PostImporter
{
    private const EMOJI = '/[\x{1F000}-\x{1FAFF}\x{E0020}-\x{E007F}\x{203C}\x{2049}\x{2190}-\x{21FF}'
        . '\x{2300}-\x{23FF}\x{2460}-\x{24FF}\x{25A0}-\x{25FF}\x{2600}-\x{27BF}\x{2900}-\x{297F}'
        . '\x{2B00}-\x{2BFF}\x{3030}\x{303D}\x{3297}\x{3299}\x{FE00}-\x{FE0F}\x{200D}\x{20E3}]+/u';

    private const BULLET = '/^\s*(?:\x{2705}|\x{25AB}\x{FE0F}?|\x{1F539}|\x{1F538}|\x{2022}|\x{2714}\x{FE0F}?)\s*/u';

    private const NUMBERED = '/^\s*(\d{1,2})[.)]\s+/u';

    private const HASHTAG = '/#[\p{L}\p{N}_@]+/u';

    private const NOISE_TAGS = [
        'alias', '7поток', '7лицей', 'лицей7', 'рубцовск', 'медиацентр', 'медиа', 'новостилицея', 'школьнаяжизнь',
        'новости', 'школьныеновости', 'школасегодня', 'актуальныеновостишколы', 'важныешкольныеновости',
        'школьныетренды', 'новостиобразования', 'седьмойпоток', 'седьмойлицей', 'новостишколы',
        'медиацентр7поток', 'молодежь', 'школьники', 'школа', 'нашашкола', 'лицей',
    ];

    private const PROPER = [
        '/(?<![\p{L}])лице(й|я|ю|ем|е)(?=\s?№)/u' => 'Лице$1',
        '/(?<![\p{L}])рубцовск/u' => 'Рубцовск',
        '/(?<![\p{L}])росси/u' => 'Росси',
        '/(?<![\p{L}])барнаул/u' => 'Барнаул',
        '/(?<![\p{L}])алтайск(ий|ого|ому|им|ом) кра/u' => 'Алтайск$1 кра',
        '/(?<![\p{L}])седьм(ой|ого|ому|ым|ом) поток/u' => 'Седьм$1 поток',
        '/(?<![\p{L}])движени(е|я|ю|ем|и) первых/u' => 'Движени$1 Первых',
        '/(?<![\p{L}])отечеств/u' => 'Отечеств',
        '/(?<![\p{L}])tiktok/u' => 'TikTok',
        '/(?<![\p{L}])вк(?![\p{L}])/u' => 'ВК',
    ];

    private array $categories = [];
    private array $tagNames = [];

    public function __construct(
        private readonly array $overrides,
        private readonly int $authorId,
        private readonly bool $downloadImages,
        private readonly \Closure $log
    ) {
        foreach (CategoryRepository::all() as $category) {
            $this->categories[$category['slug']] = (int) $category['id'];
        }
    }

    public function import(string $file): array
    {
        $stats = ['imported' => 0, 'skipped_existing' => 0, 'skipped_empty' => 0, 'images' => 0, 'image_errors' => 0];
        $items = json_decode((string) file_get_contents($file), true, 64, JSON_THROW_ON_ERROR);
        usort($items, static fn (array $a, array $b): int => strcmp((string) $a['date'], (string) $b['date']));
        $this->tagNames = $this->preferredTagNames($items);

        foreach ($items as $item) {
            $sourceId = (int) $item['id'];
            if (trim((string) $item['text']) === '') {
                $stats['skipped_empty'] += 1;
                continue;
            }
            if (PostRepository::sourceExists($sourceId)) {
                $stats['skipped_existing'] += 1;
                continue;
            }
            $post = $this->parse($item);
            $images = [];
            foreach ($post['photos'] as $url) {
                $image = $this->downloadImages ? $this->download($url) : $this->remote($url);
                if ($image === null) {
                    $stats['image_errors'] += 1;
                    continue;
                }
                $images[] = $image;
            }
            $stats['images'] += count($images);

            Database::transaction(function () use ($post, $images, $sourceId): void {
                $cover = $images[0] ?? null;
                $id = PostRepository::create([
                    'source_id' => $sourceId,
                    'author_id' => $this->authorId,
                    'category_id' => $this->categories[$post['category']] ?? reset($this->categories),
                    'title' => $post['title'],
                    'slug' => PostRepository::uniqueSlug($post['title']),
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_path' => $cover['path'] ?? null,
                    'cover_thumb' => $cover['thumb'] ?? null,
                    'cover_width' => $cover['width'] ?? null,
                    'cover_height' => $cover['height'] ?? null,
                    'status' => 'published',
                    'views' => $post['views'],
                    'likes_count' => $post['likes'],
                    'published_at' => $post['published_at'],
                ]);
                foreach (array_slice($images, 1) as $position => $image) {
                    PostRepository::addImage($id, $image, $position);
                }
                TagRepository::sync($id, $post['tags']);
            });
            $stats['imported'] += 1;
            ($this->log)(sprintf('%5d  %-10s %s', $sourceId, $post['category'], $post['title']));
        }
        return $stats;
    }

    public function parse(array $item): array
    {
        $raw = str_replace("\r", '', trim((string) $item['text']));
        $lines = array_values(array_filter(explode("\n", $raw), static fn (string $line): bool => trim($line) !== ''));
        $headline = $this->clean($lines[0]);
        [$title, $rest, $category, $lead] = $this->headline($headline);
        $override = $this->overrides[(int) $item['id']] ?? [];
        if (isset($override['title']) && $lead !== '') {
            $samePrefix = mb_strtolower(mb_substr($lead, 0, 6)) === mb_strtolower(mb_substr($override['title'], 0, 6));
            $lead = !$samePrefix || mb_strlen($lead) > mb_strlen($override['title']) + 25 ? $lead : '';
        } elseif (mb_strlen($title) <= 180) {
            $lead = '';
        }

        $tags = [];
        preg_match_all(self::HASHTAG, $raw, $found);
        foreach ($found[0] as $tag) {
            $name = ltrim($tag, '#');
            $key = mb_strtolower($name);
            if (!in_array($key, self::NOISE_TAGS, true) && mb_strlen($name) <= 60) {
                $tags[$key] = $this->tagNames[$key] ?? $name;
            }
        }

        $blocks = [];
        if ($lead !== '') {
            $blocks[] = $this->sentenceCase($lead);
        }
        if (mb_strlen($rest) > 40) {
            $blocks[] = $rest;
        }
        $inList = false;
        foreach (array_slice($lines, 1) as $line) {
            $bullet = preg_match(self::BULLET, $line) === 1;
            $numbered = preg_match(self::NUMBERED, $line, $number) === 1;
            $text = $this->clean((string) preg_replace([self::BULLET, self::NUMBERED], '', $line));
            if ($text === '') {
                continue;
            }
            if ($bullet || $numbered) {
                $entry = ($bullet ? '- ' : $number[1] . '. ') . $text;
                if ($inList) {
                    $blocks[array_key_last($blocks)] .= "\n" . $entry;
                } else {
                    $blocks[] = $entry;
                }
                $inList = true;
                continue;
            }
            $inList = false;
            if (mb_strlen($text) <= 60 && $this->isShouting($text)) {
                $blocks[] = '## ' . rtrim($this->sentenceCase($text), '!:');
                continue;
            }
            $blocks[] = $text;
        }
        $body = implode("\n\n", $blocks);
        if ($body === '') {
            $body = $headline;
        }

        $title = $override['title'] ?? $title;
        $category = $override['category'] ?? $category ?? $this->classify($raw, array_keys($tags));
        if (mb_strlen($title) > 180) {
            $cut = mb_substr($title, 0, (int) mb_strrpos(mb_substr($title, 0, 160), ' '));
            $title = preg_replace('/[\s,:;—–-]+$/u', '', $cut) . '…';
        }

        return [
            'title' => $title,
            'category' => $category,
            'body' => $body,
            'excerpt' => TextFormatter::excerpt($body),
            'tags' => array_slice(array_values($tags), 0, 12),
            'photos' => array_map([$this, 'sized'], $item['photos'] ?? []),
            'views' => (int) ($item['views'] ?? 0),
            'likes' => (int) ($item['likes'] ?? 0),
            'published_at' => gmdate('Y-m-d H:i:s', strtotime((string) $item['date'])),
        ];
    }

    private function preferredTagNames(array $items): array
    {
        $variants = [];
        foreach ($items as $item) {
            preg_match_all(self::HASHTAG, (string) $item['text'], $found);
            foreach ($found[0] as $tag) {
                $name = ltrim($tag, '#');
                $key = mb_strtolower($name);
                $variants[$key][$name] = ($variants[$key][$name] ?? 0) + 1;
            }
        }
        $names = [];
        foreach ($variants as $key => $counts) {
            $best = null;
            $bestScore = -1;
            foreach ($counts as $name => $count) {
                $capitals = preg_match_all('/\p{Lu}/u', (string) $name);
                $letters = max(1, preg_match_all('/\p{L}/u', (string) $name));
                $score = $count + ($capitals > 0 && $capitals < $letters ? 1000 : 0);
                if ($score > $bestScore) {
                    $best = (string) $name;
                    $bestScore = $score;
                }
            }
            $names[$key] = $best === $key ? $this->upperFirst($best) : $best;
        }
        return $names;
    }

    private function headline(string $headline): array
    {
        $rest = '';
        $category = null;
        $title = $headline;
        if (preg_match('/^«([^»]{12,})»\s*[:—–-]?\s*.*(подкаст|разговор|интервью)/iu', $headline, $match) === 1) {
            $title = '«' . rtrim($this->sentenceCase($match[1], true), '.') . '»';
            $category = mb_stripos($headline, 'интервью') !== false ? null : 'podcasts';
            return [$title, '', $category, ''];
        }
        if (preg_match('/^(?:[\p{L}-]+\s+)?выпуск[:\s—–-]*«(.+?)»(.*)$/iu', $headline, $match) === 1) {
            $title = $this->sentenceCase($match[1], true);
            $tail = (string) preg_replace('/^[\s—–:.-]+|[\s—–:.-]+$/u', '', $match[2]);
            return [$title, mb_strlen($tail) > 40 ? $tail : '', 'episodes', ''];
        }
        if (preg_match('/^(?:[\p{L}-]+\s+)?выпуск\s*[:—–]\s*(.{8,})$/iu', $headline, $match) === 1) {
            return [rtrim($this->sentenceCase($match[1], true), '!.'), '', 'episodes', ''];
        }
        if (
            mb_strlen($headline) > 110
            && preg_match('/^(.{20,}?(?<![\s.]\p{L})[.!?…])\s+(?=[«"\p{Lu}\d])(.+)$/u', $headline, $match) === 1
        ) {
            $title = $match[1];
            $rest = $match[2];
        }
        $lead = $title;
        $title = rtrim($this->sentenceCase($title), '!.');
        return [$title, $rest, $category, $lead];
    }

    private function clean(string $text): string
    {
        $text = (string) preg_replace_callback(
            '/\[(?:#alias)?\|([^|\]]+)\|([^\]]+)\]/u',
            static function (array $match): string {
                $target = trim($match[2]);
                return preg_match('#^https?://#', $target) === 1 ? $target : 'https://' . $target;
            },
            $text
        );
        $text = (string) preg_replace('/\[(?:club|id|public|event)\d+\|([^\]]+)\]/u', '$1', $text);
        $text = (string) preg_replace(self::HASHTAG, '', $text);
        $text = (string) preg_replace(self::EMOJI, ' ', $text);
        $text = (string) preg_replace('/[ \t\x{00A0}]+/u', ' ', $text);
        $text = (string) preg_replace('/ ([.,!?…:;])/u', '$1', $text);
        return trim($text);
    }

    private function isShouting(string $text): bool
    {
        $letters = preg_match_all('/\p{L}/u', $text);
        $upper = preg_match_all('/\p{Lu}/u', $text);
        return $letters >= 4 && $upper / $letters > 0.6;
    }

    private function sentenceCase(string $text, bool $force = false): string
    {
        if (!$this->isShouting($text)) {
            return $force ? $this->upperFirst($text) : $text;
        }
        $text = mb_strtolower($text);
        $text = (string) preg_replace(array_keys(self::PROPER), array_values(self::PROPER), $text);
        $text = (string) preg_replace_callback(
            '/(«|[.!?…]\s+)(\p{Ll})/u',
            static fn (array $match): string => $match[1] . mb_strtoupper($match[2]),
            $text
        );
        $text = (string) preg_replace_callback(
            '/(?<![\p{L}])(\p{Ll})\.(?=\s?\p{L})/u',
            static fn (array $match): string => mb_strtoupper($match[1]) . '.',
            $text
        );
        return $this->upperFirst($text);
    }

    private function upperFirst(string $text): string
    {
        return (string) preg_replace_callback(
            '/^([«"(]*)(\p{Ll})/u',
            static fn (array $match): string => $match[1] . mb_strtoupper($match[2]),
            $text
        );
    }

    private function classify(string $raw, array $tags): string
    {
        $head = mb_strtolower(explode("\n", $raw, 2)[0]);
        $has = static fn (array $names): bool => array_intersect($names, $tags) !== [];
        return match (true) {
            str_contains($head, 'подкаст') || $has(['подкасты']) => 'podcasts',
            preg_match('/(?<![\p{L}])выпуск(?:а|е|у|ом)?(?![\p{L}])/u', $head) === 1 => 'episodes',
            $has(['спорт', 'футбол', 'турнир', 'соревнования', 'волейбол', 'минифутбол']) || str_contains($head, 'турнир') => 'sport',
            $has(['память', 'вечныйогонь', 'герои']) || str_contains($head, 'памят') => 'memory',
            $has(['творчество', 'рисуемсмосгазом', 'искусство', 'таланты', 'конкурс']) => 'art',
            (bool) preg_match('/приглашаем|регистрация|розыгрыш|скоро|уже \d/u', $head) => 'afisha',
            $has(['команда', '2года', 'деньрождения']) || str_contains($head, 'седьмому потоку') => 'team',
            default => 'news',
        };
    }

    private function sized(string $url): string
    {
        if (preg_match('/[?&]as=([^&]+)/', $url, $match) !== 1 || !str_contains($url, 'cs=')) {
            return $url;
        }
        $widths = array_map(static fn (string $size): int => (int) explode('x', $size)[0], explode(',', $match[1]));
        $pick = end($widths);
        foreach ($widths as $width) {
            if ($width >= 1280) {
                $pick = $width;
                break;
            }
        }
        return (string) preg_replace('/cs=\d+x\d+/', 'cs=' . $pick . 'x0', $url);
    }

    private function remote(string $url): array
    {
        $width = 1280;
        $height = 960;
        if (preg_match('/cs=(\d+)x/', $url, $picked) === 1 && preg_match('/[?&]as=([^&]+)/', $url, $sizes) === 1) {
            foreach (explode(',', $sizes[1]) as $size) {
                [$w, $h] = array_map('intval', explode('x', $size));
                if ($w === (int) $picked[1]) {
                    [$width, $height] = [$w, $h];
                }
            }
        }
        return ['path' => $url, 'thumb' => $url, 'width' => $width, 'height' => $height];
    }

    private function download(string $url): ?array
    {
        $context = stream_context_create(['http' => [
            'timeout' => 25,
            'header' => "User-Agent: Mozilla/5.0 (compatible; SedmoyPotokImport/1.0)\r\n",
            'ignore_errors' => false,
        ]]);
        for ($attempt = 1; $attempt <= 4; $attempt += 1) {
            $data = @file_get_contents($url, false, $context);
            if ($data !== false && strlen($data) > 1024) {
                $temp = tempnam(sys_get_temp_dir(), 'potok');
                file_put_contents($temp, $data);
                try {
                    $image = ImageStore::fromFile($temp, 'import');
                    usleep(250000);
                    return $image;
                } catch (Throwable $exception) {
                    @unlink($temp);
                    ($this->log)('       image rejected: ' . $exception->getMessage());
                    return null;
                }
            }
            sleep($attempt * 2);
        }
        ($this->log)('       image failed: ' . substr($url, 0, 70));
        return null;
    }
}
