<?php
/*
 * One-time installation, used by admin/setup.php:
 *  1. create the database (if allowed) and the tables,
 *  2. copy the six old hand-written blog posts into the database,
 *  3. replace each old post file with a stub, so its URL stays exactly the same.
 * Running it again is safe: tables are created only if missing and posts already in
 * the database are skipped.
 */

/** Connect, creating the database first when it does not exist yet (works on XAMPP; on hosting create it in cPanel). */
function install_connect()
{
    try {
        return blog_db();
    } catch (PDOException $e) {
        if ((int) $e->errorInfo[1] !== 1049 && strpos($e->getMessage(), '1049') === false) {
            throw $e; // not "unknown database": wrong password, server down, ...
        }
    }
    $server = new PDO('mysql:host=' . BLOG_DB_HOST . ';port=' . BLOG_DB_PORT . ';charset=utf8mb4', BLOG_DB_USER, BLOG_DB_PASS,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    $server->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', BLOG_DB_NAME)
        . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    return blog_db();
}

function install_create_tables(PDO $db)
{
    $db->exec("CREATE TABLE IF NOT EXISTS blog_posts (
        id               INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        slug             VARCHAR(150) NOT NULL,
        title            VARCHAR(255) NOT NULL,
        excerpt          VARCHAR(500) NOT NULL COMMENT 'Short text on the blog list card',
        intro            VARCHAR(500) NULL     COMMENT 'Line under the heading on the post page; card text when empty',
        content          MEDIUMTEXT   NOT NULL COMMENT 'Article HTML from the editor',
        cover_image      VARCHAR(255) NULL     COMMENT 'Path relative to the site root',
        cover_alt        VARCHAR(255) NULL,
        meta_title       VARCHAR(255) NULL,
        meta_description VARCHAR(500) NULL,
        status           ENUM('draft','published') NOT NULL DEFAULT 'draft',
        published_at     DATETIME NULL,
        created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_slug (slug),
        KEY idx_status_published (status, published_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS blog_admins (
        id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        username      VARCHAR(60)  NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        last_login_at DATETIME NULL,
        created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_username (username)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS blog_login_attempts (
        id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ip           VARCHAR(45) NOT NULL,
        attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_ip_time (ip, attempted_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

/** True when at least one admin account exists (false also when the tables are missing). */
function install_has_admin()
{
    try {
        return (int) blog_db()->query('SELECT COUNT(*) FROM blog_admins')->fetchColumn() > 0;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Read one old hand-written post page (the format used before the admin existed).
 * Returns null when the file does not have that format.
 */
function install_parse_old_post($source)
{
    $meta = function ($name) use ($source) {
        if (!preg_match('/\$' . $name . '\s*=\s*\'((?:[^\'\\\\]|\\\\.)*)\'/s', $source, $m)) {
            return '';
        }
        return str_replace(array("\\'", '\\\\'), array("'", '\\'), $m[1]);
    };

    $marker = '<div class="rk-blog-content">';
    $start = strpos($source, $marker);
    $end = $start === false ? false : strpos($source, '<div class="rk-blog-related"', $start);
    if ($start === false || $end === false || !preg_match('#<h1[^>]*>(.*?)</h1>#s', $source, $h1)) {
        return null;
    }
    $content = rtrim(substr($source, $start + strlen($marker), $end - $start - strlen($marker)));
    if (substr($content, -6) === '</div>') {
        $content = rtrim(substr($content, 0, -6));
    }

    $intro = preg_match('#<header class="rk-blog-heading">.*?<p>(.*?)</p>#s', $source, $p) ? blog_plain($p[1]) : '';
    $cover = preg_match('#<img\s+class="rk-blog-cover"\s+src="([^"]+)"\s+alt="([^"]*)"#s', $source, $img) ? $img : null;

    return array(
        'title' => blog_plain($h1[1]),
        'intro' => $intro,
        'content' => trim($content),
        'cover_image' => $cover ? $cover[1] : null,
        'cover_alt' => $cover ? blog_plain($cover[2]) : null,
        'meta_title' => $meta('pageTitle'),
        'meta_description' => $meta('pageDescription'),
    );
}

/**
 * Copy the old posts listed on the old blog.php into the database and turn their
 * files into stubs. Returns a list of human-readable report lines.
 */
function install_import_old_posts(PDO $db)
{
    $report = array();
    $backupDir = blog_root() . '/_backup/old-blog-pages';
    $listing = @file_get_contents($backupDir . '/blog.php');
    if ($listing === false) {
        return array('Old blog list (_backup/old-blog-pages/blog.php) not found, so no old posts were imported.');
    }
    preg_match_all('#<article class="rk-blog-card">(.*?)</article>#s', $listing, $cards);

    $exists = $db->prepare('SELECT COUNT(*) FROM blog_posts WHERE slug = ?');
    $insert = $db->prepare(
        "INSERT INTO blog_posts (slug, title, excerpt, intro, content, cover_image, cover_alt,
                                 meta_title, meta_description, status, published_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', NOW() - INTERVAL ? MINUTE)"
    );

    foreach ($cards[1] as $position => $card) {
        if (!preg_match('#class="rk-blog-link"\s+href="([^"]+)\.php"#', $card, $link) || !blog_valid_slug($link[1])) {
            continue;
        }
        $slug = $link[1];
        $exists->execute(array($slug));
        if ((int) $exists->fetchColumn() > 0) {
            $report[] = $slug . '.php: already in the database, skipped.';
            continue;
        }

        // Prefer the live file (it may be newer); fall back to the backup copy.
        $rootFile = blog_stub_path($slug);
        $sourceFile = (is_file($rootFile) && !blog_is_stub($slug)) ? $rootFile : $backupDir . '/' . $slug . '.php';
        $source = @file_get_contents($sourceFile);
        $post = $source === false ? null : install_parse_old_post($source);
        if ($post === null) {
            $report[] = $slug . '.php: could not be read, skipped. The page was left as it is.';
            continue;
        }
        $excerpt = preg_match('#<p>(.*?)</p>#s', $card, $p) ? blog_plain($p[1]) : $post['intro'];

        $insert->execute(array(
            $slug, $post['title'], $excerpt, $post['intro'], $post['content'],
            $post['cover_image'], $post['cover_alt'], $post['meta_title'], $post['meta_description'],
            $position, // keeps the old order: first card is the newest
        ));

        if ($sourceFile === $rootFile) {
            copy($rootFile, $backupDir . '/' . $slug . '.php'); // keep the latest version in the backup
        }
        try {
            blog_write_stub($slug, true);
            $report[] = $slug . '.php: imported. Same URL, now managed from the admin panel.';
        } catch (Exception $e) {
            $report[] = $slug . '.php: copied to the database, but the old page file could not be replaced ('
                . $e->getMessage() . '). Visitors still see the old page until you open this post in the admin and save it.';
        }
    }
    return $report;
}
