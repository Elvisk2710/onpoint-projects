<?php
declare(strict_types=1);

/**
 * Read-side queries for the public website pages (blog list, post page, projects).
 * Every function degrades to "nothing" if the database is unreachable, so the
 * rest of the site keeps working.
 */

const PUBLIC_POST_SQL = "p.status = 'published' AND p.published_at IS NOT NULL AND p.published_at <= NOW()";

function public_post_count(): int
{
    $pdo = db(false);
    if (!$pdo) {
        return 0;
    }
    try {
        return (int) $pdo->query('SELECT COUNT(*) FROM posts p WHERE ' . PUBLIC_POST_SQL)->fetchColumn();
    } catch (Throwable $e) {
        error_log('content: ' . $e->getMessage());
        return 0;
    }
}

function public_posts(int $limit, int $offset = 0): array
{
    $pdo = db(false);
    if (!$pdo) {
        return [];
    }
    try {
        $stmt = $pdo->prepare(
            'SELECT p.*, a.name AS author FROM posts p LEFT JOIN admins a ON a.id = p.author_id
             WHERE ' . PUBLIC_POST_SQL . ' ORDER BY p.published_at DESC, p.id DESC LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        error_log('content: ' . $e->getMessage());
        return [];
    }
}

function public_post(string $slug): ?array
{
    $pdo = db(false);
    if (!$pdo) {
        return null;
    }
    try {
        $stmt = $pdo->prepare(
            'SELECT p.*, a.name AS author FROM posts p LEFT JOIN admins a ON a.id = p.author_id
             WHERE p.slug = ? AND ' . PUBLIC_POST_SQL
        );
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    } catch (Throwable $e) {
        error_log('content: ' . $e->getMessage());
        return null;
    }
}

/** @param '<'|'>' $cmp '<' = older post, '>' = newer post */
function adjacent_post(array $post, string $cmp): ?array
{
    $pdo = db(false);
    if (!$pdo || !in_array($cmp, ['<', '>'], true)) {
        return null;
    }
    $dir = $cmp === '<' ? 'DESC' : 'ASC';
    try {
        $stmt = $pdo->prepare(
            "SELECT p.slug, p.title FROM posts p WHERE " . PUBLIC_POST_SQL . "
             AND (p.published_at $cmp ? OR (p.published_at = ? AND p.id $cmp ?))
             ORDER BY p.published_at $dir, p.id $dir LIMIT 1"
        );
        $stmt->execute([$post['published_at'], $post['published_at'], $post['id']]);
        return $stmt->fetch() ?: null;
    } catch (Throwable $e) {
        error_log('content: ' . $e->getMessage());
        return null;
    }
}

function post_path(string $slug): string
{
    return rtrim(BLOG_PATH, '/') . '/' . rawurlencode($slug);
}

function post_summary(array $p): string
{
    return $p['excerpt'] ?: excerpt_from_html($p['body_html'] ?? '', 180);
}

// ----- Projects (engineering) ---------------------------------------------

function public_projects(int $limit = 50, bool $featuredOnly = false, string $status = ''): array
{
    $pdo = db(false);
    if (!$pdo || !FEATURE_PROJECTS) {
        return [];
    }
    $sql = 'SELECT * FROM projects WHERE is_published = 1';
    $params = [];
    if ($featuredOnly) {
        $sql .= ' AND featured = 1';
    }
    if (in_array($status, ['planned', 'ongoing', 'completed', 'on_hold'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    $sql .= ' ORDER BY featured DESC, sort_order ASC, COALESCE(end_date, start_date, created_at) DESC LIMIT ' . max(1, min(100, $limit));
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        error_log('content: ' . $e->getMessage());
        return [];
    }
}

function public_project(string $slug): ?array
{
    $pdo = db(false);
    if (!$pdo || !FEATURE_PROJECTS) {
        return null;
    }
    try {
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE slug = ? AND is_published = 1');
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    } catch (Throwable $e) {
        error_log('content: ' . $e->getMessage());
        return null;
    }
}

function latest_posts(int $n): array
{
    return public_posts($n);
}

function project_path(string $slug): string
{
    return rtrim(PROJECTS_PATH, '/') . '/' . rawurlencode($slug);
}

// ----- Redirects & related content (SEO) ----------------------------------

/** Current slug for an old one (after a rename), or null. */
function slug_redirect(string $kind, string $oldSlug): ?string
{
    $pdo = db(false);
    if (!$pdo) {
        return null;
    }
    try {
        $table = $kind === 'project' ? 'projects' : 'posts';
        $stmt = $pdo->prepare("SELECT t.slug FROM redirects r JOIN `$table` t ON t.id = r.target_id WHERE r.kind = ? AND r.old_slug = ?");
        $stmt->execute([$kind, $oldSlug]);
        $slug = $stmt->fetchColumn();
        return $slug ? (string) $slug : null;
    } catch (Throwable $e) {
        error_log('content: ' . $e->getMessage());
        return null;
    }
}

/** Remember that $oldSlug used to belong to this item (admin side; call when a slug changes). */
function remember_old_slug(string $kind, string $oldSlug, int $targetId): void
{
    if ($oldSlug === '') {
        return;
    }
    db()->prepare('INSERT INTO redirects (kind, old_slug, target_id) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE target_id = VALUES(target_id)')
        ->execute([$kind, $oldSlug, $targetId]);
}

/** A slug now in use must not also be a redirect source. */
function forget_slug_redirect(string $kind, string $slug): void
{
    db()->prepare('DELETE FROM redirects WHERE kind = ? AND old_slug = ?')->execute([$kind, $slug]);
}

/** Issue a 301 to the renamed post/project if one exists. Call before outputting a 404. */
function redirect_if_renamed(string $kind, string $slug): void
{
    if (!preg_match('/^[a-z0-9-]{1,190}$/', $slug)) {
        return;
    }
    if ($new = slug_redirect($kind, $slug)) {
        header('Location: ' . SITE_URL . ($kind === 'project' ? project_path($new) : post_path($new)), true, 301);
        exit;
    }
}

/** Other recent posts for the "keep reading" blocks (internal links help crawling and AI context). */
function related_posts(array $post, int $n = 3): array
{
    $out = [];
    foreach (public_posts($n + 2) as $p) {
        if ((int) $p['id'] !== (int) $post['id']) {
            $out[] = $p;
        }
        if (count($out) >= $n) {
            break;
        }
    }
    return $out;
}

/** Timestamp (MySQL format) of the most recently changed public post, or null. */
function latest_post_update(): ?string
{
    $pdo = db(false);
    if (!$pdo) {
        return null;
    }
    try {
        $v = $pdo->query('SELECT MAX(p.updated_at) FROM posts p WHERE ' . PUBLIC_POST_SQL)->fetchColumn();
        return $v ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

// ---------------------------------------------------------------------------
// Editable website content (services, testimonials, FAQs...) and standalone pages
// ---------------------------------------------------------------------------

/** Slugs a standalone page may not use (real folders/files, or handled elsewhere). */
const RESERVED_PAGE_SLUGS = ['admin', 'api', 'assets', 'blog', 'uploads', 'projects', 'includes', 'src', 'migrations', 'pages', 'sitemap', 'feed', 'robots', 'install', 'index', 'page', 'llms'];

/** Content kinds this site manages. Defined per site in includes/profile.php → site_content_kinds(). */
function content_kinds(): array
{
    return function_exists('site_content_kinds') ? site_content_kinds() : [];
}

/** SQL that creates the content tables (idempotent). Mirrors schema.sql. */
function content_create_tables(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS content_items (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(32) NOT NULL, icon VARCHAR(40) NULL,
      title VARCHAR(255) NOT NULL DEFAULT '', subtitle VARCHAR(255) NULL, meta VARCHAR(255) NULL, body TEXT NULL, tags TEXT NULL,
      sort_order INT NOT NULL DEFAULT 0, is_active TINYINT(1) NOT NULL DEFAULT 1,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      INDEX idx_content_kind (kind, is_active, sort_order)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $pdo->exec("CREATE TABLE IF NOT EXISTS pages (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(190) NOT NULL UNIQUE, title VARCHAR(255) NOT NULL,
      body_html MEDIUMTEXT NULL, meta_description VARCHAR(320) NULL, is_published TINYINT(1) NOT NULL DEFAULT 1,
      show_in_footer TINYINT(1) NOT NULL DEFAULT 1, sort_order INT NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

/**
 * First-run setup: creates the tables if missing and loads this site's starting content once
 * (flagged in site_settings so anything an admin later deletes stays deleted). Returns true when the DB is usable.
 */
function content_boot(): bool
{
    static $ok = null;
    if ($ok !== null) {
        return $ok;
    }
    $pdo = db(false);
    if (!$pdo) {
        return $ok = false;
    }
    try {
        if (setting('content_seeded') === '1') {
            return $ok = true;
        }
        content_create_tables($pdo);
        $claim = $pdo->prepare("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('content_seeded', '1')");
        $claim->execute();
        if ($claim->rowCount() === 1 && function_exists('site_content_seed')) {
            try {
                $seed = site_content_seed();
                $ins = $pdo->prepare('INSERT INTO content_items (kind, icon, title, subtitle, meta, body, tags, sort_order) VALUES (?,?,?,?,?,?,?,?)');
                foreach ($seed['items'] ?? [] as $kind => $rows) {
                    $cols = content_kinds()[$kind]['cols'] ?? [];
                    foreach ($rows as $i => $row) {
                        $v = ['icon' => null, 'title' => '', 'subtitle' => null, 'meta' => null, 'body' => null, 'tags' => null];
                        foreach ($cols as $n => $col) {
                            $val = $row[$n] ?? null;
                            $v[$col] = is_array($val) ? implode("\n", $val) : $val;
                        }
                        $ins->execute([$kind, $v['icon'], $v['title'], $v['subtitle'], $v['meta'], $v['body'], $v['tags'], ($i + 1) * 10]);
                    }
                }
                $pg = $pdo->prepare('INSERT IGNORE INTO pages (slug, title, body_html, meta_description, show_in_footer, sort_order) VALUES (?,?,?,?,?,?)');
                foreach ($seed['pages'] ?? [] as $i => $page) {
                    $pg->execute([$page['slug'], $page['title'], sanitize_html($page['body']), $page['description'] ?? null, $page['footer'] ?? 1, ($i + 1) * 10]);
                }
            } catch (Throwable $e) {
                $pdo->exec("DELETE FROM site_settings WHERE setting_key = 'content_seeded'");
                throw $e;
            }
        }
        settings(true);
        return $ok = true;
    } catch (Throwable $e) {
        error_log('content_boot: ' . $e->getMessage());
        return $ok = false;
    }
}

/**
 * Active items of one kind as plain tuples in the order of the kind's `cols`
 * (tags become arrays). Falls back to the built-in starting content if the database is unreachable.
 */
function content_rows(string $kind): array
{
    $cols = content_kinds()[$kind]['cols'] ?? [];
    $toTuple = static function (array $r) use ($cols): array {
        $t = [];
        foreach ($cols as $c) {
            $v = $r[$c] ?? '';
            $t[] = $c === 'tags' ? array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $v) ?: []))) : (string) $v;
        }
        return $t;
    };
    if (content_boot()) {
        try {
            $stmt = db()->prepare('SELECT * FROM content_items WHERE kind = ? AND is_active = 1 ORDER BY sort_order, id');
            $stmt->execute([$kind]);
            return array_map($toTuple, $stmt->fetchAll());
        } catch (Throwable $e) {
            error_log('content_rows: ' . $e->getMessage());
        }
    }
    $fallback = function_exists('site_content_seed') ? (site_content_seed()['items'][$kind] ?? []) : [];
    return array_map(static fn (array $row): array => array_map(static fn ($v) => $v, array_pad($row, count($cols), '')), $fallback);
}

function content_page(string $slug, bool $publishedOnly = true): ?array
{
    if (!content_boot()) {
        $seed = function_exists('site_content_seed') ? (site_content_seed()['pages'] ?? []) : [];
        foreach ($seed as $p) {
            if ($p['slug'] === $slug) {
                return ['slug' => $p['slug'], 'title' => $p['title'], 'body_html' => $p['body'], 'meta_description' => $p['description'] ?? '', 'updated_at' => date('Y-m-d H:i:s')];
            }
        }
        return null;
    }
    try {
        $stmt = db()->prepare('SELECT * FROM pages WHERE slug = ?' . ($publishedOnly ? ' AND is_published = 1' : ''));
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

/** Published standalone pages (for footers, sitemap, llms.txt). */
function public_pages(bool $footerOnly = false): array
{
    if (!content_boot()) {
        return [];
    }
    try {
        $rows = db()->query('SELECT slug, title, meta_description, updated_at FROM pages WHERE is_published = 1' . ($footerOnly ? ' AND show_in_footer = 1' : '') . ' ORDER BY sort_order, id')->fetchAll();
        $own = function_exists('site_reserved_page_slugs') ? site_reserved_page_slugs() : []; // pages this site serves from its own files
        return array_values(array_filter($rows, static fn (array $r): bool => !in_array($r['slug'], $own, true)));
    } catch (Throwable $e) {
        return [];
    }
}
