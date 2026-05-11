<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceAudience extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'school_id',
        'school_session_id',
        'school_class_id',
        'school_section_id',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}


