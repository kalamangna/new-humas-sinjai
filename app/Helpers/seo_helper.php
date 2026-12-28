<?php

if (!function_exists('generate_seo_tags')) {
    /**
     * Generates standard SEO meta tags
     */
    function generate_seo_tags(array $data = []): string
    {
        $title = isset($data['title']) ? esc($data['title']) . ' - Humas Sinjai' : 'Humas Sinjai - Portal Berita Resmi Pemerintah Kabupaten Sinjai';
        $description = isset($data['description']) ? esc(limit_char($data['description'], 160)) : 'Portal Berita Resmi Pemerintah Kabupaten Sinjai #samasamaki';
        $keywords = isset($data['keywords']) ? esc($data['keywords']) : 'Humas Sinjai, Berita Sinjai, Sinjai, Pemerintah Kabupaten Sinjai';
        $author = isset($data['author']) ? esc($data['author']) : 'Humas Sinjai';
        $image = isset($data['image']) ? $data['image'] : base_url('meta.png');
        $url = current_url();
        $baseUrlTrimmed = rtrim(base_url(), '/');

        if (!empty($data['canonical'])) {
            $canonical = $data['canonical'];
        } elseif (rtrim($url, '/') === $baseUrlTrimmed) {
            $canonical = base_url();
        } else {
            $canonical = rtrim($url, '/');
        }

        $robots = !empty($data['robots']) ? esc($data['robots']) : 'index, follow, max-image-preview:large';
        
        $ext = strtolower(pathinfo(parse_url($image, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $imageType = 'image/png';
        } elseif ($ext === 'webp') {
            $imageType = 'image/webp';
        } else {
            $imageType = 'image/jpeg';
        }

        $ogType = !empty($data['type']) ? esc((string) $data['type'], 'attr') : 'website';
        $canonicalEscaped = esc($canonical, 'attr');
        $imageEscaped = esc($image, 'attr');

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
        $str = strip_tags($str);
        if (strlen($str) <= $limit) {
            return $str;
        }
        return substr($str, 0, $limit - 3) . '...';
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

