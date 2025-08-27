<?php

namespace App\QueryModifiers;

use Illuminate\Database\Eloquent\Builder;

abstract class BaseQueryModifier
{
    abstract public function apply(Builder $query): void;

    public function __invoke(Builder $query): void
    {
        $this->apply($query);
    }
}
