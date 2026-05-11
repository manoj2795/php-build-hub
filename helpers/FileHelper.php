<?php

/**
 * File Helper
 * Handles secure file uploads and downloads
 */
class FileHelper
{
    public static function upload($file, $path)
    {
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $fileName = time() . '_' . basename($file['name']);
        $targetFile = $path . '/' . $fileName;

        // Validation
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['apk', 'ipa'];

        if (!in_array($fileType, $allowedTypes)) {
            return ['status' => false, 'error' => 'Only APK and IPA files are allowed'];
        }

        if (move_uploaded_file($file['tmp_name'], $targetFile)) {
            return [
                'status' => true,
                'file_name' => $fileName,
                'original_name' => $file['name'],
                'file_path' => $targetFile,
                'file_size' => $file['size']
            ];
        } else {
            return ['status' => false, 'error' => 'Failed to move uploaded file'];
        }
    }
}
