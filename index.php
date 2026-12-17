<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

if (!Database::isInstalled()) {
    header('Location: /install/');
    exit;
}

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/ads.php';

init_secure_session();
send_security_headers();

// Auto-publish scheduled wishes whose time has arrived
try {
    db()->exec("UPDATE wishes SET status = 'published' WHERE status = 'scheduled' AND scheduled_at IS NOT NULL AND scheduled_at <= NOW()");
} catch (Throwable $e) {
    // non-fatal
}

$routeRaw = $_GET['route'] ?? trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$route = trim($routeRaw, '/');

// Check 301 redirects first
if ($route !== '') {
    check_and_apply_redirects($route);
}

$currentPage = 'home';
$extraScripts = [];

if ($route === '') {
    $currentPage = 'home';
    record_page_view('/', 'Home');
    require PAGES_PATH . '/home.php';
    exit;
}

if ($route === 'christmas-wishes') {
    $currentPage = 'wishes';
    record_page_view('/christmas-wishes/', 'Christmas Wishes 2026');
    require PAGES_PATH . '/wishes.php';
    exit;
}

if ($route === 'christmas-images') {
    $currentPage = 'images';
    record_page_view('/christmas-images/', 'Christmas Images 2026');
    require PAGES_PATH . '/images.php';
    exit;
}

if (preg_match('#^image/([a-z0-9\-]+)$#', $route, $m)) {
    $currentPage = 'image-detail';
    $imageSlug = $m[1];
    record_page_view('/image/' . $imageSlug, 'Christmas Image');
    require PAGES_PATH . '/image-detail.php';
    exit;
}

if ($route === 'christmas-quotes') {
    $currentPage = 'quotes';
    record_page_view('/christmas-quotes/', 'Christmas Quotes & Shayari');
    require PAGES_PATH . '/quotes.php';
    exit;
}

if ($route === 'create-greeting') {
    $currentPage = 'greeting-generator';
    record_page_view('/create-greeting/', 'Create Christmas Greeting');
    require PAGES_PATH . '/greeting-generator.php';
    exit;
}

if (preg_match('#^greeting/([A-Za-z0-9]{6,24})$#', $route, $m)) {
    $currentPage = 'greeting-view';
    $shareToken = $m[1];
    record_page_view('/greeting/' . $shareToken, 'Personalized Christmas Greeting');
    require PAGES_PATH . '/greeting-view.php';
    exit;
}

if ($route === 'christmas-games') {
    $currentPage = 'games';
    record_page_view('/christmas-games/', 'Christmas Games');
    require PAGES_PATH . '/games.php';
    exit;
}

if ($route === 'search') {
    $currentPage = 'search';
    record_page_view('/search', 'Search');
    require PAGES_PATH . '/search.php';
    exit;
}

if ($route === 'contact-us') {
    $currentPage = 'contact-us';
    record_page_view('/contact-us', 'Contact Us');
    require PAGES_PATH . '/contact.php';
    exit;
}

// Check Wish Category slugs (e.g., /christmas-wishes-for-friends/)
$catStmt = db()->prepare("SELECT * FROM wish_categories WHERE slug = ? AND status = 'published' LIMIT 1");
$catStmt->execute([$route]);
$wishCategory = $catStmt->fetch();
if ($wishCategory) {
    $currentPage = 'wish-category';
    record_page_view('/' . $route . '/', $wishCategory['name']);
    require PAGES_PATH . '/wish-category.php';
    exit;
}

// Check Static CMS Pages (about-us, privacy-policy, terms-and-conditions, disclaimer, cookie-policy)
$pageStmt = db()->prepare("SELECT * FROM pages WHERE slug = ? AND status = 'published' LIMIT 1");
$pageStmt->execute([$route]);
$staticPage = $pageStmt->fetch();
if ($staticPage) {
    $currentPage = $staticPage['slug'];
    record_page_view('/' . $route, $staticPage['title']);
    require PAGES_PATH . '/page.php';
    exit;
}

// 404 Not Found
http_response_code(404);
$currentPage = '404';
require PAGES_PATH . '/404.php';
