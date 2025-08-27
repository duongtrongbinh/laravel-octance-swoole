<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Backup extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'filename',
        'time',
        'thoigian'
    ];

    protected $casts = [
        'thoigian' => 'datetime'
    ];

    // Methods
    public function getFilePath(): string
    {
        return storage_path('app/backups/' . $this->filename);
    }

    public function exists(): bool
    {
        return file_exists($this->getFilePath());
    }

    public function delete(): bool
    {
        if ($this->exists()) {
            unlink($this->getFilePath());
        }
        return parent::delete();
    }
}
