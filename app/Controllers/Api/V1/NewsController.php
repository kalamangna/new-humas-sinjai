<?php

namespace App\Controllers\Api\V1;

use App\Models\CategoryModel;
use App\Models\PostModel;
use App\Models\TagModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use DOMDocument;
use DOMElement;
use DOMNode;

class NewsController extends ResourceController
{
    private const CACHE_TTL_SECONDS = 300;
    private const DEFAULT_PER_PAGE = 12;
    private const MAX_PER_PAGE = 50;
    private const ALLOWED_HTML_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'blockquote', 'ul', 'ol', 'li',
        'h2', 'h3', 'h4', 'h5', 'h6',
        'a', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'hr', 'span',
    ];
    private const ALLOWED_HTML_ATTRS = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'th' => ['colspan', 'rowspan'],
        'td' => ['colspan', 'rowspan'],
    ];

    protected $format = 'json';

    public function index(): ResponseInterface
    {
        $parsed = $this->parseListQuery($this->request->getGet());
        if (isset($parsed['error'])) {
            return $this->respondError($parsed['error'], 400);
        }

        $filters = $parsed['filters'];
        $page = $parsed['page'];
        $perPage = $parsed['per_page'];

        $cacheKey = 'api_v1_posts_' . md5((string) json_encode([
            'filters' => $filters,
            'page' => $page,
            'per_page' => $perPage,
        ]));

        $cached = cache()->get($cacheKey);
        if (is_array($cached)) {
            return $this->respondSuccess($cached['data'], $cached['meta']);
        }

        $result = (new PostModel())->getPublishedForApi($filters, $page, $perPage);
        $items = array_map(
            static fn (array $post): array => self::formatPost($post, false),
            $result['items'],
        );

        $total = $result['total'];
        $meta = [
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $total > 0 ? (int) ceil($total / $perPage) : 0,
            'sort' => $filters['sort'],
        ];

        cache()->save($cacheKey, ['data' => $items, 'meta' => $meta], self::CACHE_TTL_SECONDS);

        return $this->respondSuccess($items, $meta);
    }

    public function show($slugOrId = null): ResponseInterface
    {
        $identifier = trim((string) $slugOrId);
        if ($identifier === '' || strlen($identifier) > 255) {
            return $this->respondError('Parameter berita tidak valid.', 400);
        }

        $cacheKey = 'api_v1_post_' . md5($identifier);
        $cached = cache()->get($cacheKey);
        if (is_array($cached)) {
            return $this->respondSuccess($cached);
        }

        $post = (new PostModel())->getPublishedDetailForApi($identifier);
        if ($post === null) {
            return $this->respondError('Berita tidak ditemukan.', 404);
        }

        $formatted = self::formatPost($post, true);
        cache()->save($cacheKey, $formatted, self::CACHE_TTL_SECONDS);

        return $this->respondSuccess($formatted);
    }

    public function categories(): ResponseInterface
    {
        $cacheKey = 'api_v1_categories';
        $cached = cache()->get($cacheKey);
        if (is_array($cached)) {
            return $this->respondSuccess($cached, ['total' => count($cached)]);
        }

        $items = (new CategoryModel())->getPublishedWithCountForApi();
        cache()->save($cacheKey, $items, self::CACHE_TTL_SECONDS);

        return $this->respondSuccess($items, ['total' => count($items)]);
    }

    public function tags(): ResponseInterface
    {
        $cacheKey = 'api_v1_tags';
        $cached = cache()->get($cacheKey);
        if (is_array($cached)) {
            return $this->respondSuccess($cached, ['total' => count($cached)]);
        }

        $items = (new TagModel())->getPublishedWithCountForApi();
        cache()->save($cacheKey, $items, self::CACHE_TTL_SECONDS);

        return $this->respondSuccess($items, ['total' => count($items)]);
    }

    /**
     * @param array<string, mixed> $query
     *
     * @return array{error?: string, filters?: array<string, string>, page?: int, per_page?: int}
     */
    public static function parseListQuery(array $query): array
    {
        $page = isset($query['page']) && is_numeric($query['page']) ? max(1, (int) $query['page']) : 1;
        $perPage = isset($query['per_page']) && is_numeric($query['per_page'])
            ? min(self::MAX_PER_PAGE, max(1, (int) $query['per_page']))
            : self::DEFAULT_PER_PAGE;

        $sort = strtolower(trim((string) ($query['sort'] ?? 'latest')));
        if ($sort === '') {
            $sort = 'latest';
        }
        if (! in_array($sort, ['latest', 'oldest'], true)) {
            return ['error' => 'Parameter sort hanya mendukung latest atau oldest.'];
        }

        $from = trim((string) ($query['from'] ?? ''));
        if ($from !== '' && ! self::isValidDate($from)) {
            return ['error' => 'Parameter from harus berformat YYYY-MM-DD.'];
        }

        $to = trim((string) ($query['to'] ?? ''));
        if ($to !== '' && ! self::isValidDate($to)) {
            return ['error' => 'Parameter to harus berformat YYYY-MM-DD.'];
        }

        if ($from !== '' && $to !== '' && $from > $to) {
            return ['error' => 'Parameter from tidak boleh lebih besar dari to.'];
        }

        $search = trim((string) ($query['q'] ?? ''));
        if (mb_strlen($search) > 100) {
            $search = mb_substr($search, 0, 100);
        }

        $category = trim((string) ($query['category'] ?? ''));
        if ($category !== '' && ! preg_match('/^[a-z0-9\-_]+$/i', $category)) {
            return ['error' => 'Parameter category tidak valid.'];
        }

        $tag = trim((string) ($query['tag'] ?? ''));
        if ($tag !== '' && ! preg_match('/^[a-z0-9\-_]+$/i', $tag)) {
            return ['error' => 'Parameter tag tidak valid.'];
        }

        $filters = ['sort' => $sort];
        if ($search !== '') {
            $filters['q'] = $search;
        }
        if ($category !== '') {
            $filters['category'] = strtolower($category);
        }
        if ($tag !== '') {
            $filters['tag'] = strtolower($tag);
        }
        if ($from !== '') {
            $filters['from'] = $from;
        }
        if ($to !== '') {
            $filters['to'] = $to;
        }

        return [
            'filters' => $filters,
            'page' => $page,
            'per_page' => $perPage,
        ];
    }

    /**
     * @param array<string, mixed> $post
     *
     * @return array<string, mixed>
     */
    public static function formatPost(array $post, bool $includeContent): array
    {
        $slug = (string) ($post['slug'] ?? '');
        $thumbnail = $post['thumbnail'] ?? null;
        $thumbnailUrl = null;
        if (is_string($thumbnail) && trim($thumbnail) !== '') {
            $thumbnailUrl = filter_var($thumbnail, FILTER_VALIDATE_URL)
                ? $thumbnail
                : base_url(ltrim($thumbnail, '/'));
        }

        $cleanContent = self::sanitizeHtml((string) ($post['content'] ?? ''));
        $data = [
            'id' => (int) ($post['id'] ?? 0),
            'title' => (string) ($post['title'] ?? ''),
            'slug' => $slug,
            'url' => base_url('post/' . $slug),
            'excerpt' => self::makeExcerpt($cleanContent),
            'thumbnail' => $thumbnailUrl,
            'thumbnail_caption' => ($post['thumbnail_caption'] ?? null) !== '' ? ($post['thumbnail_caption'] ?? null) : null,
            'published_at' => self::formatIsoDate($post['published_at'] ?? null),
            'updated_at' => self::formatIsoDate($post['updated_at'] ?? null),
            'categories' => array_values($post['categories'] ?? []),
            'tags' => array_values($post['tags'] ?? []),
        ];

        if ($includeContent) {
            $data['content'] = $cleanContent;
        }

        return $data;
    }

    public static function makeExcerpt(string $html, int $wordLimit = 30): string
    {
        $spaced = (string) preg_replace('/<\/?(?:p|div|li|h[1-6]|tr|br|blockquote)\b[^>]*>/i', ' ', $html);
        $plain = html_entity_decode(strip_tags($spaced), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = trim((string) preg_replace('/\s+/u', ' ', $plain));
        if ($normalized === '') {
            return '';
        }

        $words = explode(' ', $normalized);
        if (count($words) <= $wordLimit) {
            return $normalized;
        }

        return implode(' ', array_slice($words, 0, $wordLimit)) . '...';
    }

    /**
     * Batasi HTML konten ke allowlist tag dan atribut agar konsumen OPD aman merender hasilnya.
     */
    public static function sanitizeHtml(string $html): string
    {
        $trimmed = trim($html);
        if ($trimmed === '') {
            return '';
        }

        $previousErrors = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="api-sanitize-root">' . $trimmed . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $xpath = new \DOMXPath($dom);
        $root = $xpath->query('//*[@id="api-sanitize-root"]')->item(0);
        if (! $root instanceof DOMElement) {
            return '';
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeNode(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof \DOMComment) {
                $parent->removeChild($child);
                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Buang node beserta isinya agar teks skrip atau iframe tidak bocor ke excerpt.
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'textarea', 'select', 'button'], true)) {
                $parent->removeChild($child);
                continue;
            }

            self::sanitizeNode($child);

            if (! in_array($tag, self::ALLOWED_HTML_TAGS, true)) {
                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $allowedAttrs = self::ALLOWED_HTML_ATTRS[$tag] ?? [];
            $attrNames = [];
            foreach ($child->attributes as $attr) {
                $attrNames[] = $attr->name;
            }

            foreach ($attrNames as $attrName) {
                $lowerName = strtolower($attrName);
                if (! in_array($lowerName, $allowedAttrs, true)) {
                    $child->removeAttribute($attrName);
                    continue;
                }

                if ($lowerName === 'href' || $lowerName === 'src') {
                    $url = trim($child->getAttribute($attrName));
                    if (! self::isSafeUrl($url)) {
                        $child->removeAttribute($attrName);
                    }
                }
            }

            if ($tag === 'a' && strtolower($child->getAttribute('target')) === '_blank') {
                $child->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#') || str_starts_with($url, '?')) {
            return ! str_starts_with($url, '//');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https', 'mailto'], true);
    }

    private static function formatIsoDate(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '' || $trimmed === '0000-00-00 00:00:00') {
            return null;
        }

        try {
            $timezone = new \DateTimeZone(config('App')->appTimezone ?: 'Asia/Makassar');
            return (new \DateTimeImmutable($trimmed, $timezone))->format(DATE_ATOM);
        } catch (\Exception) {
            return null;
        }
    }

    private static function isValidDate(string $value): bool
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return false;
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    /**
     * @param array<string, mixed>|list<array<string, mixed>> $data
     * @param array<string, mixed>|null                        $meta
     */
    private function respondSuccess(array $data, ?array $meta = null): ResponseInterface
    {
        $payload = [
            'status' => 'success',
            'data' => $data,
        ];

        if ($meta !== null) {
            $payload['meta'] = $meta;
        }

        return $this->response
            ->setStatusCode(200)
            ->removeHeader('Cache-Control')
            ->setHeader('Cache-Control', 'public, max-age=' . self::CACHE_TTL_SECONDS . ', stale-while-revalidate=60')
            ->setJSON($payload);
    }

    private function respondError(string $message, int $statusCode): ResponseInterface
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->removeHeader('Cache-Control')
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON([
                'status' => 'error',
                'message' => $message,
            ]);
    }
}
