<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolTransaction extends Pivot
{
    protected $table = 'school_transaction';

    protected $fillable = [
        'school_id',
        'transaction_id',
        'student_id',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}


