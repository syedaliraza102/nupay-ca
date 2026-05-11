<?php

namespace App\Console\Commands;

use App\Models\School;
use Illuminate\Console\Command;
use App\Services\SchoolStudentSyncService;

class SyncSchoolStudents extends Command
{
    protected $signature = 'schools:sync-students {--force : Ignore last_sync threshold} {--school_id= : Sync a specific school id} {--delete_true : Delete students missing in API}';
    protected $description = 'Fetch student_count from each active school and update total_students, last_sync, and persist student records.';

    public function handle(SchoolStudentSyncService $service): int
    {
        $now = now();
        $threshold = $now->copy()->subHours(1);

        $schoolId = $this->option('school_id');
        $schoolsQuery = School::query()->whereNotNull('base_url');
        if ($schoolId) {
            $schoolsQuery->where('id', (int) $schoolId);
        } else {
            $schoolsQuery->when(!$this->option('force'), function ($q) use ($threshold) {
                $q->where(function ($qq) use ($threshold) {
                    $qq->whereNull('last_sync')->orWhere('last_sync', '<', $threshold);
                });
            });
        }
        $schools = $schoolsQuery->get();
        foreach ($schools as $school) {
            $sess = $service->syncSessions($school->id);
            $this->info(
                "Sessions {$school->name}: saved ".($sess['saved'] ?? 0)." [".($sess['message'] ?? 'n/a').']'
            );

            $terms = $service->syncTerms($school->id);
            $this->info(
                "Terms {$school->name}: saved ".($terms['saved'] ?? 0)." [".($terms['message'] ?? 'n/a').']'
            );

            $cls = $service->syncClassesSections($school->id);
            $this->info(
                "Classes/Sections {$school->name}: classes ".($cls['saved_classes'] ?? 0).", sections ".($cls['saved_sections'] ?? 0)." [".($cls['message'] ?? 'n/a').']'
            );

            $result = $service->sync($school->id, (bool) $this->option('delete_true'));
            $this->info(
                "Students {$school->name}: saved {$result['saved']}, deleted ".($result['deleted'] ?? 0).", reported total ".($result['reported'] ?? 'n/a')." [".$result['message'].' ]'
            );
        }

        return Command::SUCCESS;
    }
}


