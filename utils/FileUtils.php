<?php
class FileUtils
{
    private static $fileDir = __DIR__ . '/../uploads/';
    private static $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    public static function uploadFiles(array $files): array
    {
        if (!is_dir(self::$fileDir)) {
            mkdir(self::$fileDir, 0755, true);
        }
        $uploadedFiles = [];

        // 1. Kiểm tra lỗi upload
        if (($files['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return [];
        }

        // 2. Kiểm tra dung lượng
        if ($files['size'] > 5 * 1024 * 1024) {
            throw new LengthException('File quá lớn (tối đa 5MB)');
        }
        // 3. Kiểm tra MIME type thực tế
        $imgInfo = @getimagesize($files['tmp_name']);
        $mimeType = $imgInfo['mime'] ?? '';

        if (!isset(self::$allowedTypes[$mimeType])) {
            throw new InvalidArgumentException('Định dạng ảnh không phù hợp (chỉ hỗ trợ JPG, PNG, WEBP, GIF)');
        }
        // 4. Tạo tên file mới
        $extension = self::$allowedTypes[$mimeType];
        $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
        // 5. Di chuyển file
        $destination = self::$fileDir . $fileName;

        if (move_uploaded_file($files['tmp_name'], $destination)) {
            $uploadedFiles[] = '/uploads/' . $fileName;
        }

        return $uploadedFiles;
    }
}