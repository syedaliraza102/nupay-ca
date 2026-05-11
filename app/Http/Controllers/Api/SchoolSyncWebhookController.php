<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\SchoolSection;
use App\Models\SchoolSession;
use App\Models\SchoolTerm;
use App\Models\Student;
use App\Models\StudentSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SchoolSyncWebhookController extends Controller
{
    public function create(Request $request): JsonResponse
    {
        return $this->handle($request, 'create');
    }

    public function update(Request $request): JsonResponse
    {
        return $this->handle($request, 'update');
    }

    public function delete(Request $request): JsonResponse
    {
        return $this->handle($request, 'delete');
    }

    private function handle(Request $request, string $action): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:session,term,class,section,student'],
            'base_url' => ['required', 'string'],
            'data' => ['required', 'array'],
        ]);

        $school = School::where('base_url', $validated['base_url'])->first();
        if (!$school) {
            return response()->json(['message' => 'School not found'], 404);
        }

        $type = (string) $validated['type'];
        $data = $validated['data'];
        $externalId = (string) ($data['id'] ?? '');
        if ($externalId === '') {
            return response()->json(['message' => 'data.id is required'], 422);
        }

        return match ($type) {
            'session' => $this->handleSession($school->id, $externalId, $data, $action),
            'term' => $this->handleTerm($school->id, $externalId, $data, $action),
            'class' => $this->handleClass($school->id, $externalId, $data, $action),
            'section' => $this->handleSection($school->id, $externalId, $data, $action),
            'student' => $this->handleStudent($school->id, $externalId, $data, $action),
            default => response()->json(['message' => 'Unsupported type'], 422),
        };
    }

    private function handleSession(int $schoolId, string $externalId, array $data, string $action): JsonResponse
    {
        if ($action === 'delete') {
            SchoolSession::where('school_id', $schoolId)
                ->where('external_id', (int) $externalId)
                ->delete();
            return response()->json(['message' => 'Session deleted']);
        }

        $isActive = isset($data['is_active'])
            ? in_array(strtolower((string) $data['is_active']), ['yes', 'true', '1'], true)
            : null;

        $session = SchoolSession::withTrashed()->firstOrNew(
            ['school_id' => $schoolId, 'external_id' => (int) $externalId]
        );
        $session->fill([
            'name' => $data['session'] ?? $data['name'] ?? null,
            'is_active' => $isActive,
        ]);
        $session->save();
        if ($session->trashed()) {
            $session->restore();
        }

        return response()->json(['message' => 'Session saved']);
    }

    private function handleTerm(int $schoolId, string $externalId, array $data, string $action): JsonResponse
    {
        if ($action === 'delete') {
            SchoolTerm::where('school_id', $schoolId)
                ->where('external_id', (int) $externalId)
                ->delete();
            return response()->json(['message' => 'Term deleted']);
        }

        $term = SchoolTerm::withTrashed()->firstOrNew(
            ['school_id' => $schoolId, 'external_id' => (int) $externalId]
        );
        $term->fill(['name' => $data['name'] ?? null]);
        $term->save();
        if ($term->trashed()) {
            $term->restore();
        }

        return response()->json(['message' => 'Term saved']);
    }

    private function handleClass(int $schoolId, string $externalId, array $data, string $action): JsonResponse
    {
        if ($action === 'delete') {
            SchoolClass::where('school_id', $schoolId)
                ->where('external_id', (int) $externalId)
                ->delete();
            return response()->json(['message' => 'Class deleted']);
        }

        $isActive = isset($data['is_active'])
            ? in_array(strtolower((string) $data['is_active']), ['yes', 'true', '1'], true)
            : null;

        $class = SchoolClass::withTrashed()->firstOrNew(
            ['school_id' => $schoolId, 'external_id' => (int) $externalId]
        );
        $class->fill([
            'name' => $data['class'] ?? $data['name'] ?? null,
            'is_active' => $isActive,
        ]);
        $class->save();
        if ($class->trashed()) {
            $class->restore();
        }

        $sections = $data['sections'] ?? $data['section_data'] ?? [];
        $seenSectionIds = [];
        foreach ($sections as $section) {
            $sectionExternalId = (string) ($section['id'] ?? '');
            if ($sectionExternalId === '') {
                continue;
            }
            $seenSectionIds[] = (int) $sectionExternalId;
            $sec = SchoolSection::withTrashed()->firstOrNew(
                [
                    'school_id' => $schoolId,
                    'school_class_id' => $class->id,
                    'external_id' => (int) $sectionExternalId,
                ]
            );
            $sec->fill(['name' => $section['section'] ?? $section['name'] ?? null]);
            $sec->save();
            if ($sec->trashed()) {
                $sec->restore();
            }
        }

        if (!empty($seenSectionIds)) {
            SchoolSection::where('school_id', $schoolId)
                ->where('school_class_id', $class->id)
                ->whereNotIn('external_id', $seenSectionIds)
                ->delete();
        }

        return response()->json(['message' => 'Class saved']);
    }

    private function handleSection(int $schoolId, string $externalId, array $data, string $action): JsonResponse
    {
        $classExternalId = (int) ($data['class_id'] ?? $data['class'] ?? 0);
        if ($action === 'create' && $classExternalId <= 0) {
            return response()->json(['message' => 'class_id is required for section create'], 422);
        }
        $schoolClassId = null;
        if ($classExternalId > 0) {
            $schoolClassId = SchoolClass::where('school_id', $schoolId)
                ->withTrashed()
                ->where('external_id', $classExternalId)
                ->value('id');
            if (!$schoolClassId) {
                return response()->json(['message' => 'Class not found for section'], 404);
            }
        }

        if ($action === 'delete') {
            $deleteQuery = SchoolSection::where('school_id', $schoolId)
                ->where('external_id', (int) $externalId);
            if ($schoolClassId) {
                $deleteQuery->where('school_class_id', $schoolClassId);
            }
            $deleteQuery->delete();
            return response()->json(['message' => 'Section deleted']);
        }

        $sectionExternalId = (string) ($data['id'] ?? $externalId);
        if ($sectionExternalId === '') {
            return response()->json(['message' => 'data.id is required for section'], 422);
        }

        $lookup = [
            'school_id' => $schoolId,
            'external_id' => (int) $sectionExternalId,
        ];
        if ($schoolClassId) {
            $lookup['school_class_id'] = $schoolClassId;
            $sec = SchoolSection::withTrashed()->firstOrNew($lookup);
            $sec->fill(['name' => $data['section'] ?? $data['name'] ?? null]);
            $sec->save();
            if ($sec->trashed()) {
                $sec->restore();
            }
            return response()->json(['message' => 'Section saved']);
        }

        $sections = SchoolSection::withTrashed()->where($lookup)->get();
        if ($sections->isEmpty()) {
            $sec = new SchoolSection([
                'school_id' => $schoolId,
                'external_id' => (int) $sectionExternalId,
                'school_class_id' => null,
                'name' => $data['section'] ?? $data['name'] ?? null,
            ]);
            $sec->save();
        } else {
            foreach ($sections as $sec) {
                $sec->name = $data['section'] ?? $data['name'] ?? null;
                $sec->save();
                if ($sec->trashed()) {
                    $sec->restore();
                }
            }
        }

        return response()->json(['message' => 'Section saved']);
    }

    private function handleStudent(int $schoolId, string $externalId, array $data, string $action): JsonResponse
    {
        if ($action === 'delete') {
            Student::where('school_id', $schoolId)
                ->where('external_id', (int) $externalId)
                ->delete();
            return response()->json(['message' => 'Student deleted']);
        }

        $isActive = isset($data['is_active'])
            ? in_array(strtolower((string) $data['is_active']), ['yes', 'true', '1'], true)
            : null;

        $student = Student::withTrashed()->firstOrNew(
            ['school_id' => $schoolId, 'external_id' => (int) $externalId]
        );
        $student->fill([
            'admission_no' => $data['admission_no'] ?? null,
            'first_name' => $data['firstname'] ?? $data['first_name'] ?? null,
            'middle_name' => $data['middlename'] ?? $data['middle_name'] ?? null,
            'last_name' => $data['lastname'] ?? $data['last_name'] ?? null,
            'image' => $data['image'] ?? null,
            'father_name' => $data['father_name'] ?? null,
            'is_active' => $isActive,
            'gender' => $data['gender'] ?? null,
            'dob' => $data['dob'] ?? null,
            'email' => $data['email'] ?? null,
            'guardian_email' => $data['guardian_email'] ?? null,
        ]);
        $student->save();
        if ($student->trashed()) {
            $student->restore();
        }

        $classSessions = $data['class_sessions'] ?? [];
        $seenStudentSessionIds = [];
        foreach ($classSessions as $cs) {
            $studentSessionId = (int) ($cs['student_session_id'] ?? 0);
            if ($studentSessionId > 0) {
                $seenStudentSessionIds[] = $studentSessionId;
            }
            $classId = (int) ($cs['class']['id'] ?? 0);
            $className = $cs['class']['class'] ?? null;
            $sectionId = (int) ($cs['section']['id'] ?? 0);
            $sectionName = $cs['section']['section'] ?? null;
            $sessionId = (int) ($cs['session']['id'] ?? 0);
            $sessionName = $cs['session']['name'] ?? null;

            $localSchoolClassId = $classId
                ? SchoolClass::where('school_id', $schoolId)->withTrashed()->where('external_id', $classId)->value('id')
                : null;
            $localSchoolSessionId = $sessionId
                ? SchoolSession::where('school_id', $schoolId)->withTrashed()->where('external_id', $sessionId)->value('id')
                : null;
            $localSchoolSectionId = null;
            if ($localSchoolClassId && $sectionId) {
                $localSchoolSectionId = SchoolSection::where('school_id', $schoolId)
                    ->withTrashed()
                    ->where('school_class_id', $localSchoolClassId)
                    ->where('external_id', $sectionId)
                    ->value('id');
            }

            StudentSession::updateOrCreate(
                [
                    'school_id' => $schoolId,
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

        $cleanupQuery = StudentSession::where('school_id', $schoolId)
            ->where('student_id', $student->id);
        if (!empty($seenStudentSessionIds)) {
            $cleanupQuery->whereNotIn('external_student_session_id', $seenStudentSessionIds);
        }
        $cleanupQuery->delete();

        return response()->json(['message' => 'Student saved']);
    }
}
