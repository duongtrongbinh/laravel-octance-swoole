<?php

namespace App\Constants;

class PaginationConstants
{
    public const DEFAULT_PER_PAGE = 15;
    public const DEFAULT_PAGE = 1;
    public const PER_PAGE_OPTIONS = [15, 25, 50, 100];
    public const MAX_PER_PAGE = 100;
    public const PAGE_QUERY_KEY = 'page';
    public const PER_PAGE_QUERY_KEY = 'per_page';
}
