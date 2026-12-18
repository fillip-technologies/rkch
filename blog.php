<?php
/*
 * Blog list. Posts come from the database (add and edit them in /admin).
 * The old hand-written version of this page is kept in _backup/old-blog-pages/blog.php.
 */
require_once __DIR__ . '/includes/blog.php';

$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$posts = array();
$total = 0;
$dbError = false;
try {
    list($posts, $total) = blog_published_page($page, BLOG_POSTS_PER_PAGE);
} catch (Exception $e) {
    error_log('blog.php: ' . $e->getMessage());
    $dbError = true;
}
$pageCount = max(1, (int) ceil($total / BLOG_POSTS_PER_PAGE));

$pageTitle = 'Blog' . ($page > 1 ? ' - Page ' . $page : '') . ' | Ram Krishna Chest Hospital';
$pageDescription = 'Read articles about cough, asthma, COPD and respiratory health.';
$canonicalUrl = BLOG_SITE_URL . 'blog.php' . ($page > 1 ? '?page=' . $page : '');
$ogTitle = 'Lung Health & Respiratory Care Blog | Ram Krishna Chest Hospital';
$ogDescription = $pageDescription;
$extraHead = '<link rel="stylesheet" href="css/blog.css">';
if ($dbError || ($page > 1 && !$posts)) {
    $extraHead .= "\n" . '<meta name="robots" content="noindex">';
}
include __DIR__ . '/header.php';
?>

<div class="hs_page_title">
    <div class="container">
        <h3>Blog</h3>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="blog.php">Blog</a></li>
        </ul>
    </div>
</div>

<section class="rk-blog">
<div class="rk-blog-wrap">

<header class="rk-blog-heading">
    <h1>Lung Health &amp; Respiratory Care</h1>
    <p>Explore our latest articles on cough, asthma, COPD and respiratory health.</p>
</header>

<?php if ($dbError): ?>
    <p class="rk-blog-empty">Our articles are not available right now. Please try again in a few minutes.</p>
<?php elseif (!$posts): ?>
    <p class="rk-blog-empty">No articles yet. Please check back soon.</p>
<?php else: ?>
<div class="rk-blog-grid">
<?php foreach ($posts as $post):
    $url = blog_post_url($post['slug']);
    $title = blog_e($post['title']);
?>
<article class="rk-blog-card">
<?php if (!empty($post['cover_image'])): ?>
 <a href="<?= blog_e($url) ?>" tabindex="-1" aria-hidden="true">
  <img class="rk-blog-image" src="<?= blog_e($post['cover_image']) ?>" alt="<?= blog_e($post['cover_alt'] !== '' && $post['cover_alt'] !== null ? $post['cover_alt'] : $post['title']) ?>" loading="lazy" width="600" height="300">
 </a>
<?php endif; ?>
 <div class="rk-blog-card-body">
  <h2><a href="<?= blog_e($url) ?>"><?= $title ?></a></h2>
  <p><?= blog_e($post['excerpt']) ?></p>
  <a class="rk-blog-link" href="<?= blog_e($url) ?>" aria-label="Read more: <?= $title ?>">Read More &rarr;</a>
 </div>
</article>
<?php endforeach; ?>
</div>

<?php if ($pageCount > 1): ?>
<nav aria-label="Blog pages">
 <ul class="rk-blog-pages">
 <?php for ($i = 1; $i <= $pageCount; $i++): ?>
  <li>
  <?php if ($i === $page): ?>
   <span aria-current="page"><?= $i ?></span>
  <?php else: ?>
   <a href="blog.php<?= $i > 1 ? '?page=' . $i : '' ?>" aria-label="Page <?= $i ?>"><?= $i ?></a>
  <?php endif; ?>
  </li>
 <?php endfor; ?>
 </ul>
</nav>
<?php endif; ?>
<?php endif; ?>

</div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
