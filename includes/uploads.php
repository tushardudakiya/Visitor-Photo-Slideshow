<?php
declare(strict_types=1);

function ensure_storage(): void
{
    $dir = storage_dir();
    if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
        throw new RuntimeException('Photo storage could not be created. Check the UPLOAD_DIR setting.');
    }
    if (!is_writable($dir)) {
        throw new RuntimeException('Photo storage is not writable. Check folder permissions.');
    }
}

function upload_error_message(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The file exceeds the server upload size limit.',
        UPLOAD_ERR_PARTIAL => 'The file was only partially uploaded.',
        UPLOAD_ERR_NO_FILE => 'No file was selected.',
        UPLOAD_ERR_NO_TMP_DIR => 'The server temporary folder is missing.',
        UPLOAD_ERR_CANT_WRITE => 'The server could not write the uploaded file.',
        UPLOAD_ERR_EXTENSION => 'A server extension stopped the upload.',
        default => 'Unknown upload error.',
    };
}

function validate_and_store_upload(array $file): array
{
    $maxBytes = max(1, (int)env_value('MAX_PHOTO_SIZE_MB', '5')) * 1024 * 1024;
    if (!isset($file['error'], $file['tmp_name'], $file['size']) || is_array($file['error'])) {
        throw new RuntimeException('Invalid upload request.');
    }
    if ((int)$file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException(upload_error_message((int)$file['error']));
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The uploaded file could not be verified.');
    }
    if ((int)$file['size'] < 1 || (int)$file['size'] > $maxBytes) {
        throw new RuntimeException('Each photo must be larger than 0 bytes and no larger than ' . format_bytes($maxBytes) . '.');
    }

    $original = basename((string)($file['name'] ?? 'photo'));
    $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $allowed = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    ];
    if (!isset($allowed[$extension])) {
        throw new RuntimeException('Only JPG, JPEG, PNG and WebP photos are allowed.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if ($mime !== $allowed[$extension]) {
        throw new RuntimeException('The file extension and detected MIME type do not match.');
    }
    $image = @getimagesize($file['tmp_name']);
    $expectedTypes = ['image/jpeg' => IMAGETYPE_JPEG, 'image/png' => IMAGETYPE_PNG, 'image/webp' => IMAGETYPE_WEBP];
    if (!$image || !isset($expectedTypes[$mime]) || $image[2] !== $expectedTypes[$mime]) {
        throw new RuntimeException('The uploaded file is not a valid supported image.');
    }

    ensure_storage();
    $stored = bin2hex(random_bytes(20)) . '.' . $extension;
    $destination = storage_dir() . DIRECTORY_SEPARATOR . $stored;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('The server could not save the photo.');
    }
    @chmod($destination, 0640);

    return [
        'original_name' => mb_substr($original, 0, 255),
        'stored_name' => $stored,
        'file_path' => $stored,
        'mime_type' => $mime,
        'file_size' => (int)filesize($destination),
        'file_hash' => hash_file('sha256', $destination),
        'absolute_path' => $destination,
    ];
}

function delete_stored_photo(string $storedName): void
{
    if (!preg_match('/\A[a-f0-9]{40}\.(jpg|jpeg|png|webp)\z/', $storedName)) {
        return;
    }
    $path = storage_dir() . DIRECTORY_SEPARATOR . $storedName;
    if (is_file($path)) {
        @unlink($path);
    }
}
