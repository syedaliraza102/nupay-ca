<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolIncomeAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'school_income_id',
        'path',
        'original_name',
        'mime',
        'size',
    ];

    public function income(): BelongsTo
    {
        return $this->belongsTo(SchoolIncome::class, 'school_income_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}


