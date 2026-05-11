<?php

namespace App\Observers;

use App\Models\SchoolSection;
use App\Models\StudentSession;

class SchoolSectionObserver
{
    public function updated(SchoolSection $section): void
    {
        if ($section->wasChanged('name')) {
            StudentSession::where('school_section_id', $section->id)
                ->update(['section_name' => $section->name]);
        }


    }
}
