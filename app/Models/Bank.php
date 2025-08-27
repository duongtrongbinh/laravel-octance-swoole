<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bank extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bank';

    protected $fillable = [
        'stk',
        'name',
        'bank_name',
        'chi_nhanh',
        'logo',
        'ghichu'
    ];

    // Methods
    public function getLogoUrl(): ?string
    {
        return $this->logo ? asset($this->logo) : null;
    }

    public function getBankFullName(): string
    {
        return "{$this->bank_name} - {$this->chi_nhanh}";
    }

    public function getAccountInfo(): string
    {
        return "STK: {$this->stk} - {$this->name} - {$this->getBankFullName()}";
    }
}
