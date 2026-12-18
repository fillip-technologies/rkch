<?php
/*
 * Sitemap of the blog for search engines: the blog list and every published post.
 * Listed in robots.txt next to the main sitemap.xml, so it updates itself when posts change.
 */
require_once __DIR__ . '/includes/blog.php';

try {
    $rows = blog_db()->query(
        "SELECT slug, updated_at FROM blog_posts WHERE status = 'published' ORDER BY published_at DESC, id DESC"
    )->fetchAll();
} catch (Exception $e) {
    error_log('blog-sitemap.php: ' . $e->getMessage());
    http_response_code(503);
    header('Retry-After: 600');
    exit;
}

$latest = $rows ? max(array_map(function ($r) { return strtotime($r['updated_at']); }, $rows)) : time();

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<url>
  <loc><?= blog_e(BLOG_SITE_URL . 'blog.php') ?></loc>
  <lastmod><?= date('c', $latest) ?></lastmod>
  <priority>0.80</priority>
</url>
<?php foreach ($rows as $row): ?>
<url>
  <loc><?= blog_e(blog_absolute_url($row['slug'])) ?></loc>
  <lastmod><?= date('c', strtotime($row['updated_at'])) ?></lastmod>
  <priority>0.70</priority>
</url>
<?php endforeach; ?>
</urlset>
