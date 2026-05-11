<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolExpenseAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'school_expense_id',
        'path',
        'original_name',
        'mime',
        'size',
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(SchoolExpense::class, 'school_expense_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}


