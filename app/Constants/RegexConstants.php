<?php

namespace App\Constants;

class RegexConstants
{
    public const ALPHANUMERIC = '/[^A-Za-z0-9]/';
    
    // Path sanitization patterns
    public const DIRECTORY_TRAVERSAL = '/\.\.[\\/\\\\]/';
    public const SAFE_PATH_CHARACTERS = '/[^a-zA-Z0-9\-_\.\/]/';
    public const NULL_BYTES = '/\x00/';

    // password
    public const PASSWORD_LOWERCASE = '/[a-z]/';
    public const PASSWORD_UPPERCASE = '/[A-Z]/';
    public const PASSWORD_NUMBER = '/[0-9]/';
    public const PASSWORD_SPECIAL = '/[!@#$%^&*()_+\-=\[\]{};\'":\\\\|,.<>\/?]/';
}