<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Medicine extends Model
{
    use HasFactory;

    protected $primaryKey = 'code';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'category',
        'form',
        'stock',
        'min_stock',
        'unit',
        'expired_at',
        'image',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'expired_at' => 'date',
            'stock' => 'integer',
            'min_stock' => 'integer',
        ];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class, 'medicine_id', 'code');
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock > 0 && $this->stock <= $this->min_stock;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expired_at !== null && $this->expired_at->isPast();
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (Storage::disk('public')->exists($this->image)) {
            return route('media.show', ['path' => $this->image]);
        }

        return null;
    }
}
