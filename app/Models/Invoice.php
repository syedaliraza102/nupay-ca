<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Invoice extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_DRAFT = 'draft';

    protected $fillable = [
        'school_id',
        'school_term_id',
        'school_session_id',
        'created_by',
        'title',
        'code',
        'description',
        'total_amount',
        'currency',
        'due_date',
        'status',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(SchoolTerm::class, 'school_term_id');
    }

    public function schoolSession(): BelongsTo
    {
        return $this->belongsTo(SchoolSession::class, 'school_session_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function audiences(): HasMany
    {
        return $this->hasMany(InvoiceAudience::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function assignedStudents(): HasMany
    {
        return $this->hasMany(InvoiceStudent::class);
    }

    public function accountants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'invoice_accountants', 'invoice_id', 'user_id')->withTimestamps();
    }
}


