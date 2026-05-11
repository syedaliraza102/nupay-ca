<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'student_id',
        'external_student_session_id',
        'external_class_id',
        'school_class_id',
        'class_name',
        'external_section_id',
        'school_section_id',
        'section_name',
        'external_session_id',
        'school_session_id',
        'session_name',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolSession(): BelongsTo
    {
        return $this->belongsTo(SchoolSession::class, 'school_session_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function schoolSection(): BelongsTo
    {
        return $this->belongsTo(SchoolSection::class, 'school_section_id');
    }
}


