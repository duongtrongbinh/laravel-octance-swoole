<?php

namespace App\Constants;

class UserConstants
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;
    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_INACTIVE
    ];

    public const ROLES = [
        self::ROLE_USER,
        self::ROLE_ADMIN
    ];
}
