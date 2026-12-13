<?php
require_once __DIR__ . '/db.php';

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    return preg_replace('/[\s-]+/', '-', $text);
}

function getCategories(bool $visibleOnly = true): array {
    global $pdo;
    $where = $visibleOnly ? 'WHERE is_visible=1' : '';
    return $pdo->query("SELECT * FROM categories $where ORDER BY sort_order ASC")->fetchAll();
}

function getFeaturedBooks(int $limit = 6): array {
    global $pdo;
    $settings = $pdo->query("SELECT * FROM featured_settings WHERE id=1")->fetch();
    if (!$settings || $settings['mode'] === 'latest') {
        $count = $settings ? (int)$settings['latest_count'] : $limit;
        $stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.is_visible=1
            ORDER BY b.published_date DESC, b.created_at DESC LIMIT ?");
        $stmt->execute([$count]);
    } else {
        $stmt = $pdo->query("SELECT b.*, b.cover_card, c.name as category_name FROM books b
            JOIN featured_manual fm ON fm.book_id = b.id
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.is_visible=1
            ORDER BY fm.sort_order ASC");
    }
    return $stmt->fetchAll();
}

function getLatestBooks(int $limit = 4): array {
    global $pdo;
    $stmt = $pdo->query("SELECT b.*, c.name as category_name FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.is_latest=1 AND b.is_visible=1
        ORDER BY b.created_at DESC LIMIT $limit");
    return $stmt->fetchAll();
}

function getBookBySlug(string $slug): ?array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.slug=? AND b.is_visible=1");
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function getBookReviews(int $bookId): array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE book_id=? AND is_visible=1 ORDER BY created_at DESC");
    $stmt->execute([$bookId]);
    return $stmt->fetchAll();
}

function getActiveSlides(): array {
    global $pdo;
    return $pdo->query("SELECT * FROM slideshow WHERE is_active=1 ORDER BY sort_order ASC")->fetchAll();
}

function getBooksByCategory(int $catId): array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM books b
        LEFT JOIN categories c ON b.category_id = c.id
        WHERE b.category_id=? AND b.is_visible=1 ORDER BY b.created_at DESC");
    $stmt->execute([$catId]);
    return $stmt->fetchAll();
}

function getAllBooks(?int $catId = null): array {
    global $pdo;
    if ($catId) {
        $stmt = $pdo->prepare("SELECT b.*, c.name as category_name FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.category_id=? AND b.is_visible=1 ORDER BY b.created_at DESC");
        $stmt->execute([$catId]);
    } else {
        $stmt = $pdo->query("SELECT b.*, c.name as category_name FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.is_visible=1 ORDER BY b.created_at DESC");
    }
    return $stmt->fetchAll();
}

function getRealIp(): string {
    foreach (['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','HTTP_X_REAL_IP','REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return $ip;
        }
    }
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    return $ip === '::1' ? '127.0.0.1' : $ip;
}

function trackPageVisit(string $page): void {
    global $pdo;
    if (session_status() === PHP_SESSION_NONE) session_start();
    $ip  = getRealIp();
    $sid = session_id();
    $ua  = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 499);
    // normalize: strip base prefix and .php, unify home
    $page = preg_replace('#^/Projects/Ebook#i', '', $page);
    $page = preg_replace('#/index\.php$#', '/', $page);
    $page = preg_replace('#\.php$#', '', $page);
    if ($page === '') $page = '/';
    // deduplicate: skip if same session visited same normalized page in last 30 seconds
    $recent = $pdo->prepare("SELECT id FROM page_visits WHERE session_id=? AND page=? AND visited_at > NOW() - INTERVAL 30 SECOND LIMIT 1");
    $recent->execute([$sid, $page]);
    if (!$recent->fetchColumn()) {
        $pdo->prepare("INSERT INTO page_visits (page, ip, session_id, user_agent) VALUES (?,?,?,?)")
            ->execute([$page, $ip, $sid, $ua]);
    }
    $pdo->prepare("INSERT INTO live_sessions (session_id, current_page) VALUES (?,?)
        ON DUPLICATE KEY UPDATE current_page=?, last_seen=NOW()")
        ->execute([$sid, $page, $page]);
}

function coverUrl(?string $path): string {
    if (!$path) return 'assets/images/default-cover.svg';
    if (strpos($path, '/') !== false) return $path;
    return 'assets/images/covers/' . $path;
}

function cardCoverUrl(?string $cardPath, ?string $coverPath): string {
    $path = $cardPath ?: $coverPath;
    return coverUrl($path);
}

function slideUrl(?string $path): string {
    if (!$path) return '';
    if (strpos($path, '/') !== false) return $path;
    return 'assets/images/slideshow/' . $path;
}

function sampleUrl(?string $path): string {
    if (!$path) return '';
    if (strpos($path, '/') !== false) return $path;
    return 'assets/images/samples/' . $path;
}

function starRating(float $rating): string {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating ? '★' : '☆';
    }
    return $html;
}

function avgRating(int $bookId): float {
    global $pdo;
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg FROM reviews WHERE book_id=? AND is_visible=1");
    $stmt->execute([$bookId]);
    return round((float)($stmt->fetch()['avg'] ?? 0), 1);
}

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
