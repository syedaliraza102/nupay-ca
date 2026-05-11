<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id',
        'external_id',
        'admission_no',
        'email',
        'guardian_email',
        'first_name',
        'middle_name',
        'last_name',
        'image',
        'balance',
        'currency',
        'father_name',
        'is_active',
        'gender',
        'dob',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'balance' => 'decimal:2',
        'dob' => 'date',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function studentSession(): HasMany
    {
        return $this->hasMany(StudentSession::class);
    }

    public function latestStudentSession()
    {
        return $this->hasOne(StudentSession::class)->latestOfMany();
    }
}


