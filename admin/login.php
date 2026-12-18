<?php
require __DIR__ . '/inc/bootstrap.php';

define('LOGIN_MAX_FAILURES', 5);
define('LOGIN_WINDOW_MINUTES', 15);

if (blog_admin_id() > 0) {
    header('Location: index.php');
    exit;
}

$error = '';
$username = '';
$ip = isset($_SERVER['REMOTE_ADDR']) ? substr((string) $_SERVER['REMOTE_ADDR'], 0, 45) : '';

try {
    $db = blog_db();
    $installed = (int) $db->query('SELECT COUNT(*) FROM blog_admins')->fetchColumn() > 0;
} catch (Exception $e) {
    error_log('login.php: ' . $e->getMessage());
    $db = null;
    $installed = false;
}
if ($db && !$installed) {
    header('Location: setup.php');
    exit;
}

if ($db && $_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_post();
    $username = isset($_POST['username']) ? trim((string) $_POST['username']) : '';
    $password = isset($_POST['password']) ? (string) $_POST['password'] : '';

    $recent = $db->prepare('SELECT COUNT(*) FROM blog_login_attempts WHERE ip = ? AND attempted_at > NOW() - INTERVAL ' . LOGIN_WINDOW_MINUTES . ' MINUTE');
    $recent->execute(array($ip));

    if ((int) $recent->fetchColumn() >= LOGIN_MAX_FAILURES) {
        $error = 'Too many wrong attempts. Wait ' . LOGIN_WINDOW_MINUTES . ' minutes and try again.';
    } else {
        $stmt = $db->prepare('SELECT id, password_hash FROM blog_admins WHERE username = ? LIMIT 1');
        $stmt->execute(array($username));
        $admin = $stmt->fetch();
        // Check a hash even for unknown users, so the answer takes the same time.
        $hash = $admin ? $admin['password_hash'] : '$2y$10$MQ6N2Snz6oiGKV2vMk4Vf.txAx05CHrvPrpSVTsh3o5rbGXyMGiwK';
        if (password_verify($password, $hash) && $admin) {
            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                $db->prepare('UPDATE blog_admins SET password_hash = ? WHERE id = ?')
                    ->execute(array(password_hash($password, PASSWORD_DEFAULT), $admin['id']));
            }
            $db->prepare('UPDATE blog_admins SET last_login_at = NOW() WHERE id = ?')->execute(array($admin['id']));
            $db->prepare('DELETE FROM blog_login_attempts WHERE ip = ?')->execute(array($ip));
            $db->exec('DELETE FROM blog_login_attempts WHERE attempted_at < NOW() - INTERVAL 1 DAY');
            admin_log_in($admin['id']);
            header('Location: index.php');
            exit;
        }
        $db->prepare('INSERT INTO blog_login_attempts (ip) VALUES (?)')->execute(array($ip));
        $error = 'Wrong username or password.';
    }
}

admin_page_start('Log in', false);
?>
<div class="admin-narrow admin-login">
  <h1 class="h3 mb-1">RKCH Blog Admin</h1>
  <p class="text-muted mb-4">Log in to add and edit blog posts.</p>

  <?php if (!$db): ?>
    <div class="alert alert-danger">Cannot connect to the database. Start MySQL (XAMPP) or check config/db.php.</div>
  <?php else: ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= blog_e($error) ?></div><?php endif; ?>
    <form method="post" class="card card-body">
      <?= admin_csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" value="<?= blog_e($username) ?>" required autofocus autocomplete="username">
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button class="btn btn-primary w-100" type="submit">Log in</button>
    </form>
  <?php endif; ?>
</div>
<?php
admin_page_end();
