<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Helpers\StringHelper;
use Exception;

class ImageHelper
{
    public static function uploadImage(UploadedFile $file, string $folder = 'uploads'): string
    {
        try {
            $folder = StringHelper::sanitizePath($folder);

            $path = $file->store($folder, 'public');

            if (!$path) {
                throw new Exception('Failed to store file');
            }

            Log::info('Image uploaded successfully', [
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize()
            ]);

            return $path;
        } catch (Exception $e) {
            Log::error('Failed to upload image', [
                'error' => $e->getMessage(),
                'file_name' => $file->getClientOriginalName() ?? 'unknown',
                'folder' => $folder
            ]);
            throw new Exception('Image upload failed: ' . $e->getMessage());
        }
    }

    public static function updateImage(UploadedFile $file, string $folder = 'uploads', ?string $oldPath = null): string
    {
        $backupPath = null;

        try {
            if ($oldPath && Storage::exists($oldPath)) {
                $backupPath = $oldPath . '.backup.' . time();
                Storage::copy($oldPath, $backupPath);
                Log::info('Created backup for old image', ['backup_path' => $backupPath]);
            }

            $newPath = self::uploadImage($file, $folder);

            if ($oldPath && Storage::exists($oldPath)) {
                Storage::delete($oldPath);

                if ($backupPath && Storage::exists($backupPath)) {
                    Storage::delete($backupPath);
                }
                Log::info('Successfully updated image', [
                    'old_path' => $oldPath,
                    'new_path' => $newPath
                ]);
            }

            return $newPath;
        } catch (Exception $e) {
            if ($backupPath && Storage::exists($backupPath)) {
                if ($oldPath) {
                    Storage::move($backupPath, $oldPath);
                    Log::info('Restored image from backup', ['restored_path' => $oldPath]);
                }
            }

            Log::error('Failed to update image', [
                'error' => $e->getMessage(),
                'old_path' => $oldPath,
                'file_name' => $file->getClientOriginalName() ?? 'unknown'
            ]);

            throw new Exception('Image update failed: ' . $e->getMessage());
        }
    }

    public static function deleteImage(?string $path): bool
    {
        if (!$path) {
            return true;
        }

        try {
            if (!Storage::exists($path)) {
                Log::warning('Attempted to delete non-existent image', ['path' => $path]);
                return true;
            }

            $deleted = Storage::delete($path);

            if ($deleted) {
                Log::info('Image deleted successfully', ['path' => $path]);
            } else {
                Log::error('Failed to delete image', ['path' => $path]);
            }

            return $deleted;
        } catch (Exception $e) {
            Log::error('Error deleting image', [
                'path' => $path,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
