<?php

use App\Controllers\Api\V1\NewsController;
use CodeIgniter\Test\CIUnitTestCase;

final class NewsApiV1Test extends CIUnitTestCase
{
    public function testParseListQueryDefaultsAndBounds(): void
    {
        $defaults = NewsController::parseListQuery([]);
        $this->assertSame(1, $defaults['page']);
        $this->assertSame(12, $defaults['per_page']);
        $this->assertSame(['sort' => 'latest'], $defaults['filters']);

        $clamped = NewsController::parseListQuery([
            'page' => '0',
            'per_page' => '500',
            'sort' => 'OLDEST',
            'q' => '  Sinjai  ',
            'category' => 'Pemerintahan',
            'tag' => 'musrenbang-2026',
            'from' => '2026-01-01',
            'to' => '2026-12-31',
        ]);
        $this->assertSame(1, $clamped['page']);
        $this->assertSame(50, $clamped['per_page']);
        $this->assertSame([
            'sort' => 'oldest',
            'q' => 'Sinjai',
            'category' => 'pemerintahan',
            'tag' => 'musrenbang-2026',
            'from' => '2026-01-01',
            'to' => '2026-12-31',
        ], $clamped['filters']);
    }

    public function testParseListQueryRejectsInvalidInputs(): void
    {
        $this->assertArrayHasKey('error', NewsController::parseListQuery(['sort' => 'random']));
        $this->assertArrayHasKey('error', NewsController::parseListQuery(['from' => '2026-02-30']));
        $this->assertArrayHasKey('error', NewsController::parseListQuery(['to' => '28-12-2026']));
        $this->assertArrayHasKey('error', NewsController::parseListQuery(['from' => '2026-12-10', 'to' => '2026-12-01']));
        $this->assertArrayHasKey('error', NewsController::parseListQuery(['category' => 'invalid slug!']));
        $this->assertArrayHasKey('error', NewsController::parseListQuery(['tag' => '../etc']));
    }

    public function testMakeExcerptStripsHtmlDecodesEntitiesAndTruncates(): void
    {
        $html = '<p>Berita&nbsp;<strong>Sinjai</strong> <!-- komentar --> ' . str_repeat('kata ', 40) . '</p>';
        $excerpt = NewsController::makeExcerpt($html, 5);

        $this->assertSame('Berita Sinjai kata kata kata...', $excerpt);
        $this->assertSame('Pendek saja', NewsController::makeExcerpt('<p>Pendek saja</p>', 30));
    }

    public function testSanitizeHtmlRemovesDangerousTagsAndAttributes(): void
    {
        $dirty = '<p onclick="alert(1)">Halo <strong>Sinjai</strong></p>'
            . '<!-- rahasia -->'
            . '<script>alert("xss")</script>'
            . '<iframe src="https://evil.example"></iframe>'
            . '<a href="javascript:alert(1)">Buruk</a>'
            . '<a href="//evil.example/a">Protokol</a>'
            . '<a href="https://sinjaikab.go.id" target="_blank">Resmi</a>'
            . '<img src="https://sinjaikab.go.id/a.jpg" onerror="alert(2)" alt="Foto">';

        $clean = NewsController::sanitizeHtml($dirty);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('<iframe', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('//evil.example', $clean);
        $this->assertStringNotContainsString('rahasia', $clean);
        $this->assertStringContainsString('<p>Halo <strong>Sinjai</strong></p>', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
        $this->assertStringContainsString('<img src="https://sinjaikab.go.id/a.jpg" alt="Foto">', $clean);
    }

    public function testFormatPostListAndDetailShapes(): void
    {
        $raw = [
            'id' => '42',
            'title' => 'Judul Berita',
            'slug' => 'judul-berita',
            'content' => '<p>Isi <strong>berita</strong></p><script>bad()</script>',
            'thumbnail' => 'uploads/thumbnails/2026/12/foto.jpg',
            'thumbnail_caption' => 'Keterangan foto',
            'published_at' => '2026-12-28 08:00:00',
            'updated_at' => '2026-12-28 09:00:00',
            'author_name' => 'Admin Rahasia',
            'views' => 999,
            'categories' => [['id' => 1, 'name' => 'Umum', 'slug' => 'umum']],
            'tags' => [['id' => 2, 'name' => 'Sinjai', 'slug' => 'sinjai']],
        ];

        $listItem = NewsController::formatPost($raw, false);
        $this->assertSame(42, $listItem['id']);
        $this->assertSame(base_url('post/judul-berita'), $listItem['url']);
        $this->assertSame(base_url('uploads/thumbnails/2026/12/foto.jpg'), $listItem['thumbnail']);
        $this->assertSame('Isi berita', $listItem['excerpt']);
        $this->assertSame('2026-12-28T08:00:00+08:00', $listItem['published_at']);
        $this->assertSame('2026-12-28T09:00:00+08:00', $listItem['updated_at']);
        $this->assertArrayNotHasKey('content', $listItem);
        $this->assertArrayNotHasKey('views', $listItem);
        $this->assertArrayNotHasKey('author_name', $listItem);

        $detailItem = NewsController::formatPost($raw, true);
        $this->assertArrayHasKey('content', $detailItem);
        $this->assertSame('<p>Isi <strong>berita</strong></p>', $detailItem['content']);

        $zeroDate = NewsController::formatPost(['published_at' => '0000-00-00 00:00:00', 'updated_at' => ''], false);
        $this->assertNull($zeroDate['published_at']);
        $this->assertNull($zeroDate['updated_at']);
    }
}
