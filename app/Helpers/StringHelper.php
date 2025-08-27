<?php

namespace App\Helpers;

use App\Constants\RegexConstants;
use Illuminate\Support\Str;

class StringHelper
{
    public static function cleanAlphanumeric(?string $input): string
    {
        if (empty($input)) {
            return '';
        }

        return preg_replace(RegexConstants::ALPHANUMERIC, '', Str::lower(Str::trim($input)));
    }

    public static function sanitizePath(string $path): string
    {
        if (empty($path)) {
            return '';
        }

        // Remove any directory traversal attempts
        $path = preg_replace(RegexConstants::DIRECTORY_TRAVERSAL, '', $path);
        
        // Remove null bytes
        $path = preg_replace(RegexConstants::NULL_BYTES, '', $path);
        
        // Remove leading slashes
        $path = ltrim($path, '/\\');
        
        // Only allow safe path characters
        $path = preg_replace(RegexConstants::SAFE_PATH_CHARACTERS, '', $path);
        
        return $path;
    }
}
