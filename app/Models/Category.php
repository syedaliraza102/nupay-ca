<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    use HasFactory;

    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';

    public static function types(): array
    {
        return [self::TYPE_INCOME, self::TYPE_EXPENSE];
    }

    protected $fillable = [
        'school_id',
        'created_by',
        'name',
        'type',
        'description',
        'is_admin_default',
        'is_default',
    ];

    protected $casts = [
        'is_admin_default' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the first default category for a given school (optionally filtered by type).
     */
    public static function defaultForSchool(int $schoolId, ?string $type = null): ?self
    {
        return static::query()
            ->where('school_id', $schoolId)
            ->when($type, fn($q) => $q->where('type', $type))
            ->where('is_default', true)
            ->orderBy('id')
            ->first();
    }

    /**
     * Convenience: return only the ID of the default category for a school.
     */
    public static function defaultIdForSchool(int $schoolId, ?string $type = null): ?int
    {
        return optional(static::defaultForSchool($schoolId, $type))->id;
    }
}


