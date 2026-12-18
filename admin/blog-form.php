<?php
/*
 * Add a new post (blog-form.php) or edit one (blog-form.php?id=5).
 * Saving a published post writes its <slug>.php page; drafting or renaming removes the old one.
 */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/images.php';
admin_require_login();

$db = blog_db();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$existing = null;
if ($id > 0) {
    $stmt = $db->prepare('SELECT * FROM blog_posts WHERE id = ?');
    $stmt->execute(array($id));
    $existing = $stmt->fetch();
    if (!$existing) {
        admin_flash('That post does not exist (it may have been deleted).', 'warning');
        header('Location: index.php');
        exit;
    }
}

$post = $existing ?: array(
    'title' => '', 'slug' => '', 'excerpt' => '', 'intro' => '', 'content' => '',
    'cover_image' => '', 'cover_alt' => '', 'meta_title' => '', 'meta_description' => '',
    'status' => 'draft',
);
foreach ($post as $key => $value) {
    $post[$key] = $value === null ? '' : $value;
}
$errors = array();

/** One line of plain text from a form field. */
function form_line($name)
{
    return isset($_POST[$name]) ? trim(preg_replace('/\s+/u', ' ', (string) $_POST[$name])) : '';
}

/** A cover path sent back by the form: only an image under images/. */
function form_safe_image_path($path)
{
    return preg_match('#^images/[A-Za-z0-9_./-]+\.(jpe?g|png|webp|gif)$#i', $path) === 1
        && strpos($path, '..') === false
        && is_file(blog_root() . '/' . $path);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_post();

    $post['title'] = form_line('title');
    $post['slug'] = form_line('slug');
    if ($post['slug'] === '') {
        $post['slug'] = blog_slugify($post['title']);
    }
    $post['excerpt'] = form_line('excerpt');
    $post['intro'] = form_line('intro');
    $post['cover_alt'] = form_line('cover_alt');
    $post['meta_title'] = form_line('meta_title');
    $post['meta_description'] = form_line('meta_description');
    $post['content'] = blog_clean_html(isset($_POST['content']) ? (string) $_POST['content'] : '');
    $post['status'] = (isset($_POST['status']) && $_POST['status'] === 'published') ? 'published' : 'draft';

    $current = form_line('cover_current');
    $post['cover_image'] = form_safe_image_path($current) ? $current : '';

    // Text checks
    if ($post['title'] === '') {
        $errors[] = 'Write a title.';
    } elseif (mb_strlen($post['title']) > 255) {
        $errors[] = 'The title is too long (255 characters at most).';
    }
    if ($post['slug'] === '') {
        $errors[] = 'Write the URL name in English letters (for example: winter-asthma-tips).';
    } elseif (!blog_valid_slug($post['slug'])) {
        $errors[] = 'URL name: only English letters, digits and single hyphens, up to 150 characters (for example: winter-asthma-tips).';
    } else {
        $stmt = $db->prepare('SELECT COUNT(*) FROM blog_posts WHERE slug = ? AND id <> ?');
        $stmt->execute(array($post['slug'], $id));
        if ((int) $stmt->fetchColumn() > 0) {
            $errors[] = 'Another post already uses the URL ' . $post['slug'] . '.php. Choose a different URL name.';
        } elseif (blog_slug_taken_by_page($post['slug'])) {
            $errors[] = $post['slug'] . '.php is already a page of the website. Choose a different URL name.';
        }
    }
    if ($post['excerpt'] === '') {
        $errors[] = 'Write the short description for the blog list.';
    } elseif (mb_strlen($post['excerpt']) > 500) {
        $errors[] = 'The short description is too long (500 characters at most).';
    }
    if (mb_strlen($post['intro']) > 500) {
        $errors[] = 'The line under the heading is too long (500 characters at most).';
    }
    if (trim(strip_tags($post['content'], '<img>')) === '') {
        $errors[] = 'The article is empty.';
    }
    foreach (array('cover_alt' => 255, 'meta_title' => 255, 'meta_description' => 500) as $field => $max) {
        if (mb_strlen($post[$field]) > $max) {
            $errors[] = 'A field is too long: ' . str_replace('_', ' ', $field) . ' (' . $max . ' characters at most).';
        }
    }

    // Cover image: new upload, removal, or keep
    if (!empty($_POST['remove_cover'])) {
        $post['cover_image'] = '';
    }
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
        try {
            $post['cover_image'] = admin_store_image($_FILES['cover'], ($post['slug'] !== '' ? $post['slug'] : 'blog') . '-cover');
        } catch (RuntimeException $e) {
            $errors[] = 'Cover image: ' . $e->getMessage();
        }
    }

    if (!$errors) {
        $values = array(
            $post['slug'], $post['title'], $post['excerpt'],
            $post['intro'] !== '' ? $post['intro'] : null,
            $post['content'],
            $post['cover_image'] !== '' ? $post['cover_image'] : null,
            $post['cover_alt'] !== '' ? $post['cover_alt'] : null,
            $post['meta_title'] !== '' ? $post['meta_title'] : null,
            $post['meta_description'] !== '' ? $post['meta_description'] : null,
            $post['status'],
        );
        $oldSlug = $existing ? $existing['slug'] : null;
        $wasPublished = $existing && $existing['status'] === 'published';

        try {
            $db->beginTransaction();
            if ($existing) {
                $stmt = $db->prepare(
                    "UPDATE blog_posts
                        SET slug = ?, title = ?, excerpt = ?, intro = ?, content = ?, cover_image = ?, cover_alt = ?,
                            meta_title = ?, meta_description = ?, status = ?,
                            published_at = IF(status = 'published' AND published_at IS NULL, NOW(), published_at)
                      WHERE id = ?"
                );
                $stmt->execute(array_merge($values, array($id)));
            } else {
                $stmt = $db->prepare(
                    "INSERT INTO blog_posts (slug, title, excerpt, intro, content, cover_image, cover_alt,
                                             meta_title, meta_description, status, published_at)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, IF(? = 'published', NOW(), NULL))"
                );
                $stmt->execute(array_merge($values, array($post['status'])));
                $id = (int) $db->lastInsertId();
            }

            // The public page (<slug>.php) exists only while the post is published.
            if ($wasPublished && ($post['status'] !== 'published' || $oldSlug !== $post['slug'])) {
                blog_remove_stub($oldSlug);
            }
            if ($post['status'] === 'published') {
                blog_write_stub($post['slug']);
            }
            $db->commit();
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            if ($wasPublished && !blog_is_stub($oldSlug)) {
                try { blog_write_stub($oldSlug); } catch (Exception $ignored) { /* reported below */ }
            }
            error_log('blog-form.php: ' . $e->getMessage());
            $errors[] = 'Could not save: ' . $e->getMessage();
        }

        if (!$errors) {
            if ($post['status'] === 'published') {
                admin_flash($existing && $wasPublished ? 'Saved. The changes are live on the website.' : 'Published. The post is now live on the website.');
            } else {
                admin_flash($wasPublished ? 'Moved to draft. The post is no longer on the website.' : 'Draft saved. It is not on the website yet.');
            }
            header('Location: blog-form.php?id=' . $id);
            exit;
        }
    }
}

$isNew = !$existing;
$isLive = $existing && $existing['status'] === 'published';
$siteBase = admin_site_base_url();
admin_page_start($isNew ? 'New post' : 'Edit: ' . $post['title']);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0"><?= $isNew ? 'New post' : 'Edit post' ?></h1>
  <?php if ($isLive): ?>
    <a class="btn btn-outline-secondary btn-sm" href="../<?= blog_e(blog_post_url($existing['slug'])) ?>" target="_blank" rel="noopener">View on website</a>
  <?php elseif (!$isNew): ?>
    <a class="btn btn-outline-secondary btn-sm" href="../blog-post.php?slug=<?= blog_e(urlencode($existing['slug'])) ?>&amp;preview=1" target="_blank" rel="noopener">Preview draft</a>
  <?php endif; ?>
</div>

<?php if ($errors): ?>
  <div class="alert alert-danger"><strong>Not saved yet.</strong><ul class="mb-0 mt-1"><?php foreach ($errors as $error): ?><li><?= blog_e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" id="postForm" novalidate>
  <?= admin_csrf_field() ?>
  <input type="hidden" name="cover_current" value="<?= blog_e($post['cover_image']) ?>">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card card-body mb-4">
        <div class="mb-3">
          <label class="form-label fw-semibold" for="title">Title <span class="text-danger">*</span></label>
          <input class="form-control form-control-lg" id="title" name="title" value="<?= blog_e($post['title']) ?>" maxlength="255" required>
          <div class="form-text">The main heading (H1) of the post.</div>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" for="slug">URL name <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text d-none d-sm-flex"><?= blog_e(preg_replace('#^https?://#', '', BLOG_SITE_URL)) ?></span>
            <input class="form-control" id="slug" name="slug" value="<?= blog_e($post['slug']) ?>" maxlength="150" pattern="[A-Za-z0-9]+(-[A-Za-z0-9]+)*" required>
            <span class="input-group-text">.php</span>
          </div>
          <div class="form-text">English letters, digits and hyphens. Filled in from the title; you can change it.</div>
          <?php if ($isLive): ?>
            <div class="form-text text-warning-emphasis" id="slugWarning" hidden>Changing the URL of a live post breaks links already shared and its Google ranking. Change it only if you must.</div>
          <?php endif; ?>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold" for="excerpt">Short description (blog list card) <span class="text-danger">*</span></label>
          <textarea class="form-control" id="excerpt" name="excerpt" rows="3" maxlength="500" data-counter="150" required><?= blog_e($post['excerpt']) ?></textarea>
          <div class="form-text">2–3 lines shown on the Blog page under the title. <span class="char-count"></span></div>
        </div>
        <div class="mb-0">
          <label class="form-label fw-semibold" for="intro">Line under the heading (optional)</label>
          <textarea class="form-control" id="intro" name="intro" rows="2" maxlength="500"><?= blog_e($post['intro']) ?></textarea>
          <div class="form-text">Shown under the title on the post page. Leave empty to use the short description.</div>
        </div>
      </div>

      <div class="card card-body">
        <label class="form-label fw-semibold" for="content">Article <span class="text-danger">*</span></label>
        <textarea id="content" name="content" rows="20"><?= blog_e($post['content']) ?></textarea>
        <div class="form-text">Use "Heading 2" for sections and "Heading 3" for points inside them. Images can be pasted or added with the image button.</div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card card-body mb-4">
        <h2 class="h6 fw-semibold">Status</h2>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="status" id="statusDraft" value="draft" <?= $post['status'] !== 'published' ? 'checked' : '' ?>>
          <label class="form-check-label" for="statusDraft">Draft <span class="text-muted small">(only you can see it)</span></label>
        </div>
        <div class="form-check mb-3">
          <input class="form-check-input" type="radio" name="status" id="statusPublished" value="published" <?= $post['status'] === 'published' ? 'checked' : '' ?>>
          <label class="form-check-label" for="statusPublished">Published <span class="text-muted small">(live on the website)</span></label>
        </div>
        <button class="btn btn-primary w-100" type="submit">Save</button>
        <?php if (!$isNew): ?>
          <div class="small text-muted mt-2">Last change: <?= blog_e(date('d M Y, g:i A', strtotime($existing['updated_at']))) ?></div>
        <?php endif; ?>
      </div>

      <div class="card card-body mb-4">
        <h2 class="h6 fw-semibold">Cover image</h2>
        <img id="coverPreview" class="img-fluid rounded mb-2<?= $post['cover_image'] === '' ? ' d-none' : '' ?>" src="<?= $post['cover_image'] !== '' ? '../' . blog_e($post['cover_image']) : '' ?>" alt="">
        <input class="form-control" type="file" id="cover" name="cover" accept="image/jpeg,image/png,image/webp">
        <div class="form-text">JPG, PNG or WebP, up to 10 MB. Wide (landscape) photos look best. Big photos are shrunk automatically.</div>
        <?php if ($post['cover_image'] !== ''): ?>
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="remove_cover" id="remove_cover" value="1">
            <label class="form-check-label" for="remove_cover">Remove the cover image</label>
          </div>
        <?php endif; ?>
        <label class="form-label mt-3" for="cover_alt">Image description (alt text)</label>
        <input class="form-control" id="cover_alt" name="cover_alt" value="<?= blog_e($post['cover_alt']) ?>" maxlength="255">
        <div class="form-text">What the picture shows, for Google and screen readers.</div>
      </div>

      <div class="card card-body">
        <h2 class="h6 fw-semibold">Google (SEO)</h2>
        <label class="form-label" for="meta_title">SEO title</label>
        <input class="form-control" id="meta_title" name="meta_title" value="<?= blog_e($post['meta_title']) ?>" maxlength="255" data-counter="60">
        <div class="form-text">Empty = title + " | Ram Krishna Chest Hospital". <span class="char-count"></span></div>
        <label class="form-label mt-3" for="meta_description">SEO description</label>
        <textarea class="form-control" id="meta_description" name="meta_description" rows="3" maxlength="500" data-counter="160"><?= blog_e($post['meta_description']) ?></textarea>
        <div class="form-text">Empty = the short description. <span class="char-count"></span></div>
      </div>
    </div>
  </div>
</form>
<?php
$config = array(
    'siteBase' => $siteBase,
    'csrf' => admin_csrf_token(),
    'isNew' => $isNew,
    'originalSlug' => $existing ? $existing['slug'] : '',
);
ob_start();
?>
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
(function () {
  var cfg = <?= json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  var form = document.getElementById('postForm');
  var title = document.getElementById('title');
  var slug = document.getElementById('slug');
  var dirty = false;

  // URL name follows the title until it is edited by hand (new posts only).
  var slugTouched = !cfg.isNew || slug.value !== '';
  function slugify(text) {
    return text.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 150);
  }
  title.addEventListener('input', function () { if (!slugTouched) { slug.value = slugify(title.value); } });
  slug.addEventListener('input', function () {
    slugTouched = true;
    var warning = document.getElementById('slugWarning');
    if (warning) { warning.hidden = slug.value === cfg.originalSlug; }
  });

  // Character counters with a recommended length.
  document.querySelectorAll('[data-counter]').forEach(function (field) {
    var out = field.parentElement.querySelector('.char-count');
    var limit = parseInt(field.getAttribute('data-counter'), 10);
    function update() {
      var n = field.value.length;
      out.textContent = n + ' characters' + (n > limit ? ' (more than about ' + limit + ' may be cut off by Google)' : '');
      out.classList.toggle('text-warning-emphasis', n > limit);
    }
    field.addEventListener('input', update);
    update();
  });

  // Cover image preview.
  document.getElementById('cover').addEventListener('change', function () {
    var preview = document.getElementById('coverPreview');
    if (this.files && this.files[0]) {
      preview.src = URL.createObjectURL(this.files[0]);
      preview.classList.remove('d-none');
    }
  });

  // Warn before leaving with unsaved changes.
  form.addEventListener('input', function () { dirty = true; });
  form.addEventListener('submit', function () { dirty = false; });
  window.addEventListener('beforeunload', function (e) {
    if (dirty || (window.tinymce && tinymce.activeEditor && tinymce.activeEditor.isDirty())) {
      e.preventDefault();
      e.returnValue = '';
    }
  });

  tinymce.init({
    selector: '#content',
    license_key: 'gpl',
    promotion: false,
    branding: false,
    menubar: false,
    min_height: 520,
    plugins: 'lists link image table code autoresize wordcount autolink',
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image table | alignleft aligncenter | removeformat | code',
    block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
    entity_encoding: 'raw',
    document_base_url: cfg.siteBase,
    relative_urls: true,
    remove_script_host: true,
    content_css: cfg.siteBase + 'css/blog.css',
    body_class: 'rk-blog-content',
    content_style: 'body{max-width:900px;margin:16px auto;padding:0 16px;font-family:Roboto,Arial,sans-serif;color:#333}',
    image_dimensions: false,
    automatic_uploads: true,
    images_upload_handler: function (blobInfo) {
      return new Promise(function (resolve, reject) {
        var data = new FormData();
        data.append('file', blobInfo.blob(), blobInfo.filename());
        data.append('name_hint', slug.value || 'blog-image');
        fetch('upload-image.php', { method: 'POST', body: data, headers: { 'X-CSRF-Token': cfg.csrf }, credentials: 'same-origin' })
          .then(function (r) { return r.json().catch(function () { return { error: 'Upload failed (' + r.status + ').' }; }); })
          .then(function (json) {
            if (json && json.location) { resolve(json.location); }
            else { reject({ message: (json && json.error) || 'Upload failed.', remove: true }); }
          })
          .catch(function () { reject({ message: 'Upload failed. Check the internet connection.', remove: true }); });
      });
    }
  });
})();
</script>
<?php
admin_page_end(ob_get_clean());
