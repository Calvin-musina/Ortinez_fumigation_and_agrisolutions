<?php
// Saves an uploaded product image. Returns [filename, error message]
function save_product_image($file) {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, ''];                       // no image chosen: that's fine
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'The image could not be uploaded. Try a smaller file.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [null, 'The image is too large (maximum 2 MB).'];
    }

    // Check what the file really is, not just what its name says
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($types[$mime])) {
        return [null, 'Only JPG, PNG or WEBP images are allowed.'];
    }

    $dir = __DIR__ . '/../../uploads/products/';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    // A random file name, so uploads never overwrite each other
    $name = bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
        return [null, 'The image could not be saved.'];
    }
    return [$name, ''];
}

// Removes an image file (only names we generated ourselves)
function delete_product_image($name) {
    if ($name && preg_match('/^[a-f0-9]{16}\.(jpg|png|webp)$/', $name)) {
        $path = __DIR__ . '/../../uploads/products/' . $name;
        if (is_file($path)) {
            unlink($path);
        }
    }
}