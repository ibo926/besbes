<?php
namespace App\Services;

/**
 * Image processing service - resize, WebP conversion, watermark
 */
class ImageService
{
    private $uploadDir;
    private $maxSize = 10485760; // 10MB
    private $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct()
    {
        $this->uploadDir = __DIR__ . '/../../public/assets/uploads/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    public function upload($file, $watermark = false)
    {
        // Validate file
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            throw new \Exception('Invalid file upload');
        }

        if ($file['size'] > $this->maxSize) {
            throw new \Exception('File too large (max 10MB)');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedTypes)) {
            throw new \Exception('Invalid file type');
        }

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time();

        // Load image
        $image = $this->loadImage($file['tmp_name'], $mimeType);
        if (!$image) {
            throw new \Exception('Failed to load image');
        }

        // Create different sizes
        $sizes = [
            'thumb' => [400, 300],
            'medium' => [960, 720],
            'full' => [1920, 1440]
        ];

        $results = [];
        foreach ($sizes as $sizeName => $dimensions) {
            $resized = $this->resize($image, $dimensions[0], $dimensions[1]);

            if ($watermark) {
                $resized = $this->addWatermark($resized);
            }

            // Save JPEG
            $jpegFile = $filename . '_' . $sizeName . '.jpg';
            imagejpeg($resized, $this->uploadDir . $jpegFile, 85);
            $results[$sizeName] = '/assets/uploads/' . $jpegFile;

            // Save WebP if supported
            if (function_exists('imagewebp')) {
                $webpFile = $filename . '_' . $sizeName . '.webp';
                imagewebp($resized, $this->uploadDir . $webpFile, 85);
                $results[$sizeName . '_webp'] = '/assets/uploads/' . $webpFile;
            }

            imagedestroy($resized);
        }

        imagedestroy($image);
        return $results;
    }

    private function loadImage($path, $mimeType)
    {
        switch ($mimeType) {
            case 'image/jpeg':
                return imagecreatefromjpeg($path);
            case 'image/png':
                return imagecreatefrompng($path);
            case 'image/webp':
                return imagecreatefromwebp($path);
        }
        return false;
    }

    private function resize($image, $maxWidth, $maxHeight)
    {
        $width = imagesx($image);
        $height = imagesy($image);

        $ratio = min($maxWidth / $width, $maxHeight / $height);
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $resized;
    }

    private function addWatermark($image)
    {
        $watermarkText = config('app.name', 'LoteIron');
        $fontSize = 20;
        $angle = 0;
        $x = imagesx($image) - 200;
        $y = imagesy($image) - 30;
        $color = imagecolorallocatealpha($image, 255, 255, 255, 50);

        imagettftext($image, $fontSize, $angle, $x, $y, $color, __DIR__ . '/../../public/assets/fonts/arial.ttf', $watermarkText);

        return $image;
    }

    public function delete($path)
    {
        $fullPath = __DIR__ . '/../../public' . $path;
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
