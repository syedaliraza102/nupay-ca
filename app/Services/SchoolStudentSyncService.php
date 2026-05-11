<?php

namespace App\Services;

use App\Models\School;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\SchoolSection;
use App\Models\StudentSession;
use App\Models\SchoolSession;
use App\Models\SchoolTerm;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SchoolStudentSyncService
{
    // public function syncSessions(int $schoolId): array
    // {
    //     $school = School::find($schoolId);
    //     if (!$school || !$school->base_url) {
    //         return ['success' => false, 'saved' => 0, 'message' => 'School or base_url missing'];
    //     }

    //     $endpoint = rtrim($school->base_url, '/').'/Api/sessions';
    //     try {
    //         $resp = Http::timeout(20)->get($endpoint);
    //         if (!$resp->ok()) {
    //             return ['success' => false, 'saved' => 0, 'message' => 'HTTP '.$resp->status()];
    //         }

    //         $json = $resp->json();
    //         $rows = $json['data'] ?? [];
    //         $saved = 0; $seen = []; $dups = [];
    //         foreach ($rows as $r) {
    //             $extId = isset($r['id']) ? (string)$r['id'] : '';
    //             if ($extId !== '') {
    //                 if (isset($seen[$extId])) { $dups[] = $extId; } else { $seen[$extId] = true; }
    //             }
    //             $model = SchoolSession::updateOrCreate(
    //                 [ 'school_id' => $school->id, 'external_id' => (int)($r['id'] ?? 0) ],
    //                 [
    //                     'name' => $r['session'] ?? null,
    //                     'is_active' => isset($r['is_active']) ? in_array(strtolower((string)$r['is_active']), ['yes','true','1'], true) : null,
    //                 ]
    //             );
    //             if ($model->wasRecentlyCreated) { $saved++; }
    //         }

    //         if (!empty($dups)) {
    //             Log::warning('Duplicate school session ids detected from API', [
    //                 'school_id' => $school->id,
    //                 'school_name' => $school->name,
    //                 'ids' => array_values(array_unique($dups)),
    //             ]);
    //         }

    //         return ['success' => true, 'saved' => $saved, 'message' => 'ok'];
    //     } catch (\Throwable $e) {
    //         return ['success' => false, 'saved' => 0, 'message' => $e->getMessage()];
    //     }
    // }
    public function syncSessions(int $schoolId): array
    {
        $school = School::find($schoolId);

        if (!$school || !$school->base_url) {
            return ['success' => false, 'saved' => 0, 'message' => 'School or base_url missing'];
        }

        $endpoint = rtrim($school->base_url, '/') . '/Api/getallsessions';

        try {
            $resp = Http::timeout(500)->get($endpoint);

            if (!$resp->ok()) {
                return ['success' => false, 'saved' => 0, 'message' => 'HTTP '.$resp->status()];
            }

            $json = $resp->json();

            $active = $json['active_session']['id'] ?? null;
            $rows   = $json['all_sessions'] ?? [];

            $saved = 0;
            $seen = [];
            $dups = [];

            foreach ($rows as $r) {

                $extId = (string) ($r['id'] ?? '');
                if ($extId !== '') {
                    if (isset($seen[$extId])) {
                        $dups[] = $extId;
                    } else {
                        $seen[$extId] = true;
                    }
                }

                // determine if active
                $isActive = false;

                // Option 1: Compare with active_session
                if ($active && (string)$active === (string)$extId) {
                    $isActive = true;
                }

                $model = SchoolSession::updateOrCreate(
                    [
                        'school_id'   => $school->id,
                        'external_id' => (int)$extId,
                    ],
                    [
                        'name'      => $r['session'] ?? null,
                        'is_active' => $isActive,
                    ]
                );

                if ($model->wasRecentlyCreated) {
                    $saved++;
                }
            }

            if (!empty($dups)) {
                Log::warning('Duplicate school session ids detected from API', [
                    'school_id' => $school->id,
                    'school_name' => $school->name,
                    'ids' => array_values(array_unique($dups)),
                ]);
            }

            return ['success' => true, 'saved' => $saved, 'message' => 'ok'];

        } catch (\Throwable $e) {
            return ['success' => false, 'saved' => 0, 'message' => $e->getMessage()];
        }
    }

    public function syncTerms(int $schoolId): array
    {
        $school = School::find($schoolId);
        if (!$school || !$school->base_url) {
            return ['success' => false, 'saved' => 0, 'message' => 'School or base_url missing'];
        }

        $endpoint = rtrim($school->base_url, '/') . '/Api/terms';

        try {
            $resp = Http::timeout(500)->get($endpoint);
            if (!$resp->ok()) {
                return ['success' => false, 'saved' => 0, 'message' => 'HTTP '.$resp->status()];
            }

            $json = $resp->json();
            $rows = $json['data'] ?? [];
            $saved = 0;
            $seen = [];
            $dups = [];

            foreach ($rows as $r) {
                $extId = (string) ($r['id'] ?? '');
                if ($extId !== '') {
                    if (isset($seen[$extId])) { $dups[] = $extId; } else { $seen[$extId] = true; }
                }

                $model = SchoolTerm::updateOrCreate(
                    [
                        'school_id' => $school->id,
                        'external_id' => (int) $extId,
                    ],
                    [
                        'name' => $r['name'],
                    ]
                );

                if ($model->wasRecentlyCreated) {
                    $saved++;
                }
            }

            if (!empty($dups)) {
                Log::warning('Duplicate school term ids detected from API', [
                    'school_id' => $school->id,
                    'school_name' => $school->name,
                    'ids' => array_values(array_unique($dups)),
                ]);
            }

            return ['success' => true, 'saved' => $saved, 'message' => 'ok'];
        } catch (\Throwable $e) {
            return ['success' => false, 'saved' => 0, 'message' => $e->getMessage()];
        }
    }
    public function sync(int $schoolId, bool $deleteMissing = false): array
    {
        $now = now();
        $school = School::find($schoolId);
        if (!$school || !$school->base_url) {
            return ['success' => false , 'saved' => 0, 'reported' => null, 'message' => 'School or base_url missing'];
        }

        // Cache external_id -> local id mappings to also persist our DB ids on student_sessions
        $sessionIdMap = SchoolSession::where('school_id', $school->id)->withTrashed()
            ->pluck('id', 'external_id')
            ->mapWithKeys(fn ($v, $k) => [(string) $k => (int) $v])
            ->toArray();
        $classIdMap = SchoolClass::where('school_id', $school->id)->withTrashed()
            ->pluck('id', 'external_id')
            ->mapWithKeys(fn ($v, $k) => [(string) $k => (int) $v])
            ->toArray();
        $sectionIdMap = SchoolSection::where('school_id', $school->id)->withTrashed()
            ->get(['id', 'school_class_id', 'external_id'])
            ->mapWithKeys(function ($row) {
                return [(string) $row->school_class_id.'|'.(string) $row->external_id => (int) $row->id];
            })
            ->toArray();

        $endpoint = rtrim($school->base_url, '/').'/Api/students';
        $page = 1; $limit = 500; $totalSaved = 0; $reportedCount = null; $students = [];
        $deleted = 0;
        $seenExternalIds = [];
        $duplicateExternalIds = [];
        try {
            do {
                $request = Http::timeout(500);
                $resp = $request->asMultipart()->post($endpoint, [
                    ['name' => 'page', 'contents' => (string)$page],
                    ['name' => 'limit', 'contents' => (string)$limit],
                ]);

                if (!$resp->ok()) {
                    return ['success' => false, 'saved' => $totalSaved, 'reported' => $reportedCount, 'message' => 'HTTP '.$resp->status()];
                }
                $json = $resp->json();
                if (!is_array($json)) break;
                $reportedCount = isset($json['total_students']) ? (int) $json['total_students'] : $reportedCount;
                $students = $json['students'] ?? [];

                foreach ($students as $s) {
                    $externalIdStr = (string)($s['id'] ?? '');
                    if ($externalIdStr !== '') {
                        if (isset($seenExternalIds[$externalIdStr])) {
                            $duplicateExternalIds[] = $externalIdStr;
                        } else {
                            $seenExternalIds[$externalIdStr] = true;
                        }
                    }
                    $externalId = (int)($s['id'] ?? 0);

                    $student = Student::updateOrCreate(
                        [ 'school_id' => $school->id, 'external_id' => $externalId ],
                        [
                            'admission_no' => $s['admission_no'] ?? null,
                            'first_name' => $s['firstname'] ?? null,
                            'middle_name' => $s['middlename'] ?? null,
                            'last_name' => $s['lastname'] ?? null,
                            'image' => $s['image'] ?? null,
                            'father_name' => $s['father_name'] ?? null,
                            'is_active' => isset($s['is_active']) ? in_array(strtolower((string)$s['is_active']), ['yes','true','1'], true) : null,
                            'gender' => $s['gender'] ?? null,
                            'dob' => $s['dob'] ?? null,
                            'email' => $s['email'] ?? null,
                            'guardian_email' => $s['guardian_email'] ?? null,
                        ]
                    );

                    $classSessions = $s['class_sessions'] ?? [];
                    $seenStudentSessionIds = [];
                    foreach ($classSessions as $cs) {
                        $studentSessionId = (int)($cs['student_session_id'] ?? 0);
                        if ($studentSessionId > 0) {
                            $seenStudentSessionIds[] = $studentSessionId;
                        }
                        $classId = (int)($cs['class']['id'] ?? 0);
                        $className = $cs['class']['class'] ?? null;
                        $sectionId = (int)($cs['section']['id'] ?? 0);
                        $sectionName = $cs['section']['section'] ?? null;
                        $sessionId = (int)($cs['session']['id'] ?? 0);
                        $sessionName = $cs['session']['name'] ?? null;

                        $localSchoolClassId = $classId ? ($classIdMap[(string) $classId] ?? null) : null;
                        $localSchoolSessionId = $sessionId ? ($sessionIdMap[(string) $sessionId] ?? null) : null;
                        $localSchoolSectionId = null;
                        if ($localSchoolClassId && $sectionId) {
                            $localSchoolSectionId = $sectionIdMap[(string) $localSchoolClassId.'|'.(string) $sectionId] ?? null;
                        }

                        StudentSession::updateOrCreate(
                            [
                                'school_id' => $school->id,
                                'student_id' => $student->id,
                                'external_student_session_id' => $studentSessionId,
                            ],
                            [
                                'external_class_id' => $classId,
                                'school_class_id' => $localSchoolClassId,
                                'class_name' => $className,
                                'external_section_id' => $sectionId,
                                'school_section_id' => $localSchoolSectionId,
                                'section_name' => $sectionName,
                                'external_session_id' => $sessionId,
                                'school_session_id' => $localSchoolSessionId,
                                'session_name' => $sessionName,
                            ]
                        );
                    }

                    $cleanupQuery = StudentSession::where('school_id', $school->id)
                        ->where('student_id', $student->id);
                    if (!empty($seenStudentSessionIds)) {
                        $cleanupQuery->whereNotIn('external_student_session_id', $seenStudentSessionIds);
                    }
                    $cleanupQuery->delete();

                    $totalSaved++;
                }

                $page++;
            } while (!empty($students) && count($students) === $limit);

            if (!empty($duplicateExternalIds)) {
                Log::warning('Duplicate student external_ids detected from API', [
                    'school_id' => $school->id,
                    'school_name' => $school->name,
                    'count' => count($duplicateExternalIds),
                    'ids' => array_values(array_unique($duplicateExternalIds)),
                ]);
            }

            if ($deleteMissing && !empty($seenExternalIds)) {
                $deleted = Student::where('school_id', $school->id)
                    ->whereNotIn('external_id', array_keys($seenExternalIds))
                    ->where('external_id', '>', 0)
                    ->delete();
            }

            if ($reportedCount !== null) {
                $school->total_students = $reportedCount;
            }
            $jitterOptions = [30, 45, 60];
            $jitter = $jitterOptions[array_rand($jitterOptions)];
            $school->last_sync = $now->copy()->addMinutes($jitter);
            $school->save();

            return ['success' => true, 'saved' => $totalSaved, 'deleted' => $deleted, 'reported' => $reportedCount, 'message' => 'ok'];
        } catch (\Throwable $e) {
            return ['success' => false, 'saved' => $totalSaved, 'deleted' => $deleted, 'reported' => $reportedCount, 'message' => $e->getMessage()];
        }
    }

    public function syncClassesSections(int $schoolId): array
    {
        $school = School::find($schoolId);
        if (!$school || !$school->base_url) {
            return ['success' => false , 'saved_classes' => 0, 'saved_sections' => 0, 'message' => 'School or base_url missing'];
        }

        $endpoint = rtrim($school->base_url, '/').'/Api/classes';
        try {
            $resp = Http::timeout(500)->get($endpoint);
            if (!$resp->ok()) {
                return ['success' => false , 'saved_classes' => 0, 'saved_sections' => 0, 'message' => 'HTTP '.$resp->status()];
            }

            $json = $resp->json();
            $data = $json['data'] ?? [];
            $savedClasses = 0; $savedSections = 0;
            $dupClassIds = []; $seenClassIds = [];
            $dupSectionCombos = []; $seenSectionCombos = [];

            foreach ($data as $c) {
                $extId = (string)($c['id'] ?? '');
                if ($extId !== '') {
                    if (isset($seenClassIds[$extId])) { $dupClassIds[] = $extId; } else { $seenClassIds[$extId] = true; }
                }
                $classModel = SchoolClass::updateOrCreate(
                    [ 'school_id' => $school->id, 'external_id' => $extId ],
                    [
                        'name' => $c['class'] ?? null,
                        'is_active' => isset($c['is_active']) ? in_array(strtolower((string)$c['is_active']), ['yes','true','1'], true) : null,
                    ]
                );
                if ($classModel->wasRecentlyCreated) { $savedClasses++; }

                $sections = $c['section_data'] ?? [];
                foreach ($sections as $s) {
                    $sExt = (string)($s['id'] ?? '');
                    $comboKey = $classModel->id.'|'.$sExt;
                    if ($sExt !== '') {
                        if (isset($seenSectionCombos[$comboKey])) { $dupSectionCombos[] = $comboKey; } else { $seenSectionCombos[$comboKey] = true; }
                    }
                    $sec = SchoolSection::updateOrCreate(
                        [ 'school_id' => $school->id, 'school_class_id' => $classModel->id, 'external_id' => $sExt ],
                        [ 'name' => $s['section'] ?? null ]
                    );
                    if ($sec->wasRecentlyCreated) { $savedSections++; }
                }
            }

            if (!empty($dupClassIds) || !empty($dupSectionCombos)) {
                Log::warning('Duplicate class/section external_ids detected from API', [
                    'school_id' => $school->id,
                    'school_name' => $school->name,
                    'dup_classes' => array_values(array_unique($dupClassIds)),
                    'dup_sections_combos' => array_values(array_unique($dupSectionCombos)),
                ]);
            }

            return ['success' => true, 'saved_classes' => $savedClasses, 'saved_sections' => $savedSections, 'message' => 'ok'];
        } catch (\Throwable $e) {
            return ['success' => false , 'saved_classes' => 0, 'saved_sections' => 0, 'message' => $e->getMessage()];
        }
    }
}


