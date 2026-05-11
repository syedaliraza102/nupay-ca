<?php

namespace App\Observers;

use App\Models\SchoolClass;
use App\Models\StudentSession;

class SchoolClassObserver
{
    public function updated(SchoolClass $class): void
    {
        if ($class->wasChanged('name')) {
            StudentSession::where('school_class_id', $class->id)
                ->update(['class_name' => $class->name]);
        }


    }
}
