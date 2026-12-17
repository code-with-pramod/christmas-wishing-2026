<?php
declare(strict_types=1);

function render_seo_head(array $meta = []): string
{
    $siteName = get_setting('site_name', 'Merry Christmas 2026 Wishes');
    $title = $meta['title'] ?? get_setting('seo_default_title', $siteName);
    $desc = $meta['description'] ?? get_setting('seo_default_description', get_setting('site_description', ''));
    $canonical = $meta['canonical'] ?? site_url(ltrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/'));
    $robots = $meta['robots'] ?? get_setting('seo_robots_default', 'index, follow');
    $ogImage = $meta['image'] ?? site_url(get_setting('seo_og_image', 'assets/images/gallery/merry-christmas-2026-gold.png'));
    $ogType = $meta['type'] ?? 'website';
    $gsc = get_setting('seo_gsc_verification', '');

    $out = [];
    $out[] = '<title>' . e($title) . '</title>';
    $out[] = '<meta name="description" content="' . e($desc) . '">';
    $out[] = '<meta name="robots" content="' . e($robots) . '">';
    $out[] = '<link rel="canonical" href="' . e($canonical) . '">';
    if ($gsc !== '') {
        $out[] = '<meta name="google-site-verification" content="' . e($gsc) . '">';
    }

    // Open Graph
    $out[] = '<meta property="og:site_name" content="' . e($siteName) . '">';
    $out[] = '<meta property="og:type" content="' . e($ogType) . '">';
    $out[] = '<meta property="og:title" content="' . e($title) . '">';
    $out[] = '<meta property="og:description" content="' . e($desc) . '">';
    $out[] = '<meta property="og:url" content="' . e($canonical) . '">';
    $out[] = '<meta property="og:image" content="' . e($ogImage) . '">';

    // Twitter / X Card
    $out[] = '<meta name="twitter:card" content="summary_large_image">';
    $out[] = '<meta name="twitter:title" content="' . e($title) . '">';
    $out[] = '<meta name="twitter:description" content="' . e($desc) . '">';
    $out[] = '<meta name="twitter:image" content="' . e($ogImage) . '">';

    // Schema.org JSON-LD
    if (get_setting('seo_schema_enabled', '1') === '1') {
        $graph = [
            [
                '@type' => 'Organization',
                '@id'   => site_url() . '#organization',
                'name'  => $siteName,
                'url'   => site_url(),
                'logo'  => site_url(get_setting('site_logo', 'assets/images/logo.svg')),
            ],
            [
                '@type'           => 'WebSite',
                '@id'             => site_url() . '#website',
                'name'            => $siteName,
                'url'             => site_url(),
                'potentialAction' => [
                    '@type'       => 'SearchAction',
                    'target'      => site_url('search?q={search_term_string}'),
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@type'       => 'WebPage',
                '@id'         => $canonical . '#webpage',
                'url'         => $canonical,
                'name'        => $title,
                'description' => $desc,
                'isPartOf'    => ['@id' => site_url() . '#website'],
            ],
        ];

        if (!empty($meta['breadcrumbs']) && is_array($meta['breadcrumbs'])) {
            $bList = [];
            foreach ($meta['breadcrumbs'] as $i => $b) {
                $bList[] = [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $b['label'],
                    'item'     => $b['url'] ?? $canonical,
                ];
            }
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $bList];
        }

        if (!empty($meta['schema_extra']) && is_array($meta['schema_extra'])) {
            $graph[] = $meta['schema_extra'];
        }

        $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $out[] = '<script type="application/ld+json">' . $json . '</script>';
    }

    return implode("
  ", $out);
}
