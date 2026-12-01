<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

final class DiscoveryController
{
    public function feed(): string
    {
        header('Content-Type: application/rss+xml; charset=UTF-8');
        $posts = PostRepository::latest(20);
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n<channel>\n"
            . '<title>' . self::xml(Config::get('name')) . "</title>\n"
            . '<link>' . self::xml(absolute_url('/')) . "</link>\n"
            . '<description>' . self::xml(Config::get('description')) . "</description>\n"
            . "<language>ru</language>\n"
            . '<atom:link href="' . self::xml(absolute_url('/feed.xml')) . '" rel="self" type="application/rss+xml"/>' . "\n";
        if ($posts !== []) {
            $xml .= '<lastBuildDate>' . self::rssDate($posts[0]['published_at']) . "</lastBuildDate>\n";
        }
        foreach ($posts as $post) {
            $link = self::xml(absolute_url('/post/' . $post['slug']));
            $xml .= "<item>\n"
                . '<title>' . self::xml($post['title']) . "</title>\n"
                . '<link>' . $link . "</link>\n"
                . '<guid isPermaLink="true">' . $link . "</guid>\n"
                . '<pubDate>' . self::rssDate($post['published_at']) . "</pubDate>\n"
                . '<category>' . self::xml($post['category_name']) . "</category>\n"
                . '<description>' . self::xml($post['excerpt']) . "</description>\n"
                . "</item>\n";
        }
        return $xml . "</channel>\n</rss>\n";
    }

    public function sitemap(): string
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n"
            . '<url><loc>' . self::xml(absolute_url('/')) . "</loc></url>\n";
        foreach (CategoryRepository::withCounts() as $category) {
            if ((int) $category['posts_count'] > 0) {
                $xml .= '<url><loc>' . self::xml(absolute_url('/', ['category' => $category['slug']])) . "</loc></url>\n";
            }
        }
        foreach (PostRepository::sitemap() as $post) {
            $modified = max($post['published_at'], $post['updated_at']);
            $xml .= '<url><loc>' . self::xml(absolute_url('/post/' . $post['slug'])) . '</loc><lastmod>'
                . gmdate('Y-m-d\TH:i:s\Z', strtotime($modified . ' UTC')) . "</lastmod></url>\n";
        }
        return $xml . "</urlset>\n";
    }

    public function robots(): string
    {
        header('Content-Type: text/plain; charset=UTF-8');
        return "User-agent: *\n"
            . 'Disallow: ' . url('/manage/') . "\n"
            . 'Disallow: ' . url('/account') . "\n"
            . 'Disallow: ' . url('/login') . "\n"
            . 'Disallow: ' . url('/register') . "\n"
            . 'Sitemap: ' . absolute_url('/sitemap.xml') . "\n";
    }

    private static function xml(mixed $value): string
    {
        $clean = (string) preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', (string) $value);
        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function rssDate(string $utc): string
    {
        return gmdate(DATE_RSS, strtotime($utc . ' UTC'));
    }
}
