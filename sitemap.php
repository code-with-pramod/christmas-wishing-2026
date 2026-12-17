<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (!Database::isInstalled()) {
    http_response_code(503);
    exit;
}

header('Content-Type: application/xml; charset=UTF-8');

$urls = [
    ['loc' => site_url('/'), 'lastmod' => date('Y-m-d'), 'priority' => '1.0'],
    ['loc' => site_url('christmas-wishes/'), 'lastmod' => date('Y-m-d'), 'priority' => '0.9'],
    ['loc' => site_url('christmas-images/'), 'lastmod' => date('Y-m-d'), 'priority' => '0.9'],
    ['loc' => site_url('christmas-quotes/'), 'lastmod' => date('Y-m-d'), 'priority' => '0.9'],
    ['loc' => site_url('create-greeting/'), 'lastmod' => date('Y-m-d'), 'priority' => '0.9'],
    ['loc' => site_url('christmas-games/'), 'lastmod' => date('Y-m-d'), 'priority' => '0.7'],
];

// Published wish categories
foreach (db()->query("SELECT slug, updated_at FROM wish_categories WHERE status='published' ORDER BY sort_order ASC") as $r) {
    $urls[] = ['loc' => site_url($r['slug'] . '/'), 'lastmod' => substr((string)$r['updated_at'], 0, 10), 'priority' => '0.85'];
}

// Published image detail pages
foreach (db()->query("SELECT slug, updated_at FROM images WHERE status='published' ORDER BY id DESC LIMIT 1000") as $r) {
    $urls[] = ['loc' => site_url('image/' . $r['slug']), 'lastmod' => substr((string)$r['updated_at'], 0, 10), 'priority' => '0.75'];
}

// Published static pages
foreach (db()->query("SELECT slug, updated_at FROM pages WHERE status='published'") as $r) {
    $urls[] = ['loc' => site_url($r['slug']), 'lastmod' => substr((string)$r['updated_at'], 0, 10), 'priority' => '0.6'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "
";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "
";
$seen = [];
foreach ($urls as $u) {
    if (isset($seen[$u['loc']])) continue;
    $seen[$u['loc']] = true;
    echo "  <url>
";
    echo "    <loc>" . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>
";
    echo "    <lastmod>" . htmlspecialchars($u['lastmod'] ?: date('Y-m-d'), ENT_XML1, 'UTF-8') . "</lastmod>
";
    echo "    <priority>" . htmlspecialchars($u['priority'], ENT_XML1, 'UTF-8') . "</priority>
";
    echo "  </url>
";
}
echo "</urlset>
";
