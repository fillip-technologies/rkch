<?php
require __DIR__ . '/inc/bootstrap.php';
admin_require_login();

$errors = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_verify_post();
    $current = isset($_POST['current']) ? (string) $_POST['current'] : '';
    $new = isset($_POST['new']) ? (string) $_POST['new'] : '';
    $confirm = isset($_POST['confirm']) ? (string) $_POST['confirm'] : '';

    $db = blog_db();
    $stmt = $db->prepare('SELECT password_hash FROM blog_admins WHERE id = ?');
    $stmt->execute(array(blog_admin_id()));
    $hash = (string) $stmt->fetchColumn();

    if (!password_verify($current, $hash)) {
        $errors[] = 'Your current password is wrong.';
    }
    if (strlen($new) < 8) {
        $errors[] = 'The new password needs at least 8 characters.';
    } elseif ($new !== $confirm) {
        $errors[] = 'The two new passwords do not match.';
    }

    if (!$errors) {
        $db->prepare('UPDATE blog_admins SET password_hash = ? WHERE id = ?')
            ->execute(array(password_hash($new, PASSWORD_DEFAULT), blog_admin_id()));
        admin_log_in(blog_admin_id()); // new session id after a password change
        admin_flash('Password changed.');
        header('Location: index.php');
        exit;
    }
}

admin_page_start('Change password');
?>
<div class="admin-narrow">
  <h1 class="h3 mb-3">Change password</h1>
  <?php if ($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= blog_e($error) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="post" class="card card-body">
    <?= admin_csrf_field() ?>
    <div class="mb-3">
      <label class="form-label" for="current">Current password</label>
      <input class="form-control" type="password" id="current" name="current" required autocomplete="current-password">
    </div>
    <div class="mb-3">
      <label class="form-label" for="new">New password</label>
      <input class="form-control" type="password" id="new" name="new" required minlength="8" autocomplete="new-password">
      <div class="form-text">At least 8 characters.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="confirm">New password again</label>
      <input class="form-control" type="password" id="confirm" name="confirm" required minlength="8" autocomplete="new-password">
    </div>
    <button class="btn btn-primary" type="submit">Change password</button>
  </form>
</div>
<?php
admin_page_end();
