<?php
/*
 * Receives an image pasted or inserted in the article editor (TinyMCE) and answers
 * with JSON: {"location": "images/blog/uploads/..."} or {"error": "..."}.
 */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/images.php';

header('Content-Type: application/json; charset=utf-8');

function upload_reply($status, array $body)
{
    http_response_code($status);
    echo json_encode($body);
    exit;
}

if (blog_admin_id() === 0) {
    upload_reply(403, array('error' => 'You are logged out. Log in again in another tab, then retry.'));
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    upload_reply(405, array('error' => 'Method not allowed.'));
}
$sent = isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? (string) $_SERVER['HTTP_X_CSRF_TOKEN'] : '';
if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
    upload_reply(400, array('error' => 'This page has expired. Save your work and reload the page.'));
}
session_write_close(); // do not block other admin requests while the image is processed

if (empty($_FILES['file'])) {
    upload_reply(400, array('error' => 'No image received (it may be bigger than ' . ini_get('post_max_size') . ').'));
}

try {
    $hint = isset($_POST['name_hint']) ? (string) $_POST['name_hint'] : pathinfo((string) $_FILES['file']['name'], PATHINFO_FILENAME);
    $path = admin_store_image($_FILES['file'], $hint);
    upload_reply(200, array('location' => $path));
} catch (RuntimeException $e) {
    upload_reply(422, array('error' => $e->getMessage()));
}
