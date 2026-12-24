<?php
class CoverUploader
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    private $folder;
    private $publicPath;
    private $error = '';

    public function __construct(string $folder, string $publicPath)
    {
        $this->folder     = rtrim($folder, '/\\');
        $this->publicPath = rtrim($publicPath, '/');
    }

    public function hasFile(?array $file): bool
    {
        return $file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    public function save(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            $this->error = 'err.upload_failed';
            return null;
        }
        if ($file['size'] > self::MAX_BYTES) {
            $this->error = 'err.upload_size';
            return null;
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime]) || @getimagesize($file['tmp_name']) === false) {
            $this->error = 'err.upload_type';
            return null;
        }

        $name = 'cover-' . bin2hex(random_bytes(8)) . '.' . self::TYPES[$mime];

        if (!is_dir($this->folder)) {
            mkdir($this->folder, 0755, true);
        }
        if (!move_uploaded_file($file['tmp_name'], $this->folder . '/' . $name)) {
            $this->error = 'err.upload_failed';
            return null;
        }

        return $this->publicPath . '/' . $name;
    }

    public function delete(string $publicPath): void
    {
        if (strpos($publicPath, $this->publicPath . '/') !== 0) {
            return;
        }
        $file = $this->folder . '/' . basename($publicPath);
        if (is_file($file)) {
            unlink($file);
        }
    }

    public function error(): string
    {
        return $this->error;
    }
}
