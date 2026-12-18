<?php
/*
 * Loaded first by every admin page: session, login check, CSRF protection,
 * one-time messages and the shared page layout.
 */
require_once __DIR__ . '/../../includes/blog.php';

header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

blog_admin_session_start();

/** Send the visitor to login.php unless an admin is logged in. */
function admin_require_login()
{
    if (blog_admin_id() === 0) {
        header('Location: login.php');
        exit;
    }
}

/** Mark this session as logged in as $adminId. */
function admin_log_in($adminId)
{
    session_regenerate_id(true);
    $_SESSION['blog_admin_id'] = (int) $adminId;
    $_SESSION['blog_admin_seen'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

/* ---------------------------------------------------------------- CSRF */

function admin_csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function admin_csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . blog_e(admin_csrf_token()) . '">';
}

/** Stop unless this POST carries the session's CSRF token (form field or X-CSRF-Token header). */
function admin_verify_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }
    // A request bigger than post_max_size arrives with an empty $_POST.
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
        admin_flash('The upload was too big for the server. Use a smaller image (under ' . ini_get('post_max_size') . ').', 'danger');
        header('Location: index.php');
        exit;
    }
    $sent = isset($_POST['csrf']) ? (string) $_POST['csrf']
        : (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? (string) $_SERVER['HTTP_X_CSRF_TOKEN'] : '');
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(400);
        exit('This form has expired. Go back, reload the page and try again.');
    }
}

/* ---------------------------------------------------------------- messages */

function admin_flash($message, $type = 'success')
{
    $_SESSION['flash'][] = array('type' => $type, 'message' => $message);
}

function admin_render_flash()
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    foreach ($_SESSION['flash'] as $flash) {
        echo '<div class="alert alert-' . blog_e($flash['type']) . '" role="alert">' . blog_e($flash['message']) . '</div>';
    }
    unset($_SESSION['flash']);
}

/* ---------------------------------------------------------------- paths */

/** URL path of the site root as the browser sees it, e.g. "/files/" locally or "/" live. */
function admin_site_base_path()
{
    $adminDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])); // .../admin
    $base = rtrim(str_replace('\\', '/', dirname($adminDir)), '/');
    return $base . '/';
}

/** Full URL of the site root on this server (local or live). */
function admin_site_base_url()
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    return ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . admin_site_base_path();
}

/* ---------------------------------------------------------------- layout */

function admin_page_start($title, $showNav = true)
{
    ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= blog_e($title) ?> | RKCH Blog Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="admin.css" rel="stylesheet">
</head>
<body>
<?php if ($showNav): ?>
<nav class="navbar navbar-expand-md admin-nav mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">RKCH Blog Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">All posts</a></li>
        <li class="nav-item"><a class="nav-link" href="blog-form.php">New post</a></li>
        <li class="nav-item"><a class="nav-link" href="../blog.php" target="_blank" rel="noopener">View blog</a></li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="password.php">Change password</a></li>
        <li class="nav-item">
          <form method="post" action="logout.php" class="d-inline">
            <?= admin_csrf_field() ?>
            <button type="submit" class="btn btn-link nav-link">Log out</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>
<?php endif; ?>
<main class="container pb-5">
<?php
    admin_render_flash();
}

function admin_page_end($extraScripts = '')
{
    ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<?= $extraScripts ?>
</body>
</html>
<?php
}
