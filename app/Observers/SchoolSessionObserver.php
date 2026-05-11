<?php

namespace App\Observers;

use App\Models\SchoolSession;
use App\Models\StudentSession;

class SchoolSessionObserver
{
    public function updated(SchoolSession $session): void
    {
        if ($session->wasChanged('name')) {
            StudentSession::where('school_session_id', $session->id)
                ->update(['session_name' => $session->name]);
        }


    }
}
