<?php
$uploadDir = '../../uploads/';
$maxSize = 2 * 1024 * 1024;
$allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$maxDimension = 1200;
$debug = true;

function log_debug($message) {
    error_log("[UPLOAD DEBUG] " . $message . "\n", 3, __DIR__ . '/upload_debug.log');
}

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
    log_debug("Created upload dir: $uploadDir");
}

if (!isset($_FILES['upload']) || $_FILES['upload']['error'] !== UPLOAD_ERR_OK) {
    $err = 'Upload gagal atau tidak ada file.';
    log_debug($err);
    http_response_code(400);
    echo json_encode(['error' => ['message' => $err]]);
    exit;
}

$file = $_FILES['upload'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

log_debug("File name: {$file['name']}");
log_debug("File size: {$file['size']}");
log_debug("Extension: $ext");

if (!in_array($ext, $allowedExts)) {
    $err = 'Format file tidak didukung (jpg, png, gif, webp).';
    log_debug($err);
    http_response_code(400);
    echo json_encode(['error' => ['message' => $err]]);
    exit;
}

if ($file['size'] > $maxSize) {
    $err = 'Ukuran file maksimal 2MB.';
    log_debug($err);
    http_response_code(400);
    echo json_encode(['error' => ['message' => $err]]);
    exit;
}

$filename = time() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '', $file['name']);
$targetPath = $uploadDir . $filename;

list($width, $height) = getimagesize($file['tmp_name']);
log_debug("Original size: {$width}x{$height}");

$resizeNeeded = ($width > $maxDimension || $height > $maxDimension);

if ($resizeNeeded) {
    $scale = min($maxDimension / $width, $maxDimension / $height);
    $newWidth = round($width * $scale);
    $newHeight = round($height * $scale);
    log_debug("Resize to: {$newWidth}x{$newHeight}");

    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $src = imagecreatefromjpeg($file['tmp_name']);
            break;
        case 'png':
            $src = imagecreatefrompng($file['tmp_name']);
            break;
        case 'gif':
            $src = imagecreatefromgif($file['tmp_name']);
            break;
        case 'webp':
            $src = imagecreatefromwebp($file['tmp_name']);
            break;
        default:
            $err = 'Gagal membaca gambar.';
            log_debug($err);
            http_response_code(400);
            echo json_encode(['error' => ['message' => $err]]);
            exit;
    }

    $dst = imagecreatetruecolor($newWidth, $newHeight);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            imagejpeg($dst, $targetPath, 85);
            break;
        case 'png':
            imagepng($dst, $targetPath);
            break;
        case 'gif':
            imagegif($dst, $targetPath);
            break;
        case 'webp':
            imagewebp($dst, $targetPath);
            break;
    }

    imagedestroy($src);
    imagedestroy($dst);
    log_debug("Image resized and saved to $targetPath");
} else {
    move_uploaded_file($file['tmp_name'], $targetPath);
    log_debug("Image uploaded without resize to $targetPath");
}

$baseURL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
$imageURL = $baseURL . '/nagari/uploads/' . $filename;

$response = ['uploaded'=> true,
'url' => $imageURL];



echo json_encode($response, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
