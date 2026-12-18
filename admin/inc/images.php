<?php
/*
 * Saving uploaded images (cover images and images inside the article).
 * Every image is opened and saved again with GD: this checks it really is an image,
 * removes anything hidden in the file, fixes phone photo rotation and shrinks big
 * photos so pages load fast.
 */

define('ADMIN_IMAGE_MAX_BYTES', 10 * 1024 * 1024); // 10 MB
define('ADMIN_IMAGE_MAX_WIDTH', 1600);              // wider images are scaled down
define('ADMIN_IMAGE_MAX_PIXELS', 40000000);         // refuse absurd sizes (memory)

/**
 * Save one entry of $_FILES and return its path relative to the site root,
 * e.g. "images/blog/uploads/asthma-cover-3fa9c1.jpg". Throws RuntimeException with a
 * message that can be shown to the admin.
 */
function admin_store_image(array $file, $nameHint)
{
    $error = isset($file['error']) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('The image is too big for the server (limit ' . ini_get('upload_max_filesize') . ').');
    }
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The image did not upload. Please try again.');
    }
    if ($file['size'] > ADMIN_IMAGE_MAX_BYTES) {
        throw new RuntimeException('The image is bigger than 10 MB. Please use a smaller one.');
    }

    $info = @getimagesize($file['tmp_name']);
    $types = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp');
    if (!$info || !isset($types[$info[2]])) {
        throw new RuntimeException('Only JPG, PNG or WebP images can be uploaded.');
    }
    if ($info[0] * $info[1] > ADMIN_IMAGE_MAX_PIXELS) {
        throw new RuntimeException('The image has too many pixels. Please resize it first.');
    }
    $type = $info[2];
    $ext = $types[$type];

    @ini_set('memory_limit', '512M');
    if ($type === IMAGETYPE_JPEG) {
        $image = @imagecreatefromjpeg($file['tmp_name']);
    } elseif ($type === IMAGETYPE_PNG) {
        $image = @imagecreatefrompng($file['tmp_name']);
    } else {
        $image = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file['tmp_name']) : false;
    }
    if (!$image) {
        throw new RuntimeException('This image file could not be read. Try saving it again as JPG.');
    }

    if ($type === IMAGETYPE_JPEG) {
        $image = admin_fix_orientation($image, $file['tmp_name']);
    }

    $width = imagesx($image);
    $height = imagesy($image);
    if ($width > ADMIN_IMAGE_MAX_WIDTH) {
        $newHeight = (int) round($height * ADMIN_IMAGE_MAX_WIDTH / $width);
        $resized = imagecreatetruecolor(ADMIN_IMAGE_MAX_WIDTH, $newHeight);
        if ($type !== IMAGETYPE_JPEG) {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
        }
        imagecopyresampled($resized, $image, 0, 0, 0, 0, ADMIN_IMAGE_MAX_WIDTH, $newHeight, $width, $height);
        admin_free_image($image);
        $image = $resized;
    } elseif ($type !== IMAGETYPE_JPEG) {
        imagealphablending($image, false);
        imagesavealpha($image, true);
    }

    $dir = blog_root() . '/' . BLOG_UPLOAD_DIR;
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        admin_free_image($image);
        throw new RuntimeException('The upload folder ' . BLOG_UPLOAD_DIR . ' could not be created.');
    }
    $base = substr(blog_slugify($nameHint), 0, 60);
    $name = ($base !== '' ? $base : 'image') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;

    if ($type === IMAGETYPE_JPEG) {
        imageinterlace($image, true);
        $ok = imagejpeg($image, $dir . '/' . $name, 82);
    } elseif ($type === IMAGETYPE_PNG) {
        $ok = imagepng($image, $dir . '/' . $name, 8);
    } else {
        $ok = imagewebp($image, $dir . '/' . $name, 82);
    }
    admin_free_image($image);
    if (!$ok) {
        throw new RuntimeException('The image could not be saved in ' . BLOG_UPLOAD_DIR . '.');
    }
    return BLOG_UPLOAD_DIR . '/' . $name;
}

/** Rotate a JPEG the way the camera meant it (EXIF orientation), when the exif extension exists. */
function admin_fix_orientation($image, $path)
{
    if (!function_exists('exif_read_data')) {
        return $image;
    }
    $exif = @exif_read_data($path);
    $orientation = isset($exif['Orientation']) ? (int) $exif['Orientation'] : 1;
    $angles = array(3 => 180, 6 => -90, 8 => 90);
    if (isset($angles[$orientation])) {
        $rotated = imagerotate($image, $angles[$orientation], 0);
        if ($rotated) {
            admin_free_image($image);
            return $rotated;
        }
    }
    return $image;
}

/** Free GD memory. Only needed before PHP 8; imagedestroy() is deprecated from PHP 8.5. */
function admin_free_image($image)
{
    if (PHP_VERSION_ID < 80000) {
        imagedestroy($image);
    }
}
