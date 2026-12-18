<?php
/*
 * One blog post. Normally loaded by a stub file such as persistent-cough.php, which sets
 * $blogSlug. Drafts can be previewed by a logged-in admin at blog-post.php?slug=...&preview=1.
 */
require_once __DIR__ . '/includes/blog.php';

$slug = isset($blogSlug) ? (string) $blogSlug : (isset($_GET['slug']) ? (string) $_GET['slug'] : '');
$post = null;
$isPreview = false;
$dbError = false;

if (blog_valid_slug($slug)) {
    try {
        $post = blog_find_post($slug);
    } catch (Exception $e) {
        error_log('blog-post.php: ' . $e->getMessage());
        $dbError = true;
    }
    if ($post && $post['status'] !== 'published') {
        $isPreview = blog_visitor_is_admin();
        if (!$isPreview) {
            $post = null;
        }
    }
}

$extraHead = '<link rel="stylesheet" href="css/blog.css">';

if (!$post) {
    http_response_code($dbError ? 503 : 404);
    $pageTitle = ($dbError ? 'Temporarily unavailable' : 'Article not found') . ' | Ram Krishna Chest Hospital';
    $pageDescription = '';
    $extraHead .= "\n" . '<meta name="robots" content="noindex">';
    include __DIR__ . '/header.php';
    ?>
<section class="rk-blog"><div class="rk-blog-wrap"><article class="rk-blog-article">
<header class="rk-blog-heading">
<?php if ($dbError): ?>
    <h1>This article is not available right now</h1>
    <p>Please try again in a few minutes.</p>
<?php else: ?>
    <h1>Article not found</h1>
    <p>This article may have been moved or removed.</p>
<?php endif; ?>
</header>
<p style="text-align:center"><a class="rk-blog-link" href="blog.php">See all articles</a></p>
</article></div></section>
<?php
    include __DIR__ . '/footer.php';
    return;
}

$metaTitle = $post['meta_title'] !== null && $post['meta_title'] !== ''
    ? $post['meta_title']
    : $post['title'] . ' | Ram Krishna Chest Hospital';
$metaDescription = $post['meta_description'] !== null && $post['meta_description'] !== ''
    ? $post['meta_description']
    : $post['excerpt'];
$intro = $post['intro'] !== null && $post['intro'] !== '' ? $post['intro'] : $post['excerpt'];

// header.php prints $pageTitle and $pageDescription as they are, so escape them here.
$pageTitle = blog_e($metaTitle);
$pageDescription = blog_e($metaDescription);
$canonicalUrl = blog_absolute_url($post['slug']);
$ogTitle = $post['title'];
$ogDescription = $metaDescription;
$ogImage = blog_absolute_image_url($post['cover_image']);
$ogType = 'article';
if ($isPreview) {
    $extraHead .= "\n" . '<meta name="robots" content="noindex">';
}
include __DIR__ . '/header.php';
?>
<div class="hs_page_title"><div class="container"><h3>Blog</h3><ul><li><a href="index.php">Home</a></li><li><a href="blog.php">Blog</a></li></ul></div></div>
<section class="rk-blog"><div class="rk-blog-wrap"><article class="rk-blog-article">
<?php if ($isPreview): ?>
<p class="rk-blog-preview"><strong>Preview:</strong> this post is a draft, so only you can see it. Publish it from the admin panel to show it on the website.</p>
<?php endif; ?>
<a class="rk-blog-back" href="blog.php">&larr; Back to All Blogs</a>
<header class="rk-blog-heading">
<h1><?= blog_e($post['title']) ?></h1>
<p><?= blog_e($intro) ?></p>
</header>
<?php if (!empty($post['cover_image'])): ?>
<img class="rk-blog-cover" src="<?= blog_e($post['cover_image']) ?>" alt="<?= blog_e($post['cover_alt'] !== null && $post['cover_alt'] !== '' ? $post['cover_alt'] : $post['title']) ?>">
<?php endif; ?>
<div class="rk-blog-content">
<?= $post['content'] /* HTML from the admin editor, cleaned with blog_clean_html() when saved */ ?>
</div>
<div class="rk-blog-related"><a class="rk-blog-link" href="blog.php">Back to All Blogs</a></div>
</article></div></section>
<?php include __DIR__ . '/footer.php'; ?>
