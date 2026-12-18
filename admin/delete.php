<?php
require __DIR__ . '/inc/bootstrap.php';
admin_require_login();
admin_verify_post();

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$db = blog_db();
$stmt = $db->prepare('SELECT slug, title FROM blog_posts WHERE id = ?');
$stmt->execute(array($id));
$post = $stmt->fetch();

if (!$post) {
    admin_flash('That post was already deleted.', 'warning');
} else {
    $db->prepare('DELETE FROM blog_posts WHERE id = ?')->execute(array($id));
    blog_remove_stub($post['slug']);
    // Images are kept: they may be used by another post. They stay in images/blog/uploads.
    admin_flash('Deleted "' . $post['title'] . '". Its page ' . $post['slug'] . '.php no longer exists.');
}
header('Location: index.php');
exit;
