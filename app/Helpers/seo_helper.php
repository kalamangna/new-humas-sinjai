<?php

if (!function_exists('generate_seo_tags')) {
    /**
     * Generates standard SEO meta tags
     */
    function generate_seo_tags(array $data = []): string
    {
        $escapeAttr = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $title = !empty($data['title'])
            ? $escapeAttr(trim(strip_tags((string) $data['title']))) . ' - Humas Sinjai'
            : 'Humas Sinjai - Portal Berita Resmi Pemerintah Kabupaten Sinjai';
        $rawDescription = !empty($data['description'])
            ? limit_char((string) $data['description'], 160)
            : 'Portal Berita Resmi Pemerintah Kabupaten Sinjai #samasamaki';
        $description = $escapeAttr($rawDescription);
        $rawKeywords = trim((string) ($data['keywords'] ?? ''));
        $keywords = $escapeAttr($rawKeywords !== '' ? $rawKeywords : 'Humas Sinjai, Berita Sinjai, Sinjai, Pemerintah Kabupaten Sinjai');
        $author = $escapeAttr((string) ($data['author'] ?? 'Humas Sinjai'));
        $image = (string) ($data['image'] ?? base_url('meta.png'));
        $url = current_url();
        $baseUrlTrimmed = rtrim(base_url(), '/');

        if (!empty($data['canonical'])) {
            $canonical = (string) $data['canonical'];
        } elseif (rtrim($url, '/') === $baseUrlTrimmed) {
            $canonical = base_url();
        } else {
            $canonical = rtrim($url, '/');
        }

        $robots = !empty($data['robots']) ? $escapeAttr((string) $data['robots']) : 'index, follow, max-image-preview:large';
        
        $ext = strtolower(pathinfo(parse_url($image, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $imageType = 'image/png';
        } elseif ($ext === 'webp') {
            $imageType = 'image/webp';
        } else {
            $imageType = 'image/jpeg';
        }

        // Gunakan htmlspecialchars agar URL tetap https:// utuh (esc('attr') CI4 mengubah : dan / menjadi entitas hex).
        $ogType = !empty($data['type']) ? $escapeAttr((string) $data['type']) : 'website';
        $canonicalEscaped = $escapeAttr($canonical);
        $imageEscaped = $escapeAttr($image);

        $tags = [
            '<title>' . $title . '</title>',
            '<meta name="description" content="' . $description . '">',
            '<meta name="keywords" content="' . $keywords . '">',
            '<meta name="author" content="' . $author . '">',
            '<meta name="image" content="' . $imageEscaped . '">',
            '<meta name="robots" content="' . $robots . '">',
            '<link rel="canonical" href="' . $canonicalEscaped . '">',
            '',
            '<!-- Open Graph -->',
            '<meta property="og:locale" content="id_ID">',
            '<meta property="og:title" content="' . $title . '">',
            '<meta property="og:description" content="' . $description . '">',
            '<meta property="og:type" content="' . $ogType . '">',
            '<meta property="og:url" content="' . $canonicalEscaped . '">',
            '<meta property="og:image" content="' . $imageEscaped . '">',
            '<meta property="og:image:width" content="1200">',
            '<meta property="og:image:height" content="630">',
            '<meta property="og:image:type" content="' . $imageType . '">',
            '<meta property="og:site_name" content="Humas Sinjai">',
            '',
            '<!-- Twitter Card -->',
            '<meta name="twitter:card" content="summary_large_image">',
            '<meta name="twitter:title" content="' . $title . '">',
            '<meta name="twitter:description" content="' . $description . '">',
            '<meta name="twitter:image" content="' . $imageEscaped . '">',
        ];

        return implode("
    ", $tags);
    }
}

if (!function_exists('limit_char')) {
    function limit_char(string $str, int $limit = 160): string
    {
        $plain = html_entity_decode(strip_tags($str), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = trim((string) preg_replace('/\s+/u', ' ', $plain));
        if (mb_strlen($normalized, 'UTF-8') <= $limit) {
            return $normalized;
        }

        $truncated = mb_substr($normalized, 0, max(1, $limit - 3), 'UTF-8');
        $lastSpace = mb_strrpos($truncated, ' ', 0, 'UTF-8');
        if ($lastSpace !== false && $lastSpace > (int) ($limit * 0.6)) {
            $truncated = mb_substr($truncated, 0, $lastSpace, 'UTF-8');
        }

        return rtrim($truncated, " \t\n\r\0\x0B.,;:") . '...';
    }
}

if (!function_exists('generate_schema_org')) {
    /**
     * Generates Organization JSON-LD
     */
    function generate_schema_org(): string
    {
        $sameAs = array_values(array_filter([
            function_exists('get_setting') ? get_setting('social_facebook') : null,
            function_exists('get_setting') ? get_setting('social_instagram') : null,
            function_exists('get_setting') ? get_setting('social_youtube') : null,
            function_exists('get_setting') ? get_setting('social_tiktok') : null,
            function_exists('get_setting') ? get_setting('social_twitter') : null,
        ]));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Humas Sinjai',
            'url' => base_url(),
            'logo' => base_url('logo.png'),
        ];

        if ($sameAs !== []) {
            $schema['sameAs'] = $sameAs;
        }

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PRETTY_PRINT) . '</script>';
    }
}

if (!function_exists('generate_schema_news')) {
    /**
     * Generates NewsArticle JSON-LD
     */
    function generate_schema_news(array $post): string
    {
        $rawPublished = $post['published_at'] ?? ($post['created_at'] ?? null);
        $publishedTs = (is_string($rawPublished) && $rawPublished !== '' && $rawPublished !== '0000-00-00 00:00:00')
            ? strtotime($rawPublished)
            : false;
        $publishedAt = $publishedTs !== false ? date('c', $publishedTs) : date('c');

        $rawModified = $post['updated_at'] ?? null;
        $modifiedTs = (is_string($rawModified) && $rawModified !== '' && $rawModified !== '0000-00-00 00:00:00')
            ? strtotime($rawModified)
            : false;
        $modifiedAt = $modifiedTs !== false ? date('c', $modifiedTs) : $publishedAt;
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $post['title'],
            'image' => [
                !empty($post['thumbnail']) 
                    ? (filter_var($post['thumbnail'], FILTER_VALIDATE_URL) ? $post['thumbnail'] : base_url($post['thumbnail'])) 
                    : base_url('meta.png')
            ],
            'datePublished' => $publishedAt,
            'dateModified' => $modifiedAt,
            'author' => [
                [
                    '@type' => 'Person',
                    'name' => $post['author_name'] ?? 'Humas Sinjai',
                    'url' => base_url()
                ]
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Humas Sinjai',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => base_url('logo.png')
                ]
            ],
            'description' => limit_char($post['content'], 160)
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PRETTY_PRINT) . '</script>';
    }
}

if (!function_exists('generate_schema_breadcrumb')) {
    /**
     * Generates BreadcrumbList JSON-LD
     */
    function generate_schema_breadcrumb(array $items): string
    {
        $itemListElement = [];
        $i = 1;
        
        // Always start with Home
        $itemListElement[] = [
            '@type' => 'ListItem',
            'position' => $i++,
            'name' => 'Beranda',
            'item' => base_url()
        ];

        foreach ($items as $name => $url) {
            $itemListElement[] = [
                '@type' => 'ListItem',
                'position' => $i++,
                'name' => $name,
                'item' => $url
            ];
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemListElement
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PRETTY_PRINT) . '</script>';
    }
}

if (!function_exists('generate_schema_website')) {
    /**
     * Generates WebSite JSON-LD with Sitelinks Searchbox
     */
    function generate_schema_website(): string
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => 'Humas Sinjai',
            'url'      => base_url(),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => base_url('search') . '?q={search_term_string}'
                ],
                'query-input' => 'required name=search_term_string'
            ]
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PRETTY_PRINT) . '</script>';
    }
}

