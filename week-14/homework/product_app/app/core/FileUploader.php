<?php

class FileUploader
{
    private const MAX_SIZE_BYTES = 2097152; // 2 MB
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif'];
    private const ALLOWED_MIME_TYPES = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png'  => ['png'],
        'image/gif'  => ['gif'],
    ];

    private string $uploadDir;

    public function __construct()
    {
        $this->uploadDir = dirname(__DIR__, 2) . '/public/uploads';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Validate and store an uploaded image using multi-layer verification.
     *
     * @return array{ok: bool, path?: string, error?: string}
     */
    public function uploadImage(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'path' => null];
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'File upload failed. Please try again.'];
        }

        $tmpPath = $file['tmp_name'] ?? '';
        if (!is_uploaded_file($tmpPath)) {
            return ['ok' => false, 'error' => 'Invalid upload source detected.'];
        }

        // 1. Validate file size (max 2 MB)
        if (($file['size'] ?? 0) > self::MAX_SIZE_BYTES) {
            return ['ok' => false, 'error' => 'Image must be smaller than 2 MB.'];
        }

        // 2. Validate file extension against strict allowlist
        $originalName = basename((string) ($file['name'] ?? ''));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            return ['ok' => false, 'error' => 'Only JPG, JPEG, PNG, and GIF images are allowed.'];
        }

        // 3. Validate actual MIME type with finfo_file() (never trust $_FILES['type'])
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detectedMime = $finfo->file($tmpPath);
        if (!$detectedMime || !isset(self::ALLOWED_MIME_TYPES[$detectedMime])) {
            return ['ok' => false, 'error' => 'Uploaded file content does not match an allowed image MIME type.'];
        }

        if (!in_array($ext, self::ALLOWED_MIME_TYPES[$detectedMime], true)) {
            return ['ok' => false, 'error' => 'File extension does not match the detected image format.'];
        }

        // 4. Verify the file is a valid image using getimagesize()
        $imageInfo = @getimagesize($tmpPath);
        if ($imageInfo === false) {
            return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
        }

        // 5. Generate a randomized filename to prevent path traversal and overwrites
        $randomName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destination = $this->uploadDir . '/' . $randomName;

        if (!move_uploaded_file($tmpPath, $destination)) {
            return ['ok' => false, 'error' => 'Could not save the uploaded image.'];
        }

        return ['ok' => true, 'path' => 'uploads/' . $randomName];
    }

    /**
     * Safely delete an existing uploaded image by relative path.
     */
    public function deleteImage(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $safeFileName = basename($relativePath);
        $fullPath = $this->uploadDir . '/' . $safeFileName;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
