<?php

namespace App\QueryModifiers\Shared;

use App\QueryModifiers\BaseQueryModifier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class DateRangeFilter extends BaseQueryModifier
{
    protected ?string $startDate;
    protected ?string $endDate;

    public function __construct(?string $startDate, ?string $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function apply(Builder $query): void
    {
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        if (isset($startDate) && isset($endDate)) {
            $startDate = Carbon::parse($startDate)->startOfDay();
            $endDate = Carbon::parse($endDate)->endOfDay();
            $query->whereBetween('updated_at', [$startDate, $endDate]);
        } elseif (isset($startDate)) {
            $query->whereDate('updated_at', '>=', Carbon::parse($startDate)->startOfDay());
        } elseif (isset($endDate)) {
            $query->whereDate('updated_at', '<=', Carbon::parse($endDate)->endOfDay());
        }
    }
}
