<?php
/*
 * Blog helpers shared by the public pages (blog.php, blog-post.php, blog-sitemap.php)
 * and the admin panel (admin/).
 *
 * How a post's URL works: every published post has a tiny "stub" file in the site
 * root named <slug>.php (for example persistent-cough.php). The stub only sets the
 * slug and loads blog-post.php, which reads the post from the database. The admin
 * creates, renames and deletes these stubs; they carry BLOG_STUB_MARKER so that the
 * admin never touches a real page of the site.
 */

require_once __DIR__ . '/../config/db.php';

date_default_timezone_set('Asia/Kolkata');

define('BLOG_STUB_MARKER', 'BLOG-ADMIN-STUB');
define('BLOG_POSTS_PER_PAGE', 10);
define('BLOG_ADMIN_SESSION', 'rkch_blog_admin');
define('BLOG_ADMIN_IDLE_SECONDS', 7200); // log out after 2 hours without activity
define('BLOG_UPLOAD_DIR', 'images/blog/uploads'); // relative to the site root

/** Absolute path of the site root (the folder holding index.php). */
function blog_root()
{
    return dirname(__DIR__);
}

/** Escape text for HTML output. */
function blog_e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Shared PDO connection. Throws PDOException when the database is unreachable. */
function blog_db()
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . BLOG_DB_HOST . ';port=' . BLOG_DB_PORT . ';dbname=' . BLOG_DB_NAME . ';charset=utf8mb4',
            BLOG_DB_USER,
            BLOG_DB_PASS,
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5, // seconds; fail fast if MySQL does not answer
            )
        );
        $pdo->exec("SET time_zone = '+05:30'"); // dates in India time, like PHP above
    }
    return $pdo;
}

/** Turn HTML or entity-encoded text into one line of plain text. */
function blog_plain($html)
{
    $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $text));
}

/* ---------------------------------------------------------------- slugs & URLs */

/** Make a URL name from a title: "Asthma & COPD!" -> "asthma-copd". Non-English letters are dropped. */
function blog_slugify($text)
{
    $slug = strtolower(blog_plain($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return substr($slug, 0, 150);
}

/** Letters, digits and single hyphens only. Capitals are allowed so the old URLs keep working. */
function blog_valid_slug($slug)
{
    return is_string($slug)
        && strlen($slug) <= 150
        && preg_match('/^[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*$/', $slug) === 1;
}

/** Link to a post, relative to the site root. */
function blog_post_url($slug)
{
    return $slug . '.php';
}

/** Full public address of a post, for canonical links and the sitemap. */
function blog_absolute_url($slug)
{
    return BLOG_SITE_URL . blog_post_url($slug);
}

/** Full public address of an image stored with a relative path. */
function blog_absolute_image_url($path)
{
    if ($path === null || $path === '') {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return BLOG_SITE_URL . ltrim($path, '/');
}

/* ---------------------------------------------------------------- stub files */

function blog_stub_path($slug)
{
    return blog_root() . DIRECTORY_SEPARATOR . $slug . '.php';
}

/** True when <slug>.php exists and was written by the blog admin. */
function blog_is_stub($slug)
{
    $path = blog_stub_path($slug);
    if (!is_file($path)) {
        return false;
    }
    $head = (string) file_get_contents($path, false, null, 0, 300);
    return strpos($head, BLOG_STUB_MARKER) !== false;
}

/**
 * True when <slug>.php is an old hand-written blog post that has a copy in
 * _backup/old-blog-pages, so the admin may replace it with a stub.
 */
function blog_is_backed_up_old_post($slug)
{
    $path = blog_stub_path($slug);
    return is_file($path)
        && is_file(blog_root() . '/_backup/old-blog-pages/' . $slug . '.php')
        && strpos((string) file_get_contents($path), 'class="rk-blog-content"') !== false;
}

/** True when <slug>.php is a real page of the site (not a blog stub), so the name is taken. */
function blog_slug_taken_by_page($slug)
{
    return is_file(blog_stub_path($slug)) && !blog_is_stub($slug) && !blog_is_backed_up_old_post($slug);
}

/**
 * Write <slug>.php so the post opens at its URL.
 * $replacePage = true only when the existing file is an old hand-made blog page being migrated.
 */
function blog_write_stub($slug, $replacePage = false)
{
    if (!blog_valid_slug($slug)) {
        throw new InvalidArgumentException('Invalid URL name.');
    }
    if (!$replacePage && blog_slug_taken_by_page($slug)) {
        throw new RuntimeException('The URL "' . $slug . '.php" is already used by another page of the website.');
    }
    $code = "<?php\n"
        . '// ' . BLOG_STUB_MARKER . ": created by the blog admin. Edit this post from /admin, not here.\n"
        . '$blogSlug = ' . var_export($slug, true) . ";\n"
        . "require __DIR__ . '/blog-post.php';\n";
    if (file_put_contents(blog_stub_path($slug), $code, LOCK_EX) === false) {
        throw new RuntimeException('Could not write ' . $slug . '.php. Check that PHP can write to the website folder.');
    }
}

/** Remove <slug>.php if (and only if) it is a blog stub. */
function blog_remove_stub($slug)
{
    if (blog_valid_slug($slug) && blog_is_stub($slug)) {
        @unlink(blog_stub_path($slug));
    }
}

/* ---------------------------------------------------------------- queries */

/** One page of published posts, newest first. Returns array(posts, total). */
function blog_published_page($page, $perPage)
{
    $db = blog_db();
    $total = (int) $db->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();
    $stmt = $db->prepare(
        "SELECT id, slug, title, excerpt, cover_image, cover_alt
           FROM blog_posts
          WHERE status = 'published'
          ORDER BY published_at DESC, id DESC
          LIMIT :limit OFFSET :offset"
    );
    $stmt->bindValue(':limit', (int) $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int) (($page - 1) * $perPage), PDO::PARAM_INT);
    $stmt->execute();
    return array($stmt->fetchAll(), $total);
}

/** A post by slug, any status, or null. */
function blog_find_post($slug)
{
    $stmt = blog_db()->prepare('SELECT * FROM blog_posts WHERE slug = ? LIMIT 1');
    $stmt->execute(array($slug));
    $row = $stmt->fetch();
    return $row ?: null;
}

/* ---------------------------------------------------------------- admin session (shared with draft preview) */

function blog_admin_session_start()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_name(BLOG_ADMIN_SESSION);
    session_set_cookie_params(array(
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ));
    session_start();
}

/** Id of the logged-in admin, or 0. Ends the session after BLOG_ADMIN_IDLE_SECONDS of inactivity. */
function blog_admin_id()
{
    if (empty($_SESSION['blog_admin_id'])) {
        return 0;
    }
    $last = isset($_SESSION['blog_admin_seen']) ? (int) $_SESSION['blog_admin_seen'] : 0;
    if (time() - $last > BLOG_ADMIN_IDLE_SECONDS) {
        $_SESSION = array();
        return 0;
    }
    $_SESSION['blog_admin_seen'] = time();
    return (int) $_SESSION['blog_admin_id'];
}

/** For draft previews on the public side: is an admin logged in in this browser? */
function blog_visitor_is_admin()
{
    if (session_status() !== PHP_SESSION_ACTIVE && empty($_COOKIE[BLOG_ADMIN_SESSION])) {
        return false; // ordinary visitor: do not start a session at all
    }
    blog_admin_session_start();
    $isAdmin = blog_admin_id() > 0;
    session_write_close();
    return $isAdmin;
}

/* ---------------------------------------------------------------- HTML cleaning */

/**
 * Remove anything from editor HTML that could run code: script-like tags, on* event
 * attributes and javascript:/vbscript:/data: links. Formatting, links, images and tables stay.
 */
function blog_clean_html($html)
{
    $html = trim((string) $html);
    if ($html === '') {
        return '';
    }

    $dom = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $dom->loadHTML(
        '<html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>'
        . $html . '</body></html>'
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $dropTags = array('script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet',
        'form', 'input', 'button', 'textarea', 'select', 'option', 'link', 'meta', 'base', 'svg', 'math', 'template');
    foreach ($dropTags as $tag) {
        $nodes = array();
        foreach ($dom->getElementsByTagName($tag) as $node) {
            $nodes[] = $node;
        }
        foreach ($nodes as $node) {
            if ($node->parentNode && strtolower($node->parentNode->nodeName) !== 'head') {
                $node->parentNode->removeChild($node);
            }
        }
    }

    $xpath = new DOMXPath($dom);
    foreach ($xpath->query('//body//*') as $element) {
        if (!$element instanceof DOMElement) {
            continue;
        }
        $remove = array();
        foreach ($element->attributes as $attr) {
            $name = strtolower($attr->name);
            $value = preg_replace('/[\x00-\x20]+/', '', strtolower($attr->value));
            if (strpos($name, 'on') === 0) {
                $remove[] = $attr->name;
            } elseif (in_array($name, array('href', 'src', 'xlink:href', 'action', 'formaction', 'srcset'), true)
                && preg_match('/^(javascript|vbscript|data):/', $value)
                && !($name === 'src' && preg_match('#^data:image/(png|jpe?g|gif|webp);#', $value))) {
                $remove[] = $attr->name;
            }
        }
        foreach ($remove as $name) {
            $element->removeAttribute($name);
        }
    }

    $body = $dom->getElementsByTagName('body')->item(0);
    $out = '';
    foreach ($body->childNodes as $child) {
        $out .= $dom->saveHTML($child);
    }
    return trim($out);
}
