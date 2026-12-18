<?php
require __DIR__ . '/inc/bootstrap.php';
admin_require_login();

$posts = blog_db()->query(
    'SELECT id, slug, title, status, published_at, updated_at
       FROM blog_posts
      ORDER BY (status = \'draft\') DESC, COALESCE(published_at, created_at) DESC, id DESC'
)->fetchAll();

$published = count(array_filter($posts, function ($p) { return $p['status'] === 'published'; }));

admin_page_start('All posts');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-0">Blog posts</h1>
    <p class="text-muted mb-0"><?= $published ?> published, <?= count($posts) - $published ?> draft</p>
  </div>
  <a class="btn btn-primary" href="blog-form.php">+ New post</a>
</div>

<?php if (!$posts): ?>
  <div class="card card-body text-center text-muted">No posts yet. Click "New post" to write the first one.</div>
<?php else: ?>
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr><th>Title</th><th>Status</th><th class="d-none d-md-table-cell">Last change</th><th class="text-end">Actions</th></tr>
      </thead>
      <tbody>
      <?php foreach ($posts as $post): ?>
        <tr>
          <td>
            <a class="fw-semibold text-decoration-none" href="blog-form.php?id=<?= (int) $post['id'] ?>"><?= blog_e($post['title']) ?></a>
            <div class="small text-muted"><?= blog_e(blog_post_url($post['slug'])) ?></div>
          </td>
          <td>
            <?php if ($post['status'] === 'published'): ?>
              <span class="badge text-bg-success">Published</span>
            <?php else: ?>
              <span class="badge text-bg-secondary">Draft</span>
            <?php endif; ?>
          </td>
          <td class="d-none d-md-table-cell small text-muted"><?= blog_e(date('d M Y, g:i A', strtotime($post['updated_at']))) ?></td>
          <td class="text-end text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="blog-form.php?id=<?= (int) $post['id'] ?>">Edit</a>
            <?php if ($post['status'] === 'published'): ?>
              <a class="btn btn-sm btn-outline-secondary" href="../<?= blog_e(blog_post_url($post['slug'])) ?>" target="_blank" rel="noopener">View</a>
            <?php else: ?>
              <a class="btn btn-sm btn-outline-secondary" href="../blog-post.php?slug=<?= blog_e(urlencode($post['slug'])) ?>&amp;preview=1" target="_blank" rel="noopener">Preview</a>
            <?php endif; ?>
            <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('Delete this post? Its page will stop working. This cannot be undone.');">
              <?= admin_csrf_field() ?>
              <input type="hidden" name="id" value="<?= (int) $post['id'] ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
<?php
admin_page_end();
