<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_code',
        'student_id',
        'medicine_id',
        'user_id',
        'visited_at',
        'complaint',
        'diagnosis',
        'action_taken',
        'medicine_qty',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'visited_at' => 'datetime',
            'medicine_qty' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'code');
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'dirawat' => 'Istirahat di UKS',
            'dirujuk' => 'Dirujuk / Pulang',
            default => 'Selesai',
        };
    }

    public static function generateCode(): string
    {
        $prefix = 'KNJ-' . now()->format('Ymd') . '-';
        $last = static::where('visit_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('visit_code');

        $nextNumber = 1;
        if ($last) {
            $parts = explode('-', $last);
            $nextNumber = ((int) end($parts)) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
