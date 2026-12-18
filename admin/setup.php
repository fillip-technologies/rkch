<?php
/*
 * One-time setup: creates the tables, imports the old blog posts and the first admin.
 * Needs BLOG_SETUP_KEY from config/db.php. Locks itself once an admin account exists.
 */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/install.php';

$errors = array();
$report = null;
$username = '';

if (install_has_admin()) {
    admin_page_start('Setup', false);
    ?>
    <div class="admin-narrow">
      <h1 class="h3 mb-3">Setup is already done</h1>
      <p>An admin account exists, so this page is locked.</p>
      <a class="btn btn-primary" href="login.php">Go to login</a>
    </div>
    <?php
    admin_page_end();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_post();
    $key = isset($_POST['setup_key']) ? trim((string) $_POST['setup_key']) : '';
    $username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
    $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
    $confirm = isset($_POST['password_confirm']) ? (string) $_POST['password_confirm'] : '';

    if (!hash_equals(BLOG_SETUP_KEY, $key)) {
        $errors[] = 'The setup key is wrong. It is BLOG_SETUP_KEY in config/db.php.';
    }
    if (!preg_match('/^[A-Za-z0-9_.-]{3,60}$/', $username)) {
        $errors[] = 'Username: 3 to 60 letters, digits, dot, dash or underscore.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password: at least 8 characters.';
    } elseif ($password !== $confirm) {
        $errors[] = 'The two passwords do not match.';
    }

    if (!$errors) {
        try {
            $db = install_connect();
            install_create_tables($db);
            $report = install_import_old_posts($db);
            $stmt = $db->prepare('INSERT INTO blog_admins (username, password_hash) VALUES (?, ?)');
            $stmt->execute(array($username, password_hash($password, PASSWORD_DEFAULT)));
            admin_log_in($db->lastInsertId());
        } catch (Exception $e) {
            error_log('setup.php: ' . $e->getMessage());
            $report = null;
            $errors[] = 'Database error: ' . $e->getMessage()
                . ' Check the database details in config/db.php and that MySQL is running.';
        }
    }
}

admin_page_start('Setup', false);

if ($report !== null): ?>
  <div class="admin-narrow">
    <h1 class="h3 mb-3">Setup complete</h1>
    <p>The tables were created and you are logged in as <strong><?= blog_e($username) ?></strong>.</p>
    <h2 class="h5 mt-4">Old blog posts</h2>
    <ul>
      <?php foreach ($report as $line): ?><li><?= blog_e($line) ?></li><?php endforeach; ?>
    </ul>
    <div class="alert alert-warning mt-4">On the live website, delete <code>admin/setup.php</code> now. It is locked, but it is no longer needed.</div>
    <a class="btn btn-primary" href="index.php">Open the admin panel</a>
  </div>
<?php else: ?>
  <div class="admin-narrow">
    <h1 class="h3 mb-2">Blog admin setup</h1>
    <p class="text-muted">This runs once. It creates the database tables, moves the existing blog posts into the database (their URLs stay the same) and creates your admin login.</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= blog_e($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="post" class="card card-body" autocomplete="off">
      <?= admin_csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="setup_key">Setup key</label>
        <input class="form-control" id="setup_key" name="setup_key" required>
        <div class="form-text">BLOG_SETUP_KEY in config/db.php</div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="username">Admin username</label>
        <input class="form-control" id="username" name="username" value="<?= blog_e($username) ?>" required pattern="[A-Za-z0-9_.\-]{3,60}" autocomplete="username">
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
        <div class="form-text">At least 8 characters.</div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password_confirm">Password again</label>
        <input class="form-control" type="password" id="password_confirm" name="password_confirm" required minlength="8" autocomplete="new-password">
      </div>
      <button class="btn btn-primary" type="submit">Run setup</button>
    </form>
  </div>
<?php endif;

admin_page_end();
